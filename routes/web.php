<?php

use App\Http\Controllers\Identity\DeviceSessionController;
use App\Http\Controllers\Identity\MfaController;
use App\Http\Controllers\Identity\PengaturanPageController;
use App\Http\Controllers\Security\SecurityInfraPageController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('welcome');
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', function () {
        return Inertia::render('dashboard');
    })->name('dashboard');

    Route::prefix('app/settings')->name('app.settings')->group(function () {
        Route::get('/', [PengaturanPageController::class, 'index']);
        Route::post('/mfa/setup', [MfaController::class, 'setup'])
            ->middleware('throttle:api-write')
            ->name('.mfa.setup');
        Route::post('/mfa/confirm', [MfaController::class, 'confirm'])
            ->middleware('throttle:api-write')
            ->name('.mfa.confirm');
        Route::delete('/mfa', [MfaController::class, 'destroy'])
            ->middleware('throttle:api-write')
            ->name('.mfa.destroy');
        Route::delete('/sessions', [DeviceSessionController::class, 'destroyOthers'])
            ->middleware('throttle:api-write')
            ->name('.sessions.destroy_others');
        Route::delete('/sessions/{sessionId}', [DeviceSessionController::class, 'destroy'])
            ->middleware('throttle:api-write')
            ->name('.sessions.destroy');
    });
});

Route::middleware(['auth', 'verified'])->prefix('admin/security-and-infra')->name('admin.security.')->group(function () {
    Route::get('/', [SecurityInfraPageController::class, 'index'])->name('index');
    Route::post('/backups', [SecurityInfraPageController::class, 'createBackup'])
        ->middleware('throttle:security-admin')
        ->name('backups.store');
    Route::post('/restores/verify', [SecurityInfraPageController::class, 'verifyRestore'])
        ->middleware('throttle:security-admin')
        ->name('restores.verify');
    Route::post('/rate-limits/reset', [SecurityInfraPageController::class, 'resetRateLimit'])
        ->middleware('throttle:security-admin')
        ->name('rate-limits.reset');
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
