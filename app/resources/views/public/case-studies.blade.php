@extends('publiclayouts.app')

@section('content')
    <section class="py-16 bg-white dark:bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h1 class="text-4xl font-bold text-gray-900 dark:text-gray-100 mb-4">Studi Kasus</h1>
                <p class="text-gray-600 dark:text-gray-400 max-w-3xl mx-auto">
                    Hasil nyata untuk klien kami
                </p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($caseStudies as $caseStudy)
                    <div class="bg-gray-50 dark:bg-gray-800 rounded-xl p-6 hover:shadow-lg transition-shadow">
                        @if($caseStudy->cover_image)
                            <img src="{{ $caseStudy->cover_image }}" alt="{{ $caseStudy->title }}" class="w-full h-32 object-cover rounded-lg mb-4">
                        @endif
                        <h3 class="text-xl font-semibold text-gray-900 dark:text-gray-100 mb-2">{{ $caseStudy->title }}</h3>
                        @if($caseStudy->client_name)
                            <p class="text-gray-500 dark:text-gray-400 text-sm mb-2">Klien: {{ $caseStudy->client_name }}</p>
                        @endif
                        <p class="text-gray-600 dark:text-gray-400 text-sm mb-4">{{ Str::limit($caseStudy->short_description, 100) }}</p>
                        <a href="{{ localized_route('case-studies.show', $caseStudy) }}" class="text-blue-600 dark:text-blue-400 hover:underline text-sm font-medium">
                            Lihat detail →
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection