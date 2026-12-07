{{-- Image block: single image with optional alt text and caption --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <figure>
        @if (filled($url ?? ''))
            <img src="{{ $url }}" alt="{{ $alt ?? '' }}" decoding="async" class="w-full rounded-lg object-cover" loading="lazy">
        @endif

        @if (filled($caption ?? ''))
            <figcaption class="mt-2 text-sm text-gray-500 dark:text-gray-400 text-center">{{ $caption }}</figcaption>
        @endif
    </figure>
</section>
