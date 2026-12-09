<?php

use App\Models\BlogPost;
use App\Models\CaseStudy;
use App\Models\TeamMember;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * WebP conversion guards (Task 3.2).
 *
 * The point of a conversion is that the browser never downloads the original.
 * These tests check three things that are easy to break silently: the file is
 * really WebP (not just named .webp), the rendered page points at it, and a
 * missing conversion degrades to the original instead of a 404.
 */

/**
 * Reads the first bytes of a file and reports the real format from the magic
 * number, so a mislabelled JPEG cannot pass as WebP.
 */
function detectedImageFormat(string $path): string
{
    $handle = fopen($path, 'rb');
    $head = (string) fread($handle, 16);
    fclose($handle);

    return match (true) {
        str_starts_with($head, 'RIFF') && substr($head, 8, 4) === 'WEBP' => 'webp',
        str_starts_with($head, "\xFF\xD8\xFF") => 'jpeg',
        str_starts_with($head, "\x89PNG") => 'png',
        default => 'unknown',
    };
}

test('a team photo gets a webp avatar conversion at upload time', function () {
    Storage::fake('public');

    $member = TeamMember::factory()->published()->create();
    $member->addMedia(UploadedFile::fake()->image('photo.jpg', 600, 600))
        ->toMediaCollection('photo');

    $media = $member->getFirstMedia('photo');

    // nonQueued(): the file exists without a queue worker running.
    expect($media->hasGeneratedConversion('avatar'))->toBeTrue();

    $path = $media->getPath('avatar');

    expect(file_exists($path))->toBeTrue()
        ->and(detectedImageFormat($path))->toBe('webp');
});

test('a blog cover gets both card and hero webp conversions', function () {
    Storage::fake('public');

    $post = BlogPost::factory()->published()->create();
    $post->addMedia(UploadedFile::fake()->image('cover.jpg', 2000, 1200))
        ->toMediaCollection('featured_image');

    $media = $post->getFirstMedia('featured_image');

    expect($media->hasGeneratedConversion('card'))->toBeTrue()
        ->and($media->hasGeneratedConversion('hero'))->toBeTrue()
        ->and(detectedImageFormat($media->getPath('card')))->toBe('webp')
        ->and(detectedImageFormat($media->getPath('hero')))->toBe('webp');

    // hero is the wider rendition; card is the thumbnail.
    expect(getimagesize($media->getPath('card'))[0])->toBe(800)
        ->and(getimagesize($media->getPath('hero'))[0])->toBe(1600);
});

test('a conversion never upscales a smaller original', function () {
    Storage::fake('public');

    $member = TeamMember::factory()->published()->create();
    $member->addMedia(UploadedFile::fake()->image('small.jpg', 200, 150))
        ->toMediaCollection('photo');

    $path = $member->getFirstMedia('photo')->getPath('avatar');

    // DoNotUpsize: a 200px original stays 200px wide instead of being blown up
    // to the 256px avatar width, which would make the file larger than the
    // original it is supposed to replace.
    expect(getimagesize($path)[0])->toBe(200);
});

test('the team page points at the 4:5 webp portrait, not the original', function () {
    Storage::fake('public');

    $member = TeamMember::factory()->published()->create(['name' => 'Anggota WebP']);
    $member->addMedia(UploadedFile::fake()->image('photo.jpg', 600, 600))
        ->toMediaCollection('photo');

    $portraitUrl = $member->firstMediaUrl('photo', 'portrait');

    expect($portraitUrl)->toContain('portrait')->toContain('.webp');

    $this->get(route('team'))
        ->assertOk()
        ->assertSee($portraitUrl);
});

test('the blog listing points at the 16:9 card crop', function () {
    Storage::fake('public');

    // The newest post is rendered as the featured block, so this one has to be
    // older to appear in the 16:9 card grid.
    $post = BlogPost::factory()->published()->create([
        'title' => 'Artikel Kartu WebP',
        'published_at' => now()->subDay(),
    ]);
    $post->addMedia(UploadedFile::fake()->image('card.jpg', 1600, 900))
        ->toMediaCollection('featured_image');

    BlogPost::factory()->published()->create(['published_at' => now()]);

    $media = $post->getFirstMedia('featured_image');
    $cardUrl = $media->getAvailableUrl(['card-wide']);

    expect($cardUrl)->toContain('card-wide')->toContain('.webp');

    // The grid slot is 16:9, so the file is pre-cropped instead of shipping the
    // 3:2 'card' and letting the browser throw away a quarter of it.
    $size = getimagesize($media->getPath('card-wide'));

    expect([$size[0], $size[1]])->toBe([640, 360]);

    $this->get(route('blog'))
        ->assertOk()
        ->assertSee($cardUrl);
});

