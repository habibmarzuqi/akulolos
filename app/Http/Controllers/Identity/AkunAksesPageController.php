<?php

namespace App\Http\Controllers\Identity;

use App\Domain\Identity\Actions\RbacAction;
use App\Domain\Identity\Queries\RbacOverviewQuery;
use App\Http\Controllers\Controller;
use App\Http\Requests\Identity\GlobalRoleAssignmentRequest;
use App\Http\Requests\Identity\StoreRoleRequest;
use App\Http\Requests\Identity\SyncRolePermissionsRequest;
use App\Http\Requests\Identity\TenantRoleAssignmentRequest;
use App\Models\Role;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;
use InvalidArgumentException;

class AkunAksesPageController extends Controller
{
    public function index(Request $request, RbacOverviewQuery $query): Response
    {
        Gate::authorize('rbac.viewAny');

        $search = trim((string) $request->query('search', ''));

        return Inertia::render('admin/accounts-and-access', [
            ...$query->summary($search),
            'status' => $request->session()->get('status'),
        ]);
    }

    public function storeRole(StoreRoleRequest $request, RbacAction $rbac): RedirectResponse
    {
        /** @var User $actor */
        $actor = $request->user();
        /** @var list<string> $permissions */
        $permissions = $request->validated('permissions', []);

        try {
            $role = $rbac->createRole(
                $actor,
                (string) $request->validated('name'),
                (string) $request->validated('scope'),
                $permissions,
            );
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['rbac' => $e->getMessage()]);
        }

        return back()->with('status', "Role '{$role->name}' ({$role->scope}) berhasil dibuat.");
    }

    public function syncRolePermissions(
        SyncRolePermissionsRequest $request,
        Role $role,
        RbacAction $rbac,
    ): RedirectResponse {
        /** @var User $actor */
        $actor = $request->user();
        /** @var list<string> $permissions */
        $permissions = $request->validated('permissions', []);

        try {
            $rbac->syncRolePermissions($actor, $role, $permissions);
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['rbac' => $e->getMessage()]);
        }

        return back()->with('status', "Izin untuk role '{$role->name}' diperbarui.");
    }

    public function assignGlobalRole(GlobalRoleAssignmentRequest $request, RbacAction $rbac): RedirectResponse
    {
        /** @var User $actor */
        $actor = $request->user();
        $targetUser = User::query()->findOrFail((int) $request->validated('user_id'));
        $role = Role::query()->findOrFail((int) $request->validated('role_id'));

        try {
            $rbac->assignGlobalRole($actor, $targetUser, $role);
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['rbac' => $e->getMessage()]);
        }

        return back()->with('status', "Role global '{$role->name}' diberikan ke {$targetUser->email}.");
    }

    public function revokeGlobalRole(GlobalRoleAssignmentRequest $request, RbacAction $rbac): RedirectResponse
    {
        /** @var User $actor */
        $actor = $request->user();
        $targetUser = User::query()->findOrFail((int) $request->validated('user_id'));
        $role = Role::query()->findOrFail((int) $request->validated('role_id'));

        try {
            $rbac->revokeGlobalRole($actor, $targetUser, $role);
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['rbac' => $e->getMessage()]);
        }

        return back()->with('status', "Role global '{$role->name}' dicabut dari {$targetUser->email}.");
    }

    public function assignTenantRole(TenantRoleAssignmentRequest $request, RbacAction $rbac): RedirectResponse
    {
        /** @var User $actor */
        $actor = $request->user();
        $tenant = Tenant::query()->findOrFail((int) $request->validated('tenant_id'));
        $targetUser = User::query()->findOrFail((int) $request->validated('user_id'));
        $role = Role::query()->findOrFail((int) $request->validated('role_id'));

        try {
            $rbac->assignTenantRole($actor, $tenant, $targetUser, $role);
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['rbac' => $e->getMessage()]);
        }

        return back()->with('status', "Role tenant '{$role->name}' diberikan ke {$targetUser->email}.");
    }

    public function revokeTenantRole(TenantRoleAssignmentRequest $request, RbacAction $rbac): RedirectResponse
    {
        /** @var User $actor */
        $actor = $request->user();
        $tenant = Tenant::query()->findOrFail((int) $request->validated('tenant_id'));
        $targetUser = User::query()->findOrFail((int) $request->validated('user_id'));
        $role = Role::query()->findOrFail((int) $request->validated('role_id'));

        try {
            $rbac->revokeTenantRole($actor, $tenant, $targetUser, $role);
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['rbac' => $e->getMessage()]);
        }

        return back()->with('status', "Role tenant '{$role->name}' dicabut dari {$targetUser->email}.");
    }
}
