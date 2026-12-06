@extends('publiclayouts.app')

@section('content')
    <!-- Hero Section -->
    <section class="bg-gradient-to-r from-blue-600 to-indigo-700 text-white py-20 lg:py-32">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold mb-6">
                Konsultasi Keuangan yang <span class="text-blue-200">Inovatif</span>
            </h1>
            <p class="text-xl text-blue-100 mb-10 max-w-3xl mx-auto">
                Membantu bisnis Anda mencapai tujuan keuangan melalui solusi konsultasi yang terpercaya.
            </p>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="{{ localized_route('contact') }}" class="inline-block bg-white text-blue-700 font-semibold px-8 py-4 rounded-lg hover:bg-gray-100 transition-colors">
                    Konsultasi Gratis
                </a>
                <a href="{{ localized_route('services') }}" class="inline-block bg-blue-500/20 text-white font-semibold px-8 py-4 rounded-lg hover:bg-blue-400 transition-colors">
                    Lihat Layanan
                </a>
            </div>
        </div>
    </section>

    <!-- Services Preview -->
    <section class="py-16 bg-gray-50 dark:bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 dark:text-gray-100 mb-4">Layanan Kami</h2>
                <p class="text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                    Solusi keuangan komprehensif untuk pertumbuhan bisnis Anda
                </p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($services as $service)
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 hover:shadow-xl transition-shadow">
                        <div class="text-blue-600 dark:text-blue-400 mb-4">
                            <svg class="h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6h-6v-6h6V5v6M9 19v-6h6v-6h-6v6m6 0v6h-6v-6h6v-6m6 0v6h-6v-6h6v-6"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 dark:text-gray-100 mb-2">{{ $service->title }}</h3>
                        <p class="text-gray-600 dark:text-gray-400 mb-4">{{ $service->short_description }}</p>
                        <a href="{{ localized_route('services.show', $service) }}" class="text-blue-600 dark:text-blue-400 hover:underline text-sm font-medium">
                            Pelajari lebih lanjut →
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Case Studies Preview -->
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 dark:text-gray-100 mb-4">Studi Kasus</h2>
                <p class="text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                    Hasil nyata untuk klien kami
                </p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($caseStudies as $caseStudy)
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow">
                        @if($caseStudy->cover_image)
                            <img src="{{ $caseStudy->cover_image }}" alt="{{ $caseStudy->title }}" class="w-full h-48 object-cover">
                        @endif
                        <div class="p-6">
                            <h3 class="text-xl font-semibold text-gray-900 dark:text-gray-100 mb-2">{{ $caseStudy->title }}</h3>
                            <p class="text-gray-600 dark:text-gray-400 text-sm mb-4">{{ Str::limit($caseStudy->short_description, 100) }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Blog Preview -->
    <section class="py-16 bg-gray-50 dark:bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 dark:text-gray-100 mb-4">Blog Terbaru</h2>
                <p class="text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                    Berita dan insight keuangan terkini
                </p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($featuredPosts as $post)
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow">
                        @if($post->featured_image)
                            <img src="{{ $post->featured_image }}" alt="{{ $post->title }}" class="w-full h-48 object-cover">
                        @endif
                        <div class="p-6">
                            <h3 class="text-xl font-semibold text-gray-900 dark:text-gray-100 mb-2">{{ $post->title }}</h3>
                            <p class="text-gray-600 dark:text-gray-400 text-sm mb-4">{{ Str::limit($post->excerpt ?? '', 150) }}</p>
                            <a href="{{ localized_route('blog.show', $post) }}" class="text-blue-600 dark:text-blue-400 hover:underline text-sm font-medium">
                                Baca →
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection