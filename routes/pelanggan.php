<?php

use App\Http\Controllers\Pelanggan\DashboardController;
use App\Http\Controllers\Pelanggan\MobilController;
use App\Http\Controllers\Pelanggan\PenyewaanController;
use App\Http\Controllers\Pelanggan\ProfilController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:pelanggan'])
    ->prefix('pelanggan')
    ->name('pelanggan.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('mobil', [MobilController::class, 'index'])->name('mobil.index');
        Route::get('mobil/{mobil}', [MobilController::class, 'show'])->name('mobil.show');

        Route::get('penyewaan', [PenyewaanController::class, 'index'])->name('penyewaan.index');
        Route::get('penyewaan/create', [PenyewaanController::class, 'create'])->name('penyewaan.create');
        Route::post('penyewaan', [PenyewaanController::class, 'store'])->name('penyewaan.store');
        Route::get('penyewaan/{penyewaan}', [PenyewaanController::class, 'show'])->name('penyewaan.show');

        Route::get('profil', [ProfilController::class, 'edit'])->name('profil.edit');
        Route::patch('profil', [ProfilController::class, 'update'])->name('profil.update');
    });
