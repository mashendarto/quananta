<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    Role::findOrCreate('admin', 'web');
    $this->admin = User::factory()->create()->assignRole('admin');
});

/**
 * A complete payload for the Tentang screen.
 *
 * @return array<string, mixed>
 */
function aboutPayload(): array
{
    return [
        'hero_subtitle' => ['id' => 'Subjudul hero baru.', 'en' => 'New hero subtitle.'],
        'story' => [
            ['id' => 'Paragraf satu.', 'en' => 'Paragraph one.'],
            ['id' => 'Paragraf dua.', 'en' => 'Paragraph two.'],
            ['id' => 'Paragraf tiga.', 'en' => 'Paragraph three.'],
        ],
        'vision' => ['id' => 'Visi baru.', 'en' => 'New vision.'],
        'values' => [
            [
                'title' => ['id' => 'Fokus', 'en' => 'Focus'],
                'desc' => ['id' => 'Deskripsi fokus.', 'en' => 'Focus description.'],
            ],
            [
                'title' => ['id' => 'Disiplin', 'en' => 'Discipline'],
                'desc' => ['id' => 'Deskripsi disiplin.', 'en' => 'Discipline description.'],
            ],
        ],
        'team_intro' => ['id' => 'Pengantar tim baru.', 'en' => 'New team intro.'],
        'partners_title' => ['id' => 'Mitra baru.', 'en' => 'New partners.'],
        'partners_subtitle' => ['id' => 'Subjudul mitra baru.', 'en' => 'New partner subtitle.'],
        'partner_names' => [
            ['id' => 'Bank Satu', 'en' => 'Bank One'],
            ['id' => 'Bank Dua', 'en' => 'Bank Two'],
            ['id' => 'Bank Tiga', 'en' => 'Bank Three'],
            ['id' => 'Bank Empat', 'en' => 'Bank Four'],
            ['id' => 'Bank Lima', 'en' => 'Bank Five'],
        ],
    ];
}

test('guests cannot open the about settings page', function () {
    $this->get(route('admin.about-settings.edit'))
        ->assertRedirect(route('admin.login'));
});

test('the about settings page shows the editable slots and current copy', function () {
    $this->actingAs($this->admin)
        ->get(route('admin.about-settings.edit'))
        ->assertOk()
        ->assertSee('Cerita Kami')
        ->assertSee('Nilai Kami')
        ->assertSee('Tim Kami')
        ->assertSee('Mitra')
        ->assertSee(__('site.about.story.0'))
        ->assertSee(__('site.about.values.0.title'));
});

test('an admin can update every about slot in both locales', function () {
    $this->actingAs($this->admin)
        ->put(route('admin.about-settings.update'), aboutPayload())
        ->assertRedirect(route('admin.about-settings.edit'));

    $this->get(route('about'))
        ->assertOk()
        ->assertSee('Subjudul hero baru.')
        ->assertSee('Paragraf satu.')
        ->assertSee('Paragraf tiga.')
        ->assertSee('Visi baru.')
        ->assertSee('Fokus')
        ->assertSee('Deskripsi disiplin.')
        ->assertSee('Pengantar tim baru.')
        ->assertSee('Mitra baru.')
        ->assertSee('Subjudul mitra baru.')
        ->assertSee('Bank Lima');

    $this->get('/en/about')
        ->assertOk()
        ->assertSee('New hero subtitle.')
        ->assertSee('Paragraph one.')
        ->assertSee('New vision.')
        ->assertSee('Focus')
        ->assertSee('Discipline description.')
        ->assertSee('New team intro.')
        ->assertSee('New partner subtitle.')
        ->assertSee('Bank Five')
        ->assertDontSee('Subjudul hero baru.');
});

test('a blank field falls back to the language file', function () {
    $payload = aboutPayload();
    $payload['hero_subtitle'] = ['id' => '', 'en' => ''];
    $payload['values'][0]['title'] = ['id' => '', 'en' => ''];

    $this->actingAs($this->admin)
        ->put(route('admin.about-settings.update'), $payload)
        ->assertRedirect(route('admin.about-settings.edit'));

    $this->get(route('about'))
        ->assertOk()
        ->assertSee(__('site.about.subtitle'))
        ->assertSee(__('site.about.values.0.title'));
});

test('saving bumps the cached about data immediately', function () {
    // Warm the cache with the fallback copy first.
    $this->get(route('about'))->assertOk()->assertDontSee('Paragraf satu.');

    $this->actingAs($this->admin)
        ->put(route('admin.about-settings.update'), aboutPayload());

    $this->get(route('about'))
        ->assertOk()
        ->assertSee('Paragraf satu.');
});

test('an editor may change the about copy too', function () {
    Role::findOrCreate('editor', 'web');
    $editor = User::factory()->create()->assignRole('editor');

    $this->actingAs($editor)
        ->put(route('admin.about-settings.update'), aboutPayload())
        ->assertRedirect(route('admin.about-settings.edit'));
});
