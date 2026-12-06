@extends('publiclayouts.app')

@section('meta_title', __('site.contact.title'))
@section('meta_description', __('site.contact.subtitle'))

@section('content')
    <section class="py-16 bg-white dark:bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h1 class="text-4xl font-bold text-gray-900 dark:text-gray-100 mb-4">{{ __('site.contact.title') }}</h1>
                <p class="text-gray-600 dark:text-gray-400 max-w-3xl mx-auto">{{ __('site.contact.subtitle') }}</p>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                <div>
                    <form id="contact-form" class="space-y-6">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('site.contact.name') }}</label>
                            <input type="text" id="name" name="name" required class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-600 focus:border-blue-500 focus:ring-blue-500 dark:focus:ring-blue-400">
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('site.contact.email') }}</label>
                            <input type="email" id="email" name="email" required class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-600 focus:border-blue-500 focus:ring-blue-500 dark:focus:ring-blue-400">
                        </div>
                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('site.contact.phone') }}</label>
                            <input type="tel" id="phone" name="phone" class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-600 focus:border-blue-500 focus:ring-blue-500 dark:focus:ring-blue-400">
                        </div>
                        <div>
                            <label for="subject" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('site.contact.subject') }}</label>
                            <input type="text" id="subject" name="subject" required class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-600 focus:border-blue-500 focus:ring-blue-500 dark:focus:ring-blue-400">
                        </div>
                        <div>
                            <label for="message" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('site.contact.message') }}</label>
                            <textarea id="message" name="message" rows="4" required class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-600 focus:border-blue-500 focus:ring-blue-500 dark:focus:ring-blue-400"></textarea>
                        </div>
                        @csrf
                        <button type="submit" class="w-full bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-700 transition-colors">
                            {{ __('site.contact.send') }}
                        </button>
                    </form>
                </div>
                <div class="space-y-6">
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">{{ __('site.contact.info_title') }}</h2>
                        <div class="space-y-4 text-gray-600 dark:text-gray-400">
                            <div class="flex items-center">
                                <svg class="h-5 w-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l4 4 4-4 4 4 4-4v10H3z"></path>
                                </svg>
                                <span>{{ __('site.contact.address') }}</span>
                            </div>
                            <div class="flex items-center">
                                <svg class="h-5 w-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 00.87.752h5.94a1 1 0 00.87-.752l1.498-4.493A1 1 0 0115.72 3h3.28a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V5z"></path>
                                </svg>
                                <span>info@quananta.com</span>
                            </div>
                            <div class="flex items-center">
                                <svg class="h-5 w-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 00.87.752h5.94a1 1 0 00.87-.752l1.498-4.493A1 1 0 0115.72 3h3.28a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V5z"></path>
                                </svg>
                                <span>+62 21 1234 5678</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
document.getElementById('contact-form')?.addEventListener('submit', async function(e) {
    e.preventDefault();
    const form = e.target;
    const formData = new FormData(form);

    try {
        const response = await fetch('{{ localized_route("contact.store") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json',
            },
            body: formData
        });

        if (response.ok) {
            alert(@json(__('site.contact.sent')));
            form.reset();
        } else {
            const data = await response.json();
            alert(data.message || @json(__('site.contact.failed')));
        }
    } catch (error) {
        alert(@json(__('site.contact.failed')));
    }
});
</script>
@endpush
