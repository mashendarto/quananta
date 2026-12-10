<?php

use App\Models\Setting;
use App\Models\User;
use App\Support\HomeHeroSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    Role::findOrCreate('admin', 'web');
    $this->admin = User::factory()->create()->assignRole('admin');
});

test('guests cannot open the home settings page', function () {
    $this->get(route('admin.home-settings.edit'))
        ->assertRedirect(route('admin.login'));
});

test('the settings page lists every switch, off by default', function () {
    $response = $this->actingAs($this->admin)
        ->get(route('admin.home-settings.edit'))
        ->assertOk()
        ->assertSee('Metrik hero')
        ->assertSee('Bukti sosial')
        ->assertSee('Rp 2T+')
        ->assertSee('Nonaktif');
});

test('an admin can enable a metric and the partner strip', function () {
    $this->actingAs($this->admin)
        ->put(route('admin.home-settings.update'), [
            'settings' => [
                HomeHeroSettings::metricKey('structured_financing') => '1',
                HomeHeroSettings::partnersKey() => '1',
            ],
        ])
        ->assertRedirect(route('admin.home-settings.edit'));

    $this->assertDatabaseHas('settings', [
        'key' => HomeHeroSettings::metricKey('structured_financing'),
        'value' => '1',
    ]);
    $this->assertDatabaseHas('settings', [
        'key' => HomeHeroSettings::partnersKey(),
        'value' => '1',
    ]);

    $html = $this->get(route('home'))->assertOk()->getContent();

    expect($html)
        ->toContain(config('site.metrics.structured_financing'))
        ->toContain(__('site.partners.subtitle'))
        ->toContain(__('site.partners.bank_mandiri'));
});

test('disabling hides the blocks but keeps their stored state', function () {
    HomeHeroSettings::save(array_fill_keys(HomeHeroSettings::keys(), '1'));

    $this->actingAs($this->admin)
        ->put(route('admin.home-settings.update'), ['settings' => []])
        ->assertRedirect(route('admin.home-settings.edit'));

    $html = $this->get(route('home'))->assertOk()->getContent();

    expect($html)
        ->not->toContain(config('site.metrics.structured_financing'))
        ->not->toContain(__('site.partners.subtitle'));

    // Nothing is deleted: the rows stay, flipped to 0, so the copy survives.
    expect(Setting::query()->count())->toBe(count(HomeHeroSettings::keys()))
        ->and(Setting::query()->where('value', '1')->count())->toBe(0);
});

test('turning a switch back on restores the same copy', function () {
    HomeHeroSettings::save(array_fill_keys(HomeHeroSettings::keys(), '1'));
    HomeHeroSettings::save([]);

    $this->assertDatabaseHas('settings', [
        'key' => HomeHeroSettings::metricKey('approval_rate'),
        'value' => '0',
    ]);

    HomeHeroSettings::save([HomeHeroSettings::metricKey('approval_rate') => '1']);

    $html = $this->get(route('home'))->assertOk()->getContent();

    expect($html)
        ->toContain(config('site.metrics.approval_rate'))
        ->toContain(__('site.metrics.approval_rate'));
});

test('saving bumps the cached home data immediately', function () {
    // Warm the cache with the default (off) state first.
    $this->get(route('home'))->assertOk()->assertDontSee(config('site.metrics.structured_financing'));

    $this->actingAs($this->admin)
        ->put(route('admin.home-settings.update'), [
            'settings' => [HomeHeroSettings::metricKey('structured_financing') => '1'],
        ]);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee(config('site.metrics.structured_financing'));
});

test('an editor may change the switches too', function () {
    Role::findOrCreate('editor', 'web');
    $editor = User::factory()->create()->assignRole('editor');

    $this->actingAs($editor)
        ->put(route('admin.home-settings.update'), [
            'settings' => [HomeHeroSettings::partnersKey() => '1'],
        ])
        ->assertRedirect(route('admin.home-settings.edit'));
});

test('unknown setting keys are ignored', function () {
    $this->actingAs($this->admin)
        ->put(route('admin.home-settings.update'), [
            'settings' => ['home.hero.not.a.real.switch' => '1'],
        ])
        ->assertRedirect(route('admin.home-settings.edit'));

    $this->assertDatabaseMissing('settings', ['key' => 'home.hero.not.a.real.switch']);
});
