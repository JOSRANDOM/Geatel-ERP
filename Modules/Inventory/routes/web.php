<?php

use Illuminate\Support\Facades\Route;
use Modules\Inventory\Http\Controllers\ProductController;

Route::middleware(['web', 'tenant'])->prefix('tenant')->name('tenant.')->group(function () {

    // ver: solo lectura
    Route::middleware('permission:ver-productos')->group(function () {
        Route::get('products', [ProductController::class, 'index'])->name('products.index');
    });

    // gestionar: escritura
    Route::middleware('permission:gestionar-productos')->group(function () {
        Route::get('products/create', [ProductController::class, 'create'])->name('products.create');
        Route::post('products', [ProductController::class, 'store'])->name('products.store');
        Route::get('products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
        Route::put('products/{product}', [ProductController::class, 'update'])->name('products.update');
        Route::delete('products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
    });
});
