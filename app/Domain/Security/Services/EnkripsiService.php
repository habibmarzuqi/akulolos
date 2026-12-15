<?php

namespace App\Domain\Security\Services;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;
use RuntimeException;

class EnkripsiService
{
    public function __construct(
        private readonly SecretsService $secrets,
    ) {}

    /**
     * Validate application encryption key and cipher configuration.
     *
     * @throws RuntimeException
     */
    public function assertEncryptionReady(): void
    {
        $this->secrets->requireSecret('app.key');

        $cipher = (string) config('app.cipher');
        $allowed = (array) config('akulolos.security.allowed_ciphers', ['AES-256-CBC', 'AES-256-GCM']);
        if (! in_array($cipher, $allowed, true)) {
            throw new RuntimeException("Unsupported encryption cipher [{$cipher}].");
        }
    }

    /**
     * Enforce TLS when configured (e.g. production).
     *
     * @throws RuntimeException
     */
    public function assertTls(Request $request): void
    {
        if ((bool) config('akulolos.security.require_tls', false) && ! $request->isSecure()) {
            throw new RuntimeException('HTTPS/TLS is required for this operation.');
        }
    }

    /**
     * Resolve and validate that sensitive files never target a public disk.
     *
     * @throws InvalidArgumentException
     */
    public function resolvePrivateDisk(?string $disk = null): string
    {
        $targetDisk = $disk ?? (string) config('akulolos.security.private_disk', 'local');
        $visibility = config("filesystems.disks.{$targetDisk}.visibility");

        if ($targetDisk === 'public' || $visibility === 'public') {
            throw new InvalidArgumentException("Public storage disk [{$targetDisk}] is forbidden for sensitive artifacts.");
        }

        if (! is_array(config("filesystems.disks.{$targetDisk}"))) {
            throw new InvalidArgumentException("Configured private disk [{$targetDisk}] does not exist.");
        }

        return $targetDisk;
    }

    /**
     * Encrypt a plaintext payload using the configured application cipher.
     */
    public function encryptPayload(string $plaintext): string
    {
        $this->assertEncryptionReady();

        return Crypt::encryptString($plaintext);
    }

    /**
     * Decrypt an encrypted payload.
     *
     * @throws DecryptException
     */
    public function decryptPayload(string $ciphertext): string
    {
        $this->assertEncryptionReady();

        return Crypt::decryptString($ciphertext);
    }

    /**
     * Encrypt and store a sensitive artifact on private storage.
     */
    public function storeEncrypted(string $path, string $plaintext, ?string $disk = null): string
    {
        $privateDisk = $this->resolvePrivateDisk($disk);
        $ciphertext = $this->encryptPayload($plaintext);

        $stored = Storage::disk($privateDisk)->put($path, $ciphertext);
        if (! $stored) {
            throw new RuntimeException("Failed to write encrypted artifact to [{$path}].");
        }

        return $path;
    }

    /**
     * Read and decrypt a sensitive artifact from private storage.
     */
    public function readEncrypted(string $path, ?string $disk = null): string
    {
        $privateDisk = $this->resolvePrivateDisk($disk);
        $storage = Storage::disk($privateDisk);

        if (! $storage->exists($path)) {
            throw new RuntimeException("Encrypted artifact [{$path}] not found.");
        }

        $ciphertext = $storage->get($path);
        if (! is_string($ciphertext)) {
            throw new RuntimeException("Encrypted artifact [{$path}] could not be read.");
        }

        return $this->decryptPayload($ciphertext);
    }
}
