<?php

use App\Models\Page;
use App\Models\Setting;
use App\Models\User;
use App\Support\ContentCache;
use App\Support\MainMenu;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    Role::findOrCreate('admin', 'web');
    $this->admin = User::factory()->create()->assignRole('admin');
});

/**
 * A small valid payload the controller accepts, in the shape the editor sends
 * after splitting `link` back into type and target.
 *
 * @return array<string, mixed>
 */
function menuPayload(array $items = []): array
{
    return ['menu' => json_encode($items ?: [
        [
            'id' => 'beranda',
            'label' => ['id' => 'Beranda', 'en' => 'Home'],
            'type' => 'route',
            'target' => 'home',
            'children' => [],
        ],
        [
            'id' => 'layanan',
            'label' => ['id' => 'Layanan', 'en' => 'Services'],
            'type' => 'services',
            'target' => 'services',
        ],
        [
            'id' => 'tentang',
            'label' => ['id' => 'Tentang', 'en' => ''],
            'type' => 'route',
            'target' => 'about',
            'children' => [
                [
                    'id' => 'tentang-kami',
                    'label' => ['id' => 'Tentang Kami', 'en' => 'About Us'],
                    'type' => 'route',
                    'target' => 'about',
                    'children' => [],
                ],
            ],
        ],
    ], JSON_UNESCAPED_UNICODE)];
}

// ============================================================================
// DEFAULT MENU
// ============================================================================

test('a fresh install renders the approved default menu', function () {
    expect(MainMenu::stored())->toBeNull();

    $items = MainMenu::effective();

    expect($items)->toHaveCount(5)
        ->and(MainMenu::label($items[0]))->toBe(__('site.nav.home'))
        ->and(MainMenu::label($items[1]))->toBe(__('site.nav.services'))
        ->and($items[1]['type'])->toBe(MainMenu::AUTO_SERVICES)
        ->and($items[1]['children'])->toBe([]);

    $this->get(route('home'))->assertOk()
        ->assertSee(__('site.nav.case-studies'))
        ->assertSee(__('site.nav.team'));
});

// ============================================================================
// ADMIN EDITOR
// ============================================================================

test('guests cannot open or save the menu editor', function () {
    $this->get(route('admin.main-menu.edit'))->assertRedirect(route('admin.login'));
    $this->put(route('admin.main-menu.update'), menuPayload())->assertRedirect(route('admin.login'));
    $this->delete(route('admin.main-menu.reset'))->assertRedirect(route('admin.login'));
});

test('the editor shows the stored menu and both locale labels', function () {
    $this->actingAs($this->admin)
        ->get(route('admin.main-menu.edit'))
        ->assertOk()
        ->assertSee('Menu Utama')
        ->assertSee('Label (Indonesia)')
        ->assertSee('Label (Inggris)');
});

test('saving replaces the menu and bumps the content cache', function () {
    $before = app(ContentCache::class)->version();

    $this->actingAs($this->admin)
        ->put(route('admin.main-menu.update'), menuPayload())
        ->assertRedirect(route('admin.main-menu.edit'))
        ->assertSessionHas('success');

    $stored = MainMenu::stored();

    expect($stored)->toHaveCount(3)
        ->and($stored[2]['children'])->toHaveCount(1);

    expect(app(ContentCache::class)->version())->not->toBe($before);
});

test('the saved menu drives the public header in order', function () {
    $this->actingAs($this->admin)
        ->put(route('admin.main-menu.update'), menuPayload())
        ->assertSessionHasNoErrors();

    $html = $this->get(route('home'))->assertOk()->getContent();

    expect($html)->toContain('aria-controls="menu-tentang"')
        ->and($html)->toContain(__('site.nav.about'));

    // The old default trigger for Wawasan is gone once the stored menu omits it.
    expect($html)->not->toContain('aria-controls="menu-wawasan"');
});

test('resetting deletes the stored menu and restores defaults', function () {
    $this->actingAs($this->admin)
        ->put(route('admin.main-menu.update'), menuPayload())
        ->assertSessionHasNoErrors();

    expect(MainMenu::stored())->not->toBeNull();

    $this->actingAs($this->admin)
        ->delete(route('admin.main-menu.reset'))
        ->assertRedirect(route('admin.main-menu.edit'))
        ->assertSessionHas('success');

    expect(MainMenu::stored())->toBeNull()
        ->and(MainMenu::effective())->toBe(MainMenu::defaults());
});

// ============================================================================
// VALIDATION
// ============================================================================

test('the Indonesian label is required', function () {
    $payload = menuPayload([[
        'id' => 'tanpa-label',
        'label' => ['id' => '  ', 'en' => 'No label'],
        'type' => 'route',
        'target' => 'home',
    ]]);

    $this->actingAs($this->admin)
        ->put(route('admin.main-menu.update'), $payload)
        ->assertSessionHasErrors('menu');

    expect(MainMenu::stored())->toBeNull();
});

