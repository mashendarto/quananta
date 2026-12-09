@extends('publiclayouts.app')

@section('meta_title', $post->seo_title)
@section('meta_description', $post->seo_description)
@section('ga_event', 'blog_post_view')
@section('ga_event_params', json_encode(['post_id' => $post->id, 'post_slug' => $post->slug]))
@if($post->hasMedia('featured_image'))
    @section('og_image', $post->getFirstMediaUrl('featured_image'))
@endif

@php
    $leadMedia = $post->getFirstMedia('featured_image');
    $leadImage = $post->firstMediaUrl('featured_image', 'card', 'hero');
    $leadAlt = $leadMedia?->getCustomProperty('alt', $post->title) ?? $post->title;
    $coverSrcset = $post->mediaSrcset('featured_image', ['card' => 800, 'hero' => 1600]);
    $tags = array_values(array_filter($post->tags ?? [], 'is_string'));
    $author = $post->author;
    $authorName = $author?->name;
    $authorRole = data_get($author, 'job_title') ?: __('site.blog.author_affiliation');
    $authorInitial = filled($authorName) ? mb_strtoupper(mb_substr($authorName, 0, 1)) : null;
    $publishedLabel = $post->published_at?->translatedFormat('j F Y');
@endphp

<x-seo.breadcrumbs :items="[
    ['name' => __('site.nav.home'), 'url' => localized_route('home')],
    ['name' => __('site.nav.blog'), 'url' => localized_route('blog')],
    ['name' => $post->title, 'url' => localized_route('blog.show', $post)],
]" />

