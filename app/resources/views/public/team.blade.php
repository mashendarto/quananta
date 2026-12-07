@extends('publiclayouts.app')

@section('meta_title', __('site.team.title'))
@section('meta_description', __('site.team.subtitle'))

@section('content')
    {{-- HERO --}}
    <section class="bg-primary py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl">
                <div class="w-16 h-1 bg-accent mb-6"></div>
                <h1 class="font-heading text-4xl sm:text-5xl font-bold text-white mb-4">
                    {{ __('site.team.title') }}
                </h1>
                <p class="text-slate-300 text-lg leading-relaxed">
                    {{ __('site.team.subtitle') }}
                </p>
            </div>
        </div>
    </section>

    {{-- TEAM GRID --}}
    <section class="py-16 bg-white dark:bg-slate-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                @forelse($teamMembers as $member)
                    @php($photo = $member->firstMediaUrl('photo', 'avatar'))
                    <div class="bg-slate-50 dark:bg-slate-800 rounded-xl p-6 text-center border-t-4 border-accent flex flex-col">
                        @if($photo)
                            <img src="{{ $photo }}" alt="{{ $member->name }}"
                                 width="112" height="112" loading="lazy" decoding="async"
                                 class="w-28 h-28 rounded-full object-cover mx-auto mb-4">
                        @else
                            <div class="w-28 h-28 rounded-full bg-slate-200 dark:bg-slate-700 mx-auto mb-4 flex items-center justify-center">
                                <span class="font-heading text-3xl font-bold text-slate-400">{{ mb_substr($member->name, 0, 1) }}</span>
                            </div>
                        @endif
                        <h2 class="font-heading text-xl font-semibold text-primary dark:text-white mb-1">{{ $member->name }}</h2>
                        <p class="text-slate-600 dark:text-slate-400 mb-4">{{ $member->role }}</p>

                        <div class="mt-auto flex flex-col items-center gap-2">
                            @if(filled($member->bio))
                                <button type="button"
                                        @click="$refs['member-{{ $member->id }}'].showModal()"
                                        aria-haspopup="dialog"
                                        class="rounded text-sm font-semibold text-primary hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-800 dark:text-accent dark:focus-visible:ring-accent">
                                    {{ __('site.team.view_profile') }}
                                </button>
                            @endif
                            @if($member->linkedin_url)
                                <a href="{{ $member->linkedin_url }}" target="_blank" rel="noopener noreferrer"
                                   class="rounded text-sm text-slate-600 hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-800 dark:text-slate-400 dark:hover:text-accent dark:focus-visible:ring-accent">
                                    LinkedIn
                                </a>
                            @endif
                        </div>
                    </div>

                    @if(filled($member->bio))
                        <dialog x-ref="member-{{ $member->id }}"
                                aria-labelledby="member-{{ $member->id }}-name"
                                class="rounded-xl p-0 max-w-lg w-full bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 backdrop:bg-slate-900/60">
                            <div class="p-6">
                                <div class="flex items-start justify-between gap-4 mb-4">
                                    <div>
                                        <h2 id="member-{{ $member->id }}-name" class="font-heading text-xl font-bold text-primary dark:text-white">{{ $member->name }}</h2>
                                        <p class="text-sm text-slate-600 dark:text-slate-400">{{ $member->role }}</p>
                                    </div>
                                    <button type="button" @click="$refs['member-{{ $member->id }}'].close()"
                                            aria-label="{{ __('site.team.close') }}"
                                            class="rounded text-2xl leading-none text-slate-400 hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-800 dark:hover:text-white dark:focus-visible:ring-accent">&times;</button>
                                </div>
                                <p class="leading-relaxed mb-4">{{ $member->bio }}</p>
                                @if($member->linkedin_url)
                                    <a href="{{ $member->linkedin_url }}" target="_blank" rel="noopener noreferrer"
                                       class="rounded text-sm font-semibold text-primary hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-800 dark:text-accent dark:focus-visible:ring-accent">
                                        LinkedIn →
                                    </a>
                                @endif
                            </div>
                        </dialog>
                    @endif
                @empty
                    <p class="text-center text-slate-600 dark:text-slate-400 sm:col-span-2 lg:col-span-3 xl:col-span-4">{{ __('site.common.empty') }}</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="py-16 bg-slate-50 dark:bg-slate-950">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="font-heading text-2xl font-bold text-primary dark:text-white mb-3">{{ __('site.cta-band.heading') }}</h2>
            <p class="text-slate-600 dark:text-slate-400 mb-6">{{ __('site.cta-band.subheadline') }}</p>
            <a href="{{ localized_route('contact') }}" class="inline-block rounded-lg bg-primary px-6 py-3 font-semibold text-white transition hover:bg-primary-600 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-800 focus-visible:ring-offset-2 dark:focus-visible:ring-accent">
                {{ __('site.cta-band.button') }}
            </a>
        </div>
    </section>
@endsection
