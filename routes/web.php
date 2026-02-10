<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ShopifyProductController;
use App\Http\Controllers\ShopifyCustomerController;

// Dashboard Page
Route::get('/', [ShopifyProductController::class, 'dashboard'])->name('dashboard');

// Dashboard (explicit route)
Route::get('/dashboard', [ShopifyProductController::class, 'dashboard'])->name('dashboard');

// Products
Route::get('/products', [ShopifyProductController::class, 'showAll'])->name('products.view');
Route::get('/fetch-products', [ShopifyProductController::class, 'fetchAndStore'])->name('products.fetch');
Route::get('/edit/{id}', [ShopifyProductController::class, 'edit'])->name('products.edit');
Route::post('/update/{id}', [ShopifyProductController::class, 'update'])->name('products.update');
Route::delete('/products/{id}', [ShopifyProductController::class, 'destroy'])->name('products.destroy');

// Shopify Locations
Route::get('/fetch-locations', [ShopifyProductController::class, 'fetchLocations'])->name('locations.fetch');

// Customers
Route::get('/customers', [ShopifyCustomerController::class, 'fetchCustomers'])->name('customers.index');
