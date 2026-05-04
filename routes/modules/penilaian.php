<?php

use App\Http\Controllers\Pengajuan\VerifyPendaftaranSeminarHasilKpController;
use App\Http\Controllers\Penilaian\KonversiMagangKpController;
use App\Http\Controllers\Penilaian\PenilaianController;
use App\Http\Controllers\Penilaian\PenilaianDosenController;
use App\Http\Controllers\Penilaian\PenilaianPembimbingLapanganController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| A. GROUP MAHASISWA
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:mahasiswa'])->group(function () {

    Route::get('/kp/penilaian/pembimbing-lapangan', [PenilaianPembimbingLapanganController::class, 'index'])
        ->name('kp.penilaian.pembimbing-lapangan.index');

    Route::post('/kp/penilaian/pembimbing-lapangan/store', [PenilaianPembimbingLapanganController::class, 'store'])
        ->name('kp.penilaian.pembimbing-lapangan.store');

});

/*
|--------------------------------------------------------------------------
| B. GROUP DOSEN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:dosen'])->group(function () {

    Route::get('/pendaftaran-seminar-hasil-kp/list', [VerifyPendaftaranSeminarHasilKpController::class, 'indexDosen'])
        ->name('penilaian-dosen.index');

    Route::get('/seminar-hasil-kp-dosen/{kpCase}', [PenilaianDosenController::class, 'show'])
        ->name('penilaian-dosen.show');

    Route::get('/seminar-hasil-kp-dosen/{kpCase}/view/file/{type}', [PenilaianDosenController::class, 'viewFile'])
        ->name('penilaian-dosen.view-file');

    Route::post('/seminar-hasil-kp-dosen/{kpCase}', [PenilaianDosenController::class, 'store'])
        ->name('penilaian-dosen.store');
});

/*
|--------------------------------------------------------------------------
| C. GROUP KOORPRO/TENDIK - VIEW ALL PENILAIAN (READONLY)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:koorpro|tendik'])->group(function () {

    Route::get('/kp/penilaian', [PenilaianController::class, 'dashboard'])
        ->name('kp.penilaian.index');

    Route::post('/kp/penilaian/{kpCase}/finalize', [PenilaianController::class, 'finalizeStatus'])
        ->name('kp.penilaian.finalize');

    Route::post('/kp/penilaian/{kpCase}/unfinalize', [PenilaianController::class, 'unfinalizeStatus'])
        ->name('kp.penilaian.unfinalize');

    Route::get('/konversi-magang-kp', [KonversiMagangKpController::class, 'index'])
        ->name('konversi-magang-kp.index');

    Route::post('/konversi-magang-kp', [KonversiMagangKpController::class, 'store'])
        ->name('konversi-magang-kp.store');

});
