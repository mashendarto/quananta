@extends('publiclayouts.app')

@section('meta_title', $page?->seo_title ?? __('site.contact.title'))
@section('meta_description', $page?->seo_description ?? $contact['hero_subtitle'])

@push('head')
    <script type="application/ld+json" nonce="{{ $cspNonce }}">
        {!! json_encode([
            '@'.'context' => 'https://schema.org',
            '@type' => 'ContactPage',
            'name' => $page?->title ?? __('site.contact.title'),
            'description' => $contact['hero_subtitle'],
            'url' => localized_route('contact'),
            'mainEntity' => [
                '@type' => 'Organization',
                'name' => config('app.name', 'Quananta'),
                'email' => $contact['email'],
                'telephone' => $contact['phone'],
                'address' => [
                    '@type' => 'PostalAddress',
                    'addressLocality' => $contact['address'],
                    'addressCountry' => 'ID',
                ],
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}
    </script>

    @if(config('services.turnstile.site_key'))
        <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    @endif
@endpush

@section('content')
    {{-- ===================================================================== --}}
    {{-- MASTHEAD — the approved 7/5: H1 left, subhead bottom-aligned right     --}}
    {{-- ===================================================================== --}}
    <section data-section="page-hero" class="bg-ink pb-12 pt-16 text-ivory min-[769px]:pb-[72px] min-[769px]:pt-[88px]">
        <div class="mx-auto w-full max-w-[1280px] px-5 md:px-6 desk:px-12">
            <div class="grid gap-4 desk:grid-cols-12 desk:items-end desk:gap-x-8">
                <h1 class="text-balance font-heading text-[36px] font-normal leading-[1.14] tracking-[-0.02em] text-ivory md:text-[40px] md:leading-[1.12] lg:text-[48px] lg:leading-[1.08] desk:col-span-7 desk:text-[56px] xl:text-[64px]">
                    {{ $page?->title ?? __('site.contact.title') }}
                </h1>
                <p class="max-w-[46ch] text-[17px] leading-[1.55] text-footer-text md:text-[20px] md:leading-[1.45] desk:col-span-4 desk:col-start-9">
                    {{ $contact['hero_subtitle'] }}
                </p>
            </div>

            <hr class="mt-10 h-px border-0 bg-footer-line min-[769px]:mt-12">
        </div>
    </section>

    {{-- ===================================================================== --}}
    {{-- FORM + INFO RAIL — seven columns of form, one column of air, four of  --}}
    {{-- rail. The form keeps the eight controls, their names and their order. --}}
    {{-- ===================================================================== --}}
    <section data-section="contact-form" class="bg-paper pb-[72px] pt-12 text-ink dark:bg-night dark:text-slate-100 min-[769px]:pb-[112px] min-[769px]:pt-[88px]">
        <div class="mx-auto w-full max-w-[1280px] px-5 md:px-6 desk:px-12">
            <div class="grid gap-16 desk:grid-cols-12 desk:items-start desk:gap-8">

                {{-- FORM ------------------------------------------------- --}}
                <div class="desk:col-span-7">
                    <form id="contact-form" action="{{ localized_route('contact.store') }}" method="POST"
                          class="flex flex-col gap-8"
                          x-data="{ submitting: false, service: @js(old('service_interest')) }"
                          @submit="submitting = true"
                          data-ga-event="form_submit" data-ga-params="{{ json_encode(['form' => 'contact']) }}">
                        @csrf

                        {{-- Error summary: one alert announces every field the server
                             rejected, so a screen reader user is not left hunting. --}}
                        @if ($errors->any())
                            <div role="alert"
                                 class="border-y border-r border-y-error-line border-r-error-line border-l-2 border-l-error bg-error-wash px-4 py-4 dark:border-y-[#5b2b26] dark:border-r-[#5b2b26] dark:border-l-[#f0b4ab] dark:bg-[#2a1211] min-[769px]:px-5">
                                <p class="text-[14px] font-semibold leading-[1.4] text-error dark:text-[#f0b4ab]">
                                    {{ __('site.a11y.error_summary') }}
                                </p>
                                <ul class="mt-2.5 flex list-disc flex-col gap-1.5 pl-[18px] text-[15px] leading-[1.45] text-error dark:text-[#f0b4ab]">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        {{-- Honeypot: hidden from people, filled by bots. --}}
                        <div class="hidden" aria-hidden="true">
                            <label for="website">Website</label>
                            <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                        </div>

                        <div class="flex flex-col">
                            <label for="name" class="mb-2 text-[12px] font-semibold uppercase leading-[1.4] tracking-[0.16em] text-muted dark:text-footer-muted">
                                {{ __('site.contact.name') }}<span class="ml-0.5 text-[13px] text-ink dark:text-slate-100" aria-hidden="true">*</span><span class="sr-only"> ({{ __('site.a11y.required') }})</span>
                            </label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}" required autocomplete="name"
                                   @error('name') aria-invalid="true" aria-describedby="name-error" @enderror
                                   class="contact-control h-12 w-full rounded-none border-0 border-b border-line-strong bg-transparent px-0 py-3 text-[17px] leading-[1.5] text-ink focus-visible:border-gold-text focus-visible:shadow-[inset_0_-2px_0_0_var(--color-gold-text)] dark:border-footer-line dark:text-slate-100 dark:focus-visible:border-gold">
                            @error('name')
                                <p id="name-error" class="mt-1.5 text-[14px] leading-[1.4] text-error dark:text-[#f0b4ab]">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 gap-8 sm:grid-cols-2">
                            <div class="flex flex-col">
                                <label for="email" class="mb-2 text-[12px] font-semibold uppercase leading-[1.4] tracking-[0.16em] text-muted dark:text-footer-muted">
                                    {{ __('site.contact.email') }}<span class="ml-0.5 text-[13px] text-ink dark:text-slate-100" aria-hidden="true">*</span><span class="sr-only"> ({{ __('site.a11y.required') }})</span>
                                </label>
                                <input type="email" id="email" name="email" value="{{ old('email') }}" required autocomplete="email"
                                       @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                                       class="contact-control h-12 w-full rounded-none border-0 border-b border-line-strong bg-transparent px-0 py-3 text-[17px] leading-[1.5] text-ink focus-visible:border-gold-text focus-visible:shadow-[inset_0_-2px_0_0_var(--color-gold-text)] dark:border-footer-line dark:text-slate-100 dark:focus-visible:border-gold">
                                @error('email')
                                    <p id="email-error" class="mt-1.5 text-[14px] leading-[1.4] text-error dark:text-[#f0b4ab]">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="flex flex-col">
                                <label for="phone" class="mb-2 text-[12px] font-semibold uppercase leading-[1.4] tracking-[0.16em] text-muted dark:text-footer-muted">
                                    {{ __('site.contact.phone_optional') }}
                                </label>
                                <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" autocomplete="tel"
                                       @error('phone') aria-invalid="true" aria-describedby="phone-error" @enderror
                                       class="contact-control h-12 w-full rounded-none border-0 border-b border-line-strong bg-transparent px-0 py-3 text-[17px] leading-[1.5] text-ink focus-visible:border-gold-text focus-visible:shadow-[inset_0_-2px_0_0_var(--color-gold-text)] dark:border-footer-line dark:text-slate-100 dark:focus-visible:border-gold">
                                @error('phone')
                                    <p id="phone-error" class="mt-1.5 text-[14px] leading-[1.4] text-error dark:text-[#f0b4ab]">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-8 sm:grid-cols-2">
                            <div class="flex flex-col">
                                <label for="company" class="mb-2 text-[12px] font-semibold uppercase leading-[1.4] tracking-[0.16em] text-muted dark:text-footer-muted">
                                    {{ __('site.contact.company_optional') }}
                                </label>
                                <input type="text" id="company" name="company" value="{{ old('company') }}" autocomplete="organization"
                                       @error('company') aria-invalid="true" aria-describedby="company-error" @enderror
                                       class="contact-control h-12 w-full rounded-none border-0 border-b border-line-strong bg-transparent px-0 py-3 text-[17px] leading-[1.5] text-ink focus-visible:border-gold-text focus-visible:shadow-[inset_0_-2px_0_0_var(--color-gold-text)] dark:border-footer-line dark:text-slate-100 dark:focus-visible:border-gold">
                                @error('company')
                                    <p id="company-error" class="mt-1.5 text-[14px] leading-[1.4] text-error dark:text-[#f0b4ab]">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="flex flex-col">
                                <label for="service_interest" class="mb-2 text-[12px] font-semibold uppercase leading-[1.4] tracking-[0.16em] text-muted dark:text-footer-muted">
                                    {{ __('site.contact.service_interest') }}
                                </label>
                                <div class="relative w-full">
                                    <select id="service_interest" name="service_interest" x-model="service"
                                            :class="service ? 'text-ink dark:text-slate-100' : 'text-muted dark:text-footer-muted'"
                                            @error('service_interest') aria-invalid="true" aria-describedby="service_interest-error" @enderror
                                            class="contact-control h-12 w-full cursor-pointer appearance-none rounded-none border-0 border-b border-line-strong bg-transparent px-0 py-3 pr-6 text-[17px] leading-[1.5] focus-visible:border-gold-text focus-visible:shadow-[inset_0_-2px_0_0_var(--color-gold-text)] dark:border-footer-line dark:focus-visible:border-gold">
                                        <option value="">{{ __('site.contact.service_placeholder') }}</option>
                                        @foreach($services ?? [] as $service)
                                            <option value="{{ $service->title }}">{{ $service->title }}</option>
                                        @endforeach
                                    </select>
                                    <svg class="pointer-events-none absolute right-0 top-1/2 h-3 w-3 -translate-y-1/2 text-ink dark:text-slate-100" viewBox="0 0 12 12" fill="none" aria-hidden="true">
                                        <path d="M2.5 4.5L6 8L9.5 4.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </div>
                                @error('service_interest')
                                    <p id="service_interest-error" class="mt-1.5 text-[14px] leading-[1.4] text-error dark:text-[#f0b4ab]">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="flex flex-col">
                            <label for="message" class="mb-2 text-[12px] font-semibold uppercase leading-[1.4] tracking-[0.16em] text-muted dark:text-footer-muted">
                                {{ __('site.contact.message') }}<span class="ml-0.5 text-[13px] text-ink dark:text-slate-100" aria-hidden="true">*</span><span class="sr-only"> ({{ __('site.a11y.required') }})</span>
                            </label>
                            <textarea id="message" name="message" rows="5" required
                                      @error('message') aria-invalid="true" aria-describedby="message-error" @enderror
                                      class="contact-control min-h-40 w-full resize-y rounded-none border border-line-strong bg-paper px-4 py-4 text-[17px] leading-[1.5] text-ink placeholder:text-muted focus-visible:border-gold-text dark:placeholder:text-footer-muted focus-visible:shadow-[inset_0_0_0_1px_var(--color-gold-text)] dark:border-footer-line dark:bg-night dark:text-slate-100 dark:focus-visible:border-gold"
                                      placeholder="{{ __('site.contact.message_placeholder') }}">{{ old('message') }}</textarea>
                            @error('message')
                                <p id="message-error" class="mt-1.5 text-[14px] leading-[1.4] text-error dark:text-[#f0b4ab]">{{ $message }}</p>
                            @enderror
                        </div>

                        @if(config('services.turnstile.site_key'))
                            <div class="cf-turnstile" data-sitekey="{{ config('services.turnstile.site_key') }}"></div>
                            @error('cf-turnstile-response')
                                <p class="mt-1.5 text-[14px] leading-[1.4] text-error dark:text-[#f0b4ab]">{{ $message }}</p>
                            @enderror
                        @endif

                        <div class="flex items-center justify-start">
                            <button type="submit" :disabled="submitting"
                                    class="inline-flex h-[52px] w-full items-center justify-center gap-2.5 rounded-[2px] bg-ink px-7 text-[15px] font-semibold leading-none text-ivory transition-colors duration-150 hover:bg-ink-soft disabled:cursor-wait disabled:opacity-70 min-[769px]:h-12 min-[769px]:w-auto dark:bg-ivory dark:text-ink dark:hover:bg-ivory-deep">
                                <span x-show="submitting" x-cloak class="contact-spinner" aria-hidden="true"></span>
                                <span x-show="!submitting">{{ __('site.contact.send') }}</span>
                                <span x-show="submitting" x-cloak>{{ __('site.contact.sending') }}</span>
                            </button>
                        </div>
                    </form>
                </div>

                {{-- INFO RAIL --------------------------------------------- --}}
                <aside data-section="contact-info" class="max-w-[560px] desk:col-span-4 desk:col-start-9 desk:max-w-none" aria-label="{{ __('site.contact.info_title') }}">
                    <dl class="border-t border-line-strong dark:border-footer-line">
                        <div class="border-b border-line py-5 dark:border-footer-line">
                            <dt class="text-[12px] font-semibold uppercase leading-[1.4] tracking-[0.16em] text-muted dark:text-footer-muted">{{ __('site.contact.address') }}</dt>
                            <dd class="mt-1.5 text-[17px] leading-[1.6] text-ink dark:text-slate-100">{{ $contact['address'] }}</dd>
                        </div>

                        <div class="border-b border-line py-5 dark:border-footer-line">
                            <dt class="text-[12px] font-semibold uppercase leading-[1.4] tracking-[0.16em] text-muted dark:text-footer-muted">{{ __('site.contact.email') }}</dt>
                            <dd class="mt-1.5 text-[17px] leading-[1.6] text-ink dark:text-slate-100">
                                <a href="mailto:{{ $contact['email'] }}" class="border-b border-line-strong pb-0.5 transition-colors hover:border-gold-text hover:text-gold-text dark:border-footer-line dark:hover:border-gold dark:hover:text-gold">{{ $contact['email'] }}</a>
                            </dd>
                        </div>

                        <div class="border-b border-line py-5 dark:border-footer-line">
                            <dt class="text-[12px] font-semibold uppercase leading-[1.4] tracking-[0.16em] text-muted dark:text-footer-muted">{{ __('site.contact.phone') }}</dt>
                            <dd class="mt-1.5 text-[17px] leading-[1.6] text-ink dark:text-slate-100">
                                <a href="{{ \App\Support\ContactSettings::phoneHref($contact['phone']) }}" class="border-b border-line-strong pb-0.5 transition-colors hover:border-gold-text hover:text-gold-text dark:border-footer-line dark:hover:border-gold dark:hover:text-gold">{{ $contact['phone'] }}</a>
                            </dd>
                        </div>

                        <div class="border-b border-line py-5 dark:border-footer-line">
                            <dt class="text-[12px] font-semibold uppercase leading-[1.4] tracking-[0.16em] text-muted dark:text-footer-muted">{{ __('site.contact.hours') }}</dt>
                            <dd class="mt-1.5 text-[17px] leading-[1.6] text-ink dark:text-slate-100">{{ $contact['hours'] }}</dd>
                        </div>
                    </dl>

                    {{-- Map: grayscaled so it reads as a diagram. The bbox is
                         technical, not copy, so it stays in code.

                         The embed pulls a Leaflet bundle and about nine raster
                         tiles (~350 kB) from openstreetmap.org. `loading="lazy"`
                         is not enough on its own: Chrome prefetches the frame
                         well before it scrolls in, and the page then pays for a
                         map most visitors never reach. The frame is mounted only
                         when it comes within 300 px of the viewport; without JS
                         the <noscript> copy loads the map the normal way. --}}
                    <div data-section="map" class="mt-10 w-full max-w-[560px] desk:max-w-none">
                        <div class="aspect-[4/3] w-full overflow-hidden border border-line-strong bg-ivory-deep dark:border-footer-line dark:bg-ink-soft">
                            <iframe title="{{ $contact['map_title'] }}"
                                    data-map-frame
                                    data-map-src="https://www.openstreetmap.org/export/embed.html?bbox=106.815,-6.225,106.835,-6.205&amp;layer=mapnik"
                                    loading="lazy"
                                    class="contact-map h-full w-full border-0"></iframe>
                            <noscript>
                                <iframe title="{{ $contact['map_title'] }}"
                                        src="https://www.openstreetmap.org/export/embed.html?bbox=106.815,-6.225,106.835,-6.205&amp;layer=mapnik"
                                        loading="lazy"
                                        class="contact-map h-full w-full border-0"></iframe>
                            </noscript>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    {{-- Success toast: the redirect carries the flash message, so it needs no
         JSON response and no client-side form state. --}}
    @if (session('success'))
        <div x-data="{ open: true }" x-show="open" x-init="setTimeout(() => open = false, 6000)" x-transition.opacity
             role="status" aria-live="polite"
             class="fixed inset-x-4 bottom-4 z-[80] flex items-start justify-between gap-4 rounded-[2px] border-t-2 border-gold bg-ink p-5 text-ivory min-[601px]:inset-x-auto min-[601px]:bottom-6 min-[601px]:right-6 min-[601px]:w-[360px]">
            <p class="m-0 text-[15px] leading-[1.5] text-ivory">{{ session('success') }}</p>
            <button type="button" @click="open = false" aria-label="{{ __('site.contact.close') }}"
                    class="-m-2.5 flex h-11 w-11 shrink-0 items-center justify-center rounded-[2px] text-[20px] leading-none text-footer-muted transition-colors hover:text-ivory min-[601px]:h-6 min-[601px]:w-6">&times;</button>
        </div>
    @endif
@endsection

@push('scripts')
    <script nonce="{{ $cspNonce }}">
        (() => {
            const frame = document.querySelector('[data-map-frame]');
            const source = frame && frame.dataset.mapSrc;

            if (!frame || !source) {
                return;
            }

            // Load when the frame is already near the viewport (wide desktop
            // screens show the rail beside the form), otherwise on the first
            // scroll that brings it close. An IntersectionObserver would be
            // shorter, but a tool that resizes the viewport for a full-page
            // screenshot makes it fire without a visitor ever scrolling.
            const targets = ['scroll', 'wheel', 'touchmove'];

            const stop = () => targets.forEach((event) =>
                window.removeEventListener(event, intent, { passive: true }));

            const load = () => {
                if (frame.getAttribute('src')) {
                    return;
                }

                frame.src = source;
                stop();
            };

            const near = () =>
                frame.getBoundingClientRect().top < window.innerHeight + 300;

            const intent = () => {
                if (near()) {
                    load();
                }
            };

            if (near()) {
                load();
                return;
            }

            targets.forEach((event) =>
                window.addEventListener(event, intent, { passive: true }));
        })();
    </script>
@endpush