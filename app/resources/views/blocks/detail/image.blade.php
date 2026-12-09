{{-- Detail variant: figure that fits the prose column --}}
@if (filled($url ?? ''))
    <figure class="mb-8">
        <img
            src="{{ $url }}"
            alt="{{ $alt ?? '' }}"
            width="1200"
            height="800"
            loading="lazy"
            decoding="async"
            class="block aspect-[3/2] w-full border border-line object-cover dark:border-footer-line"
        >
        @if (filled($caption ?? ''))
            <figcaption class="mt-3 text-[13px] leading-[1.5] text-muted dark:text-footer-muted">{{ $caption }}</figcaption>
        @endif
    </figure>
@endif
