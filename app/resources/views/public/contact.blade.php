@extends('publiclayouts.app')

@section('meta_title', __('site.contact.title'))
@section('meta_description', __('site.contact.subtitle'))

@push('head')
    <script type="application/ld+json" nonce="{{ $cspNonce }}">
        {!! json_encode([
            '@'.'context' => 'https://schema.org',
            '@type' => 'ContactPage',
            'name' => __('site.contact.title'),
            'description' => __('site.contact.subtitle'),
            'url' => localized_route('contact'),
            'mainEntity' => [
                '@type' => 'Organization',
                'name' => config('app.name', 'Quananta'),
                'email' => 'info@quananta.com',
                'telephone' => '+62 21 1234 5678',
                'address' => [
                    '@type' => 'PostalAddress',
                    'addressLocality' => __('site.contact.address_value'),
                    'addressCountry' => 'ID',
                ],
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}
    </script>

    @if(config('services.turnstile.site_key'))
        <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    @endif
@endpush

@section('content')
    <section class="bg-primary py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="font-heading text-3xl sm:text-4xl lg:text-5xl font-bold text-white mb-4">
                {{ __('site.contact.title') }}
            </h1>
            <p class="text-slate-300 max-w-2xl mx-auto text-base sm:text-lg">
                {{ __('site.contact.subtitle') }}
            </p>
        </div>
    </section>

    <section class="py-16 bg-white dark:bg-slate-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- SUCCESS TOAST --}}
            @if (session('success'))
                <div x-data="{ open: true }" x-show="open" x-init="setTimeout(() => open = false, 6000)"
                     x-transition.opacity
                     class="fixed bottom-6 right-6 z-50 max-w-sm w-full p-4 rounded-xl bg-emerald-600 text-white shadow-2xl flex items-start gap-3"
                     role="status" aria-live="polite">
                    <svg class="w-5 h-5 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    <p class="text-sm font-medium flex-1">{{ session('success') }}</p>
                    <button type="button" @click="open = false"
                            class="rounded text-white/80 hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white" aria-label="{{ __('site.contact.close') }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">
                {{-- FORM --}}
                <div class="bg-slate-50 dark:bg-slate-800/60 p-8 rounded-2xl border border-slate-200 dark:border-slate-700">
                    <form action="{{ localized_route('contact.store') }}" method="POST" class="space-y-6" id="contact-form"
                          data-ga-event="form_submit" data-ga-params="{{ json_encode(['form' => 'contact']) }}">
                        @csrf

                        {{-- ERROR SUMMARY --}}
                        {{-- Screen reader users land on the first field only if they know the
                             submit failed; role="alert" announces the list immediately. --}}
                        @if ($errors->any())
                            <div role="alert"
                                 class="rounded-lg border border-red-200 bg-red-50 p-4 dark:border-red-900/50 dark:bg-red-950/40">
                                <p class="text-sm font-semibold text-red-800 dark:text-red-300">
                                    {{ __('site.a11y.error_summary') }}
                                </p>
                                <ul class="mt-2 list-disc space-y-1 pl-5 text-sm text-red-700 dark:text-red-300">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        {{-- HONEYPOT (hidden from users, bots fill this) --}}
                        <div class="hidden" aria-hidden="true">
                            <label for="website">Website</label>
                            <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                        </div>

                        <div>
                            <label for="name" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">
                                {{ __('site.contact.name') }}
                                <span class="text-red-500" aria-hidden="true">*</span>
                                <span class="sr-only">({{ __('site.a11y.required') }})</span>
                            </label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}" required
                                   @error('name') aria-invalid="true" aria-describedby="name-error" @enderror
                                   class="w-full px-4 py-2.5 rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-900 dark:text-white focus:ring-2 focus:ring-accent-800 focus:border-accent-800 dark:focus:ring-accent dark:focus:border-accent">
                            @error('name')
                                <p id="name-error" class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div>
                                <label for="email" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">
                                    {{ __('site.contact.email') }}
                                    <span class="text-red-500" aria-hidden="true">*</span>
                                    <span class="sr-only">({{ __('site.a11y.required') }})</span>
                                </label>
                                <input type="email" id="email" name="email" value="{{ old('email') }}" required
                                       @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                                       class="w-full px-4 py-2.5 rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-900 dark:text-white focus:ring-2 focus:ring-accent-800 focus:border-accent-800 dark:focus:ring-accent dark:focus:border-accent">
                                @error('email')
                                    <p id="email-error" class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="phone" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">
                                    {{ __('site.contact.phone_optional') }}
                                </label>
                                <input type="tel" id="phone" name="phone" value="{{ old('phone') }}"
                                       @error('phone') aria-invalid="true" aria-describedby="phone-error" @enderror
                                       class="w-full px-4 py-2.5 rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-900 dark:text-white focus:ring-2 focus:ring-accent-800 focus:border-accent-800 dark:focus:ring-accent dark:focus:border-accent">
                                @error('phone')
                                    <p id="phone-error" class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div>
                                <label for="company" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">
                                    {{ __('site.contact.company_optional') }}
                                </label>
                                <input type="text" id="company" name="company" value="{{ old('company') }}"
                                       @error('company') aria-invalid="true" aria-describedby="company-error" @enderror
                                       class="w-full px-4 py-2.5 rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-900 dark:text-white focus:ring-2 focus:ring-accent-800 focus:border-accent-800 dark:focus:ring-accent dark:focus:border-accent">
                                @error('company')
                                    <p id="company-error" class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="service_interest" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">
                                    {{ __('site.contact.service_interest') }}
                                </label>
                                <select id="service_interest" name="service_interest"
                                        @error('service_interest') aria-invalid="true" aria-describedby="service_interest-error" @enderror
                                        class="w-full px-4 py-2.5 rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-900 dark:text-white focus:ring-2 focus:ring-accent-800 focus:border-accent-800 dark:focus:ring-accent dark:focus:border-accent">
                                    <option value="">{{ __('site.contact.service_placeholder') }}</option>
                                    @foreach($services ?? [] as $service)
                                        <option value="{{ $service->title }}" {{ old('service_interest') === $service->title ? 'selected' : '' }}>
                                            {{ $service->title }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('service_interest')
                                    <p id="service_interest-error" class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="message" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">
                                {{ __('site.contact.message') }}
                                <span class="text-red-500" aria-hidden="true">*</span>
                                <span class="sr-only">({{ __('site.a11y.required') }})</span>
                            </label>
                            <textarea id="message" name="message" rows="5" required
                                      @error('message') aria-invalid="true" aria-describedby="message-error" @enderror
                                      class="w-full px-4 py-2.5 rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-900 dark:text-white focus:ring-2 focus:ring-accent-800 focus:border-accent-800 dark:focus:ring-accent dark:focus:border-accent"
                                      placeholder="{{ __('site.contact.message_placeholder') }}">{{ old('message') }}</textarea>
                            @error('message')
                                <p id="message-error" class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        @if(config('services.turnstile.site_key'))
                            <div class="cf-turnstile" data-sitekey="{{ config('services.turnstile.site_key') }}"></div>
                            @error('cf-turnstile-response')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        @endif

                        <div>
                            <button type="submit"
                                    class="w-full bg-accent hover:bg-accent/90 text-primary font-semibold py-3 px-6 rounded-lg transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-800 focus-visible:ring-offset-2">
                                {{ __('site.contact.send') }}
                            </button>
                        </div>
                    </form>
                </div>

                {{-- INFO & MAP --}}
                <div class="space-y-8">
                    <div class="bg-slate-50 dark:bg-slate-800/60 p-8 rounded-2xl border border-slate-200 dark:border-slate-700">
                        <h2 class="font-heading text-xl font-bold text-primary dark:text-white mb-6">
                            {{ __('site.contact.info_title') }}
                        </h2>

                        <ul class="space-y-6 text-slate-600 dark:text-slate-300">
                            <li class="flex items-start gap-4">
                                <div class="w-10 h-10 rounded-lg bg-accent/10 text-accent flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-primary dark:text-white">{{ __('site.contact.address') }}</p>
                                    <p class="text-sm mt-0.5">{{ __('site.contact.address_value') }}</p>
                                </div>
                            </li>

                            <li class="flex items-start gap-4">
                                <div class="w-10 h-10 rounded-lg bg-accent/10 text-accent flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-primary dark:text-white">Email</p>
                                    <a href="mailto:info@quananta.com" class="text-sm mt-0.5 hover:text-accent transition-colors">info@quananta.com</a>
                                </div>
                            </li>

                            <li class="flex items-start gap-4">
                                <div class="w-10 h-10 rounded-lg bg-accent/10 text-accent flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 00.87.752h5.94a1 1 0 00.87-.752l1.498-4.493A1 1 0 0115.72 3h3.28a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V5z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-primary dark:text-white">{{ __('site.contact.phone') }}</p>
                                    <a href="tel:+622112345678" class="text-sm mt-0.5 hover:text-accent transition-colors">+62 21 1234 5678</a>
                                </div>
                            </li>

                            <li class="flex items-start gap-4">
                                <div class="w-10 h-10 rounded-lg bg-accent/10 text-accent flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-primary dark:text-white">{{ __('site.contact.hours') }}</p>
                                    <p class="text-sm mt-0.5">{{ __('site.contact.hours_value') }}</p>
                                </div>
                            </li>
                        </ul>
                    </div>

                    {{-- MAP --}}
                    <div class="rounded-2xl overflow-hidden border border-slate-200 dark:border-slate-700 h-64 shadow-sm">
                        <iframe title="{{ __('site.contact.map_title') }}"
                                src="https://www.openstreetmap.org/export/embed.html?bbox=106.815,-6.225,106.835,-6.205&amp;layer=mapnik"
                                class="w-full h-full border-0"
                                loading="lazy">
                        </iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@if(config('services.turnstile.site_key'))
    @push('head')
        <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    @endpush
@endif
