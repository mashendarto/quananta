<?php

use App\Models\User;
use Illuminate\Support\Facades\Gate;

test('telescope is disabled outside local and staging', function () {
    // The test environment is neither local nor staging.
    expect(config('telescope.enabled'))->toBeFalse();

    $this->get('/telescope')->assertNotFound();
});

test('the telescope gate only allows configured emails', function () {
    config(['telescope.allowed_emails' => 'ops@example.test, second@example.test']);

    $allowed = User::factory()->make(['email' => 'ops@example.test']);
    $denied = User::factory()->make(['email' => 'someone@example.test']);

    expect(Gate::forUser($allowed)->allows('viewTelescope'))->toBeTrue()
        ->and(Gate::forUser($denied)->allows('viewTelescope'))->toBeFalse();
});

test('an empty allow list denies everyone', function () {
    config(['telescope.allowed_emails' => '']);

    $user = User::factory()->make(['email' => 'ops@example.test']);

    expect(Gate::forUser($user)->allows('viewTelescope'))->toBeFalse();
});
