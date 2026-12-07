{{-- Button component — Design System (Brandbook v1.1) --}}
@props([
    'variant' => 'primary',
    'size' => 'base',
    'type' => 'button',
    'href' => null,
])

@php
    $baseClasses = 'inline-flex items-center justify-center gap-2 font-medium rounded-lg transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed';

    $variants = [
        'primary' => 'bg-primary text-white hover:bg-primary-700 focus-visible:ring-primary dark:focus-visible:ring-accent',
        'secondary' => 'bg-slate-100 text-slate-900 hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-100 dark:hover:bg-slate-700 focus-visible:ring-primary dark:focus-visible:ring-accent',
        'accent' => 'bg-accent text-primary hover:bg-accent-400 focus-visible:ring-primary dark:focus-visible:ring-accent',
        'emerald' => 'bg-emerald-600 text-white hover:bg-emerald-700 focus-visible:ring-primary dark:focus-visible:ring-accent',
        'outline' => 'border-2 border-primary text-primary hover:bg-primary/10 dark:border-slate-600 dark:text-white dark:hover:bg-white/10 focus-visible:ring-primary dark:focus-visible:ring-accent',
        'ghost' => 'text-primary hover:bg-primary/5 dark:text-accent dark:hover:bg-white/5 focus-visible:ring-primary dark:focus-visible:ring-accent',
    ];

    $sizes = [
        'sm' => 'px-3 py-1.5 text-sm rounded-md',
        'base' => 'px-5 py-2.5 text-base rounded-lg',
        'lg' => 'px-7 py-3.5 text-lg rounded-lg',
    ];

    $classes = $baseClasses . ' ' . ($variants[$variant] ?? $variants['primary']) . ' ' . ($sizes[$size] ?? $sizes['base']);
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif
