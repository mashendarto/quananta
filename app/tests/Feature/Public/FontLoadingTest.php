<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('public pages load brand fonts from the local origin only', function () {
    $response = $this->get('/')->assertOk();

    $html = $response->getContent();

    // No third-party font origin: the CSP would block it and it costs a DNS+TLS hop.
    expect($html)
        ->not->toContain('fonts.bunny.net')
        ->not->toContain('fonts.googleapis.com')
        ->not->toContain('fonts.gstatic.com');

    // Self-hosted faces are preloaded for the two above-the-fold typefaces.
    expect($html)
        ->toContain('rel="preload"')
        ->toContain('as="font"')
        ->toContain('/fonts/merriweather-latin-400-normal.woff2')
        ->toContain('/fonts/merriweather-latin-700-normal.woff2')
        ->toContain('/fonts/figtree-latin-400-normal.woff2');
});

test('content security policy allows self-hosted fonts and no font CDN', function () {
    $csp = $this->get('/')->headers->get('Content-Security-Policy');

    expect($csp)
        ->toContain("font-src 'self'")
        ->not->toContain('fonts.bunny.net')
        ->not->toContain('fonts.googleapis.com')
        ->not->toContain('fonts.gstatic.com');
});

test('self-hosted font files exist for every declared weight', function (string $file) {
    $path = public_path('fonts/'.$file);

    expect(file_exists($path))->toBeTrue()
        ->and(file_get_contents($path, false, null, 0, 4))->toBe('wOF2');
})->with([
    'figtree 400' => 'figtree-latin-400-normal.woff2',
    'figtree 500' => 'figtree-latin-500-normal.woff2',
    'figtree 600' => 'figtree-latin-600-normal.woff2',
    'figtree 700' => 'figtree-latin-700-normal.woff2',
    'merriweather 400' => 'merriweather-latin-400-normal.woff2',
    'merriweather 700' => 'merriweather-latin-700-normal.woff2',
]);

test('font face declarations are emitted with swap and latin subset', function () {
    $css = file_get_contents(resource_path('css/app.css'));

    expect($css)
        ->toContain("font-family: 'Figtree'")
        ->toContain("font-family: 'Merriweather'")
        ->toContain('font-display: swap')
        ->toContain('font-weight: 700')
        ->toContain('unicode-range:');
});
