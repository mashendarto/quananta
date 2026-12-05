<?php

use App\Rules\ValidContentBlocks;

function blocksPayload(array $blocks): string
{
    return json_encode($blocks);
}

test('valid per-type data passes and is preserved in normalized output', function () {
    $rule = new ValidContentBlocks;

    $rule->validate('content_blocks', blocksPayload([
        ['id' => 'a1', 'type' => 'hero', 'data' => ['heading' => 'Selamat datang', 'subheading' => 'Di Quananta']],
        ['id' => 'a2', 'type' => 'testimonial', 'data' => ['quote' => 'Luar biasa', 'author' => 'Budi']],
    ]), fn () => throw new RuntimeException('should not fail'));

    $blocks = $rule->normalized();

    expect($blocks)->toBeArray()->toHaveCount(2)
        ->and($blocks[0]['data']['heading'])->toBe('Selamat datang')
        ->and($blocks[1]['data']['author'])->toBe('Budi');
});

test('field exceeding its rule fails with block position and type label', function () {
    $rule = new ValidContentBlocks;

    $failed = false;

    $rule->validate('content_blocks', blocksPayload([
        ['id' => 'a1', 'type' => 'text', 'data' => ['text' => 'ok']],
        ['id' => 'a2', 'type' => 'hero', 'data' => ['heading' => str_repeat('x', 256)]],
    ]), function (string $message) use (&$failed) {
        $failed = true;

        expect($message)->toContain('Blok #2')
            ->and($message)->toContain('Hero');
    });

    expect($failed)->toBeTrue()
        ->and($rule->normalized())->toBeNull();
});

test('field with wrong type fails per-type validation', function () {
    $rule = new ValidContentBlocks;

    $failed = false;

    $rule->validate('content_blocks', blocksPayload([
        ['id' => 'a1', 'type' => 'stats', 'data' => ['title' => ['bukan', 'string']]],
    ]), function (string $message) use (&$failed) {
        $failed = true;
    });

    expect($failed)->toBeTrue()
        ->and($rule->normalized())->toBeNull();
});

test('unknown data keys are stripped during normalization', function () {
    $rule = new ValidContentBlocks;

    $rule->validate('content_blocks', blocksPayload([
        ['id' => 'a1', 'type' => 'hero', 'data' => [
            'heading' => 'Judul',
            'blockId' => 'hijack-attempt',
            'path' => '/etc/passwd',
        ]],
    ]), fn () => throw new RuntimeException('should not fail'));

    $blocks = $rule->normalized();

    expect($blocks[0]['data'])->toBe(['heading' => 'Judul']);
});

test('fields without rules are kept but fields outside the definition are stripped', function () {
    // CTA: button_text/button_url ada di fields, tidak ada di rules — tetap disimpan.
    $rule = new ValidContentBlocks;

    $rule->validate('content_blocks', blocksPayload([
        ['id' => 'a1', 'type' => 'cta', 'data' => [
            'heading' => 'Mulai sekarang',
            'button_text' => 'Hubungi kami',
            'button_url' => 'https://quananta.id/kontak',
            'rogue_key' => 'harus hilang',
        ]],
    ]), fn () => throw new RuntimeException('should not fail'));

    expect($rule->normalized()[0]['data'])->toBe([
        'heading' => 'Mulai sekarang',
        'button_text' => 'Hubungi kami',
        'button_url' => 'https://quananta.id/kontak',
    ]);
});

test('divider block with no fields accepts arbitrary empty normalization', function () {
    $rule = new ValidContentBlocks;

    $rule->validate('content_blocks', blocksPayload([
        ['id' => 'a1', 'type' => 'divider', 'data' => ['anything' => 'x']],
    ]), fn () => throw new RuntimeException('should not fail'));

    expect($rule->normalized()[0]['data'])->toBe([]);
});

test('empty and null payloads normalize to an empty list', function () {
    $empty = new ValidContentBlocks;
    $empty->validate('content_blocks', '', fn () => throw new RuntimeException('should not fail'));

    $null = new ValidContentBlocks;
    $null->validate('content_blocks', null, fn () => throw new RuntimeException('should not fail'));

    expect($empty->normalized())->toBe([])
        ->and($null->normalized())->toBe([]);
});
