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
    {{-- HERO --}}
    <section class="bg-primary py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <a href="{{ localized_route('services') }}" class="text-sm text-slate-400 hover:text-accent">
                ← {{ __('site.services.back_to_services') }}
            </a>
            <div class="mt-6 max-w-3xl">
                <h1 class="font-heading text-4xl sm:text-5xl font-bold text-white mb-4">{{ $service->title }}</h1>
                @if($service->short_description)
                    <p class="text-slate-300 text-lg leading-relaxed">{{ $service->short_description }}</p>
                @endif
                <div class="mt-8 flex flex-wrap items-center gap-3">
                    <a href="{{ localized_route('contact') }}" class="inline-block bg-accent text-primary font-semibold px-6 py-3 rounded-lg hover:opacity-90 transition">
                        {{ __('site.cta-band.button') }}
                    </a>
                    <span class="text-sm text-slate-400 ms-2">{{ __('site.services.share') }}:</span>
                    <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(url()->current()) }}"
                       target="_blank" rel="noopener noreferrer" aria-label="{{ __('site.services.share_linkedin') }}"
                       class="text-sm text-slate-300 hover:text-accent underline">
                        LinkedIn
                    </a>
                    <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($service->title) }}"
                       target="_blank" rel="noopener noreferrer" aria-label="{{ __('site.services.share_x') }}"
                       class="text-sm text-slate-300 hover:text-accent underline">
                        X
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- CONTENT BLOCKS --}}
    <section class="py-16 bg-white dark:bg-slate-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if(filled($renderedContent))
                <div class="prose prose-lg max-w-none text-slate-700 dark:text-slate-300">
                    {!! $renderedContent !!}
                </div>
            @else
                <p class="text-slate-600 dark:text-slate-400">{{ __('site.common.empty') }}</p>
            @endif
        </div>
    </section>

    {{-- RELATED CASE STUDIES --}}
    @if($relatedCaseStudies->isNotEmpty())
        <section class="py-16 bg-slate-50 dark:bg-slate-950">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h2 class="font-heading text-2xl font-bold text-primary dark:text-white mb-8">{{ __('site.services.related_cases') }}</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($relatedCaseStudies as $caseStudy)
                        @php($image = $caseStudy->firstMediaUrl('featured_image', 'card'))
                        <div class="bg-white dark:bg-slate-800 rounded-xl overflow-hidden hover:shadow-lg transition-shadow">
                            @if($image)
                                <img src="{{ $image }}" alt="{{ $caseStudy->title }}"
                                     width="800" height="400" loading="lazy" decoding="async"
                                     class="w-full h-40 object-cover">
                            @endif
                            <div class="p-6">
                                <h3 class="font-heading text-lg font-semibold text-primary dark:text-white mb-2">{{ $caseStudy->title }}</h3>
                                <p class="text-slate-600 dark:text-slate-400 text-sm mb-4">{{ Str::limit($caseStudy->short_description, 100) }}</p>
                                <a href="{{ localized_route('case-studies.show', $caseStudy) }}" class="text-sm font-semibold text-primary dark:text-accent hover:underline">
                                    {{ __('site.common.view_detail') }} →
                                </a>
                            </div>
                        </div>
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
