<?php

namespace App\Support;

/**
 * Minimal RFC 6238 TOTP (SHA-1, 6 digits, 30s period) — no extra dependency.
 * Secrets are stored encrypted; this class only handles base32 + HMAC math.
 */
class Totp
{
    private const ALPHABET = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';

    public static function generateSecret(int $bytes = 20): string
    {
        return self::base32Encode(random_bytes($bytes));
    }

    public static function uri(string $issuer, string $account, string $secret): string
    {
        return sprintf(
            'otpauth://totp/%s:%s?secret=%s&issuer=%s&digits=6&period=30',
            rawurlencode($issuer),
            rawurlencode($account),
            $secret,
            rawurlencode($issuer),
        );
    }

    /**
     * Verify a code allowing ±1 time step (±30s) for clock drift.
     */
    public static function verify(string $secret, string $code): bool
    {
        return self::verifyStep($secret, $code) !== null;
    }

    /**
     * Verify a code and return the time step it matched, or null.
     *
     * Callers that care about replay need the step, not just a boolean: a code
     * stays valid for the whole 30s window, so accepting it twice is possible
     * unless the last accepted step is remembered.
     */
    public static function verifyStep(string $secret, string $code): ?int
    {
        $code = preg_replace('/\D/', '', $code) ?? '';

        if (strlen($code) !== 6) {
            return null;
        }

        $counter = intdiv(time(), 30);

        foreach ([-1, 0, 1] as $offset) {
            if (hash_equals(self::code($secret, $counter + $offset), $code)) {
                return $counter + $offset;
            }
        }

        return null;
    }

    /** Current valid code — used by tests and local debugging only. */
    public static function now(string $secret): string
    {
        return self::code($secret, intdiv(time(), 30));
    }

    private static function code(string $secret, int $counter): string
    {
        $key = self::base32Decode($secret);
        $hash = hash_hmac('sha1', pack('J', $counter), $key, true);
        $offset = ord($hash[19]) & 0x0F;
        $value = unpack('N', substr($hash, $offset, 4))[1] & 0x7FFFFFFF;

        return str_pad((string) ($value % 1000000), 6, '0', STR_PAD_LEFT);
    }

    private static function base32Encode(string $data): string
    {
        $bits = '';
        foreach (str_split($data) as $char) {
            $bits .= str_pad(decbin(ord($char)), 8, '0', STR_PAD_LEFT);
        }

        $out = '';
        foreach (str_split($bits, 5) as $chunk) {
            $out .= self::ALPHABET[bindec(str_pad($chunk, 5, '0'))];
        }

        return $out;
    }

    private static function base32Decode(string $secret): string
    {
        $bits = '';
        foreach (str_split(strtoupper($secret)) as $char) {
            $pos = strpos(self::ALPHABET, $char);
            if ($pos !== false) {
                $bits .= str_pad(decbin($pos), 5, '0', STR_PAD_LEFT);
            }
        }

        $out = '';
        foreach (str_split($bits, 8) as $byte) {
            if (strlen($byte) === 8) {
                $out .= chr(bindec($byte));
            }
        }

        return $out;
    }
}
