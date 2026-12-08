<?php

use App\Http\Middleware\Admin;
use App\Http\Middleware\EnsureSessionNotExpired;
use App\Http\Middleware\SecurityHeaders;
use App\Http\Middleware\SetLocale;
use App\Support\TrustedProxies;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Sentry\Laravel\Integration;

/**
 * Reverse proxies (Cloudflare, Nginx, a load balancer) terminate TLS before the
 * request reaches PHP, so without this Laravel sees plain HTTP: $request->secure()
 * is false, HSTS is never sent, and "secure" session cookies are never marked.
 * TRUSTED_PROXIES accepts "*" or a comma-separated list of addresses/CIDRs.
 */
$trustedProxies = TrustedProxies::parse(env('TRUSTED_PROXIES'));

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) use ($trustedProxies) {
        $middleware->append(SecurityHeaders::class);
        $middleware->alias([
            'admin' => Admin::class,
            'setlocale' => SetLocale::class,
        ]);
        $middleware->web(append: [
            EnsureSessionNotExpired::class,
        ]);
        $middleware->trustProxies(
            at: $trustedProxies ?: null,
            headers: Request::HEADER_X_FORWARDED_FOR
                | Request::HEADER_X_FORWARDED_HOST
                | Request::HEADER_X_FORWARDED_PORT
                | Request::HEADER_X_FORWARDED_PROTO,
        );
        $middleware->redirectGuestsTo(fn () => route('admin.login'));
        $middleware->redirectUsersTo(fn () => route('admin.dashboard'));
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Forward unhandled exceptions to Sentry when a DSN is configured;
        // without one the SDK stays inert and nothing leaves the server.
        Integration::handles($exceptions);
    })->create();
