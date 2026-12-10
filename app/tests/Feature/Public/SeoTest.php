<?php

use App\Models\BlogPost;
use App\Models\CaseStudy;
use App\Models\Page;
use App\Models\Service;

test('sitemap lists both locales with hreflang alternates', function () {
    $service = Service::factory()->create(['status' => 'active']);
    $post = BlogPost::factory()->published()->create();

    $response = $this->get('/sitemap.xml')
        ->assertOk()
        ->assertHeader('Content-Type', 'application/xml; charset=UTF-8');

    $xml = simplexml_load_string($response->getContent());
    expect($xml)->not->toBeFalse();
    $xml->registerXPathNamespace('s', 'http://www.sitemaps.org/schemas/sitemap/0.9');

    $locs = array_map('strval', $xml->xpath('//s:loc'));
    expect($locs)->toContain(url('/'), url('/en'))
        ->toContain(url('/services'), url('/en/services'))
        ->toContain(route('services.show', $service), route('en.services.show', $service))
        ->toContain(route('blog.show', $post), route('en.blog.show', $post));

    expect($response->getContent())->toContain('hreflang="en"');
});

test('sitemap excludes unpublished content', function () {
    $draft = Service::factory()->create(['status' => 'draft']);

    $content = $this->get('/sitemap.xml')->assertOk()->getContent();

    expect($content)->not->toContain(route('services.show', $draft));
});

test('sitemap lists published cms pages but not the about/contact shells', function () {
    Page::factory()->published()->create(['slug' => 'privacy', 'title' => ['id' => 'Privasi', 'en' => 'Privacy']]);
    Page::factory()->published()->create(['slug' => 'about', 'title' => ['id' => 'Tentang', 'en' => 'About']]);
    Page::factory()->draft()->create(['slug' => 'draft-page', 'title' => ['id' => 'Draf', 'en' => 'Draft']]);

    $content = $this->get('/sitemap.xml')->assertOk()->getContent();

    expect($content)->toContain('<loc>'.url('/privacy').'</loc>')
        ->toContain('<loc>'.url('/en/privacy').'</loc>')
        ->not->toContain('draft-page');

    // The named about route already adds /about; the CMS shell must not add it twice.
    expect(substr_count($content, '<loc>'.url('/about').'</loc>'))->toBe(1);
});

test('robots.txt points to the sitemap and blocks admin', function () {
    $this->get('/robots.txt')
        ->assertOk()
        ->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
        ->assertSee('Disallow: /admin', false)
        ->assertSee('Sitemap: '.url('/sitemap.xml'), false);
});

test('home page exposes Organization and WebSite schema', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee('"@type":"Organization"', false)
        ->assertSee('"@type":"WebSite"', false);
});

test('detail pages expose BreadcrumbList schema', function () {
    $service = Service::factory()->create(['status' => 'active']);
    $caseStudy = CaseStudy::factory()->create(['status' => 'active']);
    $post = BlogPost::factory()->published()->create();

    foreach ([
        route('services.show', $service),
        route('case-studies.show', $caseStudy),
        route('blog.show', $post),
    ] as $url) {
        $this->get($url)->assertOk()->assertSee('"@type":"BreadcrumbList"', false);
    }
});

test('pages fall back to a default og image', function () {
    $this->get(route('team'))
        ->assertOk()
        ->assertSee(url('/images/og-default.png'), false)
        ->assertSee('property="og:image"', false)
        ->assertSee('name="twitter:image"', false);
});

test('a page renders the share image chosen in the admin', function () {
    $page = Page::factory()->published()->create([
        'og_image' => '/storage/media/1/gambar-bagikan.png',
    ]);

    $this->get(route('pages.show', $page->slug))
        ->assertOk()
        ->assertSee(
            '<meta property="og:image" content="'.url('/storage/media/1/gambar-bagikan.png').'"',
            false,
        )
        ->assertDontSee('property="og:image" content="'.url('/images/og-default.png').'"', false);
});

test('json-ld blocks are valid and declare schema.org context', function () {
    $service = Service::factory()->create(['status' => 'active']);
    $caseStudy = CaseStudy::factory()->create(['status' => 'active']);
    $post = BlogPost::factory()->published()->create();

    $urls = [
        route('home'),
        route('services'),
        route('contact'),
        route('services.show', $service),
        route('case-studies.show', $caseStudy),
        route('blog.show', $post),
    ];

    foreach ($urls as $url) {
        $response = $this->get($url)->assertOk();
        $html = $response->getContent();

        expect($html)->not->toContain('<?php', "Raw PHP leaked into the response for {$url}");

        preg_match_all('#<script type="application/ld\+json"[^>]*>(.*?)</script>#s', $html, $matches);

        expect($matches[1])->not->toBeEmpty("No JSON-LD blocks found on {$url}");

        foreach ($matches[1] as $json) {
            $decoded = json_decode($json, true);

            expect($decoded)->not->toBeNull("Invalid JSON-LD on {$url}");
            expect($decoded['@context'] ?? null)->toBe('https://schema.org', "Missing @context on {$url}");
        }
    }
});
