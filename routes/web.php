<?php

use App\Http\Controllers\Cms\ArtikelController;
use App\Http\Controllers\Cms\BannerController;
use App\Http\Controllers\Cms\FaqController;
use App\Http\Controllers\Cms\HomepageController;
use App\Http\Controllers\Cms\KatalogController;
use App\Http\Controllers\Cms\LandingPageController;
use App\Http\Controllers\Cms\MediaLibraryController;
use App\Http\Controllers\Cms\PencarianController;
use App\Http\Controllers\Cms\PwaController;
use App\Http\Controllers\Cms\SeoAndCmsPageController;
use App\Http\Controllers\Cms\TestimoniController;
use App\Http\Controllers\Identity\AccountDeletionController;
use App\Http\Controllers\Identity\AkunAksesPageController;
use App\Http\Controllers\Identity\ConsentController;
use App\Http\Controllers\Identity\DeviceSessionController;
use App\Http\Controllers\Identity\MfaController;
use App\Http\Controllers\Identity\PengaturanPageController;
use App\Http\Controllers\Identity\ProfileSettingsController;
use App\Http\Controllers\MasterData\MasterDataPageController;
use App\Http\Controllers\MasterData\ProgramController;
use App\Http\Controllers\Security\SecurityInfraPageController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', [HomepageController::class, 'index'])->name('home');
Route::get('/programs', [KatalogController::class, 'index'])->name('programs.index');
Route::get('/programs/{slug}', [LandingPageController::class, 'show'])->name('programs.show');
Route::get('/articles', [ArtikelController::class, 'index'])->name('articles.index');
Route::get('/articles/{slug}', [ArtikelController::class, 'show'])->name('articles.show');
Route::get('/faq', [FaqController::class, 'index'])->name('faq.index');
Route::get('/search', [PencarianController::class, 'index'])->name('search.index');
Route::get('/sitemap.xml', [SeoAndCmsPageController::class, 'sitemap'])->name('sitemap.xml');
Route::get('/manifest.webmanifest', [PwaController::class, 'manifest'])->name('pwa.manifest');
Route::get('/sw.js', [PwaController::class, 'serviceWorker'])->name('pwa.sw');
Route::get('/offline', [PwaController::class, 'offline'])->name('pwa.offline');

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

    Route::post('/app/testimonials', [TestimoniController::class, 'submit'])
        ->middleware('throttle:api-write')
        ->name('app.testimonials.store');
});

Route::middleware(['auth', 'verified'])->prefix('admin/master-data')->name('admin.master_data.')->group(function () {
    Route::get('/', [MasterDataPageController::class, 'index'])->name('index');
    Route::post('/programs', [ProgramController::class, 'store'])
        ->middleware('throttle:security-admin')
        ->name('programs.store');
    Route::put('/programs/{program}', [ProgramController::class, 'update'])
        ->middleware('throttle:security-admin')
        ->name('programs.update');
    Route::delete('/programs/{program}', [ProgramController::class, 'destroy'])
        ->middleware('throttle:security-admin')
        ->name('programs.destroy');
});

Route::middleware(['auth', 'verified'])->prefix('admin/website-and-cms')->name('admin.cms.')->group(function () {
    Route::get('/', [SeoAndCmsPageController::class, 'index'])->name('index');
    Route::put('/seo', [SeoAndCmsPageController::class, 'saveSeoDraft'])
        ->middleware('throttle:api-write')
        ->name('seo.draft');
    Route::post('/seo/publish', [SeoAndCmsPageController::class, 'publishSeo'])
        ->middleware('throttle:api-write')
        ->name('seo.publish');
    Route::put('/homepage', [HomepageController::class, 'saveDraft'])
        ->middleware('throttle:api-write')
        ->name('homepage.draft');
    Route::post('/homepage/publish', [HomepageController::class, 'publish'])
        ->middleware('throttle:api-write')
        ->name('homepage.publish');
    Route::put('/landing-pages/{slug}', [LandingPageController::class, 'saveDraft'])
        ->middleware('throttle:api-write')
        ->name('landing_pages.draft');
    Route::post('/landing-pages/{slug}/publish', [LandingPageController::class, 'publish'])
        ->middleware('throttle:api-write')
        ->name('landing_pages.publish');
    Route::put('/catalog', [KatalogController::class, 'saveDraft'])
        ->middleware('throttle:api-write')
        ->name('catalog.draft');
    Route::post('/catalog/publish', [KatalogController::class, 'publish'])
        ->middleware('throttle:api-write')
        ->name('catalog.publish');
    Route::post('/articles', [ArtikelController::class, 'store'])
        ->middleware('throttle:api-write')
        ->name('articles.store');
    Route::put('/articles/{article}', [ArtikelController::class, 'update'])
        ->middleware('throttle:api-write')
        ->name('articles.update');
    Route::post('/articles/{article}/publish', [ArtikelController::class, 'publish'])
        ->middleware('throttle:api-write')
        ->name('articles.publish');
    Route::put('/faqs/{category}', [FaqController::class, 'saveDraft'])
        ->middleware('throttle:api-write')
        ->name('faqs.draft');
    Route::post('/faqs/{category}/publish', [FaqController::class, 'publish'])
        ->middleware('throttle:api-write')
        ->name('faqs.publish');
    Route::post('/banners', [BannerController::class, 'store'])
        ->middleware('throttle:api-write')
        ->name('banners.store');
    Route::put('/banners/{banner}', [BannerController::class, 'update'])
        ->middleware('throttle:api-write')
        ->name('banners.update');
    Route::post('/testimonials', [TestimoniController::class, 'storeAdmin'])
        ->middleware('throttle:api-write')
        ->name('testimonials.store');
    Route::post('/testimonials/{page}/moderate', [TestimoniController::class, 'moderate'])
        ->middleware('throttle:api-write')
        ->name('testimonials.moderate');
    Route::post('/media', [MediaLibraryController::class, 'store'])
        ->middleware('throttle:api-write')
        ->name('media.store');
    Route::get('/media/{media}', [MediaLibraryController::class, 'show'])
        ->name('media.show');
    Route::delete('/media/{media}', [MediaLibraryController::class, 'destroy'])
        ->middleware('throttle:api-write')
        ->name('media.destroy');
    Route::post('/search/reindex', [PencarianController::class, 'reindex'])
        ->middleware('throttle:api-write')
        ->name('search.reindex');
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
