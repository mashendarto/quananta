@extends('publiclayouts.app')

@section('meta_title', $service->meta_title ?? $service->title)
@section('meta_description', $service->meta_description ?? Str::limit(strip_tags($service->short_description ?? ''), 160))

@section('content')
    <section class="py-16 bg-white dark:bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h1 class="text-4xl font-bold text-gray-900 dark:text-gray-100 mb-4">{{ $service->title }}</h1>
                @if($service->meta_description)
                    <p class="text-gray-600 dark:text-gray-400 max-w-3xl mx-auto">{{ $service->meta_description }}</p>
                @endif
            </div>
            <div class="prose prose-lg max-w-none text-gray-800 dark:text-gray-200">
                {!! $renderedContent !!}
            </div>
        </div>
    </section>
@endsection