<?php

namespace App\View\Composers;

use App\Models\Service;
use App\Support\ContactSettings;
use App\Support\ContentCache;
use Illuminate\View\View;

/**
 * Supplies the footer service links and contact details once per request.
 *
 * The footer is included on every public page, so querying inside the Blade
 * template duplicated work the controller had already done. Controllers that
 * load services pass a `footerServices` collection; everything else reads the
 * shared cached `services` entry, so the footer costs no database query on a
 * warm cache and shares its entry with the listings instead of keeping a
 * separate copy that could drift.
 *
 * The email, phone, and address come from the Kontak screen (ContactSettings)
 * for the same reason: the page and the footer must never show two different
 * addresses after an admin edit.
 */
class FooterComposer
{
    public function __construct(private readonly ContentCache $cache) {}

    public function compose(View $view): void
    {
        if (! ($view->getData()['footerServices'] ?? null)) {
            $view->with('footerServices', $this->cache->remember('services', static fn () => Service::query()
                ->published()
                ->ordered()
                ->get()));
        }

        if (! ($view->getData()['footerContact'] ?? null)) {
            $view->with('footerContact', $this->cache->remember(
                'contact-info',
                static fn () => ContactSettings::forLocale(),
            ));
        }
    }
}
