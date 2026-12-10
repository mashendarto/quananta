<?php

namespace App\View\Composers;

use App\Models\Service;
use App\Support\ContentCache;
use App\Support\MainMenu;
use Illuminate\View\View;

/**
 * Supplies the service links and menu tree used by the desktop/mobile navigation.
 *
 * The header appears on every page, so it must not add a query of its own when
 * the controller already loaded services. It reuses `navServices` (the
 * unfiltered list passed by the services listing), then `services` when the
 * page loaded the full set, and only falls back to the shared cache for pages
 * that never touch services. The footer reads the same cache entry, so this is
 * still one query per request at most.
 *
 * The menu structure is cached as the raw stored items, not as rendered links:
 * the active/aria state depends on the current request and must be computed per
 * request, while the structure itself only changes when an admin saves it.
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

        $services = $services->take(6);

        $items = $this->cache->remember('main_menu', static fn () => MainMenu::effective());

        $view->with('navServices', $services)
            ->with('navMenu', MainMenu::forDisplay($items, $services));
    }
}
