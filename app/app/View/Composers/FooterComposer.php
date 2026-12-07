<?php

namespace App\View\Composers;

use App\Models\Service;
use App\Support\ContentCache;
use Illuminate\View\View;

/**
 * Supplies the footer service links once per request.
 *
 * The footer is included on every public page, so querying inside the Blade
 * template duplicated work the controller had already done. Controllers that
 * load services pass a `footerServices` collection; everything else reads the
 * shared cached `services` entry, so the footer costs no database query on a
 * warm cache and shares its entry with the listings instead of keeping a
 * separate copy that could drift.
 */
class FooterComposer
{
    public function __construct(private readonly ContentCache $cache) {}

    public function compose(View $view): void
    {
        if ($view->getData()['footerServices'] ?? null) {
            return;
        }

        $view->with('footerServices', $this->cache->remember('services', static fn () => Service::query()
            ->published()
            ->ordered()
            ->get())->take(3));
    }
}
