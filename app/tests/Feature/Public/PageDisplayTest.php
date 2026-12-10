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

test('public page render reuses the shared block views for non-outline blocks', function () {
    // Blocks other than heading/text pass straight through BlockRenderer, so a
    // static page can still hold an image, quote, or stat row below its outline.
    $page = Page::factory()->published()->create([
        'slug' => 'match-test',
        'title' => 'Tes Kesesuaian',
        'content_blocks' => [
            ['id' => 'block-a', 'type' => 'text', 'data' => ['text' => 'Isi teks paragraf.']],
            ['id' => 'block-c', 'type' => 'stats', 'data' => ['title' => '100+ Saran']],
        ],
    ]);

    $publicHtml = $this->get('/match-test')->assertOk()->getContent();

    // Detail variant: bare content inside the article column, no section chrome.
    $renderedHtml = app(BlockRenderer::class)->render($page->contentBlocks(), 'detail');

    expect($renderedHtml)->toContain('Isi teks paragraf.')
        ->and($renderedHtml)->toContain('100+ Saran')
        ->and(str_contains($publicHtml, $renderedHtml))->toBeTrue();
});

test('heading and text pairs become numbered sections with stable anchors', function () {
    Page::factory()->published()->create([
        'slug' => 'outline-test',
        'title' => 'Tes Kerangka',
        'content_blocks' => [
            ['id' => 'h1', 'type' => 'heading', 'data' => ['text' => 'Bagian Satu', 'level' => '2']],
            ['id' => 'p1', 'type' => 'text', 'data' => ['text' => 'Isi bagian satu.']],
            ['id' => 'h2', 'type' => 'heading', 'data' => ['text' => 'Sub Bagian', 'level' => '3']],
            ['id' => 'p2', 'type' => 'text', 'data' => ['text' => 'Isi sub bagian.']],
            ['id' => 'h3', 'type' => 'heading', 'data' => ['text' => 'Bagian Dua', 'level' => '2']],
            ['id' => 'p3', 'type' => 'text', 'data' => ['text' => 'Isi bagian dua.']],
        ],
    ]);

    $html = $this->get('/outline-test')->assertOk()->getContent();

    // Level-3 headings are sub-labels: they neither get a number nor consume one.
    expect($html)->toContain('id="bagian-01"')
        ->and($html)->toContain('id="bagian-02"')
        ->and($html)->not->toContain('id="bagian-03"')
        ->and($html)->toContain('Sub Bagian')
        ->and($html)->toContain('Isi sub bagian.');
});
