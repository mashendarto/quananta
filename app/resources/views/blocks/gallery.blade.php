{{-- Gallery block: titled image grid of items picked from the media library --}}
@php($galleryItems = is_array($items ?? null) ? $items : [])
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    @if (filled($title ?? ''))
        <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 dark:text-gray-100 mb-6">{{ $title }}</h2>
    @endif

    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
        @forelse ($galleryItems as $item)
            <figure>
                <img src="{{ $item['url'] ?? '' }}" alt="{{ $item['alt'] ?? '' }}" decoding="async" class="w-full aspect-[4/3] rounded-lg object-cover" loading="lazy">

                @if (filled($item['caption'] ?? ''))
                    <figcaption class="mt-2 text-sm text-gray-500 dark:text-gray-400">{{ $item['caption'] }}</figcaption>
                @endif
            </figure>
        @empty
            <div class="col-span-full border-2 border-dashed border-gray-200 dark:border-gray-700 rounded-lg py-12 text-center text-sm text-gray-400 dark:text-gray-500">
                Gambar galeri akan tampil di sini.
            </div>
        @endforelse
    </div>
</section>
