<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CashInController;
use App\Http\Controllers\CashOutController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IncomingGoodsController;
use App\Http\Controllers\OutgoingGoodsController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReceivableController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\UserAccessController;
use Illuminate\Support\Facades\Route;

// ============ ROOT REDIRECT ============
Route::get('/', function () {
    if (! auth()->check()) return redirect()->route('login');

    return auth()->user()->hasRole('admin')
        ? redirect()->route('dashboard.index')
        : redirect()->route('products.index');
});

// ============ AUTH (GUEST ONLY) ============
Route::middleware('guest')->group(function () {
    Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')     // max 5 attempts/menit — anti brute force
        ->name('login.attempt');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ============ PROTECTED (AUTH REQUIRED) ============
Route::middleware('auth')->group(function () {

    // ---------- DASHBOARD ----------
    Route::middleware('permission:dashboard.view')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');
    });

    // ---------- MASTER BARANG ----------
    Route::middleware('permission:master-barang.view')->group(function () {
        // Specific routes HARUS sebelum {product} agar tidak tertangkap sebagai ID
        Route::get('/products',              [ProductController::class, 'index'])->name('products.index');
        Route::get('/products/generate-sku', [ProductController::class, 'generateSku'])->name('products.generate-sku');
        Route::get('/products/export',       [ProductController::class, 'export'])->name('products.export');
        Route::get('/products/{product}',    [ProductController::class, 'show'])->name('products.show');
    });
    Route::middleware('permission:master-barang.manage')->group(function () {
        Route::post('/products',              [ProductController::class, 'store'])->name('products.store');
        Route::post('/products/bulk-delete',  [ProductController::class, 'bulkDelete'])->name('products.bulk-delete');
        Route::post('/products/import',       [ProductController::class, 'import'])->name('products.import');
        Route::patch('/products/{product}',   [ProductController::class, 'update'])->name('products.update');
        Route::delete('/products/{product}',  [ProductController::class, 'destroy'])->name('products.destroy');

        // Manajemen Kategori Cepat
        Route::post('/categories',             [ProductController::class, 'storeCategory'])->name('categories.store');
        Route::delete('/categories/{category}',[ProductController::class, 'destroyCategory'])->name('categories.destroy');
    });

    // ---------- BARANG MASUK ----------
    Route::middleware('permission:barang-masuk.view')->group(function () {
        Route::get('/incoming-goods',                   [IncomingGoodsController::class, 'index'])->name('incoming-goods.index');
        Route::get('/incoming-goods/generate-faktur',   [IncomingGoodsController::class, 'generateFaktur'])->name('incoming-goods.generate-faktur');
        Route::get('/incoming-goods/export',            [IncomingGoodsController::class, 'export'])->name('incoming-goods.export');
    });
    Route::middleware('permission:barang-masuk.manage')->group(function () {
        Route::post('/incoming-goods',                  [IncomingGoodsController::class, 'store'])->name('incoming-goods.store');
        Route::post('/incoming-goods/suppliers',        [IncomingGoodsController::class, 'storeSupplier'])->name('incoming-goods.suppliers.store');
        Route::delete('/incoming-goods/{transaction}',  [IncomingGoodsController::class, 'rollback'])->name('incoming-goods.rollback');
        Route::patch('/incoming-goods/{transaction}/pay',[IncomingGoodsController::class, 'payNow'])->name('incoming-goods.pay');
    });

    // ---------- BARANG KELUAR ----------
    Route::middleware('permission:barang-keluar.view')->group(function () {
        Route::get('/outgoing-goods',                   [OutgoingGoodsController::class, 'index'])->name('outgoing-goods.index');
        Route::get('/outgoing-goods/{transaction}/receipt',[OutgoingGoodsController::class, 'receipt'])->name('outgoing-goods.receipt');
    });
    Route::middleware('permission:barang-keluar.manage')->group(function () {
        Route::post('/outgoing-goods',                  [OutgoingGoodsController::class, 'store'])->name('outgoing-goods.store');
        Route::post('/outgoing-goods/customers',        [OutgoingGoodsController::class, 'storeCustomer'])->name('outgoing-goods.customers.store');
        Route::delete('/outgoing-goods/{transaction}',  [OutgoingGoodsController::class, 'rollback'])->name('outgoing-goods.rollback');
    });

    // ---------- STOK BARANG ----------
    Route::middleware('permission:stok-barang.view')->group(function () {
        Route::get('/stock',                    [StockController::class, 'index'])->name('stock.index');
        Route::get('/stock/export',             [StockController::class, 'export'])->name('stock.export');
        Route::get('/stock/{product}/mutations',[StockController::class, 'mutations'])->name('stock.mutations');
    });
    Route::middleware('permission:stok-barang.manage')->group(function () {
        Route::post('/stock/alert-threshold',   [StockController::class, 'updateAlertThreshold'])->name('stock.alert-threshold');
    });

    // ---------- BUKU TAGIHAN ----------
    Route::middleware('permission:buku-tagihan.view')->group(function () {
        Route::get('/receivables',              [ReceivableController::class, 'index'])->name('receivables.index');
        Route::get('/receivables/export',       [ReceivableController::class, 'export'])->name('receivables.export');
    });
    Route::middleware('permission:buku-tagihan.manage')->group(function () {
        Route::post('/receivables/{transaction}/pay',     [ReceivableController::class, 'pay'])->name('receivables.pay');
        Route::delete('/receivables/payments/{payment}',  [ReceivableController::class, 'destroyPayment'])->name('receivables.payments.destroy');
    });

    // ---------- KAS MASUK ----------
    Route::middleware('permission:kas-masuk.view')->group(function () {
        Route::get('/cash-ins',                     [CashInController::class, 'index'])->name('cash-ins.index');
        Route::get('/cash-ins/export',              [CashInController::class, 'export'])->name('cash-ins.export');
        Route::get('/cash-ins/{cashIn}/receipt',    [CashInController::class, 'receipt'])->name('cash-ins.receipt');
    });
    Route::middleware('permission:kas-masuk.manage')->group(function () {
        Route::post('/cash-ins',                    [CashInController::class, 'store'])->name('cash-ins.store');
        Route::delete('/cash-ins/{cashIn}',         [CashInController::class, 'destroy'])->name('cash-ins.destroy');
    });

    // ---------- KAS KELUAR ----------
    Route::middleware('permission:kas-keluar.view')->group(function () {
        Route::get('/cash-outs',                    [CashOutController::class, 'index'])->name('cash-outs.index');
        Route::get('/cash-outs/export',             [CashOutController::class, 'export'])->name('cash-outs.export');
        Route::get('/cash-outs/{cashOut}/receipt',  [CashOutController::class, 'receipt'])->name('cash-outs.receipt');
    });
    Route::middleware('permission:kas-keluar.manage')->group(function () {
        Route::post('/cash-outs',                   [CashOutController::class, 'store'])->name('cash-outs.store');
        Route::post('/cash-outs/pay-supplier/{transaction}', [CashOutController::class, 'paySupplier'])->name('cash-outs.pay-supplier');
        Route::delete('/cash-outs/{cashOut}',       [CashOutController::class, 'destroy'])->name('cash-outs.destroy');
    });

    // ---------- CUSTOMER (CRUD dipakai lintas modul) ----------
    // Create customer dari halaman Buku Tagihan
    Route::post('/customers', [CustomerController::class, 'store'])
        ->middleware('permission:buku-tagihan.manage')
        ->name('customers.store');

    // Update kontak (PIC + phone) — dipakai di Buku Tagihan
    Route::patch('/customers/{customer}/contact', [CustomerController::class, 'updateContact'])
        ->middleware('permission:buku-tagihan.manage')
        ->name('customers.update-contact');

    // ---------- USER ACCESS (ADMIN ONLY) ----------
    Route::middleware('permission:user-access.view')->group(function () {
        Route::get('/user-access', [UserAccessController::class, 'index'])->name('user-access.index');
    });
    Route::middleware('permission:user-access.manage')->group(function () {
        Route::post('/user-access/users',          [UserAccessController::class, 'storeUser'])->name('user-access.users.store');
        Route::patch('/user-access/users/{user}',  [UserAccessController::class, 'updateUser'])->name('user-access.users.update');
        Route::delete('/user-access/users/{user}', [UserAccessController::class, 'deleteUser'])->name('user-access.users.destroy');

        Route::post('/user-access/roles',          [UserAccessController::class, 'storeRole'])->name('user-access.roles.store');
        Route::patch('/user-access/roles/{role}',  [UserAccessController::class, 'updateRole'])->name('user-access.roles.update');
        Route::delete('/user-access/roles/{role}', [UserAccessController::class, 'deleteRole'])->name('user-access.roles.destroy');
    });
});