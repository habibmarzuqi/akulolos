<?php

namespace Tests\Unit\Security;

use App\Domain\Security\Services\EnkripsiService;
use App\Domain\Security\Services\SecretsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;
use RuntimeException;
use Tests\TestCase;

class EnkripsiAndSecretsTest extends TestCase
{
    public function test_secrets_service_rejects_missing_or_placeholder_secrets_and_redacts_sensitive_fields(): void
    {
        $secrets = app(SecretsService::class);

        config()->set('services.test_provider.secret', 'changeme');
        $this->assertFalse($secrets->hasValidSecret('services.test_provider.secret'));

        config()->set('services.test_provider.secret', 'your-api-key');
        $this->assertFalse($secrets->hasValidSecret('services.test_provider.secret'));

        config()->set('services.test_provider.secret', 'actual-strong-server-secret-998877');
        $this->assertTrue($secrets->hasValidSecret('services.test_provider.secret'));
        $this->assertSame('actual-strong-server-secret-998877', $secrets->requireSecret('services.test_provider.secret'));

        $redacted = $secrets->redactArray([
            'action' => 'backup',
            'api_key' => 'sk_live_1234567890abcdef',
            'nested' => [
                'password' => 'supersecret',
                'authorization' => 'Bearer abcdef123456',
                'note' => 'Token base64:QWxhZGRpbjpvcGVuIHNlc2FtZQ==',
            ],
        ]);

        $this->assertSame('backup', $redacted['action']);
        $this->assertSame('[REDACTED]', $redacted['api_key']);
        $this->assertSame('[REDACTED]', $redacted['nested']['password']);
        $this->assertSame('[REDACTED]', $redacted['nested']['authorization']);
        $this->assertStringNotContainsString('QWxhZGRpbjpvcGVuIHNlc2FtZQ==', $redacted['nested']['note']);
    }

    public function test_enkripsi_service_encrypts_only_on_private_storage_and_rejects_public_disk_or_non_tls_when_required(): void
    {
        Storage::fake('local');
        Storage::fake('public');

        $encryption = app(EnkripsiService::class);

        $path = $encryption->storeEncrypted('backups/test-secret.enc', '{"ok":true}');
        $rawStored = Storage::disk('local')->get($path);

        $this->assertNotSame('{"ok":true}', $rawStored);
        $this->assertSame('{"ok":true}', $encryption->readEncrypted($path));

        $this->expectException(InvalidArgumentException::class);
        $encryption->storeEncrypted('backups/forbidden.enc', 'secret', 'public');
    }

    public function test_enkripsi_service_enforces_tls_when_configured(): void
    {
        $encryption = app(EnkripsiService::class);

        config()->set('akulolos.security.require_tls', true);
        $httpRequest = Request::create('http://akulolos.test/admin/security-and-infra', 'POST');

        $this->expectException(RuntimeException::class);
        $encryption->assertTls($httpRequest);
    }
}
