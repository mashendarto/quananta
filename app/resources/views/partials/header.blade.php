{{-- Header partial — Public Layout (Task 2.1) --}}
@php
// `match` is a route-name pattern, not a route name: a detail page
// (blog.show, services.show, case-studies.show) still belongs to its listing in
// the navigation, so the current-page marker has to follow the parent.
$navItems = [
    ['route' => 'home', 'label_id' => 'site.nav.home', 'match' => 'home'],
    ['route' => 'about', 'label_id' => 'site.nav.about', 'match' => 'about'],
    ['route' => 'services', 'label_id' => 'site.nav.services', 'match' => 'services*'],
    ['route' => 'team', 'label_id' => 'site.nav.team', 'match' => 'team'],
    ['route' => 'case-studies', 'label_id' => 'site.nav.case-studies', 'match' => 'case-studies*'],
    ['route' => 'blog', 'label_id' => 'site.nav.blog', 'match' => 'blog*'],
    ['route' => 'contact', 'label_id' => 'site.nav.contact', 'match' => 'contact*'],
];
@endphp

<header class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 sticky top-0 z-50 transition-colors duration-200"
        x-data="{ mobileMenuOpen: false }"
        @keydown.escape.window="if (mobileMenuOpen) { mobileMenuOpen = false; $refs.menuToggle.focus() }"
        @click.outside="mobileMenuOpen = false"
        @resize.window="if (window.matchMedia('(min-width: 64rem)').matches) mobileMenuOpen = false">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center gap-2 h-20 lg:h-24">

            <!-- Logo -->
            <a href="{{ localized_route('home') }}" class="flex min-w-0 items-center py-2 rounded-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-800 dark:focus-visible:ring-accent">
                <img src="{{ asset('images/logo-primary.svg') }}" alt="{{ config('app.name') }}"
                     width="1842" height="894" decoding="async" class="h-12 lg:h-16 w-auto max-h-12 lg:max-h-16">
            </a>

            <!-- Desktop Navigation -->
            @include('partials.navigation')

            <!-- Language switcher and mobile menu button -->
            <div class="flex shrink-0 items-center gap-2 sm:gap-4">
                <x-public.language-switcher />

                <button type="button" x-ref="menuToggle"
                        @click="mobileMenuOpen = !mobileMenuOpen"
                        class="inline-flex h-11 w-11 shrink-0 items-center justify-center lg:hidden text-gray-700 dark:text-gray-300 hover:text-gray-900 dark:hover:text-gray-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-800 dark:focus-visible:ring-accent rounded-lg"
                        aria-label="{{ __('site.nav.menu') }}" aria-controls="mobile-navigation"
                        aria-expanded="false" :aria-expanded="mobileMenuOpen.toString()">
                    <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              :d="mobileMenuOpen ? 'M6 6l12 12M6 18L18 6' : 'M4 6h16M4 12h16M4 18h16'"
                              d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Navigation -->
    <div id="mobile-navigation" x-cloak x-show="mobileMenuOpen" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2" class="lg:hidden absolute inset-x-0 top-full bg-white dark:bg-gray-800 z-40 border-b border-gray-200 dark:border-gray-700 max-h-[calc(100dvh-5rem)] overflow-y-auto">
        {{-- Two navigation landmarks with the same name make "navigate to
             navigation" ambiguous in a screen reader's landmark list. --}}
        <nav class="px-2 pt-2 pb-3 space-y-1" aria-label="{{ __('site.a11y.main_navigation_mobile') }}">
            @foreach($navItems as $item)
                @php($isCurrent = request()->routeIs($item['match']))
                <a href="{{ localized_route($item['route']) }}"
                   @if($isCurrent) aria-current="page" @endif
                   class="block rounded-md px-3 py-2 text-base transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-800 dark:focus-visible:ring-accent
                          {{ $isCurrent
                              ? 'bg-slate-100 font-semibold text-primary dark:bg-slate-700 dark:text-primary-400'
                              : 'text-gray-700 hover:bg-slate-50 hover:text-primary dark:text-gray-300 dark:hover:bg-slate-700 dark:hover:text-primary-400' }}">
                    {{ __($item['label_id']) }}
                </a>
            @endforeach
        </nav>
    </div>
</header>
