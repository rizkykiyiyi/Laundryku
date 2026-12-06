<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KurirController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PengirimanController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\ZonaOngkirController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('pelanggan', PelangganController::class)->except('show');
    Route::resource('layanan', LayananController::class)->except('show');
    Route::resource('pesanan', PesananController::class);
    Route::patch('pesanan/{pesanan}/status', [PesananController::class, 'updateStatus'])->name('pesanan.status');

    Route::resource('zona', ZonaOngkirController::class)->except('show');
    Route::resource('kurir', KurirController::class)->except('show');
    Route::resource('pengiriman', PengirimanController::class)->only(['index', 'edit', 'update', 'destroy']);

    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan');
});
