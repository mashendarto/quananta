<?php

use App\Models\User;
use App\Support\Totp;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Testing\TestResponse;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    Role::findOrCreate('admin', 'web');
});

/**
 * A confirmed 2FA user with a known password, so the login POST can reach the
 * challenge step. Name is unique across the Pest suite.
 */
function rateLimitTwoFactorUser(): User
{
    return User::factory()->create([
        'password' => Hash::make('correct-horse-battery-staple-2fa'),
        'two_factor_secret' => Totp::generateSecret(),
        'two_factor_confirmed_at' => now(),
    ])->assignRole('admin');
}

function loginToTwoFactorChallenge(User $user): void
{
    test()->post(route('admin.login'), [
        'email' => $user->email,
        'password' => 'correct-horse-battery-staple-2fa',
    ])->assertRedirect(route('admin.two-factor.challenge'));
}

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
        // Charged by LoginThrottle inside the controller instead. The route
        // middleware charges every request, so a correct password would spend
        // quota too; the tests below are the proof that this matters.
        ->and($loginPost?->gatherMiddleware())->not->toContain('throttle:login');
});

test('the two-factor limiter is keyed on the pending account, not the address', function () {
    $request = Request::create('/admin/two-factor-challenge', 'POST');
    $request->setLaravelSession(app('session.store'));

    $anonymous = RateLimiter::limiter('two-factor')($request);

    expect($anonymous)->toBeInstanceOf(Limit::class)
        ->and($anonymous->key)->toBe('2fa-ip:127.0.0.1')
        ->and($anonymous->maxAttempts)->toBe(5);

    // StartSession runs before route middleware, so the limiter can already see
    // the account that is mid-challenge. The rotation test below is the proof
    // that this actually holds at request time.
    $request->session()->put('login.2fa.id', 7);

    expect(RateLimiter::limiter('two-factor')($request)->key)->toBe('2fa-user:7');
});

test('five wrong codes lock the pending account out even when the address rotates', function () {
    $user = rateLimitTwoFactorUser();
    loginToTwoFactorChallenge($user);

    foreach (range(1, 5) as $attempt) {
        $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.'.$attempt]);

        $this->post(route('admin.two-factor.verify'), ['code' => 'ZZZZZ-ZZZZZ'])
            ->assertSessionHasErrors('code');
    }

    // A sixth guess from yet another address must not buy a fresh bucket.
    $this->withServerVariables(['REMOTE_ADDR' => '198.51.100.9']);
    $this->post(route('admin.two-factor.verify'), ['code' => 'ZZZZZ-ZZZZZ'])
        ->assertTooManyRequests();

    $this->assertGuest();
});

test('the two-factor bucket is per account, so a second pending account still has attempts', function () {
    $first = rateLimitTwoFactorUser();
    $second = rateLimitTwoFactorUser();

    loginToTwoFactorChallenge($first);

    foreach (range(1, 5) as $attempt) {
        $this->post(route('admin.two-factor.verify'), ['code' => 'ZZZZZ-ZZZZZ'])
            ->assertSessionHasErrors('code');
    }

    $this->post(route('admin.two-factor.verify'), ['code' => 'ZZZZZ-ZZZZZ'])
        ->assertTooManyRequests();

    // Logging in as someone else replaces the pending account, which is a
    // different bucket entirely.
    loginToTwoFactorChallenge($second);

    $this->post(route('admin.two-factor.verify'), ['code' => 'ZZZZZ-ZZZZZ'])
        ->assertSessionHasErrors('code');
});

test('a request without a pending challenge is limited per address', function () {
    // No login.2fa.id in the session: the key falls back to the address.
    foreach (range(1, 5) as $attempt) {
        $this->post(route('admin.two-factor.verify'), ['code' => 'ZZZZZ-ZZZZZ'])
            ->assertSessionHasErrors('code');
    }

    $this->post(route('admin.two-factor.verify'), ['code' => 'ZZZZZ-ZZZZZ'])
        ->assertTooManyRequests();

    // A different address still has its own budget.
    $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.77']);
    $this->post(route('admin.two-factor.verify'), ['code' => 'ZZZZZ-ZZZZZ'])
        ->assertSessionHasErrors('code');
});

test('the two-factor challenge uses the account-aware limiter', function () {
    $verifyPost = collect(Route::getRoutes()->getRoutes())
        ->first(fn ($route): bool => $route->uri() === 'admin/two-factor-challenge'
            && in_array('POST', $route->methods(), true));

    expect($verifyPost)->not->toBeNull()
        ->and($verifyPost->gatherMiddleware())->toContain('throttle:two-factor');
});

