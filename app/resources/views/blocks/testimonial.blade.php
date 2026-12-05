{{-- Testimonial block: customer quote with optional author --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <figure class="max-w-3xl mx-auto text-center">
        <blockquote class="text-xl sm:text-2xl text-gray-700 dark:text-gray-300 italic leading-relaxed">
            &ldquo;{{ $quote ?? '' }}&rdquo;
        </blockquote>

        @if (filled($author ?? ''))
            <figcaption class="mt-4 text-sm font-medium text-gray-500 dark:text-gray-400">
                &mdash; {{ $author }}
            </figcaption>
        @endif
    </figure>
</section>
