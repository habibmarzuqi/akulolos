<?php

namespace App\Domain\Security\Actions;

use App\Domain\Security\Services\AuditLogger;
use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use InvalidArgumentException;

class RateLimitAction
{
    public function __construct(
        private readonly AuditLogger $audit,
    ) {}

    /**
     * Register all configured rate limiters with per-user / per-IP isolation and 429 headers.
     */
    public static function registerLimiters(): void
    {
        $limits = (array) config('akulolos.security.rate_limits', []);

        foreach ($limits as $name => $rule) {
            $maxAttempts = max(1, (int) ($rule['max_attempts'] ?? 60));
            $decaySeconds = max(1, (int) ($rule['decay_seconds'] ?? 60));

            RateLimiter::for((string) $name, function (Request $request) use ($name, $maxAttempts, $decaySeconds): Limit {
                $subject = $request->user()
                    ? 'user:'.$request->user()->getAuthIdentifier()
                    : 'ip:'.($request->ip() ?? 'unknown');

                if ($name === 'auth-login') {
                    $email = strtolower((string) $request->input('email', ''));
                    $subject = 'login:'.hash('sha256', $email.'|'.($request->ip() ?? 'unknown'));
                }

                return Limit::perSecond($maxAttempts, $decaySeconds)
                    ->by($subject)
                    ->response(function (Request $request, array $headers) {
                        $retryAfter = (int) ($headers['Retry-After'] ?? 60);

                        if ($request->expectsJson()) {
                            return response()->json([
                                'code' => 'RATE_LIMITED',
                                'message' => 'Too many requests. Please try again later.',
                                'retry_after' => $retryAfter,
                            ], 429, $headers);
                        }

                        return response('Too many requests. Please try again later.', 429, $headers);
                    });
            });
        }
    }

    /**
     * Return all configured rate limit tiers.
     *
     * @return array<string, array{max_attempts: int, decay_seconds: int}>
     */
    public function tiers(): array
    {
        /** @var array<string, array{max_attempts: int, decay_seconds: int}> $limits */
        $limits = (array) config('akulolos.security.rate_limits', []);

        return $limits;
    }

    /**
     * Inspect current counter status for a configured limiter and subject key.
     *
     * @return array{limiter: string, subject_key: string, max_attempts: int, remaining: int, available_in_seconds: int}
     */
    public function inspect(string $limiter, string $subjectKey): array
    {
        $rule = $this->resolveLimiterRule($limiter);
        $key = $this->buildKey($limiter, $subjectKey);
        $max = (int) $rule['max_attempts'];

        return [
            'limiter' => $limiter,
            'subject_key' => $subjectKey,
            'max_attempts' => $max,
            'remaining' => RateLimiter::remaining($key, $max),
            'available_in_seconds' => RateLimiter::availableIn($key),
        ];
    }

    /**
     * Clear a rate limiter bucket for a specific subject and log the administrative action.
     *
     * @return array{limiter: string, subject_key: string, cleared: bool}
     */
    public function reset(string $limiter, string $subjectKey, User $actor): array
    {
        $this->resolveLimiterRule($limiter);
        $key = $this->buildKey($limiter, $subjectKey);

        RateLimiter::clear($key);

        $this->audit->log(
            action: 'm21.rate_limit.reset',
            resourceType: 'rate_limiter',
            resourceId: $limiter,
            actor: $actor,
            metadata: ['subject_key' => $subjectKey],
        );

        return [
            'limiter' => $limiter,
            'subject_key' => $subjectKey,
            'cleared' => true,
        ];
    }

    /**
     * @return array{max_attempts: int, decay_seconds: int}
     */
    private function resolveLimiterRule(string $limiter): array
    {
        $tiers = $this->tiers();
        if (! array_key_exists($limiter, $tiers)) {
            throw new InvalidArgumentException("Unknown rate limiter [{$limiter}].");
        }

        return $tiers[$limiter];
    }

    private function buildKey(string $limiter, string $subjectKey): string
    {
        return md5($limiter.$subjectKey);
    }
}
