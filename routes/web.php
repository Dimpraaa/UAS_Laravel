<?php

use App\Http\Middleware\IsAdmin;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TransactionController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Redirect root ke login
Route::get('/', function () {
    return redirect()->route('login');
});

// Routes Autentikasi (Guest)
Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Routes yang Membutuhkan Login (Admin & Kasir)
Route::middleware(['auth'])->group(function () {

    // Dashboard Utama
    Route::get('/dashboard', [TransactionController::class, 'dashboard'])->name('dashboard');

    // Fitur Kasir (Transaksi Baru)
    Route::get('/transaction', [TransactionController::class, 'create'])->name('transaction.create');
    Route::post('/transaction', [TransactionController::class, 'store'])->name('transaction.store');

    // Fitur Riwayat & Detail Struk (Bisa diakses Kasir & Admin)
    Route::get('/history', [TransactionController::class, 'history'])->name('history');
    Route::get('/transaction/{transaction}', [TransactionController::class, 'show'])->name('transaction.show');

    // Group Khusus Admin
    Route::middleware(IsAdmin::class)->group(function () {
        Route::resource('products', ProductController::class);
        Route::get('/report', [TransactionController::class, 'report'])->name('report');
    });

});