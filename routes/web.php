<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FinancialOrderController;
use App\Http\Controllers\BrandProductController;
use App\Http\Controllers\AuthController;

// ===============================
// LOGIN DAN LOGOUT
// ===============================
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:6,1')
    ->name('login.store');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ===============================
// LAPORAN KEUANGAN
// ===============================
Route::get('/', [FinancialOrderController::class, 'index'])
    ->name('orders.index');

Route::get('/laporan-keuangan', [FinancialOrderController::class, 'index'])
    ->name('reports.index');

Route::get('/laporan/unduh', [FinancialOrderController::class, 'export'])
    ->name('orders.export');

// ===============================
// INPUT DAN KELOLA PESANAN
// ===============================
Route::post('/pesanan', [FinancialOrderController::class, 'store'])
    ->name('orders.store');

Route::get('/pesanan/{order}/nota', [FinancialOrderController::class, 'receipt'])->name('orders.receipt');

Route::get('/pesanan/{order}/edit', [FinancialOrderController::class, 'edit'])
    ->name('orders.edit');

Route::put('/pesanan/{order}', [FinancialOrderController::class, 'update'])
    ->name('orders.update');

Route::delete('/pesanan/{order}', [FinancialOrderController::class, 'destroy'])
    ->name('orders.destroy');

// ===============================
// PRODUK
// ===============================
Route::get('/produk', [FinancialOrderController::class, 'products'])
    ->name('products.index');

// ===============================
// PESANAN DAN PROFIT
// ===============================
Route::get('/pesanan-profit', [FinancialOrderController::class, 'profit'])
    ->name('orders.profit');

// ===============================
// MANAJEMEN BRAND
// ===============================
Route::get('/manajemen-brand', [BrandProductController::class, 'index'])
    ->name('brand.products.index');

Route::post('/manajemen-brand/produk', [BrandProductController::class, 'store'])
    ->name('brand.products.store');

Route::put('/manajemen-brand/produk/{product}', [BrandProductController::class, 'update'])
    ->name('brand.products.update');

Route::patch('/manajemen-brand/produk/{product}/status', [BrandProductController::class, 'toggleStatus'])
    ->name('brand.products.toggle-status');
