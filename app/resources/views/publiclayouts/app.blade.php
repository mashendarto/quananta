{{-- Master Layout — Public Pages (Task 2.1) --}}
{{-- Header + Footer + Main Content with skip link for accessibility --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth" x-data="{ mobileMenuOpen: false, darkMode: false }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('meta_description', 'Financial consulting firm') ">
    <title>@yield('meta_title', config('app.name', 'Quananta'))</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="h-full bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 antialiased">

    <!-- Skip to main content link (accessibility) -->
    <a href="#main" class="skip-link">{{ __('site.footer.rights') === 'All rights reserved.' ? 'Skip to main content' : 'Langsung ke konten utama' }}</a>

    <div class="flex flex-col min-h-full">

        <!-- Header -->
        @include('partials.header')

        <!-- Main Content -->
        <main id="main" class="flex-grow" role="main" tabindex="-1">
            @yield('content')
        </main>

        <!-- Footer -->
        @include('partials.footer')

    </div>

    @stack('scripts')
</body>
</html>