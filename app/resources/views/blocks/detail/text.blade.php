{{-- Detail variant: bare paragraphs, styled by the page's prose container --}}
@php
    $paragraphs = collect(preg_split('/\R{2,}/', trim((string) ($text ?? ''))))
        ->map(fn ($paragraph) => trim($paragraph))
        ->filter()
        ->values();
@endphp
@foreach ($paragraphs as $paragraph)
    <p class="mb-5 whitespace-pre-line text-[18px] leading-[1.75] text-ink last:mb-0 dark:text-slate-100 md:text-[19px]">{{ $paragraph }}</p>
@endforeach
