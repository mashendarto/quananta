{{-- Section component — Design System (Brandbook v1.1) --}}
@props([
    'size' => 'base',  // sm, base, lg
    'container' => true,
])

@php
    $sizes = [
        'sm' => 'py-10 lg:py-16',
        'base' => 'py-16 lg:py-24',
        'lg' => 'py-24 lg:py-32',
    ];
    $sizeClass = $sizes[$size] ?? $sizes['base'];
    $containerClass = $container ? 'max-w-7xl mx-auto px-4 sm:px-6 lg:px-8' : '';
@endphp

<section {{ $attributes->merge(['class' => "w-full {$sizeClass}"]) }}>
    <div class="{{ $containerClass }}">{{ $slot }}</div>
</section>