{{-- Header partial — Public Layout (Task 2.1) --}}
@php
$navItems = [
    ['route' => 'home', 'label_id' => 'site.nav.home', 'aria_label' => 'Home'],
    ['route' => 'about', 'label_id' => 'site.nav.about', 'aria_label' => 'About'],
    ['route' => 'services', 'label_id' => 'site.nav.services', 'aria_label' => 'Services'],
    ['route' => 'team', 'label_id' => 'site.nav.team', 'aria_label' => 'Team'],
    ['route' => 'case-studies', 'label_id' => 'site.nav.case-studies', 'aria_label' => 'Case Studies'],
    ['route' => 'blog', 'label_id' => 'site.nav.blog', 'aria_label' => 'Blog'],
    ['route' => 'contact', 'label_id' => 'site.nav.contact', 'aria_label' => 'Contact'],
];
@endphp

<header class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 sticky top-0 z-50 transition-colors duration-200" x-data="{ mobileMenuOpen: false, darkMode: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-24">

            <!-- Logo -->
            <a href="{{ localized_route('home') }}" class="flex items-center py-2 focus:outline-none focus:ring-2 focus:ring-accent rounded-lg">
                <img src="{{ asset('images/logo-primary.svg') }}" alt="{{ config('app.name') }}" class="h-16 w-auto max-h-16">
            </a>

            <!-- Desktop Navigation -->
            @include('partials.navigation')

            <!-- Language Switcher -->
            <div class="flex items-center space-x-4">
                <x-public.language-switcher />
            </div>

            <!-- Mobile menu button -->
            <button @click="mobileMenuOpen = true" class="md:hidden text-gray-700 dark:text-gray-300 hover:text-gray-900 dark:hover:text-gray-100 focus:outline-none focus:ring-2 focus:ring-accent rounded-lg" aria-label="Open main menu" :aria-expanded="mobileMenuOpen.toString()">
                <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>
    </div>

    <!-- Mobile Navigation -->
    <div x-show="mobileMenuOpen" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-2" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2" class="md:hidden fixed inset-x-0 top-0 left-0 right-0 bg-white dark:bg-gray-800 z-40 border-y border-gray-200 dark:border-gray-700 max-h-screen overflow-y-auto x-cloak">
        <nav class="px-2 pt-2 pb-3 space-y-1" aria-label="Mobile navigation">
            @foreach($navItems as $item)
                <a href="{{ localized_route($item['route']) }}" class="block px-3 py-2 text-base text-gray-700 dark:text-gray-300 hover:text-primary dark:hover:text-primary-400 rounded-md hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                    {{ __($item['label_id']) }}
                </a>
            @endforeach
        </nav>
    </div>
</header>
