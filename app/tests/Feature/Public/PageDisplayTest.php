<?php

use App\Models\Page;
use App\Services\Blocks\BlockRenderer;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('public user can view published page content blocks', function () {
    $page = Page::factory()->published()->create([
        'slug' => 'tentang-kami',
        'title' => 'Tentang Kami',
        'content_blocks' => [
            ['id' => 'b1', 'type' => 'hero', 'data' => ['heading' => 'Profil Perusahaan']],
            ['id' => 'b2', 'type' => 'text', 'data' => ['text' => 'Deskripsi mengenai Quananta.']],
        ],
    ]);

    $response = $this->get('/tentang-kami');

    $response->assertOk()
        ->assertSee('Profil Perusahaan')
        ->assertSee('Deskripsi mengenai Quananta.');
});

test('page with empty blocks renders cleanly without errors', function () {
    Page::factory()->published()->create([
        'slug' => 'halaman-kosong',
        'title' => 'Halaman Kosong',
        'content_blocks' => [],
    ]);

    $response = $this->get('/halaman-kosong');

    $response->assertOk();
});

test('returns 404 for non existent page slug', function () {
    $response = $this->get('/halaman-tidak-ada');

    $response->assertNotFound();
});

test('draft pages are not visible to the public', function () {
    Page::factory()->draft()->create([
        'slug' => 'draft-tersembunyi',
        'title' => 'Draft Tersembunyi',
    ]);

    $response = $this->get('/draft-tersembunyi');

    $response->assertNotFound();
});

test('archived pages are not visible to the public', function () {
    Page::factory()->archived()->create([
        'slug' => 'halaman-arsip',
        'title' => 'Halaman Arsip',
    ]);

    $response = $this->get('/halaman-arsip');

    $response->assertNotFound();
});

test('public page render matches shared BlockRenderer output (admin preview consistency)', function () {
    $page = Page::factory()->published()->create([
        'slug' => 'match-test',
        'title' => 'Tes Kesesuaian',
        'content_blocks' => [
            ['id' => 'block-a', 'type' => 'hero', 'data' => ['heading' => 'Judul Utama', 'subheading' => 'Subjudul contoh']],
            ['id' => 'block-b', 'type' => 'text', 'data' => ['text' => 'Isi teks paragraf.']],
            ['id' => 'block-c', 'type' => 'stats', 'data' => ['title' => '100+ Saran']],
        ],
    ]);

    // Public page response
    $publicResponse = $this->get('/match-test');
    $publicHtml = $publicResponse->getContent();

    // Rendered via the same BlockRenderer that admin preview uses
    $renderer = app(BlockRenderer::class);
    $renderedHtml = $renderer->render($page->contentBlocks());

    // The rendered block HTML must appear intact in the public page.
    // This proves the public page uses the exact same render path as admin preview.
    expect($publicHtml)->toContain('Judul Utama')
        ->and($publicHtml)->toContain('Subjudul contoh')
        ->and($publicHtml)->toContain('Isi teks paragraf.')
        ->and($publicHtml)->toContain('100+ Saran')
        ->and($renderedHtml)->toContain('Judul Utama')
        ->and($renderedHtml)->toContain('Subjudul contoh')
        ->and($renderedHtml)->toContain('Isi teks paragraf.')
        ->and($renderedHtml)->toContain('100+ Saran')
        ->and(str_contains($publicHtml, $renderedHtml))->toBeTrue();
});
