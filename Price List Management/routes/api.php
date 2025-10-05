<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\PriceListController;
use App\Http\Controllers\Api\CountryController;
use App\Http\Controllers\Api\CurrencyController;


Route::prefix('v1')->group(function () {
    
    // Product Routes
    Route::prefix('products')->group(function() {
        Route::get('/', [ProductController::class, 'index'])->name('products.index');  // List all products
        Route::get('{id}', [ProductController::class, 'show'])->name('products.show');  // Get product by ID
        Route::post('/', [ProductController::class, 'store'])->name('products.store');  // Create new product
        Route::delete('{id}', [ProductController::class, 'destroy'])->name('products.destroy');  // Delete product by ID
        Route::post('{id}/restore', [ProductController::class, 'restore'])->name('products.restore');  // Restore soft-deleted product
    });

    // Price List Routes
    Route::prefix('price-lists')->group(function() {
        Route::get('/', [PriceListController::class, 'index'])->name('price-lists.index');  // List all price lists
        Route::get('{id}', [PriceListController::class, 'show'])->name('price-lists.show');  // Get price list by ID
        Route::post('/', [PriceListController::class, 'store'])->name('price-lists.store');  // Create new price list
        Route::delete('{id}', [PriceListController::class, 'destroy'])->name('price-lists.destroy');  // Delete price list by ID
        Route::post('{id}/restore', [PriceListController::class, 'restore'])->name('price-lists.restore');  // Restore soft-deleted price list
    });

    // Country Routes
    Route::prefix('countries')->group(function() {
        Route::get('/', [CountryController::class, 'index'])->name('countries.index');  // List all countries
        Route::get('{id}', [CountryController::class, 'show'])->name('countries.show');  // Get country by ID
        Route::post('/', [CountryController::class, 'store'])->name('countries.store');  // Create new country
        Route::delete('{id}', [CountryController::class, 'destroy'])->name('countries.destroy');  // Delete country by ID
        Route::post('{id}/restore', [CountryController::class, 'restore'])->name('countries.restore');  // Restore soft-deleted country
    });

    // Currency Routes
    Route::prefix('currencies')->group(function() {
        Route::get('/', [CurrencyController::class, 'index'])->name('currencies.index');  // List all currencies
        Route::get('{id}', [CurrencyController::class, 'show'])->name('currencies.show');  // Get currency by ID
        Route::post('/', [CurrencyController::class, 'store'])->name('currencies.store');  // Create new currency
        Route::patch('{id}', [CurrencyController::class, 'update'])->name('currencies.update');// update currency
        Route::delete('{id}', [CurrencyController::class, 'destroy'])->name('currencies.destroy');  // Delete currency by ID
        Route::post('{id}/restore', [CurrencyController::class, 'restore'])->name('currencies.restore');  // Restore soft-deleted currency
    });
});

