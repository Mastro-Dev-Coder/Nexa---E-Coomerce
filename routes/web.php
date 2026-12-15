<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\RestockController as AdminRestockController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/prodotti', [ProductController::class, 'index'])->name('products.index');
Route::get('/prodotti/{product}', [ProductController::class, 'show'])->name('products.show');

Route::get('/carrello', [CartController::class, 'index'])->name('cart.index');
Route::post('/carrello', [CartController::class, 'add'])->name('cart.add');
Route::patch('/carrello/{productId}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/carrello/{productId}', [CartController::class, 'remove'])->name('cart.remove');
Route::delete('/carrello', [CartController::class, 'clear'])->name('cart.clear');

Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

Route::get('/ordini/{order}', [OrderController::class, 'show'])->name('orders.show');

Route::middleware('auth')->group(function () {
    Route::get('/ordini', [OrderController::class, 'index'])->name('orders.index');

    Route::post('/prodotti/{product}/recensioni', [ReviewController::class, 'store'])->name('reviews.store');
});

Route::middleware('guest')->group(function () {
    Route::get('/accedi', [LoginController::class, 'create'])->name('login');
    Route::post('/accedi', [LoginController::class, 'store'])->name('login.store');
    Route::get('/registrati', [RegisterController::class, 'create'])->name('register');
    Route::post('/registrati', [RegisterController::class, 'store'])->name('register.store');
});

Route::post('/esci', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('/prodotti', [AdminProductController::class, 'index'])->name('products.index');
    Route::get('/prodotti/crea', [AdminProductController::class, 'create'])->name('products.create');
    Route::post('/prodotti', [AdminProductController::class, 'store'])->name('products.store');
    Route::get('/prodotti/{product}/modifica', [AdminProductController::class, 'edit'])->name('products.edit');
    Route::put('/prodotti/{product}', [AdminProductController::class, 'update'])->name('products.update');
    Route::delete('/prodotti/{product}', [AdminProductController::class, 'destroy'])->name('products.destroy');

    Route::get('/categorie', [AdminCategoryController::class, 'index'])->name('categories.index');
    Route::post('/categorie', [AdminCategoryController::class, 'store'])->name('categories.store');
    Route::put('/categorie/{category}', [AdminCategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categorie/{category}', [AdminCategoryController::class, 'destroy'])->name('categories.destroy');

    Route::get('/ordini', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/ordini/{order}', [AdminOrderController::class, 'show'])->name('orders.show');

    Route::get('/riordino', [AdminRestockController::class, 'index'])->name('restock.index');
    Route::post('/riordino', [AdminRestockController::class, 'store'])->name('restock.store');

    Route::get('/impostazioni', [AdminSettingController::class, 'index'])->name('settings.index');
    Route::put('/impostazioni', [AdminSettingController::class, 'update'])->name('settings.update');
    Route::patch('/ordini/{order}/stato', [AdminOrderController::class, 'updateStatus'])->name('orders.status');
});

