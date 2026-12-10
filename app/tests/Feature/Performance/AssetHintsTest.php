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
 * Every <img> in the page except the chrome lockup. The header logo is part of
 * the layout, not content: it is eager on purpose and asserts its own
 * dimensions in ChromeTest, so the content-image guards skip it.
 *
 * @return list<string>
 */
function imgTags(string $html): array
{
    preg_match_all('/<img\b[^>]*>/i', $html, $matches);

    return array_values(array_filter(
        $matches[0],
        static fn (string $tag): bool => ! str_contains($tag, 'images/logo-'),
    ));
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

test('the header uses the approved logo lockup and the footer keeps a text wordmark', function () {
    $html = $this->get(route('home'))->assertOk()->getContent();

    [$header] = explode('</header>', $html);
    preg_match('/<footer\b.*?<\/footer>/s', $html, $footerMatch);
    $footer = $footerMatch[0];

    // The approved lockup ships as one SVG (the public site has no dark-mode
    // switch); the footer brand stays typeset, so only it uses the tracked type.
    expect($header)->toContain('images/logo-primary.svg')
        ->and($header)->not->toContain('logo-primary-inverse.svg')
        ->and(substr_count($header, 'tracking-[0.06em]'))->toBe(0)
        ->and(substr_count($footer, 'tracking-[0.06em]'))->toBe(1);
});

test('the featured blog image is prioritized and the rest are lazy', function () {
    seedImages();

    $images = collect(imgTags($this->get(route('blog'))->assertOk()->getContent()));

    $prioritized = $images->filter(fn (string $img) => str_contains($img, 'fetchpriority="high"'));

    expect($prioritized)->toHaveCount(1)
        ->and($prioritized->first())->not->toContain('loading="lazy"');

    $cardImages = $images->reject(fn (string $img) => str_contains($img, 'fetchpriority="high"'));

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

    $images = collect(imgTags($this->get(route('team'))->assertOk()->getContent()));

    expect($images)->not->toBeEmpty();

    foreach ($images as $image) {
        expect($image)->toContain('loading="lazy"')
            ->toContain('width="')
            ->toContain('height="');
    }
});

test('the case study lead photo waits for the hero text', function () {
    seedImages();

    $caseStudy = CaseStudy::first();
    $html = $this->get(route('case-studies.show', $caseStudy))->assertOk()->getContent();

    // The hero is typographic, so the summary paragraph is the LCP element.
    // Preloading the lead photo competed with the webfonts and pushed the text
    // LCP past 2500 ms on a simulated 4G link.
    $lead = collect(imgTags($html))->first(fn (string $img) => str_contains($img, 'width="1000"'));

    expect($lead)->not->toBeNull()
        ->and($lead)->toContain('loading="lazy"')
        ->and($lead)->toContain('height="667"')
        ->and($html)->not->toContain('rel="preload" as="image"');
});

test('the first case study card is prioritized and the rest are lazy', function () {
    seedImages();

    $images = collect(imgTags($this->get(route('case-studies'))->assertOk()->getContent()));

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
