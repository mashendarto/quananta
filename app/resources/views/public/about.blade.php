@extends('publiclayouts.app')

@section('meta_title', $page?->seo_title ?? __('site.about.title'))
@section('meta_description', $page?->seo_description ?? __('site.about.subtitle'))

@section('content')
    {{-- HERO --}}
    <section class="bg-primary py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl">
                <div class="w-16 h-1 bg-accent mb-6"></div>
                <h1 class="font-heading text-4xl sm:text-5xl font-bold text-white mb-4">
                    {{ $page->title ?? __('site.about.title') }}
                </h1>
                <p class="text-slate-300 text-lg leading-relaxed">
                    {{ $page->excerpt ?? __('site.about.subtitle') }}
                </p>
            </div>
        </div>
    </section>

    {{-- STORY (CMS-driven) + VISION --}}
    <section class="py-16 bg-white dark:bg-slate-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
                <div class="lg:col-span-2">
                    <h2 class="font-heading text-2xl font-bold text-primary dark:text-white mb-6">{{ __('site.about.story_title') }}</h2>
                    @if(filled($renderedContent))
                        <div class="prose prose-lg max-w-none text-slate-700 dark:text-slate-300">
                            {!! $renderedContent !!}
                        </div>
                    @else
                        <p class="text-slate-600 dark:text-slate-400 leading-relaxed mb-6">{{ __('site.about.subtitle') }}</p>
                        <p class="text-slate-600 dark:text-slate-400 leading-relaxed">{{ __('site.about.team_intro') }}</p>
                    @endif
                </div>
                <aside class="bg-slate-50 dark:bg-slate-800 rounded-xl p-8">
                    <h2 class="font-heading text-xl font-bold text-primary dark:text-white mb-3">{{ __('site.about.vision_title') }}</h2>
                    <p class="text-slate-600 dark:text-slate-400 leading-relaxed">{{ __('site.about.vision') }}</p>
                </aside>
            </div>
        </div>
    </section>

    {{-- VALUES --}}
    <section class="py-16 bg-slate-50 dark:bg-slate-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="font-heading text-2xl font-bold text-primary dark:text-white mb-10 text-center">{{ __('site.about.values_title') }}</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl mx-auto">
                @foreach(__('site.about.values') as $value)
                    <div class="bg-white dark:bg-slate-800 rounded-xl p-8 border-t-4 border-accent">
                        <h3 class="font-heading text-lg font-semibold text-primary dark:text-white mb-2">{{ $value['title'] }}</h3>
                        <p class="text-slate-600 dark:text-slate-400 leading-relaxed">{{ $value['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- TEAM PREVIEW --}}
    <section class="py-16 bg-white dark:bg-slate-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-end justify-between gap-4 mb-10">
                <div>
                    <h2 class="font-heading text-2xl font-bold text-primary dark:text-white mb-2">{{ __('site.about.team_title') }}</h2>
                    <p class="text-slate-600 dark:text-slate-400">{{ __('site.about.team_intro') }}</p>
                </div>
                <a href="{{ localized_route('team') }}" class="text-sm font-semibold text-primary dark:text-accent hover:underline">
                    {{ __('site.about.team_cta') }} →
                </a>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @forelse($teamMembers as $member)
                    @php($photo = $member->firstMediaUrl('photo', 'avatar'))
                    <div class="text-center">
                        @if($photo)
                            <img src="{{ $photo }}" alt="{{ $member->name }}"
                                 width="96" height="96" loading="lazy" decoding="async"
                                 class="w-24 h-24 rounded-full object-cover mx-auto mb-4">
                        @else
                            <div class="w-24 h-24 rounded-full bg-slate-200 dark:bg-slate-700 mx-auto mb-4 flex items-center justify-center">
                                <span class="font-heading text-2xl font-bold text-slate-400">{{ substr($member->name, 0, 1) }}</span>
                            </div>
                        @endif
                        <h3 class="font-heading text-lg font-semibold text-primary dark:text-white">{{ $member->name }}</h3>
                        <p class="text-sm text-slate-600 dark:text-slate-400">{{ $member->role }}</p>
                    </div>
                @empty
                    <p class="text-slate-600 dark:text-slate-400">{{ __('site.common.empty') }}</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- PARTNER NETWORK --}}
    <section class="bg-primary py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="font-heading text-xl font-semibold text-white mb-6">{{ __('site.trust.title') }}</h2>
            <div class="flex flex-wrap items-center justify-center gap-x-10 gap-y-4">
                <span class="font-heading text-lg font-semibold text-slate-300">{{ __('site.partners.bank_mandiri') }}</span>
                <span class="font-heading text-lg font-semibold text-slate-300">{{ __('site.partners.bank_bca') }}</span>
                <span class="font-heading text-lg font-semibold text-slate-300">{{ __('site.partners.bank_bni') }}</span>
                <span class="font-heading text-lg font-semibold text-slate-300">{{ __('site.partners.bank_cimb_niaga') }}</span>
                <span class="font-heading text-lg font-semibold text-slate-300">{{ __('site.partners.maybank') }}</span>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="py-16 bg-white dark:bg-slate-900">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="font-heading text-2xl font-bold text-primary dark:text-white mb-3">{{ __('site.cta-band.heading') }}</h2>
            <p class="text-slate-600 dark:text-slate-400 mb-6">{{ __('site.cta-band.subheadline') }}</p>
            <a href="{{ localized_route('contact') }}" class="inline-block bg-accent text-primary font-semibold px-6 py-3 rounded-lg hover:opacity-90 transition">
                {{ __('site.cta-band.button') }}
            </a>
        </div>
    </section>
@endsection
