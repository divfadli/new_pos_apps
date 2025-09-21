<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Cashier\TransactionController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware('auth')->group(function () {

    // Admin Routes
    Route::middleware('role:Administrator')->group(function () {
        Route::get('/admin/dashboard', [DashboardController::class, 'adminDashboard'])->name('admin.dashboard');

        Route::prefix('admin')->name('admin.')->group(function () {
            Route::resource('products', ProductController::class);
            Route::resource('categories', CategoryController::class);
            Route::resource('users', UserController::class);
        });
    });

    // Cashier Routes
    Route::middleware('role:Kasir')->group(function () {
        Route::get('/cashier/dashboard', [DashboardController::class, 'cashierDashboard'])->name('cashier.dashboard');

        Route::prefix('cashier')->name('cashier.')->group(function () {
            Route::get('/transaction', [TransactionController::class, 'index'])->name('transaction.index');
            Route::post('/transaction', [TransactionController::class, 'store'])->name('transaction.store');
            Route::get('/transaction/history', [TransactionController::class, 'history'])->name('transaction.history');
        });
    });

    // Manager Routes
    Route::middleware('role:Pimpinan')->group(function () {
        Route::get('/manager/dashboard', [DashboardController::class, 'managerDashboard'])->name('manager.dashboard');
    });

    // Shared Routes (Kasir & Pimpinan can access stock)
    Route::middleware('role:Kasir,Pimpinan')->group(function () {
        Route::get('/stock', [StockController::class, 'index'])->name('stock.index');
    });

    // Manager only routes
    Route::middleware('role:Pimpinan')->group(function () {
        Route::get('/reports/sales', [ReportController::class, 'sales'])->name('reports.sales');
    });
});