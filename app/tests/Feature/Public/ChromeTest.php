<?php

use App\Models\Page;
use App\Models\Service;
use App\Models\User;
use Database\Seeders\LegalPageSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

// ============================================================================
// PUBLIC CHROME — approved chrome v1
//
// These lock the parts of the header/footer that a visual review cannot keep
// safe: which items exist, where Tim/Blog live, the footer column count, and
// the legal routes the footer points at.
// ============================================================================

/**
 * @return string The desktop <nav> markup only.
 */
function desktopNav(string $html): string
{
    preg_match('/<nav\b[^>]*aria-label="'.preg_quote(__('site.a11y.main_navigation'), '/').'".*?<\/nav>/s', $html, $matches);

    return $matches[0] ?? '';
}

/**
 * @return string The mobile dialog markup (it is the last include in the layout).
 */
function mobileDialog(string $html): string
{
    $start = mb_strpos($html, 'id="mobile-navigation"');

    return $start === false ? '' : mb_substr($html, $start);
}

test('the desktop navigation has five primary items in order and a contact CTA', function () {
    $html = $this->get(route('home'))->assertOk()->getContent();
    $nav = desktopNav($html);

    expect($nav)->not->toBeEmpty()
        ->and($nav)->toContain('aria-controls="menu-layanan"')
        ->and($nav)->toContain('aria-controls="menu-wawasan"')
        ->and($nav)->toContain('aria-controls="menu-tentang"');

    // Full-page order also includes the dropdown children, so check the five
    // triggers relative to each other.
    $positions = collect(['Beranda', 'Layanan', 'Studi Kasus', 'Wawasan', 'Tentang'])
        ->map(function (string $label) use ($nav) {
            preg_match('/>\s*'.preg_quote($label, '/').'\s*</', $nav, $match, PREG_OFFSET_CAPTURE);

            return $match[0][1] ?? false;
        });

    expect($positions->filter(fn ($position) => $position === false))->toBeEmpty()
        ->and($positions->values()->all())->toBe(collect($positions)->sort()->values()->all());

    expect($html)->toContain('href="'.localized_route('contact').'"')
        ->and($html)->toContain(__('site.cta.contact_us'));
});

test('every published service appears in the services dropdown', function () {
    $services = Service::factory()->published()->count(3)->create();

    $html = $this->get(route('home'))->assertOk()->getContent();

    preg_match('/<div id="menu-layanan".*?<\/div>/s', $html, $menu);

    expect($menu[0] ?? '')->toContain(__('site.nav.all_services'));

    foreach ($services as $service) {
        expect($menu[0])->toContain(e($service->title));
    }
});

test('the about dropdown contains only About Us and Team', function () {
    $html = $this->get(route('home'))->assertOk()->getContent();

    preg_match('/<div id="menu-tentang".*?<\/div>/s', $html, $menu);
    $aboutMenu = $menu[0] ?? '';

    expect($aboutMenu)->toContain(__('site.nav.about_us'))
        ->and($aboutMenu)->toContain(__('site.nav.team'))
        ->and($aboutMenu)->not->toContain(__('site.nav.case-studies'));
});

test('the mobile dialog is a labelled modal with accordion controls', function () {
    $html = $this->get(route('home'))->assertOk()->getContent();
    $dialog = mobileDialog($html);

    expect($dialog)->not->toBeEmpty()
        ->and($dialog)->toContain('role="dialog"')
        ->and($dialog)->toContain('aria-modal="true"')
        ->and($dialog)->toContain('aria-label="'.__('site.a11y.menu_dialog').'"')
        ->and($dialog)->toContain('aria-controls="mobile-submenu-layanan"')
        ->and($dialog)->toContain('aria-controls="mobile-submenu-wawasan"')
        ->and($dialog)->toContain('aria-controls="mobile-submenu-tentang"');

    // Two landmarks, two distinct names.
    preg_match_all('/<nav\b[^>]*aria-label="([^"]+)"/', $html, $labels);

    expect($labels[1])->toHaveCount(2)
        ->and(array_unique($labels[1]))->toHaveCount(2)
        ->and($labels[1])->toContain(__('site.a11y.main_navigation'))
        ->and($labels[1])->toContain(__('site.a11y.main_navigation_mobile'));
});

test('the footer renders four h2 link columns, no social icons, and the legal links', function () {
    $html = $this->get(route('home'))->assertOk()->getContent();

    preg_match('/<footer\b.*?<\/footer>/s', $html, $matches);
    $footer = $matches[0] ?? '';

    expect($footer)->not->toBeEmpty()
        // The brand column has no heading; the four link columns do.
        ->and(substr_count($footer, '<h2'))->toBe(4)
        ->and($footer)->not->toContain('<h3')
        ->and($footer)->toContain(__('site.footer.layanan'))
        ->and($footer)->toContain(__('site.footer.perusahaan'))
        ->and($footer)->toContain(__('site.footer.wawasan'))
        ->and($footer)->toContain(__('site.footer.kontak'))
        ->and($footer)->toContain('href="'.localized_route('pages.show', ['slug' => 'privacy']).'"')
        ->and($footer)->toContain('href="'.localized_route('pages.show', ['slug' => 'terms']).'"')
        ->and($footer)->not->toContain('twitter.com')
        ->and($footer)->not->toContain('linkedin.com');
});

test('the header uses the approved logo lockup, not a typed wordmark', function () {
    $html = $this->get(route('home'))->assertOk()->getContent();

    expect($html)->toContain('images/logo-primary.svg')
        ->and($html)->not->toContain('logo-white.svg')
        ->and($html)->not->toContain('logo-gold.svg')
        // The link, not the image, carries the accessible brand name.
        ->and($html)->toContain('aria-label="'.config('site.brand_name').' —');
});

test('the legal seeder publishes privacy and terms with a counsel placeholder', function () {
    User::factory()->create();

    $this->seed(LegalPageSeeder::class);

    foreach (['privacy', 'terms'] as $slug) {
        expect(Page::query()->where('slug', $slug)->exists())->toBeTrue();

        $this->get(localized_route('pages.show', ['slug' => $slug]))
            ->assertOk()
            ->assertSee('[ISI OLEH PENASIHAT HUKUM]');
    }

    $this->get('/en/privacy')
        ->assertOk()
        ->assertSee('Privacy Policy');
});
