<?php

namespace App\View\Composers;

use App\Models\Service;
use Illuminate\View\View;

/**
 * Supplies the footer service links once per request.
 *
 * The footer is included on every public page, so querying inside the Blade
 * template duplicated work the controller had already done. Controllers that
 * load services pass a `footerServices` collection; everything else falls back
 * to a memoized query (once() keeps it to a single hit per request even if the
 * footer is rendered more than once).
 */
class FooterComposer
{
    public function compose(View $view): void
    {
        if ($view->getData()['footerServices'] ?? null) {
            return;
        }

        $view->with('footerServices', once(
            static fn () => Service::query()
                ->published()
                ->ordered()
                ->limit(3)
                ->get()
        ));
    }
}
