{{-- List block: one item per line in a plain textarea --}}
@php
    $listItems = collect(preg_split('/\r\n|\r|\n/', (string) ($items ?? '')))
        ->map(fn ($item) => trim($item))
        ->filter()
        ->values();
@endphp
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    @if ($listItems->isNotEmpty())
        @if (($style ?? 'unordered') === 'ordered')
            <ol class="list-decimal space-y-2 pl-5 text-gray-700 dark:text-gray-300">
                @foreach ($listItems as $item)
                    <li>{{ $item }}</li>
                @endforeach
            </ol>
        @else
            <ul class="list-disc space-y-2 pl-5 text-gray-700 dark:text-gray-300">
                @foreach ($listItems as $item)
                    <li>{{ $item }}</li>
                @endforeach
            </ul>
        @endif
    @endif
</section>
