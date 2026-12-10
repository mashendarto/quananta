@extends('publiclayouts.app')

@section('meta_title', $page?->seo_title ?? __('site.about.title'))
@section('meta_description', $page?->seo_description ?? $about['hero_subtitle'])

@section('content')
    {{-- ===================================================================== --}}
    {{-- HERO — the approved 7/5 masthead, no imagery                          --}}
    {{-- ===================================================================== --}}
    <section data-section="page-hero" class="bg-ink pb-12 pt-16 text-ivory min-[769px]:pb-[72px] min-[769px]:pt-[88px]">
        <div class="mx-auto w-full max-w-[1280px] px-5 md:px-6 desk:px-12">
            <div class="grid gap-4 desk:grid-cols-12 desk:items-end desk:gap-x-8">
                <h1 class="text-balance font-heading text-[36px] font-normal leading-[1.14] tracking-[-0.02em] text-ivory md:text-[40px] md:leading-[1.12] lg:text-[48px] lg:leading-[1.08] desk:col-span-7 desk:text-[56px] xl:text-[64px]">
                    {{ $page?->title ?? __('site.about.title') }}
                </h1>
                <p class="max-w-[46ch] text-[17px] leading-[1.55] text-footer-text md:text-[20px] md:leading-[1.45] desk:col-span-4 desk:col-start-9">
                    {{ $about['hero_subtitle'] }}
                </p>
            </div>

            <hr class="mt-10 h-px border-0 bg-footer-line min-[769px]:mt-12">
        </div>
    </section>

    {{-- ===================================================================== --}}
    {{-- STORY + VISION — the story reads as text, the vision is a side note    --}}
    {{-- ===================================================================== --}}
    <section data-section="story-vision" class="bg-paper pb-20 pt-12 text-ink dark:bg-night dark:text-slate-100 min-[769px]:pb-[112px] min-[769px]:pt-[88px]">
        <div class="mx-auto w-full max-w-[1280px] px-5 md:px-6 desk:px-12">
            <div class="grid gap-12 desk:grid-cols-12 desk:items-start desk:gap-8">
                <div class="desk:col-span-8">
                    <h2 class="font-heading text-[30px] leading-[1.2] md:text-[38px] md:leading-[1.15]">
                        {{ __('site.about.story_title') }}
                    </h2>

                    <div class="mt-6 max-w-[64ch] md:mt-8">
                        @foreach($about['story'] as $paragraph)
                            @if($loop->first)
                                <p class="text-[19px] leading-[1.6] text-ink dark:text-slate-100 md:text-[21px] md:leading-[1.65]">{{ $paragraph }}</p>
                            @else
                                <p class="mt-5 text-[17px] leading-[1.7] text-ink dark:text-slate-100">{{ $paragraph }}</p>
                            @endif
                        @endforeach
                    </div>
                </div>

                <aside class="border-t border-line-strong pt-6 desk:col-span-4 desk:col-start-9 dark:border-footer-line">
                    <h2 class="font-heading text-[20px] leading-[1.3] text-ink dark:text-slate-100 md:text-[22px]">
                        {{ __('site.about.vision_title') }}
                    </h2>
                    <p class="mt-4 text-[18px] leading-[1.6] text-ink dark:text-slate-100 md:text-[20px] md:leading-[1.55]">
                        {{ $about['vision'] }}
                    </p>
                </aside>
            </div>
        </div>
    </section>

    {{-- ===================================================================== --}}
    {{-- VALUES — exactly two numbered rows, no cards                           --}}
    {{-- ===================================================================== --}}
    <section data-section="values" class="bg-ivory py-20 text-ink dark:bg-ink dark:text-slate-100 min-[769px]:py-[112px]">
        <div class="mx-auto w-full max-w-[1280px] px-5 md:px-6 desk:px-12">
            <div class="grid gap-8 desk:grid-cols-12 desk:gap-8">
                <div class="desk:col-span-4">
                    <h2 class="font-heading text-[30px] leading-[1.2] md:text-[38px] md:leading-[1.15]">
                        {{ __('site.about.values_title') }}
                    </h2>
                </div>

                <ol class="desk:col-span-8">
                    @foreach($about['values'] as $index => $value)
                        <li class="border-t border-line pb-8 pt-5 dark:border-footer-line min-[769px]:pb-10 min-[769px]:pt-6">
                            <span class="font-sans text-xs font-semibold uppercase leading-[1.4] tracking-[0.16em] tabular-nums text-gold-text dark:text-gold">
                                {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                            </span>
                            <h3 class="mt-3 font-heading text-[22px] font-normal leading-[1.3] text-ink dark:text-slate-100 md:text-[24px]">
                                {{ $value['title'] }}
                            </h3>
                            <p class="mt-3 max-w-[60ch] text-[17px] leading-[1.65] text-muted dark:text-footer-muted">
                                {{ $value['desc'] }}
                            </p>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </section>

    {{-- ===================================================================== --}}
    {{-- TEAM PREVIEW — monogram plates, no profile buttons or dialogs          --}}
    {{-- ===================================================================== --}}
    <section data-section="team-preview" class="bg-paper py-20 text-ink dark:bg-night dark:text-slate-100 min-[769px]:py-[112px]">
        <div class="mx-auto w-full max-w-[1280px] px-5 md:px-6 desk:px-12">
            <div class="grid gap-6 desk:grid-cols-12 desk:items-end desk:gap-8">
                <div class="desk:col-span-7">
                    <h2 class="font-heading text-[30px] leading-[1.2] md:text-[38px] md:leading-[1.15]">
                        {{ __('site.about.team_title') }}
                    </h2>
                    <p class="mt-4 max-w-[60ch] text-[17px] leading-[1.65] text-muted dark:text-footer-muted">
                        {{ $about['team_intro'] }}
                    </p>
                </div>

                <div class="desk:col-span-4 desk:col-start-9 desk:flex desk:justify-end">
                    <x-public.inline-link :href="localized_route('team')">
                        {{ __('site.about.team_cta') }}
                    </x-public.inline-link>
                </div>
            </div>

            @if($teamMembers->isNotEmpty())
                <div class="mt-10 grid grid-cols-2 gap-x-4 gap-y-8 min-[769px]:mt-12 min-[769px]:gap-x-8 min-[1025px]:grid-cols-4">
                    @foreach($teamMembers as $member)
                        @php
                            $initials = collect(preg_split('/\s+/', trim($member->name)))
                                ->filter()
                                ->take(2)
                                ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
                                ->implode('');
                        @endphp

                        <article class="team-preview-member flex flex-col">
                            <div class="flex aspect-[4/5] w-full items-center justify-center border border-line bg-ivory-deep dark:border-footer-line dark:bg-ink-soft" aria-hidden="true">
                                <span class="team-preview-initials text-gold-text dark:text-gold font-heading font-normal uppercase leading-none tracking-[0.04em]">{{ $initials }}</span>
                            </div>
                            <h3 class="mt-5 font-heading text-[17px] font-normal leading-[1.3] text-ink dark:text-slate-100 md:text-[22px]">
                                {{ $member->name }}
                            </h3>
                            <p class="mt-1.5 text-[14px] leading-[1.5] text-muted dark:text-footer-muted md:text-[15px]">
                                {{ $member->role }}
                            </p>
                        </article>
                    @endforeach
                </div>
            @else
                <p class="mt-10 text-[17px] leading-[1.65] text-muted dark:text-footer-muted">
                    {{ __('site.common.empty') }}
                </p>
            @endif
        </div>
    </section>

    {{-- ===================================================================== --}}
    {{-- PARTNERS — names as capitalised text between two rules, never logos    --}}
    {{-- ===================================================================== --}}
    <section data-section="partner-band" class="bg-ivory-deep py-16 text-ink dark:bg-ink-soft dark:text-slate-100 min-[769px]:py-[72px]">
        <div class="mx-auto w-full max-w-[1280px] px-5 md:px-6 desk:px-12">
            <div class="grid gap-4 desk:grid-cols-12 desk:items-end desk:gap-8">
                <h2 class="font-heading text-[26px] leading-[1.2] text-ink dark:text-slate-100 md:text-[30px] desk:col-span-7">
                    {{ $about['partners_title'] }}
                </h2>
                <p class="max-w-[46ch] text-[16px] leading-[1.6] text-muted dark:text-footer-muted md:text-[17px] desk:col-span-4 desk:col-start-9">
                    {{ $about['partners_subtitle'] }}
                </p>
            </div>

            <ul class="mt-8 grid grid-cols-2 gap-x-4 gap-y-4 border-y border-line-strong py-6 dark:border-footer-line min-[769px]:mt-10 min-[769px]:grid-cols-3 desk:grid-cols-5 desk:gap-x-6">
                @foreach($about['partner_names'] as $name)
                    <li class="text-[13px] font-semibold uppercase leading-[1.4] tracking-[0.08em] text-ink dark:text-slate-100 md:text-[15px]">
                        {{ $name }}
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- ===================================================================== --}}
    {{-- CTA — the shared closing band                                          --}}
    {{-- ===================================================================== --}}
    <section data-section="cta-band" class="bg-ink py-[64px] text-center text-ivory min-[769px]:py-[88px]">
        <div class="mx-auto flex w-full max-w-[880px] flex-col items-center px-5 md:px-6">
            <h2 class="mb-5 text-balance font-heading text-[30px] font-normal leading-[1.2] text-ivory min-[769px]:text-[40px] min-[769px]:leading-[1.15]">
                {{ __('site.cta-band.heading_line1') }}<br class="md:hidden"> {{ __('site.cta-band.heading_line2') }}
            </h2>
            <p class="mb-8 max-w-[56ch] text-[17px] leading-[1.7] text-footer-text">{{ __('site.cta-band.subheadline') }}</p>
            <x-public.editorial-button
                :href="localized_route('contact')"
                data-ga-event="cta_click"
                data-ga-params="{{ json_encode(['cta' => 'about_band']) }}"
            >
                {{ __('site.cta-band.button') }}
            </x-public.editorial-button>
        </div>
    </section>
@endsection