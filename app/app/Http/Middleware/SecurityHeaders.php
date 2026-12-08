<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

/**
 * Baseline security headers for every response.
 *
 * Content-Security-Policy uses a per-request nonce for inline scripts
 * (JSON-LD blocks). Alpine.js needs 'unsafe-eval' because it evaluates
 * x-* attribute expressions with the Function constructor.
 */
class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $nonce = base64_encode(random_bytes(16));
        $request->attributes->set('csp_nonce', $nonce);
        View::share('cspNonce', $nonce);

        $response = $next($request);

        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'DENY');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
        $response->headers->set('X-XSS-Protection', '0');
        $response->headers->set('Cross-Origin-Opener-Policy', 'same-origin');
        // Nothing on this site is meant to be embedded or fetched cross-origin,
        // so state that explicitly instead of leaving it to browser defaults.
        $response->headers->set('Cross-Origin-Resource-Policy', 'same-origin');
        $response->headers->set('X-Permitted-Cross-Domain-Policies', 'none');

        if ($request->secure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        $scriptSrc = "'self' 'nonce-{$nonce}' 'unsafe-eval' https://challenges.cloudflare.com";
        $connectSrc = "'self' https://challenges.cloudflare.com";

        // GA4 is only loaded after consent, but the browser needs the origins
        // allowed up front or the (post-consent) loader would be blocked.
        if (filled(config('services.google_analytics.measurement_id'))) {
            $scriptSrc .= ' https://www.googletagmanager.com';
            $connectSrc .= ' https://www.googletagmanager.com'
                .' https://*.google-analytics.com'
                .' https://*.analytics.google.com';
        }

        // Vite dev server serves modules from another origin; allow it locally only.
        if (app()->environment('local')) {
            $scriptSrc .= " http://localhost:5173 http://127.0.0.1:5173 'unsafe-inline'";
        }

        $csp = "default-src 'self'; "
            ."script-src {$scriptSrc}; "
            ."style-src 'self' 'unsafe-inline'; "
            ."font-src 'self'; "
            ."img-src 'self' data: https: blob:; "
            ."frame-src 'self' https://challenges.cloudflare.com https://*.openstreetmap.org; "
            ."connect-src {$connectSrc}; "
            ."base-uri 'self'; "
            ."form-action 'self'; "
            ."object-src 'none'; "
            ."frame-ancestors 'none'";

        $response->headers->set('Content-Security-Policy', $csp);

        return $response;
    }
}
