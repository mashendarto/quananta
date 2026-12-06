@extends('publiclayouts.app')

@section('meta_title', $page?->seo_title ?? __('site.about.title'))
@section('meta_description', $page?->seo_description ?? __('site.about.subtitle'))

@section('content')
    <section class="py-16 bg-white dark:bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h1 class="text-4xl font-bold text-gray-900 dark:text-gray-100 mb-4">
                    {{ $page->title ?? __('site.about.title') }}
                </h1>
                <p class="text-gray-600 dark:text-gray-400 max-w-3xl mx-auto">
                    {{ $page->excerpt ?? __('site.about.subtitle') }}
                </p>
            </div>

            @if(filled($renderedContent))
                <div class="prose prose-lg max-w-none text-gray-800 dark:text-gray-200">
                    {!! $renderedContent !!}
                </div>
            @else
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100 mb-4">{{ __('site.about.vision_title') }}</h2>
                        <p class="text-gray-600 dark:text-gray-400 mb-6">{{ __('site.about.vision') }}</p>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-2">{{ __('site.about.team_title') }}</h3>
                        <p class="text-gray-600 dark:text-gray-400">{{ __('site.about.team_intro') }}</p>
                    </div>
                    <div class="bg-gray-100 dark:bg-gray-800 rounded-xl p-8">
                        <div class="text-center">
                            <div class="text-blue-600 dark:text-blue-400 mb-4">
                                <svg class="h-24 w-24 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 dark:text-gray-100 mb-2">Quananta</h3>
                            <p class="text-gray-600 dark:text-gray-400">Financial Consulting</p>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
