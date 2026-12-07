<?php

use App\Models\BlogPost;
use App\Models\CaseStudy;
use App\Models\TeamMember;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * Image hint and cache header guards (Task 3.2).
 *
 * Width/height attributes let the browser reserve space before the image
 * decodes, which is what keeps CLS near zero. Above-the-fold images must stay
 * eager (and the primary one gets fetchpriority=high); everything below the
 * fold is lazy.
 */

/**
 * @return list<string>
 */
function imgTags(string $html): array
{
    preg_match_all('/<img\b[^>]*>/i', $html, $matches);

    return $matches[0];
}

function seedImages(): void
{
    Storage::fake('public');

    CaseStudy::factory()->published()->count(2)->create()->each(
        fn (CaseStudy $caseStudy) => $caseStudy
            ->addMedia(UploadedFile::fake()->image("case-{$caseStudy->id}.jpg"))
            ->toMediaCollection('featured_image')
    );

    TeamMember::factory()->published()->count(2)->create()->each(
        fn (TeamMember $member) => $member
            ->addMedia(UploadedFile::fake()->image("member-{$member->id}.jpg"))
            ->toMediaCollection('photo')
    );

    BlogPost::factory()->published()->count(3)->create()->each(
        fn (BlogPost $post) => $post
            ->addMedia(UploadedFile::fake()->image("post-{$post->id}.jpg"))
            ->toMediaCollection('featured_image')
    );
}

test('every image on the home page declares intrinsic dimensions', function () {
    seedImages();

    $images = imgTags($this->get(route('home'))->assertOk()->getContent());

    expect($images)->not->toBeEmpty();

    foreach ($images as $image) {
        expect($image)->toContain('width="')->toContain('height="');
    }
});

test('the header logo is eager because it is above the fold', function () {
    $html = $this->get(route('home'))->assertOk()->getContent();

    $headerLogo = collect(imgTags($html))
        ->first(fn (string $img) => str_contains($img, 'logo-primary.svg'));

    expect($headerLogo)->not->toBeNull()
        ->and($headerLogo)->not->toContain('loading="lazy"');
});

test('the footer logo is lazy because it sits at the end of the page', function () {
    $html = $this->get(route('home'))->assertOk()->getContent();

    $footerLogos = collect(imgTags($html))
        ->filter(fn (string $img) => str_contains($img, 'logo-primary.svg'));

    // Header + footer both render the logo; the last one is the footer.
    expect($footerLogos->last())->toContain('loading="lazy"');
});

test('the featured blog image is prioritized and the rest are lazy', function () {
    seedImages();

    $images = collect(imgTags($this->get(route('blog'))->assertOk()->getContent()));

    $prioritized = $images->filter(fn (string $img) => str_contains($img, 'fetchpriority="high"'));

    expect($prioritized)->toHaveCount(1)
        ->and($prioritized->first())->not->toContain('loading="lazy"');

    $cardImages = $images->reject(fn (string $img) => str_contains($img, 'logo-primary.svg'))
        ->reject(fn (string $img) => str_contains($img, 'fetchpriority="high"'));

    foreach ($cardImages as $image) {
        expect($image)->toContain('loading="lazy"');
    }
});

test('the blog post cover is prioritized', function () {
    Storage::fake('public');

    $post = BlogPost::factory()->published()->create(['title' => 'Artikel Cover']);
    $post->addMedia(UploadedFile::fake()->image('cover.jpg'))
        ->toMediaCollection('featured_image');

    $images = imgTags($this->get(route('blog.show', $post))->assertOk()->getContent());

    // The cover src is a WebP conversion, so match on the priority hint rather
    // than the original file name.
    $cover = collect($images)->first(
        fn (string $img) => str_contains($img, 'fetchpriority="high"')
    );

    expect($cover)->not->toBeNull()
        ->and($cover)->toContain('fetchpriority="high"')
        ->and($cover)->toContain('width="')
        ->and($cover)->toContain('height="');
});

test('team photos are lazy and dimensioned', function () {
    seedImages();

    $images = collect(imgTags($this->get(route('team'))->assertOk()->getContent()))
        ->reject(fn (string $img) => str_contains($img, 'logo-primary.svg'));

    expect($images)->not->toBeEmpty();

    foreach ($images as $image) {
        expect($image)->toContain('loading="lazy"')
            ->toContain('width="')
            ->toContain('height="');
    }
});

test('the first case study card is prioritized and the rest are lazy', function () {
    seedImages();

    $images = collect(imgTags($this->get(route('case-studies'))->assertOk()->getContent()))
        ->reject(fn (string $img) => str_contains($img, 'logo-primary.svg'));

    // The first card sits in the first viewport on a phone and is the LCP
    // element; lazy loading it cost a full round trip in the Lighthouse run.
    $prioritized = $images->filter(fn (string $img) => str_contains($img, 'fetchpriority="high"'));

    expect($prioritized)->toHaveCount(1)
        ->and($prioritized->first())->not->toContain('loading="lazy"');

    foreach ($images->reject(fn (string $img) => str_contains($img, 'fetchpriority="high"')) as $image) {
        expect($image)->toContain('loading="lazy"');
    }
});

test('apache config caches hashed assets and fonts immutably', function () {
    $htaccess = file_get_contents(public_path('.htaccess'));

    expect($htaccess)
        ->toContain('max-age=31536000, immutable')
        ->toContain('woff2')
        ->toContain('no-cache, must-revalidate')
        ->toContain('mod_headers');
});

test('nginx template documents the same cache policy', function () {
    $config = file_get_contents(base_path('deploy/nginx-cache-headers.conf.example'));

    expect($config)
        ->toContain('/build/')
        ->toContain('/fonts/')
        ->toContain('immutable')
        ->toContain('no-cache, must-revalidate');
});
