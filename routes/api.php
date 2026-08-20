<?php

use App\Http\Controllers\SaleController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// Rutas adicionales para el catálogo de productos
Route::get('products/all', [ProductController::class, 'all']);
Route::patch('products/{id}/activate', [ProductController::class, 'activate']);

Route::apiResource('products', ProductController::class);
/*
Esta forma es la más detallada para definir las rutas de un recurso
pero es más larga y enfadosa, por eso, nel
Route::prefix('products')->group(function () {
    Route::get('/', [ProductController::class, 'index']);    // GET  /api/products
    Route::post('/', [ProductController::class, 'store']);   // POST /api/products
    Route::get('/{id}', [ProductController::class, 'show']); // GET  /api/products/{id}
    Route::put('/{id}', [ProductController::class, 'update']); // PUT  /api/products/{id}
    Route::delete('/{id}', [ProductController::class, 'destroy']); // DELETE /api/products/{id}
});
*/


Route::prefix('sales')->group(function () {
    Route::get('/', [SaleController::class, 'index']);      // GET  /api/sales
    Route::post('/', [SaleController::class, 'store']);     // POST /api/sales
    Route::get('/{id}', [SaleController::class, 'show']);   // GET  /api/sales/{id}
});