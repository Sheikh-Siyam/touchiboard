<?php

use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::controller(HomeController::class)->group(function(){
    Route::get('/','home')->name('home');
});

Route::controller(ProductController::class)->group(function(){
    Route::get('all-products','allProducts')->name('all_products');
    Route::get('single-product','singleProduct')->name('single_product');
});

Route::controller(CheckoutController::class)->group(function(){
    Route::get('checkout','checkout')->name('checkout');
});
