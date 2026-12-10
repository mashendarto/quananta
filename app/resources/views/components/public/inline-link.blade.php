{{--
    Editorial inline link: underlined label plus an arrow that nudges on hover.
    The 44 px min height keeps the touch target accessible at every breakpoint.
--}}
@props(['href'])

<a
    href="{{ $href }}"
    {{ $attributes->merge([
        'class' =>
            'group inline-flex min-h-11 items-center gap-1.5 text-[15px] font-semibold leading-none text-ink underline decoration-1 underline-offset-4 transition-colors hover:decoration-gold dark:text-slate-100',
    ]) }}
>
    {{ $slot }}<span class="transition-transform duration-150 group-hover:translate-x-0.5" aria-hidden="true">&rarr;</span>
</a>