@extends('publiclayouts.app')

@section('meta_title', $heading)
@section('meta_description', __('site.blog.subtitle'))

@section('content')
    <section class="bg-primary py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <a href="{{ localized_route('blog') }}" class="text-sm text-slate-400 hover:text-accent">
                ← {{ __('site.blog.back_to_blog') }}
            </a>
            <h1 class="font-heading text-3xl sm:text-4xl lg:text-5xl font-bold text-white mt-6">
                {{ $heading }}
            </h1>
        </div>
    </section>

    <section class="py-16 bg-white dark:bg-slate-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($posts as $post)
                    @php($image = $post->firstMediaUrl('featured_image', 'card'))
                    <article class="bg-slate-50 dark:bg-slate-800 rounded-xl overflow-hidden hover:shadow-lg transition-shadow flex flex-col">
                        @if($image)
                            <img src="{{ $image }}" alt="{{ $post->title }}"
                                 width="800" height="400" loading="lazy" decoding="async"
                                 class="w-full h-40 object-cover">
                        @endif
                        <div class="p-6 flex-1 flex flex-col">
                            <h2 class="font-heading text-lg font-semibold text-primary dark:text-white mb-2">{{ $post->title }}</h2>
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
                    <p class="text-slate-600 dark:text-slate-400 sm:col-span-2 lg:col-span-3">{{ __('site.common.empty') }}</p>
                @endforelse
            </div>

            <div class="mt-10">
                {{ $posts->links() }}
            </div>

            @if($categories->isNotEmpty() || $tags->isNotEmpty())
                <div class="mt-12 border-t border-slate-200 dark:border-slate-700 pt-8 space-y-6">
                    @if($categories->isNotEmpty())
                        <div>
                            <h2 class="font-heading text-lg font-semibold text-primary dark:text-white mb-4">{{ __('site.blog.categories') }}</h2>
                            <div class="flex flex-wrap gap-2">
                                @foreach($categories as $category)
                                    <a href="{{ localized_route('blog.category', ['category' => $category['slug']]) }}"
                                       class="px-3 py-1 rounded-full text-sm {{ $category['slug'] === $activeCategory ? 'bg-primary text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:text-primary dark:hover:text-accent' }}">
                                        {{ $category['label'] }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if($tags->isNotEmpty())
                        <div>
                            <h2 class="font-heading text-lg font-semibold text-primary dark:text-white mb-4">{{ __('site.blog.tags') }}</h2>
                            <div class="flex flex-wrap gap-2">
                                @foreach($tags as $topic)
                                    <a href="{{ localized_route('blog.tag', ['tag' => $topic['slug']]) }}"
                                       class="px-3 py-1 rounded-full text-sm {{ $topic['slug'] === $activeTag ? 'bg-primary text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:text-primary dark:hover:text-accent' }}">
                                        #{{ $topic['name'] }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </section>
@endsection
