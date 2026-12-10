{{-- Card component — Design System (Brandbook v1.1) --}}
@props([
    'hover' => true,
    'padding' => true,
])

@php
    $classes = 'bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden transition-shadow duration-200';
    if ($hover) {
        $classes .= ' hover:shadow-lg';
    }
    if ($padding) {
        $classes .= ' p-6';
    }
@endphp

<div {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</div>
