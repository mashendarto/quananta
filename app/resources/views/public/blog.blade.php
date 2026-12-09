@extends('publiclayouts.app')

@section('meta_title', __('site.blog.index_title'))
@section('meta_description', __('site.blog.subtitle'))

@php
    $featuredImage = $featuredPost?->firstMediaUrl('featured_image', 'hero', 'card');
    $featuredSrcset = $featuredPost?->mediaSrcset('featured_image', ['card' => 800, 'hero' => 1600]) ?? '';
    $featuredDate = $featuredPost?->published_at?->translatedFormat('j F Y');
@endphp

@push('head')
    <link rel="alternate" type="application/rss+xml" title="{{ __('site.blog.index_title') }}" href="{{ localized_route('blog.rss') }}">

    @if($featuredImage)
        {{-- The featured photograph is the LCP element on phones (the hero is
             pure type), so the request starts from <head> instead of waiting
             for the parser to reach the img. --}}
        <link rel="preload" as="image"
              href="{{ $featuredImage }}"
              @if($featuredSrcset) imagesrcset="{{ $featuredSrcset }}" imagesizes="(min-width: 1280px) 840px, (min-width: 1025px) calc(75vw - 120px), (min-width: 769px) calc(100vw - 48px), calc(100vw - 40px)" @endif
              fetchpriority="high">
    @endif
@endpush

