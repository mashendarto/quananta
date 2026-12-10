{{-- Detail variant: gallery grid inside the prose column --}}
@php($galleryItems = is_array($items ?? null) ? $items : [])
@if (filled($title ?? ''))
    <h2 class="mb-4 mt-12 font-heading text-[24px] font-normal leading-[1.2] text-ink first:mt-0 dark:text-slate-100 md:text-[30px]">{{ $title }}</h2>
@endif

<div class="mb-8 grid grid-cols-2 gap-3">
    @foreach ($galleryItems as $item)
        <figure class="m-0">
            <img
                src="{{ $item['url'] ?? '' }}"
                alt="{{ $item['alt'] ?? '' }}"
                loading="lazy"
                decoding="async"
                class="block aspect-[4/3] w-full border border-line object-cover dark:border-footer-line"
            >
            @if (filled($item['caption'] ?? ''))
                <figcaption class="mt-2 text-[13px] leading-[1.5] text-muted dark:text-footer-muted">{{ $item['caption'] }}</figcaption>
            @endif
        </figure>
    @endforeach
</div>