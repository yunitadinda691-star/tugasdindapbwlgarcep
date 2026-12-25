<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LokasiController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\PesananController;
use Illuminate\Support\Facades\Route;

// Halaman depan untuk pelanggan
Route::get('/', [BerandaController::class, 'index'])->name('beranda');

// Login admin
Route::get('login', [AuthController::class, 'index'])->name('login')->middleware('guest');
Route::post('login', [AuthController::class, 'login'])->name('login.proses')->middleware(['guest', 'throttle:10,1']);
Route::post('logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Halaman admin, hanya bisa dibuka setelah login
Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('pesanan', PesananController::class)
        ->only(['index', 'create', 'store', 'show', 'update', 'destroy']);
    Route::put('pesanan/{pesanan}/status', [PesananController::class, 'ubahStatus'])->name('pesanan.status');

    Route::resource('driver', DriverController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('lokasi', LokasiController::class)->only(['index', 'store', 'update', 'destroy']);

    Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');

    Route::get('pengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index');
    Route::put('pengaturan/tarif/{layanan}', [PengaturanController::class, 'updateTarif'])->name('pengaturan.tarif');
    Route::put('pengaturan/sandi', [PengaturanController::class, 'updateSandi'])->name('pengaturan.sandi');
});
