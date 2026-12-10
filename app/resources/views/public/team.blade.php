@extends('publiclayouts.app')

@section('meta_title', __('site.team.title'))
@section('meta_description', __('site.team.subtitle'))

@section('content')
    {{-- ===================================================================== --}}
    {{-- MASTHEAD — approved 7/5: H1 left, subhead bottom-aligned right        --}}
    {{-- ===================================================================== --}}
    <section data-section="page-hero" class="bg-ink pb-[72px] pt-16 text-ivory min-[769px]:pt-[88px]">
        <div class="mx-auto w-full max-w-[1280px] px-5 md:px-6 desk:px-12">
            <div class="grid gap-4 desk:grid-cols-12 desk:items-end desk:gap-x-8">
                <h1 class="text-balance font-heading text-[36px] font-normal leading-[1.14] tracking-[-0.02em] text-ivory md:text-[40px] md:leading-[1.12] lg:text-[48px] lg:leading-[1.08] desk:col-span-7 desk:text-[56px] xl:text-[64px]">
                    {{ __('site.team.title') }}
                </h1>
                <p class="max-w-[46ch] text-[17px] leading-[1.6] text-footer-text md:text-[20px] md:leading-[1.45] desk:col-span-4 desk:col-start-9">
                    {{ __('site.team.subtitle') }}
                </p>
            </div>

            <hr class="mt-12 h-px border-0 bg-footer-line">
        </div>
    </section>

    {{-- ===================================================================== --}}
    {{-- TEAM GRID — four unframed 4:5 plates, no photography required         --}}
    {{-- The portrait is optional: when a member has no photo the plate falls   --}}
    {{-- back to a typographic monogram, which is the shipped state until real  --}}
    {{-- portraits are uploaded. AI faces are not acceptable substitutes.       --}}
    {{-- ===================================================================== --}}
    <section data-section="team-grid" class="bg-paper pb-20 pt-12 text-ink dark:bg-night dark:text-slate-100 min-[769px]:pb-[112px] min-[769px]:pt-[72px]">
        <div class="mx-auto w-full max-w-[1280px] px-5 md:px-6 desk:px-12">
            @if($teamMembers->isNotEmpty())
                <div class="grid grid-cols-1 gap-x-8 gap-y-12 min-[768px]:grid-cols-2 min-[1025px]:grid-cols-4">
                    @foreach($teamMembers as $member)
                        @php
                            $photo = $member->firstMediaUrl('photo', 'portrait', 'avatar');
                            $initials = collect(preg_split('/\s+/', trim($member->name)))
                                ->filter()
                                ->take(2)
                                ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
                                ->implode('');
                        @endphp

                        <article class="team-member flex flex-col">
                            @if($photo)
                                {{-- 640×800 covers the widest 4:5 slot at 2x. The hero
                                     headline is the LCP element on this page, so the
                                     portraits stay lazy and never compete with it. --}}
                                <img src="{{ $photo }}"
                                     alt="{{ $member->name }}"
                                     width="640"
                                     height="800"
                                     loading="lazy"
                                     decoding="async"
                                     class="block aspect-[4/5] w-full border border-line object-cover dark:border-footer-line">
                            @else
                                <div class="flex aspect-[4/5] w-full items-center justify-center border border-line bg-ivory-deep dark:border-footer-line dark:bg-ink-soft" aria-hidden="true">
                                    <span class="team-initials text-[48px] font-normal uppercase leading-none tracking-[0.04em] text-gold-text dark:text-gold font-heading">{{ $initials }}</span>
                                </div>
                            @endif

                            <h2 class="mt-6 font-heading text-[22px] font-normal leading-[1.3] text-ink dark:text-slate-100 min-[769px]:text-[24px]">
                                {{ $member->name }}
                            </h2>
                            <p class="mt-1.5 text-[15px] leading-[1.5] text-muted dark:text-footer-muted">
                                {{ $member->role }}
                            </p>

                            @if(filled($member->bio) || filled($member->linkedin_url))
                                <div class="mt-auto flex w-full items-center justify-between gap-4 pt-5">
                                    @if(filled($member->bio))
                                        {{-- The visual label is the same on every card, so the
                                             accessible name carries the member's name. --}}
                                        <button type="button"
                                                @click="$refs['member-{{ $member->id }}'].showModal()"
                                                aria-haspopup="dialog"
                                                aria-label="{{ __('site.team.view_profile') }}: {{ $member->name }}"
                                                class="group inline-flex min-h-11 items-center gap-1.5 text-[15px] font-medium leading-[1.4] text-ink underline decoration-1 underline-offset-4 transition-colors hover:text-gold-text hover:decoration-gold-text dark:text-slate-100 dark:hover:text-gold dark:hover:decoration-gold">
                                            {{ __('site.team.view_profile') }}
                                            <span aria-hidden="true" class="inline-block transition-transform duration-150 group-hover:translate-x-0.5">→</span>
                                        </button>
                                    @endif

                                    @if($member->linkedin_url)
                                        <a href="{{ $member->linkedin_url }}"
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           class="inline-flex min-h-11 items-center gap-1 text-[14px] leading-[1.4] text-muted transition-colors hover:text-ink hover:underline hover:decoration-gold hover:underline-offset-4 dark:text-footer-muted dark:hover:text-ivory">
                                            LinkedIn
                                            <span aria-hidden="true">↗</span>
                                        </a>
                                    @endif
                                </div>
                            @endif
                        </article>

                        @if(filled($member->bio))
                            <dialog x-ref="member-{{ $member->id }}"
                                    aria-labelledby="member-{{ $member->id }}-name"
                                    aria-describedby="member-{{ $member->id }}-bio"
                                    class="m-auto w-[min(560px,calc(100vw-40px))] rounded-[2px] border border-line-strong bg-paper p-6 text-left text-ink backdrop:bg-ink/60 md:p-10 dark:border-footer-line dark:bg-ink-soft dark:text-slate-100">
                                <button type="button"
                                        @click="$refs['member-{{ $member->id }}'].close()"
                                        aria-label="{{ __('site.team.close') }}"
                                        class="absolute right-6 top-6 inline-flex h-11 w-11 items-center justify-center rounded-[2px] text-2xl leading-none text-muted transition-colors hover:text-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-gold-text dark:text-footer-muted dark:hover:text-ivory dark:focus-visible:outline-gold">
                                    &times;
                                </button>

                                <h2 id="member-{{ $member->id }}-name"
                                    class="pr-12 font-heading text-[28px] font-normal leading-[1.2] text-ink dark:text-slate-100 md:text-[32px]">
                                    {{ $member->name }}
                                </h2>
                                <p class="mt-1.5 text-[15px] leading-[1.5] text-muted dark:text-footer-muted">
                                    {{ $member->role }}
                                </p>

                                <hr class="mt-6 h-px border-0 bg-line dark:bg-footer-line">

                                <p id="member-{{ $member->id }}-bio"
                                   class="mt-6 max-w-[48ch] text-[17px] leading-[1.7]">
                                    {{ $member->bio }}
                                </p>

                                @if($member->linkedin_url)
                                    <a href="{{ $member->linkedin_url }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="mt-6 inline-flex min-h-11 items-center gap-1 text-[15px] font-semibold leading-[1.4] text-ink underline decoration-1 underline-offset-4 transition-colors hover:text-gold-text hover:decoration-gold-text dark:text-slate-100 dark:hover:text-gold dark:hover:decoration-gold">
                                        LinkedIn
                                        <span aria-hidden="true">↗</span>
                                    </a>
                                @endif
                            </dialog>
                        @endif
                    @endforeach
                </div>
            @else
                <p class="text-[17px] leading-[1.65] text-muted dark:text-footer-muted">
                    {{ __('site.common.empty') }}
                </p>
            @endif
        </div>
    </section>

    {{-- ===================================================================== --}}
    {{-- CTA — the shared closing band                                          --}}
    {{-- ===================================================================== --}}
    <section data-section="cta-band" class="bg-ink py-[88px] text-center text-ivory">
        <div class="mx-auto flex w-full max-w-[880px] flex-col items-center px-5 md:px-6">
            <h2 class="mb-5 text-balance font-heading text-[30px] font-normal leading-[1.2] text-ivory min-[769px]:text-[40px] min-[769px]:leading-[1.15]">
                {{ __('site.cta-band.heading_line1') }}<br class="md:hidden"> {{ __('site.cta-band.heading_line2') }}
            </h2>
            <p class="mb-8 max-w-[56ch] text-[17px] leading-[1.7] text-footer-text">{{ __('site.cta-band.subheadline') }}</p>
            <x-public.editorial-button
                :href="localized_route('contact')"
                data-ga-event="cta_click"
                data-ga-params="{{ json_encode(['cta' => 'team_band']) }}"
            >
                {{ __('site.cta-band.button') }}
            </x-public.editorial-button>
        </div>
    </section>
@endsection