<!DOCTYPE html>
<html lang="id" class="h-full" x-data="{ darkMode: false }" x-init="darkMode = localStorage.getItem('darkMode') === 'true' || (!localStorage.getItem('darkMode') && window.matchMedia('(prefers-color-scheme: dark)').matches); document.documentElement.classList.toggle('dark', darkMode); $watch('darkMode', v => { localStorage.setItem('darkMode', v); document.documentElement.classList.toggle('dark', v); })">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Quananta Admin') }} | {{ $title ?? 'Masuk' }}</title>

    @vite(['resources/css/app.css', 'resources/js/admin/app.js'])

    @stack('styles')
</head>
<body class="h-full bg-gray-50 dark:bg-gray-900 antialiased font-sans">
    <div class="min-h-full flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="w-full max-w-md">
            {{ $slot }}
        </div>
    </div>

    @stack('scripts')
</body>
</html>
