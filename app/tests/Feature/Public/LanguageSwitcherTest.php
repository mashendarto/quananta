<?php

use App\Models\Page;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

// ============================================================================
// LANGUAGE SWITCHER
// ============================================================================

test('switcher links to english version from indonesian page', function () {
    $this->get('/about')
        ->assertOk()
        ->assertSee('href="'.url('/en/about').'"', false);
});

test('switcher links to indonesian version from english page', function () {
    $this->get('/en/about')
        ->assertOk()
        ->assertSee('href="'.url('/about').'"', false);
});

test('switcher preserves route parameters on detail pages', function () {
    $service = Service::factory()->published()->create();

    $service->setTranslation('title', 'id', 'Perencanaan Keuangan')
        ->setTranslation('title', 'en', 'Financial Planning')
        ->save();

    $idUrl = url('/service/'.$service->slug);
    $enUrl = url('/en/service/'.$service->slug);

    $this->get('/service/'.$service->slug)
        ->assertOk()
        ->assertSee('href="'.$enUrl.'"', false);

    $this->get('/en/service/'.$service->slug)
        ->assertOk()
        ->assertSee('href="'.$idUrl.'"', false);
});

test('switcher marks current locale as active', function () {
    // aria-current only accepts page/step/location/date/time/true/false. The
    // old value here was "locale", which no assistive tech understands.
    $this->get('/about')
        ->assertOk()
        ->assertSee('aria-current="true"', false);
});

test('switcher is present on cms catch-all pages', function () {
    Page::factory()->published()->create(['slug' => 'tentang-perusahaan']);

    $this->get('/tentang-perusahaan')
        ->assertOk()
        ->assertSee('href="'.url('/en/tentang-perusahaan').'"', false);
});
