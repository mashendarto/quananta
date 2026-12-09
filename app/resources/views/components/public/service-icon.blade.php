{{--
    Home service icon — 20 px outline, 1.5 px stroke (design/stitch/home/v1).

    The icon is chosen by service slug so the six cards stay in the approved
    order even when the client adds or renames a service; an unknown slug falls
    back to a neutral bar-chart mark rather than rendering an empty box.
--}}
@props(['slug' => ''])

<svg
    {{ $attributes->merge([
        'width' => 20,
        'height' => 20,
        'viewBox' => '0 0 20 20',
        'fill' => 'none',
        'stroke' => 'currentColor',
        'stroke-width' => 1.5,
        'aria-hidden' => 'true',
    ]) }}
>
    @switch($slug)
        @case('structured-project-financing')
            <rect x="3" y="10" width="4" height="7"></rect>
            <rect x="8" y="6" width="4" height="11"></rect>
            <rect x="13" y="3" width="4" height="14"></rect>
            @break

        @case('bank-relationship-management')
            <path d="M3 8L10 3L17 8" stroke-linejoin="round"></path>
            <path d="M5 8V16M10 8V16M15 8V16M3 16H17"></path>
            @break

        @case('credit-portfolio-advisory')
            <rect x="4" y="3" width="12" height="14"></rect>
            <path d="M7 7H13M7 10H13M7 13H10"></path>
            @break

        @case('bank-instruments-guarantees')
            <path d="M10 2.5L16 5V10C16 13.8 13.4 16.8 10 17.8C6.6 16.8 4 13.8 4 10V5L10 2.5Z" stroke-linejoin="round"></path>
            @break

        @case('international-trade-transactions')
            <circle cx="10" cy="10" r="7"></circle>
            <path d="M3 10H17M10 3C12 5 12 15 10 17M10 3C8 5 8 15 10 17"></path>
            @break

        @case('risk-advisory')
            <path d="M10 3L17 16H3L10 3Z" stroke-linejoin="round"></path>
            <path d="M10 8V11.5M10 14V14.2" stroke-linecap="round"></path>
            @break

        @default
            <rect x="3" y="10" width="4" height="7"></rect>
            <rect x="8" y="6" width="4" height="11"></rect>
            <rect x="13" y="3" width="4" height="14"></rect>
    @endswitch
</svg>