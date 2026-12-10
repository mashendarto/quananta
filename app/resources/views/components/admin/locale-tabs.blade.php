@props(['label' => 'Bahasa konten'])

@php
    $locales = \App\Support\Translations::LOCALES;
    $languageNames = ['id' => 'Bahasa Indonesia', 'en' => 'English'];
@endphp

{{-- Rendered inside a parent x-data="{ tab: 'id' }" scope; the panels own the ids. --}}
<div
    role="tablist"
    aria-label="{{ $label }}"
    class="inline-flex rounded-lg border border-gray-200 bg-gray-50 p-1 dark:border-gray-600 dark:bg-gray-900/40"
>
    @foreach ($locales as $index => $locale)
        @php
            $previous = $locales[($index - 1 + count($locales)) % count($locales)];
            $next = $locales[($index + 1) % count($locales)];
        @endphp

        <button
            type="button"
            role="tab"
            id="tab-{{ $locale }}"
            aria-controls="panel-{{ $locale }}"
            x-ref="tab{{ ucfirst($locale) }}"
            :aria-selected="tab === '{{ $locale }}'"
            :tabindex="tab === '{{ $locale }}' ? 0 : -1"
            @click="tab = '{{ $locale }}'"
            @keydown.arrow-right.prevent="tab = '{{ $next }}'; $refs.tab{{ ucfirst($next) }}.focus()"
            @keydown.arrow-left.prevent="tab = '{{ $previous }}'; $refs.tab{{ ucfirst($previous) }}.focus()"
            :class="tab === '{{ $locale }}'
                ? 'bg-white text-gray-900 shadow-sm dark:bg-gray-700 dark:text-white'
                : 'text-gray-600 hover:text-gray-900 dark:text-gray-300 dark:hover:text-white'"
            class="inline-flex items-center gap-2 rounded-md px-3 py-1.5 text-sm font-medium transition focus:outline-none focus:ring-2 focus:ring-indigo-500"
        >
            {{ $languageNames[$locale] }}
            <span class="rounded bg-gray-100 px-1.5 py-0.5 text-[11px] font-semibold uppercase tracking-wide text-gray-500 dark:bg-gray-800 dark:text-gray-400">
                {{ strtoupper($locale) }}
            </span>
        </button>
    @endforeach
</div>
