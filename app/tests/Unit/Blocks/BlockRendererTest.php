<?php

namespace Tests\Unit\Blocks;

use App\Services\Blocks\BlockRegistry;
use App\Services\Blocks\BlockRenderer;

test('block renderer returns empty string for empty blocks', function () {
    expect((new BlockRenderer)->render([]))->toBe('');
});

test('block renderer renders a hero block with heading and subheading', function () {
    $html = (new BlockRenderer)->render([
        ['id' => '01H', 'type' => 'hero', 'data' => [
            'heading' => 'Konsultan Keuangan Terpercaya',
            'subheading' => 'Membantu bisnis Anda tumbuh',
        ]],
    ]);

    expect($html)->toContain('Konsultan Keuangan Terpercaya')
        ->and($html)->toContain('Membantu bisnis Anda tumbuh');
});

test('block renderer renders blocks in the given order', function () {
    $html = (new BlockRenderer)->render([
        ['id' => '01A', 'type' => 'text', 'data' => ['text' => 'Blok pertama']],
        ['id' => '01B', 'type' => 'text', 'data' => ['text' => 'Blok kedua']],
    ]);

    $first = mb_strpos($html, 'Blok pertama');
    $second = mb_strpos($html, 'Blok kedua');

    expect($first)->not->toBeFalse()
        ->and($second)->not->toBeFalse()
        ->and($first)->toBeLessThan($second);
});

test('block renderer merges registry defaults into block data without errors', function () {
    $html = (new BlockRenderer)->render([
        ['type' => 'hero', 'data' => ['heading' => 'Judul Saja']],
    ]);

    expect($html)->toContain('Judul Saja');
});

test('block renderer skips unknown block types', function () {
    $html = (new BlockRenderer)->render([
        ['type' => 'unknown-block', 'data' => ['heading' => 'XSS']],
        ['type' => 'divider', 'data' => []],
    ]);

    expect($html)->toContain('<hr')
        ->and($html)->not->toContain('unknown-block');
});

test('block renderer ignores malformed blocks', function () {
    $html = (new BlockRenderer)->render([
        'not-an-array',
        ['type' => 'text'],
        ['type' => 'text', 'data' => 'nope'],
        ['type' => 'text', 'data' => ['text' => 'Blok valid']],
    ]);

    expect($html)->toContain('Blok valid');
});

test('block renderer escapes user content', function () {
    $html = (new BlockRenderer)->render([
        ['type' => 'text', 'data' => ['text' => '<script>alert(1)</script>']],
    ]);

    expect($html)->not->toContain('<script>alert(1)</script>')
        ->and($html)->toContain('&lt;script&gt;');
});

test('block renderer renders every registered block type without errors', function (string $type) {
    $registry = new BlockRegistry;
    $definition = $registry->getDefinition($type);

    $html = (new BlockRenderer)->render([
        ['id' => '01X', 'type' => $type, 'data' => $definition['defaults']],
    ]);

    expect($html)->toBeString();
})->with([
    'hero',
    'text',
    'image',
    'gallery',
    'cta',
    'stats',
    'testimonial',
    'accordion',
    'tabs',
    'divider',
]);

test('block renderer renders every registered type with fully populated data', function (string $type) {
    $registry = new BlockRegistry;
    $definition = $registry->getDefinition($type);

    $data = array_map(
        fn ($value) => is_array($value)
            ? [['url' => 'Nilaikes', 'alt' => 'Nilaikes', 'caption' => 'Nilaikes']]
            : 'Nilaikes',
        $definition['defaults'],
    );

    $html = (new BlockRenderer)->render([
        ['id' => '01Y', 'type' => $type, 'data' => $data],
    ]);

    expect($html)->toContain('Nilaikes');
})->with([
    'hero',
    'text',
    'image',
    'gallery',
    'cta',
    'stats',
    'testimonial',
    'accordion',
    'tabs',
]);
