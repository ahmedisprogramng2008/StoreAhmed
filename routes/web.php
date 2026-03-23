<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// الصفحة الرئيسية: عرض المنتجات والفورم
Route::get('/', [ProductController::class, 'index'])->name('home');

// إضافة منتج من الفورم
Route::post('/product/store', [ProductController::class, 'store'])->name('product.store');

// إضافة منتج ديناميكي للسلة
Route::get('/add-to-cart/{id}', [ProductController::class, 'addToCart'])->name('add.to.cart');

// إضافة كارد استاتيك للسلة
Route::get('/add-static-cart/{id}', [ProductController::class, 'addStaticCart'])->name('add.static.cart');

// عرض السلة
Route::get('/cart', [ProductController::class, 'cart'])->name('cart');

// إزالة منتج من السلة
Route::get('/remove/{id}', [ProductController::class, 'remove'])->name('remove.cart');

// Checkout
Route::get('/checkout', [ProductController::class, 'checkout'])->name('checkout');