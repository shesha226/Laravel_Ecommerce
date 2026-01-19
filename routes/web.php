<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;


Route::get('/', [UserController::class, 'home'])->name('home');
Route::get('/produt_deatail/{id}', [UserController::class, 'produt_deatail'])->name('produt_deatail');




Route::get('/dashboard', [UserController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');
Route::get('/admin/dashboard', [AdminController::class, 'index'])
    ->middleware(['auth'])
    ->name('admin.dashboard');

Route::get('/cart.store/{id}', [UserController::class, 'addToCart'])->middleware(['auth', 'verified'])->name('cart.store');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/add_category', [AdminController::class, 'add_category'])->name('admin.add_category');
    Route::post('/add_category', [AdminController::class, 'postAddCategory'])->name('admin.postaddcategory');
    Route::get('/view_category', [AdminController::class, 'view_category'])->name('admin.view_category');
    Route::get('/admin/delete_category/{id}', [AdminController::class, 'delete_category'])->name('admin.delete_category');
    Route::get('/admin/edit_category/{id}', [AdminController::class, 'edit_category'])->name('admin.edit_category');
    Route::post('/admin/update_category/{id}', [AdminController::class, 'postUpdateCategory'])->name('admin.update_category');

    route::get('/add_product', [AdminController::class, 'add_product'])->name('admin.add_product');
    route::post('/add_product', [AdminController::class, 'postAddProduct'])->name('admin.postaddproduct');
    Route::get('/view_product', [AdminController::class, 'view_product'])
        ->name('admin.view_product');

    Route::get('/admin/delete_product/{id}', [AdminController::class, 'delete_product'])->name('admin.delete_product');
    Route::get('/admin/edit_product/{id}', [AdminController::class, 'edit_product'])->name('admin.edit_product');
    Route::post('/admin/update_product/{id}', [AdminController::class, 'update_Product'])->name('admin.update_product');
    Route::get('/admin/search_products', [AdminController::class, 'search_products'])->name('admin.search_products');
    Route::get('/admin/view-category', [AdminController::class, 'viewCategory'])
        ->name('admin.view_category');
});

require __DIR__ . '/auth.php';
