<?php

namespace Tests\Unit\Blocks;

use App\Services\Blocks\BlockRegistry;

test('block registry returns all 10 defined block types', function () {
    $registry = new BlockRegistry;

    $blocks = $registry->getTypes();

    expect($blocks)->toBeArray()
        ->toHaveCount(10)
        ->toHaveKeys([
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
});

test('each block definition has label, icon, default data, and validation rules', function (string $type) {
    $registry = new BlockRegistry;
    $definition = $registry->getDefinition($type);

    expect($definition)->toBeArray()
        ->toHaveKeys(['label', 'icon', 'category', 'defaults', 'rules']);

    expect($definition['label'])->toBeString()->not->toBeEmpty();
    expect($definition['icon'])->toBeString()->not->toBeEmpty();
    expect($definition['category'])->toBeString()->not->toBeEmpty();
    expect($definition['defaults'])->toBeArray();
    expect($definition['rules'])->toBeArray();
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

test('block registry rejects invalid block type', function () {
    $registry = new BlockRegistry;

    expect(fn () => $registry->getDefinition('invalid-type'))
        ->toThrow(\InvalidArgumentException::class);
});
