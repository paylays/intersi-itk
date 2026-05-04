<?php

use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

use App\Http\Controllers\Auth\ProfileController;
use App\Http\Controllers\GlobalExportController;
use App\Http\Controllers\NotificationController;

// --- Landing & Auth ---
Route::get('/', function () {
    return Inertia::render('Auth/Login', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

// --- Authenticated Group ---
Route::middleware(['auth'])->group(function () {

    // 1. Include Dashboard Routes
    require __DIR__.'/modules/dashboard.php';

    // 2. Include Modules Master Data
    require __DIR__.'/modules/master.php';

    // 3. Include Modules Periode KP
    require __DIR__.'/modules/periode.php';

    // 3. Include Modules Pengajuan
    require __DIR__.'/modules/pengajuan.php'; 

    // 4. Include Modules Bimbingan
    require __DIR__.'/modules/bimbingan.php'; 

    // 5. Include Modules Dokumen KP (Proposal & Laporan)
    require __DIR__.'/modules/dokumen.php';

    // 6. Include Modules PDF (Centralized)
    require __DIR__.'/modules/pdf.php';

    // 7. Include Modules Penilaian
    require __DIR__.'/modules/penilaian.php';

    // 8. Include Modules Sumber Daya
    require __DIR__.'/modules/sumber-daya.php';

    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'ProfilePage'])->name('profile');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
    Route::post('/profile/assets/update', [ProfileController::class, 'updateAssets'])->name('profile.assets.update');
    Route::delete('/profile/assets/delete', [ProfileController::class, 'deleteAssets'])->name('profile.assets.delete');

    // Export Document Routes
    Route::get('export/{type}', GlobalExportController::class)->name('global.export');

    // Notification Routes    
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])
        ->name('notifications.markAsRead');
    
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])
        ->name('notifications.markAllAsRead');
});

// --- Auth Routes (Breeze) ---
require __DIR__.'/auth.php';