@push('head')
    {{-- The cover is the LCP candidate (the hero is pure type), so the request
         starts from <head> instead of waiting for the parser to reach the img. --}}
    @if($leadImage)
        <link rel="preload" as="image"
              href="{{ $leadImage }}"
              @if($coverSrcset) imagesrcset="{{ $coverSrcset }}" imagesizes="(min-width: 768px) 720px, 100vw" @endif
              fetchpriority="high">
    @endif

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
                'name' => $authorName ?? config('app.name', 'Quananta'),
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
    {{-- ===================================================================== --}}
    {{-- HERO — typographic navy band: breadcrumb, back, H1, author + date.     --}}
    {{-- Pure type; the only large image on the page is the cover below, which   --}}
    {{-- carries the priority hint and is the LCP candidate.                     --}}
    {{-- ===================================================================== --}}
    <section data-section="article-hero" class="bg-ink pb-12 pt-5 text-ivory md:pb-[72px] md:pt-7">
        <div class="mx-auto w-full max-w-[1280px] px-5 md:px-6 desk:px-12">
            <nav aria-label="{{ __('site.a11y.breadcrumb') }}"
                 class="mb-8 flex flex-wrap items-center text-[12px] leading-[1.4] text-footer-muted md:mb-10 md:text-[13px]">
                <a href="{{ localized_route('home') }}"
                   class="inline-flex min-h-11 items-center transition-colors hover:text-ivory hover:underline hover:decoration-gold hover:underline-offset-4">
                    {{ __('site.nav.home') }}
                </a>
                <span aria-hidden="true" class="mx-2.5">/</span>
                <a href="{{ localized_route('blog') }}"
                   class="inline-flex min-h-11 items-center transition-colors hover:text-ivory hover:underline hover:decoration-gold hover:underline-offset-4">
                    {{ __('site.nav.blog') }}
                </a>
                <span aria-hidden="true" class="mx-2.5">/</span>
                <span aria-current="page" class="inline-flex min-h-11 items-center">{{ $post->title }}</span>
            </nav>

            <a href="{{ localized_route('blog') }}"
               class="mb-8 inline-flex min-h-11 items-center text-[15px] font-medium leading-[1.4] text-footer-muted transition-colors hover:text-ivory hover:underline hover:decoration-gold hover:underline-offset-4 md:mb-7">
                &larr; {{ __('site.blog.back_to_blog') }}
            </a>

            {{-- The narrow-phone ladder is anchored on measured wraps: 31px at
                 390 and 28px at 360 keep the three-line break (no single-word
                 last line), while 26px still breaks cleanly at 320. From 768
                 the desktop ladder takes over. --}}
            <h1 class="mb-6 max-w-[900px] text-balance font-heading text-[clamp(26px,10vw-8px,36px)] font-normal leading-[1.14] tracking-[-0.02em] text-ivory md:text-[40px] md:leading-[1.08] lg:text-[48px] desk:text-[56px]">{{ $post->title }}</h1>

            @if(filled($authorName) || filled($publishedLabel))
                <div class="flex flex-col gap-2 text-[14px] font-medium leading-[1.4] text-footer-muted md:flex-row md:gap-x-8">
                    @if(filled($authorName))
                        <span>{{ __('site.blog.by_author', ['name' => $authorName]) }}</span>
                    @endif
                    @if(filled($publishedLabel))
                        <span>{{ __('site.blog.published_on', ['date' => $publishedLabel]) }}</span>
                    @endif
                </div>
            @endif

            <hr class="mt-10 h-px border-0 bg-footer-line md:mt-14" aria-hidden="true">
        </div>
    </section>

    {{-- ===================================================================== --}}
    {{-- COVER — 16:9 inside the 720px reading measure, never full-bleed.        --}}
    {{-- ===================================================================== --}}
    @if($leadImage)
        <section data-section="cover" class="bg-paper pt-10 dark:bg-night md:pt-[72px]">
            <div class="mx-auto w-full max-w-[1280px] px-5 md:px-6 desk:px-12">
                <div class="mx-auto w-full max-w-[720px]">
                    <img src="{{ $leadImage }}"
                         alt="{{ $leadAlt }}"
                         width="720"
                         height="405"
                         @if($coverSrcset) srcset="{{ $coverSrcset }}" sizes="(min-width: 768px) 720px, 100vw" @endif
                         fetchpriority="high"
                         decoding="async"
                         class="block aspect-[16/9] w-full border border-line object-cover dark:border-footer-line">
                </div>
            </div>
        </section>
    @endif

    {{-- ===================================================================== --}}
    {{-- ARTICLE — excerpt as the lede, prose at 18px in a 720px column.         --}}
    {{-- ===================================================================== --}}
    <section data-section="article-body" class="bg-paper pb-16 pt-8 text-ink dark:bg-night dark:text-slate-100 md:pb-24 md:pt-12">
        <div class="mx-auto w-full max-w-[1280px] px-5 md:px-6 desk:px-12">
            <div class="mx-auto w-full max-w-[720px]">
                @if(filled($post->excerpt))
                    <p class="mb-10 text-[18px] leading-[1.6] text-ink-soft dark:text-footer-text md:text-[20px]">{{ $post->excerpt }}</p>
                @endif

                @if(filled($renderedContent))
                    <article class="article-prose">{!! $renderedContent !!}</article>
                @else
                    <p class="text-[17px] leading-[1.65] text-muted dark:text-footer-muted">{{ __('site.common.empty') }}</p>
                @endif

                @if($tags !== [])
                    <div class="mt-10 flex flex-wrap items-center gap-3 md:gap-x-6 md:gap-y-3">
                        @foreach($tags as $tag)
                            <a href="{{ localized_route('blog.tag', ['tag' => Str::slug($tag)]) }}"
                               class="inline-flex min-h-11 items-center text-[14px] font-medium leading-[1.2] text-muted underline decoration-1 underline-offset-4 transition-colors hover:text-gold-text hover:decoration-gold-text dark:text-footer-muted dark:hover:text-gold">
                                #{{ $tag }}
                            </a>
                        @endforeach
                    </div>
                @endif

                @if($tags !== [])
                    <hr class="mt-8 h-px border-0 bg-line dark:bg-footer-line" aria-hidden="true">
                @endif

                <div class="mt-7 flex flex-col items-start gap-2 md:flex-row md:items-center md:gap-6">
                    <p class="text-[12px] font-semibold uppercase leading-[1.2] tracking-[0.16em] text-muted dark:text-footer-muted">{{ __('site.services.share') }}</p>
                    <div class="flex items-center gap-6">
                        <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(url()->current()) }}"
                           target="_blank" rel="noopener noreferrer"
                           aria-label="{{ __('site.services.share_linkedin') }}"
                           class="inline-flex min-h-11 items-center text-[15px] font-medium leading-none text-ink underline decoration-1 underline-offset-4 transition-colors hover:text-gold-text hover:decoration-gold-text dark:text-slate-100 dark:hover:text-gold">
                            LinkedIn
                        </a>
                        <a href="https://x.com/intent/post?url={{ urlencode(url()->current()) }}&text={{ urlencode($post->title) }}"
                           target="_blank" rel="noopener noreferrer"
                           aria-label="{{ __('site.services.share_x') }}"
                           class="inline-flex min-h-11 items-center text-[15px] font-medium leading-none text-ink underline decoration-1 underline-offset-4 transition-colors hover:text-gold-text hover:decoration-gold-text dark:text-slate-100 dark:hover:text-gold">
                            X
                        </a>
                    </div>
                </div>

                <hr class="mt-10 h-px border-0 bg-line dark:bg-footer-line" aria-hidden="true">

                @if(filled($authorName))
                    <div class="mt-7 flex items-center gap-3 md:gap-4">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-ink font-heading text-[18px] font-normal leading-none text-ivory dark:bg-ivory dark:text-ink"
                             aria-hidden="true">{{ $authorInitial }}</div>
                        <div>
                            <p class="mb-1 text-[16px] font-semibold leading-[1.3] text-ink dark:text-white">{{ $authorName }}</p>
                            <p class="text-[14px] leading-[1.4] text-muted dark:text-footer-muted">{{ $authorRole }}</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- ===================================================================== --}}
    {{-- RELATED — three 16:9 cards, thumbnails from the other posts.            --}}
    {{-- Cards are flex columns so "Baca" stays on one line across the row.       --}}
    {{-- ===================================================================== --}}
    @if($relatedPosts->isNotEmpty())
        <section data-section="related-posts" class="bg-ivory pb-16 pt-14 text-ink dark:bg-ink dark:text-slate-100 md:pb-20 md:pt-[72px]">
            <div class="mx-auto w-full max-w-[1280px] px-5 md:px-6 desk:px-12">
                <h2 class="mb-10 font-heading text-[26px] font-normal leading-[1.15] tracking-[-0.01em] md:text-[36px]">{{ __('site.blog.related_posts') }}</h2>

                <div class="grid grid-cols-1 gap-y-10 md:grid-cols-2 md:gap-8 lg:grid-cols-3">
                    @foreach($relatedPosts as $related)
                        @php
                            $relatedImage = $related->firstMediaUrl('featured_image', 'card', 'hero');
                        @endphp
                        <article class="flex flex-col">
                            @if($relatedImage)
                                <img src="{{ $relatedImage }}"
                                     alt="{{ $related->title }}"
                                     width="800"
                                     height="450"
                                     loading="lazy"
                                     decoding="async"
                                     class="block aspect-[16/9] w-full border border-line object-cover dark:border-footer-line">
                            @endif

                            @if($related->published_at)
                                <p class="mt-5 text-[12px] font-semibold uppercase leading-[1.2] tracking-[0.16em] text-gold-text dark:text-gold">{{ $related->published_at->translatedFormat('j F Y') }}</p>
                            @endif

                            <h3 class="mt-2.5 font-heading text-[22px] font-normal leading-[1.3] text-ink dark:text-slate-100 md:text-[24px]">{{ $related->title }}</h3>

                            <a href="{{ localized_route('blog.show', $related) }}"
                               class="group/link mt-auto inline-flex min-h-11 items-center gap-1.5 pt-4 text-[16px] font-medium leading-[1.2] text-ink transition-colors hover:text-gold-text dark:text-slate-100 dark:hover:text-gold">
                                <span class="underline decoration-1 underline-offset-4 group-hover/link:decoration-gold-text">{{ __('site.common.read_more') }}</span>
                                <span aria-hidden="true" class="inline-block transition-transform group-hover/link:translate-x-0.5">&rarr;</span>
                            </a>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ===================================================================== --}}
    {{-- CLOSING CTA — the site-wide band, identical to every other page.        --}}
    {{-- ===================================================================== --}}
    <section data-section="cta-band" class="bg-ink py-[88px] text-center text-ivory">
        <div class="mx-auto flex w-full max-w-[880px] flex-col items-center px-5 md:px-6">
            <h2 class="mb-5 text-balance font-heading text-[30px] font-normal leading-[1.2] text-ivory min-[769px]:text-[40px] min-[769px]:leading-[1.15]">
                {{ __('site.cta-band.heading') }}
            </h2>
            <p class="mb-8 max-w-[56ch] text-[17px] leading-[1.7] text-footer-text">{{ __('site.cta-band.subheadline') }}</p>
            <x-public.editorial-button
                :href="localized_route('contact')"
                data-ga-event="cta_click"
                data-ga-params="{{ json_encode(['cta' => 'article_band']) }}"
            >
                {{ __('site.cta-band.button') }}
            </x-public.editorial-button>
        </div>
    </section>
@endsection