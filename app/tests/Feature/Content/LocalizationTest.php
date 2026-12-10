<?php

/**
 * Guards the Indonesian/English copy contract: both locale files must expose
 * the same keys with non-empty strings, so a missing translation cannot ship.
 */
function siteTranslations(string $locale): array
{
    return require lang_path($locale.'/site.php');
}

/**
 * @return array<int, string> Dotted paths for every leaf value.
 */
function translationLeafPaths(array $translations, string $prefix = ''): array
{
    $paths = [];

    foreach ($translations as $key => $value) {
        $path = $prefix === '' ? (string) $key : $prefix.'.'.$key;

        if (is_array($value)) {
            $paths = [...$paths, ...translationLeafPaths($value, $path)];

            continue;
        }

        $paths[] = $path;
    }

    return $paths;
}

test('indonesian and english site files expose the same keys', function () {
    $id = translationLeafPaths(siteTranslations('id'));
    $en = translationLeafPaths(siteTranslations('en'));

    sort($id);
    sort($en);

    expect($en)->toBe($id);
});

test('every site translation is a non-empty string without placeholder markers', function () {
    foreach (['id', 'en'] as $locale) {
        $translations = siteTranslations($locale);

        foreach (translationLeafPaths($translations) as $path) {
            $value = data_get($translations, $path);

            expect($value)
                ->toBeString("Translation [{$locale}.{$path}] is not a string.")
                ->not->toBeEmpty("Translation [{$locale}.{$path}] is empty.")
                ->not->toMatch('/\b(TODO|FIXME|lorem ipsum|xxx)\b/i', "Translation [{$locale}.{$path}] still has a placeholder.");
        }
    }
});
