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
    {{-- HERO — Credibility-first, split layout, metrics & trust signals      --}}
    {{-- ===================================================================== --}}
    <section class="relative overflow-hidden bg-primary text-white">
        {{-- Background gradient accents (brand navy + subtle gold glow) --}}
        <div class="absolute inset-0 bg-gradient-to-br from-primary via-primary to-primary-800" aria-hidden="true"></div>
        <div class="absolute -top-24 -right-24 h-96 w-96 rounded-full bg-accent/10 blur-3xl" aria-hidden="true"></div>
        <div class="absolute -bottom-32 -left-32 h-96 w-96 rounded-full bg-emerald-brand/10 blur-3xl" aria-hidden="true"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-20 lg:py-28">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">

                {{-- Left: Headline + sub + CTAs --}}
                <div class="text-center lg:text-left">
                    <p class="inline-flex items-center gap-2 rounded-full border border-accent/30 bg-accent/10 px-4 py-1.5 text-sm font-medium text-accent-300 mb-6">
                        <span class="h-2 w-2 rounded-full bg-accent" aria-hidden="true"></span>
                        {{ __('site.hero.eyebrow') }}
                    </p>

                    <h1 class="font-heading text-3xl sm:text-4xl lg:text-5xl xl:text-6xl font-bold leading-tight text-balance text-white">
                        {{ __('site.hero.headline') }}
                    </h1>

                    <p class="mt-6 text-base sm:text-lg text-slate-300 leading-relaxed max-w-xl mx-auto lg:mx-0 text-pretty">
                        {{ __('site.hero.subheadline') }}
                    </p>

                    <div class="mt-8 flex flex-col sm:flex-row gap-3 sm:gap-4 justify-center lg:justify-start">
                        <x-public.button :href="localized_route('contact')" variant="accent" size="lg"
                            class="w-full sm:w-auto"
                            data-ga-event="cta_click" data-ga-params="{{ json_encode(['cta' => 'hero_primary']) }}">
                            {{ __('site.hero.cta_primary') }}
                        </x-public.button>
                        <x-public.button :href="localized_route('case-studies')" variant="outline" size="lg"
                            class="w-full sm:w-auto border-white/30 text-white hover:bg-white/10"
                            data-ga-event="cta_click" data-ga-params="{{ json_encode(['cta' => 'hero_secondary']) }}">
                            {{ __('site.hero.cta_secondary') }}
                        </x-public.button>
                    </div>
                </div>

                {{-- Right: Metrics panel (3 KPI cards) --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 lg:grid-cols-1 gap-4">
                    <div class="rounded-xl border border-white/10 bg-white/5 backdrop-blur p-6 text-center lg:text-left">
                        <p class="font-heading text-3xl lg:text-4xl font-bold text-accent">{{ config('site.metrics.structured_financing') }}</p>
                        <p class="mt-2 text-sm text-slate-300">{{ __('site.metrics.structured_financing') }}</p>
                    </div>
                    <div class="rounded-xl border border-white/10 bg-white/5 backdrop-blur p-6 text-center lg:text-left">
                        <p class="font-heading text-3xl lg:text-4xl font-bold text-accent">{{ config('site.metrics.bank_institutions') }}</p>
                        <p class="mt-2 text-sm text-slate-300">{{ __('site.metrics.bank_institutions') }}</p>
                    </div>
                    <div class="rounded-xl border border-white/10 bg-white/5 backdrop-blur p-6 text-center lg:text-left">
                        <p class="font-heading text-3xl lg:text-4xl font-bold text-emerald-brand">{{ config('site.metrics.approval_rate') }}</p>
                        <p class="mt-2 text-sm text-slate-300">{{ __('site.metrics.approval_rate') }}</p>
                    </div>
                </div>
            </div>

            {{-- Trust badge row (partner banks placeholder) --}}
            <div class="mt-16 pt-10 border-t border-white/10">
                <p class="text-center text-xs uppercase tracking-widest text-slate-400 mb-6">
                    {{ __('site.partners.subtitle') }}
                </p>
                <div class="flex flex-wrap items-center justify-center gap-x-10 gap-y-4">
                    <span class="font-heading text-lg font-semibold text-white">{{ __('site.partners.bank_mandiri') }}</span>
                    <span class="font-heading text-lg font-semibold text-white">{{ __('site.partners.bank_bca') }}</span>
                    <span class="font-heading text-lg font-semibold text-white">{{ __('site.partners.bank_bni') }}</span>
                    <span class="font-heading text-lg font-semibold text-white">{{ __('site.partners.bank_cimb_niaga') }}</span>
                    <span class="font-heading text-lg font-semibold text-white">{{ __('site.partners.maybank') }}</span>
                </div>
            </div>
        </div>
    </section>

    {{-- ===================================================================== --}}
    {{-- METHODOLOGY — 6-step visual journey (the differentiator)             --}}
    {{-- ===================================================================== --}}
    <x-public.section size="lg" class="bg-white dark:bg-gray-900">
        <header class="max-w-2xl mx-auto text-center mb-12 lg:mb-16">
            <h2 class="font-heading text-3xl sm:text-4xl font-bold text-primary dark:text-white text-balance">
                {{ __('site.methodology.title') }}
            </h2>
            <p class="mt-4 text-lg text-slate-600 dark:text-slate-300 text-pretty">
                {{ __('site.methodology.subtitle') }}
            </p>
        </header>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
            @foreach(__('site.methodology.steps') as $index => $step)
                <div class="relative rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-6 lg:p-8 shadow-sm hover:shadow-md hover:border-accent/40 transition-all duration-200">
                    {{-- Step number badge --}}
                    <div class="flex items-center justify-center h-12 w-12 rounded-full bg-primary text-white font-heading text-lg font-bold mb-4">
                        {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                    </div>
                    <h3 class="font-heading text-xl font-semibold text-primary dark:text-white mb-2">
                        {{ $step['title'] }}
                    </h3>
                    <p class="text-slate-600 dark:text-slate-400 text-sm leading-relaxed">
                        {{ $step['desc'] }}
                    </p>
                </div>
            @endforeach
        </div>
    </x-public.section>

    {{-- ===================================================================== --}}
    {{-- SERVICES — dynamic from controller                                  --}}
    {{-- ===================================================================== --}}
    <x-public.section size="lg" class="bg-slate-50 dark:bg-slate-900">
        <header class="max-w-2xl mx-auto text-center mb-12 lg:mb-16">
            <h2 class="font-heading text-3xl sm:text-4xl font-bold text-primary dark:text-white text-balance">
                {{ __('site.services.title') }}
            </h2>
            <p class="mt-4 text-lg text-slate-600 dark:text-slate-300 text-pretty">
                {{ __('site.services.subtitle') }}
            </p>
        </header>

        @if($services->isNotEmpty())
            <x-public.grid cols="3" gap="lg">
                @foreach($services as $service)
                    <x-public.card class="flex flex-col">
                        <div class="h-12 w-12 rounded-lg bg-primary/10 dark:bg-primary-900/40 flex items-center justify-center mb-4">
                            @php
                                $iconPaths = match ($service->slug) {
                                    'structured-project-financing' => 'M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21',
                                    'bank-relationship-management' => 'M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z',
                                    'credit-portfolio-advisory' => 'M10.5 6a7.5 7.5 0 1 0 7.5 7.5h-7.5V6Z M13.5 10.5H21A7.5 7.5 0 0 0 13.5 3v7.5Z',
                                    'bank-instruments-guarantees' => 'M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z',
                                    'international-trade-transactions' => 'M12 21a9.004 9.004 0 0 0 8.716-6.747M12 21a9.004 9.004 0 0 1-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 0 1 7.843 4.582M12 3a8.997 8.997 0 0 0-7.843 4.582m15.686 0A11.953 11.953 0 0 1 12 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0 1 21 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0 1 12 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 0 1 3 12c0-1.605.42-3.113 1.157-4.418',
                                    'risk-advisory' => 'M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z',
                                    default => 'M9 19v-6h-6v-6h6V5v6m6 0v6h-6v-6h6v-6m6 0v6h-6v-6h6v-6',
                                };
                            @endphp
                            <svg class="h-6 w-6 text-primary dark:text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $iconPaths }}" />
                            </svg>
                        </div>
                        <h3 class="font-heading text-xl font-semibold text-primary dark:text-white mb-2">
                            {{ $service->title }}
                        </h3>
                        <p class="text-slate-600 dark:text-slate-400 text-sm leading-relaxed mb-4 flex-1">
                            {{ $service->short_description }}
                        </p>
                        <a href="{{ localized_route('services.show', $service) }}"
                           class="inline-flex items-center gap-1 text-sm font-medium text-primary dark:text-accent hover:underline">
                            {{ __('site.cta.learn_more') }}
                            <span aria-hidden="true">→</span>
                        </a>
                    </x-public.card>
                @endforeach
            </x-public.grid>
        @endif
    </x-public.section>

    {{-- ===================================================================== --}}
    {{-- CASE STUDIES — dynamic from controller                              --}}
    {{-- ===================================================================== --}}
    <x-public.section size="lg" class="bg-white dark:bg-gray-900">
        <header class="max-w-2xl mx-auto text-center mb-12 lg:mb-16">
            <h2 class="font-heading text-3xl sm:text-4xl font-bold text-primary dark:text-white text-balance">
                {{ __('site.case-studies.title') }}
            </h2>
            <p class="mt-4 text-lg text-slate-600 dark:text-slate-300 text-pretty">
                {{ __('site.case-studies.subtitle') }}
            </p>
        </header>

        @if($caseStudies->isNotEmpty())
            <x-public.grid cols="3" gap="lg">
                @foreach($caseStudies->take(3) as $caseStudy)
                    @php($caseImage = $caseStudy->firstMediaUrl('featured_image', 'card'))
                    <a href="{{ localized_route('case-studies.show', $caseStudy) }}" class="group block h-full rounded-xl">
                        <x-public.card class="flex flex-col h-full">
                            @if($caseImage)
                                <div class="-m-6 mb-4 overflow-hidden rounded-t-xl">
                                    <img src="{{ $caseImage }}" alt=""
                                         width="800" height="384" loading="lazy" decoding="async"
                                         class="w-full h-48 object-cover">
                                </div>
                            @endif
                            <div class="flex-1 flex flex-col">
                                <h3 class="font-heading text-lg font-semibold text-primary dark:text-white mb-1">
                                    {{ $caseStudy->title }}
                                </h3>
                                @if($caseStudy->client_name)
                                    <p class="text-xs uppercase tracking-wide text-slate-500 dark:text-slate-400 mb-2">
                                        {{ $caseStudy->client_name }}
                                    </p>
                                @endif
                                <p class="text-slate-600 dark:text-slate-400 text-sm leading-relaxed flex-1">
                                    {{ Str::limit($caseStudy->description, 120) }}
                                </p>
                                <span class="inline-flex items-center gap-1 text-sm font-medium text-primary dark:text-accent group-hover:underline">
                                    <span aria-hidden="true">→</span>
                                    {{ __('site.cta.learn_more') }}
                                </span>
                            </div>
                        </x-public.card>
                    </a>
                @endforeach
            </x-public.grid>
        @endif
    </x-public.section>

    {{-- ===================================================================== --}}
    {{-- TEAM — dynamic from controller                                      --}}
    {{-- ===================================================================== --}}
    @if($teamMembers->isNotEmpty())
    <x-public.section size="lg" class="bg-slate-50 dark:bg-slate-900">
        <header class="max-w-2xl mx-auto text-center mb-12 lg:mb-16">
            <h2 class="font-heading text-3xl sm:text-4xl font-bold text-primary dark:text-white text-balance">
                {{ __('site.team.title') }}
            </h2>
            <p class="mt-4 text-lg text-slate-600 dark:text-slate-300 text-pretty">
                {{ __('site.team.subtitle') }}
            </p>
        </header>

        <x-public.grid cols="4" gap="lg">
            @foreach($teamMembers->take(4) as $member)
                @php($memberPhoto = $member->firstMediaUrl('photo', 'avatar'))
                <div class="text-center">
                    @if($memberPhoto)
                        <div class="mx-auto h-32 w-32 rounded-full overflow-hidden border-4 border-white dark:border-slate-700 shadow-md mb-4">
                            <img src="{{ $memberPhoto }}" alt="{{ $member->name }}"
                                 width="128" height="128" loading="lazy" decoding="async"
                                 class="h-full w-full object-cover">
                        </div>
                    @else
                        <div class="mx-auto h-32 w-32 rounded-full bg-primary/10 dark:bg-primary-900/40 flex items-center justify-center mb-4">
                            <span class="font-heading text-2xl font-bold text-primary dark:text-accent">
                                {{ strtoupper(substr($member->name, 0, 1)) }}
                            </span>
                        </div>
                    @endif
                    <h3 class="font-heading text-lg font-semibold text-primary dark:text-white">
                        {{ $member->name }}
                    </h3>
                    <p class="text-sm text-accent-800 dark:text-accent font-medium">
                        {{ $member->role }}
                    </p>
                </div>
            @endforeach
        </x-public.grid>
    </x-public.section>
    @endif

    {{-- ===================================================================== --}}
    {{-- BLOG PREVIEW — dynamic from controller                              --}}
    {{-- ===================================================================== --}}
    <x-public.section size="lg" class="bg-white dark:bg-gray-900">
        <header class="max-w-2xl mx-auto text-center mb-12 lg:mb-16">
            <h2 class="font-heading text-3xl sm:text-4xl font-bold text-primary dark:text-white text-balance">
                {{ __('site.blog.title') }}
            </h2>
            <p class="mt-4 text-lg text-slate-600 dark:text-slate-300 text-pretty">
                {{ __('site.blog.subtitle') }}
            </p>
        </header>

        @if($featuredPosts->isNotEmpty())
            <x-public.grid cols="3" gap="lg">
                @foreach($featuredPosts as $post)
                    <x-public.card class="flex flex-col">
                        @php($postImage = $post->firstMediaUrl('featured_image', 'card'))
                        @if($postImage)
                            <div class="-m-6 mb-4 overflow-hidden rounded-t-xl">
                                <img src="{{ $postImage }}" alt=""
                                     width="800" height="384" loading="lazy" decoding="async"
                                     class="w-full h-48 object-cover">
                            </div>
                        @endif
                        <div class="flex-1 flex flex-col">
                            <h3 class="font-heading text-lg font-semibold text-primary dark:text-white mb-1">
                                {{ $post->title }}
                            </h3>
                            <p class="text-slate-600 dark:text-slate-400 text-sm leading-relaxed flex-1">
                                {{ Str::limit($post->excerpt ?? $post->short_description ?? '', 150) }}
                            </p>
                            <a href="{{ localized_route('blog.show', $post) }}"
                               class="inline-flex items-center gap-1 text-sm font-medium text-primary dark:text-accent hover:underline">
                                <span aria-hidden="true">→</span>
                                {{ __('site.cta.learn_more') }}
                            </a>
                        </div>
                    </x-public.card>
                @endforeach
            </x-public.grid>
        @endif
    </x-public.section>

    {{-- ===================================================================== --}}
    {{-- CTA BAND — conversion-focused closing                              --}}
    {{-- ===================================================================== --}}
    <section class="bg-primary text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-20">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-8">
                <div class="max-w-2xl">
                    <h2 class="font-heading text-3xl sm:text-4xl font-bold text-balance">
                        {{ __('site.cta-band.heading') }}
                    </h2>
                    <p class="mt-4 text-lg text-slate-300 text-pretty">
                        {{ __('site.cta-band.subheadline') }}
                    </p>
                </div>
                <div class="shrink-0">
                    <x-public.button :href="localized_route('contact')" variant="accent" size="lg"
                        class="w-full sm:w-auto"
                        data-ga-event="cta_click" data-ga-params="{{ json_encode(['cta' => 'band_primary']) }}">
                        {{ __('site.cta-band.button') }}
                    </x-public.button>
                </div>
            </div>
        </div>
    </section>
@endsection