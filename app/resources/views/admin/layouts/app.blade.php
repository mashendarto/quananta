<!DOCTYPE html>
<html lang="id" class="h-full" x-data="{ darkMode: false, sidebarOpen: false }" x-init="darkMode = localStorage.getItem('darkMode') === 'true' || (!localStorage.getItem('darkMode') && window.matchMedia('(prefers-color-scheme: dark)').matches); document.documentElement.classList.toggle('dark', darkMode); $watch('darkMode', v => { localStorage.setItem('darkMode', v); document.documentElement.classList.toggle('dark', v); })">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Quananta Admin') }} | {{ $title ?? 'Dashboard' }}</title>

    @vite(['resources/css/app.css', 'resources/js/admin/app.js'])

    @stack('styles')
</head>
<body class="h-full bg-gray-50 dark:bg-gray-900 antialiased font-sans">

    {{-- Mobile sidebar overlay --}}
    <div x-show="sidebarOpen" x-transition:enter="transition-opacity ease-linear duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition-opacity ease-linear duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 z-40 bg-black/50 lg:hidden" @click="sidebarOpen = false" aria-hidden="true"></div>

    <div class="flex h-full">
        {{-- Sidebar --}}
        @include('admin.partials.sidebar')

        {{-- Main content --}}
        <div class="flex flex-col flex-1 lg:ml-64">
            {{-- Top header --}}
            @include('admin.partials.header')

            {{-- Page content --}}
            <main class="flex-1 p-6 lg:p-8">
                {{-- Breadcrumbs --}}
                @if(isset($breadcrumbs))
                    @include('admin.partials.breadcrumbs', ['breadcrumbs' => $breadcrumbs])
                @endif

                {{-- Flash messages --}}
                @include('admin.partials.flash')

                {{-- Page content --}}
                {{ $slot }}
            </main>

            {{-- Footer --}}
            <footer class="border-t border-gray-200 dark:border-gray-700 py-4 px-6 lg:px-8">
                <p class="text-sm text-gray-500 dark:text-gray-400 text-center">
                    &copy; {{ date('Y') }} {{ config('app.name', 'Quananta') }}. Hak cipta dilindungi.
                </p>
            </footer>
        </div>
    </div>

    @stack('scripts')
</body>
</html>