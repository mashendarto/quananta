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
    <!-- Mobile menu overlay -->
    <div x-show="mobileMenuOpen" class="fixed inset-0 z-40 bg-black/50 lg:hidden" @click="mobileMenuOpen = false"></div>

    <div class="flex flex-col min-h-full">
        <!-- Header -->
        <header class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-24">
                    <!-- Logo -->
                    <a href="{{ localized_route('home') }}" class="flex items-center py-2">
                        <img src="{{ asset('images/logo-primary.svg') }}" alt="{{ config('app.name') }}" class="h-16 w-auto max-h-16">
                    </a>

                    <!-- Desktop Navigation -->
                    <nav class="hidden md:flex md:items-center md:space-x-8">
                        <a href="{{ localized_route('home') }}" class="text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">{{ __('site.nav.home') }}</a>
                        <a href="{{ localized_route('about') }}" class="text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">{{ __('site.nav.about') }}</a>
                        <a href="{{ localized_route('services') }}" class="text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">{{ __('site.nav.services') }}</a>
                        <a href="{{ localized_route('team') }}" class="text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">{{ __('site.nav.team') }}</a>
                        <a href="{{ localized_route('case-studies') }}" class="text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">{{ __('site.nav.case-studies') }}</a>
                        <a href="{{ localized_route('blog') }}" class="text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">{{ __('site.nav.blog') }}</a>
                        <a href="{{ localized_route('contact') }}" class="text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">{{ __('site.nav.contact') }}</a>
                    </nav>

                    <!-- Language Switcher -->
                    <div class="flex items-center space-x-4">
                        <x-public.language-switcher />

                        <!-- Mobile menu button -->
                        <button @click="mobileMenuOpen = true" class="md:hidden text-gray-700 dark:text-gray-300 hover:text-gray-900 dark:hover:text-gray-100 focus:outline-none" aria-label="Open main menu">
                            <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Mobile Navigation -->
            <div x-show="mobileMenuOpen" x-transition class="lg:hidden bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700">
                <nav class="px-2 pt-2 pb-3 space-y-1">
                    <a href="{{ localized_route('home') }}" class="block px-3 py-2 text-base text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400">{{ __('site.nav.home') }}</a>
                    <a href="{{ localized_route('about') }}" class="block px-3 py-2 text-base text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400">{{ __('site.nav.about') }}</a>
                    <a href="{{ localized_route('services') }}" class="block px-3 py-2 text-base text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400">{{ __('site.nav.services') }}</a>
                    <a href="{{ localized_route('team') }}" class="block px-3 py-2 text-base text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400">{{ __('site.nav.team') }}</a>
                    <a href="{{ localized_route('case-studies') }}" class="block px-3 py-2 text-base text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400">{{ __('site.nav.case-studies') }}</a>
                    <a href="{{ localized_route('blog') }}" class="block px-3 py-2 text-base text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400">{{ __('site.nav.blog') }}</a>
                    <a href="{{ localized_route('contact') }}" class="block px-3 py-2 text-base text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400">{{ __('site.nav.contact') }}</a>
                </nav>
            </div>
        </header>

        <!-- Main Content -->
        <main class="flex-grow">
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="bg-gray-100 dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Quananta</h3>
                        <p class="text-gray-600 dark:text-gray-400 text-sm">
                            Financial consulting solutions for modern businesses.
                        </p>
                    </div>
                    <div>
                        <h4 class="font-medium text-gray-900 dark:text-gray-100 mb-4">Layanan</h4>
                        <ul class="space-y-2 text-sm">
                            <li><a href="{{ localized_route('services') }}" class="text-gray-600 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400">Financial Planning</a></li>
                            <li><a href="{{ localized_route('services') }}" class="text-gray-600 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400">Investment Advisory</a></li>
                            <li><a href="{{ localized_route('services') }}" class="text-gray-600 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400">Risk Management</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-medium text-gray-900 dark:text-gray-100 mb-4">Perusahaan</h4>
                        <ul class="space-y-2 text-sm">
                            <li><a href="{{ localized_route('about') }}" class="text-gray-600 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400">Tentang Kami</a></li>
                            <li><a href="{{ localized_route('team') }}" class="text-gray-600 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400">Tim Kami</a></li>
                            <li><a href="{{ localized_route('case-studies') }}" class="text-gray-600 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400">Studi Kasus</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-medium text-gray-900 dark:text-gray-100 mb-4">Kontak</h4>
                        <ul class="space-y-2 text-sm text-gray-600 dark:text-gray-400">
                            <li>Email: info@quananta.com</li>
                            <li>Phone: +62 21 1234 5678</li>
                        </ul>
                    </div>
                </div>
                <div class="mt-8 border-t border-gray-200 dark:border-gray-700 pt-6 text-center text-sm text-gray-600 dark:text-gray-400">
                    &copy; {{ date('Y') }} {{ config('app.name', 'Quananta') }}. Hak cipta dilindungi.
                </div>
            </div>
        </footer>
    </div>

    @stack('scripts')
</body>
</html>