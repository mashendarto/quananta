@extends('publiclayouts.app')

@section('meta_title', $caseStudy->seo_title)
@section('meta_description', $caseStudy->seo_description)
@section('ga_event', 'case_study_view')
@section('ga_event_params', json_encode(['case_study_id' => $caseStudy->id, 'case_study_slug' => $caseStudy->slug]))
@if($caseStudy->hasMedia('featured_image'))
    @section('og_image', $caseStudy->getFirstMediaUrl('featured_image'))
@endif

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
    {{-- HERO --}}
    <section class="bg-primary py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <a href="{{ localized_route('case-studies') }}" class="text-sm text-slate-400 hover:text-accent">
                ← {{ __('site.case-studies.back_to_list') }}
            </a>
            <div class="mt-6 max-w-3xl">
                <h1 class="font-heading text-4xl sm:text-5xl font-bold text-white mb-4">{{ $caseStudy->title }}</h1>
                @if($caseStudy->description)
                    <p class="text-slate-300 text-lg leading-relaxed">{{ Str::limit($caseStudy->description, 220) }}</p>
                @endif
                <dl class="mt-8 flex flex-wrap gap-x-10 gap-y-4">
                    @if($caseStudy->client_name)
                        <div>
                            <dt class="text-xs uppercase tracking-wide text-slate-500">{{ __('site.common.client') }}</dt>
                            <dd class="text-white font-semibold">{{ $caseStudy->client_name }}</dd>
                        </div>
                    @endif
                    @if($caseStudy->project_duration)
                        <div>
                            <dt class="text-xs uppercase tracking-wide text-slate-500">{{ __('site.case-studies.duration') }}</dt>
                            <dd class="text-white font-semibold">{{ $caseStudy->project_duration }}</dd>
                        </div>
                    @endif
                    @if($caseStudy->project_value)
                        <div>
                            <dt class="text-xs uppercase tracking-wide text-slate-500">{{ __('site.case-studies.project_value') }}</dt>
                            <dd class="text-white font-semibold">{{ $caseStudy->project_value }}</dd>
                        </div>
                    @endif
                </dl>
            </div>
        </div>
    </section>

    {{-- STORY --}}
    <section class="py-16 bg-white dark:bg-slate-900">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            @if($caseStudy->description)
                <div class="prose prose-lg max-w-none text-slate-700 dark:text-slate-300">
                    {!! nl2br(e($caseStudy->description)) !!}
                </div>
            @else
                <p class="text-slate-600 dark:text-slate-400">{{ __('site.common.empty') }}</p>
            @endif
        </div>
    </section>

    {{-- RESULTS / METRICS --}}
    @if(count($results))
        <section class="py-16 bg-slate-50 dark:bg-slate-950">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h2 class="font-heading text-2xl font-bold text-primary dark:text-white mb-8">{{ __('site.case-studies.results_title') }}</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($results as $key => $value)
                        @continue(! is_scalar($value))
                        <div class="bg-white dark:bg-slate-800 rounded-xl p-6 border-t-4 border-accent">
                            @if(! is_int($key))
                                <p class="text-xs uppercase tracking-wide text-slate-500 dark:text-slate-400 mb-1">{{ Str::headline($key) }}</p>
                            @endif
                            <p class="font-heading text-lg font-semibold text-primary dark:text-white">{{ $value }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- GALLERY --}}
    @if($gallery->isNotEmpty())
        <section class="py-16 bg-white dark:bg-slate-900">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($gallery as $media)
                        <img src="{{ $media->getAvailableUrl(['card']) }}"
                             alt="{{ $media->getCustomProperty('alt', $caseStudy->title) }}"
                             width="800" height="560" loading="lazy" decoding="async"
                             class="w-full h-56 object-cover rounded-xl">
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- RELATED SERVICES --}}
    @if($relatedServices->isNotEmpty())
        <section class="py-16 bg-slate-50 dark:bg-slate-950">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h2 class="font-heading text-2xl font-bold text-primary dark:text-white mb-6">{{ __('site.case-studies.related_services') }}</h2>
                <div class="flex flex-wrap gap-3">
                    @foreach($relatedServices as $relatedService)
                        <a href="{{ localized_route('services.show', $relatedService) }}"
                           class="px-4 py-2 rounded-full border border-slate-300 dark:border-slate-600 text-sm text-primary dark:text-slate-300 hover:border-accent hover:text-accent transition">
                            {{ $relatedService->title }}
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- CTA --}}
    <section class="py-16 bg-white dark:bg-slate-900">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="font-heading text-2xl font-bold text-primary dark:text-white mb-3">{{ __('site.cta-band.heading') }}</h2>
            <p class="text-slate-600 dark:text-slate-400 mb-6">{{ __('site.cta-band.subheadline') }}</p>
            <a href="{{ localized_route('contact') }}" class="inline-block bg-primary text-white font-semibold px-6 py-3 rounded-lg hover:bg-primary-600 transition">
                {{ __('site.cta-band.button') }}
            </a>
        </div>
    </section>
@endsection
