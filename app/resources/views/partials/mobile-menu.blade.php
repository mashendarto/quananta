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
           aria-label="{{ config('site.brand_name', 'Quananta') }} — {{ __('site.nav.home') }}"
           class="inline-flex shrink-0 items-center">
            <img src="{{ asset('images/logo-primary.svg') }}"
                 alt=""
                 width="1248" height="832"
                 class="h-10 w-auto">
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
            @foreach ($navMenu ?? [] as $item)
                @php $number = str_pad((string) ($loop->index + 1), 2, '0', STR_PAD_LEFT); @endphp

                <li class="border-b border-line dark:border-footer-line">
                    @if ($item['has_children'])
                        <button type="button"
                                x-on:click="$store.chrome.toggleSection('{{ $item['id'] }}')"
                                :aria-expanded="($store.chrome.mobileSection === '{{ $item['id'] }}').toString()"
                                aria-controls="mobile-submenu-{{ $item['id'] }}"
                                class="flex min-h-14 w-full items-center justify-between gap-3 py-5 text-left">
                            <span class="flex items-baseline">
                                <span class="w-6 shrink-0 font-sans text-[11px] font-semibold leading-none tracking-[0.12em] text-gold-text">{{ $number }}</span>
                                <span class="font-heading text-2xl leading-[1.25] text-ink dark:text-slate-100 {{ $item['active'] ? 'font-bold' : 'font-normal' }}">{{ $item['label'] }}</span>
                            </span>
                            <svg class="h-3 w-3 shrink-0 text-ink opacity-55 transition-transform duration-150 dark:text-slate-100"
                                 :class="{ 'rotate-180': $store.chrome.mobileSection === '{{ $item['id'] }}' }"
                                 viewBox="0 0 12 12" fill="none" aria-hidden="true">
                                <path d="M2.5 4.25L6 7.75L9.5 4.25" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </button>

                        <ul id="mobile-submenu-{{ $item['id'] }}" x-cloak x-show="$store.chrome.mobileSection === '{{ $item['id'] }}'"
                            class="mb-5 ml-6 border-l border-gold pl-5">
                            @php $marked = false; @endphp
                            @foreach ($item['children'] as $child)
                                @php
                                    $isCurrent = ! $marked && $child['active'];

                                    if ($isCurrent) {
                                        $marked = true;
                                    }
                                @endphp
                                <li>
                                    <a href="{{ $child['url'] }}"
                                       @if ($child['external']) target="_blank" rel="noopener noreferrer" @endif
                                       @if ($isCurrent) aria-current="page" @endif
                                       class="flex min-h-11 items-center py-3 text-base leading-[1.35] text-ink dark:text-slate-100">
                                        {{ $child['label'] }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <a href="{{ $item['url'] }}"
                           @if ($item['external']) target="_blank" rel="noopener noreferrer" @endif
                           @if ($item['active']) aria-current="page" @endif
                           class="flex min-h-14 items-center py-5">
                            <span class="w-6 shrink-0 font-sans text-[11px] font-semibold leading-none tracking-[0.12em] text-gold-text">{{ $number }}</span>
                            <span class="font-heading text-2xl leading-[1.25] text-ink dark:text-slate-100 {{ $item['active'] ? 'font-bold' : 'font-normal' }}">{{ $item['label'] }}</span>
                        </a>
                    @endif
                </li>
            @endforeach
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