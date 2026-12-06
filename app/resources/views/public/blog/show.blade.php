@extends('publiclayouts.app')

@section('meta_title', $post->meta_title ?? $post->title)
@section('meta_description', $post->meta_description ?? Str::limit(strip_tags($post->excerpt ?? ''), 160))

@section('content')
    <section class="py-16 bg-white dark:bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <article class="max-w-none">
                @php($image = $post->getFirstMediaUrl('featured_image'))
                @if($image)
                    <img src="{{ $image }}" alt="{{ $post->title }}" class="w-full rounded-xl mb-8">
                @endif
                <h1 class="text-4xl font-bold text-gray-900 dark:text-gray-100 mb-4">{{ $post->title }}</h1>
                @if($post->excerpt)
                    <p class="text-xl text-gray-600 dark:text-gray-400 mb-8">{{ $post->excerpt }}</p>
                @endif
                <div class="prose prose-lg max-w-none text-gray-800 dark:text-gray-200">
                    {!! $renderedContent !!}
                </div>
            </article>
        </div>
    </section>
@endsection