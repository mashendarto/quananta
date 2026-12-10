<?php

namespace App\Support;

use App\Rules\ValidContentBlocks;
use Illuminate\Http\Request;

/**
 * Helpers for the admin forms that edit one language per tab.
 *
 * The forms post `title[id]` / `title[en]` style payloads. Everything here has
 * two jobs: accept the older single-language payloads (a plain string, or a
 * bare JSON body) without breaking callers such as tests, and turn the
 * submitted map into what Spatie Translatable stores.
 */
final class LocaleForm
{
    /**
     * Wrap legacy single-language input as the Indonesian translation.
     *
     * Existing tests and any caller that predates the locale tabs still send
     * `title` as a string and `content` as a JSON string. Left alone, the
     * `array:id,en` rule would reject them, so the value is moved to `id`
     * before validation runs.
     *
     * @param  array<int, string>  $fields
     */
    public static function normalize(Request $request, array $fields): void
    {
        foreach ($fields as $field) {
            $value = $request->input($field);

            if (is_string($value)) {
                $request->merge([$field => ['id' => $value]]);
            }
        }
    }

    /**
     * Drop blank values instead of storing them.
     *
     * A locale without its own text falls back to Indonesian, so an empty
     * English tab must not publish empty strings.
     *
     * @param  array<string, mixed>|null  $values
     * @return array<string, mixed>
     */
    public static function filled(?array $values): array
    {
        return array_filter(
            $values ?? [],
            fn ($value) => is_string($value) ? trim($value) !== '' : $value !== null
        );
    }

    /**
     * Normalized blocks per locale, taken from validated rules.
     *
     * Only locales the editor actually submitted are written; an empty tab is
     * left out so the site keeps serving the fallback locale.
     *
     * @param  array<string, ValidContentBlocks>  $rules
     * @return array<string, array<int, array{type: string, data: array<string, mixed>}>>
     */
    public static function blockMap(Request $request, array $rules, string $field): array
    {
        $map = [];

        foreach (Translations::LOCALES as $locale) {
            if (! $request->has($field.'.'.$locale)) {
                continue;
            }

            $normalized = $rules[$locale]->normalized() ?? [];

            if ($normalized !== []) {
                $map[$locale] = $normalized;
            }
        }

        return $map;
    }
}
