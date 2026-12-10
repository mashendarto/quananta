@extends('publiclayouts.app')

@section('meta_title', $page->seo_title)
@section('meta_description', $page->seo_description ?? Str::limit(strip_tags((string) $page->excerpt), 160))

@if ($page->ogImageUrl())
    @section('og_image', $page->ogImageUrl())
@endif

@section('content')
    @php
        $isLegal = $page->isLegal();
        $showToc = count($toc) >= 3;
    @endphp

    {{-- ===================================================================== --}}
    {{-- HEADER — compact, one readable column: title, date (legal), summary    --}}
    {{-- ===================================================================== --}}
    <section data-section="{{ $isLegal ? 'legal-header' : 'page-hero' }}" class="bg-ink pb-10 pt-16 text-ivory min-[769px]:pb-[72px] min-[769px]:pt-[88px]">
        <div class="mx-auto w-full max-w-[1280px] px-5 md:px-6 desk:px-12">
            <h1 class="text-balance font-heading text-[36px] font-normal leading-[1.14] tracking-[-0.02em] text-ivory md:text-[40px] md:leading-[1.12] lg:text-[48px] lg:leading-[1.08] desk:text-[64px] desk:leading-[1.08]">
                {{ $page->title }}
            </h1>

            @if ($isLegal)
                <p class="mt-3 text-[13px] font-medium leading-[1.4] tracking-[0.04em] text-footer-muted min-[769px]:mt-4">
                    {{ __('site.legal.updated', ['date' => $page->updated_at->translatedFormat('j F Y')]) }}
                </p>
            @endif

            @if (filled($page->excerpt))
                <p class="mt-3 max-w-[60ch] text-[17px] leading-[1.55] text-footer-text min-[769px]:mt-5 min-[769px]:text-[20px]">
                    {{ $page->excerpt }}
                </p>
            @endif

            <hr class="mt-8 h-px border-0 bg-footer-text min-[769px]:mt-12">
        </div>
    </section>

    {{-- ===================================================================== --}}
    {{-- BODY — optional sticky index, then the numbered sections               --}}
    {{-- ===================================================================== --}}
    <section data-section="{{ $isLegal ? 'legal-content' : 'page-body' }}" class="bg-paper pb-14 pt-12 text-ink dark:bg-night dark:text-slate-100 min-[769px]:pb-[112px] min-[769px]:pt-[88px]">
        <div class="mx-auto w-full max-w-[1280px] px-5 md:px-6 desk:px-12">
            <div class="desk:grid desk:grid-cols-12 desk:items-start desk:gap-x-8">
                @if ($showToc)
                    <nav data-section="legal-toc" aria-labelledby="page-toc-label" class="self-start desk:sticky desk:top-24 desk:col-span-3">
                        <p id="page-toc-label" class="text-[12px] font-semibold uppercase leading-[1.4] tracking-[0.16em] text-muted dark:text-footer-muted">
                            {{ __('site.legal.toc_label') }}
                        </p>

                        <ol class="mt-3">
                            @foreach ($toc as $item)
                                <li class="border-b border-line last:border-0 dark:border-footer-line">
                                    <a href="#{{ $item['id'] }}" class="group flex min-h-11 items-center py-2.5">
                                        <span class="w-7 shrink-0 text-[12px] font-semibold leading-[1.4] tracking-[0.16em] text-gold-text">
                                            {{ $item['number'] }}
                                        </span>
                                        <span class="text-[15px] leading-[1.4] text-ink group-hover:text-gold-text group-hover:underline group-hover:decoration-gold-text group-hover:underline-offset-4 dark:text-slate-100">
                                            {{ $item['title'] }}
                                        </span>
                                    </a>
                                </li>
                            @endforeach
                        </ol>
                    </nav>
                @endif

                <article @if ($isLegal) data-section="legal-document" @endif @class([
                    'mt-10 desk:mt-0',
                    'desk:col-span-8 desk:col-start-5' => $showToc,
                    'max-w-[779px]' => ! $showToc,
                ])>
                    @if (count($sections) > 0)
                        <div class="space-y-10 desk:space-y-12">
                            @foreach ($sections as $section)
                                @if ($section['level'] === 2)
                                    <section id="{{ $section['id'] }}" class="scroll-mt-20 border-t border-line pt-6 dark:border-footer-line desk:scroll-mt-[104px] desk:pt-10">
                                        <p class="text-[12px] font-semibold uppercase leading-[1.4] tracking-[0.16em] text-gold-text">
                                            {{ $section['number'] }}
                                        </p>

                                        <h2 class="mt-2 font-heading text-[22px] font-normal leading-[1.3] text-ink dark:text-slate-100 desk:text-[26px] desk:leading-[1.25]">
                                            {{ $section['title'] }}
                                        </h2>

                                        @foreach ($section['paragraphs'] as $paragraph)
                                            <p @class([
                                                'max-w-[68ch] text-[17px] leading-[1.75] text-ink dark:text-slate-100',
                                                'mt-4 desk:mt-5' => $loop->first,
                                                'mt-5' => ! $loop->first,
                                            ])>{!! nl2br(e($paragraph)) !!}</p>
                                        @endforeach
                                    </section>
                                @else
                                    <section @if (filled($section['id'])) id="{{ $section['id'] }}" @endif class="scroll-mt-20 desk:scroll-mt-[104px]">
                                        <h3 class="font-heading text-[19px] font-normal leading-[1.3] text-ink dark:text-slate-100 desk:text-[21px]">
                                            {{ $section['title'] }}
                                        </h3>

                                        @foreach ($section['paragraphs'] as $paragraph)
                                            <p class="mt-4 max-w-[68ch] text-[17px] leading-[1.75] text-ink dark:text-slate-100">
                                                {!! nl2br(e($paragraph)) !!}
                                            </p>
                                        @endforeach
                                    </section>
                                @endif
                            @endforeach
                        </div>
                    @endif

                    {{-- Blocks beyond heading/text (images, quotes) keep the normal renderer. --}}
                    @if ($renderedContent !== '')
                        <div @class(['mt-10' => count($sections) > 0])>
                            {!! $renderedContent !!}
                        </div>
                    @endif
                </article>
            </div>
        </div>
    </section>

    {{-- ===================================================================== --}}
    {{-- PRIVACY CONTACT BAND — the deck's one closing sentence, no CTA         --}}
    {{-- ===================================================================== --}}
    @if ($page->slug === 'privacy' && filled($contactEmail))
        <section data-section="legal-contact" class="bg-ivory pb-14 pt-6 text-ink dark:bg-night dark:text-slate-100 desk:pb-[88px] desk:pt-0">
            <div class="mx-auto w-full max-w-[1280px] px-5 md:px-6 desk:px-12">
                <div class="border-t border-line pt-6 dark:border-footer-line desk:pt-10">
                    <p class="max-w-[60ch] text-[17px] leading-[1.6]">
                        {{ __('site.legal.contact_prefix') }}
                        <a href="mailto:{{ $contactEmail }}" class="border-b border-line-strong pb-0.5 text-ink hover:border-gold-text hover:text-gold-text dark:text-slate-100">{{ $contactEmail }}</a>.
                    </p>
                </div>
            </div>
        </section>
    @endif
@endsection