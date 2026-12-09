{{-- Self-hosted brand typefaces (Task 3.2 P0).
     Only the above-the-fold faces are preloaded: Merriweather 400 and 700 (the
     hero heading sets both weights) and Figtree 400 (body). The rest load on
     demand via @font-face in app.css.
     crossorigin is required even for same-origin font preloads. --}}
<link rel="preload" href="{{ asset('fonts/merriweather-latin-400-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="{{ asset('fonts/merriweather-latin-700-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="{{ asset('fonts/figtree-latin-400-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
