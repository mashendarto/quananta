{{-- Stats block: titled key-figure grid --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    @if (filled($title ?? ''))
        <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 dark:text-gray-100 mb-6">{{ $title }}</h2>
    @endif

    <dl class="grid grid-cols-2 sm:grid-cols-4 gap-6">
        @forelse ($items ?? [] as $item)
            <div class="text-center">
                <dt class="text-3xl font-bold text-indigo-600 dark:text-indigo-400">{{ $item['value'] ?? '' }}</dt>
                <dd class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ $item['label'] ?? '' }}</dd>
            </div>
        @empty
            <div class="col-span-full border-2 border-dashed border-gray-200 dark:border-gray-700 rounded-lg py-10 text-center text-sm text-gray-400 dark:text-gray-500">
                Statistik akan tampil di sini.
            </div>
        @endforelse
    </dl>
</section>
