<?php

use App\Http\Controllers\BackendController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CouponController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SubcategoryController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/dashboard', [BackendController::class, 'dashboard'])->middleware(['auth', 'verified'])->name('dashboard');

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');


 Route::get('/list', [BackendController::class, 'list'])->middleware(['auth', 'verified'])->name('users.list');


 Route::middleware('auth')->group(function () {
    Route::get('/admin/profile/edit', [ProfileController::class, 'edit'])->name('admin.profile.edit');
    Route::post('/admin/profile/update', [ProfileController::class, 'update'])->name('admin.profile.update');
    Route::post('/admin/profile-image/update', [ProfileController::class, 'update_img'])->name('admin.profile.img.update');
    Route::get('/category-list', [CategoryController::class, 'categories'])->name('categories');
    Route::post('/category-store', [CategoryController::class, 'categories_store'])->name('category.store');
    Route::post('/category/update', [CategoryController::class, 'update'])
    ->name('admin.category.update');
    // subcategory
    Route::get('/subcategories/view-page', [SubcategoryController::class, 'subcategories'])
    ->name('subcategories');
    Route::post('/subcategories-store', [SubcategoryController::class, 'subcategory_store'])
    ->name('subcategory.store');
    Route::post('/subcategories-update', [SubcategoryController::class, 'subcategory_update'])
    ->name('subcategory.update');
    Route::post('/add-tag', [ProductController::class, 'add_tag'])
    ->name('add.tag');
    Route::get('/all/product-details', [ProductController::class, 'product'])
    ->name('product');
    Route::post('/getSubcategory', [ProductController::class, 'getSubcategory']);
    Route::post('/product-store', [ProductController::class, 'product_store'])->name('product.store');
     Route::get('/admin/products', [ProductController::class, 'product'])
    ->name('admin.product');

    // ==== inventory route =====//
     Route::get('/product-inventory-view', [InventoryController::class, 'inventory'])
    ->name('inventory');
     Route::post('/inventory/color-store', [InventoryController::class, 'color_store'])
    ->name('color.store');
     Route::post('/inventory/size-store', [InventoryController::class, 'size_store'])
    ->name('size.store');
    Route::get('/select-product-inventory/{id}', [InventoryController::class, 'product_inventory'])
    ->name('product.inventory');

    Route::post('/inventory/store', [InventoryController::class, 'store'])
    ->name('inventory.store');
    // coupon 
    Route::get('/coupon', [CouponController::class, 'coupon'])
    ->name('coupon');
    Route::post('/coupon-store', [CouponController::class, 'store'])
    ->name('coupon.store');
   




});


// Route::middleware('auth')->group(function () {
//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
// });

require __DIR__.'/auth.php';
