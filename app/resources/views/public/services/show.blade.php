@extends('publiclayouts.app')

@section('meta_title', $service->seo_title)
@section('meta_description', $service->seo_description)
@section('ga_event', 'service_view')
@section('ga_event_params', json_encode(['service_id' => $service->id, 'service_slug' => $service->slug]))

<x-seo.breadcrumbs :items="[
    ['name' => __('site.nav.home'), 'url' => localized_route('home')],
    ['name' => __('site.nav.services'), 'url' => localized_route('services')],
    ['name' => $service->title, 'url' => localized_route('services.show', $service)],
]" />

@push('head')
    <script type="application/ld+json" nonce="{{ $cspNonce }}">
        {!! json_encode([
            '@'.'context' => 'https://schema.org',
            '@type' => 'Service',
            'name' => $service->title,
            'description' => $service->short_description,
            'url' => localized_route('services.show', $service),
            'provider' => [
                '@type' => 'Organization',
                'name' => config('app.name', 'Quananta'),
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}
    </script>
@endpush

@section('content')
    {{-- ===================================================================== --}}
    {{-- HERO — typographic only. No image: the H1 is the LCP element.          --}}
    {{-- Breadcrumb, back link, H1 and intro live in the left 8 of 12 columns.  --}}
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
                        <a href="{{ localized_route('services') }}"
                           class="inline-flex min-h-11 items-center transition-colors hover:text-ivory hover:underline hover:decoration-gold hover:underline-offset-4">
                            {{ __('site.nav.services') }}
                        </a>
                        <span aria-hidden="true" class="mx-2.5">/</span>
                        <span aria-current="page" class="inline-flex min-h-11 items-center">{{ $service->title }}</span>
                    </nav>

                    <a href="{{ localized_route('services') }}"
                       class="mb-7 inline-flex min-h-11 items-center text-[15px] font-medium leading-[1.4] text-footer-muted transition-colors hover:text-ivory hover:underline hover:decoration-gold hover:underline-offset-4">
                        &larr; {{ __('site.services.back_to_services') }}
                    </a>

                    <h1 class="mb-6 font-heading text-[36px] font-normal leading-[1.08] tracking-[-0.02em] text-ivory md:text-[40px] lg:text-[48px] desk:text-[56px]">{{ $service->title }}</h1>

                    @if (filled($service->short_description))
                        <p class="max-w-[58ch] text-[20px] leading-[1.55] text-footer-text">{{ $service->short_description }}</p>
                    @endif
                </div>
            </div>

            <hr class="mt-14 h-px border-0 bg-footer-line" aria-hidden="true">
        </div>
    </section>

    {{-- ===================================================================== --}}
    {{-- CONTENT — 4/8 split: sticky action rail left, prose right.              --}}
    {{-- The rail folds into one row at ≤768 and hides its CTA there: the        --}}
    {{-- closing band carries the action on phones.                              --}}
    {{-- ===================================================================== --}}
    <section data-section="rich-content" class="bg-paper pb-20 pt-14 text-ink dark:bg-night dark:text-slate-100 min-[769px]:pb-28 min-[769px]:pt-20">
        <div class="mx-auto w-full max-w-[1280px] px-5 md:px-6 desk:px-12">
            <div class="grid max-[768px]:gap-y-10 min-[769px]:grid-cols-12 min-[769px]:items-start min-[769px]:gap-x-12">
                <aside aria-label="{{ __('site.services.page_actions') }}"
                       class="flex flex-wrap items-center justify-between gap-x-6 gap-y-4 border-t border-line pt-7 dark:border-footer-line min-[769px]:sticky min-[769px]:top-[120px] min-[769px]:col-span-4 min-[769px]:block min-[769px]:self-start">
                    <div class="flex flex-col">
                        <p class="mb-3.5 text-[12px] font-semibold uppercase leading-[1.2] tracking-[0.16em] text-muted dark:text-footer-muted">{{ __('site.services.share') }}</p>
                        <div class="flex items-center gap-6">
                            <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(url()->current()) }}"
                               target="_blank" rel="noopener noreferrer"
                               aria-label="{{ __('site.services.share_linkedin') }}"
                               class="inline-flex min-h-11 items-center text-[15px] font-medium leading-none text-ink underline decoration-1 underline-offset-4 transition-colors hover:text-gold-text hover:decoration-gold-text dark:text-slate-100 dark:hover:text-gold">
                                LinkedIn
                            </a>
                            <a href="https://x.com/intent/post?url={{ urlencode(url()->current()) }}"
                               target="_blank" rel="noopener noreferrer"
                               aria-label="{{ __('site.services.share_x') }}"
                               class="inline-flex min-h-11 items-center text-[15px] font-medium leading-none text-ink underline decoration-1 underline-offset-4 transition-colors hover:text-gold-text hover:decoration-gold-text dark:text-slate-100 dark:hover:text-gold">
                                X
                            </a>
                        </div>
                    </div>

                    <hr class="mb-8 mt-10 hidden h-px border-0 bg-line dark:bg-footer-line min-[769px]:block" aria-hidden="true">

                    <a href="{{ localized_route('contact') }}"
                       class="hidden h-12 w-full items-center justify-center bg-ink px-6 text-[15px] font-semibold leading-none text-ivory transition-colors hover:bg-ink-soft dark:bg-ivory dark:text-ink dark:hover:bg-white min-[769px]:flex"
                       data-ga-event="cta_click"
                       data-ga-params="{{ json_encode(['cta' => 'service_detail_rail']) }}">
                        {{ __('site.cta-band.button') }}
                    </a>

                    <a href="{{ localized_route('services') }}"
                       class="inline-flex min-h-11 items-center text-[15px] font-medium leading-[1.4] text-muted transition-colors hover:text-ink hover:underline hover:decoration-gold hover:underline-offset-4 dark:text-footer-muted dark:hover:text-ivory min-[769px]:mt-4">
                        &larr; {{ __('site.services.back_to_services') }}
                    </a>
                </aside>

                <div class="min-[769px]:col-span-8">
                    @if (filled($renderedContent))
                        <div class="detail-prose">{!! $renderedContent !!}</div>
                    @else
                        <p class="text-[17px] leading-[1.65] text-muted dark:text-footer-muted">{{ __('site.common.empty') }}</p>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- ===================================================================== --}}
    {{-- RELATED CASE STUDIES — real records, three cards at ≥1025              --}}
    {{-- ===================================================================== --}}
    @if ($relatedCaseStudies->isNotEmpty())
        <section data-section="related-case-studies" class="bg-ivory pb-24 pt-[72px] text-ink dark:bg-ink dark:text-slate-100">
            <div class="mx-auto w-full max-w-[1280px] px-5 md:px-6 desk:px-12">
                <h2 class="mb-12 font-heading text-[36px] font-normal leading-[1.15] tracking-[-0.01em]">{{ __('site.services.related_cases') }}</h2>

                <div class="grid gap-8 md:grid-cols-2 desk:grid-cols-3">
                    @foreach ($relatedCaseStudies as $caseStudy)
                        @php($image = $caseStudy->firstMediaUrl('featured_image', 'card'))
                        <article class="flex">
                            <a href="{{ localized_route('case-studies.show', $caseStudy) }}" class="group flex h-full flex-col text-inherit no-underline">
                                @if ($image)
                                    <img src="{{ $image }}"
                                         alt="{{ $caseStudy->title }}"
                                         width="800"
                                         height="533"
                                         loading="lazy"
                                         decoding="async"
                                         class="mb-5 block aspect-[3/2] w-full object-cover">
                                @endif

                                @if (filled($caseStudy->client_name))
                                    <p class="mb-2.5 text-[12px] font-semibold uppercase leading-[1.4] tracking-[0.16em] text-gold-text dark:text-gold">
                                        {{ __('site.common.client') }}: {{ $caseStudy->client_name }}
                                    </p>
                                @endif

                                <h3 class="mb-3 font-heading text-[24px] font-normal leading-[1.25]">{{ $caseStudy->title }}</h3>

                                <p class="mb-4 text-[15px] leading-[1.6] text-muted line-clamp-2 dark:text-footer-muted">{{ $caseStudy->description }}</p>

                                <span class="mt-auto inline-flex min-h-11 items-center gap-1.5 text-[15px] font-semibold leading-none underline decoration-1 underline-offset-4 group-hover:decoration-gold">
                                    {{ __('site.common.view_detail') }}
                                    <span aria-hidden="true" class="transition-transform duration-150 group-hover:translate-x-0.5">&rarr;</span>
                                </span>
                            </a>
                        </article>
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
            <h2 class="mb-5 text-balance font-heading text-[clamp(24px,6.9vw,30px)] font-normal leading-[1.2] text-ivory md:text-[30px] md:leading-[1.15] desk:text-[40px]">
                {{ __('site.cta-band.heading_line1') }}<br class="md:hidden"> {{ __('site.cta-band.heading_line2') }}
            </h2>
            <p class="mb-8 max-w-[56ch] text-[17px] leading-[1.7] text-footer-text">{{ __('site.cta-band.subheadline') }}</p>
            <x-public.editorial-button
                :href="localized_route('contact')"
                data-ga-event="cta_click"
                data-ga-params="{{ json_encode(['cta' => 'service_detail_band']) }}"
            >
                {{ __('site.cta-band.button') }}
            </x-public.editorial-button>
        </div>
    </section>
@endsection