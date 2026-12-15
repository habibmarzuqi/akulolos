<?php

namespace Tests\Feature\Identity;

use App\Domain\Identity\Actions\PenghapusanAkunAction;
use App\Domain\Identity\Actions\RbacAction;
use App\Models\Consent;
use App\Models\OauthAccount;
use App\Models\PrivacyRequest;
use App\Models\Role;
use App\Models\Tenant;
use App\Models\TenantMember;
use App\Models\User;
use App\Models\UserMfaSecret;
use App\Models\UserProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AccountDeletionTest extends TestCase
{
    use RefreshDatabase;

    public function test_account_deletion_requires_valid_password_and_confirmation_and_supports_cancellation(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('app.settings.deletion.request'), [
                'current_password' => 'wrong-password',
                'confirmation' => PenghapusanAkunAction::REQUIRED_CONFIRMATION,
            ])
            ->assertSessionHasErrors('current_password');

        $this->actingAs($user)
            ->post(route('app.settings.deletion.request'), [
                'current_password' => 'password',
                'confirmation' => 'WRONG',
            ])
            ->assertSessionHasErrors('confirmation');

        $this->assertDatabaseCount('privacy_requests', 0);

        $this->actingAs($user)
            ->post(route('app.settings.deletion.request'), [
                'current_password' => 'password',
                'confirmation' => PenghapusanAkunAction::REQUIRED_CONFIRMATION,
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $this->assertDatabaseHas('privacy_requests', [
            'user_id' => $user->id,
            'type' => PenghapusanAkunAction::REQUEST_TYPE,
            'status' => 'pending',
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $user->id,
            'action' => 'm01.account_deletion.requested',
        ]);

        // Duplicate pending request is rejected
        $this->actingAs($user)
            ->post(route('app.settings.deletion.request'), [
                'current_password' => 'password',
                'confirmation' => PenghapusanAkunAction::REQUIRED_CONFIRMATION,
            ])
            ->assertSessionHasErrors('deletion');

        // User can cancel pending deletion
        $this->actingAs($user)
            ->delete(route('app.settings.deletion.cancel'))
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $this->assertDatabaseHas('privacy_requests', [
            'user_id' => $user->id,
            'status' => 'cancelled',
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $user->id,
            'action' => 'm01.account_deletion.cancelled',
        ]);
    }

    public function test_sole_global_rbac_admin_cannot_request_account_deletion(): void
    {
        $rbac = app(RbacAction::class);
        $rbac->ensureBaselineCatalog();

        $admin = User::factory()->create();
        $superAdminRole = Role::query()->where('name', 'super_admin')->where('scope', 'global')->firstOrFail();
        $rbac->assignGlobalRole($admin, $admin, $superAdminRole);

        $this->actingAs($admin)
            ->post(route('app.settings.deletion.request'), [
                'current_password' => 'password',
                'confirmation' => PenghapusanAkunAction::REQUIRED_CONFIRMATION,
            ])
            ->assertSessionHasErrors('deletion');

        $this->assertDatabaseCount('privacy_requests', 0);
    }

    public function test_retention_command_respects_grace_period_and_anonymizes_due_accounts(): void
    {
        $rbac = app(RbacAction::class);
        $rbac->ensureBaselineCatalog();

        $user = User::factory()->create([
            'name' => 'Peserta Rahasia',
            'email' => 'rahasia@example.com',
            'phone' => '081234567899',
        ]);

        UserProfile::query()->create([
            'user_id' => $user->id,
            'education' => 'S1',
            'region' => 'Bandung',
            'timezone' => 'Asia/Jakarta',
        ]);

        Consent::query()->create([
            'user_id' => $user->id,
            'purpose' => 'terms_privacy',
            'version' => '1.0',
            'granted_at' => now('UTC'),
        ]);

        UserMfaSecret::query()->create([
            'user_id' => $user->id,
            'secret_encrypted' => 'encrypted-secret',
            'recovery_codes_encrypted' => 'encrypted-codes',
            'enabled_at' => now('UTC'),
            'confirmed_at' => now('UTC'),
        ]);

        OauthAccount::query()->create([
            'user_id' => $user->id,
            'provider' => 'google',
            'provider_user_id' => 'google-12345',
        ]);

        $tenant = Tenant::query()->create(['name' => 'Lembaga A', 'slug' => 'lembaga-a', 'status' => 'active']);
        $member = TenantMember::query()->create([
            'tenant_id' => $tenant->id,
            'user_id' => $user->id,
            'status' => 'active',
        ]);
        $tenantRole = Role::query()->where('name', 'tenant_admin')->where('scope', 'tenant')->firstOrFail();
        $member->roles()->attach($tenantRole->id);

        DB::table('sessions')->insert([
            'id' => 'user-active-session',
            'user_id' => $user->id,
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Browser',
            'payload' => base64_encode('data'),
            'last_activity' => now()->timestamp,
        ]);

        $this->actingAs($user)
            ->post(route('app.settings.deletion.request'), [
                'current_password' => 'password',
                'confirmation' => PenghapusanAkunAction::REQUIRED_CONFIRMATION,
            ])
            ->assertSessionHasNoErrors();

        // Within grace period -> not finalized yet
        Artisan::call('akulolos:privacy:process-deletions');
        $this->assertSame('active', $user->fresh()->status);

        // Age request past 7-day grace window
        $privacyRequest = PrivacyRequest::query()->where('user_id', $user->id)->firstOrFail();
        DB::table('privacy_requests')
            ->where('id', $privacyRequest->id)
            ->update(['created_at' => now('UTC')->subDays(8)->format('Y-m-d H:i:s.u')]);

        Artisan::call('akulolos:privacy:process-deletions');

        $anonymized = $user->fresh();
        $this->assertSame('deleted', $anonymized->status);
        $this->assertSame("Deleted User #{$user->id}", $anonymized->name);
        $this->assertSame("deleted-{$user->id}@deleted.invalid", $anonymized->email);
        $this->assertNull($anonymized->phone);
        $this->assertNull($anonymized->email_verified_at);

        $profile = UserProfile::query()->where('user_id', $user->id)->firstOrFail();
        $this->assertNull($profile->education);
        $this->assertNull($profile->region);

        $consent = Consent::query()->where('user_id', $user->id)->firstOrFail();
        $this->assertNotNull($consent->revoked_at);

        $this->assertDatabaseMissing('user_mfa_secrets', ['user_id' => $user->id]);
        $this->assertDatabaseMissing('oauth_accounts', ['user_id' => $user->id]);
        $this->assertDatabaseMissing('sessions', ['user_id' => $user->id]);
        $this->assertDatabaseHas('tenant_members', [
            'id' => $member->id,
            'status' => 'inactive',
        ]);
        $this->assertDatabaseMissing('user_roles', ['tenant_member_id' => $member->id]);
        $this->assertDatabaseHas('privacy_requests', [
            'id' => $privacyRequest->id,
            'status' => 'completed',
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'm01.account_deletion.completed',
            'resource_id' => (string) $privacyRequest->id,
        ]);

        // Anonymized account cannot log in
        $this->post('/logout');
        $this->assertGuest();

        $this->post('/login', [
            'email' => $anonymized->email,
            'password' => 'password',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();
    }
}
