<?php

namespace App\Domain\Cms\Services;

use InvalidArgumentException;

class TemaService
{
    /**
     * @var list<string>
     */
    public const ALLOWED_MODES = ['light', 'dark', 'system'];

    public function normalizeMode(?string $mode): string
    {
        $clean = strtolower(trim((string) $mode));

        return in_array($clean, self::ALLOWED_MODES, true) ? $clean : 'system';
    }

    public function validateMode(string $mode): string
    {
        $clean = strtolower(trim($mode));
        if (! in_array($clean, self::ALLOWED_MODES, true)) {
            throw new InvalidArgumentException("Mode tema '{$mode}' tidak valid.");
        }

        return $clean;
    }

    /**
     * @return array{allowed_modes: list<string>, default_mode: string, light_surface: string, dark_surface: string}
     */
    public function config(): array
    {
        return [
            'allowed_modes' => self::ALLOWED_MODES,
            'default_mode' => 'system',
            'light_surface' => '#ffffff',
            'dark_surface' => '#0f172a',
        ];
    }
}
