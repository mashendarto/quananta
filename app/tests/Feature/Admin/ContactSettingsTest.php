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
 * A complete payload for the Kontak screen.
 *
 * @return array<string, mixed>
 */
function contactPayload(): array
{
    return [
        'hero_subtitle' => ['id' => 'Subjudul kontak baru.', 'en' => 'New contact subtitle.'],
        'address' => ['id' => 'Jl. Baru No. 1, Jakarta', 'en' => '1 New Street, Jakarta'],
        'email' => ['id' => 'halo@contoh.com', 'en' => 'hello@example.com'],
        'phone' => ['id' => '+62 21 5555 0000', 'en' => '+62 21 5555 0000'],
        'hours' => ['id' => 'Senin - Jumat, 08.00 - 16.00 WIB', 'en' => 'Monday - Friday, 08.00 - 16.00 WIB'],
        'map_title' => ['id' => 'Peta kantor baru', 'en' => 'New office map'],
    ];
}

test('guests cannot open the contact settings page', function () {
    $this->get(route('admin.contact-settings.edit'))
        ->assertRedirect(route('admin.login'));
});

test('the contact settings page shows every editable slot and current copy', function () {
    $this->actingAs($this->admin)
        ->get(route('admin.contact-settings.edit'))
        ->assertOk()
        ->assertSee('Subjudul hero')
        ->assertSee('Info kontak')
        ->assertSee('Judul peta')
        ->assertSee(__('site.contact.subtitle'))
        ->assertSee('info@quananta.com');
});

test('an admin can update every contact slot in both locales', function () {
    $this->actingAs($this->admin)
        ->put(route('admin.contact-settings.update'), contactPayload())
        ->assertRedirect(route('admin.contact-settings.edit'));

    $this->get(route('contact'))
        ->assertOk()
        ->assertSee('Subjudul kontak baru.')
        ->assertSee('Jl. Baru No. 1, Jakarta')
        ->assertSee('halo@contoh.com')
        ->assertSee('+62 21 5555 0000')
        ->assertSee('Senin - Jumat, 08.00 - 16.00 WIB')
        ->assertSee('Peta kantor baru', false);

    $this->get('/en/contact')
        ->assertOk()
        ->assertSee('New contact subtitle.')
        ->assertSee('1 New Street, Jakarta')
        ->assertSee('hello@example.com')
        ->assertSee('New office map', false)
        ->assertDontSee('Subjudul kontak baru.');
});

test('the structured data follows the edited email and phone', function () {
    $this->actingAs($this->admin)
        ->put(route('admin.contact-settings.update'), contactPayload());

    $this->get(route('contact'))
        ->assertOk()
        ->assertSee('"email":"halo@contoh.com"', false)
        ->assertSee('"telephone":"+62 21 5555 0000"', false);
});

test('the footer follows the edited contact details', function () {
    $this->actingAs($this->admin)
        ->put(route('admin.contact-settings.update'), contactPayload());

    $this->get(route('about'))
        ->assertOk()
        ->assertSee('mailto:halo@contoh.com', false)
        ->assertSee('halo@contoh.com')
        ->assertSee('Jl. Baru No. 1, Jakarta')
        ->assertDontSee('info@quananta.com');
});

test('a blank field falls back to the language file or default', function () {
    $payload = contactPayload();
    $payload['hero_subtitle'] = ['id' => '', 'en' => ''];
    $payload['email'] = ['id' => '', 'en' => ''];
    $payload['phone'] = ['id' => '', 'en' => ''];

    $this->actingAs($this->admin)
        ->put(route('admin.contact-settings.update'), $payload)
        ->assertRedirect(route('admin.contact-settings.edit'));

    $this->get(route('contact'))
        ->assertOk()
        ->assertSee(__('site.contact.subtitle'))
        ->assertSee('info@quananta.com')
        ->assertSee('+62 21 1234 5678');
});

test('saving bumps the cached contact data immediately', function () {
    // Warm the cache with the fallback copy first.
    $this->get(route('contact'))->assertOk()->assertDontSee('Subjudul kontak baru.');

    $this->actingAs($this->admin)
        ->put(route('admin.contact-settings.update'), contactPayload());

    $this->get(route('contact'))
        ->assertOk()
        ->assertSee('Subjudul kontak baru.');
});

test('an editor may change the contact copy too', function () {
    Role::findOrCreate('editor', 'web');
    $editor = User::factory()->create()->assignRole('editor');

    $this->actingAs($editor)
        ->put(route('admin.contact-settings.update'), contactPayload())
        ->assertRedirect(route('admin.contact-settings.edit'));
});

test('the phone href keeps the country code and drops punctuation', function () {
    $this->actingAs($this->admin)
        ->put(route('admin.contact-settings.update'), contactPayload());

    $this->get(route('contact'))
        ->assertOk()
        ->assertSee('tel:+622155550000', false);
});
