<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product; // تأكد من استيراد النموذج
use Illuminate\Support\Facades\DB; // لإعادة تعيين الـ ID التلقائي

class ProductSeeder extends Seeder
{
    /**
     * تشغيل بذور قاعدة البيانات.
     *
     * @return void
     */
    public function run()
    {
        // لحذف البيانات القديمة قبل الإدخال
        DB::table('products')->delete(); 
        
        $productsData = [
            // الثريات
            ['name' => 'ثريا كريستال', 'description' => 'ثريا ديكوريه كريستال 3 ألوان', 'price' => 35.00, 'old_price' => null, 'image_url' => 'IP/th1.jpg', 'category' => 'الادوات الكهربائية', 'stock_quantity' => 50],
            ['name' => 'ثريا كريستال', 'description' => 'وحدة إنارة ديكورية 3 ألوان', 'price' => 25.00, 'old_price' => null, 'image_url' => 'IP/th.jpg', 'category' => 'الادوات الكهربائية', 'stock_quantity' => 45],
            ['name' => 'ثريا كريستال', 'description' => 'ثريا كريستال صغيرة', 'price' => 25.00, 'old_price' => null, 'image_url' => 'IP/th3.png', 'category' => 'الادوات الكهربائية', 'stock_quantity' => 60],
            ['name' => 'ثريا كريستال', 'description' => 'ثريا كريستال كلاسيك', 'price' => 25.00, 'old_price' => null, 'image_url' => 'IP/th4.jpg', 'category' => 'الادوات الكهربائية', 'stock_quantity' => 30],
            ['name' => 'ثريا كريستال', 'description' => 'وحدة إضاءة سقف LED', 'price' => 25.00, 'old_price' => null, 'image_url' => 'IP/th5.png', 'category' => 'الادوات الكهربائية', 'stock_quantity' => 40],
            ['name' => 'ثريا كريستال', 'description' => 'وحدة إنارة ديكورية حديثة', 'price' => 25.00, 'old_price' => null, 'image_url' => 'IP/TH6.jpg', 'category' => 'الادوات الكهربائية', 'stock_quantity' => 35],
            // العدد الصناعية
            ['name' => 'طقم درل شحن 20 فولت', 'description' => 'مع بطارية عدد 2 وشاحن و50 قطعة وملحقات', 'price' => 65.00, 'old_price' => null, 'image_url' => 'IP/to3.jpg', 'category' => 'عدد صناعية', 'stock_quantity' => 25],
            ['name' => 'وحدة إنارة ديكورية', 'description' => 'ماركة trust كفالة سنة 3 ألوان', 'price' => 15.00, 'old_price' => null, 'image_url' => 'IP/t11.png', 'category' => 'الادوات الكهربائية', 'stock_quantity' => 70],
            ['name' => 'طقم درل شحن 12 فولت', 'description' => 'طقم درل شحن مع طقم ريش 10 قطع', 'price' => 42.00, 'old_price' => null, 'image_url' => 'IP/P5.jpg', 'category' => 'عدد صناعية', 'stock_quantity' => 20],
            ['name' => 'ماكينة حف أسقف وجدران', 'description' => 'ماكينة حف أسقف وجدران ماركة TOTAL', 'price' => 85.00, 'old_price' => null, 'image_url' => 'img/DRY.jpg', 'category' => 'عدد صناعية', 'stock_quantity' => 15],
            ['name' => 'صاروخ 5 إنش', 'description' => 'صاروخ 5 إنش ماركة TOTAL', 'price' => 35.00, 'old_price' => null, 'image_url' => 'ip/p2.jpg', 'category' => 'عدد صناعية', 'stock_quantity' => 30],
            ['name' => 'درل كهربائي 1000 واط', 'description' => 'ماركة TOTAL', 'price' => 50.00, 'old_price' => 58.00, 'image_url' => 'ip/p6.jpg', 'category' => 'عدد صناعية', 'stock_quantity' => 22],
            ['name' => 'همر سلك 800 واط', 'description' => 'همر سلك 800 واط ماركة TOTAL', 'price' => 65.00, 'old_price' => 74.00, 'image_url' => 'ip/p9.jpg', 'category' => 'عدد صناعية', 'stock_quantity' => 18],
            ['name' => 'قطاعة طوبار 7 انش', 'description' => 'قطاعة طوبار 7 انش', 'price' => 5.00, 'old_price' => 7.00, 'image_url' => 'ip/p15.jpg', 'category' => 'عدد صناعية', 'stock_quantity' => 100],
            ['name' => 'فرد سيلكون كهرباء', 'description' => 'فرد سيلكون كهرباء 100 واط', 'price' => 7.00, 'old_price' => 8.00, 'image_url' => 'ip/16.jpg', 'category' => 'عدد صناعية', 'stock_quantity' => 55],
            ['name' => 'فرد معجونة حديد', 'description' => 'فرد معجونة حديد الثقيل', 'price' => 4.00, 'old_price' => 5.00, 'image_url' => 'ip/17.jpg', 'category' => 'عدد صناعية', 'stock_quantity' => 80],
            ['name' => 'طقم صواني قص ستانلس 4 إنش', 'description' => 'طقم 10 صواني قص ستانلس 4 إنش', 'price' => 5.00, 'old_price' => 8.00, 'image_url' => 'ip/24.jpg', 'category' => 'عدد صناعية', 'stock_quantity' => 120],
            ['name' => 'ألنك سداسي', 'description' => 'مفتاح ألنك سداسي', 'price' => 5.00, 'old_price' => 6.00, 'image_url' => 'ip/19.jpg', 'category' => 'عدد صناعية', 'stock_quantity' => 90],
            ['name' => 'ألنك مشرنف', 'description' => 'مفتاح ألنك مشرنف', 'price' => 5.00, 'old_price' => 6.00, 'image_url' => 'ip/19.jpg', 'category' => 'عدد صناعية', 'stock_quantity' => 95],
            ['name' => 'مفك مصلب معزول', 'description' => 'مفك مصلب (صليب) معزول', 'price' => 2.00, 'old_price' => null, 'image_url' => 'ip/20.jpg', 'category' => 'عدد صناعية', 'stock_quantity' => 150],
            ['name' => 'مفك عادي معزول', 'description' => 'مفك عادي معزول', 'price' => 2.00, 'old_price' => null, 'image_url' => 'ip/21.jpg', 'category' => 'عدد صناعية', 'stock_quantity' => 140],
            ['name' => 'شاكوش متعدد', 'description' => 'شاكوش متعدد الاستخدامات', 'price' => 25.00, 'old_price' => null, 'image_url' => 'ip/22.png', 'category' => 'عدد صناعية', 'stock_quantity' => 40],
            ['name' => 'درل كهربائي 710 واط', 'description' => 'درل كهربائي 710 واط ماركة TOTAL', 'price' => 35.00, 'old_price' => null, 'image_url' => 'ip/p8.jpg', 'category' => 'عدد صناعية', 'stock_quantity' => 28],
            ['name' => 'درل كهربائي 500 واط', 'description' => 'درل كهربائي 500 واط ماركة TOTAL', 'price' => 40.00, 'old_price' => null, 'image_url' => 'ip/p4.jpg', 'category' => 'عدد صناعية', 'stock_quantity' => 33],
            ['name' => 'صاروخ 9 إنش', 'description' => 'صاروخ 9 إنش', 'price' => 65.00, 'old_price' => 78.00, 'image_url' => 'ip/p1.jpg', 'category' => 'عدد صناعية', 'stock_quantity' => 15],
            ['name' => 'WISEUP', 'description' => 'طقم أدوات WISEUP', 'price' => 85.00, 'old_price' => 96.00, 'image_url' => 'IP/35.PNG', 'category' => 'عدد صناعية', 'stock_quantity' => 10],
            // العدد اليدوية
            ['name' => 'متر 5 متر كوشوك', 'description' => 'متر قياس 5 متر', 'price' => 3.00, 'old_price' => 4.00, 'image_url' => 'IP/23.jpg', 'category' => 'عدد يدوية', 'stock_quantity' => 200],
            ['name' => 'متر 8 متر كوشوك', 'description' => 'متر قياس 8 متر', 'price' => 3.00, 'old_price' => 4.00, 'image_url' => 'IP/23.jpg', 'category' => 'عدد يدوية', 'stock_quantity' => 180],
            ['name' => 'زرادية 7 إنش معزول', 'description' => 'زرادية 7 إنش معزول للكهرباء', 'price' => 3.00, 'old_price' => 4.00, 'image_url' => 'IP/p13.jpg', 'category' => 'عدد يدوية', 'stock_quantity' => 75],
            ['name' => 'زرادية 6 إنش معزول', 'description' => 'زرادية 6 إنش معزول للكهرباء', 'price' => 4.00, 'old_price' => 5.00, 'image_url' => 'ip/p12.jpg', 'category' => 'عدد يدوية', 'stock_quantity' => 85],
            ['name' => 'قطاعة كهرباء 7 إنش', 'description' => 'قطاعة كهرباء 7 إنش معزول', 'price' => 5.00, 'old_price' => 6.00, 'image_url' => 'ip/p14.jpg', 'category' => 'عدد يدوية', 'stock_quantity' => 60],
            // المضخات والصحية
            ['name' => 'يونكا دبل', 'description' => 'يونكا دبل ماركة altin mix', 'price' => 21.00, 'old_price' => null, 'image_url' => 'IP/altin.jpg', 'category' => 'الأدوات الصحية', 'stock_quantity' => 40],
            ['name' => 'مضخة زراعي 20 لتر', 'description' => 'مضخة زراعي 20 لتر مع حمالة على الظهر', 'price' => 28.00, 'old_price' => null, 'image_url' => 'IP/381.png', 'category' => 'مضخات', 'stock_quantity' => 35],
            ['name' => 'مضخة ماء واحد حصان', 'description' => 'ملف نحاس ماركة strong', 'price' => 28.00, 'old_price' => null, 'image_url' => 'img/PUMP.png', 'category' => 'مضخات', 'stock_quantity' => 20],
            ['name' => 'مضخة زراعي 20 لتر', 'description' => 'مضخة زراعي 20 لتر TOTAL', 'price' => 65.00, 'old_price' => 72.00, 'image_url' => 'ip/p10.jpg', 'category' => 'مضخات', 'stock_quantity' => 15],
            ['name' => 'مضخة زراعي 10 لتر', 'description' => 'مضخة زراعي 10 لتر TOTAL', 'price' => 12.00, 'old_price' => 18.00, 'image_url' => 'ip/p11.jpg', 'category' => 'مضخات', 'stock_quantity' => 25],
        ];

        foreach ($productsData as $product) {
            Product::create($product);
        }
        
        // إعادة تعيين الـ ID التلقائي بعد الحذف
        DB::statement('SET @count = 0');
        DB::statement('UPDATE products SET id = @count:=@count+1');
        DB::statement('ALTER TABLE products AUTO_INCREMENT = ' . (count($productsData) + 1));
    }
}