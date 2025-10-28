<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\DashboardController;





Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
Route::get('checkout', [CartController::class, 'showCheckout'])->name('checkout.show');

Route::post('cart/add/{product}', [CartController::class, 'addToCart'])->name('cart.add'); 
Route::get('cart', [CartController::class, 'showCart'])->name('cart.show');
Route::post('cart/update', [CartController::class, 'updateCart'])->name('cart.update');
Route::post('cart/remove/{product}', [CartController::class, 'removeProduct'])->name('cart.remove');

Route::get('dashboard', function () {
    return view('dashboard.index');
})->middleware('auth')->name('dashboard');
Route::post('checkout', [CartController::class, 'processCheckout'])->name('checkout.process'); 
Route::get('dashboard', [DashboardController::class, 'index'])->middleware('auth')->name('dashboard');

