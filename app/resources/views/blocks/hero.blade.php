{{-- Hero block: section opener with heading, subheading and optional CTA button --}}
<section class="bg-gradient-to-br from-indigo-600 to-indigo-800 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24 text-center">
        <h1 class="text-4xl sm:text-5xl font-bold tracking-tight">{{ $heading ?? '' }}</h1>

        @if (filled($subheading ?? ''))
            <p class="mt-4 text-lg sm:text-xl text-indigo-100 max-w-3xl mx-auto">{{ $subheading }}</p>
        @endif

        @if (filled($button_text ?? '') && filled($button_url ?? ''))
            <a
                href="{{ $button_url }}"
                class="mt-8 inline-flex items-center px-6 py-3 rounded-lg bg-white text-indigo-700 font-medium hover:bg-indigo-50 transition"
            >
                {{ $button_text }}
            </a>
        @endif
    </div>
</section>
