<?php

namespace App\Services\Blocks;

class BlockRegistry
{
    protected array $blocks = [
        'hero' => ['label' => 'Hero', 'icon' => 'heroicons-o-star', 'category' => 'Layout', 'defaults' => [], 'rules' => []],
        'text' => ['label' => 'Text', 'icon' => 'heroicons-o-document-text', 'category' => 'Content', 'defaults' => [], 'rules' => []],
        'image' => ['label' => 'Image', 'icon' => 'heroicons-o-photo', 'category' => 'Media', 'defaults' => [], 'rules' => []],
        'gallery' => ['label' => 'Gallery', 'icon' => 'heroicons-o-photograph', 'category' => 'Media', 'defaults' => [], 'rules' => []],
        'cta' => ['label' => 'CTA', 'icon' => 'heroicons-o-cursor-click', 'category' => 'Components', 'defaults' => [], 'rules' => []],
        'stats' => ['label' => 'Stats', 'icon' => 'heroicons-o-chart-bar', 'category' => 'Components', 'defaults' => [], 'rules' => []],
        'testimonial' => ['label' => 'Testimonial', 'icon' => 'heroicons-o-chat-alt', 'category' => 'Components', 'defaults' => [], 'rules' => []],
        'accordion' => ['label' => 'Accordion', 'icon' => 'heroicons-o-menu', 'category' => 'Components', 'defaults' => [], 'rules' => []],
        'tabs' => ['label' => 'Tabs', 'icon' => 'heroicons-o-view-list', 'category' => 'Components', 'defaults' => [], 'rules' => []],
        'divider' => ['label' => 'Divider', 'icon' => 'heroicons-o-minus', 'category' => 'Layout', 'defaults' => [], 'rules' => []],
    ];

    public function getTypes(): array
    {
        return $this->blocks;
    }

    public function getDefinition(string $type): array
    {
        if (! isset($this->blocks[$type])) {
            throw new \InvalidArgumentException("Invalid block type: {$type}");
        }

        return $this->blocks[$type];
    }
}
