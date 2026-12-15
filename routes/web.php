<?php

use App\Http\Controllers\Identity\AccountDeletionController;
use App\Http\Controllers\Identity\AkunAksesPageController;
use App\Http\Controllers\Identity\ConsentController;
use App\Http\Controllers\Identity\DeviceSessionController;
use App\Http\Controllers\Identity\MfaController;
use App\Http\Controllers\Identity\PengaturanPageController;
use App\Http\Controllers\Identity\ProfileSettingsController;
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
        Route::patch('/profile', [ProfileSettingsController::class, 'update'])
            ->middleware('throttle:api-write')
            ->name('.profile.update');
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
        Route::post('/consents', [ConsentController::class, 'store'])
            ->middleware('throttle:api-write')
            ->name('.consents.store');
        Route::delete('/consents/{purpose}', [ConsentController::class, 'destroy'])
            ->middleware('throttle:api-write')
            ->name('.consents.destroy');
        Route::post('/account-deletion', [AccountDeletionController::class, 'store'])
            ->middleware('throttle:api-write')
            ->name('.deletion.request');
        Route::delete('/account-deletion', [AccountDeletionController::class, 'destroy'])
            ->middleware('throttle:api-write')
            ->name('.deletion.cancel');
    });
});

Route::middleware(['auth', 'verified'])->prefix('admin/akun-and-akses')->name('admin.accounts.')->group(function () {
    Route::get('/', [AkunAksesPageController::class, 'index'])->name('index');
    Route::post('/roles', [AkunAksesPageController::class, 'storeRole'])
        ->middleware('throttle:security-admin')
        ->name('roles.store');
    Route::put('/roles/{role}/permissions', [AkunAksesPageController::class, 'syncRolePermissions'])
        ->middleware('throttle:security-admin')
        ->name('roles.permissions.sync');
    Route::post('/global-assignments', [AkunAksesPageController::class, 'assignGlobalRole'])
        ->middleware('throttle:security-admin')
        ->name('global_assignments.store');
    Route::delete('/global-assignments', [AkunAksesPageController::class, 'revokeGlobalRole'])
        ->middleware('throttle:security-admin')
        ->name('global_assignments.destroy');
    Route::post('/tenant-assignments', [AkunAksesPageController::class, 'assignTenantRole'])
        ->middleware('throttle:security-admin')
        ->name('tenant_assignments.store');
    Route::delete('/tenant-assignments', [AkunAksesPageController::class, 'revokeTenantRole'])
        ->middleware('throttle:security-admin')
        ->name('tenant_assignments.destroy');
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
