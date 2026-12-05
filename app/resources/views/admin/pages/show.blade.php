<x-admin-layout :breadcrumbs="[['label' => 'Dashboard', 'url' => route('admin.dashboard')], ['label' => 'Halaman', 'url' => route('admin.pages.index')], ['label' => $page->title]]">
    <x-slot:title>{{ $page->title }}</x-slot:title>

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $page->title }}</h1>
        <p class="text-gray-600 dark:text-gray-400 mt-1">Slug: <code class="bg-gray-100 dark:bg-gray-800 px-2 py-0.5 rounded text-sm">{{ $page->slug }}</code></p>
        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Status: <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $page->status->badgeColor() }}">{{ $page->status->label() }}</span></p>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
            <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Konten</h2>
        </div>

        <div class="px-6 py-4">
            @if (! empty($renderedContent ?? $page->contentBlocks()))
                <div class="prose dark:prose-invert max-w-none">
                    {{ $renderedContent ?? '' }}
                </div>
            @else
                <p class="text-gray-500 dark:text-gray-400 text-sm">Belum ada blok konten.</p>
            @endif
        </div>
    </div>

    <div class="mt-6">
        <a href="{{ route('admin.pages.edit', $page) }}"
           class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v12a2 2 0 002 2h12a2 2 0 002-2v-5m-5 0v-5a3 3 0 00-3-3H8a3 3 0 00-3 3v5h6z"/>
            </svg>
            Edit Halaman
        </a>
    </div>
</x-admin-layout>