{{-- Navigation partial — Public Layout (Task 2.1) --}}
<nav class="hidden md:flex md:items-center md:space-x-8" aria-label="Main navigation">
    @foreach($navItems as $item)
        <a href="{{ localized_route($item['route']) }}" class="text-gray-700 dark:text-gray-300 hover:text-primary dark:hover:text-primary-400 transition-colors duration-150">
            {{ __($item['label_id']) }}
        </a>
    @endforeach
</nav>
