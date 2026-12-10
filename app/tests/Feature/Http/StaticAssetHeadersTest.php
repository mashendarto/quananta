<?php

/**
 * Static asset security headers (Task 3.4, residual risk A).
 *
 * These are CONFIG tests, not runtime tests. Files under public/ and
 * public/storage/ are served by Apache or Nginx directly and never pass through
 * the PHP SecurityHeaders middleware, so the Laravel suite can only guard the
 * web-server configuration itself. The runtime proof is
 * deploy/verify-static-headers.sh against a real host: `php artisan serve`
 * ignores .htaccess and therefore proves nothing.
 */
function staticAssetHtaccess(): string
{
    return file_get_contents(public_path('.htaccess'));
}

/**
 * @return array<string, string> location pattern => block body
 */
function staticAssetNginxBlocks(): array
{
    $config = file_get_contents(base_path('deploy/nginx-cache-headers.conf.example'));

    preg_match_all('/^location\s+(?:\^~\s+)?(\S+)\s*\{(.*?)^\}/ms', $config, $matches, PREG_SET_ORDER);

    $blocks = [];
    foreach ($matches as $match) {
        $blocks[$match[1]] = $match[2];
    }

    return $blocks;
}

test('apache sends nosniff for static file extensions', function () {
    expect(staticAssetHtaccess())->toMatch(
        '/<FilesMatch "[^"]*(?:js|css|json|xml|txt|html?|svg|png|jpe?g|webp|gif|ico|avif|woff2|pdf)[^"]*">\s*\n\s*Header always set X-Content-Type-Options "nosniff"/'
    );
});

test('apache sandboxes uploads and scopes the CSP to /storage/', function () {
    $htaccess = staticAssetHtaccess();

    expect($htaccess)->toMatch(
        '/<If "%\{REQUEST_URI\} =~ m#\^\/storage\/#">\s*\n\s*Header always set Content-Security-Policy "default-src \'none\'; sandbox"/'
    );

    // Exactly one CSP directive. It must never leak onto normal pages, where it
    // would intersect with the middleware CSP and blank the whole site.
    expect(substr_count($htaccess, 'Content-Security-Policy'))->toBe(1);
});

test('nginx sends nosniff in every location that serves static files', function () {
    $blocks = staticAssetNginxBlocks();

    // `/` matters: favicon.ico and any stray .txt/.html at the docroot are
    // served there, not by the ^~ locations. Runtime testing caught this gap.
    foreach (['/build/', '/fonts/', '/images/', '/storage/', '/'] as $location) {
        expect($blocks)->toHaveKey($location);
        expect($blocks[$location])->toContain('add_header X-Content-Type-Options "nosniff" always;');
    }
});

test('nginx sandboxes uploads and nowhere else', function () {
    $blocks = staticAssetNginxBlocks();

    expect($blocks['/storage/'])->toContain(
        'add_header Content-Security-Policy "default-src \'none\'; sandbox" always;'
    );

    foreach (['/build/', '/fonts/', '/images/', '/'] as $location) {
        expect($blocks[$location])->not->toContain('Content-Security-Policy');
    }

    // Guard the add_header inheritance trap: a server-level CSP would be sent
    // together with the middleware CSP on every PHP response and the browser
    // intersects both, so default-src 'none' would kill the site.
    $withoutLocations = preg_replace(
        '/^location\s+(?:\^~\s+)?\S+\s*\{.*?^\}/ms',
        '',
        file_get_contents(base_path('deploy/nginx-cache-headers.conf.example'))
    );
    $withoutComments = preg_replace('/^\s*#.*$/m', '', (string) $withoutLocations);

    expect($withoutComments)->not->toContain('Content-Security-Policy');
});

test('apache server-level config carries the same security rules', function () {
    $example = file_get_contents(base_path('deploy/apache-static-headers.conf.example'));

    // LocationMatch (not <Directory>) so the /storage/ symlink target, which
    // lives outside the document root, is covered too.
    expect($example)->toContain('<LocationMatch')
        ->not->toMatch('/^<Directory/m')
        ->toMatch('/<LocationMatch "[^"]*png[^"]*">\s*\n\s*Header always set X-Content-Type-Options "nosniff"/')
        ->toMatch('/<If "%\{REQUEST_URI\} =~ m#\^\/storage\/#">\s*\n\s*Header always set Content-Security-Policy "default-src \'none\'; sandbox"/');

    expect(substr_count($example, 'Content-Security-Policy'))->toBe(1);
});

test('apache server-level config mirrors the .htaccess cache rules', function () {
    preg_match_all('/Header set Cache-Control "([^"]+)"/', staticAssetHtaccess(), $htaccess);
    preg_match_all(
        '/Header set Cache-Control "([^"]+)"/',
        file_get_contents(base_path('deploy/apache-static-headers.conf.example')),
        $serverLevel
    );

    expect($serverLevel[1])->toBe($htaccess[1]);
});

test('the deploy verification script is present and runnable', function () {
    $script = base_path('deploy/verify-static-headers.sh');

    expect(is_file($script))->toBeTrue()
        ->and(is_executable($script))->toBeTrue();

    $source = file_get_contents($script);
    expect($source)->toStartWith('#!/usr/bin/env bash')
        ->toContain('set -euo pipefail')
        ->toContain('X-Content-Type-Options')
        ->toContain('Content-Security-Policy');

    if (function_exists('exec')) {
        exec('bash -n '.escapeshellarg($script), $output, $status);
        expect($status)->toBe(0);
    }
});
