{{-- Grid component — Design System (Brandbook v1.1) --}}
@props([
    'cols' => '2',      // 1, 2, 3, 4
    'gap' => 'base',    // sm, base, lg
])

@php
    $colClasses = [
        '1' => 'grid-cols-1',
        '2' => 'grid-cols-1 md:grid-cols-2',
        '3' => 'grid-cols-1 md:grid-cols-2 lg:grid-cols-3',
        '4' => 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-4',
    ];
    $gapClasses = [
        'sm' => 'gap-4 sm:gap-6',
        'base' => 'gap-6 sm:gap-8',
        'lg' => 'gap-8 lg:gap-12',
    ];
    $colClass = $colClasses[$cols] ?? $colClasses['2'];
    $gapClass = $gapClasses[$gap] ?? $gapClasses['base'];
@endphp

<div class="grid {{ $colClass }} {{ $gapClass }} {{ $attributes->get('class') ?? '' }}">
    {{ $slot }}
</div>
