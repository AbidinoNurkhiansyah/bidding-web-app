<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProductController;
use App\Http\Controllers\QuotationController;

// init validasi untuk halaman yang perlu login
Route::middleware(['auth', 'verified', 'prevent.back.history'])->group(function () {
    Route::get('/', [ProductController::class, 'index'])->name('home');
    Route::get('/dashboard', [ProductController::class, 'index'])->name('dashboard');
    Route::get('/my-bids', [ProductController::class, 'myBids'])->name('my-bids');
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
    Route::get('/win-products', [ProductController::class, 'winProducts'])->name('win-products');
    Route::post('/products/{product}/bid', [ProductController::class, 'storeBid'])->name('products.bid');

    // Quotation Routes
    Route::get('/quotations', [QuotationController::class, 'index'])->name('quotations.index');
    
    Route::post('/quotations', [QuotationController::class, 'store'])->name('quotations.store');
    Route::patch('/quotations/{quotation}', [QuotationController::class, 'update'])->name('quotations.update');
    Route::delete('/quotations/{quotation}', [QuotationController::class, 'destroy'])->name('quotations.destroy');
});

// init validasi untuk halaman yang perlu login tanpa verifikasi
Route::middleware(['auth', 'prevent.back.history'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// init validasi untuk halaman admin
Route::middleware(['auth', 'admin', 'prevent.back.history'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\AdminController::class, 'index'])->name('dashboard');
});

// init validasi untuk halaman login
require __DIR__ . '/auth.php';
