@extends('publiclayouts.app')

@section('meta_title', __('site.team.title'))
@section('meta_description', __('site.team.subtitle'))

@section('content')
    <section class="py-16 bg-white dark:bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h1 class="text-4xl font-bold text-gray-900 dark:text-gray-100 mb-4">{{ __('site.team.title') }}</h1>
                <p class="text-gray-600 dark:text-gray-400 max-w-3xl mx-auto">{{ __('site.team.subtitle') }}</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($teamMembers as $member)
                    @php($photo = $member->getFirstMediaUrl('photo'))
                    <div class="bg-gray-50 dark:bg-gray-800 rounded-xl p-6 text-center hover:shadow-lg transition-shadow">
                        @if($photo)
                            <img src="{{ $photo }}" alt="{{ $member->name }}" class="w-24 h-24 rounded-full mx-auto object-cover mb-4">
                        @else
                            <div class="w-24 h-24 rounded-full bg-gray-200 dark:bg-gray-700 mx-auto mb-4 flex items-center justify-center">
                                <span class="text-2xl font-bold text-gray-400">{{ substr($member->name, 0, 1) }}</span>
                            </div>
                        @endif
                        <h2 class="text-xl font-semibold text-gray-900 dark:text-gray-100 mb-1">{{ $member->name }}</h2>
                        <p class="text-gray-600 dark:text-gray-400 mb-2">{{ $member->role }}</p>
                        @if($member->linkedin_url)
                            <a href="{{ $member->linkedin_url }}" target="_blank" rel="noopener noreferrer" class="text-blue-600 dark:text-blue-400 hover:underline text-sm">
                                LinkedIn
                            </a>
                        @endif
                    </div>
                @empty
                    <p class="text-center text-gray-600 dark:text-gray-400">{{ __('site.common.empty') }}</p>
                @endforelse
            </div>
        </div>
    </section>
@endsection
