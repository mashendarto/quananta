<?php

namespace App\Support;

/**
 * Utilitas format data terjemahan (peta locale => nilai) yang dipakai
 * Spatie Translatable. Dipakai migrasi Task 2.0 untuk membungkus data
 * legacy (plain string / JSON list) menjadi format peta terjemahan.
 */
class Translations
{
    public const LOCALES = ['id', 'en'];

    /**
     * Bungkus nilai kolom mentah menjadi JSON peta terjemahan.
     *
     * Aturan:
     * - null / string kosong → dikembalikan apa adanya.
     * - Peta terjemahan yang sudah valid ({"id": ..., "en": ...}) → utuh.
     * - JSON list / objek non-locale → dibungkus {"id": <nilai>}.
     * - Plain string / JSON scalar → dibungkus {"id": "<string asli>"}.
     */
    public static function wrap(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }

        if ($value === '') {
            return '';
        }

        // Hanya decode bila hasilnya array (list / objek) —
        // scalar JSON tetap dipertahankan sebagai string aslinya.
        $decoded = is_string($value) ? json_decode($value, true) : null;

        if (is_array($decoded)) {
            if (self::isTranslationsMap($decoded)) {
                return $value;
            }

            return json_encode(['id' => $decoded], JSON_UNESCAPED_UNICODE);
        }

        return json_encode(['id' => $value], JSON_UNESCAPED_UNICODE);
    }

    /**
     * Ekstrak nilai terjemahan dari sebuah nilai kolom sesuai locale.
     * Menggunakan fallback locale (default 'id') bila locale target tidak ada.
     * Menerima string JSON atau array yang sudah di-decode.
     * Nilai non-peta dikembalikan apa adanya.
     *
     * @param  string|array|null  $value  Nilai kolom (JSON string atau array decoded)
     * @param  string|null        $locale Locale target (default: locale aktif aplikasi)
     */
    public static function unwrap(mixed $value, ?string $locale = null): mixed
    {
        $locale ??= app()->getLocale();

        // Jika sudah array (hasil getTranslations()), gunakan langsung
        if (is_array($value)) {
            $decoded = $value;
        } elseif (is_string($value) && $value !== '') {
            $decoded = json_decode($value, true);
        } else {
            return $value; // null, '', atau non-string/non-array
        }

        if (! is_array($decoded) || ! self::isTranslationsMap($decoded)) {
            return $value; // kembalikan nilai asli (string JSON atau array non-peta)
        }

        // Coba locale target, lalu fallback 'id', lalu locale pertama yang ada
        $fallbackLocales = array_merge([$locale, 'id'], array_keys($decoded));

        foreach ($fallbackLocales as $loc) {
            if (isset($decoded[$loc])) {
                return $decoded[$loc];
            }
        }

        return null;
    }

    /**
     * Cek apakah array merupakan peta terjemahan
     * (objek asosiatif yang seluruh kuncinya locale yang didukung).
     *
     * @param  array<mixed>  $value
     */
    public static function isTranslationsMap(array $value): bool
    {
        if ($value === [] || array_is_list($value)) {
            return false;
        }

        return array_keys($value) === array_intersect(array_keys($value), self::LOCALES);
    }
}
