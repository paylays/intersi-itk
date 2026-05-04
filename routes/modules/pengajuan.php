<?php

use App\Enums\UserRole;
use App\Http\Controllers\Pengajuan\PendaftaranKpController;
use App\Http\Controllers\Pengajuan\PendaftaranSeminarHasilKpController;
use App\Http\Controllers\Pengajuan\SuratPermohonanKpController;
use App\Http\Controllers\Pengajuan\VerifyPendaftaranKpController;
use App\Http\Controllers\Pengajuan\VerifyPendaftaranSeminarHasilKpController;
use App\Http\Controllers\Pengajuan\VerifySuratPermohonanKpController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:'.UserRole::MAHASISWA->value])->group(function () {

    // Routes Pendaftaran KP
    Route::get('/kp/pendaftaran', [PendaftaranKpController::class, 'index'])
        ->name('kp.pendaftaran.index');

    Route::post('/kp/pendaftaran/store', [PendaftaranKpController::class, 'store'])
        ->name('kp.pendaftaran.store');

    Route::put('/kp/pendaftaran/{pendaftaranKp}', [PendaftaranKpController::class, 'update'])
        ->name('kp.pendaftaran.update');

    Route::get('/kp/pendaftaran/search-mitra', [PendaftaranKpController::class, 'searchMitra'])
        ->name('kp.pendaftaran.search-mitra');

    // Routes Surat Permohonan KP
    Route::get('/kp/surat-permohonan', [SuratPermohonanKpController::class, 'index'])
        ->name('kp.surat.permohonan.index');

    Route::post('/kp/surat-permohonan', [SuratPermohonanKpController::class, 'store'])
        ->name('kp.surat.permohonan.store');

    Route::put('/kp/surat-permohonan/{suratPermohonanKp}', [SuratPermohonanKpController::class, 'update'])
        ->name('kp.surat.permohonan.update');

    Route::post('/kp/surat-permohonan/{suratPermohonanKp}/request', [SuratPermohonanKpController::class, 'request'])
        ->name('kp.surat.permohonan.request');

    // Pendaftaran Seminar Hasil KP
    Route::get('/pendaftaran-seminar-hasil-kp', [PendaftaranSeminarHasilKpController::class, 'index'])
        ->name('pendaftaran-seminar-hasil-kp.index');

    Route::post('/pendaftaran-seminar-hasil-kp', [PendaftaranSeminarHasilKpController::class, 'store'])
        ->name('pendaftaran-seminar-hasil-kp.store');

    Route::put('/pendaftaran-seminar-hasil-kp/{pendaftaranSeminarHasilKp}', [PendaftaranSeminarHasilKpController::class, 'update'])
        ->name('pendaftaran-seminar-hasil-kp.update');

});

Route::middleware(['auth', 'role:'.UserRole::TENDIK->value.'|'.UserRole::KOORPRO->value])->group(function () {

    // Routes Verifikasi Pendaftaran KP
    Route::get('/kp/verifikasi/pendaftaran', [VerifyPendaftaranKpController::class, 'index'])
        ->name('kp.verifikasi.pendaftaran.index');

    Route::post('/kp/verifikasi/pendaftaran/{pendaftaranKp}/verify', [VerifyPendaftaranKpController::class, 'verify'])
        ->name('kp.verifikasi.pendaftaran.verify');

    Route::post('/kp/verifikasi/pendaftaran/{pendaftaranKp}/update-status-kp', [VerifyPendaftaranKpController::class, 'updateStatusKp'])
        ->name('kp.verifikasi.pendaftaran.update-status-kp');

    Route::delete('/kp/verifikasi/pendaftaran/{pendaftaranKp}/destroy', [VerifyPendaftaranKpController::class, 'destroy'])
        ->name('kp.verifikasi.pendaftaran.destroy');

    // Routes Verifikasi Surat Permohonan KP
    Route::get('/kp/verifikasi/surat-permohonan', [VerifySuratPermohonanKpController::class, 'index'])
        ->name('kp.verifikasi.surat.permohonan.index');

    Route::post('/kp/verifikasi/surat-permohonan/{suratPermohonanKp}/verify', [VerifySuratPermohonanKpController::class, 'verify'])
        ->name('kp.verifikasi.surat.permohonan.verify');

    // Verifikasi Pendaftaran Seminar Hasil KP
    Route::get('/verifikasi/pendaftaran-seminar-hasil-kp', [VerifyPendaftaranSeminarHasilKpController::class, 'index'])
        ->name('kp.verifikasi.pendaftaran.seminar.hasil.index');

    Route::post('/verifikasi/pendaftaran-seminar-hasil-kp/{pendaftaranSeminarHasilKp}/verify', [VerifyPendaftaranSeminarHasilKpController::class, 'verify'])
        ->name('kp.verifikasi.pendaftaran.seminar.hasil.verify');

    Route::delete('/verifikasi/pendaftaran-seminar-hasil-kp/{pendaftaranSeminarHasilKp}', [VerifyPendaftaranSeminarHasilKpController::class, 'destroy'])
        ->name('kp.verifikasi.pendaftaran.seminar.hasil.destroy');
});
