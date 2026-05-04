<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Master\DosenController;
use App\Http\Controllers\Master\MahasiswaController;
use App\Enums\UserRole;

/*
|--------------------------------------------------------------------------
| Master Data Routes
|--------------------------------------------------------------------------
|
| Routes untuk pengelolaan data master seperti Dosen dan Mahasiswa.
| Diakses oleh: Koorpro dan Tendik.
|
*/

Route::middleware(['auth', 'role:' . UserRole::KOORPRO->value])
    ->prefix('data')
    ->name('master.')
    ->group(function () {
        Route::get('mahasiswa/template', [MahasiswaController::class, 'downloadTemplate'])->name('mahasiswa.template');
        Route::post('mahasiswa/import', [MahasiswaController::class, 'import'])->name('mahasiswa.import');

        Route::resource('dosen', DosenController::class);
        Route::resource('mahasiswa', MahasiswaController::class);    
    });
