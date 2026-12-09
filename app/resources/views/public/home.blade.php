@extends('publiclayouts.app')

@section('meta_title', __('site.meta.home_title'))
@section('meta_description', __('site.meta.default_description'))

@push('head')
    <script type="application/ld+json" nonce="{{ $cspNonce }}">
        {!! json_encode([
            '@'.'context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'Organization',
                    '@id' => url('/').'#organization',
                    'name' => config('app.name', 'Quananta'),
                    'url' => localized_route('home'),
                    // No logo asset until the horizontal lockup exists; the
                    // broken SVGs must not be advertised to search engines.
                    'image' => url('/images/og-default.png'),
                    'description' => __('site.meta.default_description'),
                    'address' => [
                        '@type' => 'PostalAddress',
                        'addressLocality' => __('site.contact.address_value'),
                        'addressCountry' => 'ID',
                    ],
                    'contactPoint' => [
                        '@type' => 'ContactPoint',
                        'contactType' => 'sales',
                        'email' => 'info@quananta.com',
                        'telephone' => '+62-21-1234-5678',
                        'availableLanguage' => ['id', 'en'],
                    ],
                ],
                [
                    '@type' => 'WebSite',
                    '@id' => url('/').'#website',
                    'url' => localized_route('home'),
                    'name' => config('app.name', 'Quananta'),
                    'inLanguage' => app()->getLocale(),
                    'publisher' => ['@id' => url('/').'#organization'],
                ],
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}
    </script>
@endpush

@section('content')
    {{-- ===================================================================== --}}
    {{-- HERO — approved Home A/B: 7/5 split, metrics and partner strip        --}}
    {{-- ===================================================================== --}}
    <section data-section="hero" class="bg-ink py-16 text-ivory md:py-[88px] md:pb-16">
        <div class="mx-auto w-full max-w-[1280px] px-5 md:px-6 desk:px-12">
            <div class="grid gap-8 md:grid-cols-12 md:items-end md:gap-x-12">
                <div class="flex flex-col items-start md:col-span-7">
                    <p class="text-xs font-semibold uppercase leading-tight tracking-[0.16em] text-gold">
                        {{ __('site.hero.eyebrow') }}
                    </p>

                    {{-- Line breaks are deliberate: the last line is never a single orphan word. --}}
                    <h1 class="mt-4 text-balance font-heading text-[clamp(33px,9vw,36px)] font-normal leading-[1.14] tracking-[-0.02em] text-ivory md:mt-5 md:text-[40px] md:leading-[1.12] lg:text-[48px] lg:leading-[1.08] desk:text-[56px] xl:text-[64px] xl:leading-[1.05]">
                        {{ __('site.hero.headline_lead') }} <strong class="font-bold">{{ __('site.hero.headline_emphasis') }}</strong>,<br>
                        {{ __('site.hero.headline_middle') }}<br>{{ __('site.hero.headline_last') }}
                    </h1>

                    <p class="mt-5 max-w-[56ch] text-[17px] leading-[1.65] text-footer-text md:mt-6 md:text-lg md:leading-[1.7]">
                        {{ __('site.hero.subheadline') }}
                    </p>

                    <div class="mt-7 flex w-full flex-col gap-3 md:mt-9 md:w-auto md:flex-row md:items-center">
                        <x-public.editorial-button
                            :href="localized_route('contact')"
                            class="w-full md:w-auto"
                            data-ga-event="cta_click"
                            data-ga-params="{{ json_encode(['cta' => 'hero_primary']) }}"
                        >
                            {{ __('site.hero.cta_primary') }}
                        </x-public.editorial-button>

                        <x-public.editorial-button
                            :href="localized_route('case-studies')"
                            variant="outline-ivory"
                            class="w-full md:w-auto"
                            data-ga-event="cta_click"
                            data-ga-params="{{ json_encode(['cta' => 'hero_secondary']) }}"
                        >
                            {{ __('site.hero.cta_secondary') }}
                        </x-public.editorial-button>
                    </div>

                    {{-- Each metric has its own admin switch (default off: the
                         claims are unverified). Only active ones render, and the
                         grid adapts to the count so one metric does not leave two
                         empty thirds. Two labels fit in two lines at 360–390;
                         "Tingkat Persetujuan Pengajuan" needs three (≈124 px for
                         two lines against a 99 px column). --}}
                    @php
                        $activeMetrics = collect(['structured_financing', 'bank_institutions', 'approval_rate'])
                            ->filter(fn (string $metric): bool => $heroSettings['home.hero.metric.'.$metric] ?? false);
                        $metricCount = $activeMetrics->count();
                        $metricGrid = match ($metricCount) {
                            1 => 'grid-cols-1 md:grid-cols-1 desk:grid-cols-1',
                            2 => 'grid-cols-2 md:grid-cols-1 desk:grid-cols-2',
                            default => 'grid-cols-3 md:grid-cols-1 desk:grid-cols-3',
                        };
                    @endphp

                    @if($metricCount > 0)
                        <div class="mt-9 grid w-full {{ $metricGrid }} md:mt-11 md:gap-6 desk:gap-0">
                            @foreach($activeMetrics as $metric)
                                <div @class([
                                    'md:border-t md:pt-5 md:first:border-t-0 md:first:pt-0' => $metricCount > 1,
                                    'px-2 border-l border-footer-line first:border-l-0 first:pl-0 last:pr-0 md:border-l-0 md:px-0 desk:border-l desk:border-t-0 desk:px-8 desk:first:border-l-0 desk:first:pr-8 desk:last:pl-8 desk:last:pr-0' => $metricCount > 1,
                                ])>
                                    <p class="whitespace-nowrap font-heading text-[clamp(28px,8.4vw,32px)] leading-none tabular-nums text-ivory md:text-5xl">
                                        {{ config('site.metrics.'.$metric) }}
                                    </p>
                                    <p class="mt-1.5 text-[9.5px] font-medium uppercase leading-[1.3] tracking-[0.05em] text-footer-muted md:mt-2 md:text-xs md:leading-[1.4] md:tracking-[0.08em]">
                                        {{ __('site.metrics.'.$metric) }}
                                    </p>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="md:col-span-5 md:row-span-2 md:self-end">
                    {{-- fetchpriority only while no metric renders. With metrics
                         the headline is the LCP element (measured 2.715 ms without
                         the hint vs 2.862 ms with it); without them the photo is
                         larger on mobile and becomes LCP, where the hint is what
                         keeps Lighthouse's lcp-discovery audit green. --}}
                    <img
                        src="{{ asset('images/home/hero-office-window.webp') }}"
                        alt="Sosok eksekutif berdiri menghadap jendela kaca menara perkantoran Jakarta pada cahaya pagi"
                        width="800"
                        height="1071"
                        decoding="async"
                        @if($metricCount === 0) fetchpriority="high" @endif
                        class="block aspect-[4/5] max-h-[70vh] w-full object-cover dark:ring-1 dark:ring-footer-line md:max-h-[520px] desk:max-h-[70vh]"
                    >
                </div>

                @if($heroSettings['home.hero.partners'] ?? false)
                    {{-- On mobile the partner strip follows the image, as in Home B. --}}
                    <div class="md:col-span-7">
                        <div class="border-t border-footer-line pt-6 md:pt-7">
                            <p class="text-[11px] font-medium uppercase leading-[1.4] tracking-[0.08em] text-footer-muted md:text-xs">
                                {{ __('site.partners.subtitle') }}
                            </p>
                            <ul class="mt-3 flex flex-wrap items-center gap-x-6 gap-y-3 md:gap-x-8">
                                @foreach(['bank_mandiri', 'bank_bca', 'bank_bni', 'bank_cimb_niaga', 'maybank'] as $bank)
                                    <li class="whitespace-nowrap text-sm font-medium leading-[1.4] text-footer-text md:text-[15px]">
                                        {{ __('site.partners.'.$bank) }}
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- ===================================================================== --}}
    {{-- METHODOLOGY — sticky heading, six numbered rows                          --}}
    {{-- ===================================================================== --}}
    <section data-section="methodology" class="bg-paper py-16 text-ink dark:bg-night dark:text-slate-100 md:py-[120px]">
        <div class="mx-auto w-full max-w-[1280px] px-5 md:px-6 desk:px-12">
            <div class="grid gap-9 desk:grid-cols-12 desk:gap-12">
                <div class="desk:sticky desk:top-[120px] desk:col-span-4 desk:self-start">
                    <h2 class="font-heading text-[30px] leading-[1.2] md:text-[38px] md:leading-[1.15]">
                        {{ __('site.methodology.title') }}
                    </h2>
                    <p class="mt-3 max-w-[60ch] text-[17px] leading-[1.65] text-muted dark:text-footer-muted md:mt-4 md:text-lg md:leading-[1.6]">
                        {{ __('site.methodology.subtitle') }}
                    </p>
                </div>

                <ol class="desk:col-span-8">
                    @foreach(__('site.methodology.steps') as $index => $step)
                        <li class="border-t border-line py-5 dark:border-footer-line md:grid md:grid-cols-[44px_1fr] md:gap-4 md:py-6">
                            <div class="grid grid-cols-[32px_1fr] items-baseline gap-2 md:contents">
                                <span class="font-sans text-xs font-semibold leading-[1.4] tabular-nums text-gold-text dark:text-gold">
                                    {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                                </span>
                                <h3 class="font-heading text-xl font-normal leading-[1.35] text-ink dark:text-slate-100 md:mb-2 md:text-[22px]">
                                    {{ $step['title'] }}
                                </h3>
                            </div>
                            <p class="mt-2 text-[17px] leading-[1.65] text-muted dark:text-footer-muted md:col-start-2 md:mt-0 md:leading-[1.7]">
                                {{ $step['desc'] }}
                            </p>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </section>

    {{-- ===================================================================== --}}
    {{-- SERVICES — 2×3 hairline grid, icons only on the home page               --}}
    {{-- ===================================================================== --}}
    <section data-section="services" class="bg-ivory py-16 text-ink dark:bg-ink dark:text-slate-100 md:py-[120px]">
        <div class="mx-auto w-full max-w-[1280px] px-5 md:px-6 desk:px-12">
            <div>
                <h2 class="font-heading text-[30px] leading-[1.2] md:text-[38px] md:leading-[1.15]">
                    {{ __('site.services.title') }}
                </h2>
                <p class="mt-3 max-w-[60ch] text-[17px] leading-[1.65] text-muted dark:text-footer-muted md:mt-4 md:text-lg md:leading-[1.6]">
                    {{ __('site.services.subtitle') }}
                </p>
            </div>

            @if($services->isNotEmpty())
                <div class="mt-9 grid md:mt-14 desk:grid-cols-2">
                    @foreach($services as $service)
                        <article class="flex flex-col items-start border-t border-line py-7 first:border-t-0 dark:border-footer-line desk:border-t-0 desk:px-8 desk:py-7 desk:[&:nth-child(n+3)]:border-t desk:[&:nth-child(odd)]:border-r desk:[&:nth-child(odd)]:pl-0 desk:[&:nth-child(even)]:pr-0">
                            <x-public.service-icon :slug="$service->slug" class="shrink-0 text-ink dark:text-gold" />

                            <h3 class="mt-3.5 font-heading text-xl font-normal leading-[1.35] text-ink dark:text-slate-100 md:mt-4 md:text-[22px]">
                                {{ $service->title }}
                            </h3>
                            <p class="mb-3 mt-2.5 max-w-[56ch] text-[17px] leading-[1.65] text-muted dark:text-footer-muted md:mb-4 md:text-base">
                                {{ $service->short_description }}
                            </p>

                            <x-public.inline-link :href="localized_route('services.show', $service)">
                                {{ __('site.cta.learn_more') }}
                            </x-public.inline-link>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- ===================================================================== --}}
    {{-- CASE STUDIES — one 7/5 feature plus two 6/6 cards                        --}}
    {{-- ===================================================================== --}}
    <section data-section="case-studies" class="bg-paper py-16 text-ink dark:bg-night dark:text-slate-100 md:py-[120px]">
        <div class="mx-auto w-full max-w-[1280px] px-5 md:px-6 desk:px-12">
            <div>
                <h2 class="font-heading text-[30px] leading-[1.2] md:text-[38px] md:leading-[1.15]">
                    {{ __('site.home.case_studies.title') }}
                </h2>
                <p class="mt-3 max-w-[60ch] text-[17px] leading-[1.65] text-muted dark:text-footer-muted md:mt-4 md:text-lg md:leading-[1.6]">
                    {{ __('site.case-studies.subtitle') }}
                </p>
            </div>

            @php
                $featuredCase = $caseStudies->first();
                $secondaryCases = $caseStudies->slice(1);
            @endphp

            @if($featuredCase)
                @php
                    // An editorial upload wins; otherwise the approved comp photo.
                    $featuredSlot = config('site.home_media.case_studies.0');
                    $featuredImage = $featuredCase->firstMediaUrl('featured_image', 'hero')
                        ?: (isset($featuredSlot['hero']) ? asset($featuredSlot['hero']) : null);
                @endphp
                <article class="mt-9 grid gap-6 md:mt-14 desk:grid-cols-12 desk:items-center desk:gap-12">
                    @if($featuredImage)
                        <div class="desk:col-span-7">
                            <img
                                src="{{ $featuredImage }}"
                                alt="{{ $featuredCase->title }}"
                                width="900"
                                height="600"
                                loading="lazy"
                                decoding="async"
                                class="block aspect-[3/2] w-full object-cover dark:ring-1 dark:ring-footer-line"
                            >
                        </div>
                    @endif

                    <div class="{{ $featuredImage ? 'desk:col-span-5' : 'desk:col-span-8' }}">
                        @if($featuredCase->client_name)
                            <p class="text-xs font-semibold uppercase leading-[1.4] tracking-[0.08em] text-gold-text dark:text-gold">
                                {{ __('site.common.client') }}: {{ $featuredCase->client_name }}
                            </p>
                        @endif
                        <h3 class="mt-3 font-heading text-2xl font-normal leading-[1.3] text-ink dark:text-slate-100 md:text-[28px] md:leading-[1.25]">
                            {{ $featuredCase->title }}
                        </h3>
                        <p class="mt-3 text-[17px] leading-[1.65] text-muted dark:text-footer-muted md:mb-1 md:text-base">
                            {{ Str::limit($featuredCase->description, 120) }}
                        </p>
                        <x-public.inline-link :href="localized_route('case-studies.show', $featuredCase)">
                            {{ __('site.cta.learn_more') }}
                        </x-public.inline-link>
                    </div>
                </article>
            @endif

            @if($secondaryCases->isNotEmpty())
                <div class="mt-9 grid gap-10 md:mt-16 desk:grid-cols-2 desk:gap-12">
                    @foreach($secondaryCases as $caseStudy)
                        @php
                            $slot = config('site.home_media.case_studies.'.($loop->index + 1));
                            $caseImage = $caseStudy->firstMediaUrl('featured_image', 'card')
                                ?: (isset($slot['card']) ? asset($slot['card']) : null);
                        @endphp
                        <article>
                            @if($caseImage)
                                <img
                                    src="{{ $caseImage }}"
                                    alt="{{ $caseStudy->title }}"
                                    width="720"
                                    height="480"
                                    loading="lazy"
                                    decoding="async"
                                    class="mb-5 block aspect-[3/2] w-full object-cover dark:ring-1 dark:ring-footer-line md:mb-6"
                                >
                            @endif

                            @if($caseStudy->client_name)
                                <p class="text-xs font-semibold uppercase leading-[1.4] tracking-[0.08em] text-gold-text dark:text-gold">
                                    {{ __('site.common.client') }}: {{ $caseStudy->client_name }}
                                </p>
                            @endif
                            <h3 class="mt-2.5 font-heading text-[22px] font-normal leading-[1.35] text-ink dark:text-slate-100">
                                {{ $caseStudy->title }}
                            </h3>
                            <p class="mt-3 text-[17px] leading-[1.65] text-muted dark:text-footer-muted md:text-base">
                                {{ Str::limit($caseStudy->description, 120) }}
                            </p>
                            <x-public.inline-link :href="localized_route('case-studies.show', $caseStudy)">
                                {{ __('site.cta.learn_more') }}
                            </x-public.inline-link>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- ===================================================================== --}}
    {{-- TEAM — monograms until real portraits exist                             --}}
    {{-- ===================================================================== --}}
    @if($teamMembers->isNotEmpty())
        <section data-section="team" class="bg-ivory py-16 text-ink dark:bg-ink dark:text-slate-100 md:py-[120px]">
            <div class="mx-auto w-full max-w-[1280px] px-5 md:px-6 desk:px-12">
                <div>
                    <h2 class="font-heading text-[30px] leading-[1.2] md:text-[38px] md:leading-[1.15]">
                        {{ __('site.team.title') }}
                    </h2>
                    <p class="mt-3 max-w-[60ch] text-[17px] leading-[1.65] text-muted dark:text-footer-muted md:mt-4 md:text-lg md:leading-[1.6]">
                        {{ __('site.team.subtitle') }}
                    </p>
                </div>

                <div class="mt-9 grid grid-cols-2 gap-x-4 gap-y-6 md:mt-14 desk:grid-cols-4 desk:gap-8">
                    @foreach($teamMembers as $member)
                        @php
                            $memberPhoto = $member->firstMediaUrl('photo', 'avatar');
                            $initials = collect(explode(' ', $member->name))
                                ->filter()
                                ->take(2)
                                ->map(fn (string $part) => mb_substr($part, 0, 1))
                                ->implode('');
                        @endphp
                        {{-- Initials are computed in PHP so the monogram stays a
                             decorative frame; no second request for each member. --}}

                        <article>
                            @if($memberPhoto)
                                <img
                                    src="{{ $memberPhoto }}"
                                    alt="{{ $member->name }}"
                                    width="256"
                                    height="256"
                                    loading="lazy"
                                    decoding="async"
                                    class="aspect-square w-full object-cover dark:ring-1 dark:ring-footer-line"
                                >
                            @else
                                <div class="flex aspect-square w-full items-center justify-center bg-ivory-deep dark:bg-white/5" aria-hidden="true">
                                    <span class="select-none font-heading text-[32px] font-normal leading-none text-initials dark:text-footer-muted md:text-[40px]">
                                        {{ mb_strtoupper($initials) }}
                                    </span>
                                </div>
                            @endif

                            <h3 class="mt-3 font-heading text-lg font-normal leading-[1.35] text-ink dark:text-slate-100 md:mt-5 md:text-xl">
                                {{ $member->name }}
                            </h3>
                            <p class="mt-1.5 text-[13px] font-medium leading-[1.45] text-muted dark:text-footer-muted">
                                {{ $member->role }}
                            </p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ===================================================================== --}}
    {{-- INSIGHTS — three 16:9 cards                                             --}}
    {{-- ===================================================================== --}}
    @if($featuredPosts->isNotEmpty())
        <section data-section="insights" class="bg-paper py-16 text-ink dark:bg-night dark:text-slate-100 md:py-[120px]">
            <div class="mx-auto w-full max-w-[1280px] px-5 md:px-6 desk:px-12">
                <div>
                    <h2 class="font-heading text-[30px] leading-[1.2] md:text-[38px] md:leading-[1.15]">
                        {{ __('site.blog.title') }}
                    </h2>
                    <p class="mt-3 max-w-[60ch] text-[17px] leading-[1.65] text-muted dark:text-footer-muted md:mt-4 md:text-lg md:leading-[1.6]">
                        {{ __('site.blog.subtitle') }}
                    </p>
                </div>

                <div class="mt-9 grid gap-10 md:mt-14 desk:grid-cols-3 desk:gap-8">
                    @foreach($featuredPosts as $post)
                        @php
                            $slot = config('site.home_media.posts.'.$loop->index);
                            $postImage = $post->firstMediaUrl('featured_image', 'card')
                                ?: (isset($slot['card']) ? asset($slot['card']) : null);
                        @endphp
                        <article class="flex flex-col items-start">
                            @if($postImage)
                                <img
                                    src="{{ $postImage }}"
                                    alt="{{ $post->title }}"
                                    width="640"
                                    height="360"
                                    loading="lazy"
                                    decoding="async"
                                    class="mb-4 block aspect-video w-full object-cover dark:ring-1 dark:ring-footer-line md:mb-6"
                                >
                            @endif

                            <h3 class="font-heading text-[22px] font-normal leading-[1.35] text-ink dark:text-slate-100">
                                {{ $post->title }}
                            </h3>
                            <p class="mb-3 mt-2.5 text-[17px] leading-[1.65] text-muted dark:text-footer-muted md:mb-4 md:text-base">
                                {{ Str::limit($post->excerpt ?? $post->short_description ?? '', 150) }}
                            </p>

                            <x-public.inline-link :href="localized_route('blog.show', $post)">
                                {{ __('site.cta.learn_more') }}
                            </x-public.inline-link>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ===================================================================== --}}
    {{-- CTA BAND — one gold action on navy                                      --}}
    {{-- ===================================================================== --}}
    <section data-section="cta-band" class="bg-ink py-16 text-center text-ivory md:py-20">
        <div class="mx-auto w-full max-w-[1280px] px-5 md:px-6 desk:px-12">
            <h2 class="mx-auto text-balance font-heading text-[clamp(24px,6.9vw,30px)] leading-[1.2] md:text-[44px] md:leading-[1.15]">
                {{ __('site.cta-band.heading_line1') }}<br class="md:hidden"> {{ __('site.cta-band.heading_line2') }}
            </h2>
            <p class="mx-auto mt-4 max-w-[60ch] text-[17px] leading-[1.65] text-footer-text md:mt-5 md:text-lg">
                {{ __('site.cta-band.subheadline') }}
            </p>
            <div class="mt-7 md:mt-8">
                <x-public.editorial-button
                    :href="localized_route('contact')"
                    class="w-full sm:w-auto"
                    data-ga-event="cta_click"
                    data-ga-params="{{ json_encode(['cta' => 'band_primary']) }}"
                >
                    {{ __('site.cta-band.button') }}
                </x-public.editorial-button>
            </div>
        </div>
    </section>
@endsection