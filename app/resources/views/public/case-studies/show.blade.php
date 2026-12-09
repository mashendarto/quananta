@extends('publiclayouts.app')

@section('meta_title', $caseStudy->seo_title)
@section('meta_description', $caseStudy->seo_description)
@section('ga_event', 'case_study_view')
@section('ga_event_params', json_encode(['case_study_id' => $caseStudy->id, 'case_study_slug' => $caseStudy->slug]))
@if($caseStudy->hasMedia('featured_image'))
    @section('og_image', $caseStudy->getFirstMediaUrl('featured_image'))
@endif

@php
    $leadMedia = $caseStudy->getFirstMedia('featured_image');
    $leadImage = $leadMedia?->getAvailableUrl(['lead', 'hero']) ?? '';
    $leadAlt = $leadMedia?->getCustomProperty('alt', $caseStudy->title) ?? $caseStudy->title;
    $paragraphs = $caseStudy->bodyParagraphs();
@endphp

<x-seo.breadcrumbs :items="[
    ['name' => __('site.nav.home'), 'url' => localized_route('home')],
    ['name' => __('site.nav.case-studies'), 'url' => localized_route('case-studies')],
    ['name' => $caseStudy->title, 'url' => localized_route('case-studies.show', $caseStudy)],
]" />

@push('head')
    <script type="application/ld+json" nonce="{{ $cspNonce }}">
        {!! json_encode([
            '@'.'context' => 'https://schema.org',
            '@type' => 'Article',
            'headline' => $caseStudy->title,
            'description' => $caseStudy->seo_description,
            'url' => localized_route('case-studies.show', $caseStudy),
            'about' => $caseStudy->client_name,
            'publisher' => [
                '@type' => 'Organization',
                'name' => config('app.name', 'Quananta'),
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}
    </script>
@endpush

@section('content')
    {{-- ===================================================================== --}}
    {{-- HERO — typographic, with client, duration and value as metadata.        --}}
    {{-- ===================================================================== --}}
    <section data-section="detail-hero" class="bg-ink pb-[72px] pt-7 text-ivory">
        <div class="mx-auto w-full max-w-[1280px] px-5 md:px-6 desk:px-12">
            <div class="grid min-[769px]:grid-cols-12 min-[769px]:gap-x-8">
                <div class="min-[769px]:col-span-8">
                    <nav aria-label="{{ __('site.a11y.breadcrumb') }}"
                         class="mb-10 flex flex-wrap items-center text-[13px] leading-[1.4] text-footer-muted">
                        <a href="{{ localized_route('home') }}"
                           class="inline-flex min-h-11 items-center transition-colors hover:text-ivory hover:underline hover:decoration-gold hover:underline-offset-4">
                            {{ __('site.nav.home') }}
                        </a>
                        <span aria-hidden="true" class="mx-2.5">/</span>
                        <a href="{{ localized_route('case-studies') }}"
                           class="inline-flex min-h-11 items-center transition-colors hover:text-ivory hover:underline hover:decoration-gold hover:underline-offset-4">
                            {{ __('site.nav.case-studies') }}
                        </a>
                        <span aria-hidden="true" class="mx-2.5">/</span>
                        <span aria-current="page" class="inline-flex min-h-11 items-center">{{ $caseStudy->title }}</span>
                    </nav>

                    <a href="{{ localized_route('case-studies') }}"
                       class="mb-7 inline-flex min-h-11 items-center text-[15px] font-medium leading-[1.4] text-footer-muted transition-colors hover:text-ivory hover:underline hover:decoration-gold hover:underline-offset-4">
                        &larr; {{ __('site.case-studies.back_to_list') }}
                    </a>

                    <h1 class="mb-6 font-heading text-[36px] font-normal leading-[1.08] tracking-[-0.02em] text-ivory md:text-[40px] lg:text-[48px] desk:text-[56px]">{{ $caseStudy->title }}</h1>

                    @if (filled($caseStudy->hero_summary))
                        <p class="max-w-[58ch] text-[20px] leading-[1.55] text-footer-text">{{ $caseStudy->hero_summary }}</p>
                    @endif

                    @if (filled($caseStudy->client_name) || filled($caseStudy->project_duration) || filled($caseStudy->project_value))
                        <dl class="mt-8 flex flex-wrap gap-x-10 gap-y-6">
                            @if (filled($caseStudy->client_name))
                                <div>
                                    <dt class="mb-1.5 text-[12px] font-semibold uppercase leading-[1.2] tracking-[0.16em] text-footer-muted">{{ __('site.common.client') }}</dt>
                                    <dd class="text-[15px] font-semibold leading-[1.4] text-ivory">{{ $caseStudy->client_name }}</dd>
                                </div>
                            @endif
                            @if (filled($caseStudy->project_duration))
                                <div>
                                    <dt class="mb-1.5 text-[12px] font-semibold uppercase leading-[1.2] tracking-[0.16em] text-footer-muted">{{ __('site.case-studies.duration') }}</dt>
                                    <dd class="text-[15px] font-semibold leading-[1.4] text-ivory">{{ $caseStudy->project_duration }}</dd>
                                </div>
                            @endif
                            @if (filled($caseStudy->project_value))
                                <div>
                                    <dt class="mb-1.5 text-[12px] font-semibold uppercase leading-[1.2] tracking-[0.16em] text-footer-muted">{{ __('site.case-studies.project_value') }}</dt>
                                    <dd class="text-[15px] font-semibold leading-[1.4] text-ivory">{{ $caseStudy->project_value }}</dd>
                                </div>
                            @endif
                        </dl>
                    @endif
                </div>
            </div>

            <hr class="mt-14 h-px border-0 bg-footer-line" aria-hidden="true">
        </div>
    </section>

    {{-- ===================================================================== --}}
    {{-- STORY — 4/8 split: sticky action rail left, lead photo + prose right.   --}}
    {{-- The rail folds into one row at ≤768 and hides its CTA there: the        --}}
    {{-- closing band carries the action on phones.                              --}}
    {{-- ===================================================================== --}}
    <section data-section="story" class="bg-paper pb-20 pt-14 text-ink dark:bg-night dark:text-slate-100 min-[769px]:pb-28 min-[769px]:pt-20">
        <div class="mx-auto w-full max-w-[1280px] px-5 md:px-6 desk:px-12">
            <div class="grid max-[768px]:gap-y-10 min-[769px]:grid-cols-12 min-[769px]:items-start min-[769px]:gap-x-12">
                <aside aria-label="{{ __('site.case-studies.page_actions') }}"
                       class="flex flex-wrap items-center justify-between gap-x-6 gap-y-4 border-t border-line pt-7 dark:border-footer-line min-[769px]:sticky min-[769px]:top-[120px] min-[769px]:col-span-4 min-[769px]:block min-[769px]:self-start">
                    <div class="flex flex-col">
                        <p class="mb-3.5 text-[12px] font-semibold uppercase leading-[1.2] tracking-[0.16em] text-muted dark:text-footer-muted">{{ __('site.case-studies.share') }}</p>
                        <div class="flex items-center gap-6">
                            <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(url()->current()) }}"
                               target="_blank" rel="noopener noreferrer"
                               aria-label="{{ __('site.case-studies.share_linkedin') }}"
                               class="inline-flex min-h-11 items-center text-[15px] font-medium leading-none text-ink underline decoration-1 underline-offset-4 transition-colors hover:text-gold-text hover:decoration-gold-text dark:text-slate-100 dark:hover:text-gold">
                                LinkedIn
                            </a>
                            <a href="https://x.com/intent/post?url={{ urlencode(url()->current()) }}"
                               target="_blank" rel="noopener noreferrer"
                               aria-label="{{ __('site.case-studies.share_x') }}"
                               class="inline-flex min-h-11 items-center text-[15px] font-medium leading-none text-ink underline decoration-1 underline-offset-4 transition-colors hover:text-gold-text hover:decoration-gold-text dark:text-slate-100 dark:hover:text-gold">
                                X
                            </a>
                        </div>
                    </div>

                    <hr class="mb-8 mt-10 hidden h-px border-0 bg-line dark:bg-footer-line min-[769px]:block" aria-hidden="true">

                    <a href="{{ localized_route('contact') }}"
                       class="hidden h-12 w-full items-center justify-center bg-ink px-6 text-[15px] font-semibold leading-none text-ivory transition-colors hover:bg-ink-soft dark:bg-ivory dark:text-ink dark:hover:bg-white min-[769px]:flex"
                       data-ga-event="cta_click"
                       data-ga-params="{{ json_encode(['cta' => 'case_study_rail']) }}">
                        {{ __('site.cta-band.button') }}
                    </a>

                    <a href="{{ localized_route('case-studies') }}"
                       class="inline-flex min-h-11 items-center text-[15px] font-medium leading-[1.4] text-muted transition-colors hover:text-ink hover:underline hover:decoration-gold hover:underline-offset-4 dark:text-footer-muted dark:hover:text-ivory min-[769px]:mt-4">
                        &larr; {{ __('site.case-studies.back_to_list') }}
                    </a>
                </aside>

                <div class="min-[769px]:col-span-8">
                    @if ($leadImage)
                        {{-- Lazy on purpose: the hero is pure type and Lighthouse
                             measures the summary paragraph as the LCP element.
                             Preloading this photo pushed the text LCP past the
                             2500 ms budget on a simulated 4G link. --}}
                        <img src="{{ $leadImage }}"
                             alt="{{ $leadAlt }}"
                             width="1000"
                             height="667"
                             loading="lazy"
                             decoding="async"
                             class="mb-8 block aspect-[3/2] w-full border border-line object-cover dark:border-footer-line">
                    @endif

                    @if (! empty($paragraphs))
                        <article class="story-prose">
                            @foreach ($paragraphs as $paragraph)
                                <p>{{ $paragraph }}</p>
                            @endforeach
                        </article>
                    @else
                        <p class="text-[17px] leading-[1.65] text-muted dark:text-footer-muted">{{ __('site.common.empty') }}</p>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- ===================================================================== --}}
    {{-- RESULTS — labelled metrics on ivory, no cards                            --}}
    {{-- ===================================================================== --}}
    @if (is_array($results) && count($results) > 0)
        <section data-section="results" class="bg-ivory py-[72px] pb-20 text-ink dark:bg-ink dark:text-slate-100">
            <div class="mx-auto w-full max-w-[1280px] px-5 md:px-6 desk:px-12">
                <h2 class="mb-10 font-heading text-[36px] font-normal leading-[1.15] tracking-[-0.01em]">{{ __('site.case-studies.results_title') }}</h2>

                <div class="grid grid-cols-1 gap-8 min-[768px]:grid-cols-2 min-[769px]:grid-cols-3">
                    @foreach ($results as $label => $value)
                        @continue(! is_scalar($value))

                        <div class="border-t border-line pt-6 dark:border-footer-line">
                            <p class="mb-2.5 text-[12px] font-semibold uppercase leading-[1.4] tracking-[0.16em] text-gold-text dark:text-gold">
                                {{ is_string($label) && Str::contains($label, '_') ? Str::headline($label) : $label }}
                            </p>
                            <p class="font-heading text-[32px] font-normal leading-[1.15]">{{ $value }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ===================================================================== --}}
    {{-- GALLERY — 3:2 frames from the gallery collection, hidden when empty     --}}
    {{-- ===================================================================== --}}
    @if ($gallery->isNotEmpty())
        <section data-section="gallery" class="bg-paper py-[72px] pb-20 dark:bg-night">
            <div class="mx-auto w-full max-w-[1280px] px-5 md:px-6 desk:px-12">
                <div class="grid grid-cols-1 gap-8 min-[768px]:grid-cols-2 min-[769px]:grid-cols-3">
                    @foreach ($gallery as $media)
                        <img src="{{ $media->getAvailableUrl(['frame', 'card']) }}"
                             alt="{{ $media->getCustomProperty('alt', $caseStudy->title) }}"
                             width="720"
                             height="480"
                             loading="lazy"
                             decoding="async"
                             class="block aspect-[3/2] w-full border border-line object-cover dark:border-footer-line">
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ===================================================================== --}}
    {{-- RELATED SERVICES — chips from the relation, not hardcoded copy          --}}
    {{-- ===================================================================== --}}
    @if ($relatedServices->isNotEmpty())
        <section data-section="related-services" class="bg-ivory py-[72px] pb-20 text-ink dark:bg-ink dark:text-slate-100">
            <div class="mx-auto w-full max-w-[1280px] px-5 md:px-6 desk:px-12">
                <h2 class="mb-8 font-heading text-[36px] font-normal leading-[1.15] tracking-[-0.01em]">{{ __('site.case-studies.related_services') }}</h2>

                <div class="flex flex-wrap gap-3">
                    @foreach ($relatedServices as $relatedService)
                        <a href="{{ localized_route('services.show', $relatedService) }}"
                           class="inline-flex min-h-11 items-center rounded-[2px] border border-line-strong px-5 text-[15px] font-medium leading-none text-ink transition-colors hover:border-gold hover:text-gold-text dark:border-footer-line dark:text-slate-100 dark:hover:border-gold dark:hover:text-gold">
                            {{ $relatedService->title }}
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ===================================================================== --}}
    {{-- CLOSING CTA — one gold action on navy                                  --}}
    {{-- ===================================================================== --}}
    <section data-section="cta-band" class="bg-ink py-[88px] text-center text-ivory">
        <div class="mx-auto flex w-full max-w-[880px] flex-col items-center px-5 md:px-6">
            <h2 class="mb-5 text-balance font-heading text-[30px] font-normal leading-[1.2] text-ivory min-[769px]:text-[40px] min-[769px]:leading-[1.15]">
                {{ __('site.cta-band.heading') }}
            </h2>
            <p class="mb-8 max-w-[56ch] text-[17px] leading-[1.7] text-footer-text">{{ __('site.cta-band.subheadline') }}</p>
            <x-public.editorial-button
                :href="localized_route('contact')"
                data-ga-event="cta_click"
                data-ga-params="{{ json_encode(['cta' => 'case_study_band']) }}"
            >
                {{ __('site.cta-band.button') }}
            </x-public.editorial-button>
        </div>
    </section>
@endsection