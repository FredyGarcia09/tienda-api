<?php

use App\Http\Controllers\SaleController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Rutas para el módulo de Ventas (Transacciones y Consultas)
|
*/

// Agrupación REST explícita para el recurso sales
Route::prefix('sales')->group(function () {
    Route::get('/', [SaleController::class, 'index']);      // GET  /api/sales
    Route::post('/', [SaleController::class, 'store']);     // POST /api/sales
    Route::get('/{id}', [SaleController::class, 'show']);   // GET  /api/sales/{id}
});