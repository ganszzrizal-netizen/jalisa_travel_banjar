<?php

use App\Http\Controllers\Petugas\DashboardController;
use App\Http\Controllers\Petugas\PelangganController;
use App\Http\Controllers\Petugas\PengembalianController;
use App\Http\Controllers\Petugas\PenyewaanController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:petugas'])
    ->prefix('petugas')
    ->name('petugas.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('penyewaan', [PenyewaanController::class, 'index'])->name('penyewaan.index');
        Route::get('penyewaan/{penyewaan}', [PenyewaanController::class, 'show'])->name('penyewaan.show');
        Route::patch('penyewaan/{penyewaan}/setujui', [PenyewaanController::class, 'setujui'])->name('penyewaan.setujui');
        Route::patch('penyewaan/{penyewaan}/tolak', [PenyewaanController::class, 'tolak'])->name('penyewaan.tolak');
        Route::patch('penyewaan/{penyewaan}/mulai', [PenyewaanController::class, 'mulai'])->name('penyewaan.mulai');
        Route::get('penyewaan/{penyewaan}/surat', [PenyewaanController::class, 'surat'])->name('penyewaan.surat');

        Route::get('pengembalian', [PengembalianController::class, 'index'])->name('pengembalian.index');
        Route::get('penyewaan/{penyewaan}/pengembalian', [PengembalianController::class, 'create'])->name('pengembalian.create');
        Route::post('penyewaan/{penyewaan}/pengembalian', [PengembalianController::class, 'store'])->name('pengembalian.store');

        Route::get('pelanggan', [PelangganController::class, 'index'])->name('pelanggan.index');
        Route::get('pelanggan/{pelanggan}', [PelangganController::class, 'show'])->name('pelanggan.show');
    });
