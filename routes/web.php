<?php

use App\Http\Controllers\Admin\AnalysisController as AdminAnalysisController;
use App\Http\Controllers\Admin\CashDrawerController as AdminCashDrawerController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\CustomerController as AdminCustomerController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\PosController as AdminPosController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\PurchaseController as AdminPurchaseController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\SupplierController as AdminSupplierController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// Halaman Utama NaikOmzet x Toko Firman
Route::get('/', [HomeController::class, 'index'])->name('home');

// Autentikasi Pengguna Internal (Pemilik Toko / Admin & Petugas Kasir)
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

    // Operasional Kasir & Stok (Admin + Kasir)
    Route::get('/kasir', [AdminPosController::class, 'index'])->name('pos.index');
    Route::post('/kasir', [AdminPosController::class, 'store'])->name('pos.store');

    Route::get('/produk', [AdminProductController::class, 'index'])->name('products.index');
    Route::get('/notifikasi-stok', [AdminProductController::class, 'stockAlerts'])->name('products.alerts');
    Route::patch('/produk/{product}/stok', [AdminProductController::class, 'addStock'])->name('products.addStock');

    Route::get('/kategori', [AdminCategoryController::class, 'index'])->name('categories.index');

    // Pelanggan (nama opsional)
    Route::get('/pelanggan', [AdminCustomerController::class, 'index'])->name('customers.index');
    Route::post('/pelanggan', [AdminCustomerController::class, 'store'])->name('customers.store');
    Route::put('/pelanggan/{customer}', [AdminCustomerController::class, 'update'])->name('customers.update');
    Route::delete('/pelanggan/{customer}', [AdminCustomerController::class, 'destroy'])->name('customers.destroy');

    // Riwayat Transaksi & Cetak/PDF Struk
    Route::get('/pesanan', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::patch('/pesanan/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');
    Route::get('/pesanan/{order}/struk-pdf', [AdminOrderController::class, 'downloadReceiptPdf'])->name('orders.pdf');

    // Kas Harian
    Route::get('/kas-harian', [AdminCashDrawerController::class, 'index'])->name('cash.index');
    Route::post('/kas-harian/buka', [AdminCashDrawerController::class, 'open'])->name('cash.open');
    Route::post('/kas-harian/transaksi', [AdminCashDrawerController::class, 'storeTransaction'])->name('cash.transaction');
    Route::post('/kas-harian/tutup', [AdminCashDrawerController::class, 'close'])->name('cash.close');

    // Analisis & Pengaturan Tampilan
    Route::get('/analisis-produk', [AdminAnalysisController::class, 'index'])->name('analysis.index');
    Route::get('/tampilan', [AdminSettingController::class, 'appearance'])->name('settings.appearance');

    // Khusus Admin / Pemilik Toko
    Route::middleware('role:admin')->group(function () {
        Route::post('/produk', [AdminProductController::class, 'store'])->name('products.store');
        Route::put('/produk/{product}', [AdminProductController::class, 'update'])->name('products.update');
        Route::delete('/produk/{product}', [AdminProductController::class, 'destroy'])->name('products.destroy');

        Route::post('/kategori', [AdminCategoryController::class, 'store'])->name('categories.store');
        Route::put('/kategori/{category}', [AdminCategoryController::class, 'update'])->name('categories.update');
        Route::delete('/kategori/{category}', [AdminCategoryController::class, 'destroy'])->name('categories.destroy');

        Route::get('/supplier', [AdminSupplierController::class, 'index'])->name('suppliers.index');
        Route::post('/supplier', [AdminSupplierController::class, 'store'])->name('suppliers.store');
        Route::put('/supplier/{supplier}', [AdminSupplierController::class, 'update'])->name('suppliers.update');
        Route::delete('/supplier/{supplier}', [AdminSupplierController::class, 'destroy'])->name('suppliers.destroy');

        Route::get('/pembelian', [AdminPurchaseController::class, 'index'])->name('purchases.index');
        Route::post('/pembelian', [AdminPurchaseController::class, 'store'])->name('purchases.store');
        Route::post('/pembelian/{purchase}/terima', [AdminPurchaseController::class, 'receive'])->name('purchases.receive');
        Route::patch('/pembelian/{purchase}/bayar', [AdminPurchaseController::class, 'togglePayment'])->name('purchases.payment');

        Route::get('/laporan', [AdminReportController::class, 'index'])->name('reports.index');
        Route::get('/laporan/export', [AdminReportController::class, 'exportCsv'])->name('reports.export');

        Route::get('/pengaturan-toko', [AdminSettingController::class, 'storeSettings'])->name('settings.store');
        Route::post('/pengaturan-toko', [AdminSettingController::class, 'updateStoreSettings'])->name('settings.store.update');

        Route::get('/pengguna', [AdminSettingController::class, 'users'])->name('users.index');
        Route::post('/pengguna', [AdminSettingController::class, 'storeUser'])->name('users.store');
        Route::put('/pengguna/{user}', [AdminSettingController::class, 'updateUser'])->name('users.update');
    });
});
