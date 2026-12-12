<?php

use Illuminate\Support\Facades\Route;

test('route names are unique so the route cache can be built', function () {
    // `route:cache` throws when two routes share a name ("Another route has
    // already been assigned name [...]"), which makes `php artisan optimize`
    // fail on deploy. Runtime routing hides the problem: the last route wins
    // and both usually point at the same URL.
    $duplicates = collect(Route::getRoutes()->getRoutes())
        ->map(fn ($route) => $route->getName())
        ->filter()
        ->countBy()
        ->filter(fn (int $count) => $count > 1)
        ->keys()
        ->all();

    expect($duplicates)->toBe([]);
});

test('the login form posts to the same URL it is served from', function () {
    // The GET page and the POST handler share /admin/login but must not share
    // a route name (see the test above).
    expect(route('admin.login.attempt', absolute: false))->toBe('/admin/login');
});
