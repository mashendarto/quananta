{{-- Mobile Navigation partial --}}
<nav class="hidden md:flex md:items-center md:space-x-8" aria-label="Main navigation">
    <a href="{{ localized_route('home') }}" class="text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 transition-colors duration-150">Home</a>
    <a href="{{ localized_route('about') }}" class="text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 transition-colors duration-150">About</a>
    <a href="{{ localized_route('services') }}" class="text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 transition-colors duration-150">Services</a>
    <a href="{{ localized_route('team') }}" class="text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 transition-colors duration-150">Team</a>
    <a href="{{ localized_route('case-studies') }}" class="text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 transition-colors duration-150">Case Studies</a>
    <a href="{{ localized_route('blog') }}" class="text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 transition-colors duration-150">Blog</a>
    <a href="{{ localized_route('contact') }}" class="text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 transition-colors duration-150">Contact</a>
</nav>