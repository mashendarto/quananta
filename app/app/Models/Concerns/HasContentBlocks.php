<?php

namespace App\Models\Concerns;

use App\Services\Blocks\BlockRegistry;
use App\Support\Translations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Provides block-based content management for models with a `content_blocks`
 * JSON column. Each block is a normalized array: ['id' => string, 'type' => string, 'data' => array].
 *
 * @mixin Model
 */
trait HasContentBlocks
{
    /**
     * Normalize raw content_blocks into a consistent shape.
     *
     * @return array<int, array{id: string, type: string, data: array<string, mixed>}>
     */
    public function contentBlocks(): array
    {
        // Gunakan Translations::unwrap untuk menangani peta terjemahan (locale => nilai)
        // atau nilai legacy (plain list) dengan aman.
        $raw = Translations::unwrap($this->getTranslations('content_blocks')) ?? [];

        return $this->normalizeBlocks(is_array($raw) ? $raw : []);
    }

    /**
     * Blocks stored for one locale, without the fallback.
     *
     * The admin editor needs to know what is actually saved for English: an
     * empty tab means "not translated yet" and must stay empty instead of
     * showing the Indonesian blocks it would fall back to on the site.
     *
     * A legacy plain list belongs to the default locale.
     *
     * @return array<int, array{id: string, type: string, data: array<string, mixed>}>
     */
    public function contentBlocksFor(string $locale): array
    {
        $translations = $this->getTranslations('content_blocks');

        if (array_is_list($translations)) {
            return $locale === config('app.locale') ? $this->normalizeBlocks($translations) : [];
        }

        $raw = $translations[$locale] ?? [];

        return $this->normalizeBlocks(is_array($raw) ? $raw : []);
    }

    /**
     * @param  array<int, mixed>  $raw
     * @return array<int, array{id: string, type: string, data: array<string, mixed>}>
     */
    protected function normalizeBlocks(array $raw): array
    {
        return array_values(array_map(function ($block): array {
            $block = is_array($block) ? $block : [];

            return [
                'id' => is_string($block['id'] ?? null) && $block['id'] !== ''
                    ? $block['id']
                    : (string) Str::ulid(),
                'type' => (string) ($block['type'] ?? ''),
                'data' => is_array($block['data'] ?? null) ? $block['data'] : [],
            ];
        }, $raw));
    }

    /**
     * Append a new block of the given type and persist it.
     *
     * @param  array<string, mixed>  $data
     * @return array{id: string, type: string, data: array<string, mixed>}
     *
     * @throws \InvalidArgumentException
     */
    public function addBlock(string $type, array $data = []): array
    {
        app(BlockRegistry::class)->getDefinition($type);

        $blocks = $this->contentBlocks();

        $block = [
            'id' => (string) Str::ulid(),
            'type' => $type,
            'data' => $data,
        ];

        $blocks[] = $block;

        $this->content_blocks = $blocks;
        $this->save();

        return $block;
    }

    /**
     * Merge data into an existing block by id and persist.
     *
     * @param  array<string, mixed>  $data
     */
    public function updateBlock(string $blockId, array $data): bool
    {
        $blocks = $this->contentBlocks();
        $index = $this->indexOfBlock($blocks, $blockId);

        if ($index === null) {
            return false;
        }

        $blocks[$index]['data'] = array_merge($blocks[$index]['data'], $data);

        $this->content_blocks = $blocks;
        $this->save();

        return true;
    }

    /**
     * Remove a block by id and persist.
     */
    public function removeBlock(string $blockId): bool
    {
        $blocks = $this->contentBlocks();
        $index = $this->indexOfBlock($blocks, $blockId);

        if ($index === null) {
            return false;
        }

        unset($blocks[$index]);

        $this->content_blocks = array_values($blocks);
        $this->save();

        return true;
    }

    /**
     * Reorder all blocks to match the given ordered list of block ids.
     *
     * @param  array<int, string>  $orderedIds
     */
    public function reorderBlocks(array $orderedIds): bool
    {
        $blocks = $this->contentBlocks();

        $byId = array_column($blocks, null, 'id');

        if (count($orderedIds) !== count($byId)
            || count(array_unique($orderedIds)) !== count($orderedIds)
            || array_diff($orderedIds, array_keys($byId)) !== []
        ) {
            return false;
        }

        $reordered = array_map(fn (string $id): array => $byId[$id], $orderedIds);

        $this->content_blocks = $reordered;
        $this->save();

        return true;
    }

    /**
     * Move a block from one index to another and persist.
     */
    public function moveBlock(int $fromIndex, int $toIndex): bool
    {
        $blocks = $this->contentBlocks();
        $count = count($blocks);

        if ($fromIndex < 0 || $fromIndex >= $count || $toIndex < 0 || $toIndex >= $count) {
            return false;
        }

        $block = $blocks[$fromIndex];
        array_splice($blocks, $fromIndex, 1);
        array_splice($blocks, $toIndex, 0, [$block]);

        $this->content_blocks = $blocks;
        $this->save();

        return true;
    }

    /**
     * Find the index of a block by id, or null when absent.
     *
     * @param  array<int, array{id: string, type: string, data: array<string, mixed>}>  $blocks
     */
    protected function indexOfBlock(array $blocks, string $blockId): ?int
    {
        foreach ($blocks as $index => $block) {
            if ($block['id'] === $blockId) {
                return $index;
            }
        }

        return null;
    }
}
