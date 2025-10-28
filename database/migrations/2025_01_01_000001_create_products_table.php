<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
      // ... داخل دالة public function up() في ملف Migration إنشاء المنتجات ...

Schema::create('products', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->text('description')->nullable();
    $table->decimal('price', 8, 2);
    
    // ** الأعمدة التي تحتاجها للتأكد من وجودها (إذا كانت غير موجودة، أضفها): **
    $table->decimal('old_price', 8, 2)->nullable(); // للأسعار المخفضة
    $table->string('image_url', 255)->nullable(); // لمسار الصورة
    $table->unsignedInteger('stock_quantity')->default(0); // للكمية في المخزون
    $table->string('category')->index(); // للتصنيف والتصفية
    // ******************************************************************
    
    $table->timestamps();
});
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
