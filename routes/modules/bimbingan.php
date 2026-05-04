<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Bimbingan\BimbinganController;
use App\Http\Controllers\Bimbingan\VerifyBimbinganController;
use App\Http\Controllers\Bimbingan\PenentuanPembimbingController;

/*
|--------------------------------------------------------------------------
| A. GROUP MAHASISWA (Info Pembimbing & Catatan Bimbingan)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:mahasiswa'])->group(function () {
    Route::get('/bimbingan', [BimbinganController::class, 'index'])
        ->name('bimbingan.mahasiswa.index');
    Route::post('/bimbingan', [BimbinganController::class, 'store'])
        ->name('bimbingan.mahasiswa.store');
    Route::put('/bimbingan/update/{bimbingan}', [BimbinganController::class, 'update'])
        ->name('bimbingan.mahasiswa.update');
    Route::delete('/bimbingan/destroy/{bimbingan}', [BimbinganController::class, 'destroy'])
        ->name('bimbingan.mahasiswa.destroy');
});

/*
|--------------------------------------------------------------------------
| B. GROUP DOSEN (Daftar Bimbingan)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:dosen'])->group(function () {
    Route::get('/verifikasi/bimbingan', [VerifyBimbinganController::class, 'index'])
        ->name('bimbingan.dosen.index');
    Route::get('/verifikasi/bimbingan/{kpCase}', [VerifyBimbinganController::class, 'show'])
        ->name('bimbingan.dosen.show');
    Route::post('/verifikasi/bimbingan/{bimbingan}/approve', [VerifyBimbinganController::class, 'approve'])
        ->name('bimbingan.dosen.approve');
});

/*
|--------------------------------------------------------------------------
| C. GROUP TENDIK & KOORPRO (Penentuan Pembimbing)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:tendik|koorpro'])->group(function () {
    Route::get('/penentuan-pembimbing', [PenentuanPembimbingController::class, 'index'])
        ->name('penentuan-pembimbing.index');
        
    Route::post('/penentuan-pembimbing/update', [PenentuanPembimbingController::class, 'update'])
        ->name('penentuan-pembimbing.update');

    Route::post('/penentuan-pembimbing/draft-assign', [PenentuanPembimbingController::class, 'draftAssign'])
        ->name('penentuan-pembimbing.draft-assign');
    
    Route::post('/penentuan-pembimbing/publish', [PenentuanPembimbingController::class, 'publish'])
        ->name('penentuan-pembimbing.publish');
});
