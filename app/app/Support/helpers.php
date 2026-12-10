<?php

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Route;

if (! function_exists('supported_locales')) {
    /**
     * Daftar locale yang didukung situs publik.
     *
     * @return list<string>
     */
    function supported_locales(): array
    {
        return config('app.supported_locales', ['id', 'en']);
    }
}

if (! function_exists('default_locale')) {
    /**
     * Locale utama tanpa prefix URL (entri pertama supported_locales).
     *
     * Tidak memakai config('app.locale') karena setLocale() menimpanya
     * saat runtime sehingga tidak lagi menjadi acuan yang stabil.
     */
    function default_locale(): string
    {
        return supported_locales()[0] ?? 'id';
    }
}

if (! function_exists('localized_route')) {
    /**
     * Bangun URL route untuk locale tertentu (default: locale aktif).
     *
     * Route publik terdaftar dua kali: grup ID memakai nama polos
     * (home, about, …), grup EN memakai nama berprefix (en.home, en.about, …).
     *
     * $parameters menerima bentuk apa pun yang diterima route()
     * (array asosiatif, list berisi model, atau model tunggal).
     */
    function localized_route(string $name, mixed $parameters = [], ?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        if ($locale === default_locale()) {
            return route($name, $parameters);
        }

        return route($locale.'.'.$name, $parameters);
    }
}

if (! function_exists('locale_url')) {
    /**
     * URL halaman saat ini pada locale lain — dipakai language switcher.
     * Tanpa route bernama (mis. 404) → kembali ke beranda locale terkait.
     */
    function locale_url(string $locale): string
    {
        $route = request()->route();
        $name = $route?->getName();

        if ($name === null) {
            return localized_route('home', [], $locale);
        }

        // Normalisasi: buang prefix grup EN bila ada.
        $base = str_starts_with($name, 'en.') ? substr($name, 3) : $name;

        $target = $locale === default_locale() ? $base : $locale.'.'.$base;

        if (! Route::has($target)) {
            return localized_route('home', [], $locale);
        }

        $parameters = Arr::except($route->parameters(), 'locale');

        return route($target, $parameters);
    }
}
