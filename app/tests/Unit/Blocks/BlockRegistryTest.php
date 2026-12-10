<?php

namespace Tests\Unit\Blocks;

use App\Services\Blocks\BlockRegistry;

test('block registry returns all 12 defined block types', function () {
    $registry = new BlockRegistry;

    $blocks = $registry->getTypes();

    expect($blocks)->toBeArray()
        ->toHaveCount(12)
        ->toHaveKeys([
            'hero',
            'text',
            'heading',
            'list',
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
    'heading',
    'list',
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

test('each block definition declares a fields schema for the editor', function (string $type) {
    $registry = new BlockRegistry;
    $definition = $registry->getDefinition($type);

    expect($definition)->toHaveKey('fields')
        ->and($definition['fields'])->toBeArray();

    foreach ($definition['fields'] as $field) {
        expect($field)->toHaveKeys(['name', 'label', 'type'])
            ->and($field['name'])->toBeString()->not->toBeEmpty()
            ->and($field['label'])->toBeString()->not->toBeEmpty()
            ->and($field['type'])->toBeIn(['text', 'textarea', 'url', 'number', 'media', 'gallery']);
    }
})->with([
    'hero',
    'text',
    'heading',
    'list',
    'image',
    'gallery',
    'cta',
    'stats',
    'testimonial',
    'accordion',
    'tabs',
    'divider',
]);

test('divider block has no editable fields', function () {
    $registry = new BlockRegistry;

    expect($registry->getDefinition('divider')['fields'])->toBeEmpty();
});

test('hero block exposes heading and subheading fields', function () {
    $registry = new BlockRegistry;

    $fieldNames = array_column($registry->getDefinition('hero')['fields'], 'name');

    expect($fieldNames)->toContain('heading')
        ->and($fieldNames)->toContain('subheading');
});

test('text block exposes a textarea body field', function () {
    $registry = new BlockRegistry;

    $fields = $registry->getDefinition('text')['fields'];

    expect($fields[0]['name'])->toBe('text')
        ->and($fields[0]['type'])->toBe('textarea');
});

test('field defaults match declared fields', function (string $type) {
    $registry = new BlockRegistry;
    $definition = $registry->getDefinition($type);

    $fieldNames = array_column($definition['fields'], 'name');
    $defaultKeys = array_keys($definition['defaults']);

    expect(count($defaultKeys))->toBeLessThanOrEqual(count($fieldNames));

    foreach ($defaultKeys as $key) {
        expect($fieldNames)->toContain($key);
    }
})->with([
    'hero',
    'text',
    'heading',
    'list',
    'image',
    'gallery',
    'cta',
    'stats',
    'testimonial',
    'accordion',
    'tabs',
    'divider',
]);
