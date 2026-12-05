<?php

namespace App\Services\Blocks;

use Illuminate\Contracts\View\View;

/**
 * Renders normalized content blocks into HTML using the shared block views
 * under resources/views/blocks. These are the exact views the public
 * frontend uses, so the editor preview always matches the final render.
 */
class BlockRenderer
{
    public function __construct(protected BlockRegistry $registry = new BlockRegistry) {}

    /**
     * Render a list of normalized blocks (['id', 'type', 'data']) into HTML.
     * Unknown types and malformed entries are skipped silently.
     */
    public function render(array $blocks): string
    {
        $html = '';

        foreach ($blocks as $block) {
            if (! is_array($block)) {
                continue;
            }

            $type = (string) ($block['type'] ?? '');

            if ($type === '' || ! $this->registry->has($type)) {
                continue;
            }

            $data = is_array($block['data'] ?? null) ? $block['data'] : [];
            $definition = $this->registry->getDefinition($type);

            $html .= $this->renderBlock(
                $type,
                array_merge($definition['defaults'], $data),
                is_string($block['id'] ?? null) ? $block['id'] : '',
            );
        }

        return $html;
    }

    /**
     * Render a single block view with merged data and the block id available
     * as `$blockId` for Alpine scoping in interactive blocks.
     *
     * @param  array<string, mixed>  $data
     */
    protected function renderBlock(string $type, array $data, string $id): View
    {
        $data['blockId'] = $id;

        return view('blocks.'.$type, $data);
    }
}
