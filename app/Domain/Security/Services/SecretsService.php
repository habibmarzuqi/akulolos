<?php

namespace App\Domain\Security\Services;

use InvalidArgumentException;
use RuntimeException;

class SecretsService
{
    /**
     * Placeholder prefixes/values that must never be accepted as real secrets.
     *
     * @var list<string>
     */
    private const PLACEHOLDER_VALUES = [
        'changeme',
        'secret',
        'placeholder',
        'dummy',
        'test-secret',
        'your-secret-here',
        'null',
    ];

    /**
     * Resolve a required server-side secret from configuration.
     *
     * @throws RuntimeException
     */
    public function requireSecret(string $configKey): string
    {
        $value = config($configKey);

        if (! is_string($value) || trim($value) === '') {
            throw new RuntimeException("Secret configuration [{$configKey}] is missing.");
        }

        $normalized = strtolower(trim($value));
        foreach (self::PLACEHOLDER_VALUES as $placeholder) {
            if ($normalized === $placeholder || str_starts_with($normalized, 'your-')) {
                throw new InvalidArgumentException("Secret configuration [{$configKey}] uses an insecure placeholder value.");
            }
        }

        return $value;
    }

    /**
     * Check whether a configured secret is present and non-placeholder without returning its value.
     */
    public function hasValidSecret(string $configKey): bool
    {
        try {
            $this->requireSecret($configKey);

            return true;
        } catch (RuntimeException|InvalidArgumentException) {
            return false;
        }
    }

    /**
     * Redact sensitive keys recursively from metadata or log payloads.
     *
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function redactArray(array $payload): array
    {
        $sensitiveKeys = array_map(
            static fn (string $key): string => strtolower($key),
            (array) config('akulolos.security.redacted_keys', [])
        );

        $sanitized = [];
        foreach ($payload as $key => $value) {
            $normalizedKey = strtolower((string) $key);
            if ($this->matchesSensitiveKey($normalizedKey, $sensitiveKeys)) {
                $sanitized[$key] = '[REDACTED]';

                continue;
            }

            if (is_array($value)) {
                $sanitized[$key] = $this->redactArray($value);

                continue;
            }

            if (is_string($value)) {
                $sanitized[$key] = $this->redactString($value);

                continue;
            }

            $sanitized[$key] = $value;
        }

        return $sanitized;
    }

    /**
     * Redact common secret tokens inside arbitrary text.
     */
    public function redactString(string $text): string
    {
        $patterns = [
            '/base64:[A-Za-z0-9+\/=]{16,}/' => '[REDACTED_KEY]',
            '/Bearer\s+[A-Za-z0-9\-._~+\/]+=*/i' => 'Bearer [REDACTED]',
            '/(sk|pk|rk)_(live|test)_[A-Za-z0-9]{10,}/i' => '[REDACTED_PROVIDER_KEY]',
        ];

        $result = $text;
        foreach ($patterns as $pattern => $replacement) {
            $replaced = preg_replace($pattern, $replacement, $result);
            if (is_string($replaced)) {
                $result = $replaced;
            }
        }

        return $result;
    }

    /**
     * @param  list<string>  $sensitiveKeys
     */
    private function matchesSensitiveKey(string $normalizedKey, array $sensitiveKeys): bool
    {
        foreach ($sensitiveKeys as $sensitive) {
            if ($normalizedKey === $sensitive || str_contains($normalizedKey, $sensitive)) {
                return true;
            }
        }

        return false;
    }
}
