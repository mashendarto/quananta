{{-- Consent-aware analytics — rendered only when a GA4 measurement ID is configured. --}}
@php($gaMeasurementId = config('services.google_analytics.measurement_id'))
@if (filled($gaMeasurementId))
    <script type="application/json" id="ga-config" nonce="{{ $cspNonce }}">
        {!! json_encode(
            ['measurement_id' => $gaMeasurementId],
            JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT,
        ) !!}
    </script>

    {{-- Hidden until the JS controller runs. Without JS nothing loads and no
         consent decision is needed because no analytics request is made. --}}
    <div id="analytics-consent" hidden
         class="fixed inset-x-0 bottom-0 z-50 border-t border-slate-200 bg-white/95 p-4 shadow-lg backdrop-blur dark:border-slate-700 dark:bg-slate-900/95"
         role="region" aria-label="{{ __('site.analytics.region_label') }}">
        <div class="mx-auto flex max-w-5xl flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <p class="text-sm text-slate-700 dark:text-slate-300">
                {{ __('site.analytics.message') }}
            </p>
            <div class="flex shrink-0 gap-2">
                <button type="button" id="analytics-consent-decline"
                        class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-slate-600 dark:text-slate-200 dark:hover:bg-slate-800">
                    {{ __('site.analytics.decline') }}
                </button>
                <button type="button" id="analytics-consent-accept"
                        class="rounded-lg bg-primary px-4 py-2 text-sm font-semibold text-white hover:bg-primary-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:bg-accent dark:text-primary">
                    {{ __('site.analytics.accept') }}
                </button>
            </div>
        </div>
    </div>
@endif
