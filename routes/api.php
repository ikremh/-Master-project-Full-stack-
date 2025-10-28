<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductApiController;
use App\Http\Controllers\Api\OrderApiController;
use App\Http\Controllers\CartController;
Route::post('/cart/add', [CartController::class, 'addItem'])->middleware('auth');

// قائمة كل المواد
Route::get('/products', [ProductApiController::class, 'allProducts']);

// تفاصيل منتج واحد
Route::get('/products/{id}', [ProductApiController::class, 'singleProduct']);

// إنشاء طلب جديد من موبايل / React
Route::post('/orders', [OrderApiController::class, 'storeOrder']);
