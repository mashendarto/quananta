<?php

namespace App\View\Composers;

use App\Models\Service;
use App\Support\ContentCache;
use Illuminate\View\View;

/**
 * Supplies the service links used by the desktop/mobile navigation.
 *
 * The header appears on every page, so it must not add a query of its own when
 * the controller already loaded services. It reuses `navServices` (the
 * unfiltered list passed by the services listing), then `services` when the
 * page loaded the full set, and only falls back to the shared cache for pages
 * that never touch services. The footer reads the same cache entry, so this is
 * still one query per request at most.
 */
class HeaderComposer
{
    public function __construct(private readonly ContentCache $cache) {}

    public function compose(View $view): void
    {
        $data = $view->getData();
        $services = $data['navServices'] ?? $data['services'] ?? null;

        if (! $services) {
            $services = $this->cache->remember('services', static fn () => Service::query()
                ->published()
                ->ordered()
                ->get());
        }

        $view->with('navServices', $services->take(6));
    }
}
