@extends('publiclayouts.app')

@section('meta_title', $page->meta_title ?? $page->title)
@section('meta_description', $page->meta_description ?? Str::limit(strip_tags($page->excerpt ?? ''), 160))

@section('content')
    <section class="py-16 bg-white dark:bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <article class="max-w-none">
                @if($page->featured_image)
                    <img src="{{ $page->featured_image }}" alt="{{ $page->title }}" class="w-full rounded-xl mb-8">
                @endif
                @if($page->title)
                    <h1 class="text-4xl font-bold text-gray-900 dark:text-gray-100 mb-4">{{ $page->title }}</h1>
                @endif
                @if($page->excerpt)
                    <p class="text-xl text-gray-600 dark:text-gray-400 mb-8">{{ $page->excerpt }}</p>
                @endif
                <div class="prose prose-lg max-w-none text-gray-800 dark:text-gray-200">
                    {!! $renderedContent !!}
                </div>
            </article>
        </div>
    </section>
@endsection