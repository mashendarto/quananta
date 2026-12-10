<?php

use App\Models\CaseStudy;
use App\Models\Service;

beforeEach(function () {
    config(['services.google_analytics.measurement_id' => null]);
});

/**
 * Attributes hold JSON, which Blade escapes as &quot;. Decode before asserting
 * on the payload so the tests read like the browser's DOM.
 */
function decoded(string $html): string
{
    return html_entity_decode($html, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

test('no analytics markup is emitted when GA is not configured', function () {
    $content = $this->get('/')->assertOk()->getContent();

    expect($content)->not->toContain('ga-config')
        ->and($content)->not->toContain('analytics-consent')
        ->and($content)->not->toContain('googletagmanager');
});

test('the consent banner and config block appear when GA is configured', function () {
    config(['services.google_analytics.measurement_id' => 'G-ABC123']);

    $content = $this->get('/')->assertOk()->getContent();

    expect($content)->toContain('id="ga-config"')
        ->and($content)->toContain('G-ABC123')
        ->and($content)->toContain('id="analytics-consent"')
        // The banner is hidden until JS decides; without JS nothing can load.
        ->and($content)->toContain('hidden');
});

test('the GA config block never loads the Google script by itself', function () {
    config(['services.google_analytics.measurement_id' => 'G-ABC123']);

    $content = $this->get('/')->assertOk()->getContent();

    // Only the JSON config block exists server-side; the <script src> tag is
    // created by JS after consent.
    expect($content)->not->toContain('src="https://www.googletagmanager.com');
});

test('the config block is escaped so a hostile ID cannot break out', function () {
    config(['services.google_analytics.measurement_id' => 'G-1"></script><script>alert(1)</script>']);

    $content = $this->get('/')->assertOk()->getContent();

    expect($content)->not->toContain('<script>alert(1)</script>')
        ->and($content)->toContain('\\u003C/script');
});

test('the CSP allows the GA origins only when GA is configured', function () {
    $without = $this->get('/')->assertOk()->headers->get('Content-Security-Policy');

    expect($without)->not->toContain('googletagmanager')
        ->and($without)->not->toContain('google-analytics');

    config(['services.google_analytics.measurement_id' => 'G-ABC123']);

    $with = $this->get('/')->assertOk()->headers->get('Content-Security-Policy');

    expect($with)->toContain('https://www.googletagmanager.com')
        ->and($with)->toContain('https://*.google-analytics.com')
        ->and($with)->toContain('https://*.analytics.google.com');
});

test('the hero and band calls to action carry cta_click attributes', function () {
    $content = decoded($this->get('/')->assertOk()->getContent());

    expect($content)->toContain('data-ga-event="cta_click"')
        ->and($content)->toContain('"cta":"hero_primary"')
        ->and($content)->toContain('"cta":"hero_secondary"')
        ->and($content)->toContain('"cta":"band_primary"');
});

test('the contact form carries a form_submit attribute', function () {
    $content = decoded($this->get('/contact')->assertOk()->getContent());

    expect($content)->toContain('data-ga-event="form_submit"')
        ->and($content)->toContain('"form":"contact"');
});

test('a service page declares a service_view event', function () {
    $service = Service::factory()->published()->create(['title' => 'Risk Advisory']);

    $content = decoded($this->get(route('services.show', $service))->assertOk()->getContent());

    expect($content)->toContain('data-ga-event-onload="service_view"')
        ->and($content)->toContain('"service_slug":"'.$service->slug.'"');
});

test('a case study page declares a case_study_view event', function () {
    $caseStudy = CaseStudy::factory()->published()->create(['title' => 'Treasury Turnaround']);

    $content = decoded($this->get(route('case-studies.show', $caseStudy))->assertOk()->getContent());

    expect($content)->toContain('data-ga-event-onload="case_study_view"')
        ->and($content)->toContain('"case_study_slug":"'.$caseStudy->slug.'"');
});

test('event attributes are absent on pages that do not declare one', function () {
    $content = $this->get('/about')->assertOk()->getContent();

    expect($content)->not->toContain('data-ga-event-onload')
        ->and($content)->not->toContain('data-ga-event-params');
});

test('analytics markup is present in both locales', function () {
    config(['services.google_analytics.measurement_id' => 'G-ABC123']);

    expect($this->get('/')->assertOk()->getContent())->toContain('id="analytics-consent"')
        ->and($this->get('/en')->assertOk()->getContent())->toContain('id="analytics-consent"');
});

test('the consent banner is localised', function () {
    config(['services.google_analytics.measurement_id' => 'G-ABC123']);

    $id = $this->get('/')->getContent();
    $en = $this->get('/en')->getContent();

    expect($id)->toContain(__('site.analytics.accept', [], 'id'))
        ->and($en)->toContain(__('site.analytics.accept', [], 'en'))
        ->and(__('site.analytics.accept', [], 'id'))->not->toBe(__('site.analytics.accept', [], 'en'));
});

test('analytics is not emitted on admin pages', function () {
    config(['services.google_analytics.measurement_id' => 'G-ABC123']);

    $content = $this->get(route('admin.login'))->assertOk()->getContent();

    expect($content)->not->toContain('analytics-consent')
        ->and($content)->not->toContain('ga-config');
});
