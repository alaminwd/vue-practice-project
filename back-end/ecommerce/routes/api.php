<?php

use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/customer-info', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');
Route::middleware('auth:sanctum')->get('/customer-info', function (Request $request) {
    return $request->user();
});


Route::post('/customer-registation',[CustomerController::class, 'customer_registation']);
Route::post('/customer-login',[CustomerController::class, 'customer_login']);
Route::post('/customer-logout',[CustomerController::class, 'customer_logout']);

// category controller 
Route::get('/fetch-category-item',[CategoryController::class, 'category']);

// product controller 
Route::get('/new-arrivals-product-item',[ProductController::class, 'new_arrivals']);
Route::get('/all-product-item',[ProductController::class, 'all_product']);
Route::get('/product-details/{slug}',[ProductController::class, 'product_details']);

// Card 
Route::post('/add-to-cart',[CartController::class, 'add_cart']);
Route::get('/cart/{id}',[CartController::class, 'cart']);
Route::post('/update-cart',[CartController::class, 'update_cart']);
