<?php

use App\Models\Page;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    Role::findOrCreate('admin', 'web');

    $this->admin = User::factory()->create()->assignRole('admin');
});

describe('Block editor UI rendering', function () {
    test('create page renders the block editor with all 10 block types in the palette', function () {
        $response = $this->actingAs($this->admin)->get(route('admin.pages.create'));

        $response->assertOk()
            ->assertSee('x-data="blockEditor', false)
            ->assertSee('Konten Blok', false);

        $content = html_entity_decode($response->getContent());

        foreach (['hero', 'text', 'image', 'gallery', 'cta', 'stats', 'testimonial', 'accordion', 'tabs', 'divider'] as $type) {
            expect($content)->toContain("addBlock('{$type}')");
        }
    });

    test('edit page renders the block editor pre-filled with existing blocks', function () {
        $page = Page::factory()->create([
            'title' => 'Halaman Editor',
            'content_blocks' => [
                ['id' => 'blk-1', 'type' => 'text', 'data' => ['text' => 'Isi awal']],
            ],
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.pages.edit', $page));

        $response->assertOk();

        $content = $response->getContent();

        expect($content)->toContain('blk-1')
            ->and($content)->toContain('Isi awal');
    });

    test('block editor serializes blocks into a hidden content_blocks input', function () {
        $response = $this->actingAs($this->admin)->get(route('admin.pages.create'));

        $content = $response->getContent();

        expect($content)->toContain('name="content_blocks[id]"')
            ->and($content)->toContain('name="content_blocks[en]"')
            ->and($content)->toContain('data-block-editor');
    });

    test('edit form action posts to update route with existing page bound', function () {
        $page = Page::factory()->create(['title' => 'Halaman Edit Aksi']);

        $response = $this->actingAs($this->admin)->get(route('admin.pages.edit', $page));

        $response->assertOk()->assertSee(route('admin.pages.update', $page), false);
    });

    test('block editor renders a preview toggle and preview panel', function () {
        $response = $this->actingAs($this->admin)->get(route('admin.pages.create'));

        $response->assertOk();

        $content = $response->getContent();

        expect($content)->toContain('Pratinjau')
            ->and($content)->toContain('data-preview-toggle')
            ->and($content)->toContain('data-preview-panel');
    });
});
