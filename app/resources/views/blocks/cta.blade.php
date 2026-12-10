{{-- CTA block: call-to-action banner with optional button --}}
<section class="bg-gray-900 dark:bg-gray-800 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 text-center">
        <h2 class="text-2xl sm:text-3xl font-bold tracking-tight">{{ $heading ?? '' }}</h2>

        @if (filled($text ?? ''))
            <p class="mt-3 text-gray-300 max-w-2xl mx-auto whitespace-pre-line">{{ $text }}</p>
        @endif

        @if (filled($button_text ?? '') && filled($button_url ?? ''))
            <a
                href="{{ $button_url }}"
                class="mt-8 inline-flex items-center px-6 py-3 rounded-lg bg-indigo-500 text-white font-medium hover:bg-indigo-400 transition"
                data-ga-event="cta_click" data-ga-params="{{ json_encode(['cta' => 'content_block']) }}"
            >
                {{ $button_text }}
            </a>
        @endif
    </div>
</section>
