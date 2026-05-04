<?php

use App\Enums\UserRole;
use App\Http\Controllers\SumberDaya\KatalogKpController;
use App\Http\Controllers\SumberDaya\PanduanKpController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->group(function () {
    Route::get('/panduan-kp', [PanduanKpController::class, 'index'])
        ->name('sumber-daya.panduan-kp.index');

    Route::get('/katalog-kp', [KatalogKpController::class, 'index'])
        ->name('sumber-daya.katalog-kp.index');
});

Route::middleware([
    'auth',
    'role:' . UserRole::KOORPRO->value . '|' . UserRole::TENDIK->value,
])->group(function () {
    Route::post('/panduan-kp', [PanduanKpController::class, 'store'])
        ->name('sumber-daya.panduan-kp.store');

    Route::put('/panduan-kp/{panduanKp}', [PanduanKpController::class, 'update'])
        ->name('sumber-daya.panduan-kp.update');

    Route::delete('/panduan-kp/{panduanKp}', [PanduanKpController::class, 'destroy'])
        ->name('sumber-daya.panduan-kp.destroy');

    Route::post('/katalog-kp/sync', [KatalogKpController::class, 'sync'])
        ->name('sumber-daya.katalog-kp.sync');

    Route::get('/katalog-kp/import-template', [KatalogKpController::class, 'downloadTemplate'])
        ->name('sumber-daya.katalog-kp.template');

    Route::post('/katalog-kp/import', [KatalogKpController::class, 'import'])
        ->name('sumber-daya.katalog-kp.import');

    Route::put('/katalog-kp/{katalogKp}', [KatalogKpController::class, 'update'])
        ->name('sumber-daya.katalog-kp.update');

    Route::delete('/katalog-kp/{katalogKp}', [KatalogKpController::class, 'destroy'])
        ->name('sumber-daya.katalog-kp.destroy');
});
