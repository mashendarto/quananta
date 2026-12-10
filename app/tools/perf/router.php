<?php

/**
 * Router for the PHP built-in server used by the Lighthouse harness.
 *
 * `php -S` serves files without compression, so auditing it directly measures
 * ~2.7x the bytes a production server would send (74 kB of CSS instead of the
 * 12.5 kB it gzips to). That inflation lands almost entirely on FCP/LCP, which
 * would make the budgets meaningless.
 *
 * This router gzips the same asset types a production Nginx config compresses
 * (and leaves woff2 alone, since it is already compressed), then hands dynamic
 * requests to Laravel unchanged.
 *
 * It is a measurement fixture, not application code: it is never used to serve
 * real traffic.
 */
$root = dirname(__DIR__, 2).'/public';
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

$acceptsGzip = str_contains($_SERVER['HTTP_ACCEPT_ENCODING'] ?? '', 'gzip');

// mime_content_type() reports text/plain for .css on some builds, and with
// nosniff set by SecurityHeaders a text/plain stylesheet would be refused.
$types = [
    'css' => 'text/css; charset=UTF-8',
    'js' => 'application/javascript; charset=UTF-8',
    'mjs' => 'application/javascript; charset=UTF-8',
    'json' => 'application/json',
    'svg' => 'image/svg+xml',
    'woff2' => 'font/woff2',
    'ico' => 'image/x-icon',
    'txt' => 'text/plain; charset=UTF-8',
    'xml' => 'application/xml',
    'webp' => 'image/webp',
    'png' => 'image/png',
    'jpg' => 'image/jpeg',
    'jpeg' => 'image/jpeg',
    'avif' => 'image/avif',
];

// No traversal, and never intercept a directory request (Laravel handles those).
if (! str_contains($path, '..') && $path !== '/' && is_file($root.$path)) {
    $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
    $body = (string) file_get_contents($root.$path);

    header('Content-Type: '.($types[$extension] ?? mime_content_type($root.$path) ?: 'application/octet-stream'));
    header('Cache-Control: public, max-age=600');

    // woff2/avif/webp/png are already compressed; re-encoding them wastes CPU
    // and can grow the payload.
    $compressible = in_array($extension, ['css', 'js', 'mjs', 'svg', 'json', 'html', 'txt', 'xml', 'ico'], true);

    if ($compressible && $acceptsGzip) {
        header('Content-Encoding: gzip');
        header('Vary: Accept-Encoding');
        $body = gzencode($body, 6);
    }

    header('Content-Length: '.strlen($body));
    echo $body;

    return true;
}

// Dynamic requests: hand straight to Laravel. Compression is handled by
// zlib.output_compression (set on the php -S command line); touching the output
// buffer here breaks Symfony's own ob_end_flush() and produces a "headers
// already sent" fatal at shutdown.
require $root.'/index.php';

return true;
