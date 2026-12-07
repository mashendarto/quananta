<?php

use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    Role::findOrCreate('admin', 'web');
});

test('the public limiter allows normal browsing but not endless crawling', function () {
    $limit = RateLimiter::limiter('public')(Request::create('/', 'GET'));

    expect($limit)->toBeInstanceOf(Limit::class)
        ->and($limit->maxAttempts)->toBe(300)
        ->and($limit->decaySeconds)->toBe(60);
});

test('the login limiter has an account bucket and an address bucket', function () {
    $limits = RateLimiter::limiter('login')(
        Request::create('/admin/login', 'POST', ['email' => 'Admin@Example.com'])
    );

    expect($limits)->toHaveCount(2);

    $keys = array_map(fn (Limit $limit): string => $limit->key, $limits);

    // The account bucket is keyed by the email alone: rotating source addresses
    // must not buy a fresh set of guesses at the same account.
    expect($keys)->toContain('email:admin@example.com')
        ->and(collect($keys)->contains(fn (string $key): bool => str_starts_with($key, 'ip:')))->toBeTrue();
});

test('repeated failures for one account are throttled even from different addresses', function () {
    $user = User::factory()->create();
    $wrongPassword = 'wrong-password-123';

    foreach (range(1, 5) as $attempt) {
        $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.'.$attempt])
            ->post(route('admin.login'), [
                'email' => $user->email,
                'password' => $wrongPassword,
            ]);
    }

    $this->withServerVariables(['REMOTE_ADDR' => '198.51.100.9'])
        ->post(route('admin.login'), [
            'email' => $user->email,
            'password' => $wrongPassword,
        ])
        ->assertTooManyRequests();

    $this->assertGuest();
});

test('public pages carry the public throttle and the contact form keeps its own', function () {
    $routes = Route::getRoutes();

    // The GET and POST login routes share the name `admin.login`, so the name
    // lookup returns the GET form. The limiter belongs to the POST that accepts
    // credentials, so find that one by method.
    $loginPost = collect($routes->getRoutes())
        ->first(fn ($route): bool => $route->uri() === 'admin/login' && in_array('POST', $route->methods(), true));

    expect($routes->getByName('home')->gatherMiddleware())->toContain('throttle:public')
        ->and($routes->getByName('contact')->gatherMiddleware())->toContain('throttle:public')
        ->and($routes->getByName('contact.store')->gatherMiddleware())->toContain('throttle:3,10')
        ->and($loginPost?->gatherMiddleware())->toContain('throttle:login');
});
