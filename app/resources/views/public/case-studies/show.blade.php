@extends('publiclayouts.app')

@section('meta_title', $caseStudy->title)
@section('meta_description', $caseStudy->short_description ?? '')

@section('content')
    <section class="py-16 bg-white dark:bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h1 class="text-4xl font-bold text-gray-900 dark:text-gray-100 mb-4">{{ $caseStudy->title }}</h1>
                @if($caseStudy->client_name)
                    <p class="text-gray-600 dark:text-gray-400">{{ __('site.common.client') }}: {{ $caseStudy->client_name }}</p>
                @endif
            </div>
            <div class="prose prose-lg max-w-none text-gray-800 dark:text-gray-200">
                {!! $renderedContent !!}
            </div>
        </div>
    </section>
@endsection