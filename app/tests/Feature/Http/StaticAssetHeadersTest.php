<?php

/**
 * Static asset security headers (Task 3.4, residual risk A).
 *
 * These are CONFIG tests, not runtime tests. Files under public/ and
 * public/storage/ are served by Apache or Nginx directly and never pass through
 * the PHP SecurityHeaders middleware, so the only thing the Laravel suite can
 * guard is the web-server configuration itself. Proving the headers are really
 * sent needs a real Apache/Nginx host: `php artisan serve` ignores .htaccess
 * and therefore proves nothing.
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

test('nginx sends nosniff in every static location', function () {
    $blocks = staticAssetNginxBlocks();

    foreach (['/build/', '/fonts/', '/images/', '/storage/'] as $location) {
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
