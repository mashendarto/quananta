<?php

use App\Models\ContactSubmission;
use App\Models\Page;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

// ============================================================================
// LOCALE ROUTING (ID default tanpa prefix, EN di bawah /en)
// ============================================================================

test('root url serves indonesian as default locale', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('Beranda');
});

test('en prefix serves english locale', function () {
    $this->get('/en')
        ->assertOk()
        ->assertSee('Home');
});

test('en prefixed about page renders in english', function () {
    $this->get('/en/about')
        ->assertOk()
        ->assertSee('About');
});

test('all main public pages are reachable under en prefix', function () {
    $paths = ['about', 'services', 'team', 'case-studies', 'blog', 'contact'];

    foreach ($paths as $path) {
        $this->get('/en/'.$path)->assertOk();
    }
});

test('unsupported locale prefix returns 404', function () {
    $this->get('/es/about')->assertNotFound();
});

test('unsupported bare locale returns 404', function () {
    $this->get('/es')->assertNotFound();
});

test('cms catch-all page renders under en prefix with english content', function () {
    Page::factory()->published()->create([
        'slug' => 'layanan-keuangan',
    ])->setTranslation('title', 'id', 'Layanan Keuangan')
        ->setTranslation('title', 'en', 'Financial Services')
        ->save();

    $this->get('/en/layanan-keuangan')
        ->assertOk()
        ->assertSee('Financial Services');
});

test('cms catch-all page returns 404 under en prefix for unknown slug', function () {
    $this->get('/en/halaman-tidak-ada')->assertNotFound();
});

test('localized route helper generates locale aware urls', function () {
    expect(localized_route('about'))->toBe(url('/about'));
    expect(localized_route('about', locale: 'en'))->toBe(url('/en/about'));
});

test('localized route helper includes route parameters', function () {
    $service = Service::factory()->published()->create();

    expect(localized_route('services.show', ['service' => $service], 'en'))
        ->toBe(url('/en/service/'.$service->slug));
});

test('application locale configuration defaults to indonesian', function () {
    expect(config('app.locale'))->toBe('id');
    expect(config('app.fallback_locale'))->toBe('id');
    expect(config('app.supported_locales'))->toContain('id', 'en');
});

test('admin routes are not affected by locale routing', function () {
    $this->get('/admin/login')->assertOk();
});

test('contact form can be submitted under en prefix', function () {
    $response = $this->post('/en/contact', [
        'name' => 'John Doe',
        'email' => 'john@example.com',
        'message' => 'This is a test message for contact form submission.',
    ]);

    $response->assertRedirect(localized_route('contact', locale: 'en'));
    expect(ContactSubmission::count())->toBe(1);
});

test('rate limit still applies to en contact form', function () {
    foreach (range(1, 4) as $i) {
        $this->post('/en/contact', [
            'name' => 'Spam '.$i,
            'email' => 'spam'.$i.'@example.com',
            'message' => 'Spam message number '.$i.' here.',
        ]);
    }

    expect(ContactSubmission::count())->toBe(3);
});
