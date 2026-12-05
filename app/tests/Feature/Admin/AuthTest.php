<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    Role::findOrCreate('admin', 'web');
    Role::findOrCreate('editor', 'web');
});

test('login page can be rendered for guests', function () {
    $response = $this->get(route('admin.login'));

    $response->assertStatus(200);
});

test('guest is redirected from admin dashboard to login', function () {
    $response = $this->get(route('admin.dashboard'));

    $response->assertRedirect(route('admin.login'));
});

test('login form respects the remember me selection', function (bool $remember) {
    $admin = User::factory()->create()->assignRole('admin');
    $page = $this->get(route('admin.login'))->assertOk();
    $document = new DOMDocument;
    @$document->loadHTML($page->getContent());
    $xpath = new DOMXPath($document);
    $payload = [];

    // Submit the controls a browser would send, including any hidden defaults.
    foreach ($xpath->query('//form//input[@name]') as $input) {
        if ($input->getAttribute('type') === 'checkbox' && ! $remember) {
            continue;
        }

        $payload[$input->getAttribute('name')] = $input->getAttribute('value')
            ?: ($input->getAttribute('type') === 'checkbox' ? 'on' : '');
    }

    $payload['email'] = $admin->email;
    $payload['password'] = 'password';
    $response = $this->post(route('admin.login'), $payload);
    $response->assertRedirect(route('admin.dashboard'));
    $this->assertAuthenticatedAs($admin);

    $cookie = auth()->guard('web')->getRecallerName();

    if ($remember) {
        $response->assertCookie($cookie);
    } else {
        $response->assertCookieMissing($cookie);
    }
})->with(['unchecked' => false, 'checked' => true]);

test('user can log in with valid credentials', function () {
    $user = User::factory()->create();

    $response = $this->post(route('admin.login'), [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $response->assertRedirect(route('admin.dashboard'));
    $this->assertAuthenticatedAs($user);
});

test('user cannot log in with invalid password', function () {
    $user = User::factory()->create();

    $response = $this->post(route('admin.login'), [
        'email' => $user->email,
        'password' => 'wrong-password',
    ]);

    $this->assertGuest();
    $response->assertSessionHasErrors('email');
});

test('user can log out', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('admin.logout'));

    $response->assertRedirect(route('admin.login'));
    $this->assertGuest();
});

test('authenticated user without admin or editor role cannot access admin dashboard', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get(route('admin.dashboard'));

    $response->assertForbidden();
});

test('admin role can access admin dashboard', function () {
    $admin = User::factory()->create()->assignRole('admin');

    $response = $this->actingAs($admin)->get(route('admin.dashboard'));

    $response->assertOk();
});

test('editor role can access admin dashboard', function () {
    $editor = User::factory()->create()->assignRole('editor');

    $response = $this->actingAs($editor)->get(route('admin.dashboard'));

    $response->assertOk();
});

test('session times out after configured idle lifetime', function () {
    config(['session.lifetime' => 120]);

    $admin = User::factory()->create()->assignRole('admin');

    // Simulasi sesi yang sudah lama tidak aktif (melewati idle lifetime).
    $this->actingAs($admin)
        ->withSession(['_last_activity' => time() - 121 * 60]);

    $response = $this->get(route('admin.dashboard'));

    $response->assertRedirect(route('admin.login'));
    $this->assertGuest();
});

test('login is throttled after repeated failed attempts', function () {
    $user = User::factory()->create();

    foreach (range(1, 5) as $attempt) {
        $this->post(route('admin.login'), [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);
    }

    // Percobaan ke-6 melewati batas throttle (5 attempts/menit),
    // sehingga ditolak dengan status 429 Too Many Requests.
    $response = $this->post(route('admin.login'), [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $response->assertTooManyRequests();
    $this->assertGuest();
});
