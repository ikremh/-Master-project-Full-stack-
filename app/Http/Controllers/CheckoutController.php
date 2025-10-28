namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; 
use App\Models\CartItem;
use App\Models\Order;
use App\Models\Product;

class CheckoutController extends Controller
{
    public function processCheckout(Request $request)
    {
        $userId = auth()->id();
        
        // 1. التحقق من صحة البيانات
        $request->validate([
            'shipping_address_id' => 'required|exists:user_addresses,id',
            'payment_method' => 'required|in:Cash,Card',
        ]);
        
        // استخدام عملية قاعدة البيانات (Transaction) لضمان الأمان
        DB::beginTransaction();

        try {
            // 2. جلب محتويات السلة والتحقق النهائي
            $cartItems = CartItem::where('user_id', $userId)->with('product')->get();

            if ($cartItems->isEmpty()) {
                throw new \Exception('السلة فارغة.');
            }

            $totalAmount = 0;
            $shippingCost = 50.00; // مثال ثابت
            $orderItemsData = [];

            // التحقق من المخزون وحساب الإجمالي
            foreach ($cartItems as $item) {
                if ($item->quantity > $item->product->stock_quantity) {
                    throw new \Exception("الكمية المطلوبة من المنتج '{$item->product->name}' غير متوفرة.");
                }
                
                $itemSubtotal = $item->quantity * $item->product->price;
                $totalAmount += $itemSubtotal;
                
                $orderItemsData[] = [
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price_at_purchase' => $item->product->price,
                ];
            }
            
            $finalTotal = $totalAmount + $shippingCost;
            
            // 3. إنشاء الطلب الرئيسي (Orders)
            $order = Order::create([
                'user_id' => $userId,
                'total_amount' => $finalTotal,
                'shipping_address' => 'تم جلب العنوان من ID: ' . $request->shipping_address_id, // يجب استبدالها بالعنوان الفعلي
                'payment_method' => $request->payment_method,
                'status' => 'قيد التنفيذ',
            ]);

            // 4. نقل العناصر وتحديث المخزون (Order Items & Stock Update)
            foreach ($orderItemsData as $itemData) {
                $order->items()->create($itemData); // إنشاء سجل في order_items
                
                // تحديث المخزون في جدول products
                Product::where('id', $itemData['product_id'])
                       ->decrement('stock_quantity', $itemData['quantity']);
            }
            
            // 5. تفريغ السلة
            CartItem::where('user_id', $userId)->delete();

            // تثبيت العملية في قاعدة البيانات
            DB::commit();

            return redirect()->route('order.tracking', $order->id)->with('success', 'تم تأكيد طلبك بنجاح! رقم الطلب: ' . $order->id);

        } catch (\Exception $e) {
            // إلغاء كل شيء في حالة حدوث أي خطأ
            DB::rollBack();
            return back()->withErrors(['checkout_error' => $e->getMessage()])->withInput();
        }
    }
}