{{--
    Editorial call to action — 48 px, 2 px radius, 15 px semibold.

    Only the variants the redesign uses on dark surfaces are defined here; the
    old `button` component stays untouched so shipped pages keep their look
    until they are ported too.
--}}
@props([
    'href',
    'variant' => 'gold',
])

@php
    $variants = [
        'gold' => 'bg-gold text-ink hover:bg-ivory focus-visible:outline-ivory',
        'outline-ivory' => 'border border-line-strong text-ivory hover:border-gold hover:text-gold focus-visible:outline-gold',
    ];

    $classes =
        'inline-flex h-12 items-center justify-center rounded-[2px] px-7 text-[15px] font-semibold leading-none transition-colors duration-150 ' .
        ($variants[$variant] ?? $variants['gold']);
@endphp

<a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>