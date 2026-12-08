@extends('publiclayouts.app')

@section('meta_title', $post->seo_title)
@section('meta_description', $post->seo_description)
@if($post->hasMedia('featured_image'))
    @section('og_image', $post->getFirstMediaUrl('featured_image'))
@endif

<x-seo.breadcrumbs :items="[
    ['name' => __('site.nav.home'), 'url' => localized_route('home')],
    ['name' => __('site.nav.blog'), 'url' => localized_route('blog')],
    ['name' => $post->title, 'url' => localized_route('blog.show', $post)],
]" />

@push('head')
    <script type="application/ld+json" nonce="{{ $cspNonce }}">
        {!! json_encode([
            '@'.'context' => 'https://schema.org',
            '@type' => 'BlogPosting',
            'headline' => $post->title,
            'description' => $post->seo_description,
            'url' => localized_route('blog.show', $post),
            'mainEntityOfPage' => localized_route('blog.show', $post),
            'datePublished' => $post->published_at?->toIso8601String(),
            'dateModified' => $post->updated_at?->toIso8601String(),
            'author' => [
                '@type' => 'Person',
                'name' => $post->author?->name ?? config('app.name', 'Quananta'),
            ],
            'publisher' => [
                '@type' => 'Organization',
                'name' => config('app.name', 'Quananta'),
            ],
            'image' => $post->getFirstMediaUrl('featured_image') ?: null,
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}
    </script>
@endpush

@section('content')
    {{-- HERO --}}
    <section class="bg-primary py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <a href="{{ localized_route('blog') }}" class="text-sm text-slate-400 hover:text-accent">
                ← {{ __('site.blog.back_to_blog') }}
            </a>
            <h1 class="font-heading text-3xl sm:text-4xl lg:text-5xl font-bold text-white mt-6 mb-4">{{ $post->title }}</h1>
            <div class="flex flex-wrap items-center gap-x-6 gap-y-2 text-sm text-slate-400">
                @if($post->author)
                    <span>{{ __('site.blog.by_author', ['name' => $post->author->name]) }}</span>
                @endif
                @if($post->published_at)
                    <span>{{ __('site.blog.published_on', ['date' => $post->published_at->format('d M Y')]) }}</span>
                @endif
            </div>
        </div>
    </section>

    {{-- COVER --}}
    @php($image = $post->firstMediaUrl('featured_image', 'hero'))
    @php($coverSrcset = $post->mediaSrcset('featured_image', ['card' => 800, 'hero' => 1600]))
    @if($image)
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8">
            <img src="{{ $image }}" alt="{{ $post->title }}"
                 @if($coverSrcset) srcset="{{ $coverSrcset }}" sizes="(min-width: 896px) 896px, 100vw" @endif
                 width="1600" height="900" fetchpriority="high" decoding="async"
                 class="w-full h-auto rounded-xl shadow-lg">
        </div>
    @endif

    {{-- CONTENT --}}
    <article class="py-16 bg-white dark:bg-slate-900">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            @if($post->excerpt)
                <p class="text-xl text-slate-600 dark:text-slate-400 mb-8 leading-relaxed">{{ $post->excerpt }}</p>
            @endif

            @if(filled($renderedContent))
                <div class="prose prose-lg max-w-none text-slate-700 dark:text-slate-300">
                    {!! $renderedContent !!}
                </div>
            @else
                <p class="text-slate-600 dark:text-slate-400">{{ __('site.common.empty') }}</p>
            @endif

            @if(! empty($post->tags))
                <div class="mt-10 flex flex-wrap gap-2">
                    @foreach($post->tags as $tag)
                        <a href="{{ localized_route('blog.tag', ['tag' => Str::slug($tag)]) }}"
                           class="px-3 py-1 rounded-full bg-slate-100 dark:bg-slate-800 text-sm text-slate-600 dark:text-slate-300 hover:text-primary dark:hover:text-accent">
                            #{{ $tag }}
                        </a>
                    @endforeach
                </div>
            @endif

            <div class="mt-10 flex flex-wrap items-center gap-3">
                <span class="text-sm text-slate-500 dark:text-slate-400">{{ __('site.services.share') }}:</span>
                <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(url()->current()) }}"
                   target="_blank" rel="noopener noreferrer" aria-label="{{ __('site.services.share_linkedin') }}"
                   class="text-sm font-semibold text-primary dark:text-accent hover:underline">LinkedIn</a>
                <a href="https://x.com/intent/post?url={{ urlencode(url()->current()) }}&text={{ urlencode($post->title) }}"
                   target="_blank" rel="noopener noreferrer" aria-label="{{ __('site.services.share_x') }}"
                   class="text-sm font-semibold text-primary dark:text-accent hover:underline">X</a>
            </div>

            {{-- AUTHOR --}}
            @if($post->author)
                <div class="mt-12 flex items-center gap-4 bg-slate-50 dark:bg-slate-800 rounded-xl p-6">
                    <div class="w-14 h-14 rounded-full bg-primary text-white flex items-center justify-center font-heading text-xl font-bold">
                        {{ mb_substr($post->author->name, 0, 1) }}
                    </div>
                    <div>
                        <p class="font-heading font-semibold text-primary dark:text-white">{{ $post->author->name }}</p>
                        <p class="text-sm text-slate-600 dark:text-slate-400">{{ __('site.blog.title') }}</p>
                    </div>
                </div>
            @endif
        </div>
    </article>

    {{-- RELATED --}}
    @if($relatedPosts->isNotEmpty())
        <section class="py-16 bg-slate-50 dark:bg-slate-950">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h2 class="font-heading text-2xl font-bold text-primary dark:text-white mb-8">{{ __('site.blog.related_posts') }}</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    @foreach($relatedPosts as $related)
                        @php($relatedImage = $related->firstMediaUrl('featured_image', 'card'))
                        <article class="bg-white dark:bg-slate-800 rounded-xl overflow-hidden hover:shadow-lg transition-shadow">
                            @if($relatedImage)
                                <img src="{{ $relatedImage }}" alt="{{ $related->title }}" class="w-full h-40 object-cover" loading="lazy">
                            @endif
                            <div class="p-6">
                                <h3 class="font-heading text-lg font-semibold text-primary dark:text-white mb-2">{{ $related->title }}</h3>
                                <a href="{{ localized_route('blog.show', $related) }}" class="text-sm font-semibold text-primary dark:text-accent hover:underline">
                                    {{ __('site.common.read_more') }} →
                                </a>
                            </div>
                        </article>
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
