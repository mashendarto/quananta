@if(count($breadcrumbs) > 1)
    <nav class="flex mb-6" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 px-4 py-2 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg">
            @forelse($breadcrumbs as $index => $breadcrumb)
                <li class="flex items-center">
                    @if($index > 0)
                        <svg class="w-4 h-4 text-gray-400 dark:text-gray-500" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M5 12h14M5 12l4 4M5 12l4-4" />
                        </svg>
                    @endif
                    @php
                        $label = is_array($breadcrumb) ? ($breadcrumb['label'] ?? $breadcrumb) : $breadcrumb;
                        $url = is_array($breadcrumb) ? ($breadcrumb['url'] ?? null) : null;
                        $isLast = $index === count($breadcrumbs) - 1;
                    @endphp
                    @if(!$isLast && $url)
                        <a href="{{ $url }}"
                           class="ml-2 text-sm font-medium text-gray-500 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white">
                            {{ $label }}
                        </a>
                    @elseif(!$isLast)
                        <span class="ml-2 text-sm font-medium text-gray-500 dark:text-gray-400 cursor-default">
                            {{ $label }}
                        </span>
                    @else
                        <span class="ml-2 text-sm font-medium text-gray-900 dark:text-white" aria-current="page">
                            {{ $label }}
                        </span>
                    @endif
                </li>
            @empty
                <li class="text-sm font-medium text-gray-900 dark:text-white" aria-current="page">
                    {{ __('Dashboard') }}
                </li>
            @endforelse
        </ol>
    </nav>
@endif