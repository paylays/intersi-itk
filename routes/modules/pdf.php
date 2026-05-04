<?php

use App\Http\Controllers\Pdf\FormKp001PdfController;
use App\Http\Controllers\Pdf\FormKp003PdfController;
use App\Http\Controllers\Pdf\FormKp004PdfController;
use App\Http\Controllers\Pdf\FormKp005PdfController;
use App\Http\Controllers\Pdf\FormKp006PdfController;
use App\Http\Controllers\Pdf\FormKp007PdfController;
use App\Http\Controllers\Pdf\LaporanPdfController;
use App\Http\Controllers\Pdf\PendaftaranSeminarHasilKpPdfController;
use App\Http\Controllers\Pdf\ProposalPdfController;
use App\Http\Controllers\Pdf\SuratPengantarPdfController;
use App\Http\Controllers\Pdf\SuratPermohonanKpPdfController;
use App\Http\Controllers\Pdf\SuratPermohonanPdfController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| PDF Routes (Centralized)
|--------------------------------------------------------------------------
| Semua operasi PDF (view, generate, download) terpusat di sini
| untuk memudahkan pengelolaan dan modifikasi
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->group(function () {

    // Routes Proposal
    Route::middleware(['role:mahasiswa'])->group(function () {
        Route::get('/pdf/proposal/{proposal}/view', [ProposalPdfController::class, 'view'])
            ->name('pdf.proposal.view');
        Route::get('/pdf/proposal/{proposal}/download', [ProposalPdfController::class, 'downloadLembarPengesahan'])
            ->name('pdf.proposal.download');
    });

    Route::middleware(['role:dosen|koorpro'])->group(function () {
        Route::get('/pdf/proposal/verify/{proposal}/view', [ProposalPdfController::class, 'view'])
            ->name('pdf.proposal.verify.view');
        Route::get('/pdf/proposal/verify/{proposal}/download', [ProposalPdfController::class, 'downloadLembarPengesahan'])
            ->name('pdf.proposal.verify.download');
    });

    // Routes Laporan
    Route::middleware(['role:mahasiswa'])->group(function () {
        Route::get('/pdf/laporan/{laporan}/view', [LaporanPdfController::class, 'view'])
            ->name('pdf.laporan.view');
        Route::get('/pdf/laporan/{laporan}/download', [LaporanPdfController::class, 'downloadLembarPengesahan'])
            ->name('pdf.laporan.download');
    });

    Route::middleware(['role:dosen|koorpro'])->group(function () {
        Route::get('/pdf/laporan/verify/{laporan}/view', [LaporanPdfController::class, 'view'])
            ->name('pdf.laporan.verify.view');
        Route::get('/pdf/laporan/verify/{laporan}/download', [LaporanPdfController::class, 'downloadLembarPengesahan'])
            ->name('pdf.laporan.verify.download');
    });

    // Routes Dokumentasi Surat Permohonan KP (Admin/Tendik)
    Route::middleware(['role:tendik|koorpro'])->group(function () {
        Route::post('/pdf/{suratPermohonanKp}/generate/suratpermohonankp', [SuratPermohonanPdfController::class, 'generate'])
            ->name('pdf.generate.surat-permohonan-kp');
        Route::post('/pdf/{suratPermohonanKp}/generate/suratpengantarkp', [SuratPengantarPdfController::class, 'generate'])
            ->name('pdf.generate.surat-pengantar-kp');
    });

    // Routes PDF View Upload
    Route::middleware(['role:mahasiswa|tendik|koorpro'])->group(function () {
        Route::get('/pdf/surat-permohonan-kp/{suratPermohonanKp}/view/{type}', [SuratPermohonanKpPdfController::class, 'viewFile'])
            ->name('pdf.surat-permohonan-kp.view-file');
        Route::get('/pdf/seminar-hasil-kp/{pendaftaranSeminarHasilKp}/view/{type}', [PendaftaranSeminarHasilKpPdfController::class, 'viewFile'])
            ->name('pdf.pendaftaran.seminar.hasil.kp.view-file');
    });

    // Routes PDF Form KP
    Route::middleware(['role:mahasiswa'])->group(function () {
        // Form KP-001
        Route::get('/pdf/form-kp001/view', [FormKp001PdfController::class, 'view'])
            ->name('pdf.view.form-kp001');

        // Form KP-003
        Route::get('/pdf/form-kp003/view', [FormKp003PdfController::class, 'view'])
            ->name('pdf.view.form-kp003');

        // Form KP-004
        Route::get('/pdf/form-kp004/view', [FormKp004PdfController::class, 'view'])
            ->name('pdf.view.form-kp004');

        // Form KP-007
        Route::get('/pdf/form-kp007/view', [FormKp007PdfController::class, 'view'])
            ->name('pdf.view.form-kp007');
    });

    // Routes Penilaian (Dosen/Admin)
    Route::middleware(['role:dosen|koorpro|tendik'])->group(function () {
        Route::get('/pdf/form-kp005/view/{kpCase}', [FormKp005PdfController::class, 'view'])
            ->name('pdf.view.form-kp005');
    });

    Route::middleware(['role:koorpro|tendik'])->group(function () {
        Route::get('/pdf/form-kp006/view/{kpCase}', [FormKp006PdfController::class, 'view'])
            ->name('pdf.view.form-kp006');
    });

});
