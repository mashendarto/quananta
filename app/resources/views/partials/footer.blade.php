{{-- Footer partial — Public Layout (Task 2.1) --}}
<footer class="bg-slate-50 dark:bg-slate-900 border-t border-slate-200 dark:border-slate-700">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-20">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 lg:gap-12">
            
            <!-- Brand -->
            <div>
                <a href="{{ localized_route('home') }}" class="flex items-center mb-6 focus:outline-none focus:ring-2 focus:ring-accent rounded-lg">
                    <img src="{{ asset('images/logo-primary.svg') }}" alt="{{ config('app.name') }}" class="h-12 w-auto max-h-12">
                </a>
                <p class="text-slate-600 dark:text-slate-400 text-sm leading-relaxed">
                    {{ __('site.footer.tagline') }}
                </p>
            </div>

            <!-- Layanan -->
            <div>
                <h4 class="font-semibold text-slate-900 dark:text-white mb-4 text-sm tracking-wide uppercase">Layanan</h4>
                <ul class="space-y-2">
                    <li><a href="{{ localized_route('services') }}" class="text-slate-600 dark:text-slate-400 hover:text-primary dark:hover:text-primary-400 transition-colors">{{ __('site.nav.services') }}</a></li>
                    <li><a href="{{ localized_route('services') }}" class="text-slate-600 dark:text-slate-400 hover:text-primary dark:hover:text-primary-400 transition-colors">Financial Planning</a></li>
                    <li><a href="{{ localized_route('services') }}" class="text-slate-600 dark:text-slate-400 hover:text-primary dark:hover:text-primary-400 transition-colors">Investment Advisory</a></li>
                    <li><a href="{{ localized_route('services') }}" class="text-slate-600 dark:text-slate-400 hover:text-primary dark:hover:text-primary-400 transition-colors">Risk Management</a></li>
                </ul>
            </div>

            <!-- Perusahaan -->
            <div>
                <h4 class="font-semibold text-slate-900 dark:text-white mb-4 text-sm tracking-wide uppercase">Perusahaan</h4>
                <ul class="space-y-2">
                    <li><a href="{{ localized_route('about') }}" class="text-slate-600 dark:text-slate-400 hover:text-primary dark:hover:text-primary-400 transition-colors">{{ __('site.nav.about') }}</a></li>
                    <li><a href="{{ localized_route('team') }}" class="text-slate-600 dark:text-slate-400 hover:text-primary dark:hover:text-primary-400 transition-colors">{{ __('site.nav.team') }}</a></li>
                    <li><a href="{{ localized_route('case-studies') }}" class="text-slate-600 dark:text-slate-400 hover:text-primary dark:hover:text-primary-400 transition-colors">{{ __('site.nav.case-studies') }}</a></li>
                    <li><a href="{{ localized_route('blog') }}" class="text-slate-600 dark:text-slate-400 hover:text-primary dark:hover:text-primary-400 transition-colors">{{ __('site.nav.blog') }}</a></li>
                </ul>
            </div>

            <!-- Kontak -->
            <div>
                <h4 class="font-semibold text-slate-900 dark:text-white mb-4 text-sm tracking-wide uppercase">Kontak</h4>
                <ul class="space-y-2 text-sm text-slate-600 dark:text-slate-400">
                    <li>Email: info@quananta.com</li>
                    <li>Phone: +62 21 1234 5678</li>
                    <li><a href="{{ localized_route('contact') }}" class="text-primary hover:text-primary-600 dark:hover:text-primary-400 transition-colors">{{ __('site.nav.contact') }}</a></li>
                </ul>
            </div>

        </div>

        <div class="mt-12 border-t border-slate-200 dark:border-slate-700 pt-8 flex flex-col md:flex-row justify-between items-center gap-4 text-sm text-slate-500 dark:text-slate-400">
            <p>&copy; {{ date('Y') }} {{ config('app.name', 'Quananta') }}. {{ __('site.footer.rights') }}.</p>
            
            <!-- Social links -->
            <div class="flex items-center gap-4">
                <a href="#" aria-label="LinkedIn" class="hover:text-slate-900 dark:hover:text-white transition-colors">
                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                </a>
                <a href="#" aria-label="Instagram" class="hover:text-slate-900 dark:hover:text-white transition-colors">
                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584-.012 4.85.075 3.252.219 4.77 1.485 5.735 2.535.97 1.055 1.584 2.321 1.804 3.736.218 1.415.222 2.227.061 3.043-.164.828-.559 1.65-1.333 2.285-.743.61-1.69.947-2.604 1.168-2.052.498-3.96 1.19-5.31 2.23-1.338 1.03-2.318 2.41-2.792 4.053-.485 1.684-.505 2.92-.094 3.527.401.595 1.083 1.058 1.834 1.323 1.763.624 3.607.797 5.24.69 3.228-.211 4.658-1.435 5.547-2.777.877-1.314 1.41-2.862 1.499-3.649.089-.773.09-1.342-.04-1.723-.268-.776-1.01-1.363-1.958-1.59-1.886-.45-3.508-.775-4.762-.667-3.57.309-4.889 1.557-5.735 3.021-.833 1.444-1.293 3.048-1.425 3.977-.137.934-.063 1.383.217 1.693s1.074.633 1.947.708c2.382.203 4.137-.503 5.006-1.482.92-1.042 1.569-2.479 1.733-3.79.17-1.357.123-2.089-.149-2.716-.549-1.268-1.625-2.19-2.956-2.678-1.371-.502-2.886-.675-4.39-.575-3.816.255-5.19 1.709-6.088 3.304-.899 1.597-1.396 3.498-1.463 4.598-.066 1.099-.037 1.646.24 2.047.58.834 1.689 1.404 2.902 1.573 2.552.357 4.996.375 6.691.094 1.718-.284 2.919-1.439 3.445-2.699.531-1.269.878-2.692.925-3.451.049-.777.032-1.162-.114-1.532-.337-.85-1.13-1.515-2.061-1.735s-2.702-.366-3.942-.128c-3.466.665-4.749 2.243-5.485 3.795-.739 1.56-1.145 3.39-1.206 4.504-.063 1.148.03 1.539.616 1.984.877.667 2.219.873 3.226.705 2.928-.489 4.027-2.227 4.691-3.597.69-1.425 1.071-3.143 1.188-4.124.117-.98.114-1.377-.087-1.693-.42-.658-1.23-1.088-2.152-1.275-1.849-.376-3.414-.318-4.69-.025-3.446.792-4.797 2.51-5.601 4.279-.806 1.778-1.249 3.885-1.311 5.238-.062 1.354-.026 1.815.315 2.23.681.826 1.964 1.314 3.238 1.418 2.782.228 5.102.086 6.737-.564 1.682-.669 2.888-2.003 3.453-3.444.577-1.472.923-3.214.976-4.123.049-.842.034-1.253-.193-1.678s-1.052-.763-1.95-.851c-2.448-.24-4.282.403-5.173 1.437-.945 1.092-1.61 2.571-1.794 3.998-.191 1.485-.162 2.298.104 3.03.547 1.507 1.777 2.573 3.335 3.075 1.607.516 3.36.659 5.082.561 4.459-.253 6.096-1.904 7.168-3.695 1.066-1.784 1.65-3.919 1.736-5.198.086-1.276.081-1.912-.108-2.546-.402-1.342-1.37-2.361-2.597-2.842"/></svg>
                </a>
            </div>
        </div>
    </div>
</footer>