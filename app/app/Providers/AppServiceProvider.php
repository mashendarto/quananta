<?php

namespace App\Providers;

use App\Models\BlogPost;
use App\Models\CaseStudy;
use App\Models\Page;
use App\Models\Service;
use App\Models\TeamMember;
use App\Observers\ContentCacheObserver;
use App\View\Composers\FooterComposer;
use App\View\Composers\HeaderComposer;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Events\DiagnosingHealth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureRateLimiting();

        // `/up` returns 200 only when the app also reaches its database. A
        // container that boots but cannot query is not healthy enough to
        // receive traffic, and an uptime monitor should see that difference.
        Event::listen(DiagnosingHealth::class, function () {
            DB::connection()->getPdo();
        });

        // Footer service links are shared from a composer instead of a query
        // inside the Blade template (one query per request, not per render).
        View::composer(['partials.footer', 'partials.mobile-menu'], FooterComposer::class);

        // The header dropdown and the mobile dialog list the same services; the
        // composer reuses the controller's collection or the footer's cache entry.
        View::composer(['partials.header', 'partials.mobile-menu'], HeaderComposer::class);

        // Any content or media change invalidates the cached public fragments.
        foreach ([Service::class, CaseStudy::class, BlogPost::class, TeamMember::class, Page::class, Media::class] as $model) {
            $model::observe(ContentCacheObserver::class);
        }

        // Custom validation rule for published_at and responded_at dates
        Validator::extend('before_or_now', function ($attribute, $value, $parameters, $validator) {
            return strtotime($value) <= strtotime('now');
        });

        Validator::replacer('before_or_now', function ($message, $attribute, $rule, $parameters) {
            return str_replace(':attribute', $attribute, 'Tanggal :attribute tidak boleh di masa depan.');
        });
    }

    /**
     * Named rate limiters.
     *
     * `public` is a blunt instrument against scraping and floods: generous
     * enough that a shared office NAT or a crawler never trips it, strict
     * enough that a single host cannot enumerate the site at will.
     *
     * `login` has two buckets. The per-IP one stops one host from hammering
     * the form. The per-email one is the one that matters: keyed by email
     * alone, it survives a botnet rotating addresses, which is the only way a
     * password guess at one account stays cheap. The trade-off is a deliberate
     * one — an attacker can lock a known email out for a minute at a time, and
     * a one-minute lockout is cheaper than a guessed password.
     *
     * `two-factor` is keyed on the account that is mid-challenge, not on the
     * address. Once a password has leaked, the 6-digit code is the only thing
     * left; 1,000 rotating addresses at 5 guesses each would otherwise get
     * roughly a 0.75% chance per 30-second window and break through within
     * hours. Keying on `login.2fa.id` makes address rotation buy nothing.
     * `StartSession` runs before route middleware (middleware priority), so the
     * session is already readable here — the rotation test proves it rather
     * than trusting it.
     */
    protected function configureRateLimiting(): void
    {
        RateLimiter::for('public', fn (Request $request) => Limit::perMinute(300)->by($request->ip()));

        RateLimiter::for('login', fn (Request $request) => [
            Limit::perMinute(20)->by('ip:'.$request->ip()),
            Limit::perMinute(5)->by('email:'.Str::lower((string) $request->input('email'))),
        ]);

        RateLimiter::for('two-factor', function (Request $request) {
            $userId = $request->session()->get('login.2fa.id');

            // No pending challenge means there is no account to key on; fall
            // back to the address so the endpoint is still bounded.
            return Limit::perMinute(5)->by($userId ? '2fa-user:'.$userId : '2fa-ip:'.$request->ip());
        });
    }
}
