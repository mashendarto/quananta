<?php

use App\Enums\Status;
use App\Models\Page;
use Carbon\CarbonInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

test('page factory creates a draft page by default', function () {
    $page = Page::factory()->create();

    expect($page->status)->toBe(Status::DRAFT);
});

test('page generates a slug from the title', function () {
    $page = Page::factory()->create(['title' => 'Tentang Kami']);

    expect($page->slug)->toBe('tentang-kami');
});

test('page slug is unique when titles are identical', function () {
    Page::factory()->create(['title' => 'Tentang Kami']);
    $second = Page::factory()->create(['title' => 'Tentang Kami']);

    expect($second->slug)->toBe('tentang-kami-1');
});

test('page keeps an explicitly provided slug', function () {
    $page = Page::factory()->create([
        'slug' => 'slug-kustom',
        'title' => 'Judul Apa Pun',
    ]);

    expect($page->slug)->toBe('slug-kustom');
});

test('page published scope returns only active pages', function () {
    $published = Page::factory()->published()->create();
    Page::factory()->draft()->create();
    Page::factory()->archived()->create();

    $pages = Page::published()->get();

    expect($pages)->toHaveCount(1)
        ->and($pages->first()->is($published))->toBeTrue();
});

test('page draft scope returns only draft pages', function () {
    $draft = Page::factory()->draft()->create();
    Page::factory()->published()->create();
    Page::factory()->archived()->create();

    $pages = Page::draft()->get();

    expect($pages)->toHaveCount(1)
        ->and($pages->first()->is($draft))->toBeTrue();
});

test('page casts content_blocks to an array', function () {
    $page = Page::factory()->create([
        'content_blocks' => [
            ['type' => 'hero', 'data' => ['heading' => 'Selamat datang']],
        ],
    ]);

    expect($page->content_blocks)->toBeArray()
        ->and($page->content_blocks[0]['type'])->toBe('hero');
});

test('page casts published_at to a carbon instance', function () {
    $page = Page::factory()->create(['published_at' => now()]);

    expect($page->published_at)->toBeInstanceOf(CarbonInterface::class);
});

test('home page url is the root path', function () {
    $page = Page::factory()->create(['slug' => 'home']);

    expect($page->url)->toBe('/');
});

test('page url is the slug prefixed with a slash', function () {
    $page = Page::factory()->create(['slug' => 'tentang-kami']);

    expect($page->url)->toBe('/tentang-kami');
});

test('page seo title falls back to the title', function () {
    $page = Page::factory()->create([
        'title' => 'Layanan Kami',
        'meta_title' => null,
    ]);

    expect($page->seo_title)->toBe('Layanan Kami');
});

test('page seo title prefers the meta title', function () {
    $page = Page::factory()->create([
        'title' => 'Layanan Kami',
        'meta_title' => 'Judul Meta SEO',
    ]);

    expect($page->seo_title)->toBe('Judul Meta SEO');
});

test('page seo description mirrors the meta description', function () {
    $page = Page::factory()->create([
        'meta_description' => 'Deskripsi meta halaman.',
    ]);

    expect($page->seo_description)->toBe('Deskripsi meta halaman.');
});

test('page og image media collection stores images', function () {
    Storage::fake('public');

    $page = Page::factory()->create();
    $page->addMedia(UploadedFile::fake()->image('og.jpg'))
        ->toMediaCollection('og_image');

    expect($page->getFirstMediaUrl('og_image'))->not->toBeEmpty();
});
