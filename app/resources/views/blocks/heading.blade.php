{{-- Heading block: H2 or H3, used as a section label inside long content --}}
@php
    $headingLevel = ($level ?? '2') === '3' ? 'h3' : 'h2';
@endphp
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10">
    @if (filled($text ?? ''))
        @if ($headingLevel === 'h3')
            <h3 class="text-xl font-bold text-gray-900 dark:text-gray-100">{{ $text }}</h3>
        @else
            <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 dark:text-gray-100">{{ $text }}</h2>
        @endif
    @endif
</section>
