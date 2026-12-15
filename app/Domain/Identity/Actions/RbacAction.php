<?php

namespace App\Domain\Identity\Actions;

use App\Domain\Security\Services\AuditLogger;
use App\Models\Permission;
use App\Models\Role;
use App\Models\Tenant;
use App\Models\TenantMember;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class RbacAction
{
    /**
     * @var array<string, string>
     */
    public const BASELINE_PERMISSIONS = [
        'm21.enkripsi' => 'Kelola dan audit status enkripsi serta TLS',
        'm21.secrets' => 'Audit dan konfigurasi manajemen secrets',
        'm21.backup' => 'Membuat backup terenkripsi',
        'm21.restore' => 'Verifikasi dan uji pemulihan backup',
        'm21.rate-limit' => 'Inspeksi dan reset bucket rate limit',
        'm01.rbac' => 'Kelola role, permission, dan penugasan akses akun',
        'm01.profil' => 'Kelola profil pengguna',
        'm01.consent' => 'Kelola persetujuan privasi pengguna',
        'm01.penghapusan-akun' => 'Kelola permintaan penghapusan akun dan retensi',
        'm02.homepage' => 'Kelola konten draft dan publikasi homepage',
        'm02.landing-page' => 'Kelola konfigurasi draft dan publikasi landing page program',
        'm02.katalog' => 'Kelola pengantar dan kurasi katalog program publik',
        'm02.artikel' => 'Kelola draft dan publikasi terjadwal artikel',
        'm02.faq' => 'Kelola kategori dan pertanyaan bantuan FAQ',
        'm02.seo' => 'Kelola metadata SEO, canonical, dan sitemap publik',
        'm02.banner' => 'Kelola jadwal dan publikasi banner promosi publik',
        'm02.testimoni' => 'Kelola moderasi dan verifikasi testimoni peserta',
        'm02.media-library' => 'Kelola unggah, akses, dan penghapusan aset media CMS',
        'm02.pencarian' => 'Kelola indeks pencarian konten publik',
        'm03.program' => 'Kelola kategori seleksi dan program master data',
    ];

    public function __construct(
        private readonly AuditLogger $audit,
    ) {}

    public function ensureBaselineCatalog(): void
    {
        DB::transaction(function (): void {
            foreach (self::BASELINE_PERMISSIONS as $code => $description) {
                Permission::query()->firstOrCreate(
                    ['code' => $code],
                    ['description' => $description],
                );
            }

            $allPermissionIds = Permission::query()
                ->whereIn('code', array_keys(self::BASELINE_PERMISSIONS))
                ->pluck('id')
                ->all();

            $superAdmin = Role::query()->firstOrCreate([
                'name' => 'super_admin',
                'scope' => 'global',
            ]);
            $superAdmin->permissions()->syncWithoutDetaching($allPermissionIds);

            $securityPermissionIds = Permission::query()
                ->whereIn('code', ['m21.enkripsi', 'm21.secrets', 'm21.backup', 'm21.restore', 'm21.rate-limit'])
                ->pluck('id')
                ->all();
            $securityAdmin = Role::query()->firstOrCreate([
                'name' => 'security_admin',
                'scope' => 'global',
            ]);
            $securityAdmin->permissions()->syncWithoutDetaching($securityPermissionIds);

            Role::query()->firstOrCreate([
                'name' => 'tenant_admin',
                'scope' => 'tenant',
            ]);
        });
    }

    /**
     * @param  list<string>  $permissionCodes
     */
    public function createRole(User $actor, string $name, string $scope, array $permissionCodes = []): Role
    {
        $normalizedName = strtolower(trim($name));
        if ($normalizedName === '') {
            throw new InvalidArgumentException('Nama role tidak boleh kosong.');
        }
        if (! in_array($scope, ['global', 'tenant'], true)) {
            throw new InvalidArgumentException('Scope role tidak valid.');
        }

        $permissionIds = $this->resolvePermissionIds($permissionCodes);

        return DB::transaction(function () use ($actor, $normalizedName, $scope, $permissionIds, $permissionCodes): Role {
            if (Role::query()->where('name', $normalizedName)->where('scope', $scope)->exists()) {
                throw new InvalidArgumentException("Role '{$normalizedName}' pada scope '{$scope}' sudah ada.");
            }

            $role = Role::query()->create([
                'name' => $normalizedName,
                'scope' => $scope,
            ]);

            if ($permissionIds !== []) {
                $role->permissions()->sync($permissionIds);
            }

            $this->audit->log(
                action: 'm01.rbac.role_created',
                resourceType: 'role',
                resourceId: $role->id,
                actor: $actor,
                metadata: [
                    'name' => $role->name,
                    'scope' => $role->scope,
                    'permissions' => array_values($permissionCodes),
                ],
            );

            return $role;
        });
    }

    /**
     * @param  list<string>  $permissionCodes
     */
    public function syncRolePermissions(User $actor, Role $role, array $permissionCodes): Role
    {
        $permissionIds = $this->resolvePermissionIds($permissionCodes);

        return DB::transaction(function () use ($actor, $role, $permissionIds, $permissionCodes): Role {
            if ($role->scope === 'global' && ! in_array('m01.rbac', $permissionCodes, true)) {
                $actorHoldsThisRole = $actor->globalRoles()->where('roles.id', $role->id)->exists();
                if ($actorHoldsThisRole && ! $this->actorHasRbacViaOtherGlobalRole($actor, $role->id)) {
                    throw new InvalidArgumentException('Tidak dapat menghapus izin m01.rbac dari satu-satunya role aktif milik sendiri.');
                }
            }

            $role->permissions()->sync($permissionIds);

            $this->audit->log(
                action: 'm01.rbac.role_permissions_synced',
                resourceType: 'role',
                resourceId: $role->id,
                actor: $actor,
                metadata: [
                    'role_name' => $role->name,
                    'scope' => $role->scope,
                    'permissions' => array_values($permissionCodes),
                ],
            );

            return $role->refresh();
        });
    }

    public function assignGlobalRole(User $actor, User $targetUser, Role $role): void
    {
        if ($role->scope !== 'global') {
            throw new InvalidArgumentException('Hanya role dengan scope global yang dapat ditugaskan secara global.');
        }

        if ($targetUser->status !== 'active') {
            throw new InvalidArgumentException('Role hanya dapat diberikan kepada akun berstatus active.');
        }

        DB::transaction(function () use ($actor, $targetUser, $role): void {
            $targetUser->globalRoles()->syncWithoutDetaching([$role->id]);

            $this->audit->log(
                action: 'm01.rbac.global_role_assigned',
                resourceType: 'user',
                resourceId: $targetUser->id,
                actor: $actor,
                metadata: [
                    'role_id' => $role->id,
                    'role_name' => $role->name,
                ],
            );
        });
    }

    public function revokeGlobalRole(User $actor, User $targetUser, Role $role): void
    {
        if ($role->scope !== 'global') {
            throw new InvalidArgumentException('Role yang dicabut bukan role global.');
        }

        DB::transaction(function () use ($actor, $targetUser, $role): void {
            if (
                $targetUser->id === $actor->id
                && $role->permissions()->where('code', 'm01.rbac')->exists()
                && ! $this->actorHasRbacViaOtherGlobalRole($actor, $role->id)
            ) {
                throw new InvalidArgumentException('Tidak dapat mencabut satu-satunya role yang memberi izin m01.rbac pada akun sendiri.');
            }

            $targetUser->globalRoles()->detach($role->id);

            $this->audit->log(
                action: 'm01.rbac.global_role_revoked',
                resourceType: 'user',
                resourceId: $targetUser->id,
                actor: $actor,
                metadata: [
                    'role_id' => $role->id,
                    'role_name' => $role->name,
                ],
            );
        });
    }

    public function assignTenantRole(User $actor, Tenant $tenant, User $targetUser, Role $role): void
    {
        if ($role->scope !== 'tenant') {
            throw new InvalidArgumentException('Hanya role dengan scope tenant yang dapat ditugaskan pada tenant.');
        }

        if ($tenant->status !== 'active') {
            throw new InvalidArgumentException('Tenant tidak aktif.');
        }

        /** @var TenantMember|null $membership */
        $membership = TenantMember::query()
            ->where('tenant_id', $tenant->id)
            ->where('user_id', $targetUser->id)
            ->where('status', 'active')
            ->first();

        if ($membership === null) {
            throw new InvalidArgumentException('Pengguna bukan anggota aktif pada tenant tersebut.');
        }

        DB::transaction(function () use ($actor, $tenant, $targetUser, $membership, $role): void {
            $membership->roles()->syncWithoutDetaching([$role->id]);

            $this->audit->log(
                action: 'm01.rbac.tenant_role_assigned',
                resourceType: 'tenant_member',
                resourceId: $membership->id,
                actor: $actor,
                metadata: [
                    'tenant_id' => $tenant->id,
                    'target_user_id' => $targetUser->id,
                    'role_id' => $role->id,
                    'role_name' => $role->name,
                ],
            );
        });
    }

    public function revokeTenantRole(User $actor, Tenant $tenant, User $targetUser, Role $role): void
    {
        if ($role->scope !== 'tenant') {
            throw new InvalidArgumentException('Role yang dicabut bukan role tenant.');
        }

        /** @var TenantMember|null $membership */
        $membership = TenantMember::query()
            ->where('tenant_id', $tenant->id)
            ->where('user_id', $targetUser->id)
            ->first();

        if ($membership === null) {
            throw new InvalidArgumentException('Keanggotaan tenant tidak ditemukan.');
        }

        DB::transaction(function () use ($actor, $tenant, $targetUser, $membership, $role): void {
            $membership->roles()->detach($role->id);

            $this->audit->log(
                action: 'm01.rbac.tenant_role_revoked',
                resourceType: 'tenant_member',
                resourceId: $membership->id,
                actor: $actor,
                metadata: [
                    'tenant_id' => $tenant->id,
                    'target_user_id' => $targetUser->id,
                    'role_id' => $role->id,
                    'role_name' => $role->name,
                ],
            );
        });
    }

    /**
     * @param  list<string>  $permissionCodes
     * @return list<int>
     */
    private function resolvePermissionIds(array $permissionCodes): array
    {
        $normalized = array_values(array_unique(array_filter(
            array_map(static fn (string $code): string => trim($code), $permissionCodes),
            static fn (string $code): bool => $code !== ''
        )));

        if ($normalized === []) {
            return [];
        }

        $permissions = Permission::query()->whereIn('code', $normalized)->get(['id', 'code']);
        if ($permissions->count() !== count($normalized)) {
            $found = $permissions->pluck('code')->all();
            $missing = array_values(array_diff($normalized, $found));

            throw new InvalidArgumentException('Permission tidak ditemukan: '.implode(', ', $missing));
        }

        return $permissions->pluck('id')->map(static fn (mixed $id): int => (int) $id)->all();
    }

    private function actorHasRbacViaOtherGlobalRole(User $actor, int $excludedRoleId): bool
    {
        return DB::table('global_user_roles')
            ->join('roles', 'roles.id', '=', 'global_user_roles.role_id')
            ->join('role_permissions', 'role_permissions.role_id', '=', 'roles.id')
            ->join('permissions', 'permissions.id', '=', 'role_permissions.permission_id')
            ->where('global_user_roles.user_id', $actor->id)
            ->where('roles.scope', 'global')
            ->where('roles.id', '!=', $excludedRoleId)
            ->where('permissions.code', 'm01.rbac')
            ->exists();
    }
}
