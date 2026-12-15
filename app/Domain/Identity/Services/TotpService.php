<?php

namespace App\Domain\Identity\Services;

use InvalidArgumentException;

class TotpService
{
    private const ALPHABET = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';

    private const PERIOD_SECONDS = 30;

    private const DIGITS = 6;

    public function generateSecret(int $byteLength = 20): string
    {
        return $this->base32Encode(random_bytes($byteLength));
    }

    public function buildOtpAuthUri(string $issuer, string $accountName, string $secret): string
    {
        $label = rawurlencode($issuer.':'.$accountName);

        return sprintf(
            'otpauth://totp/%s?secret=%s&issuer=%s&algorithm=SHA1&digits=%d&period=%d',
            $label,
            $secret,
            rawurlencode($issuer),
            self::DIGITS,
            self::PERIOD_SECONDS,
        );
    }

    public function generateCode(string $secret, ?int $timestamp = null): string
    {
        $ts = $timestamp ?? time();
        $counter = (int) floor($ts / self::PERIOD_SECONDS);
        $binarySecret = $this->base32Decode($secret);

        $counterBytes = pack('N*', 0).pack('N*', $counter);
        $hash = hash_hmac('sha1', $counterBytes, $binarySecret, true);
        $offset = ord($hash[19]) & 0x0F;

        $truncated = (
            ((ord($hash[$offset]) & 0x7F) << 24) |
            ((ord($hash[$offset + 1]) & 0xFF) << 16) |
            ((ord($hash[$offset + 2]) & 0xFF) << 8) |
            (ord($hash[$offset + 3]) & 0xFF)
        );

        $otp = $truncated % (10 ** self::DIGITS);

        return str_pad((string) $otp, self::DIGITS, '0', STR_PAD_LEFT);
    }

    public function verifyCode(string $secret, string $code, ?int $timestamp = null, int $window = 1): bool
    {
        $normalizedCode = trim($code);
        if (preg_match('/^\d{6}$/', $normalizedCode) !== 1) {
            return false;
        }

        $ts = $timestamp ?? time();
        for ($step = -$window; $step <= $window; $step++) {
            $candidate = $this->generateCode($secret, $ts + ($step * self::PERIOD_SECONDS));
            if (hash_equals($candidate, $normalizedCode)) {
                return true;
            }
        }

        return false;
    }

    private function base32Encode(string $bytes): string
    {
        $binary = '';
        $length = strlen($bytes);
        for ($i = 0; $i < $length; $i++) {
            $binary .= str_pad(decbin(ord($bytes[$i])), 8, '0', STR_PAD_LEFT);
        }

        $chunks = str_split($binary, 5);
        $encoded = '';
        foreach ($chunks as $chunk) {
            if (strlen($chunk) < 5) {
                $chunk = str_pad($chunk, 5, '0', STR_PAD_RIGHT);
            }
            $encoded .= self::ALPHABET[bindec($chunk)];
        }

        return $encoded;
    }

    private function base32Decode(string $secret): string
    {
        $cleaned = strtoupper(preg_replace('/[^A-Za-z2-7]/', '', $secret) ?? '');
        if ($cleaned === '') {
            throw new InvalidArgumentException('Invalid Base32 TOTP secret.');
        }

        $binary = '';
        $length = strlen($cleaned);
        for ($i = 0; $i < $length; $i++) {
            $pos = strpos(self::ALPHABET, $cleaned[$i]);
            if ($pos === false) {
                throw new InvalidArgumentException('Invalid Base32 character.');
            }
            $binary .= str_pad(decbin($pos), 5, '0', STR_PAD_LEFT);
        }

        $bytes = '';
        foreach (str_split($binary, 8) as $byteBits) {
            if (strlen($byteBits) === 8) {
                $bytes .= chr((int) bindec($byteBits));
            }
        }

        return $bytes;
    }
}
