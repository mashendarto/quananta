{{-- Header partial — Public Layout (Task 2.1) --}}
<header class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 sticky top-0 z-50 transition-colors duration-200" x-data="{ mobileMenuOpen: false, darkMode: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-24">
            
            <!-- Logo -->
            <a href="{{ localized_route('home') }}" class="flex items-center py-2 focus:outline-none focus:ring-2 focus:ring-accent rounded-lg">
                <img src="{{ asset('images/logo-primary.svg') }}" alt="{{ config('app.name') }}" class="h-16 w-auto max-h-16">
            </a>

            <!-- Desktop Navigation -->
            <nav class="hidden md:flex md:items-center md:space-x-8" aria-label="Main navigation">
                <a href="{{ localized_route('home') }}" class="text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 transition-colors duration-150">{{ __('site.nav.home') }}</a>
                <a href="{{ localized_route('about') }}" class="text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 transition-colors duration-150">{{ __('site.nav.about') }}</a>
                <a href="{{ localized_route('services') }}" class="text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 transition-colors duration-150">{{ __('site.nav.services') }}</a>
                <a href="{{ localized_route('team') }}" class="text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 transition-colors duration-150">{{ __('site.nav.team') }}</a>
                <a href="{{ localized_route('case-studies') }}" class="text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 transition-colors duration-150">{{ __('site.nav.case-studies') }}</a>
                <a href="{{ localized_route('blog') }}" class="text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 transition-colors duration-150">{{ __('site.nav.blog') }}</a>
                <a href="{{ localized_route('contact') }}" class="text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 transition-colors duration-150">{{ __('site.nav.contact') }}</a>
            </nav>

            <!-- Language Switcher -->
            <div class="flex items-center space-x-4">
                <x-public.language-switcher />

                <!-- Mobile menu button -->
                <button @click="mobileMenuOpen = true" class="md:hidden text-gray-700 dark:text-gray-300 hover:text-gray-900 dark:hover:text-gray-100 focus:outline-none focus:ring-2 focus:ring-accent rounded-lg" aria-label="Open main menu" aria-expanded="false">
                    <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Navigation -->
    <div x-show="mobileMenuOpen" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2" class="lg:hidden bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700">
        <nav class="px-2 pt-2 pb-3 space-y-1" aria-label="Mobile navigation">
            <a href="{{ localized_route('home') }}" class="block px-3 py-2 text-base text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 rounded-md hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">{{ __('site.nav.home') }}</a>
            <a href="{{ localized_route('about') }}" class="block px-3 py-2 text-base text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 rounded-md hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">{{ __('site.nav.about') }}</a>
            <a href="{{ localized_route('services') }}" class="block px-3 py-2 text-base text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 rounded-md hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">{{ __('site.nav.services') }}</a>
            <a href="{{ localized_route('team') }}" class="block px-3 py-2 text-base text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 rounded-md hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">{{ __('site.nav.team') }}</a>
            <a href="{{ localized_route('case-studies') }}" class="block px-3 py-2 text-base text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 rounded-md hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">{{ __('site.nav.case-studies') }}</a>
            <a href="{{ localized_route('blog') }}" class="block px-3 py-2 text-base text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 rounded-md hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">{{ __('site.nav.blog') }}</a>
            <a href="{{ localized_route('contact') }}" class="block px-3 py-2 text-base text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 rounded-md hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">{{ __('site.nav.contact') }}</a>
        </nav>
    </div>
</header>