<?php

use App\Models\Page;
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
