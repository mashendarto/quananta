{{-- Accordion block: Alpine-powered collapsible items --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10"
    x-data="{ open: null }"
>
    @if (filled($title ?? ''))
        <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 dark:text-gray-100 mb-6">{{ $title }}</h2>
    @endif

    <div class="divide-y divide-gray-200 dark:divide-gray-700 border border-gray-200 dark:border-gray-700 rounded-lg">
        @forelse ($items ?? [] as $index => $item)
            <div>
                <button
                    type="button"
                    class="flex w-full items-center justify-between px-4 py-3 text-left font-medium text-gray-900 dark:text-gray-100 hover:bg-gray-50 dark:hover:bg-gray-900/40 transition"
                    @click="open = open === {{ $index }} ? null : {{ $index }}"
                    :aria-expanded="open === {{ $index }}"
                >
                    {{ $item['title'] ?? '' }}
                    <svg class="w-5 h-5 shrink-0 transition-transform" :class="open === {{ $index }} ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                <div x-show="open === {{ $index }}" x-cloak class="px-4 pb-4 text-sm text-gray-600 dark:text-gray-400 whitespace-pre-line">
                    {{ $item['content'] ?? '' }}
                </div>
            </div>
        @empty
            <div class="px-4 py-10 text-center text-sm text-gray-400 dark:text-gray-500">
                Item accordion akan tampil di sini.
            </div>
        @endforelse
    </div>
</section>
