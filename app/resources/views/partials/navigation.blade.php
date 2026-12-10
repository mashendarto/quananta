{{-- Desktop navigation — 5 items + CTA. Tim and Blog live in dropdowns. --}}
@php
    $linkBase = 'inline-flex min-h-11 items-center text-[15px] font-medium leading-[1.2] text-ink transition-colors hover:underline dark:text-slate-100 hover:decoration-gold hover:decoration-1 hover:underline-offset-[6px]';
    $linkActive = 'font-semibold underline decoration-gold decoration-2 underline-offset-[6px]';
    $triggerBase = 'inline-flex min-h-11 items-center gap-1.5 text-[15px] font-medium leading-[1.2] text-ink transition-colors hover:underline dark:text-slate-100 hover:decoration-gold hover:decoration-1 hover:underline-offset-[6px]';

    $isServices = request()->routeIs('services*');
    $isInsights = request()->routeIs('blog*');
    $isAbout = request()->routeIs('about', 'team');
@endphp

<nav class="hidden items-center gap-8 lg:flex" aria-label="{{ __('site.a11y.main_navigation') }}">
    <a href="{{ localized_route('home') }}"
       @if (request()->routeIs('home')) aria-current="page" @endif
       class="{{ $linkBase }} {{ request()->routeIs('home') ? $linkActive : '' }}">
        {{ __('site.nav.home') }}
    </a>

    {{-- Layanan --}}
    <div class="nav-item relative flex items-center"
         x-on:mouseenter="$store.chrome.scheduleOpen('services')"
         x-on:mouseleave="$store.chrome.scheduleClose()"
         x-on:focusout="if (! $el.contains($event.relatedTarget)) $store.chrome.closeMenu()">
        <button type="button"
                x-ref="trigger-services"
                x-on:click="$store.chrome.triggerMenu('services', $event)"
                x-on:keydown.escape.stop="$store.chrome.closeMenu(); $refs['trigger-services'].focus()"
                :aria-expanded="($store.chrome.openDropdown === 'services').toString()"
                aria-controls="menu-layanan"
                class="{{ $triggerBase }} {{ $isServices ? $linkActive : '' }}">
            <span>{{ __('site.nav.services') }}</span>
            <svg class="h-2.5 w-2.5 shrink-0 opacity-55 transition-transform duration-150"
                 :class="{ 'rotate-180 opacity-85': $store.chrome.openDropdown === 'services' }"
                 viewBox="0 0 10 10" fill="none" aria-hidden="true">
                <path d="M2 3.5L5 6.5L8 3.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </button>

        <div x-cloak x-show="$store.chrome.openDropdown === 'services'"
             x-on:mouseenter="$store.chrome.cancelClose()"
             x-on:mouseleave="$store.chrome.scheduleClose()"
             x-on:keydown.escape.stop="$store.chrome.closeMenu(); $refs['trigger-services'].focus()"
             class="absolute left-0 top-full z-[60] pt-2">
            <div id="menu-layanan"
                 class="w-[320px] rounded-[2px] border border-line bg-ivory py-3 shadow-[0_12px_32px_rgba(15,23,42,0.10)] dark:border-footer-line dark:bg-ink-soft">
                <a href="{{ localized_route('services') }}"
                   @if ($isServices) aria-current="page" @endif
                   class="mb-1 flex min-h-11 items-center border-b border-line px-[18px] pb-3 text-sm font-semibold leading-[1.4] text-ink hover:underline dark:border-footer-line dark:text-slate-100 hover:decoration-gold hover:decoration-1 hover:underline-offset-4">
                    {{ __('site.nav.all_services') }}
                </a>
                @foreach ($navServices as $service)
                    <a href="{{ localized_route('services.show', $service) }}"
                       class="flex min-h-11 items-center px-[18px] text-sm leading-[1.4] text-ink hover:bg-white hover:underline dark:text-slate-100 dark:hover:bg-white/5 hover:decoration-gold hover:decoration-1 hover:underline-offset-4">
                        {{ $service->title }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <a href="{{ localized_route('case-studies') }}"
       @if (request()->routeIs('case-studies*')) aria-current="page" @endif
       class="{{ $linkBase }} {{ request()->routeIs('case-studies*') ? $linkActive : '' }}">
        {{ __('site.nav.case-studies') }}
    </a>

    {{-- Wawasan --}}
    <div class="nav-item relative flex items-center"
         x-on:mouseenter="$store.chrome.scheduleOpen('insights')"
         x-on:mouseleave="$store.chrome.scheduleClose()"
         x-on:focusout="if (! $el.contains($event.relatedTarget)) $store.chrome.closeMenu()">
        <button type="button"
                x-ref="trigger-insights"
                x-on:click="$store.chrome.triggerMenu('insights', $event)"
                x-on:keydown.escape.stop="$store.chrome.closeMenu(); $refs['trigger-insights'].focus()"
                :aria-expanded="($store.chrome.openDropdown === 'insights').toString()"
                aria-controls="menu-wawasan"
                class="{{ $triggerBase }} {{ $isInsights ? $linkActive : '' }}">
            <span>{{ __('site.nav.insights') }}</span>
            <svg class="h-2.5 w-2.5 shrink-0 opacity-55 transition-transform duration-150"
                 :class="{ 'rotate-180 opacity-85': $store.chrome.openDropdown === 'insights' }"
                 viewBox="0 0 10 10" fill="none" aria-hidden="true">
                <path d="M2 3.5L5 6.5L8 3.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </button>

        <div x-cloak x-show="$store.chrome.openDropdown === 'insights'"
             x-on:mouseenter="$store.chrome.cancelClose()"
             x-on:mouseleave="$store.chrome.scheduleClose()"
             x-on:keydown.escape.stop="$store.chrome.closeMenu(); $refs['trigger-insights'].focus()"
             class="absolute left-0 top-full z-[60] pt-2">
            <div id="menu-wawasan"
                 class="w-[320px] rounded-[2px] border border-line bg-ivory py-3 shadow-[0_12px_32px_rgba(15,23,42,0.10)] dark:border-footer-line dark:bg-ink-soft">
                <a href="{{ localized_route('blog') }}"
                   {{-- Only the index itself is this page; on an archive or an
                        article the trigger marks the section and the page's own
                        link carries aria-current. --}}
                   @if (request()->routeIs('blog')) aria-current="page" @endif
                   class="mb-1 flex min-h-11 items-center border-b border-line px-[18px] pb-3 text-sm font-semibold leading-[1.4] text-ink hover:underline dark:border-footer-line dark:text-slate-100 hover:decoration-gold hover:decoration-1 hover:underline-offset-4">
                    {{ __('site.nav.all_insights') }}
                </a>
                <a href="{{ localized_route('blog') }}"
                   class="flex min-h-11 items-center px-[18px] text-sm leading-[1.4] text-ink hover:bg-white hover:underline dark:text-slate-100 dark:hover:bg-white/5 hover:decoration-gold hover:decoration-1 hover:underline-offset-4">
                    {{ __('site.nav.blog') }}
                </a>
                <a href="{{ localized_route('blog.rss') }}"
                   class="flex min-h-11 items-center px-[18px] text-sm leading-[1.4] text-ink hover:bg-white hover:underline dark:text-slate-100 dark:hover:bg-white/5 hover:decoration-gold hover:decoration-1 hover:underline-offset-4">
                    {{ __('site.nav.rss') }}
                </a>
            </div>
        </div>
    </div>

    {{-- Tentang --}}
    <div class="nav-item relative flex items-center"
         x-on:mouseenter="$store.chrome.scheduleOpen('about')"
         x-on:mouseleave="$store.chrome.scheduleClose()"
         x-on:focusout="if (! $el.contains($event.relatedTarget)) $store.chrome.closeMenu()">
        <button type="button"
                x-ref="trigger-about"
                x-on:click="$store.chrome.triggerMenu('about', $event)"
                x-on:keydown.escape.stop="$store.chrome.closeMenu(); $refs['trigger-about'].focus()"
                :aria-expanded="($store.chrome.openDropdown === 'about').toString()"
                aria-controls="menu-tentang"
                class="{{ $triggerBase }} {{ $isAbout ? $linkActive : '' }}">
            <span>{{ __('site.nav.about') }}</span>
            <svg class="h-2.5 w-2.5 shrink-0 opacity-55 transition-transform duration-150"
                 :class="{ 'rotate-180 opacity-85': $store.chrome.openDropdown === 'about' }"
                 viewBox="0 0 10 10" fill="none" aria-hidden="true">
                <path d="M2 3.5L5 6.5L8 3.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </button>

        <div x-cloak x-show="$store.chrome.openDropdown === 'about'"
             x-on:mouseenter="$store.chrome.cancelClose()"
             x-on:mouseleave="$store.chrome.scheduleClose()"
             x-on:keydown.escape.stop="$store.chrome.closeMenu(); $refs['trigger-about'].focus()"
             class="absolute left-0 top-full z-[60] pt-2">
            <div id="menu-tentang"
                 class="w-[320px] rounded-[2px] border border-line bg-ivory py-3 shadow-[0_12px_32px_rgba(15,23,42,0.10)] dark:border-footer-line dark:bg-ink-soft">
                <a href="{{ localized_route('about') }}"
                   @if (request()->routeIs('about')) aria-current="page" @endif
                   class="flex min-h-11 items-center px-[18px] text-sm leading-[1.4] text-ink hover:bg-white hover:underline dark:text-slate-100 dark:hover:bg-white/5 hover:decoration-gold hover:decoration-1 hover:underline-offset-4">
                    {{ __('site.nav.about_us') }}
                </a>
                <a href="{{ localized_route('team') }}"
                   @if (request()->routeIs('team')) aria-current="page" @endif
                   class="flex min-h-11 items-center px-[18px] text-sm leading-[1.4] text-ink hover:bg-white hover:underline dark:text-slate-100 dark:hover:bg-white/5 hover:decoration-gold hover:decoration-1 hover:underline-offset-4">
                    {{ __('site.nav.team') }}
                </a>
            </div>
        </div>
    </div>
</nav>