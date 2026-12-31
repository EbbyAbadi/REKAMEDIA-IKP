<?php

use App\Http\Controllers\{DashboardController, KategoriController, PlatformController,
    ProfileController, PublikasiController, UserController};
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/publikasi', [PublikasiController::class, 'index'])->name('publikasi.index');
    Route::get('/publikasi/cetak', [PublikasiController::class, 'cetak'])->name('publikasi.cetak');

    Route::middleware('role:staff,admin')->group(function () {
        Route::resource('publikasi', PublikasiController::class)
            ->parameters(['publikasi' => 'publikasi'])
            ->except(['index', 'show']);
    });

    Route::middleware('role:admin')->group(function () {
        Route::resource('platform', PlatformController::class)->only(['index', 'store', 'destroy']);
        Route::resource('kategori', KategoriController::class)->only(['index', 'store', 'destroy']);
        Route::resource('user', UserController::class)->only(['index', 'store']);
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

require __DIR__.'/auth.php';