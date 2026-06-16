<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ComproController;
use App\Http\Controllers\Kasir\DashboardController;
use App\Http\Controllers\Kasir\DebtPaymentController;
use App\Http\Controllers\Kasir\SaleController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Kasir\PendingSaleController;

/*
|--------------------------------------------------------------------------
| Compro / Landing Page
|--------------------------------------------------------------------------
| https://tokosembakorizky.my.id
*/
Route::get('/', [ComproController::class, 'index'])->name('compro.index');

/*
|--------------------------------------------------------------------------
| Auth
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Kasir
|--------------------------------------------------------------------------
| https://tokosembakorizky.my.id/kasir
*/
Route::middleware(['auth', 'role:kasir,admin'])
    ->prefix('kasir')
    ->name('kasir.')
    ->group(function () {
        Route::get('/', function () {
            return redirect()->route('kasir.dashboard');
        })->name('home');

        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/sales/create', [SaleController::class, 'create'])->name('sales.create');
        Route::post('/sales', [SaleController::class, 'store'])->name('sales.store');
        Route::get('/sales/history', [SaleController::class, 'history'])->name('sales.history');
        Route::get('/sales/{sale}/receipt', [SaleController::class, 'receipt'])->name('sales.receipt');

        Route::get('/debts', [DebtPaymentController::class, 'index'])->name('debts.index');
        Route::post('/debts/{debt}/pay', [DebtPaymentController::class, 'pay'])->name('debts.pay');

        Route::get('/pending-sales', [PendingSaleController::class, 'index'])->name('pending-sales.index');
        Route::post('/pending-sales', [PendingSaleController::class, 'store'])->name('pending-sales.store');
        Route::get('/pending-sales/{pendingSale}/resume', [PendingSaleController::class, 'resume'])->name('pending-sales.resume');
        Route::delete('/pending-sales/{pendingSale}', [PendingSaleController::class, 'destroy'])->name('pending-sales.destroy');
    });