<?php

use App\Models\BlogPost;
use App\Models\CaseStudy;
use App\Models\Service;
use App\Models\TeamMember;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

// ============================================================================
// HOME — approved Home v1
//
// Visual review cannot protect what a future edit silently breaks: the section
// order, the copy splits that keep headings from orphaning a word, the fact
// that metrics come from config, and the dynamic routes on every card. These
// tests lock those down.
// ============================================================================

/**
 * @return list<string> The `data-section` values, in document order.
 */
function homeSections(string $html): array
{
    preg_match_all('/data-section="([^"]+)"/', $html, $matches);

    return $matches[1];
}

/**
 * @return string The hero <section> markup only.
 */
function heroSection(string $html): string
{
    preg_match('/<section\b[^>]*data-section="hero".*?<\/section>/s', $html, $matches);

    return $matches[0] ?? '';
}

test('the home page renders the seven approved sections in order', function () {
    // The team and insights sections are conditional; give them something to
    // render so the assertion covers the full approved order.
    TeamMember::factory()->published()->create();
    BlogPost::factory()->published()->create();

    $html = $this->get(route('home'))->assertOk()->getContent();

    expect(homeSections($html))->toBe([
        'hero',
        'methodology',
        'services',
        'case-studies',
        'team',
        'insights',
        'cta-band',
    ]);
});

test('the hero headline keeps the approved line breaks', function () {
    $hero = heroSection($this->get(route('home'))->assertOk()->getContent());

    expect($hero)
        ->toContain('<strong class="font-bold">'.__('site.hero.headline_emphasis').'</strong>,<br>')
        ->toContain(__('site.hero.headline_middle').'<br>'.__('site.hero.headline_last'))
        ->and(substr_count($hero, '<br>'))->toBe(2);
});

test('the hero metrics come from config, never from the view', function () {
    $hero = heroSection($this->get(route('home'))->assertOk()->getContent());

    expect($hero)
        ->toContain(config('site.metrics.structured_financing'))
        ->toContain(config('site.metrics.bank_institutions'))
        ->toContain(config('site.metrics.approval_rate'))
        ->toContain(__('site.metrics.approval_rate'));
});

test('service cards link to their own detail pages', function () {
    $service = Service::factory()->published()->create(['title' => 'Structured Project Financing']);

    $html = $this->get(route('home'))->assertOk()->getContent();

    expect($html)->toContain(localized_route('services.show', $service));
});

test('case study cards show the client label and link to the detail page', function () {
    $caseStudy = CaseStudy::factory()->published()->create([
        'title' => 'Corporate Debt Restructuring',
        'client_name' => 'PT Nusantara Manufaktur',
    ]);

    $html = $this->get(route('home'))->assertOk()->getContent();

    expect($html)
        ->toContain(__('site.common.client').': PT Nusantara Manufaktur')
        ->toContain(localized_route('case-studies.show', $caseStudy))
        ->toContain(__('site.home.case_studies.title'));
});

test('insight cards link to their blog posts', function () {
    $post = BlogPost::factory()->published()->create(['title' => 'Reading the Rate Cycle']);

    $html = $this->get(route('home'))->assertOk()->getContent();

    expect($html)
        ->toContain(localized_route('blog.show', $post))
        ->toContain('Reading the Rate Cycle');
});

test('team members without a photo fall back to their initials', function () {
    TeamMember::factory()->published()->create([
        'name' => 'Aulia Rahayu',
        'role' => 'Chief Financing Officer',
    ]);

    $html = $this->get(route('home'))->assertOk()->getContent();

    expect($html)
        ->toMatch('/>\s*AR\s*</')
        ->toContain('Aulia Rahayu')
        ->toContain('Chief Financing Officer');
});

test('the hero photo is eager without outranking the LCP heading', function () {
    // Lighthouse attributes Home's LCP to the hero <h1>, not the photo.
    // fetchpriority="high" on the photo made it compete with the two
    // Merriweather faces the heading needs and pushed LCP the wrong way, so the
    // photo stays eager (it is above the fold) but carries no priority hint.
    $hero = heroSection($this->get(route('home'))->assertOk()->getContent());

    expect($hero)
        ->toContain('images/home/hero-office-window.webp')
        ->not->toContain('loading="lazy"')
        ->not->toContain('fetchpriority=');
});

test('home falls back to the approved comp photography when a model has no media', function () {
    CaseStudy::factory()->published()->count(3)->create();
    BlogPost::factory()->published()->count(3)->create();

    $html = $this->get(route('home'))->assertOk()->getContent();

    expect($html)
        ->toContain('images/home/case-1-hero.webp')
        ->toContain('images/home/case-2-card.webp')
        ->toContain('images/home/case-3-card.webp')
        ->toContain('images/home/insight-1-card.webp')
        ->toContain('images/home/insight-2-card.webp')
        ->toContain('images/home/insight-3-card.webp');
});

test('an editorial upload wins over the comp photography', function () {
    Storage::fake('public');

    $caseStudy = CaseStudy::factory()->published()->create();
    $caseStudy->addMedia(UploadedFile::fake()->image('photo.jpg'))
        ->toMediaCollection('featured_image');

    $html = $this->get(route('home'))->assertOk()->getContent();

    expect($html)
        ->toContain($caseStudy->firstMediaUrl('featured_image', 'hero'))
        ->not->toContain('images/home/case-1-hero.webp');
});

test('the home page never references the design folder', function () {
    $html = $this->get(route('home'))->assertOk()->getContent();

    expect($html)
        ->not->toContain('design/stitch')
        ->not->toContain('lh3.googleusercontent.com');
});

test('the english home page uses the approved english copy', function () {
    $html = $this->get('/en')->assertOk()->getContent();

    expect($html)
        ->toContain(__('site.hero.headline_emphasis', locale: 'en'))
        ->toContain(__('site.home.case_studies.title', locale: 'en'))
        ->toContain(__('site.cta-band.button', locale: 'en'));
});
