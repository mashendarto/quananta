<?php

use App\Enums\Status;
use App\Models\BlogPost;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

test('blog post factory creates a draft post by default', function () {
    $post = BlogPost::factory()->create();

    expect($post->status)->toBe(Status::DRAFT);
});

test('blog post generates a slug from the title', function () {
    $post = BlogPost::factory()->create([
        'title' => 'Strategi Pendanaan Proyek 2026',
    ]);

    expect($post->slug)->toBe('strategi-pendanaan-proyek-2026');
});

test('blog post slug is unique when titles are identical', function () {
    BlogPost::factory()->create(['title' => 'Strategi Pendanaan Proyek 2026']);
    $second = BlogPost::factory()->create(['title' => 'Strategi Pendanaan Proyek 2026']);

    expect($second->slug)->toBe('strategi-pendanaan-proyek-2026-1');
});

test('blog post keeps an explicitly provided slug', function () {
    $post = BlogPost::factory()->create([
        'slug' => 'artikel-kustom',
        'title' => 'Judul Apa Pun',
    ]);

    expect($post->slug)->toBe('artikel-kustom');
});

test('blog post belongs to an author', function () {
    $author = User::factory()->create();
    $post = BlogPost::factory()->create(['author_id' => $author->id]);

    expect($post->author)->toBeInstanceOf(User::class)
        ->and($post->author->is($author))->toBeTrue();
});

test('blog post factory assigns an author automatically', function () {
    $post = BlogPost::factory()->create();

    expect($post->author)->toBeInstanceOf(User::class);
});

test('blog post published scope returns only active posts', function () {
    $published = BlogPost::factory()->published()->create();
    BlogPost::factory()->draft()->create();
    BlogPost::factory()->archived()->create();

    $posts = BlogPost::published()->get();

    expect($posts)->toHaveCount(1)
        ->and($posts->first()->is($published))->toBeTrue();
});

test('blog post draft scope returns only draft posts', function () {
    $draft = BlogPost::factory()->draft()->create();
    BlogPost::factory()->published()->create();
    BlogPost::factory()->archived()->create();

    $posts = BlogPost::draft()->get();

    expect($posts)->toHaveCount(1)
        ->and($posts->first()->is($draft))->toBeTrue();
});

test('blog post casts content to an array', function () {
    $post = BlogPost::factory()->create([
        'content' => [
            ['type' => 'paragraph', 'data' => ['text' => 'Isi artikel.']],
        ],
    ]);

    expect($post->content)->toBeArray()
        ->and($post->content[0]['type'])->toBe('paragraph');
});

test('blog post casts tags to an array', function () {
    $post = BlogPost::factory()->create([
        'tags' => ['pendanaan', 'infrastruktur'],
    ]);

    expect($post->tags)->toBe(['pendanaan', 'infrastruktur']);
});

test('blog post casts published_at to a carbon instance', function () {
    $post = BlogPost::factory()->create(['published_at' => now()]);

    expect($post->published_at)->toBeInstanceOf(CarbonInterface::class);
});

test('blog post url uses the blog prefix', function () {
    $post = BlogPost::factory()->create([
        'slug' => 'strategi-pendanaan-proyek-2026',
    ]);

    expect($post->url)->toBe('/blog/strategi-pendanaan-proyek-2026');
});

test('blog post seo title falls back to the title', function () {
    $post = BlogPost::factory()->create([
        'title' => 'Strategi Pendanaan Proyek 2026',
        'meta_title' => null,
    ]);

    expect($post->seo_title)->toBe('Strategi Pendanaan Proyek 2026');
});

test('blog post seo title prefers the meta title', function () {
    $post = BlogPost::factory()->create([
        'title' => 'Strategi Pendanaan Proyek 2026',
        'meta_title' => 'Judul Meta SEO',
    ]);

    expect($post->seo_title)->toBe('Judul Meta SEO');
});

test('blog post seo description falls back to the excerpt', function () {
    $post = BlogPost::factory()->create([
        'excerpt' => 'Ringkasan artikel pendanaan proyek.',
        'meta_description' => null,
    ]);

    expect($post->seo_description)->toBe('Ringkasan artikel pendanaan proyek.');
});

test('blog post seo description prefers the meta description', function () {
    $post = BlogPost::factory()->create([
        'excerpt' => 'Ringkasan artikel pendanaan proyek.',
        'meta_description' => 'Deskripsi meta SEO.',
    ]);

    expect($post->seo_description)->toBe('Deskripsi meta SEO.');
});

test('blog post featured image media collection stores images', function () {
    Storage::fake('public');

    $post = BlogPost::factory()->create();
    $post->addMedia(UploadedFile::fake()->image('cover.jpg'))
        ->toMediaCollection('featured_image');

    expect($post->getFirstMediaUrl('featured_image'))->not->toBeEmpty();
});