test('an unknown route target is rejected', function () {
    $payload = menuPayload([[
        'id' => 'jahat',
        'label' => ['id' => 'Jahat', 'en' => 'Bad'],
        'type' => 'route',
        'target' => 'admin.dashboard',
    ]]);

    $this->actingAs($this->admin)
        ->put(route('admin.main-menu.update'), $payload)
        ->assertSessionHasErrors('menu');
});

test('a page link must point at an existing page', function () {
    $payload = menuPayload([[
        'id' => 'halaman',
        'label' => ['id' => 'Halaman', 'en' => 'Page'],
        'type' => 'page',
        'target' => 'tidak-ada',
    ]]);

    $this->actingAs($this->admin)
        ->put(route('admin.main-menu.update'), $payload)
        ->assertSessionHasErrors('menu');

    Page::factory()->create(['slug' => 'karier']);

    $valid = menuPayload([[
        'id' => 'halaman',
        'label' => ['id' => 'Karier', 'en' => 'Careers'],
        'type' => 'page',
        'target' => 'karier',
    ]]);

    $this->actingAs($this->admin)
        ->put(route('admin.main-menu.update'), $valid)
        ->assertSessionHasNoErrors();

    expect(MainMenu::stored()[0]['type'])->toBe('page');
});

test('unsafe URL schemes are rejected', function () {
    foreach (['javascript:alert(1)', 'data:text/html,hi', 'ftp://example.com'] as $url) {
        $payload = menuPayload([[
            'id' => 'tautan',
            'label' => ['id' => 'Tautan', 'en' => 'Link'],
            'type' => 'url',
            'target' => $url,
        ]]);

        $this->actingAs($this->admin)
            ->put(route('admin.main-menu.update'), $payload)
            ->assertSessionHasErrors('menu');
    }

    expect(MainMenu::stored())->toBeNull();
});

test('a safe external URL is stored and rendered', function () {
    $payload = menuPayload([[
        'id' => 'eksternal',
        'label' => ['id' => 'Situs Kemitraan', 'en' => 'Partner Site'],
        'type' => 'url',
        'target' => 'https://example.com/partner',
    ]]);

    $this->actingAs($this->admin)
        ->put(route('admin.main-menu.update'), $payload)
        ->assertSessionHasNoErrors();

    $this->get(route('home'))->assertOk()
        ->assertSee('href="https://example.com/partner"', false);
});

test('the automatic service block cannot be used as a sub-menu', function () {
    $payload = menuPayload([[
        'id' => 'layanan',
        'label' => ['id' => 'Layanan', 'en' => 'Services'],
        'type' => 'route',
        'target' => 'services',
        'children' => [[
            'id' => 'sub',
            'label' => ['id' => 'Sub', 'en' => 'Sub'],
            'type' => 'services',
            'target' => 'services',
        ]],
    ]]);

    $this->actingAs($this->admin)
        ->put(route('admin.main-menu.update'), $payload)
        ->assertSessionHasErrors('menu');
});

test('the payload must be valid JSON', function () {
    $this->actingAs($this->admin)
        ->put(route('admin.main-menu.update'), ['menu' => '{not json'])
        ->assertSessionHasErrors('menu');
});

// ============================================================================
// RENDERING / LOCALE
// ============================================================================

test('blank English labels fall back to the Indonesian label', function () {
    $this->actingAs($this->admin)
        ->put(route('admin.main-menu.update'), menuPayload())
        ->assertSessionHasNoErrors();

    // "Tentang" has no EN label, so /en shows the Indonesian text.
    $this->get(route('en.home'))->assertOk()
        ->assertSee('Tentang')
        ->assertSee('About Us');
});

test('a custom menu still renders on every public page family', function () {
    $this->actingAs($this->admin)
        ->put(route('admin.main-menu.update'), menuPayload())
        ->assertSessionHasNoErrors();

    foreach ([route('home'), route('about'), route('contact')] as $url) {
        $this->get($url)->assertOk()->assertSee(__('site.nav.about'));
    }
});

// ============================================================================
// CACHE
// ============================================================================

test('the menu tree is cached but active state is computed per request', function () {
    $this->actingAs($this->admin)
        ->put(route('admin.main-menu.update'), menuPayload())
        ->assertSessionHasNoErrors();

    // Warm on the home page, then request About: the About item must be marked
    // active even though the structure came from the cache.
    $this->get(route('home'))->assertOk();

    $about = $this->get(route('about'))->assertOk()->getContent();

    expect($about)->toContain('aria-current="page"');
    expect(Setting::query()->where('key', MainMenu::KEY)->exists())->toBeTrue();
});
