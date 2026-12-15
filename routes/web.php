<?php

use App\Http\Controllers\Security\SecurityInfraPageController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('welcome');
})->name('home');

Route::middleware(['auth'])->group(function () {
    Route::get('dashboard', function () {
        return Inertia::render('dashboard');
    })->name('dashboard');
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
