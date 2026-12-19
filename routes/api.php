<?php

use App\Http\Controllers\Api\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Api\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Api\CatalogApiController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\PromoCodeController;
use Illuminate\Support\Facades\Route;

// L'API JSON de la boutique (préfixe /api)
Route::get('/products', [CatalogApiController::class, 'products']);
Route::get('/products/{id}', [CatalogApiController::class, 'product'])->whereNumber('id');
Route::get('/categories', [CatalogApiController::class, 'categories']);
Route::get('/zones', [CatalogApiController::class, 'zones']);
Route::post('/promo-codes/check', [PromoCodeController::class, 'check']);
Route::post('/orders', [OrderController::class, 'store']);
Route::get('/orders/{reference}', [OrderController::class, 'show']);

// Espace Awa : volontairement non protégé, comme dans le template
Route::prefix('admin')->group(function () {
    Route::get('/products', [AdminProductController::class, 'index']);
    Route::post('/products', [AdminProductController::class, 'store']);
    Route::patch('/products/{product}', [AdminProductController::class, 'update']);
    Route::get('/orders', [AdminOrderController::class, 'index']);
    Route::get('/orders/{reference}', [AdminOrderController::class, 'show']);
    Route::patch('/orders/{reference}/status', [AdminOrderController::class, 'updateStatus']);
});
