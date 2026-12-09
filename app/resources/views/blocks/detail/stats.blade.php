{{-- Detail variant: key figures, hairline separated --}}
@if (filled($title ?? ''))
    <h2 class="mb-4 mt-12 font-heading text-[24px] font-normal leading-[1.2] text-ink first:mt-0 dark:text-slate-100 md:text-[30px]">{{ $title }}</h2>
@endif

@if (filled($items ?? []))
    <dl class="mb-8 grid grid-cols-2 gap-6 border-t border-line pt-6 dark:border-footer-line desk:grid-cols-4">
        @foreach ($items as $item)
            <div>
                <dt class="font-heading text-[32px] leading-none tabular-nums text-ink dark:text-ivory">{{ $item['value'] ?? '' }}</dt>
                <dd class="mt-2 text-[13px] leading-[1.5] text-muted dark:text-footer-muted">{{ $item['label'] ?? '' }}</dd>
            </div>
        @endforeach
    </dl>
@endif
