@extends('publiclayouts.app')

@section('meta_title', $heading)
@section('meta_description', __('site.blog.subtitle'))

@php
    $leadImage = $posts->first()?->firstMediaUrl('featured_image', 'card-wide', 'card');
@endphp

@push('head')
    @if($leadImage)
        {{-- The masthead is pure type, so the first card photograph is the LCP
             element on every width; start the request from <head>. --}}
        <link rel="preload" as="image" href="{{ $leadImage }}" fetchpriority="high">
    @endif
@endpush

@section('content')
    {{-- ===================================================================== --}}
    {{-- HERO — nav back link plus the typed archive name, nothing else          --}}
    {{-- ===================================================================== --}}
    <section data-section="page-hero" class="bg-ink pb-12 pt-6 text-ivory min-[769px]:pb-[72px] min-[769px]:pt-8">
        <div class="mx-auto w-full max-w-[1280px] px-5 md:px-6 desk:px-12">
            <a href="{{ localized_route('blog') }}"
               class="inline-flex min-h-11 items-center gap-2 text-[15px] font-medium leading-[1.4] text-footer-muted transition-colors hover:text-ivory hover:underline hover:decoration-gold hover:decoration-1 hover:underline-offset-4">
                <span aria-hidden="true">←</span> {{ __('site.blog.back_to_blog') }}
            </a>

            <h1 class="mt-7 text-balance font-heading text-[36px] font-normal leading-[1.08] tracking-[-0.02em] text-ivory md:text-[40px] lg:text-[48px] desk:text-[56px] xl:text-[64px]">
                {{ $heading }}
            </h1>

            <hr class="mt-12 h-px border-0 bg-footer-line" aria-hidden="true">
        </div>
    </section>

    {{-- ===================================================================== --}}
    {{-- RESULTS — three unframed columns, one column below the tablet floor     --}}
    {{-- ===================================================================== --}}
    <section class="bg-paper pb-16 pt-12 text-ink dark:bg-night dark:text-slate-100 md:pt-16 desk:pb-24 desk:pt-[72px]">
        <div class="mx-auto w-full max-w-[1280px] px-5 md:px-6 desk:px-12">
            @if($posts->isNotEmpty())
                <section data-section="post-grid">
                    <div class="grid grid-cols-1 gap-x-10 gap-y-12 md:grid-cols-2 desk:grid-cols-3 desk:gap-y-14">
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
                                             loading="{{ $loop->first ? 'eager' : 'lazy' }}"
                                             fetchpriority="{{ $loop->first ? 'high' : 'low' }}"
                                             decoding="async"
                                             class="block aspect-[16/9] w-full border border-line object-cover dark:border-footer-line">
                                    </a>
                                @endif

                                @if($date)
                                    <p class="mt-5 text-[12px] font-semibold uppercase leading-[1.3] tracking-[0.16em] text-gold-text dark:text-gold">
                                        {{ $date }}
                                    </p>
                                @endif

                                <h2 class="mt-2.5 text-balance font-heading text-[22px] font-normal leading-[1.3] text-ink dark:text-slate-100 desk:text-[24px]">
                                    <a href="{{ localized_route('blog.show', $post) }}"
                                       class="text-inherit transition-colors hover:text-gold-text dark:hover:text-gold">
                                        {{ $post->title }}
                                    </a>
                                </h2>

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
            @else
                <p class="py-4 text-[17px] leading-[1.65] text-muted dark:text-footer-muted">
                    {{ __('site.common.empty') }}
                </p>
            @endif

            {{-- ===================================================== --}}
            {{-- PAGINATION — only when the archive spans a second page --}}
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

            {{-- ================================================================= --}}
            {{-- TAXONOMY — every term as a text link, no counts at this level.      --}}
            {{-- Fixed columns from 601 so no term is orphaned on its own row;       --}}
            {{-- the current term is gold with a hairline, never a pill.             --}}
            {{-- ================================================================= --}}
            @if($categories->isNotEmpty() || $tags->isNotEmpty())
                <section data-section="taxonomy-strip" class="mt-16 border-t border-line pt-10 dark:border-footer-line desk:pt-12">
                    <div class="grid grid-cols-1 gap-8 desk:grid-cols-[minmax(0,1fr)_minmax(0,1.35fr)] desk:gap-16">
                        @if($categories->isNotEmpty())
                            <div class="min-w-0">
                                <h2 class="mb-5 text-[12px] font-semibold uppercase leading-[1.2] tracking-[0.16em] text-muted dark:text-footer-muted">
                                    {{ __('site.blog.categories') }}
                                </h2>
                                <div class="flex flex-wrap gap-x-6 gap-y-1 min-[601px]:grid min-[601px]:grid-cols-2">
                                    @foreach($categories as $category)
                                        @php($isCurrent = $activeCategory === $category['slug'])
                                        <a href="{{ localized_route('blog.category', ['category' => $category['slug']]) }}"
                                           @if($isCurrent) aria-current="page" @endif
                                           class="inline-flex min-h-11 items-center text-[16px] leading-[1.4] transition-colors
                                                  {{ $isCurrent
                                                      ? 'text-gold-text underline decoration-1 underline-offset-4 dark:text-gold dark:decoration-gold'
                                                      : 'text-ink hover:text-gold-text hover:underline hover:decoration-1 hover:underline-offset-4 dark:text-slate-100 dark:hover:text-gold' }}">
                                            {{ $category['label'] }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @if($tags->isNotEmpty())
                            <div class="min-w-0">
                                <h2 class="mb-5 text-[12px] font-semibold uppercase leading-[1.2] tracking-[0.16em] text-muted dark:text-footer-muted">
                                    {{ __('site.blog.tags') }}
                                </h2>
                                <div class="flex flex-wrap gap-x-6 gap-y-1 min-[601px]:grid min-[601px]:grid-cols-3">
                                    @foreach($tags as $tag)
                                        @php($isCurrent = $activeTag === $tag['slug'])
                                        <a href="{{ localized_route('blog.tag', ['tag' => $tag['slug']]) }}"
                                           @if($isCurrent) aria-current="page" @endif
                                           class="inline-flex min-h-11 items-center text-[16px] leading-[1.4] transition-colors
                                                  {{ $isCurrent
                                                      ? 'text-gold-text underline decoration-1 underline-offset-4 dark:text-gold dark:decoration-gold'
                                                      : 'text-ink hover:text-gold-text hover:underline hover:decoration-1 hover:underline-offset-4 dark:text-slate-100 dark:hover:text-gold' }}">
                                            {{ $tag['name'] }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </section>
            @endif
        </div>
    </section>
@endsection