test('the case study listing preloads the cropped card photograph', function () {
    Storage::fake('public');

    $caseStudy = CaseStudy::factory()->published()->create(['title' => 'Studi Kartu']);
    $caseStudy->addMedia(UploadedFile::fake()->image('card.jpg', 1200, 900))
        ->toMediaCollection('featured_image');

    $media = $caseStudy->getFirstMedia('featured_image');
    $frame = $media->getAvailableUrl(['card-frame']);

    expect($frame)->toContain('card-frame')->toContain('.webp');

    $size = getimagesize($media->getPath('card-frame'));

    expect([$size[0], $size[1]])->toBe([640, 427]);

    // The listing renders 3:2 cards, so it ships a pre-cropped file and starts
    // the first card from the head: that card is the LCP element on phones.
    $this->get(route('case-studies'))
        ->assertOk()
        ->assertSee('as="image" href="'.$frame.'"', false)
        ->assertSee($frame, false);
});

test('a missing conversion falls back to the original file', function () {
    Storage::fake('public');

    $member = TeamMember::factory()->published()->create();
    $member->addMedia(UploadedFile::fake()->image('photo.jpg', 600, 600))
        ->toMediaCollection('photo');

    // Simulate a queued conversion that has not run yet.
    $member->getFirstMedia('photo')->markAsConversionNotGenerated('avatar');
    $member->unsetRelation('media');

    $url = $member->firstMediaUrl('photo', 'avatar');

    expect($url)->not->toContain('avatar')
        ->and($url)->toBe($member->getFirstMedia('photo')->getUrl());
});

test('the blog cover offers both renditions through srcset', function () {
    Storage::fake('public');

    $post = BlogPost::factory()->published()->create(['title' => 'Artikel Srcset']);
    $post->addMedia(UploadedFile::fake()->image('cover.jpg', 2000, 1200))
        ->toMediaCollection('featured_image');

    $card = $post->getFirstMedia('featured_image')->getUrl('card');
    $hero = $post->getFirstMedia('featured_image')->getUrl('hero');

    $html = $this->get(route('blog.show', $post))->assertOk()->getContent();

    expect($html)->toContain('srcset=')
        ->toContain($card.' 800w')
        ->toContain($hero.' 1600w')
        ->toContain('sizes=');
});

test('srcset is omitted when the conversion ladder is incomplete', function () {
    Storage::fake('public');

    $post = BlogPost::factory()->published()->create();
    $post->addMedia(UploadedFile::fake()->image('cover.jpg', 2000, 1200))
        ->toMediaCollection('featured_image');

    $post->getFirstMedia('featured_image')->markAsConversionNotGenerated('hero');
    $post->unsetRelation('media');

    // A partial ladder would advertise the 800px file for a 1280px slot, so the
    // helper refuses to emit anything.
    expect($post->mediaSrcset('featured_image', ['card' => 800, 'hero' => 1600]))->toBe('');
});

test('a model without media returns an empty url instead of throwing', function () {
    $member = TeamMember::factory()->published()->create();

    expect($member->firstMediaUrl('photo', 'avatar'))->toBe('');
});

test('social share images keep the original format', function () {
    Storage::fake('public');

    $post = BlogPost::factory()->published()->create(['title' => 'Artikel OG']);
    $post->addMedia(UploadedFile::fake()->image('og.jpg', 1600, 900))
        ->toMediaCollection('featured_image');

    $original = $post->getFirstMediaUrl('featured_image');

    // Some social scrapers still reject WebP, so og:image deliberately keeps
    // the uploaded original.
    $this->get(route('blog.show', $post))
        ->assertOk()
        ->assertSee($original, false);
});

test('case study gallery images use the 3:2 frame conversion', function () {
    Storage::fake('public');

    $caseStudy = CaseStudy::factory()->published()->create(['title' => 'Studi Galeri']);
    $caseStudy->addMedia(UploadedFile::fake()->image('gallery.jpg', 1200, 900))
        ->toMediaCollection('gallery');

    $media = $caseStudy->getFirstMedia('gallery');
    $galleryUrl = $media->getAvailableUrl(['frame']);

    expect($galleryUrl)->toContain('.webp');

    $this->get(route('case-studies.show', $caseStudy))
        ->assertOk()
        ->assertSee($galleryUrl);
});

test('case study lead photo uses the 3:2 lead conversion', function () {
    Storage::fake('public');

    $caseStudy = CaseStudy::factory()->published()->create(['title' => 'Studi Lead']);
    $caseStudy->addMedia(UploadedFile::fake()->image('lead.jpg', 1600, 900))
        ->toMediaCollection('featured_image');

    $leadUrl = $caseStudy->getFirstMedia('featured_image')->getAvailableUrl(['lead']);

    expect($leadUrl)->toContain('lead');

    $this->get(route('case-studies.show', $caseStudy))
        ->assertOk()
        ->assertSee($leadUrl, false);
});
