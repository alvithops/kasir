<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\ReportController;
use App\Http\Middleware\RoleMiddleware;

// Guest routes (not authenticated)
Route::middleware('guest')->group(function () {
    Route::get('/', function () {
        return redirect('/login');
    });
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Authenticated routes
Route::middleware('auth')->group(function () {
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard (accessible by all authenticated users)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // POS (accessible by cashier, manager, and admin)
    Route::middleware([RoleMiddleware::class . ':cashier,manager,admin'])->group(function () {
        Route::get('/pos', [TransactionController::class, 'pos'])->name('pos');
        Route::post('/pos/checkout', [TransactionController::class, 'checkout'])->name('pos.checkout');
    });

    // Transactions (accessible by all authenticated users)
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/{id}/receipt', [TransactionController::class, 'receipt'])->name('transactions.receipt');

    // Products (accessible by manager and admin)
    Route::middleware([RoleMiddleware::class . ':manager,admin'])->group(function () {
        Route::resource('products', ProductController::class);
    });

    // Categories (accessible by manager and admin)
    Route::middleware([RoleMiddleware::class . ':manager,admin'])->group(function () {
        Route::resource('categories', CategoryController::class)->except(['show', 'create', 'edit']);
    });

    // Customers (accessible by cashier, manager, and admin)
    Route::middleware([RoleMiddleware::class . ':cashier,manager,admin'])->group(function () {
        Route::resource('customers', CustomerController::class)->except(['show', 'create', 'edit']);
    });

    // Reports (accessible by manager and admin)
    Route::middleware([RoleMiddleware::class . ':manager,admin'])->group(function () {
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    });
});
