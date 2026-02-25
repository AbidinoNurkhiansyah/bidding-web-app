<?php


use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProductController;
use App\Http\Controllers\QuotationController;

// init validasi untuk halaman yang perlu login
Route::middleware(['auth', 'verified', 'prevent.back.history'])->group(function () {
    Route::get('/', [ProductController::class, 'index'])->name('home');
    Route::get('/dashboard', [ProductController::class, 'index'])->name('dashboard');
    Route::get('/my-bids', [ProductController::class, 'myBids'])->name('my-bids');
    Route::get('/win-products/export', [ProductController::class, 'exportWinProducts'])->name('win-products.export');
    Route::get('/win-products', [ProductController::class, 'winProducts'])->name('win-products');

    // Public Product Routes
    Route::get('/products/export', [ProductController::class, 'export'])->name('products.export');
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
    Route::post('/products/{product}/bid', [ProductController::class, 'storeBid'])->name('products.bid');

    // Admin Product Management
    Route::middleware(['admin'])->prefix('admin')->group(function () {
        Route::post('/products/import', [ProductController::class, 'import'])->name('products.import');
        Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
        Route::post('/products', [ProductController::class, 'store'])->name('products.store');
        Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
        Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
        Route::post('/products/{product}/duplicate', [ProductController::class, 'duplicate'])->name('products.duplicate');
        Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
    });

    // Quotation Routes
    Route::get('/quotations/export', [QuotationController::class, 'exportQuotations'])->name('quotations.export');
    Route::get('/quotations', [QuotationController::class, 'index'])->name('quotations.index');

    Route::post('/quotations', [QuotationController::class, 'store'])->name('quotations.store');
    Route::patch('/quotations/{quotation}', [QuotationController::class, 'update'])->name('quotations.update');
    Route::delete('/quotations/{quotation}', [QuotationController::class, 'destroy'])->name('quotations.destroy');
});



// init validasi untuk halaman admin
Route::middleware(['auth', 'admin', 'prevent.back.history'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\AdminController::class, 'index'])->name('dashboard');
});

// init validasi untuk halaman login
require __DIR__ . '/auth.php';
