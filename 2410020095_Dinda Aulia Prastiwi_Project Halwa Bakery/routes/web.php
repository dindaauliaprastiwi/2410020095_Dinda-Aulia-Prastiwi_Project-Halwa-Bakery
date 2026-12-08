<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ReportController;

Route::get('/', fn() => auth()->check() ? redirect()->route(auth()->user()->role === 'pemilik' ? 'dashboard' : 'transactions.create') : redirect()->route('login'));
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'show'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/transaksi', [TransactionController::class, 'create'])->middleware('role:kasir')->name('transactions.create');
    Route::post('/transaksi', [TransactionController::class, 'store'])->middleware('role:kasir')->name('transactions.store');
    Route::get('/transaksi/{transaction}/struk', [TransactionController::class, 'receipt'])->middleware('role:kasir')->name('transactions.receipt');
    Route::get('/riwayat', [TransactionController::class, 'index'])->name('transactions.index');

    Route::middleware('role:pemilik')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('/produk', ProductController::class)->except(['show'])->names('products');
        Route::resource('/kategori', CategoryController::class)->except(['show'])->names('categories');
        Route::get('/stok', [StockController::class, 'index'])->name('stock.index');
        Route::post('/stok', [StockController::class, 'store'])->name('stock.store');
        Route::resource('/pengguna', UserController::class)->except(['show'])->names('users');
        Route::get('/laporan', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/laporan/pdf', [ReportController::class, 'pdf'])->name('reports.pdf');
    });
});
