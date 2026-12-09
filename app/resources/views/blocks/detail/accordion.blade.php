{{-- Detail variant: native <details> rows, no JavaScript required --}}
@if (filled($title ?? ''))
    <h2 class="mb-4 mt-12 font-heading text-[24px] font-normal leading-[1.2] text-ink first:mt-0 dark:text-slate-100 md:text-[30px]">{{ $title }}</h2>
@endif

@if (filled($items ?? []))
    <div class="mb-8 border-t border-line dark:border-footer-line">
        @foreach ($items as $item)
            <details class="group border-b border-line py-5 dark:border-footer-line">
                <summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-[17px] font-semibold leading-[1.5] text-ink marker:hidden [&::-webkit-details-marker]:hidden dark:text-slate-100">
                    <span>{{ $item['title'] ?? '' }}</span>
                    <span aria-hidden="true" class="shrink-0 text-[20px] leading-none text-gold-text dark:text-gold">+</span>
                </summary>
                <p class="mt-3 whitespace-pre-line text-[17px] leading-[1.7] text-muted dark:text-footer-muted">{{ $item['content'] ?? '' }}</p>
            </details>
        @endforeach
    </div>
@endif
