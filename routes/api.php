<?php

use App\Http\Controllers\Api\ApiAuthController;
use App\Http\Controllers\Api\ApiProductController;
use App\Http\Controllers\Api\ApiStockController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::post('/login', [ApiAuthController::class, 'login']);

// Protected Routes
Route::middleware('auth:sanctum')->group(function () {
    // Product APIs
    Route::get('/products', [ApiProductController::class, 'index']);
    Route::get('/products/{id}', [ApiProductController::class, 'show']);
    Route::post('/products', [ApiProductController::class, 'store']);
    Route::put('/products/{id}', [ApiProductController::class, 'update']);
    Route::delete('/products/{id}', [ApiProductController::class, 'destroy']);
    
    // Stock APIs
    Route::post('/stock/in', [ApiStockController::class, 'stockIn']);
    Route::post('/stock/out', [ApiStockController::class, 'stockOut']);
});
