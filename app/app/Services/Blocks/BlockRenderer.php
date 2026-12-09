<?php

namespace App\Services\Blocks;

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
     *
     * A variant renders `blocks/{variant}/{type}` when that view exists and
     * falls back to `blocks/{type}` otherwise. Detail pages use the "detail"
     * variant, whose views emit bare content without the full-width section
     * wrapper the standalone block views carry.
     */
    public function render(array $blocks, string $variant = 'default'): string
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
                $variant,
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
    protected function renderBlock(string $type, array $data, string $id, string $variant = 'default'): string
    {
        $data['blockId'] = $id;

        $view = $variant !== 'default' && view()->exists("blocks.{$variant}.{$type}")
            ? "blocks.{$variant}.{$type}"
            : 'blocks.'.$type;

        return view($view, $data)->render();
    }
}
