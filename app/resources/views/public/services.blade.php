@extends('publiclayouts.app')

@section('meta_title', __('site.services.title'))
@section('meta_description', __('site.services.subtitle'))

@push('head')
    {{-- The decorative band is the largest element above the fold on phones,
         so it becomes the LCP image. Preloading it starts the fetch while the
         render-blocking CSS is still downloading. --}}
    <link rel="preload" as="image" href="{{ asset(config('site.services_index_band')) }}" fetchpriority="high">

    <script type="application/ld+json" nonce="{{ $cspNonce }}">
        {!! json_encode([
            '@'.'context' => 'https://schema.org',
            '@type' => 'ItemList',
            'name' => __('site.services.title'),
            'itemListElement' => $services->values()->map(fn ($service, $index) => [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'item' => [
                    '@type' => 'Service',
                    'name' => $service->title,
                    'description' => $service->short_description,
                    'url' => localized_route('services.show', $service),
                    'provider' => [
                        '@type' => 'Organization',
                        'name' => config('app.name', 'Quananta'),
                    ],
                ],
            ])->all(),
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}
    </script>
@endpush

@section('content')
    {{-- ===================================================================== --}}
    {{-- MASTHEAD — asymmetric 7/5: H1 left, subhead bottom-aligned right      --}}
    {{-- ===================================================================== --}}
    <section data-section="page-hero" class="bg-ink py-16 text-ivory md:py-[88px] md:pb-16">
        <div class="mx-auto w-full max-w-[1280px] px-5 md:px-6 desk:px-12">
            <div class="grid gap-4 desk:grid-cols-12 desk:items-end desk:gap-x-8">
                <h1 class="text-balance font-heading text-[36px] font-normal leading-[1.14] tracking-[-0.02em] text-ivory md:text-[40px] md:leading-[1.12] lg:text-[48px] lg:leading-[1.08] desk:col-span-7 desk:text-[56px]">
                    {{ __('site.services.title') }}
                </h1>
                <p class="max-w-[46ch] text-[17px] leading-[1.6] text-footer-text md:text-[20px] md:leading-[1.45] desk:col-span-4 desk:col-start-9">
                    {{ __('site.services.subtitle') }}
                </p>
            </div>

            <hr class="mt-8 h-px border-0 bg-footer-line md:mt-12">
        </div>
    </section>

    {{-- ===================================================================== --}}
    {{-- SEARCH — real GET form; works without JavaScript                      --}}
    {{-- ===================================================================== --}}
    <section data-section="search" class="bg-ivory py-9 text-ink dark:bg-ink dark:text-slate-100">
        <div class="mx-auto w-full max-w-[1280px] px-5 md:px-6 desk:px-12">
            <form method="GET" action="{{ localized_route('services') }}" role="search"
                  class="flex flex-wrap items-center gap-x-4 gap-y-2">
                <label for="service-search" class="sr-only">{{ __('site.services.search_placeholder') }}</label>
                <input type="search" id="service-search" name="q" value="{{ $search }}"
                       placeholder="{{ __('site.services.search_placeholder') }}"
                       class="h-12 w-full max-w-[480px] rounded-[2px] border border-line-strong bg-paper px-4 text-base font-normal text-ink placeholder:text-muted dark:border-footer-line dark:bg-ink-soft dark:text-slate-100 dark:placeholder:text-footer-muted">
                <button type="submit"
                        class="group inline-flex min-h-11 items-center gap-1.5 text-[15px] font-semibold leading-none text-gold-text underline decoration-1 underline-offset-4 transition-colors hover:text-ink dark:text-gold dark:hover:text-ivory">
                    {{ __('site.services.search_button') }}
                    <span aria-hidden="true" class="inline-block transition-transform duration-150 group-hover:translate-x-0.5">→</span>
                </button>
                @if($search !== '')
                    <a href="{{ localized_route('services') }}"
                       class="inline-flex min-h-11 items-center px-2 text-sm font-semibold text-ink underline decoration-1 underline-offset-4 dark:text-slate-100">
                        {{ __('site.services.clear_search') }}
                    </a>
                @endif
            </form>

            @if($search !== '')
                <p class="mt-4 text-[15px] leading-[1.5] text-muted dark:text-footer-muted" aria-live="polite">
                    {{ __('site.services.results_for', ['term' => $search]) }}
                </p>
            @endif
        </div>
    </section>

    {{-- ===================================================================== --}}
    {{-- IMAGE BAND — decorative 3:1 architecture strip (16:9 on phones)        --}}
    {{-- No caption, no people, no text: it is texture between the two blocks.  --}}
    {{-- ===================================================================== --}}
    <section data-section="image-band" class="bg-paper pt-16 dark:bg-night">
        <div class="mx-auto w-full max-w-[1280px] px-5 md:px-6 desk:px-12">
            <img src="{{ asset(config('site.services_index_band')) }}"
                 alt=""
                 width="1200"
                 height="400"
                 fetchpriority="high"
                 decoding="async"
                 class="block aspect-[16/9] w-full object-cover md:aspect-[3/1]">
        </div>
    </section>

    @if($services->isNotEmpty())
        {{-- ================================================================= --}}
        {{-- SERVICE INDEX — editorial rows, 6/6 split, stack below 768          --}}
        {{-- ================================================================= --}}
        <section data-section="service-grid" class="bg-paper pb-24 pt-[72px] text-ink dark:bg-night dark:text-slate-100">
            <div class="mx-auto w-full max-w-[1280px] px-5 md:px-6 desk:px-12">
                <ol class="list-none">
                    @foreach($services as $service)
                        <li class="grid gap-3 border-t border-line pt-7 pb-8 text-left dark:border-footer-line md:grid-cols-2 md:gap-x-8 desk:grid-cols-12 desk:gap-x-12">
                            <div class="desk:col-span-6">
                                <p class="mb-3.5 font-sans text-[13px] font-semibold uppercase leading-[1.2] tracking-[0.16em] tabular-nums text-gold-text dark:text-gold">
                                    {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                                </p>
                                <h2 class="font-heading text-[22px] font-normal leading-[1.22] text-ink dark:text-slate-100 md:text-[26px] desk:text-[30px]">
                                    {{ $service->title }}
                                </h2>
                            </div>

                            <div class="desk:col-span-6 md:pt-[30px]">
                                <p class="mb-4 max-w-[46ch] text-[17px] leading-[1.65] text-muted dark:text-footer-muted md:mb-5">
                                    {{ $service->short_description }}
                                </p>
                                <a href="{{ localized_route('services.show', $service) }}"
                                   class="group inline-flex min-h-11 items-center gap-1.5 text-base font-semibold leading-none text-ink underline decoration-1 underline-offset-4 transition-colors hover:text-gold-text hover:decoration-gold-text dark:text-slate-100 dark:hover:text-gold dark:hover:decoration-gold">
                                    {{ __('site.common.learn_more') }}
                                    <span aria-hidden="true" class="inline-block transition-transform duration-150 group-hover:translate-x-0.5">→</span>
                                </a>
                            </div>
                        </li>
                    @endforeach
                </ol>

                {{-- Closing gold rule: 48 × 2, 24 px below the final row. --}}
                <div class="mt-6 h-0.5 w-12 bg-gold" aria-hidden="true"></div>
            </div>
        </section>
    @else
        <section data-section="empty-state" class="bg-paper pb-24 pt-[72px] text-ink dark:bg-night dark:text-slate-100">
            <div class="mx-auto w-full max-w-[1280px] px-5 md:px-6 desk:px-12">
                <p class="mb-3 text-[17px] leading-[1.65] text-muted dark:text-footer-muted">
                    {{ __('site.common.empty') }}
                </p>
                @if($search !== '')
                    <a href="{{ localized_route('services') }}"
                       class="inline-flex min-h-11 items-center text-[15px] font-semibold text-ink underline decoration-1 underline-offset-4 dark:text-slate-100">
                        {{ __('site.services.clear_search') }}
                    </a>
                @endif
            </div>
        </section>
    @endif
@endsection