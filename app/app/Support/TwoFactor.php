<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

/**
 * The two ways past the second factor: a TOTP code, or a single-use recovery
 * code when the authenticator device is gone.
 *
 * Both paths write to the user before returning true, so a caller can never
 * accept the same credential twice.
 */
class TwoFactor
{
    /**
     * Accept a TOTP code at most once.
     *
     * A code is valid for 30 seconds (plus a ±1 step drift allowance), which is
     * long enough to be replayed by anyone who saw it — a shoulder surfer, a
     * screen recording, a proxy that logs bodies. Storing the matched step and
     * requiring a strictly greater one closes that window.
     */
    public static function verify(User $user, string $code): bool
    {
        $step = Totp::verifyStep((string) $user->two_factor_secret, $code);

        if ($step === null) {
            return false;
        }

        if ($user->two_factor_last_used_step !== null && $step <= $user->two_factor_last_used_step) {
            return false;
        }

        $user->forceFill(['two_factor_last_used_step' => $step])->save();

        return true;
    }

    /**
     * Consume one recovery code. The matching code is removed from the stored
     * set, so it cannot be used again.
     */
    public static function verifyRecoveryCode(User $user, string $code): bool
    {
        $normalized = self::normalize($code);

        if ($normalized === '') {
            return false;
        }

        $codes = $user->two_factor_recovery_codes ?? [];

        foreach ($codes as $index => $hash) {
            if (Hash::check($normalized, $hash)) {
                unset($codes[$index]);
                $user->forceFill(['two_factor_recovery_codes' => array_values($codes)])->save();

                return true;
            }
        }

        return false;
    }

    /**
     * Plaintext codes, shown to the user exactly once.
     *
     * @return list<string>
     */
    public static function generateRecoveryCodes(int $count = 8): array
    {
        $codes = [];

        for ($i = 0; $i < $count; $i++) {
            $codes[] = self::randomCode();
        }

        return $codes;
    }

    /**
     * @param  list<string>  $plainCodes
     * @return list<string>
     */
    public static function hashRecoveryCodes(array $plainCodes): array
    {
        return array_map(
            fn (string $code): string => Hash::make(self::normalize($code)),
            $plainCodes,
        );
    }

    /**
     * Ten characters from an alphabet without look-alikes (no I, L, O, 0, 1),
     * printed as XXXXX-XXXXX so they are easy to copy by hand.
     */
    private static function randomCode(): string
    {
        $alphabet = 'ABCDEFGHJKMNPQRSTUVWXYZ23456789';
        $code = '';

        for ($i = 0; $i < 10; $i++) {
            $code .= $alphabet[random_int(0, strlen($alphabet) - 1)];
        }

        return substr($code, 0, 5).'-'.substr($code, 5);
    }

    private static function normalize(string $code): string
    {
        return strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $code) ?? '');
    }
}
