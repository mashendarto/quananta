{{-- Desktop navigation — rendered from the dashboard menu (MainMenu). --}}
@php
    $linkBase = 'inline-flex min-h-11 items-center text-[15px] font-medium leading-[1.2] text-ink transition-colors hover:underline dark:text-slate-100 hover:decoration-gold hover:decoration-1 hover:underline-offset-[6px]';
    $linkActive = 'font-semibold underline decoration-gold decoration-2 underline-offset-[6px]';
    $triggerBase = 'inline-flex min-h-11 items-center gap-1.5 text-[15px] font-medium leading-[1.2] text-ink transition-colors hover:underline dark:text-slate-100 hover:decoration-gold hover:decoration-1 hover:underline-offset-[6px]';

    $items = $navMenu ?? [];
@endphp

<nav class="hidden items-center gap-8 lg:flex" aria-label="{{ __('site.a11y.main_navigation') }}">
    @foreach ($items as $item)
        @if ($item['has_children'])
            <div class="nav-item relative flex items-center"
                 x-on:mouseenter="$store.chrome.scheduleOpen('{{ $item['id'] }}')"
                 x-on:mouseleave="$store.chrome.scheduleClose()"
                 x-on:focusout="if (! $el.contains($event.relatedTarget)) $store.chrome.closeMenu()">
                <button type="button"
                        x-ref="trigger-{{ $item['id'] }}"
                        x-on:click="$store.chrome.triggerMenu('{{ $item['id'] }}', $event)"
                        x-on:keydown.escape.stop="$store.chrome.closeMenu(); $refs['trigger-{{ $item['id'] }}'].focus()"
                        :aria-expanded="($store.chrome.openDropdown === '{{ $item['id'] }}').toString()"
                        aria-controls="menu-{{ $item['id'] }}"
                        class="{{ $triggerBase }} {{ $item['active'] ? $linkActive : '' }}">
                    <span>{{ $item['label'] }}</span>
                    <svg class="h-2.5 w-2.5 shrink-0 opacity-55 transition-transform duration-150"
                         :class="{ 'rotate-180 opacity-85': $store.chrome.openDropdown === '{{ $item['id'] }}' }"
                         viewBox="0 0 10 10" fill="none" aria-hidden="true">
                        <path d="M2 3.5L5 6.5L8 3.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </button>

                <div x-cloak x-show="$store.chrome.openDropdown === '{{ $item['id'] }}'"
                     x-on:mouseenter="$store.chrome.cancelClose()"
                     x-on:mouseleave="$store.chrome.scheduleClose()"
                     x-on:keydown.escape.stop="$store.chrome.closeMenu(); $refs['trigger-{{ $item['id'] }}'].focus()"
                     class="absolute left-0 top-full z-[60] pt-2">
                    <div id="menu-{{ $item['id'] }}"
                         class="w-[320px] rounded-[2px] border border-line bg-ivory py-3 shadow-[0_12px_32px_rgba(15,23,42,0.10)] dark:border-footer-line dark:bg-ink-soft">
                        @php $marked = false; @endphp
                        @foreach ($item['children'] as $child)
                            @php
                                $isCurrent = ! $marked && $child['active'];

                                if ($isCurrent) {
                                    $marked = true;
                                }

                                $childClass = $child['emphasis']
                                    ? 'mb-1 flex min-h-11 items-center border-b border-line px-[18px] pb-3 text-sm font-semibold leading-[1.4] text-ink hover:underline dark:border-footer-line dark:text-slate-100 hover:decoration-gold hover:decoration-1 hover:underline-offset-4'
                                    : 'flex min-h-11 items-center px-[18px] text-sm leading-[1.4] text-ink hover:bg-white hover:underline dark:text-slate-100 dark:hover:bg-white/5 hover:decoration-gold hover:decoration-1 hover:underline-offset-4';
                            @endphp
                            <a href="{{ $child['url'] }}"
                               @if ($child['external']) target="_blank" rel="noopener noreferrer" @endif
                               @if ($isCurrent) aria-current="page" @endif
                               class="{{ $childClass }}">
                                {{ $child['label'] }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        @else
            <a href="{{ $item['url'] }}"
               @if ($item['external']) target="_blank" rel="noopener noreferrer" @endif
               @if ($item['active']) aria-current="page" @endif
               class="{{ $linkBase }} {{ $item['active'] ? $linkActive : '' }}">
                {{ $item['label'] }}
            </a>
        @endif
    @endforeach
</nav>
