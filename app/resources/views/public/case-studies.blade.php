@extends('publiclayouts.app')

@section('meta_title', __('site.case-studies.title'))
@section('meta_description', __('site.case-studies.subtitle'))

@push('head')
    @php
        $preloadCaseStudy = $caseStudies->first();
        $preloadImage = $preloadCaseStudy ? $preloadCaseStudy->firstMediaUrl('featured_image', 'card-frame', 'card') : '';
    @endphp
    @if($preloadImage)
        {{-- The first card image is the LCP element on most phones. Starting it
             from the head wins the request a place ahead of the webfonts. --}}
        <link rel="preload" as="image" href="{{ $preloadImage }}" fetchpriority="high">
    @endif
@endpush

@section('content')
    @php
        $hasFilter = $search !== '' || $serviceFilter !== '';
    @endphp

    {{-- ===================================================================== --}}
    {{-- HERO — navy masthead, type only                                         --}}
    {{-- ===================================================================== --}}
    <section data-section="page-hero" class="bg-ink pb-14 pt-16 text-ivory min-[769px]:pb-[72px] min-[769px]:pt-[88px]">
        <div class="mx-auto w-full max-w-[1280px] px-5 md:px-6 desk:px-12">
            <h1 class="mb-5 font-heading text-[36px] font-normal leading-[1.08] tracking-[-0.02em] text-ivory md:text-[40px] lg:text-[48px] desk:text-[56px] xl:text-[64px]">
                {{ __('site.case-studies.title') }}
            </h1>
            <p class="max-w-[680px] text-[20px] leading-[1.55] text-footer-text">
                {{ __('site.case-studies.subtitle') }}
            </p>
            <hr class="mt-14 h-px border-0 bg-footer-line" aria-hidden="true">
        </div>
    </section>

    {{-- ===================================================================== --}}
    {{-- FILTER — ivory GET form; works without JavaScript                       --}}
    {{-- ===================================================================== --}}
    <section data-section="filter-bar" class="bg-ivory py-10 text-ink dark:bg-ink dark:text-slate-100">
        <div class="mx-auto w-full max-w-[1280px] px-5 md:px-6 desk:px-12">
            <form method="GET" action="{{ localized_route('case-studies') }}" role="search"
                  class="flex flex-wrap items-center gap-3">
                <label for="case-search" class="sr-only">{{ __('site.case-studies.search_placeholder') }}</label>
                <input type="search" id="case-search" name="q" value="{{ $search }}"
                       placeholder="{{ __('site.case-studies.search_placeholder') }}"
                       class="h-12 w-full rounded-[2px] border border-line-strong bg-paper px-4 text-[15px] font-normal text-ink placeholder:text-muted dark:border-footer-line dark:bg-ink-soft dark:text-slate-100 dark:placeholder:text-footer-muted min-[641px]:w-[360px] min-[641px]:max-[1024px]:min-w-0 min-[641px]:max-[1024px]:flex-1">

                <label for="case-service" class="sr-only">{{ __('site.case-studies.service_filter') }}</label>
                <select id="case-service" name="service"
                        class="h-12 w-full rounded-[2px] border border-line-strong bg-paper px-4 text-[15px] font-normal text-ink dark:border-footer-line dark:bg-ink-soft dark:text-slate-100 min-[641px]:w-[280px]">
                    <option value="">{{ __('site.case-studies.all_services') }}</option>
                    @foreach($services as $serviceOption)
                        <option value="{{ $serviceOption->slug }}" @selected($serviceFilter === $serviceOption->slug)>
                            {{ $serviceOption->title }}
                        </option>
                    @endforeach
                </select>

                <button type="submit"
                        class="inline-flex h-12 w-full items-center justify-center rounded-[2px] bg-gold px-8 text-[15px] font-semibold leading-none text-ink transition-colors hover:bg-accent-600 min-[641px]:w-auto">
                    {{ __('site.case-studies.search_button') }}
                </button>

                @if($hasFilter)
                    <a href="{{ localized_route('case-studies') }}"
                       class="ml-2 inline-flex min-h-11 items-center text-[15px] font-medium text-muted underline decoration-1 underline-offset-4 transition-colors hover:text-ink dark:text-footer-muted dark:hover:text-ivory">
                        {{ __('site.case-studies.clear_search') }}
                    </a>
                @endif
            </form>

            @if($search !== '')
                <p class="mt-4 text-[15px] leading-[1.5] text-muted dark:text-footer-muted" aria-live="polite">
                    {{ __('site.case-studies.results_for', ['term' => $search]) }}
                </p>
            @endif
        </div>
    </section>

    {{-- ===================================================================== --}}
    {{-- CASE GRID — 3:2 media cards; client kicker above the title              --}}
    {{-- ===================================================================== --}}
    <section data-section="case-grid" class="bg-paper pb-[88px] pt-16 text-ink dark:bg-night dark:text-slate-100 min-[769px]:pb-[120px] min-[769px]:pt-24">
        <div class="mx-auto w-full max-w-[1280px] px-5 md:px-6 desk:px-12">
            @if($caseStudies->isNotEmpty())
                <div class="grid grid-cols-1 gap-x-8 gap-y-12 min-[768px]:grid-cols-2 min-[1025px]:grid-cols-3 min-[1025px]:gap-y-14">
                    @foreach($caseStudies as $caseStudy)
                        @php($image = $caseStudy->firstMediaUrl('featured_image', 'card-frame', 'card'))
                        <article class="flex flex-col">
                            @if($image)
                                {{-- The first card is the LCP candidate on phones, so it
                                     is eager and high priority; the rest stay lazy. The
                                     card-frame conversion is pre-cropped to 3:2 so the
                                     browser never downloads pixels the slot discards. --}}
                                <img src="{{ $image }}"
                                     alt="{{ $caseStudy->title }}"
                                     width="640"
                                     height="427"
                                     @if($loop->first) fetchpriority="high" @else loading="lazy" fetchpriority="low" @endif
                                     decoding="async"
                                     class="mb-5 block aspect-[3/2] w-full border border-line object-cover dark:border-footer-line">
                            @endif

                            @if(filled($caseStudy->client_name))
                                <p class="mb-2.5 text-[12px] font-semibold uppercase leading-[1.4] tracking-[0.16em] text-gold-text dark:text-gold">
                                    {{ __('site.common.client') }}: {{ $caseStudy->client_name }}
                                </p>
                            @endif

                            <h2 class="mb-3 text-balance font-heading text-[26px] font-normal leading-[1.25] text-ink dark:text-slate-100">
                                {{ $caseStudy->title }}
                            </h2>

                            @if(filled($caseStudy->hero_summary))
                                <p class="mb-4 line-clamp-3 text-[16px] leading-[1.6] text-muted dark:text-footer-muted">
                                    {{ $caseStudy->hero_summary }}
                                </p>
                            @endif

                            <a href="{{ localized_route('case-studies.show', $caseStudy) }}"
                               class="group mt-auto inline-flex min-h-11 items-center gap-1.5 text-base font-medium leading-none text-ink underline decoration-1 underline-offset-4 transition-colors hover:text-gold-text hover:decoration-gold-text dark:text-slate-100 dark:hover:text-gold dark:hover:decoration-gold">
                                {{ __('site.common.view_detail') }}
                                <span aria-hidden="true" class="inline-block transition-transform duration-150 group-hover:translate-x-0.5">→</span>
                            </a>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="py-12">
                    <p class="mb-3 text-[17px] leading-[1.65] text-muted dark:text-footer-muted">
                        {{ __('site.common.empty') }}
                    </p>
                    @if($hasFilter)
                        <a href="{{ localized_route('case-studies') }}"
                           class="inline-flex min-h-11 items-center text-[15px] font-medium text-ink underline decoration-1 underline-offset-4 transition-colors hover:text-gold-text dark:text-slate-100 dark:hover:text-gold">
                            {{ __('site.case-studies.clear_search') }}
                        </a>
                    @endif
                </div>
            @endif
        </div>
    </section>

    {{-- ===================================================================== --}}
    {{-- PAGINATION — editorial rule, Indonesian labels                          --}}
    {{-- ===================================================================== --}}
    @if($caseStudies->hasPages())
        <section data-section="pagination" class="bg-paper pb-16 dark:bg-night">
            <div class="mx-auto w-full max-w-[1280px] px-5 md:px-6 desk:px-12">
                <nav aria-label="{{ __('site.case-studies.pagination_label') }}"
                     class="flex flex-wrap items-center gap-x-6 gap-y-1 border-t border-line pt-8 dark:border-footer-line">
                    @if($caseStudies->onFirstPage())
                        <span aria-disabled="true" class="inline-flex min-h-11 items-center text-[15px] font-medium text-muted dark:text-footer-muted">
                            {{ __('site.case-studies.pagination_previous') }}
                        </span>
                    @else
                        <a rel="prev" href="{{ $caseStudies->previousPageUrl() }}"
                           class="inline-flex min-h-11 items-center text-[15px] font-medium text-ink transition-colors hover:text-gold-text dark:text-slate-100 dark:hover:text-gold">
                            {{ __('site.case-studies.pagination_previous') }}
                        </a>
                    @endif

                    @foreach($caseStudies->getUrlRange(1, $caseStudies->lastPage()) as $pageNumber => $pageUrl)
                        @if($pageNumber === $caseStudies->currentPage())
                            <a href="{{ $pageUrl }}" aria-current="page"
                               class="inline-flex min-h-11 items-center text-[15px] font-semibold text-ink underline decoration-2 underline-offset-4 decoration-gold dark:text-slate-100">
                                {{ $pageNumber }}
                            </a>
                        @else
                            <a href="{{ $pageUrl }}"
                               class="inline-flex min-h-11 items-center text-[15px] font-medium text-ink transition-colors hover:text-gold-text hover:underline hover:decoration-gold dark:text-slate-100 dark:hover:text-gold">
                                {{ $pageNumber }}
                            </a>
                        @endif
                    @endforeach

                    @if($caseStudies->hasMorePages())
                        <a rel="next" href="{{ $caseStudies->nextPageUrl() }}"
                           class="group inline-flex min-h-11 items-center gap-1.5 text-[15px] font-medium text-ink transition-colors hover:text-gold-text dark:text-slate-100 dark:hover:text-gold">
                            {{ __('site.case-studies.pagination_next') }}
                            <span aria-hidden="true" class="inline-block transition-transform duration-150 group-hover:translate-x-0.5">→</span>
                        </a>
                    @else
                        <span aria-disabled="true" class="inline-flex min-h-11 items-center gap-1.5 text-[15px] font-medium text-muted dark:text-footer-muted">
                            {{ __('site.case-studies.pagination_next') }}
                            <span aria-hidden="true">→</span>
                        </span>
                    @endif
                </nav>
            </div>
        </section>
    @endif
@endsection
