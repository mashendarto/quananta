<?php

use App\Support\Translations;

// ============================================================================
// PEMUATAN DATA LEGACY → FORMAT TRANSLATIONS (dipakai migrasi Task 2.0)
// ============================================================================

test('wrap bundles plain string as indonesian translation', function () {
    expect(Translations::wrap('Tentang Kami'))
        ->toBe(json_encode(['id' => 'Tentang Kami'], JSON_UNESCAPED_UNICODE));
});

test('wrap preserves unicode characters', function () {
    $wrapped = Translations::wrap('Pendampingan — keuangan "unggul" & terpercaya');

    expect(json_decode($wrapped, true))->toBe(['id' => 'Pendampingan — keuangan "unggul" & terpercaya']);
});

test('wrap bundles json list as indonesian translation', function () {
    $list = json_encode([['label' => 'Penghematan', 'value' => '35%']]);

    expect(Translations::wrap($list))
        ->toBe(json_encode(['id' => [['label' => 'Penghematan', 'value' => '35%']]], JSON_UNESCAPED_UNICODE));
});

test('wrap bundles json scalar value', function () {
    expect(Translations::wrap('123'))->toBe(json_encode(['id' => '123']));
});

test('wrap bundles non locale assoc array', function () {
    $assoc = json_encode(['label' => 'Penghematan']);

    expect(Translations::wrap($assoc))
        ->toBe(json_encode(['id' => ['label' => 'Penghematan']], JSON_UNESCAPED_UNICODE));
});

test('wrap keeps existing translations map untouched', function () {
    $map = json_encode(['id' => 'Tentang Kami', 'en' => 'About Us']);

    expect(Translations::wrap($map))->toBe($map);
});

test('wrap keeps null and empty string untouched', function () {
    expect(Translations::wrap(null))->toBeNull();
    expect(Translations::wrap(''))->toBe('');
});

test('wrap handles already wrapped id-only map', function () {
    $map = json_encode(['id' => 'Tentang Kami']);

    expect(Translations::wrap($map))->toBe($map);
});

test('unwrap extracts indonesian value from translations map', function () {
    $map = json_encode(['id' => 'Tentang Kami', 'en' => 'About Us']);

    expect(Translations::unwrap($map))->toBe('Tentang Kami');
});

test('unwrap returns plain value as is', function () {
    expect(Translations::unwrap('Tentang Kami'))->toBe('Tentang Kami');
    expect(Translations::unwrap(null))->toBeNull();
});

test('unwrap extracts indonesian list from translations map', function () {
    $map = json_encode(['id' => [['label' => 'Penghematan']], 'en' => [['label' => 'Saving']]]);

    expect(Translations::unwrap($map))->toBe([['label' => 'Penghematan']]);
});
