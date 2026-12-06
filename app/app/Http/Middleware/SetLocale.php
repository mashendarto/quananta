<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Mengatur locale aplikasi untuk route publik.
 *
 * - Grup ID (tanpa prefix): dipakai tanpa parameter → locale bawaan (id).
 * - Grup EN: dipakai dengan parameter `setlocale:en`.
 * - Grup dengan parameter {locale} di URL: locale dibaca dari route param.
 * Locale tidak didukung → 404.
 */
class SetLocale
{
    public function handle(Request $request, Closure $next, ?string $locale = null): Response
    {
        $locale ??= $request->route('locale') ?? default_locale();

        if (! in_array($locale, supported_locales(), true)) {
            abort(404);
        }

        app()->setLocale($locale);

        return $next($request);
    }
}
