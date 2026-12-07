@extends('publiclayouts.app')

@section('meta_title', __('site.blog.title'))
@section('meta_description', __('site.blog.subtitle'))

@push('head')
    <link rel="alternate" type="application/rss+xml" title="{{ __('site.blog.title') }}" href="{{ localized_route('blog.rss') }}">
@endpush

@section('content')
    {{-- HERO --}}
    <section class="bg-primary py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl">
                <div class="w-16 h-1 bg-accent mb-6"></div>
                <h1 class="font-heading text-4xl sm:text-5xl font-bold text-white mb-4">{{ __('site.blog.title') }}</h1>
                <p class="text-slate-300 text-lg leading-relaxed">{{ __('site.blog.subtitle') }}</p>
                <a href="{{ localized_route('blog.rss') }}" class="inline-block mt-4 text-sm text-accent hover:underline">
                    {{ __('site.blog.rss') }}
                </a>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white dark:bg-slate-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-12">
                <div class="lg:col-span-3">
                    @if($featuredPost)
                        @php($featuredImage = $featuredPost->firstMediaUrl('featured_image', 'hero'))
                        @php($featuredSrcset = $featuredPost->mediaSrcset('featured_image', ['card' => 800, 'hero' => 1600]))
                        <article class="mb-12 rounded-xl overflow-hidden bg-slate-50 dark:bg-slate-800 border-t-4 border-accent">
                            @if($featuredImage)
                                <img src="{{ $featuredImage }}" alt="{{ $featuredPost->title }}"
                                     @if($featuredSrcset) srcset="{{ $featuredSrcset }}" sizes="(min-width: 1280px) 1280px, 100vw" @endif
                                     width="1200" height="600" fetchpriority="high" decoding="async"
                                     class="w-full h-64 object-cover">
                            @endif
                            <div class="p-6 sm:p-8">
                                <p class="text-xs font-semibold uppercase tracking-wide text-accent-800 dark:text-accent mb-2">{{ __('site.blog.featured') }}</p>
                                <h2 class="font-heading text-2xl sm:text-3xl font-bold text-primary dark:text-white mb-3">
                                    <a href="{{ localized_route('blog.show', $featuredPost) }}" class="hover:underline">{{ $featuredPost->title }}</a>
                                </h2>
                                @if($featuredPost->excerpt)
                                    <p class="text-slate-600 dark:text-slate-400 mb-4">{{ Str::limit($featuredPost->excerpt, 180) }}</p>
                                @endif
                                <div class="flex flex-wrap items-center gap-4 text-sm text-slate-500 dark:text-slate-400">
                                    @if($featuredPost->published_at)
                                        <span>{{ $featuredPost->published_at->format('d M Y') }}</span>
                                    @endif
                                    <a href="{{ localized_route('blog.show', $featuredPost) }}" class="font-semibold text-primary dark:text-accent hover:underline">
                                        {{ __('site.common.read_more') }} →
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endif

                    <h2 class="font-heading text-xl font-semibold text-primary dark:text-white mb-6">{{ __('site.blog.all_posts') }}</h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-8">
                        @forelse($posts as $post)
                            @php($image = $post->firstMediaUrl('featured_image', 'card'))
                            <article class="bg-slate-50 dark:bg-slate-800 rounded-xl overflow-hidden hover:shadow-lg transition-shadow flex flex-col">
                                @if($image)
                                    <img src="{{ $image }}" alt="{{ $post->title }}"
                                         width="800" height="400" loading="lazy" decoding="async"
                                         class="w-full h-40 object-cover">
                                @endif
                                <div class="p-6 flex-1 flex flex-col">
                                    <h3 class="font-heading text-lg font-semibold text-primary dark:text-white mb-2">{{ $post->title }}</h3>
                                    @if($post->excerpt)
                                        <p class="text-slate-600 dark:text-slate-400 text-sm mb-4 flex-1">{{ Str::limit($post->excerpt, 120) }}</p>
                                    @endif
                                    <div class="flex items-center justify-between gap-3 text-sm text-slate-500 dark:text-slate-400">
                                        @if($post->published_at)
                                            <span>{{ $post->published_at->format('d M Y') }}</span>
                                        @endif
                                        <a href="{{ localized_route('blog.show', $post) }}" class="font-semibold text-primary dark:text-accent hover:underline">
                                            {{ __('site.common.read_more') }} →
                                        </a>
                                    </div>
                                </div>
                            </article>
                        @empty
                            <p class="text-slate-600 dark:text-slate-400 sm:col-span-2">{{ __('site.common.empty') }}</p>
                        @endforelse
                    </div>

                    <div class="mt-10">
                        {{ $posts->links() }}
                    </div>
                </div>

                {{-- SIDEBAR --}}
                <aside class="lg:col-span-1">
                    <div class="bg-slate-50 dark:bg-slate-800 rounded-xl p-6 sticky top-28 space-y-8">
                        @if($categories->isNotEmpty())
                            <div>
                                <h2 class="font-heading text-lg font-semibold text-primary dark:text-white mb-4">{{ __('site.blog.categories') }}</h2>
                                <ul class="space-y-2">
                                    @foreach($categories as $category)
                                        <li>
                                            <a href="{{ localized_route('blog.category', ['category' => $category['slug']]) }}"
                                               class="text-sm text-slate-600 dark:text-slate-400 hover:text-primary dark:hover:text-accent">
                                                {{ $category['label'] }}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div>
                            <h2 class="font-heading text-lg font-semibold text-primary dark:text-white mb-4">{{ __('site.blog.tags') }}</h2>
                            @if($tags->isNotEmpty())
                                <ul class="space-y-2">
                                    @foreach($tags as $tag)
                                        <li>
                                            <a href="{{ localized_route('blog.tag', ['tag' => $tag['slug']]) }}"
                                               class="flex items-center justify-between gap-2 text-sm text-slate-600 dark:text-slate-400 hover:text-primary dark:hover:text-accent">
                                                <span>{{ $tag['name'] }}</span>
                                                <span class="text-xs text-slate-400">{{ $tag['count'] }}</span>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <p class="text-sm text-slate-600 dark:text-slate-400">{{ __('site.common.empty') }}</p>
                            @endif
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>
@endsection
