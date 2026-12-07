{{-- Pemilih bahasa publik: tautan bolak-balik ID ⇄ EN pada halaman aktif --}}
@php
    // aria-current hanya menerima token page/step/location/date/time/true/false.
    // Nilai lama ("locale") bukan token yang sah; "true" yang benar di sini karena
    // tautan ini menandai bahasa yang sedang dipakai, bukan halaman.
    $locales = [
        'id' => ['key' => 'site.a11y.language_id', 'short' => 'ID'],
        'en' => ['key' => 'site.a11y.language_en', 'short' => 'EN'],
    ];
@endphp

<div class="flex items-center gap-1 text-sm font-medium" role="group" aria-label="{{ __('site.a11y.language_switcher') }}">
    @foreach ($locales as $locale => $meta)
        @php($active = app()->getLocale() === $locale)
        <a href="{{ locale_url($locale) }}"
           hreflang="{{ $locale }}"
           lang="{{ $locale }}"
           @if ($active) aria-current="true" @endif
           {{-- Nama aksesibel harus memuat teks yang terlihat (WCAG 2.5.3), jadi
                "ID"/"EN" ditulis di depan, bukan diganti oleh aria-label. --}}
           aria-label="{{ $meta['short'] }} — {{ __($meta['key']) }}"
           class="rounded px-2 py-1 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-800 dark:focus-visible:ring-accent
                  {{ $active
                      ? 'bg-primary-50 text-primary-700 dark:bg-primary-900/40 dark:text-primary-300'
                      : 'text-gray-600 hover:text-primary-700 dark:text-gray-400 dark:hover:text-primary-300' }}">
            <span aria-hidden="true">{{ $meta['short'] }}</span>
        </a>
    @endforeach
</div>
