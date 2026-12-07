{{-- Navigation partial — Public Layout (Task 2.1) --}}
<nav class="hidden lg:flex lg:items-center lg:space-x-8" aria-label="{{ __('site.a11y.main_navigation') }}">
    @foreach($navItems as $item)
        @php($isCurrent = request()->routeIs($item['match']))
        <a href="{{ localized_route($item['route']) }}"
           @if($isCurrent) aria-current="page" @endif
           class="rounded transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-800 focus-visible:ring-offset-2 dark:focus-visible:ring-accent
                  {{ $isCurrent
                      ? 'text-primary dark:text-primary-400 font-semibold'
                      : 'text-gray-700 dark:text-gray-300 hover:text-primary dark:hover:text-primary-400' }}">
            {{ __($item['label_id']) }}
        </a>
    @endforeach
</nav>
