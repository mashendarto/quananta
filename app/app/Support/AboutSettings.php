<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Support\Facades\Lang;

/**
 * Editable copy for the About page.
 *
 * Everything on /about except the page title/meta (managed in Pages) and the
 * team members themselves (managed in Team) is resolved here: the hero
 * subtitle, the three story paragraphs, the vision statement, the two values,
 * the team intro, and the partner band heading plus its five bank names.
 *
 * Values are stored in the `settings` table as JSON keyed by locale, e.g.
 * {"id":"…","en":"…"}. An empty locale falls back to lang/site.php, so a
 * fresh install renders the approved copy without a seeding step, and clearing
 * a field in the admin never leaves a blank slot on the public page.
 */
final class AboutSettings
{
    public const HERO_SUBTITLE = 'about.hero_subtitle';

    public const STORY = 'about.story';

    public const VISION = 'about.vision';

    public const VALUES = 'about.values';

    public const TEAM_INTRO = 'about.team_intro';

    public const PARTNERS_TITLE = 'about.partners.title';

    public const PARTNERS_SUBTITLE = 'about.partners.subtitle';

    public const PARTNERS_NAMES = 'about.partners.names';

    /** @var list<string> */
    public const LOCALES = ['id', 'en'];

    public const STORY_PARAGRAPHS = 3;

    public const VALUE_COUNT = 2;

    /** @var list<string> */
    public const PARTNER_BANKS = [
        'bank_mandiri',
        'bank_bca',
        'bank_bni',
        'bank_cimb_niaga',
        'maybank',
    ];

    /**
     * @return list<string>
     */
    public static function keys(): array
    {
        return [
            self::HERO_SUBTITLE,
            self::STORY,
            self::VISION,
            self::VALUES,
            self::TEAM_INTRO,
            self::PARTNERS_TITLE,
            self::PARTNERS_SUBTITLE,
            self::PARTNERS_NAMES,
        ];
    }

    /**
     * Every slot with both locales, stored value first and the language file as
     * the fallback. The admin form edits this shape directly.
     *
     * @return array{
     *     hero_subtitle: array<string, string>,
     *     story: list<array<string, string>>,
     *     vision: array<string, string>,
     *     values: list<array{title: array<string, string>, desc: array<string, string>}>,
     *     team_intro: array<string, string>,
     *     partners_title: array<string, string>,
     *     partners_subtitle: array<string, string>,
     *     partner_names: list<array<string, string>>
     * }
     */
    public static function resolved(): array
    {
        $stored = self::stored();

        return [
            'hero_subtitle' => self::translateText($stored[self::HERO_SUBTITLE] ?? null, 'site.about.subtitle'),
            'story' => self::translateStory($stored[self::STORY] ?? null),
            'vision' => self::translateText($stored[self::VISION] ?? null, 'site.about.vision'),
            'values' => self::translateValues($stored[self::VALUES] ?? null),
            'team_intro' => self::translateText($stored[self::TEAM_INTRO] ?? null, 'site.about.team_intro'),
            'partners_title' => self::translateText($stored[self::PARTNERS_TITLE] ?? null, 'site.trust.title'),
            'partners_subtitle' => self::translateText($stored[self::PARTNERS_SUBTITLE] ?? null, 'site.trust.subtitle'),
            'partner_names' => self::translatePartnerNames($stored[self::PARTNERS_NAMES] ?? null),
        ];
    }

    /**
     * The same shape, collapsed to one locale for rendering. Empty paragraphs
     * are dropped so the lead paragraph is always the first non-empty one.
     *
     * @return array{
     *     hero_subtitle: string,
     *     story: list<string>,
     *     vision: string,
     *     values: list<array{title: string, desc: string}>,
     *     team_intro: string,
     *     partners_title: string,
     *     partners_subtitle: string,
     *     partner_names: list<string>
     * }
     */
    public static function forLocale(?string $locale = null): array
    {
        $locale ??= app()->getLocale();
        $resolved = self::resolved();

        $pick = fn (array $map): string => $map[$locale] ?? $map['id'] ?? '';

        return [
            'hero_subtitle' => $pick($resolved['hero_subtitle']),
            'story' => array_values(array_filter(
                array_map($pick, $resolved['story']),
                fn (string $paragraph): bool => $paragraph !== '',
            )),
            'vision' => $pick($resolved['vision']),
            'values' => array_map(
                fn (array $value): array => [
                    'title' => $pick($value['title']),
                    'desc' => $pick($value['desc']),
                ],
                $resolved['values'],
            ),
            'team_intro' => $pick($resolved['team_intro']),
            'partners_title' => $pick($resolved['partners_title']),
            'partners_subtitle' => $pick($resolved['partners_subtitle']),
            'partner_names' => array_values(array_filter(
                array_map($pick, $resolved['partner_names']),
                fn (string $name): bool => $name !== '',
            )),
        ];
    }

