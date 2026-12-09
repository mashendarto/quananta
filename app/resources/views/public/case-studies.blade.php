@extends('publiclayouts.app')

@section('meta_title', __('site.case-studies.title'))
@section('meta_description', __('site.case-studies.subtitle'))

@push('head')
    @php
        $preloadCaseStudy = $caseStudies->first();
        $preloadImage = $preloadCaseStudy ? $preloadCaseStudy->firstMediaUrl('featured_image', 'card-wide', 'card') : '';
    @endphp
    @if($preloadImage)
        {{-- The first card image is the LCP element on mobile. Starting it from
             the head wins the request a place ahead of the webfonts. --}}
        <link rel="preload" as="image" href="{{ $preloadImage }}" fetchpriority="high">
    @endif
@endpush

@section('content')
    <section class="py-16 bg-white dark:bg-slate-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-10">
                <h1 class="font-heading text-4xl font-bold text-primary dark:text-white mb-4">{{ __('site.case-studies.title') }}</h1>
                <p class="text-slate-600 dark:text-slate-400 max-w-3xl mx-auto">{{ __('site.case-studies.subtitle') }}</p>
            </div>

            <form method="GET" action="{{ localized_route('case-studies') }}" class="max-w-3xl mx-auto mb-10" role="search">
                <div class="flex flex-col sm:flex-row gap-2">
                    <div class="flex-1">
                        <label for="case-search" class="sr-only">{{ __('site.case-studies.search_placeholder') }}</label>
                        <input type="search" id="case-search" name="q" value="{{ $search }}"
                               placeholder="{{ __('site.case-studies.search_placeholder') }}"
                               class="w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-800 focus:border-accent-800 focus:ring-2 focus:ring-accent-800 dark:focus:border-accent dark:focus:ring-accent">
                    </div>
                    <div>
                        <label for="case-service" class="sr-only">{{ __('site.case-studies.service_filter') }}</label>
                        <select id="case-service" name="service"
                                class="w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-800 focus:border-accent-800 focus:ring-2 focus:ring-accent-800 dark:focus:border-accent dark:focus:ring-accent">
                            <option value="">{{ __('site.case-studies.all_services') }}</option>
                            @foreach($services as $serviceOption)
                                <option value="{{ $serviceOption->slug }}" @selected($serviceFilter === $serviceOption->slug)>
                                    {{ $serviceOption->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="bg-primary text-white px-5 py-2 rounded-lg hover:bg-primary-600 transition">
                        {{ __('site.case-studies.search_button') }}
                    </button>
                    @if($search !== '' || $serviceFilter !== '')
                        <a href="{{ localized_route('case-studies') }}"
                           class="px-4 py-2 rounded-lg border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 text-center">
                            {{ __('site.case-studies.clear_search') }}
                        </a>
                    @endif
                </div>
                @if($search !== '')
                    <p class="mt-3 text-sm text-slate-600 dark:text-slate-400" aria-live="polite">
                        {{ __('site.case-studies.results_for', ['term' => $search]) }}
                    </p>
                @endif
            </form>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($caseStudies as $caseStudy)
                    @php($image = $caseStudy->firstMediaUrl('featured_image', 'card-wide', 'card'))
                    <div class="bg-slate-50 dark:bg-slate-800 rounded-xl overflow-hidden hover:shadow-lg transition-shadow flex flex-col">
                        @if($image)
                            {{-- The first card sits in the first viewport on most phones, so it
                                 is the LCP element; lazy loading it delayed LCP by a full
                                 round trip (Lighthouse lcp-discovery-insight). The card-wide
                                 conversion is pre-cropped to the band's 2.4:1 ratio. --}}
                            <img src="{{ $image }}" alt="{{ $caseStudy->title }}"
                                 width="720" height="300"
                                 @if($loop->first) fetchpriority="high" @else loading="lazy" fetchpriority="low" @endif
                                 decoding="async"
                                 class="w-full h-40 object-cover">
                        @endif
                        <div class="p-6 flex-1 flex flex-col">
                            <h2 class="font-heading text-xl font-semibold text-primary dark:text-white mb-2">{{ $caseStudy->title }}</h2>
                            @if($caseStudy->client_name)
                                <p class="text-sm text-slate-500 dark:text-slate-400 mb-2">{{ __('site.common.client') }}: {{ $caseStudy->client_name }}</p>
                            @endif
                            <p class="text-slate-600 dark:text-slate-400 text-sm mb-4 flex-1">{{ Str::limit($caseStudy->description, 120) }}</p>
                            <a href="{{ localized_route('case-studies.show', $caseStudy) }}" class="text-sm font-semibold text-primary dark:text-accent hover:underline">
                                {{ __('site.common.view_detail') }} →
                            </a>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-slate-600 dark:text-slate-400 md:col-span-2 lg:col-span-3">{{ __('site.common.empty') }}</p>
                @endforelse
            </div>

            <div class="mt-10">
                {{ $caseStudies->links() }}
            </div>
        </div>
    </section>
@endsection
