{{-- Public header — approved chrome v1 (desktop inline nav, tablet/mobile menu) --}}
<header class="sticky top-0 z-50 h-16 border-b border-line bg-ivory transition-colors duration-200 dark:border-footer-line dark:bg-night md:h-[72px] lg:h-[88px]"
        :inert="$store.chrome.mobileOpen"
        :aria-hidden="$store.chrome.mobileOpen ? 'true' : 'false'">
    <div class="mx-auto flex h-full w-full max-w-[1280px] items-center justify-between gap-5 px-5 md:px-6 lg:gap-8 lg:px-12">

        <div class="flex min-w-0 items-center gap-7 lg:gap-14">
            {{-- Brand lockup: the approved Quananta logo, not a typed wordmark.
                 One file: the public site has no dark-mode switch, and a hidden
                 second <img> would still download ~13 kB on every page. --}}
            <a href="{{ localized_route('home') }}"
               aria-label="{{ config('site.brand_name', 'Quananta') }} — {{ __('site.nav.home') }}"
               class="shrink-0 inline-flex items-center">
                <img src="{{ asset('images/logo-primary.svg') }}"
                     alt=""
                     width="1248" height="832"
                     class="h-10 w-auto md:h-12 lg:h-16">
            </a>

            @include('partials.navigation')
        </div>

        <div class="flex shrink-0 items-center gap-5">
            {{-- Tablet keeps the locale switch; the phone moves it into the dialog. --}}
            <div class="hidden md:block">
                <x-public.language-switcher variant="header" />
            </div>

            <span class="hidden h-6 w-px bg-line dark:bg-footer-line lg:block" aria-hidden="true"></span>

            <a href="{{ localized_route('contact') }}"
               class="hidden h-11 items-center justify-center rounded-[2px] bg-ink px-6 text-[15px] font-semibold leading-none text-ivory transition-colors hover:bg-ink-soft dark:bg-ivory dark:text-ink dark:hover:bg-ivory-deep lg:inline-flex">
                {{ __('site.cta.contact_us') }}
            </a>

            <button type="button"
                    x-on:click="$store.chrome.toggleMobile()"
                    :aria-expanded="$store.chrome.mobileOpen.toString()"
                    aria-controls="mobile-navigation"
                    aria-label="{{ __('site.a11y.open_menu') }}"
                    class="inline-flex h-11 w-11 items-center justify-center rounded-[2px] text-ink dark:text-slate-100 lg:hidden">
                <span class="flex flex-col gap-1.5" aria-hidden="true">
                    <span class="h-0.5 w-5 bg-current"></span>
                    <span class="h-0.5 w-5 bg-current"></span>
                </span>
            </button>
        </div>
    </div>
</header>