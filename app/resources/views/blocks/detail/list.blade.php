{{-- Detail variant: bare list, gold markers --}}
@php
    $listItems = collect(preg_split('/\r\n|\r|\n/', (string) ($items ?? '')))
        ->map(fn ($item) => trim($item))
        ->filter()
        ->values();
@endphp
@if ($listItems->isNotEmpty())
    @if (($style ?? 'unordered') === 'ordered')
        <ol class="mb-6 list-decimal space-y-2 pl-5 text-[18px] leading-[1.7] text-ink marker:text-gold dark:text-slate-100 md:text-[19px]">
            @foreach ($listItems as $item)
                <li>{{ $item }}</li>
            @endforeach
        </ol>
    @else
        <ul class="mb-6 list-disc space-y-2 pl-4 text-[18px] leading-[1.7] text-ink marker:text-gold dark:text-slate-100 md:text-[19px]">
            @foreach ($listItems as $item)
                <li>{{ $item }}</li>
            @endforeach
        </ul>
    @endif
@endif
