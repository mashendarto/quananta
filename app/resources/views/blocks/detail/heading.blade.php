{{-- Detail variant: section heading inside prose --}}
@php
    $headingLevel = ($level ?? '2') === '3' ? 'h3' : 'h2';
@endphp
@if (filled($text ?? ''))
    @if ($headingLevel === 'h3')
        <h3 class="mb-3 mt-8 text-[17px] font-semibold leading-[1.4] text-ink first:mt-0 dark:text-slate-100 md:text-[19px]">{{ $text }}</h3>
    @else
        <h2 class="mb-4 mt-12 font-heading text-[24px] font-normal leading-[1.2] text-ink first:mt-0 dark:text-slate-100 md:text-[30px]">{{ $text }}</h2>
    @endif
@endif
