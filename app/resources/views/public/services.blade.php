@extends('publiclayouts.app')

@section('content')
    <section class="py-16 bg-white dark:bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h1 class="text-4xl font-bold text-gray-900 dark:text-gray-100 mb-4">Layanan</h1>
                <p class="text-gray-600 dark:text-gray-400 max-w-3xl mx-auto">
                    Solusi keuangan komprehensif untuk pertumbuhan bisnis Anda
                </p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($services as $service)
                    <div class="bg-gray-50 dark:bg-gray-800 rounded-xl p-6 hover:shadow-lg transition-shadow">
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
@endsection