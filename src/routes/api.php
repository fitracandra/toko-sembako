<?php

use App\Http\Controllers\Api\MobileAuthController;
use App\Http\Controllers\Api\MobileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ComproPriceController;

Route::prefix('mobile')->group(function () {
    Route::post('/login', [MobileAuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/me', [MobileAuthController::class, 'me']);
        Route::post('/logout', [MobileAuthController::class, 'logout']);

        Route::get('/dashboard', [MobileController::class, 'dashboard']);

        Route::get('/products', [MobileController::class, 'products']);
        Route::get('/customers', [MobileController::class, 'customers']);

        Route::get('/sales', [MobileController::class, 'sales']);
        Route::post('/sales', [MobileController::class, 'storeSale']);
        Route::get('/sales/{sale}', [MobileController::class, 'saleDetail']);

        Route::get('/debts', [MobileController::class, 'debts']);
    });

    Route::get('/compro/prices', [ComproPriceController::class, 'index']);
});