{{-- Master Layout — Public Pages (Task 2.1) --}}
{{-- Header + Footer + Main Content with skip link for accessibility --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="apple-touch-icon" href="{{ asset('images/apple-touch-icon.png') }}">
    <meta name="description" content="@yield('meta_description', __('site.meta.default_description'))">
    <title><?php
        $brandName = config('app.name', 'Quananta');
        $shortBrand = explode(' ', $brandName)[0];
        $metaTitle = trim($__env->yieldContent('meta_title', $brandName));
    ?>{{ $metaTitle }}{{ str_contains($metaTitle, $shortBrand) ? '' : ' — '.$brandName }}</title>

    {{-- Open Graph / Twitter Card for social sharing --}}
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:site_name" content="{{ config('app.name', 'Quananta') }}">
    <meta property="og:locale" content="{{ app()->getLocale() === 'en' ? 'en_US' : 'id_ID' }}">
    @foreach(config('app.supported_locales', ['id', 'en']) as $altLocale)
        @continue($altLocale === app()->getLocale())
        <meta property="og:locale:alternate" content="{{ $altLocale === 'en' ? 'en_US' : 'id_ID' }}">
    @endforeach
    <meta property="og:title" content="@yield('meta_title', config('app.name', 'Quananta'))">
    <meta property="og:description" content="@yield('meta_description', __('site.meta.default_description'))">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="@yield('og_image', url('/images/og-default.png'))">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('meta_title', config('app.name', 'Quananta'))">
    <meta name="twitter:description" content="@yield('meta_description', __('site.meta.default_description'))">
    <meta name="twitter:image" content="@yield('og_image', url('/images/og-default.png'))">

    {{-- Canonical + hreflang alternates for bilingual SEO --}}
    <link rel="canonical" href="{{ url()->current() }}">
    @foreach(config('app.supported_locales', ['id', 'en']) as $ogLocale)
        <link rel="alternate" hreflang="{{ $ogLocale }}" href="{{ locale_url($ogLocale) }}">
    @endforeach
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
    @stack('head')

    <!-- Brand typefaces: Merriweather (headings), Figtree (body) — self-hosted -->
    @include('partials.fonts')
</head>
<body class="h-full bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 antialiased"
      @hasSection('ga_event') data-ga-event-onload="@yield('ga_event')" @endif
      @hasSection('ga_event_params') data-ga-event-params="@yield('ga_event_params')" @endif>

    <!-- Skip to main content link (accessibility) -->
    <a href="#main" class="skip-link">{{ __('site.a11y.skip_to_content') }}</a>

    <div class="flex flex-col min-h-full" x-data
         @keydown.escape.window="$store.chrome.closeAll()"
         @click="if (! $event.target.closest('.nav-item')) $store.chrome.closeMenu()">

        <!-- Header -->
        @include('partials.header')

        <!-- Main Content -->
        <main id="main" class="flex-grow" role="main" tabindex="-1"
              :inert="$store.chrome.mobileOpen">
            @yield('content')
        </main>

        <!-- Footer -->
        @include('partials.footer')

        <!-- Mobile navigation dialog -->
        @include('partials.mobile-menu')

    </div>

    @include('partials.analytics')

    @stack('scripts')
</body>
</html>