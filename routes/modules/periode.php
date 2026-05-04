<?php

use App\Enums\UserRole;
use App\Http\Controllers\Periode\JadwalController;
use App\Http\Controllers\Periode\PeriodeController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:' . UserRole::KOORPRO->value . '|' . UserRole::TENDIK->value])->group(function () {
        
    // --- Routes Manajemen Periode ---
    Route::get('/kp/periode', [PeriodeController::class, 'index'])->name('periode.index');
    Route::post('/kp/periode/store', [PeriodeController::class, 'store'])->name('periode.store');
    Route::put('/kp/periode/update/{periode}', [PeriodeController::class, 'update'])->name('periode.update');
    Route::delete('/kp/periode/destroy/{periode}', [PeriodeController::class, 'destroy'])->name('periode.destroy');
    
    // --- Routes Manajemen Jadwal ---
    Route::put('/kp/periode/jadwal/update/{jadwal}', [JadwalController::class, 'update'])->name('periode.jadwal.update');
    Route::delete('/kp/periode/jadwal/destroy/{jadwal}', [JadwalController::class, 'destroy'])->name('periode.jadwal.destroy');
});
