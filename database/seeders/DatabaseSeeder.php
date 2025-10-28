<?php

namespace Database\Seeders;

// يجب استخدام Illuminate\Database\Seeder
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * تشغيل بذور قاعدة البيانات للتطبيق.
     *
     * @return void
     */
    public function run()
    {
        // استدعاء جميع الـ Seeders التي أنشأتها
        $this->call([
            // هنا يتم استدعاء الـ Seeder الخاص بإدخال المنتجات
            ProductSeeder::class, 
            
            // يمكن إضافة Seeders أخرى هنا لاحقًا، مثل:
            // UserSeeder::class,
            // AdminSeeder::class,
        ]);
    }
}