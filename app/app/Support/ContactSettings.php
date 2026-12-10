<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Support\Facades\Lang;

/**
 * Editable copy for the Contact page.
 *
 * Everything on /contact except the page title/meta (managed in Pages) and the
 * form labels (UI copy in lang/site.php) is resolved here: the hero subtitle,
 * the four info-rail values, and the map title. The same email and phone feed
 * the JSON-LD ContactPage block, so the address a visitor copies and the
 * address search engines read cannot drift apart.
 *
 * Values are stored in the `settings` table as JSON keyed by locale, e.g.
 * {"id":"…","en":"…"}. An empty locale falls back to lang/site.php (or the
 * literal default for email/phone), so a fresh install renders the approved
 * copy without a seeding step and clearing a field never leaves a blank slot.
 */
final class ContactSettings
{
    public const HERO_SUBTITLE = 'contact.hero_subtitle';

    public const ADDRESS = 'contact.address';

    public const EMAIL = 'contact.email';

    public const PHONE = 'contact.phone';

    public const HOURS = 'contact.hours';

    public const MAP_TITLE = 'contact.map_title';

    /** @var list<string> */
    public const LOCALES = ['id', 'en'];

    public const DEFAULT_EMAIL = 'info@quananta.com';

    public const DEFAULT_PHONE = '+62 21 1234 5678';

    /**
     * Setting key => short slot name, in the order the admin form shows them.
     *
     * @var array<string, string>
     */
    public const SLOTS = [
        'hero_subtitle' => self::HERO_SUBTITLE,
        'address' => self::ADDRESS,
        'email' => self::EMAIL,
        'phone' => self::PHONE,
        'hours' => self::HOURS,
        'map_title' => self::MAP_TITLE,
    ];

    /**
     * @return list<string>
     */
    public static function keys(): array
    {
        return array_values(self::SLOTS);
    }

    /**
     * Every slot with both locales, stored value first and the fallback second.
     * The admin form edits this shape directly.
     *
     * @return array<string, array<string, string>>
     */
    public static function resolved(): array
    {
        $stored = self::stored();
        $resolved = [];

        foreach (self::SLOTS as $slot => $key) {
            $fallbacks = self::fallbacks($slot);

            foreach (self::LOCALES as $locale) {
                $value = is_array($stored[$key] ?? null) ? ($stored[$key][$locale] ?? null) : null;

                $resolved[$slot][$locale] = self::clean($value) ?? $fallbacks[$locale];
            }
        }

        return $resolved;
    }

    /**
     * The same shape collapsed to one locale for rendering.
     *
     * @return array{
     *     hero_subtitle: string,
     *     address: string,
     *     email: string,
     *     phone: string,
     *     hours: string,
     *     map_title: string
     * }
     */
    public static function forLocale(?string $locale = null): array
    {
        $locale ??= app()->getLocale();
        $resolved = self::resolved();

        $pick = fn (array $map): string => $map[$locale] ?? $map['id'] ?? '';

        return [
            'hero_subtitle' => $pick($resolved['hero_subtitle']),
            'address' => $pick($resolved['address']),
            'email' => $pick($resolved['email']),
            'phone' => $pick($resolved['phone']),
            'hours' => $pick($resolved['hours']),
            'map_title' => $pick($resolved['map_title']),
        ];
    }

    /**
     * Persist the admin payload. Only known slots are written; a field left
     * blank is stored as an empty string so the fallback takes over.
     *
     * @param  array<string, mixed>  $input
     */
    public static function save(array $input): void
    {
        foreach (self::SLOTS as $slot => $key) {
            if (! array_key_exists($slot, $input)) {
                continue;
            }

            Setting::query()->updateOrCreate(
                ['key' => $key],
                ['value' => json_encode(self::textPayload($input[$slot]), JSON_UNESCAPED_UNICODE)],
            );
        }
    }

    /**
     * A `tel:` href from the display number, keeping the leading plus and
     * dropping the spaces and punctuation a dialler cannot use.
     */
    public static function phoneHref(string $phone): string
    {
        return 'tel:'.preg_replace('/[^0-9+]/', '', $phone);
    }

    /**
     * Stored rows decoded once, keyed by setting key.
     *
     * @return array<string, mixed>
     */
    private static function stored(): array
    {
        return Setting::query()
            ->whereIn('key', self::keys())
            ->pluck('value', 'key')
            ->map(function ($value) {
                if (! is_string($value) || $value === '') {
                    return null;
                }

                $decoded = json_decode($value, true);

                return is_array($decoded) ? $decoded : null;
            })
            ->all();
    }

    /**
     * The approved copy for one slot, per locale.
     *
     * @return array<string, string>
     */
    private static function fallbacks(string $slot): array
    {
        $langKey = match ($slot) {
            'hero_subtitle' => 'site.contact.subtitle',
            'address' => 'site.contact.address_value',
            'hours' => 'site.contact.hours_value',
            'map_title' => 'site.contact.map_title',
            default => null,
        };

        $literal = match ($slot) {
            'email' => self::DEFAULT_EMAIL,
            'phone' => self::DEFAULT_PHONE,
            default => null,
        };

        $fallbacks = [];

        foreach (self::LOCALES as $locale) {
            $fallbacks[$locale] = $langKey !== null
                ? (string) Lang::get($langKey, [], $locale)
                : (string) $literal;
        }

        return $fallbacks;
    }

    /**
     * @return array{id: string, en: string}
     */
    private static function textPayload(mixed $input): array
    {
        $input = is_array($input) ? $input : [];

        $payload = [];

        foreach (self::LOCALES as $locale) {
            $value = $input[$locale] ?? '';
            $payload[$locale] = is_string($value) ? trim($value) : '';
        }

        return $payload;
    }

    private static function clean(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $value = trim($value);

        return $value === '' ? null : $value;
    }
}
