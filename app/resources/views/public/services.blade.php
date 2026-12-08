@extends('publiclayouts.app')

@section('meta_title', __('site.services.title'))
@section('meta_description', __('site.services.subtitle'))

@push('head')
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
    <section class="py-16 bg-white dark:bg-slate-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-10">
                <h1 class="font-heading text-4xl font-bold text-primary dark:text-white mb-4">{{ __('site.services.title') }}</h1>
                <p class="text-slate-600 dark:text-slate-400 max-w-3xl mx-auto">{{ __('site.services.subtitle') }}</p>
            </div>

            <form method="GET" action="{{ localized_route('services') }}" class="max-w-xl mx-auto mb-10" role="search">
                <div class="flex gap-2">
                    <div class="flex-1">
                        <label for="service-search" class="sr-only">{{ __('site.services.search_placeholder') }}</label>
                        <input type="search" id="service-search" name="q" value="{{ $search }}"
                               placeholder="{{ __('site.services.search_placeholder') }}"
                               class="w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-800 focus:border-accent-800 focus:ring-2 focus:ring-accent-800 dark:focus:border-accent dark:focus:ring-accent">
                    </div>
                    <button type="submit" class="bg-primary text-white px-5 py-2 rounded-lg hover:bg-primary-600 transition">
                        {{ __('site.services.search_button') }}
                    </button>
                    @if($search !== '')
                        <a href="{{ localized_route('services') }}"
                           class="px-4 py-2 rounded-lg border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800">
                            {{ __('site.services.clear_search') }}
                        </a>
                    @endif
                </div>
                @if($search !== '')
                    <p class="mt-3 text-sm text-slate-600 dark:text-slate-400" aria-live="polite">
                        {{ __('site.services.results_for', ['term' => $search]) }}
                    </p>
                @endif
            </form>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($services as $service)
                    <div class="bg-slate-50 dark:bg-slate-800 rounded-xl p-6 hover:shadow-lg transition-shadow border-t-4 border-accent">
                        <h2 class="font-heading text-xl font-semibold text-primary dark:text-white mb-2">{{ $service->title }}</h2>
                        <p class="text-slate-600 dark:text-slate-400 mb-4">{{ $service->short_description }}</p>
                        <a href="{{ localized_route('services.show', $service) }}" class="text-sm font-semibold text-primary dark:text-accent hover:underline">
                            {{ __('site.common.learn_more') }} →
                        </a>
                    </div>
                @empty
                    <p class="text-center text-slate-600 dark:text-slate-400 md:col-span-2 lg:col-span-3">{{ __('site.common.empty') }}</p>
                @endforelse
            </div>
        </div>
    </section>
@endsection