    /**
     * Persist the admin payload. Only known slots are written; a field left
     * blank is stored as an empty string so the language fallback takes over.
     *
     * @param  array<string, mixed>  $input
     */
    public static function save(array $input): void
    {
        $payload = [];

        if (array_key_exists('hero_subtitle', $input)) {
            $payload[self::HERO_SUBTITLE] = self::textPayload($input['hero_subtitle']);
        }

        if (array_key_exists('story', $input)) {
            $story = [];
            for ($index = 0; $index < self::STORY_PARAGRAPHS; $index++) {
                $story[] = self::textPayload($input['story'][$index] ?? []);
            }
            $payload[self::STORY] = $story;
        }

        if (array_key_exists('vision', $input)) {
            $payload[self::VISION] = self::textPayload($input['vision']);
        }

        if (array_key_exists('values', $input)) {
            $values = [];
            for ($index = 0; $index < self::VALUE_COUNT; $index++) {
                $value = is_array($input['values'][$index] ?? null) ? $input['values'][$index] : [];
                $values[] = [
                    'title' => self::textPayload($value['title'] ?? []),
                    'desc' => self::textPayload($value['desc'] ?? []),
                ];
            }
            $payload[self::VALUES] = $values;
        }

        if (array_key_exists('team_intro', $input)) {
            $payload[self::TEAM_INTRO] = self::textPayload($input['team_intro']);
        }

        if (array_key_exists('partners_title', $input)) {
            $payload[self::PARTNERS_TITLE] = self::textPayload($input['partners_title']);
        }

        if (array_key_exists('partners_subtitle', $input)) {
            $payload[self::PARTNERS_SUBTITLE] = self::textPayload($input['partners_subtitle']);
        }

        if (array_key_exists('partner_names', $input)) {
            $names = [];
            foreach (self::PARTNER_BANKS as $index => $bank) {
                $names[] = self::textPayload($input['partner_names'][$index] ?? []);
            }
            $payload[self::PARTNERS_NAMES] = $names;
        }

        foreach ($payload as $key => $value) {
            Setting::query()->updateOrCreate(
                ['key' => $key],
                ['value' => json_encode($value, JSON_UNESCAPED_UNICODE)],
            );
        }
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

    /**
     * @return array<string, string>
     */
    private static function translateText(mixed $raw, string $langKey): array
    {
        $stored = is_array($raw) ? $raw : [];

        $translated = [];

        foreach (self::LOCALES as $locale) {
            $translated[$locale] = self::clean($stored[$locale] ?? null)
                ?? (string) Lang::get($langKey, [], $locale);
        }

        return $translated;
    }

    /**
     * @return list<array<string, string>>
     */
    private static function translateStory(mixed $raw): array
    {
        $items = is_array($raw) ? array_values($raw) : [];

        $fallbacks = [];
        foreach (self::LOCALES as $locale) {
            $fallbacks[$locale] = (array) Lang::get('site.about.story', [], $locale);
        }

        $story = [];

        for ($index = 0; $index < self::STORY_PARAGRAPHS; $index++) {
            $item = is_array($items[$index] ?? null) ? $items[$index] : [];

            foreach (self::LOCALES as $locale) {
                $story[$index][$locale] = self::clean($item[$locale] ?? null)
                    ?? (string) ($fallbacks[$locale][$index] ?? '');
            }
        }

        return $story;
    }

    /**
     * @return list<array{title: array<string, string>, desc: array<string, string>}>
     */
    private static function translateValues(mixed $raw): array
    {
        $items = is_array($raw) ? array_values($raw) : [];

        $fallbacks = [];
        foreach (self::LOCALES as $locale) {
            $fallbacks[$locale] = (array) Lang::get('site.about.values', [], $locale);
        }

        $values = [];

        for ($index = 0; $index < self::VALUE_COUNT; $index++) {
            $item = is_array($items[$index] ?? null) ? $items[$index] : [];
            $title = is_array($item['title'] ?? null) ? $item['title'] : [];
            $desc = is_array($item['desc'] ?? null) ? $item['desc'] : [];

            foreach (self::LOCALES as $locale) {
                $fallback = is_array($fallbacks[$locale][$index] ?? null)
                    ? $fallbacks[$locale][$index]
                    : [];

                $values[$index]['title'][$locale] = self::clean($title[$locale] ?? null)
                    ?? (string) ($fallback['title'] ?? '');
                $values[$index]['desc'][$locale] = self::clean($desc[$locale] ?? null)
                    ?? (string) ($fallback['desc'] ?? '');
            }
        }

        return $values;
    }

    /**
     * @return list<array<string, string>>
     */
    private static function translatePartnerNames(mixed $raw): array
    {
        $items = is_array($raw) ? array_values($raw) : [];

        $names = [];

        foreach (self::PARTNER_BANKS as $index => $bank) {
            $item = is_array($items[$index] ?? null) ? $items[$index] : [];

            foreach (self::LOCALES as $locale) {
                $names[$index][$locale] = self::clean($item[$locale] ?? null)
                    ?? (string) Lang::get('site.partners.'.$bank, [], $locale);
            }
        }

        return $names;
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
