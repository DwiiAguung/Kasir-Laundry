<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman awal langsung diarahkan ke dashboard (akan diminta login jika belum)
Route::redirect('/', '/dashboard');

// Semua halaman di bawah ini hanya bisa diakses setelah login
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // CRUD layanan laundry (tanpa halaman show)
    Route::resource('services', ServiceController::class)->except('show');

    // Ubah status antrean order (dropdown / tombol cepat)
    Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');

    // CRUD order (halaman show dipakai sebagai nota/struk)
    Route::resource('orders', OrderController::class);

    // Laporan pendapatan
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');

    // Profil akun (bawaan Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

require __DIR__.'/auth.php';
