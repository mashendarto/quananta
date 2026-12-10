<?php

namespace App\Support;

use Closure;

/**
 * Caches public page *data* (query results), never rendered HTML.
 *
 * Why data and not HTML: every response carries a per-request CSP nonce, a
 * CSRF token and session state, so caching HTML would leak or break them.
 * Eloquent models, on the other hand, are locale-agnostic — Spatie Translatable
 * resolves translations on attribute access — so the same collection can serve
 * both locales.
 *
 * The key still includes the locale. Some cached values are already resolved
 * into strings at cache time (tag and category lists use pluck, which applies
 * the active locale), so a locale-agnostic key would hand Indonesian labels to
 * English visitors.
 *
 * Invalidation uses a single global version counter bumped by ContentCacheObserver
 * on any content or media change. One edit affects several pages (home, the
 * listings, the footer, related blocks), so a coarse counter is simpler and
 * cannot miss a key the way per-resource counters can. The site is small enough
 * that the lost granularity costs nothing; the TTL is only a safety net.
 */
class ContentCache
{
    /**
     * Safety-net lifetime. Content edits invalidate immediately via the version
     * counter, so this only matters if a bump is ever missed.
     */
    public const TTL_SECONDS = 900;

    private const VERSION_KEY = 'content:version';

    public function version(): int
    {
        return (int) cache()->get(self::VERSION_KEY, 1);
    }

    /**
     * Invalidate every cached public fragment.
     */
    public function bump(): void
    {
        // forever(), not put(): an expiring version key would reset the counter
        // and resurrect fragments written under an older version.
        cache()->forever(self::VERSION_KEY, $this->version() + 1);
    }

    /**
     * @template TValue
     *
     * @param  Closure(): TValue  $callback
     * @return TValue
     */
    public function remember(string $name, Closure $callback, ?string $locale = null): mixed
    {
        $locale ??= app()->getLocale();

        $key = sprintf('content:%s:v%d:%s', $locale, $this->version(), $name);

        return cache()->remember($key, self::TTL_SECONDS, $callback);
    }
}
