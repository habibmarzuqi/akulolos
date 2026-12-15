<?php

namespace App\Policies;

use App\Domain\Security\Contracts\PermissionResolver;
use App\Models\User;

class CmsPolicy
{
    public function __construct(
        private readonly PermissionResolver $permissions,
    ) {}

    public function manageHomepage(User $user): bool
    {
        return $this->permissions->hasPermission($user, 'm02.homepage');
    }

    public function manageLandingPage(User $user): bool
    {
        return $this->permissions->hasPermission($user, 'm02.landing-page');
    }

    public function manageCatalog(User $user): bool
    {
        return $this->permissions->hasPermission($user, 'm02.katalog');
    }

    public function manageArticles(User $user): bool
    {
        return $this->permissions->hasPermission($user, 'm02.artikel');
    }

    public function manageFaq(User $user): bool
    {
        return $this->permissions->hasPermission($user, 'm02.faq');
    }

    public function viewAny(User $user): bool
    {
        return $this->permissions->hasPermission($user, 'm02.homepage')
            || $this->permissions->hasPermission($user, 'm02.landing-page')
            || $this->permissions->hasPermission($user, 'm02.katalog')
            || $this->permissions->hasPermission($user, 'm02.artikel')
            || $this->permissions->hasPermission($user, 'm02.faq')
            || $this->permissions->hasPermission($user, 'm02.seo')
            || $this->permissions->hasPermission($user, 'm02.banner')
            || $this->permissions->hasPermission($user, 'm02.testimoni')
            || $this->permissions->hasPermission($user, 'm02.media-library')
            || $this->permissions->hasPermission($user, 'm02.pencarian');
    }

    public function manageSeo(User $user): bool
    {
        return $this->permissions->hasPermission($user, 'm02.seo');
    }

    public function manageBanners(User $user): bool
    {
        return $this->permissions->hasPermission($user, 'm02.banner');
    }

    public function manageTestimonials(User $user): bool
    {
        return $this->permissions->hasPermission($user, 'm02.testimoni');
    }

    public function manageMediaLibrary(User $user): bool
    {
        return $this->permissions->hasPermission($user, 'm02.media-library');
    }

    public function manageSearch(User $user): bool
    {
        return $this->permissions->hasPermission($user, 'm02.pencarian');
    }
}
