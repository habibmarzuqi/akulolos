<?php

return [
    'identity' => [
        'active_consent_version' => env('AKULOLOS_CONSENT_VERSION', '1.0'),
        'consent_purposes' => [
            'terms_privacy' => [
                'label' => 'Syarat Layanan & Kebijakan Privasi',
                'required' => true,
                'active_version' => env('AKULOLOS_CONSENT_VERSION', '1.0'),
            ],
            'marketing_updates' => [
                'label' => 'Informasi Program & Pembaruan Belajar',
                'required' => false,
                'active_version' => '1.0',
            ],
            'analytics_personalization' => [
                'label' => 'Personalisasi Analitik & Rekomendasi Belajar',
                'required' => false,
                'active_version' => '1.0',
            ],
        ],
        'mfa_issuer' => env('AKULOLOS_MFA_ISSUER', env('APP_NAME', 'AKULOLOS')),
        'default_timezone' => env('AKULOLOS_DEFAULT_TIMEZONE', 'Asia/Jakarta'),
        'account_deletion_grace_days' => (int) env('AKULOLOS_ACCOUNT_DELETION_GRACE_DAYS', 7),
    ],
    'security' => [
        'require_tls' => env('AKULOLOS_REQUIRE_TLS', env('APP_ENV') === 'production'),
        'private_disk' => env('AKULOLOS_PRIVATE_DISK', 'local'),
        'backup_directory' => 'backups',
        'backup_retention_days' => (int) env('AKULOLOS_BACKUP_RETENTION_DAYS', 14),
        'allowed_ciphers' => ['AES-256-CBC', 'AES-256-GCM'],
        'redacted_keys' => [
            'password',
            'password_confirmation',
            'current_password',
            'token',
            'access_token',
            'refresh_token',
            'secret',
            'app_key',
            'api_key',
            'webhook_secret',
            'signature',
            'authorization',
            'cookie',
            'otp',
            'recovery_codes',
            'private_key',
        ],
        'rate_limits' => [
            'auth-login' => ['max_attempts' => 5, 'decay_seconds' => 60],
            'auth-register' => ['max_attempts' => 5, 'decay_seconds' => 60],
            'auth-password-reset' => ['max_attempts' => 3, 'decay_seconds' => 60],
            'api-write' => ['max_attempts' => 60, 'decay_seconds' => 60],
            'cat-autosave' => ['max_attempts' => 120, 'decay_seconds' => 60],
            'security-admin' => ['max_attempts' => 20, 'decay_seconds' => 60],
        ],
    ],
];
