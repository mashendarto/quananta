{{-- Typography component — Design System (Brandbook v1.1) --}}
@props([
    'variant' => 'body',  // heading-1..6, body-lg, body, body-sm, body-xs
    'color' => null,      // primary, slate-600, etc. (override default)
    'align' => null,      // left, center, right
    'balance' => false,   // text-wrap: balance
])

@php
    $variants = [
        // Headings — font-heading (Merriweather), text-primary
        'heading-1' => 'font-heading font-extrabold text-5xl lg:text-6xl leading-tight text-primary',
        'heading-2' => 'font-heading font-bold text-4xl lg:text-5xl leading-tight text-primary',
        'heading-3' => 'font-heading font-bold text-3xl lg:text-4xl leading-snug text-primary',
        'heading-4' => 'font-heading font-semibold text-2xl lg:text-3xl leading-snug text-primary',
        'heading-5' => 'font-heading font-semibold text-xl lg:text-2xl leading-snug text-primary',
        'heading-6' => 'font-heading font-medium text-lg lg:text-xl leading-snug text-primary',

        // Body — font-body (Figtree), text-slate-700 dark:text-slate-300
        'body-lg'   => 'font-body text-lg leading-relaxed text-slate-700 dark:text-slate-300',
        'body'      => 'font-body text-base leading-relaxed text-slate-700 dark:text-slate-300',
        'body-sm'   => 'font-body text-sm leading-normal text-slate-600 dark:text-slate-400',
        'body-xs'   => 'font-body text-xs leading-normal text-slate-500 dark:text-slate-500',
    ];

    $alignClasses = [
        'left'   => 'text-left',
        'center' => 'text-center',
        'right'  => 'text-right',
    ];

    $class = $variants[$variant] ?? $variants['body'];
    if ($color) {
        // Remove default color, let custom color take over
        $class = preg_replace('/text-\w+(-?\d*)?(\s+dark:text-\w+(-?\d*)?)*/', '', $class);
        $class .= ' text-' . $color;
    }
    if ($align) {
        $class .= ' ' . ($alignClasses[$align] ?? '');
    }
    if ($balance) {
        $class .= ' text-balance';
    }
@endphp

@php
    // Choose semantic tag
    $tag = in_array($variant, array_keys(array_filter($variants, fn($k) => str_starts_with($k, 'heading-'), ARRAY_FILTER_USE_KEY)))
        ? 'h' . str_replace('heading-', '', $variant)
        : 'p';
@endphp

<{{ $tag }} class="{{ $class }} {{ $attributes->get('class') ?? '' }}">
    {{ $slot }}
</{{ $tag }}>