@section('content')
    {{-- ===================================================================== --}}
    {{-- HERO — navy masthead, type only                                         --}}
    {{-- ===================================================================== --}}
    <section data-section="page-hero" class="bg-ink pb-14 pt-16 text-ivory min-[769px]:pb-[72px] min-[769px]:pt-[88px]">
        <div class="mx-auto w-full max-w-[1280px] px-5 md:px-6 desk:px-12">
            <h1 class="font-heading text-[36px] font-normal leading-[1.08] tracking-[-0.02em] text-ivory md:text-[40px] lg:text-[48px] desk:text-[56px] xl:text-[64px]">
                {{ __('site.blog.index_title') }}
            </h1>
            <p class="mt-5 max-w-[680px] text-[20px] leading-[1.55] text-footer-text">
                {{ __('site.blog.subtitle') }}
            </p>
            <hr class="mt-12 h-px border-0 bg-footer-line" aria-hidden="true">
        </div>
    </section>

    {{-- ===================================================================== --}}
    {{-- CONTENT — editorial column + taxonomy sidebar                           --}}
    {{-- ===================================================================== --}}
    <section class="bg-paper pb-16 pt-14 text-ink dark:bg-night dark:text-slate-100 md:pt-16 desk:pb-[96px] desk:pt-[72px]">
        <div class="mx-auto w-full max-w-[1280px] px-5 md:px-6 desk:px-12">
            <div class="grid grid-cols-1 desk:grid-cols-[minmax(0,3fr)_minmax(0,1fr)] desk:gap-16">

                <div class="min-w-0">
                    @if($featuredPost)
                        {{-- ================================================= --}}
                        {{-- FEATURED — one unframed opening block             --}}
                        {{-- ================================================= --}}
                        <section data-section="featured-post" class="pb-16">
                            <p class="mb-4 text-[12px] font-semibold uppercase leading-[1.2] tracking-[0.16em] text-gold-text dark:text-gold">
                                {{ __('site.blog.featured') }}
                            </p>

                            @if($featuredImage)
                                <a href="{{ localized_route('blog.show', $featuredPost) }}" tabindex="-1" class="block">
                                    <img src="{{ $featuredImage }}"
                                         alt="{{ $featuredPost->title }}"
                                         @if($featuredSrcset) srcset="{{ $featuredSrcset }}" sizes="(min-width: 1280px) 840px, (min-width: 1025px) calc(75vw - 120px), (min-width: 769px) calc(100vw - 48px), calc(100vw - 40px)" @endif
                                         width="840"
                                         height="473"
                                         fetchpriority="high"
                                         decoding="async"
                                         class="block aspect-[16/9] w-full border border-line object-cover dark:border-footer-line">
                                </a>
                            @endif

                            <h2 class="mt-6 text-balance font-heading text-[clamp(27px,7.5vw,28px)] font-normal leading-[1.2] text-ink dark:text-slate-100 min-[769px]:text-[32px] desk:text-[40px]">
                                <a href="{{ localized_route('blog.show', $featuredPost) }}"
                                   class="text-inherit transition-colors hover:text-gold-text dark:hover:text-gold">
                                    {{ $featuredPost->title }}
                                </a>
                            </h2>

                            @if(filled($featuredPost->excerpt))
                                <p class="mt-3 max-w-[680px] text-[17px] leading-[1.65] text-muted dark:text-footer-muted">
                                    {{ $featuredPost->excerpt }}
                                </p>
                            @endif

                            <div class="mt-5 flex flex-wrap items-center gap-6">
                                @if($featuredDate)
                                    <span class="text-[12px] font-semibold uppercase leading-[1.2] tracking-[0.16em] text-muted dark:text-footer-muted">
                                        {{ $featuredDate }}
                                    </span>
                                @endif
                                <a href="{{ localized_route('blog.show', $featuredPost) }}"
                                   class="group inline-flex min-h-11 items-center gap-1.5 text-base font-medium leading-none text-ink underline decoration-1 underline-offset-4 transition-colors hover:text-gold-text hover:decoration-gold-text dark:text-slate-100 dark:hover:text-gold dark:hover:decoration-gold">
                                    {{ __('site.common.read_more') }}
                                    <span aria-hidden="true" class="inline-block transition-transform duration-150 group-hover:translate-x-0.5">→</span>
                                </a>
                            </div>
                        </section>

                        {{-- ===================================================== --}}
                        {{-- POST GRID — two editorial columns, no card frames      --}}
                        {{-- ===================================================== --}}
                        @if($posts->isNotEmpty())
                            <section data-section="post-grid">
                                <h2 class="mb-8 font-heading text-[26px] font-normal leading-[1.2] text-ink dark:text-slate-100 md:mb-10 md:text-[30px] desk:text-[36px]">
                                    {{ __('site.blog.all_posts') }}
                                </h2>

                                <div class="grid grid-cols-1 gap-x-10 gap-y-12 md:grid-cols-2 desk:gap-y-14">
                                    @foreach($posts as $post)
                                        @php($image = $post->firstMediaUrl('featured_image', 'card-wide', 'card'))
                                        @php($date = $post->published_at?->translatedFormat('j F Y'))
                                        <article class="flex h-full flex-col items-start">
                                            @if($image)
                                                <a href="{{ localized_route('blog.show', $post) }}" tabindex="-1" class="block w-full">
                                                    <img src="{{ $image }}"
                                                         alt="{{ $post->title }}"
                                                         width="640"
                                                         height="360"
                                                         loading="lazy"
                                                         fetchpriority="low"
                                                         decoding="async"
                                                         class="block aspect-[16/9] w-full border border-line object-cover dark:border-footer-line">
                                                </a>
                                            @endif

                                            @if($date)
                                                <p class="mt-5 text-[12px] font-semibold uppercase leading-[1.3] tracking-[0.16em] text-gold-text dark:text-gold">
                                                    {{ $date }}
                                                </p>
                                            @endif

                                            <h3 class="mt-2.5 text-balance font-heading text-[22px] font-normal leading-[1.3] text-ink dark:text-slate-100 desk:text-[26px]">
                                                <a href="{{ localized_route('blog.show', $post) }}"
                                                   class="text-inherit transition-colors hover:text-gold-text dark:hover:text-gold">
                                                    {{ $post->title }}
                                                </a>
                                            </h3>

                                            @if(filled($post->excerpt))
                                                <p class="mb-4 mt-3 line-clamp-3 text-[16px] leading-[1.6] text-muted dark:text-footer-muted">
                                                    {{ $post->excerpt }}
                                                </p>
                                            @endif

                                            <a href="{{ localized_route('blog.show', $post) }}"
                                               class="group mt-auto inline-flex min-h-11 items-center gap-1.5 text-base font-medium leading-none text-ink underline decoration-1 underline-offset-4 transition-colors hover:text-gold-text hover:decoration-gold-text dark:text-slate-100 dark:hover:text-gold dark:hover:decoration-gold">
                                                {{ __('site.common.read_more') }}
                                                <span aria-hidden="true" class="inline-block transition-transform duration-150 group-hover:translate-x-0.5">→</span>
                                            </a>
                                        </article>
                                    @endforeach
                                </div>
                            </section>
                        @endif

                        {{-- ===================================================== --}}
                        {{-- PAGINATION — only when the CMS has more than a page    --}}
                        {{-- ===================================================== --}}
                        @if($posts->hasPages())
                            <section data-section="pagination" class="mt-14 border-t border-line pt-8 dark:border-footer-line">
                                <nav aria-label="{{ __('site.blog.pagination_label') }}"
                                     class="flex flex-wrap items-center gap-x-6 gap-y-1">
                                    @if($posts->onFirstPage())
                                        <span aria-disabled="true" class="inline-flex min-h-11 items-center text-[15px] font-medium text-muted dark:text-footer-muted">
                                            {{ __('site.blog.pagination_previous') }}
                                        </span>
                                    @else
                                        <a rel="prev" href="{{ $posts->previousPageUrl() }}"
                                           class="inline-flex min-h-11 items-center text-[15px] font-medium text-ink transition-colors hover:text-gold-text dark:text-slate-100 dark:hover:text-gold">
                                            {{ __('site.blog.pagination_previous') }}
                                        </a>
                                    @endif

                                    @foreach($posts->getUrlRange(1, $posts->lastPage()) as $pageNumber => $pageUrl)
                                        @if($pageNumber === $posts->currentPage())
                                            <a href="{{ $pageUrl }}" aria-current="page"
                                               class="inline-flex min-h-11 items-center text-[15px] font-semibold text-ink underline decoration-2 underline-offset-4 decoration-gold dark:text-slate-100">
                                                {{ $pageNumber }}
                                            </a>
                                        @else
                                            <a href="{{ $pageUrl }}"
                                               class="inline-flex min-h-11 items-center text-[15px] font-medium text-ink transition-colors hover:text-gold-text hover:underline hover:decoration-gold dark:text-slate-100 dark:hover:text-gold">
                                                {{ $pageNumber }}
                                            </a>
                                        @endif
                                    @endforeach

                                    @if($posts->hasMorePages())
                                        <a rel="next" href="{{ $posts->nextPageUrl() }}"
                                           class="group inline-flex min-h-11 items-center gap-1.5 text-[15px] font-medium text-ink transition-colors hover:text-gold-text dark:text-slate-100 dark:hover:text-gold">
                                            {{ __('site.blog.pagination_next') }}
                                            <span aria-hidden="true" class="inline-block transition-transform duration-150 group-hover:translate-x-0.5">→</span>
                                        </a>
                                    @else
                                        <span aria-disabled="true" class="inline-flex min-h-11 items-center gap-1.5 text-[15px] font-medium text-muted dark:text-footer-muted">
                                            {{ __('site.blog.pagination_next') }}
                                            <span aria-hidden="true">→</span>
                                        </span>
                                    @endif
                                </nav>
                            </section>
                        @endif
                    @else
                        <p class="py-12 text-[17px] leading-[1.65] text-muted dark:text-footer-muted">
                            {{ __('site.common.empty') }}
                        </p>
                    @endif
                </div>

                {{-- ================================================================= --}}
                {{-- SIDEBAR — sticky 1/4 column on desktop; two blocks side by side    --}}
                {{-- between 601 and 1024, one column below that.                        --}}
                {{-- ================================================================= --}}
                <aside data-section="sidebar-taxonomy"
                       class="mt-14 border-t border-line pt-10 dark:border-footer-line
                              min-[601px]:grid min-[601px]:grid-cols-2 min-[601px]:gap-x-12
                              desk:sticky desk:top-24 desk:mt-0 desk:block desk:self-start
                              desk:border-l desk:border-t-0 desk:pl-12 desk:pt-0">
                    @if($categories->isNotEmpty())
                        <div>
                            <h2 class="mb-4 text-[12px] font-semibold uppercase leading-[1.2] tracking-[0.16em] text-muted dark:text-footer-muted">
                                {{ __('site.blog.categories') }}
                            </h2>
                            <div class="flex flex-col gap-3">
                                @foreach($categories as $category)
                                    <a href="{{ localized_route('blog.category', ['category' => $category['slug']]) }}"
                                       class="inline-flex min-h-11 items-center text-[16px] leading-[1.4] text-ink transition-colors hover:text-gold-text hover:underline hover:decoration-1 hover:underline-offset-4 dark:text-slate-100 dark:hover:text-gold">
                                        {{ $category['label'] }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <hr class="my-10 h-px border-0 bg-line dark:bg-footer-line min-[601px]:hidden desk:block" aria-hidden="true">

                    @if($tags->isNotEmpty())
                        <div>
                            <h2 class="mb-4 text-[12px] font-semibold uppercase leading-[1.2] tracking-[0.16em] text-muted dark:text-footer-muted">
                                {{ __('site.blog.tags') }}
                            </h2>
                            <div class="flex flex-col gap-3">
                                @foreach($tags as $tag)
                                    <a href="{{ localized_route('blog.tag', ['tag' => $tag['slug']]) }}"
                                       class="group flex min-h-11 w-full items-baseline justify-between gap-3 py-2.5">
                                        <span class="text-[16px] leading-[1.4] text-ink transition-colors group-hover:text-gold-text group-hover:underline group-hover:decoration-1 group-hover:underline-offset-4 dark:text-slate-100 dark:group-hover:text-gold">
                                            {{ $tag['name'] }}
                                        </span>
                                        <span class="text-[13px] leading-none text-muted dark:text-footer-muted">
                                            ({{ $tag['count'] }})
                                        </span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </aside>
            </div>
        </div>
    </section>
@endsection