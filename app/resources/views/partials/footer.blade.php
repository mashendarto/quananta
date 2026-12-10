{{-- Public footer — approved chrome v1 (5 columns desktop, 1 column mobile) --}}
<footer id="site-footer" class="bg-ink pt-16 pb-8 text-footer-text lg:pt-20"
        :inert="$store.chrome.mobileOpen">
    <div class="mx-auto w-full max-w-[1280px] px-5 md:px-6 lg:px-12">

        <div class="grid grid-cols-1 gap-8 md:grid-cols-2 md:gap-x-8 md:gap-y-10 xl:grid-cols-[1.7fr_1.6fr_1fr_1fr_1.1fr] xl:gap-8">

            {{-- Brand --}}
            <div class="md:col-span-2 xl:col-span-1">
                <div class="mb-5 h-0.5 w-10 bg-gold" aria-hidden="true"></div>
                <a href="{{ localized_route('home') }}"
                   class="mb-4 inline-block font-heading text-[22px] font-bold leading-[1.2] tracking-[0.06em] text-ivory">
                    {{ config('site.brand_name', 'Quananta') }}
                </a>
                <p class="mb-4 max-w-[30ch] text-sm font-normal leading-[1.7] text-footer-text">
                    {{ __('site.footer.tagline') }}
                </p>
                <p class="text-[13px] leading-[1.5] text-footer-muted">{{ $footerContact['address'] }}</p>
            </div>

            {{-- Layanan --}}
            <div>
                <h2 class="mb-5 font-sans text-xs font-semibold uppercase leading-[1.4] tracking-[0.14em] text-footer-muted">{{ __('site.footer.layanan') }}</h2>
                <ul>
                    <li>
                        <a href="{{ localized_route('services') }}"
                           class="inline-flex min-h-11 items-center text-sm font-semibold leading-[1.5] text-footer-text hover:text-gold hover:underline hover:decoration-gold hover:decoration-1 hover:underline-offset-4 lg:min-h-0 lg:py-[5px] lg:leading-[1.45]">
                            {{ __('site.nav.all_services') }}
                        </a>
                    </li>
                    @foreach ($footerServices as $footerService)
                        <li>
                            <a href="{{ localized_route('services.show', $footerService) }}"
                               class="inline-flex min-h-11 items-center text-sm font-normal leading-[1.5] text-footer-text hover:text-gold hover:underline hover:decoration-gold hover:decoration-1 hover:underline-offset-4 lg:min-h-0 lg:py-[5px] lg:leading-[1.45]">
                                {{ $footerService->title }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- Perusahaan --}}
            <div>
                <h2 class="mb-5 font-sans text-xs font-semibold uppercase leading-[1.4] tracking-[0.14em] text-footer-muted">{{ __('site.footer.perusahaan') }}</h2>
                <ul>
                    <li>
                        <a href="{{ localized_route('about') }}"
                           class="inline-flex min-h-11 items-center text-sm leading-[1.5] text-footer-text hover:text-gold hover:underline hover:decoration-gold hover:decoration-1 hover:underline-offset-4 lg:min-h-0 lg:py-[5px] lg:leading-[1.45]">{{ __('site.nav.about_us') }}</a>
                    </li>
                    <li>
                        <a href="{{ localized_route('team') }}"
                           class="inline-flex min-h-11 items-center text-sm leading-[1.5] text-footer-text hover:text-gold hover:underline hover:decoration-gold hover:decoration-1 hover:underline-offset-4 lg:min-h-0 lg:py-[5px] lg:leading-[1.45]">{{ __('site.nav.team') }}</a>
                    </li>
                    <li>
                        <a href="{{ localized_route('case-studies') }}"
                           class="inline-flex min-h-11 items-center text-sm leading-[1.5] text-footer-text hover:text-gold hover:underline hover:decoration-gold hover:decoration-1 hover:underline-offset-4 lg:min-h-0 lg:py-[5px] lg:leading-[1.45]">{{ __('site.nav.case-studies') }}</a>
                    </li>
                </ul>
            </div>

            {{-- Wawasan --}}
            <div>
                <h2 class="mb-5 font-sans text-xs font-semibold uppercase leading-[1.4] tracking-[0.14em] text-footer-muted">{{ __('site.footer.wawasan') }}</h2>
                <ul>
                    <li>
                        <a href="{{ localized_route('blog') }}"
                           class="inline-flex min-h-11 items-center text-sm leading-[1.5] text-footer-text hover:text-gold hover:underline hover:decoration-gold hover:decoration-1 hover:underline-offset-4 lg:min-h-0 lg:py-[5px] lg:leading-[1.45]">{{ __('site.nav.all_insights') }}</a>
                    </li>
                    <li>
                        <a href="{{ localized_route('blog') }}"
                           class="inline-flex min-h-11 items-center text-sm leading-[1.5] text-footer-text hover:text-gold hover:underline hover:decoration-gold hover:decoration-1 hover:underline-offset-4 lg:min-h-0 lg:py-[5px] lg:leading-[1.45]">{{ __('site.nav.blog') }}</a>
                    </li>
                    <li>
                        <a href="{{ localized_route('blog.rss') }}"
                           class="inline-flex min-h-11 items-center text-sm leading-[1.5] text-footer-text hover:text-gold hover:underline hover:decoration-gold hover:decoration-1 hover:underline-offset-4 lg:min-h-0 lg:py-[5px] lg:leading-[1.45]">{{ __('site.nav.rss') }}</a>
                    </li>
                </ul>
            </div>

            {{-- Kontak --}}
            <div>
                <h2 class="mb-5 font-sans text-xs font-semibold uppercase leading-[1.4] tracking-[0.14em] text-footer-muted">{{ __('site.footer.kontak') }}</h2>
                <ul>
                    <li>
                        <a href="mailto:{{ $footerContact['email'] }}"
                           class="inline-flex min-h-11 items-center text-sm leading-[1.5] text-footer-text hover:text-gold hover:underline hover:decoration-gold hover:decoration-1 hover:underline-offset-4 lg:min-h-0 lg:py-[5px] lg:leading-[1.45]">{{ $footerContact['email'] }}</a>
                    </li>
                    <li>
                        <a href="{{ \App\Support\ContactSettings::phoneHref($footerContact['phone']) }}"
                           class="inline-flex min-h-11 items-center text-sm leading-[1.5] text-footer-text hover:text-gold hover:underline hover:decoration-gold hover:decoration-1 hover:underline-offset-4 lg:min-h-0 lg:py-[5px] lg:leading-[1.45]">{{ $footerContact['phone'] }}</a>
                    </li>
                    <li>
                        <span class="flex items-center py-[5px] text-sm leading-[1.45] text-footer-text">{{ $footerContact['address'] }}</span>
                    </li>
                    <li>
                        <a href="{{ localized_route('contact') }}"
                           class="inline-flex min-h-11 items-center text-sm leading-[1.5] text-footer-text hover:text-gold hover:underline hover:decoration-gold hover:decoration-1 hover:underline-offset-4 lg:min-h-0 lg:py-[5px] lg:leading-[1.45]">{{ __('site.cta.contact_us') }}</a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="mt-12 border-t border-footer-line pb-6 pt-6 lg:mt-16 lg:flex lg:items-center lg:justify-between lg:gap-6">
            <p class="text-[13px] leading-[1.5] text-footer-muted">
                &copy; {{ date('Y') }} {{ config('site.brand_name', 'Quananta') }}. {{ __('site.footer.rights') }}
            </p>

            <div class="mt-3 flex flex-wrap items-center gap-2.5 text-[13px] leading-[1.5] text-footer-muted lg:mt-0">
                <a href="{{ localized_route('pages.show', ['slug' => 'privacy']) }}"
                   class="inline-flex min-h-8 items-center hover:text-gold hover:underline hover:decoration-gold hover:underline-offset-4">{{ __('site.footer.privacy') }}</a>
                <span aria-hidden="true">&middot;</span>
                <a href="{{ localized_route('pages.show', ['slug' => 'terms']) }}"
                   class="inline-flex min-h-8 items-center hover:text-gold hover:underline hover:decoration-gold hover:underline-offset-4">{{ __('site.footer.terms') }}</a>
                <span aria-hidden="true">&middot;</span>
                <x-public.language-switcher variant="footer" />
            </div>
        </div>
    </div>
</footer>