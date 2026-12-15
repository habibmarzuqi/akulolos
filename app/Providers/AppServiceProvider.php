<?php

namespace App\Providers;

use App\Domain\Identity\Services\DbPermissionResolver;
use App\Domain\Security\Actions\RateLimitAction;
use App\Domain\Security\Contracts\PermissionResolver;
use App\Models\User;
use App\Policies\CmsPolicy;
use App\Policies\MasterDataPolicy;
use App\Policies\RbacPolicy;
use App\Policies\SecurityPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(PermissionResolver::class, DbPermissionResolver::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        RateLimitAction::registerLimiters();

        Gate::define('security.viewAny', [SecurityPolicy::class, 'viewAny']);
        Gate::define('m21.enkripsi', fn (User $user): bool => app(PermissionResolver::class)->hasPermission($user, 'm21.enkripsi'));
        Gate::define('m21.secrets', fn (User $user): bool => app(PermissionResolver::class)->hasPermission($user, 'm21.secrets'));
        Gate::define('m21.backup', fn (User $user): bool => app(PermissionResolver::class)->hasPermission($user, 'm21.backup'));
        Gate::define('m21.restore', fn (User $user): bool => app(PermissionResolver::class)->hasPermission($user, 'm21.restore'));
        Gate::define('m21.rate-limit', fn (User $user): bool => app(PermissionResolver::class)->hasPermission($user, 'm21.rate-limit'));
        Gate::define('rbac.viewAny', [RbacPolicy::class, 'viewAny']);
        Gate::define('m01.rbac', fn (User $user): bool => app(PermissionResolver::class)->hasPermission($user, 'm01.rbac'));
        Gate::define('m02.homepage', [CmsPolicy::class, 'manageHomepage']);
        Gate::define('m02.landing-page', [CmsPolicy::class, 'manageLandingPage']);
        Gate::define('m02.katalog', [CmsPolicy::class, 'manageCatalog']);
        Gate::define('m02.artikel', [CmsPolicy::class, 'manageArticles']);
        Gate::define('m02.faq', [CmsPolicy::class, 'manageFaq']);
        Gate::define('cms.viewAny', [CmsPolicy::class, 'viewAny']);
        Gate::define('m02.seo', [CmsPolicy::class, 'manageSeo']);
        Gate::define('m02.banner', [CmsPolicy::class, 'manageBanners']);
        Gate::define('m02.testimoni', [CmsPolicy::class, 'manageTestimonials']);
        Gate::define('m02.media-library', [CmsPolicy::class, 'manageMediaLibrary']);
        Gate::define('m02.pencarian', [CmsPolicy::class, 'manageSearch']);
        Gate::define('master_data.viewAny', [MasterDataPolicy::class, 'viewAny']);
        Gate::define('m03.program', [MasterDataPolicy::class, 'manageProgram']);
    }
}
