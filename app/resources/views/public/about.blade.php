@extends('publiclayouts.app')

@section('content')
    <section class="py-16 bg-white dark:bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h1 class="text-4xl font-bold text-gray-900 dark:text-gray-100 mb-4">Tentang Kami</h1>
                <p class="text-gray-600 dark:text-gray-400 max-w-3xl mx-auto">
                    Quananta adalah firm financial consulting yang berkomitmen untuk membantu bisnis Indonesia mencapai tujuan keuangan mereka.
                </p>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100 mb-4">Visi & Misi</h2>
                    <p class="text-gray-600 dark:text-gray-400 mb-6">
                        Kami hadir untuk memberikan solusi keuangan yang terintegrasi, berkelanjutan, dan berbasis data.
                    </p>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-2">Tim Kami</h3>
                    <p class="text-gray-600 dark:text-gray-400">
                        Tim ahli kami terdiri dari profesional dengan pengalaman puluhan tahun di bidang keuangan, investasi, dan manajemen risiko.
                    </p>
                </div>
                <div class="bg-gray-100 dark:bg-gray-800 rounded-xl p-8">
                    <div class="text-center">
                        <div class="text-blue-600 dark:text-blue-400 mb-4">
                            <svg class="h-24 w-24 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-gray-100 mb-2">Quananta</h3>
                        <p class="text-gray-600 dark:text-gray-400">Financial Consulting</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection