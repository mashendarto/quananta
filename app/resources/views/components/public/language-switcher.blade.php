{{-- Language switcher — one component, three placements (header, mobile dialog, footer legal) --}}
@props(['variant' => 'header'])

@php
    // aria-current only accepts page/step/location/date/time/true/false.
    // "true" marks the locale currently in use, not the page.
    $locales = [
        'id' => ['key' => 'site.a11y.language_id', 'short' => 'ID'],
        'en' => ['key' => 'site.a11y.language_en', 'short' => 'EN'],
    ];

    $styles = [
        'header' => [
            'group' => 'flex items-center gap-1.5 text-[13px] leading-none text-muted dark:text-footer-muted',
            'link' => 'inline-flex min-h-11 items-center text-muted hover:text-ink hover:underline hover:decoration-gold hover:decoration-1 hover:underline-offset-[5px] dark:text-footer-muted dark:hover:text-slate-100',
            'active' => 'font-semibold text-ink underline decoration-gold decoration-2 underline-offset-[5px] dark:text-slate-100',
        ],
        'dialog' => [
            'group' => 'flex items-center gap-1.5 text-[13px] leading-none text-muted dark:text-footer-muted',
            'link' => 'inline-flex min-h-11 items-center text-muted hover:text-ink hover:underline hover:decoration-gold hover:decoration-1 hover:underline-offset-[5px] dark:text-footer-muted dark:hover:text-slate-100',
            'active' => 'font-semibold text-ink underline decoration-gold decoration-2 underline-offset-[5px] dark:text-slate-100',
        ],
        'footer' => [
            'group' => 'flex items-center gap-1.5 text-[13px] leading-none text-footer-muted',
            'link' => 'inline-flex min-h-6 items-center text-footer-muted hover:text-gold hover:underline hover:decoration-gold hover:decoration-1 hover:underline-offset-4',
            'active' => 'font-semibold text-footer-text',
        ],
    ];

    $style = $styles[$variant] ?? $styles['header'];
@endphp

<div role="group" aria-label="{{ __('site.a11y.language_switcher') }}" class="{{ $style['group'] }}">
    @foreach ($locales as $locale => $meta)
        @php($active = app()->getLocale() === $locale)
        <a href="{{ locale_url($locale) }}"
           hreflang="{{ $locale }}"
           lang="{{ $locale }}"
           @if ($active) aria-current="true" @endif
           {{-- The accessible name must contain the visible text (WCAG 2.5.3),
                so "ID"/"EN" stays in front instead of being replaced. --}}
           aria-label="{{ $meta['short'] }} — {{ __($meta['key']) }}"
           class="{{ $style['link'] }} {{ $active ? $style['active'] : '' }}">
            <span aria-hidden="true">{{ $meta['short'] }}</span>
        </a>
        @unless ($loop->last)
            <span aria-hidden="true">/</span>
        @endunless
    @endforeach
</div>