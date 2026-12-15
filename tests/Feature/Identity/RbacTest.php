<?php

namespace Tests\Feature\Identity;

use App\Domain\Identity\Actions\RbacAction;
use App\Domain\Identity\Services\DbPermissionResolver;
use App\Domain\Security\Contracts\PermissionResolver;
use App\Models\Role;
use App\Models\Tenant;
use App\Models\TenantMember;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class RbacTest extends TestCase
{
    use RefreshDatabase;

    public function test_db_permission_resolver_is_bound_and_default_denies_users_without_roles(): void
    {
        $this->assertInstanceOf(DbPermissionResolver::class, app(PermissionResolver::class));

        app(RbacAction::class)->ensureBaselineCatalog();

        $ordinaryUser = User::factory()->create();

        $this->actingAs($ordinaryUser)
            ->get(route('admin.accounts.index'))
            ->assertForbidden();

        $this->actingAs($ordinaryUser)
            ->post(route('admin.accounts.roles.store'), [
                'name' => 'escalated_role',
                'scope' => 'global',
                'permissions' => ['m01.rbac'],
            ])
            ->assertForbidden();

        // Also blocks M21 admin route by default
        $this->actingAs($ordinaryUser)
            ->get(route('admin.security.index'))
            ->assertForbidden();
    }

    public function test_super_admin_from_db_can_access_pg020_and_pg040_and_manage_roles(): void
    {
        $rbac = app(RbacAction::class);
        $rbac->ensureBaselineCatalog();

        $admin = User::factory()->create();
        $superAdminRole = Role::query()->where('name', 'super_admin')->where('scope', 'global')->firstOrFail();
        $rbac->assignGlobalRole($admin, $admin, $superAdminRole);

        $this->actingAs($admin)
            ->get(route('admin.accounts.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('admin/accounts-and-access')
                ->has('roles')
                ->has('permissions')
            );

        // DbPermissionResolver now unlocks PG-040 via DB role_permissions
        $this->actingAs($admin)
            ->get(route('admin.security.index'))
            ->assertOk();

        // Create a new global role and sync permissions
        $this->actingAs($admin)
            ->post(route('admin.accounts.roles.store'), [
                'name' => 'auditor',
                'scope' => 'global',
                'permissions' => ['m21.enkripsi'],
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $auditorRole = Role::query()->where('name', 'auditor')->where('scope', 'global')->firstOrFail();

        $this->actingAs($admin)
            ->put(route('admin.accounts.roles.permissions.sync', ['role' => $auditorRole->id]), [
                'permissions' => ['m21.enkripsi', 'm21.secrets'],
            ])
            ->assertSessionHasNoErrors();

        $target = User::factory()->create();

        $this->actingAs($admin)
            ->post(route('admin.accounts.global_assignments.store'), [
                'user_id' => $target->id,
                'role_id' => $auditorRole->id,
            ])
            ->assertSessionHasNoErrors();

        $resolver = app(DbPermissionResolver::class);
        $this->assertTrue($resolver->hasPermission($target, 'm21.secrets'));
        $this->assertFalse($resolver->hasPermission($target, 'm01.rbac'));

        // Suspended user loses effective permissions even with assigned role
        $target->forceFill(['status' => 'suspended'])->save();
        $this->assertFalse($resolver->hasPermission($target->fresh(), 'm21.secrets'));

        // Anti-self-lockout guard: cannot revoke own last m01.rbac role
        $this->actingAs($admin)
            ->delete(route('admin.accounts.global_assignments.destroy'), [
                'user_id' => $admin->id,
                'role_id' => $superAdminRole->id,
            ])
            ->assertSessionHasErrors('rbac');

        $this->assertTrue($resolver->hasPermission($admin, 'm01.rbac'));
    }

    public function test_tenant_scope_isolation_and_membership_enforcement(): void
    {
        $rbac = app(RbacAction::class);
        $rbac->ensureBaselineCatalog();

        $admin = User::factory()->create();
        $superAdminRole = Role::query()->where('name', 'super_admin')->where('scope', 'global')->firstOrFail();
        $rbac->assignGlobalRole($admin, $admin, $superAdminRole);

        $tenantRole = Role::query()->where('name', 'tenant_admin')->where('scope', 'tenant')->firstOrFail();
        $rbac->syncRolePermissions($admin, $tenantRole, ['m01.profil']);

        $tenantA = Tenant::query()->create(['name' => 'SMA Negeri 1', 'slug' => 'sman-1', 'status' => 'active']);
        $tenantB = Tenant::query()->create(['name' => 'SMA Negeri 2', 'slug' => 'sman-2', 'status' => 'active']);

        $memberUser = User::factory()->create();
        $outsider = User::factory()->create();

        TenantMember::query()->create([
            'tenant_id' => $tenantA->id,
            'user_id' => $memberUser->id,
            'status' => 'active',
        ]);

        // Reject assigning tenant-scoped role via global assignment endpoint
        $this->actingAs($admin)
            ->post(route('admin.accounts.global_assignments.store'), [
                'user_id' => $memberUser->id,
                'role_id' => $tenantRole->id,
            ])
            ->assertSessionHasErrors('rbac');

        // Reject assigning tenant role to non-member
        $this->actingAs($admin)
            ->post(route('admin.accounts.tenant_assignments.store'), [
                'tenant_id' => $tenantA->id,
                'user_id' => $outsider->id,
                'role_id' => $tenantRole->id,
            ])
            ->assertSessionHasErrors('rbac');

        // Assign tenant role to active member of tenant A
        $this->actingAs($admin)
            ->post(route('admin.accounts.tenant_assignments.store'), [
                'tenant_id' => $tenantA->id,
                'user_id' => $memberUser->id,
                'role_id' => $tenantRole->id,
            ])
            ->assertSessionHasNoErrors();

        $resolver = app(DbPermissionResolver::class);
        $this->assertTrue($resolver->hasTenantPermission($memberUser, $tenantA->id, 'm01.profil'));
        $this->assertFalse($resolver->hasTenantPermission($memberUser, $tenantB->id, 'm01.profil'));
        $this->assertFalse($resolver->hasPermission($memberUser, 'm01.profil'));

        // Revoking tenant role removes tenant permission
        $this->actingAs($admin)
            ->delete(route('admin.accounts.tenant_assignments.destroy'), [
                'tenant_id' => $tenantA->id,
                'user_id' => $memberUser->id,
                'role_id' => $tenantRole->id,
            ])
            ->assertSessionHasNoErrors();

        $this->assertFalse($resolver->hasTenantPermission($memberUser, $tenantA->id, 'm01.profil'));
    }
}
