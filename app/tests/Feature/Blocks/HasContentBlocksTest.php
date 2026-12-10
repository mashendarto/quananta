<?php

use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

describe('HasContentBlocks - Reading blocks', function () {
    test('contentBlocks returns empty array when content_blocks is null', function () {
        $page = Page::factory()->create(['content_blocks' => null]);

        expect($page->contentBlocks())->toBeArray()->toBeEmpty();
    });

    test('contentBlocks returns normalized blocks with id, type, and data keys', function () {
        $page = Page::factory()->create([
            'content_blocks' => [
                ['type' => 'text', 'data' => ['text' => 'Hello']],
            ],
        ]);

        $blocks = $page->contentBlocks();

        expect($blocks)->toHaveCount(1)
            ->and($blocks[0])->toHaveKeys(['id', 'type', 'data'])
            ->and($blocks[0]['type'])->toBe('text')
            ->and($blocks[0]['data'])->toBe(['text' => 'Hello']);
    });

    test('blocks missing data key are normalized with empty data array', function () {
        $page = Page::factory()->create([
            'content_blocks' => [
                ['type' => 'divider'],
            ],
        ]);

        $blocks = $page->contentBlocks();

        expect($blocks[0]['data'])->toBeArray()->toBeEmpty();
    });

    test('contentBlocks preserves existing ids when present', function () {
        $page = Page::factory()->create([
            'content_blocks' => [
                ['id' => 'existing-id', 'type' => 'text', 'data' => ['text' => 'Hi']],
            ],
        ]);

        expect($page->contentBlocks()[0]['id'])->toBe('existing-id');
    });
});

describe('HasContentBlocks - Adding blocks', function () {
    test('addBlock appends block with unique id and persists it', function () {
        $page = Page::factory()->create(['content_blocks' => null]);

        $block = $page->addBlock('text', ['text' => 'Bersama tumbuh']);

        expect($block['type'])->toBe('text')
            ->and($block['data'])->toBe(['text' => 'Bersama tumbuh'])
            ->and($block['id'])->toBeString()->not->toBeEmpty();

        $page->refresh();

        expect($page->contentBlocks())->toHaveCount(1)
            ->and($page->contentBlocks()[0]['id'])->toBe($block['id']);
    });

    test('addBlock without data uses empty data array', function () {
        $page = Page::factory()->create();

        $block = $page->addBlock('divider');

        expect($block['data'])->toBe([]);
    });

    test('two added blocks receive distinct ids', function () {
        $page = Page::factory()->create(['content_blocks' => null]);

        $first = $page->addBlock('text');
        $second = $page->addBlock('text');

        expect($first['id'])->not->toBe($second['id'])
            ->and($page->contentBlocks())->toHaveCount(2);
    });

    test('addBlock rejects invalid block types', function () {
        $page = Page::factory()->create();

        expect(fn () => $page->addBlock('not-a-block'))
            ->toThrow(InvalidArgumentException::class);
    });
});

describe('HasContentBlocks - Updating and removing blocks', function () {
    test('updateBlock merges new data into existing block and persists', function () {
        $page = Page::factory()->create(['content_blocks' => null]);
        $block = $page->addBlock('text', ['text' => 'Awal']);

        $updated = $page->updateBlock($block['id'], ['text' => 'Revisi', 'align' => 'center']);

        expect($updated)->toBeTrue();

        $page->refresh();
        $blocks = $page->contentBlocks();

        expect($blocks[0]['data']['text'])->toBe('Revisi')
            ->and($blocks[0]['data']['align'])->toBe('center')
            ->and($blocks[0]['type'])->toBe('text');
    });

    test('updateBlock returns false for unknown block id', function () {
        $page = Page::factory()->create(['content_blocks' => null]);
        $page->addBlock('text');

        expect($page->updateBlock('missing-id', ['text' => 'x']))->toBeFalse();
    });

    test('removeBlock deletes block by id and persists', function () {
        $page = Page::factory()->create(['content_blocks' => null]);
        $first = $page->addBlock('text');
        $second = $page->addBlock('divider');

        expect($page->removeBlock($first['id']))->toBeTrue();

        $page->refresh();
        $blocks = $page->contentBlocks();

        expect($blocks)->toHaveCount(1)
            ->and($blocks[0]['id'])->toBe($second['id']);
    });

    test('removeBlock returns false for unknown block id', function () {
        $page = Page::factory()->create(['content_blocks' => null]);

        expect($page->removeBlock('missing-id'))->toBeFalse();
    });
});

describe('HasContentBlocks - Reordering blocks', function () {
    test('reorderBlocks reorders blocks according to given id order and persists', function () {
        $page = Page::factory()->create(['content_blocks' => null]);
        $a = $page->addBlock('text', ['text' => 'Pertama']);
        $b = $page->addBlock('divider');
        $c = $page->addBlock('cta', ['heading' => 'Hubungi']);

        expect($page->reorderBlocks([$c['id'], $a['id'], $b['id']]))->toBeTrue();

        $page->refresh();
        $blocks = $page->contentBlocks();

        expect(array_column($blocks, 'id'))->toBe([$c['id'], $a['id'], $b['id']]);
    });

    test('reorderBlocks returns false when ids do not match existing blocks', function () {
        $page = Page::factory()->create(['content_blocks' => null]);
        $a = $page->addBlock('text');

        expect($page->reorderBlocks([$a['id'], 'ghost-id']))->toBeFalse();
    });

    test('moveBlock swaps two blocks by index and persists', function () {
        $page = Page::factory()->create(['content_blocks' => null]);
        $a = $page->addBlock('text', ['text' => 'A']);
        $b = $page->addBlock('divider');
        $c = $page->addBlock('cta');

        expect($page->moveBlock(0, 2))->toBeTrue();

        $page->refresh();
        $blocks = $page->contentBlocks();

        expect($blocks[0]['id'])->toBe($b['id'])
            ->and($blocks[1]['id'])->toBe($c['id'])
            ->and($blocks[2]['id'])->toBe($a['id']);
    });

    test('moveBlock returns false for out-of-range indexes', function () {
        $page = Page::factory()->create(['content_blocks' => null]);
        $page->addBlock('text');

        expect($page->moveBlock(0, 5))->toBeFalse()
            ->and($page->moveBlock(-1, 0))->toBeFalse();
    });
});
