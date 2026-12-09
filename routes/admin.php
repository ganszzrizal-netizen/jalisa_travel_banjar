<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\JenisMobilController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\MobilController;
use App\Http\Controllers\Admin\PenyewaanController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('users', UserController::class)->except(['show']);
        Route::resource('jenis-mobil', JenisMobilController::class)
            ->except(['show'])
            ->parameters(['jenis-mobil' => 'jenisMobil']);
        Route::resource('mobil', MobilController::class)->except(['show']);

        Route::get('penyewaan', [PenyewaanController::class, 'index'])->name('penyewaan.index');
        Route::get('penyewaan/{penyewaan}', [PenyewaanController::class, 'show'])->name('penyewaan.show');

        Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('laporan/cetak', [LaporanController::class, 'cetak'])->name('laporan.cetak');
    });
