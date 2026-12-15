<?php

namespace Tests\Feature\Security;

use App\Domain\Security\Actions\BackupAction;
use App\Domain\Security\Actions\RateLimitAction;
use App\Domain\Security\Actions\RestoreAction;
use App\Domain\Security\Contracts\PermissionResolver;
use App\Models\AuditLog;
use App\Models\SecurityIncident;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SecurityFoundationTest extends TestCase
{
    use RefreshDatabase;

    public function test_security_page_and_mutations_default_deny_unauthorized_users(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('admin.security.index'))
            ->assertForbidden();

        $this->actingAs($user)
            ->post(route('admin.security.backups.store'), ['label' => 'unauth'])
            ->assertForbidden();

        $this->actingAs($user)
            ->post(route('admin.security.restores.verify'), [
                'path' => 'backups/fake.enc',
                'confirmation' => RestoreAction::REQUIRED_CONFIRMATION,
            ])
            ->assertForbidden();

        $this->actingAs($user)
            ->post(route('admin.security.rate-limits.reset'), [
                'limiter' => 'auth-login',
                'subject_key' => 'ip:127.0.0.1',
            ])
            ->assertForbidden();
    }

    public function test_authorized_admin_can_view_security_page_with_request_id_and_security_headers(): void
    {
        $admin = User::factory()->create();
        $this->grantPermissions($admin, ['m21.enkripsi', 'm21.secrets', 'm21.backup']);

        $response = $this->actingAs($admin)->get(route('admin.security.index'));

        $response->assertOk();
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'DENY');
        $this->assertNotEmpty($response->headers->get('X-Request-Id'));
    }

    public function test_backup_creation_and_restore_verification_and_tamper_rejection(): void
    {
        Storage::fake('local');
        $admin = User::factory()->create();
        $this->grantPermissions($admin, ['m21.backup', 'm21.restore']);

        // Create encrypted backup via HTTP route
        $this->actingAs($admin)
            ->post(route('admin.security.backups.store'), ['label' => 'daily'])
            ->assertRedirect();

        $backups = app(BackupAction::class)->listBackups();
        $this->assertCount(1, $backups);
        $backupPath = $backups[0]['path'];

        // Verify unconfirmed restore is rejected and audited
        $this->actingAs($admin)
            ->post(route('admin.security.restores.verify'), [
                'path' => $backupPath,
                'confirmation' => 'WRONG',
            ])
            ->assertSessionHasErrors('restore');

        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $admin->id,
            'action' => 'm21.restore.rejected',
        ]);

        // Verify valid restore passes integrity check and logs audit
        $this->actingAs($admin)
            ->post(route('admin.security.restores.verify'), [
                'path' => $backupPath,
                'confirmation' => RestoreAction::REQUIRED_CONFIRMATION,
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $admin->id,
            'action' => 'm21.restore.verified',
        ]);

        // Tamper encrypted artifact and verify incident is logged
        Storage::disk('local')->put($backupPath, 'tampered-ciphertext');

        $this->actingAs($admin)
            ->post(route('admin.security.restores.verify'), [
                'path' => $backupPath,
                'confirmation' => RestoreAction::REQUIRED_CONFIRMATION,
            ])
            ->assertSessionHasErrors('restore');

        $this->assertSame(1, SecurityIncident::query()->where('category', 'backup_integrity')->count());
        $this->assertSame(1, AuditLog::query()->where('action', 'm21.restore.failed')->count());
    }

    public function test_rate_limit_enforces_429_and_admin_can_reset_bucket(): void
    {
        $admin = User::factory()->create();
        $this->grantPermissions($admin, ['m21.rate-limit']);

        $limiter = app(RateLimitAction::class);
        $key = md5('auth-login'.'ip:10.0.0.5');
        RateLimiter::clear($key);

        for ($i = 0; $i < 5; $i++) {
            RateLimiter::hit($key, 60);
        }

        $inspected = $limiter->inspect('auth-login', 'ip:10.0.0.5');
        $this->assertSame(0, $inspected['remaining']);

        $this->actingAs($admin)
            ->post(route('admin.security.rate-limits.reset'), [
                'limiter' => 'auth-login',
                'subject_key' => 'ip:10.0.0.5',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $afterReset = $limiter->inspect('auth-login', 'ip:10.0.0.5');
        $this->assertSame(5, $afterReset['remaining']);
        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $admin->id,
            'action' => 'm21.rate_limit.reset',
            'resource_id' => 'auth-login',
        ]);
    }

    public function test_security_admin_endpoint_returns_429_when_rate_limit_exhausted(): void
    {
        $admin = User::factory()->create();
        $this->grantPermissions($admin, ['m21.backup']);

        config()->set('akulolos.security.rate_limits.security-admin', ['max_attempts' => 2, 'decay_seconds' => 60]);
        RateLimitAction::registerLimiters();

        Storage::fake('local');

        $this->actingAs($admin)->post(route('admin.security.backups.store'), ['label' => 'one'])->assertRedirect();
        $this->actingAs($admin)->post(route('admin.security.backups.store'), ['label' => 'two'])->assertRedirect();
        $this->actingAs($admin)->post(route('admin.security.backups.store'), ['label' => 'three'])->assertStatus(429);
    }

    /**
     * @param  list<string>  $granted
     */
    private function grantPermissions(User $expectedUser, array $granted): void
    {
        $this->app->singleton(PermissionResolver::class, static fn (): PermissionResolver => new class($expectedUser, $granted) implements PermissionResolver
        {
            /**
             * @param  list<string>  $granted
             */
            public function __construct(
                private readonly User $expectedUser,
                private readonly array $granted,
            ) {}

            public function hasPermission(User $user, string $permission): bool
            {
                return $user->id === $this->expectedUser->id && in_array($permission, $this->granted, true);
            }
        });
    }
}
