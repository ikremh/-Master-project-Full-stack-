@extends('layouts.app')

@section('content')
<div class="container" style="padding: 40px 5%;">
    <h2 style="color: #004d40; border-bottom: 2px solid #ff9800; padding-bottom: 10px;">إتمام طلب الشراء</h2>

    <form method="POST" action="{{ route('checkout.process') }}">
        @csrf
        <div style="display: flex; gap: 40px;">
            
            <div style="flex: 2; background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                
                <h3>1. تفاصيل وعنوان الشحن</h3>
                
                {{-- حقل العنوان (نفترض جلب العناوين المحفوظة من user_addresses) --}}
                <div class="form-group" style="margin-bottom: 20px;">
                    <label for="shipping_address" style="font-weight: bold; display: block; margin-bottom: 5px;">اختيار عنوان الشحن:</label>
                    <select id="shipping_address" name="shipping_address_id" required 
                            style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
                        {{-- يجب توليد هذه الخيارات من قاعدة البيانات (جدول user_addresses) --}}
                        <option value="1">العنوان المحفوظ: شارع الملك عبدالله، عَمّان، الأردن</option>
                        <option value="2">إضافة عنوان جديد...</option>
                    </select>
                </div>

                <h3>2. طريقة الدفع</h3>
                <div class="form-group" style="margin-bottom: 20px;">
                    <label style="font-weight: bold; display: block; margin-bottom: 10px;">اختر طريقة الدفع:</label>
                    <div style="display: flex; gap: 20px;">
                        <input type="radio" id="cash" name="payment_method" value="Cash" required>
                        <label for="cash">الدفع عند الاستلام</label>
                        
                        <input type="radio" id="card" name="payment_method" value="Card" required>
                        <label for="card">بطاقة ائتمان / مدى</label>
                    </div>
                </div>
            </div>

            <div style="flex: 1; background: #f9f9f9; padding: 25px; border-radius: 8px; border: 1px solid #eee;">
                <h3>ملخص طلبك</h3>
                
                {{-- يجب توليد هذا الجزء من بيانات سلة التسوق الحالية (جدول cart_items) --}}
                <ul style="list-style: none; padding: 0;">
                    <li style="border-bottom: 1px dashed #ddd; padding: 8px 0;">أسمنت بورتلاند (x3) <span style="float: left;">45.00 ر.س</span></li>
                    <li style="border-bottom: 1px dashed #ddd; padding: 8px 0;">حديد تسليح (x1) <span style="float: left;">750.00 ر.س</span></li>
                </ul>

                <p style="margin-top: 20px; font-size: 1.1em; font-weight: bold; border-top: 1px solid #ccc; padding-top: 10px;">
                    الإجمالي الفرعي: <span style="float: left;">795.00 ر.س</span>
                </p>
                <p style="font-size: 1.1em; font-weight: bold;">
                    رسوم الشحن: <span style="float: left;">50.00 ر.س</span>
                </p>
                
                <h4 style="color: #ff9800; font-size: 1.4em; border-top: 2px solid #ff9800; padding-top: 10px; margin-top: 15px;">
                    المجموع النهائي: <span style="float: left;">845.00 ر.س</span>
                </h4>

                <button type="submit" 
                        style="width: 100%; background-color: #ff9800; color: white; padding: 15px; border: none; border-radius: 5px; cursor: pointer; font-size: 1.2em; margin-top: 20px;">
                    تأكيد الطلب والدفع
                </button>
            </div>
        </div>
    </form>
</div>
@endsection