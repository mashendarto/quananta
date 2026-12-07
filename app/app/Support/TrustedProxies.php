<?php

namespace App\Support;

/**
 * Parse the TRUSTED_PROXIES environment value into what Laravel's
 * `trustProxies(at:)` expects: "*", a single address, or a list of them.
 *
 * Kept out of bootstrap/app.php so the parsing can be tested directly; a typo
 * here silently disables HSTS and secure cookies in production.
 */
class TrustedProxies
{
    /**
     * @return array<int, string>|string|null
     */
    public static function parse(?string $value): array|string|null
    {
        if ($value === null) {
            return null;
        }

        $value = trim($value);

        if ($value === '') {
            return null;
        }

        if ($value === '*') {
            return '*';
        }

        $list = array_values(array_filter(
            array_map('trim', explode(',', $value)),
            fn (string $entry): bool => $entry !== '',
        ));

        return $list === [] ? null : $list;
    }
}
