{{-- Pemilih bahasa publik: tautan bolak-balik ID ⇄ EN pada halaman aktif --}}
<div class="flex items-center gap-1 text-sm font-medium" role="group" aria-label="{{ __('site.nav.contact') === 'Contact' ? 'Language switcher' : 'Pemilih bahasa' }}">
    <a href="{{ locale_url('id') }}"
       @if(app()->getLocale() === 'id') aria-current="locale" @endif
       class="rounded px-2 py-1 transition-colors
              {{ app()->getLocale() === 'id'
                  ? 'bg-primary-50 text-primary-700 dark:bg-primary-900/40 dark:text-primary-300'
                  : 'text-gray-600 hover:text-primary-700 dark:text-gray-400 dark:hover:text-primary-300' }}">
        ID
    </a>

    <span class="text-gray-300 dark:text-gray-600" aria-hidden="true">|</span>

    <a href="{{ locale_url('en') }}"
       @if(app()->getLocale() === 'en') aria-current="locale" @endif
       class="rounded px-2 py-1 transition-colors
              {{ app()->getLocale() === 'en'
                  ? 'bg-primary-50 text-primary-700 dark:bg-primary-900/40 dark:text-primary-300'
                  : 'text-gray-600 hover:text-primary-700 dark:text-gray-400 dark:hover:text-primary-300' }}">
        EN
    </a>
</div>
