<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KegiatanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BidangController;
use App\Http\Controllers\KegiatanExportController;


Route::middleware(['auth', 'verified'])->group(function () {
    
    // Dashboard utama
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Profil user
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Kegiatan
    Route::get('/kegiatan', [KegiatanController::class, 'index'])->name('kegiatan.index');
    Route::get('/kegiatan/create', [KegiatanController::class, 'create'])->name('kegiatan.create');
    Route::post('/kegiatan', [KegiatanController::class, 'store'])->name('kegiatan.store');
    Route::get('/kegiatan/export', [KegiatanExportController::class, 'export'])->name('kegiatan.export');
    Route::get('/kegiatan/{id}', [KegiatanController::class, 'show'])->name('kegiatan.show');
    Route::get('/kegiatan/{id}/edit', [KegiatanController::class, 'edit'])->name('kegiatan.edit');
    Route::put('/kegiatan/{id}', [KegiatanController::class, 'update'])->name('kegiatan.update');
    Route::delete('/kegiatan/{id}', [KegiatanController::class, 'destroy'])->name('kegiatan.destroy');

    Route::resource('bidang', \App\Http\Controllers\BidangController::class);

    Route::put('/kegiatan/{id}/review', [KegiatanController::class, 'updateReview'])->name('kegiatan.updateReview');
    // Route::get('/kegiatan/export', [KegiatanController::class, 'export'])->name('kegiatan.export');

    Route::get('/notifikasi', [KegiatanController::class, 'getNotifikasi'])->name('notifikasi');
    Route::get('/notifikasi-belum-review', [KegiatanController::class, 'getNotifikasiBelumReview']);

    
});

require __DIR__.'/auth.php';
