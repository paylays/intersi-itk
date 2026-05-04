<?php

use App\Http\Controllers\Dokumen\LaporanKpController;
use App\Http\Controllers\Dokumen\ProposalKpController;
use App\Http\Controllers\Dokumen\VerifyDokumenController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified'])->group(function () {

    Route::middleware(['role:mahasiswa'])->group(function () {

        // Routes Pengajuan Proposal
        Route::get('/proposal', [ProposalKpController::class, 'index'])->name('proposal.index');
        Route::post('/proposal', [ProposalKpController::class, 'store'])->name('proposal.store');

        // Routes Pengajuan Laporan
        Route::get('/laporan', [LaporanKpController::class, 'index'])->name('laporan.index');
        Route::post('/laporan', [LaporanKpController::class, 'store'])->name('laporan.store');
    });

    Route::middleware('role:dosen|koorpro')->group(function () {

        // Routes Verifikasi Dokumen Proposal dan Laporan
        Route::get('/kp/verifikasi/dokumen', [VerifyDokumenController::class, 'index'])->name('kp.verifikasi.dokumen.index');
        Route::patch('/kp/verifikasi/proposal/{proposal}', [ProposalKpController::class, 'verify'])->name('kp.proposal.verify');
        Route::patch('/kp/verifikasi/laporan/{laporan}', [LaporanKpController::class, 'verify'])->name('kp.laporan.verify');
    });

});
