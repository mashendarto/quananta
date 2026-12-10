<?php

use App\Models\ContactSubmission;
use App\Models\User;
use App\Support\Totp;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

beforeEach(function () {
    Role::findOrCreate('admin', 'web');
});

test('CSP is set with a per-request nonce and no wildcard default-src', function () {
    $response = $this->get('/');

    $csp = $response->headers->get('Content-Security-Policy');

    expect($csp)
        ->toContain("default-src 'self'")
        ->toContain("object-src 'none'")
        ->toContain("frame-ancestors 'none'")
        ->toContain("form-action 'self'")
        ->toContain('nonce-')
        ->not->toContain('default-src *');

    preg_match("/nonce-([^']+)'/", $csp, $m);
    expect($response->getContent())->toContain('nonce="'.$m[1].'"');
});

test('HSTS is only sent over HTTPS', function () {
    expect($this->get('/')->headers->get('Strict-Transport-Security'))->toBeNull();

    $secure = $this->get('https://localhost/');
    expect($secure->headers->get('Strict-Transport-Security'))->toContain('max-age=31536000');
});

test('nonces differ between requests', function () {
    preg_match("/nonce-([^']+)'/", $this->get('/')->headers->get('Content-Security-Policy'), $a);
    preg_match("/nonce-([^']+)'/", $this->get('/')->headers->get('Content-Security-Policy'), $b);

    expect($a[1])->not->toBe($b[1]);
});

test('script-src requires the nonce outside the local environment', function () {
    // The dev server needs 'unsafe-inline'; production must not. If this ever
    // leaks into the non-local branch, inline script becomes executable and the
    // nonce stops being a boundary.
    $csp = $this->get('/')->headers->get('Content-Security-Policy');

    preg_match('/script-src ([^;]+);/', $csp, $match);

    expect($match[1])
        ->toContain("'nonce-")
        ->not->toContain("'unsafe-inline'")
        ->not->toContain('*');
});

test('two-factor setup requires a valid TOTP code before it activates', function () {
    $user = User::factory()->create(['password' => Hash::make('secret-pass')])->assignRole('admin');

    $this->actingAs($user)->post(route('admin.security.2fa.enable'))->assertRedirect();
    $user->refresh();
    expect($user->two_factor_secret)->not->toBeNull()
        ->and($user->hasTwoFactorEnabled())->toBeFalse();

    $this->actingAs($user)
        ->post(route('admin.security.2fa.confirm'), ['code' => '000000'])
        ->assertSessionHasErrors('code');

    $this->actingAs($user)
        ->post(route('admin.security.2fa.confirm'), ['code' => Totp::now($user->two_factor_secret)])
        ->assertSessionHasNoErrors();

    expect($user->refresh()->hasTwoFactorEnabled())->toBeTrue();
});

test('login is gated by the two-factor challenge when enabled', function () {
    $secret = Totp::generateSecret();
    $user = User::factory()->create([
        'password' => Hash::make('secret-pass'),
        'two_factor_secret' => $secret,
        'two_factor_confirmed_at' => now(),
    ])->assignRole('admin');

    $this->post(route('admin.login'), ['email' => $user->email, 'password' => 'wrong-pass'])
        ->assertSessionHasErrors('email');

    $this->post(route('admin.login'), ['email' => $user->email, 'password' => 'secret-pass'])
        ->assertRedirect(route('admin.two-factor.challenge'));
    expect(auth()->check())->toBeFalse();

    $this->get(route('admin.two-factor.challenge'))->assertOk();

    $this->post(route('admin.two-factor.verify'), ['code' => '123456'])
        ->assertSessionHasErrors('code');
    expect(auth()->check())->toBeFalse();

    $this->post(route('admin.two-factor.verify'), ['code' => Totp::now($secret)])
        ->assertRedirect(route('admin.dashboard'));
    expect(auth()->check())->toBeTrue();
});

test('two-factor can be disabled only with the current password', function () {
    $user = User::factory()->create([
        'password' => Hash::make('secret-pass'),
        'two_factor_secret' => Totp::generateSecret(),
        'two_factor_confirmed_at' => now(),
    ])->assignRole('admin');

    $this->actingAs($user)
        ->post(route('admin.security.2fa.disable'), ['password' => 'nope'])
        ->assertSessionHasErrors('password');
    expect($user->refresh()->hasTwoFactorEnabled())->toBeTrue();

    $this->actingAs($user)
        ->post(route('admin.security.2fa.disable'), ['password' => 'secret-pass'])
        ->assertSessionHasNoErrors();
    expect($user->refresh()->hasTwoFactorEnabled())->toBeFalse();
});

test('contact submissions strip markup from free-text fields', function () {
    $this->post(route('contact.store'), [
        'name' => '<script>alert(1)</script>Budi',
        'email' => 'budi@example.com',
        'message' => '<b>Halo</b> saya butuh pembiayaan proyek minimal sepuluh karakter.',
    ]);

    $submission = ContactSubmission::query()->latest('id')->first();

    expect($submission)->not->toBeNull()
        ->and($submission->name)->toBe('alert(1)Budi')
        ->and($submission->message)->toContain('Halo saya butuh pembiayaan');
});
