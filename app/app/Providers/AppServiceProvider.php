<?php

namespace App\Providers;

use App\View\Composers\FooterComposer;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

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
        // Footer service links are shared from a composer instead of a query
        // inside the Blade template (one query per request, not per render).
        View::composer('partials.footer', FooterComposer::class);

        // Custom validation rule for published_at and responded_at dates
        Validator::extend('before_or_now', function ($attribute, $value, $parameters, $validator) {
            return strtotime($value) <= strtotime('now');
        });

        Validator::replacer('before_or_now', function ($message, $attribute, $rule, $parameters) {
            return str_replace(':attribute', $attribute, 'Tanggal :attribute tidak boleh di masa depan.');
        });
    }
}
