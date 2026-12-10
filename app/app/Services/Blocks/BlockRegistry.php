<?php

namespace App\Services\Blocks;

class BlockRegistry
{
    /**
     * Block type definitions.
     *
     * @var array<string, array{label: string, icon: string, category: string, defaults: array<string, mixed>, rules: array<string, mixed>, fields: array<int, array{name: string, label: string, type: string}>}>
     */
    protected array $blocks = [
        'hero' => [
            'label' => 'Hero',
            'icon' => 'heroicons-o-star',
            'category' => 'Layout',
            'defaults' => ['heading' => '', 'subheading' => '', 'button_text' => '', 'button_url' => ''],
            'rules' => ['heading' => ['nullable', 'string', 'max:255'], 'subheading' => ['nullable', 'string']],
            'fields' => [
                ['name' => 'heading', 'label' => 'Judul Utama', 'type' => 'text'],
                ['name' => 'subheading', 'label' => 'Subjudul', 'type' => 'textarea'],
                ['name' => 'button_text', 'label' => 'Teks Tombol', 'type' => 'text'],
                ['name' => 'button_url', 'label' => 'URL Tombol', 'type' => 'url'],
            ],
        ],
        'text' => [
            'label' => 'Teks',
            'icon' => 'heroicons-o-document-text',
            'category' => 'Content',
            'defaults' => ['text' => ''],
            'rules' => ['text' => ['nullable', 'string']],
            'fields' => [
                ['name' => 'text', 'label' => 'Isi Teks', 'type' => 'textarea'],
            ],
        ],
        'heading' => [
            'label' => 'Subjudul',
            'icon' => 'heroicons-o-hashtag',
            'category' => 'Content',
            'defaults' => ['text' => '', 'level' => '2'],
            'rules' => ['text' => ['nullable', 'string', 'max:255'], 'level' => ['nullable', 'in:2,3']],
            'fields' => [
                ['name' => 'text', 'label' => 'Teks Subjudul', 'type' => 'text'],
                ['name' => 'level', 'label' => 'Tingkat (2 atau 3)', 'type' => 'text'],
            ],
        ],
        'list' => [
            'label' => 'Daftar',
            'icon' => 'heroicons-o-list-bullet',
            'category' => 'Content',
            'defaults' => ['items' => '', 'style' => 'unordered'],
            'rules' => ['items' => ['nullable', 'string'], 'style' => ['nullable', 'in:unordered,ordered']],
            'fields' => [
                ['name' => 'items', 'label' => 'Satu item per baris', 'type' => 'textarea'],
                ['name' => 'style', 'label' => 'unordered atau ordered', 'type' => 'text'],
            ],
        ],
        'image' => [
            'label' => 'Gambar',
            'icon' => 'heroicons-o-photo',
            'category' => 'Media',
            'defaults' => ['url' => '', 'alt' => '', 'caption' => ''],
            'rules' => ['url' => ['nullable', 'string', 'max:2048'], 'alt' => ['nullable', 'string', 'max:255']],
            'fields' => [
                ['name' => 'url', 'label' => 'Gambar', 'type' => 'media'],
                ['name' => 'alt', 'label' => 'Teks Alternatif', 'type' => 'text'],
                ['name' => 'caption', 'label' => 'Keterangan', 'type' => 'text'],
            ],
        ],
        'gallery' => [
            'label' => 'Galeri',
            'icon' => 'heroicons-o-photograph',
            'category' => 'Media',
            'defaults' => ['title' => '', 'items' => []],
            'rules' => [
                'title' => ['nullable', 'string', 'max:255'],
                'items' => ['nullable', 'array', 'max:12'],
                'items.*.url' => ['nullable', 'string', 'max:2048'],
                'items.*.alt' => ['nullable', 'string', 'max:255'],
                'items.*.caption' => ['nullable', 'string', 'max:255'],
            ],
            'fields' => [
                ['name' => 'title', 'label' => 'Judul Galeri', 'type' => 'text'],
                ['name' => 'items', 'label' => 'Gambar Galeri', 'type' => 'gallery'],
            ],
        ],
        'cta' => [
            'label' => 'CTA',
            'icon' => 'heroicons-o-cursor-click',
            'category' => 'Components',
            'defaults' => ['heading' => '', 'text' => '', 'button_text' => '', 'button_url' => ''],
            'rules' => ['heading' => ['nullable', 'string', 'max:255'], 'text' => ['nullable', 'string']],
            'fields' => [
                ['name' => 'heading', 'label' => 'Judul Ajakan', 'type' => 'text'],
                ['name' => 'text', 'label' => 'Teks Pendukung', 'type' => 'textarea'],
                ['name' => 'button_text', 'label' => 'Teks Tombol', 'type' => 'text'],
                ['name' => 'button_url', 'label' => 'URL Tombol', 'type' => 'url'],
            ],
        ],
        'stats' => [
            'label' => 'Statistik',
            'icon' => 'heroicons-o-chart-bar',
            'category' => 'Components',
            'defaults' => ['title' => ''],
            'rules' => ['title' => ['nullable', 'string', 'max:255']],
            'fields' => [
                ['name' => 'title', 'label' => 'Judul Statistik', 'type' => 'text'],
            ],
        ],
        'testimonial' => [
            'label' => 'Testimoni',
            'icon' => 'heroicons-o-chat-alt',
            'category' => 'Components',
            'defaults' => ['quote' => '', 'author' => ''],
            'rules' => ['quote' => ['nullable', 'string'], 'author' => ['nullable', 'string', 'max:255']],
            'fields' => [
                ['name' => 'quote', 'label' => 'Kutipan', 'type' => 'textarea'],
                ['name' => 'author', 'label' => 'Nama Pemberi Testimoni', 'type' => 'text'],
            ],
        ],
        'accordion' => [
            'label' => 'Accordion',
            'icon' => 'heroicons-o-menu',
            'category' => 'Components',
            'defaults' => ['title' => ''],
            'rules' => ['title' => ['nullable', 'string', 'max:255']],
            'fields' => [
                ['name' => 'title', 'label' => 'Judul Accordion', 'type' => 'text'],
            ],
        ],
        'tabs' => [
            'label' => 'Tabs',
            'icon' => 'heroicons-o-view-list',
            'category' => 'Components',
            'defaults' => ['title' => ''],
            'rules' => ['title' => ['nullable', 'string', 'max:255']],
            'fields' => [
                ['name' => 'title', 'label' => 'Judul Tabs', 'type' => 'text'],
            ],
        ],
        'divider' => [
            'label' => 'Pemisah',
            'icon' => 'heroicons-o-minus',
            'category' => 'Layout',
            'defaults' => [],
            'rules' => [],
            'fields' => [],
        ],
    ];

    /**
     * All block type definitions, keyed by type.
     *
     * @return array<string, array{label: string, icon: string, category: string, defaults: array<string, mixed>, rules: array<string, mixed>, fields: array<int, array{name: string, label: string, type: string}>}>
     */
    public function getTypes(): array
    {
        return $this->blocks;
    }

    /**
     * Get a single block definition.
     *
     * @return array{label: string, icon: string, category: string, defaults: array<string, mixed>, rules: array<string, mixed>, fields: array<int, array{name: string, label: string, type: string}>}
     *
     * @throws \InvalidArgumentException
     */
    public function getDefinition(string $type): array
    {
        if (! isset($this->blocks[$type])) {
            throw new \InvalidArgumentException("Invalid block type: {$type}");
        }

        return $this->blocks[$type];
    }

    /**
     * Whether the given type is a known block type.
     */
    public function has(string $type): bool
    {
        return isset($this->blocks[$type]);
    }
}
