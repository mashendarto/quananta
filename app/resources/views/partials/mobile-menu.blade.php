{{-- Full-screen mobile navigation dialog — chrome v1 block C --}}
<div id="mobile-navigation"
     x-cloak
     x-show="$store.chrome.mobileOpen"
     x-ref="dialog"
     x-effect="$store.chrome.mobileOpen && $nextTick(() => $refs.closeButton.focus())"
     x-on:keydown.tab="trapFocus($event, $refs.dialog)"
     role="dialog"
     aria-modal="true"
     aria-label="{{ __('site.a11y.menu_dialog') }}"
     class="fixed inset-0 z-[200] flex w-full flex-col bg-ivory lg:hidden dark:bg-night">

    <div class="flex h-16 shrink-0 items-center justify-between border-b border-line px-5 dark:border-footer-line md:h-[72px]">
        <a href="{{ localized_route('home') }}"
           class="whitespace-nowrap font-heading text-[18px] font-bold leading-none tracking-[0.06em] text-ink dark:text-slate-100">
            {{ config('site.brand_name', 'Quananta') }}
        </a>

        <button type="button"
                x-ref="closeButton"
                x-on:click="$store.chrome.closeMobile()"
                aria-label="{{ __('site.a11y.close_menu') }}"
                class="-mr-2.5 inline-flex h-11 w-11 items-center justify-center rounded-[2px] text-ink dark:text-slate-100">
            <span class="relative block h-5 w-5" aria-hidden="true">
                <span class="absolute left-0 top-1/2 h-0.5 w-5 -translate-y-1/2 rotate-45 bg-current"></span>
                <span class="absolute left-0 top-1/2 h-0.5 w-5 -translate-y-1/2 -rotate-45 bg-current"></span>
            </span>
        </button>
    </div>

    <nav class="min-h-0 flex-1 overflow-y-auto px-5" aria-label="{{ __('site.a11y.main_navigation_mobile') }}">
        <ul>
            {{-- 01 Beranda --}}
            <li class="border-b border-line dark:border-footer-line">
                <a href="{{ localized_route('home') }}"
                   @if (request()->routeIs('home')) aria-current="page" @endif
                   class="flex min-h-14 items-center py-5">
                    <span class="w-6 shrink-0 font-sans text-[11px] font-semibold leading-none tracking-[0.12em] text-gold-text">01</span>
                    <span class="font-heading text-2xl leading-[1.25] text-ink dark:text-slate-100 {{ request()->routeIs('home') ? 'font-bold' : 'font-normal' }}">{{ __('site.nav.home') }}</span>
                </a>
            </li>

            {{-- 02 Layanan --}}
            <li class="border-b border-line dark:border-footer-line">
                <button type="button"
                        x-on:click="$store.chrome.toggleSection('services')"
                        :aria-expanded="($store.chrome.mobileSection === 'services').toString()"
                        aria-controls="mobile-submenu-layanan"
                        class="flex min-h-14 w-full items-center justify-between gap-3 py-5 text-left">
                    <span class="flex items-baseline">
                        <span class="w-6 shrink-0 font-sans text-[11px] font-semibold leading-none tracking-[0.12em] text-gold-text">02</span>
                        <span class="font-heading text-2xl leading-[1.25] text-ink dark:text-slate-100 {{ request()->routeIs('services*') ? 'font-bold' : 'font-normal' }}">{{ __('site.nav.services') }}</span>
                    </span>
                    <svg class="h-3 w-3 shrink-0 text-ink opacity-55 transition-transform duration-150 dark:text-slate-100"
                         :class="{ 'rotate-180': $store.chrome.mobileSection === 'services' }"
                         viewBox="0 0 12 12" fill="none" aria-hidden="true">
                        <path d="M2.5 4.25L6 7.75L9.5 4.25" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </button>

                <ul id="mobile-submenu-layanan" x-cloak x-show="$store.chrome.mobileSection === 'services'"
                    class="mb-5 ml-6 border-l border-gold pl-5">
                    <li>
                        <a href="{{ localized_route('services') }}"
                           class="flex min-h-11 items-center py-3 text-base leading-[1.35] text-ink dark:text-slate-100">
                            {{ __('site.nav.all_services') }}
                        </a>
                    </li>
                    @foreach ($navServices as $service)
                        <li>
                            <a href="{{ localized_route('services.show', $service) }}"
                               class="flex min-h-11 items-center py-3 text-base leading-[1.35] text-ink dark:text-slate-100">
                                {{ $service->title }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </li>

            {{-- 03 Studi Kasus --}}
            <li class="border-b border-line dark:border-footer-line">
                <a href="{{ localized_route('case-studies') }}"
                   @if (request()->routeIs('case-studies*')) aria-current="page" @endif
                   class="flex min-h-14 items-center py-5">
                    <span class="w-6 shrink-0 font-sans text-[11px] font-semibold leading-none tracking-[0.12em] text-gold-text">03</span>
                    <span class="font-heading text-2xl leading-[1.25] text-ink dark:text-slate-100 {{ request()->routeIs('case-studies*') ? 'font-bold' : 'font-normal' }}">{{ __('site.nav.case-studies') }}</span>
                </a>
            </li>

            {{-- 04 Wawasan --}}
            <li class="border-b border-line dark:border-footer-line">
                <button type="button"
                        x-on:click="$store.chrome.toggleSection('insights')"
                        :aria-expanded="($store.chrome.mobileSection === 'insights').toString()"
                        aria-controls="mobile-submenu-wawasan"
                        class="flex min-h-14 w-full items-center justify-between gap-3 py-5 text-left">
                    <span class="flex items-baseline">
                        <span class="w-6 shrink-0 font-sans text-[11px] font-semibold leading-none tracking-[0.12em] text-gold-text">04</span>
                        <span class="font-heading text-2xl leading-[1.25] text-ink dark:text-slate-100 {{ request()->routeIs('blog*') ? 'font-bold' : 'font-normal' }}">{{ __('site.nav.insights') }}</span>
                    </span>
                    <svg class="h-3 w-3 shrink-0 text-ink opacity-55 transition-transform duration-150 dark:text-slate-100"
                         :class="{ 'rotate-180': $store.chrome.mobileSection === 'insights' }"
                         viewBox="0 0 12 12" fill="none" aria-hidden="true">
                        <path d="M2.5 4.25L6 7.75L9.5 4.25" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </button>

                <ul id="mobile-submenu-wawasan" x-cloak x-show="$store.chrome.mobileSection === 'insights'"
                    class="mb-5 ml-6 border-l border-gold pl-5">
                    <li>
                        <a href="{{ localized_route('blog') }}"
                           @if (request()->routeIs('blog')) aria-current="page" @endif
                           class="flex min-h-11 items-center py-3 text-base leading-[1.35] text-ink dark:text-slate-100">{{ __('site.nav.all_insights') }}</a>
                    </li>
                    <li>
                        <a href="{{ localized_route('blog') }}"
                           class="flex min-h-11 items-center py-3 text-base leading-[1.35] text-ink dark:text-slate-100">{{ __('site.nav.blog') }}</a>
                    </li>
                    <li>
                        <a href="{{ localized_route('blog.rss') }}" class="flex min-h-11 items-center py-3 text-base leading-[1.35] text-ink dark:text-slate-100">{{ __('site.nav.rss') }}</a>
                    </li>
                </ul>
            </li>

            {{-- 05 Tentang --}}
            <li class="border-b border-line dark:border-footer-line">
                <button type="button"
                        x-on:click="$store.chrome.toggleSection('about')"
                        :aria-expanded="($store.chrome.mobileSection === 'about').toString()"
                        aria-controls="mobile-submenu-tentang"
                        class="flex min-h-14 w-full items-center justify-between gap-3 py-5 text-left">
                    <span class="flex items-baseline">
                        <span class="w-6 shrink-0 font-sans text-[11px] font-semibold leading-none tracking-[0.12em] text-gold-text">05</span>
                        <span class="font-heading text-2xl leading-[1.25] text-ink dark:text-slate-100 {{ request()->routeIs('about', 'team') ? 'font-bold' : 'font-normal' }}">{{ __('site.nav.about') }}</span>
                    </span>
                    <svg class="h-3 w-3 shrink-0 text-ink opacity-55 transition-transform duration-150 dark:text-slate-100"
                         :class="{ 'rotate-180': $store.chrome.mobileSection === 'about' }"
                         viewBox="0 0 12 12" fill="none" aria-hidden="true">
                        <path d="M2.5 4.25L6 7.75L9.5 4.25" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </button>

                <ul id="mobile-submenu-tentang" x-cloak x-show="$store.chrome.mobileSection === 'about'"
                    class="mb-5 ml-6 border-l border-gold pl-5">
                    <li>
                        <a href="{{ localized_route('about') }}"
                           @if (request()->routeIs('about')) aria-current="page" @endif
                           class="flex min-h-11 items-center py-3 text-base leading-[1.35] text-ink dark:text-slate-100">{{ __('site.nav.about_us') }}</a>
                    </li>
                    <li>
                        <a href="{{ localized_route('team') }}"
                           @if (request()->routeIs('team')) aria-current="page" @endif
                           class="flex min-h-11 items-center py-3 text-base leading-[1.35] text-ink dark:text-slate-100">{{ __('site.nav.team') }}</a>
                    </li>
                </ul>
            </li>
        </ul>
    </nav>

    <div class="shrink-0 space-y-4 border-t border-line bg-ivory p-5 dark:border-footer-line dark:bg-night">
        <div class="flex items-end justify-between gap-4">
            <div class="flex flex-col">
                <a href="mailto:{{ $footerContact['email'] }}" class="inline-flex min-h-8 items-center text-sm leading-normal text-ink dark:text-slate-100">{{ $footerContact['email'] }}</a>
                <a href="{{ \App\Support\ContactSettings::phoneHref($footerContact['phone']) }}" class="inline-flex min-h-8 items-center text-sm leading-normal text-ink dark:text-slate-100">{{ $footerContact['phone'] }}</a>
            </div>
            <x-public.language-switcher variant="dialog" />
        </div>

        <a href="{{ localized_route('contact') }}"
           class="flex h-12 w-full items-center justify-center rounded-[2px] bg-ink text-[15px] font-semibold leading-none text-ivory dark:bg-ivory dark:text-ink">
            {{ __('site.cta.contact_us') }}
        </a>
    </div>
</div>