/**
 * A ordinary admin (no 2FA) whose password is known, so a login POST can end in
 * a redirect to the dashboard instead of the challenge screen.
 */
function rateLimitLoginUser(): User
{
    return User::factory()->create([
        'password' => Hash::make('login-throttle-password'),
    ])->assignRole('admin');
}

function attemptLogin(string $email, string $password): TestResponse
{
    return test()->post(route('admin.login'), ['email' => $email, 'password' => $password]);
}

test('only a rejected password spends quota, so a correct login resets the account budget', function () {
    $user = rateLimitLoginUser();

    foreach (range(1, 4) as $attempt) {
        attemptLogin($user->email, 'wrong-password')->assertSessionHasErrors('email');
    }

    attemptLogin($user->email, 'login-throttle-password')
        ->assertRedirect(route('admin.dashboard'));

    $this->post(route('admin.logout'));

    // With the old `throttle:login` middleware this successful login would have
    // been the fifth hit, and the next request would already be 429. Now the
    // account has a full budget again: five failures are allowed, the sixth is
    // throttled.
    foreach (range(1, 5) as $attempt) {
        attemptLogin($user->email, 'wrong-password')->assertSessionHasErrors('email');
    }

    attemptLogin($user->email, 'wrong-password')->assertTooManyRequests();
});

test('five rejected passwords lock the account even for the correct password', function () {
    $user = rateLimitLoginUser();

    foreach (range(1, 5) as $attempt) {
        attemptLogin($user->email, 'wrong-password')->assertSessionHasErrors('email');
    }

    // Accepted trade-off, not a bug. OWASP ASVS 2.2.1 requires per-account
    // lockout, and a lockout that lets the correct password through is not a
    // lockout. The operator path out is `admin:unlock-login`.
    attemptLogin($user->email, 'login-throttle-password')->assertTooManyRequests();

    $this->assertGuest();
});

test('admin:unlock-login clears the account lockout', function () {
    $user = rateLimitLoginUser();

    foreach (range(1, 5) as $attempt) {
        attemptLogin($user->email, 'wrong-password')->assertSessionHasErrors('email');
    }

    attemptLogin($user->email, 'login-throttle-password')->assertTooManyRequests();

    $this->artisan('admin:unlock-login', ['email' => $user->email])
        ->expectsOutputToContain('Cleared 1 login throttle bucket')
        ->assertSuccessful();

    attemptLogin($user->email, 'login-throttle-password')
        ->assertRedirect(route('admin.dashboard'));
});

test('admin:unlock-login says so instead of pretending to have cleared nothing', function () {
    $user = rateLimitLoginUser();

    $this->artisan('admin:unlock-login', ['email' => $user->email])
        ->expectsOutputToContain('No login throttle bucket was active')
        ->assertSuccessful();
});

test('admin:unlock-login also clears a pending two-factor lockout', function () {
    $user = rateLimitTwoFactorUser();
    loginToTwoFactorChallenge($user);

    foreach (range(1, 5) as $attempt) {
        $this->post(route('admin.two-factor.verify'), ['code' => 'ZZZZZ-ZZZZZ'])
            ->assertSessionHasErrors('code');
    }

    $this->post(route('admin.two-factor.verify'), ['code' => 'ZZZZZ-ZZZZZ'])
        ->assertTooManyRequests();

    // The email bucket has no hits; only the account's 2FA bucket does.
    $this->artisan('admin:unlock-login', ['email' => $user->email])
        ->expectsOutputToContain('Cleared 1 login throttle bucket')
        ->assertSuccessful();

    $this->post(route('admin.two-factor.verify'), ['code' => 'ZZZZZ-ZZZZZ'])
        ->assertSessionHasErrors('code');
});

test('the manual buckets are the exact keys ThrottleRequests would read', function () {
    $user = rateLimitLoginUser();

    attemptLogin($user->email, 'wrong-password')->assertSessionHasErrors('email');

    // ThrottleRequests hashes a named limiter key as md5($name.$key). If that
    // ever drifts, the controller would write to a bucket the middleware never
    // reads (or the reverse) and the limiter would silently stop working.
    expect(RateLimiter::attempts(md5('login'.'email:'.strtolower($user->email))))->toBe(1)
        ->and(RateLimiter::attempts(md5('login'.'ip:127.0.0.1')))->toBe(1);
});
