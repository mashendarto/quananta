{{-- Tabs block: Alpine-powered tabbed panels --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10"
    x-data="{ active: 0 }"
>
    @if (filled($title ?? ''))
        <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 dark:text-gray-100 mb-6">{{ $title }}</h2>
    @endif

    <div class="border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden">
        <div class="flex border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900/40" role="tablist">
            @forelse ($items ?? [] as $index => $item)
                <button
                    type="button"
                    role="tab"
                    class="px-4 py-2.5 text-sm font-medium transition"
                    :class="active === {{ $index }} ? 'text-indigo-600 dark:text-indigo-400 border-b-2 border-indigo-500' : 'text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300'"
                    @click="active = {{ $index }}"
                    :aria-selected="active === {{ $index }}"
                >
                    {{ $item['title'] ?? '' }}
                </button>
            @empty
                <span class="px-4 py-2.5 text-sm text-gray-400 dark:text-gray-500">Tab akan tampil di sini.</span>
            @endforelse
        </div>

        <div class="p-4">
            @forelse ($items ?? [] as $index => $item)
                <div x-show="active === {{ $index }}" x-cloak class="text-sm text-gray-600 dark:text-gray-400 whitespace-pre-line">
                    {{ $item['content'] ?? '' }}
                </div>
            @empty
                <div class="py-8 text-center text-sm text-gray-400 dark:text-gray-500">Isi tab akan tampil di sini.</div>
            @endforelse
        </div>
    </div>
</section>
