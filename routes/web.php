<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\PosController as AdminPosController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// Halaman Utama NaikOmzet x Toko Firman
Route::get('/', [HomeController::class, 'index'])->name('home');

// Autentikasi Pengguna Internal (Pemilik Toko & Petugas Kasir)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Panel NaikOmzet Smart Cashier (Admin & Kasir)
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('/kasir', [AdminPosController::class, 'index'])->name('pos.index');
    Route::post('/kasir', [AdminPosController::class, 'store'])->name('pos.store');

    Route::get('/produk', [AdminProductController::class, 'index'])->name('products.index');
    Route::post('/produk', [AdminProductController::class, 'store'])->name('products.store');
    Route::put('/produk/{product}', [AdminProductController::class, 'update'])->name('products.update');
    Route::patch('/produk/{product}/stok', [AdminProductController::class, 'addStock'])->name('products.addStock');
    Route::delete('/produk/{product}', [AdminProductController::class, 'destroy'])->name('products.destroy');

    Route::get('/kategori', [AdminCategoryController::class, 'index'])->name('categories.index');
    Route::post('/kategori', [AdminCategoryController::class, 'store'])->name('categories.store');
    Route::put('/kategori/{category}', [AdminCategoryController::class, 'update'])->name('categories.update');
    Route::delete('/kategori/{category}', [AdminCategoryController::class, 'destroy'])->name('categories.destroy');

    Route::get('/pesanan', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::patch('/pesanan/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');

    Route::get('/laporan', [AdminReportController::class, 'index'])->name('reports.index');
    Route::get('/laporan/export', [AdminReportController::class, 'exportCsv'])->name('reports.export');
});
