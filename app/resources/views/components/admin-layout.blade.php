<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Quananta Admin') }} | {{ $title ?? 'Dashboard' }}</title>

    {{-- Early dark mode init (prevents flash of wrong theme). The nonce keeps
         it past the CSP, which ignores 'unsafe-inline' when a nonce is set. --}}
    <script nonce="{{ $cspNonce }}">
        if (localStorage.getItem('darkMode') === 'true' || (!localStorage.getItem('darkMode') && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        }
    </script>

    @vite(['resources/css/app.css', 'resources/js/admin/app.js'])

    @stack('styles')
</head>
<body class="h-full bg-gray-50 dark:bg-gray-900 antialiased font-sans" x-data="{ darkMode: false, sidebarOpen: false }" x-init="darkMode = localStorage.getItem('darkMode') === 'true' || (!localStorage.getItem('darkMode') && window.matchMedia('(prefers-color-scheme: dark)').matches); document.documentElement.classList.toggle('dark', darkMode); $watch('darkMode', v => { localStorage.setItem('darkMode', v); document.documentElement.classList.toggle('dark', v); })">
    <div class="flex h-full">
        @include('admin.partials.sidebar')

        {{-- Mobile sidebar overlay --}}
        <div x-show="sidebarOpen"
             x-transition:enter="transition-opacity ease-linear duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-linear duration-300"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-40 bg-black/50 lg:hidden"
             @click="sidebarOpen = false"
             aria-hidden="true"></div>

        <div class="flex flex-col flex-1 min-w-0">
            @include('admin.partials.header')
            <main class="flex-1 p-6 lg:p-8">
                @if(isset($breadcrumbs))
                    @include('admin.partials.breadcrumbs', ['breadcrumbs' => $breadcrumbs])
                @endif
                @include('admin.partials.flash')
                {{ $slot }}
            </main>
            <footer class="border-t border-gray-200 dark:border-gray-700 py-4 px-6 lg:px-8">
                <p class="text-sm text-gray-500 dark:text-gray-400 text-center">
                    &copy; {{ date('Y') }} {{ config('app.name', 'Quananta') }}. Hak cipta dilindungi.
                </p>
            </footer>
        </div>
    </div>

    @stack('scripts')

    <x-admin.media-picker />
</body>
</html>