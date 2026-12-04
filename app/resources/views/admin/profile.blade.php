<x-admin-layout :breadcrumbs="[['label' => 'Dashboard', 'url' => route('admin.dashboard')], ['label' => 'Profil']]">
    <div class="max-w-3xl">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">{{ __('Profil') }}</h1>
        <p class="text-sm text-gray-500 dark:text-gray-400 mb-8">
            {{ __('Pengaturan profil akan tersedia di fase berikutnya.') }}
        </p>

        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-6">
            <dl class="space-y-4">
                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-gray-500 dark:text-gray-400">
                        {{ __('Nama') }}
                    </dt>
                    <dd class="mt-1 text-sm font-medium text-gray-900 dark:text-white">{{ auth()->user()->name }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-gray-500 dark:text-gray-400">
                        {{ __('Email') }}
                    </dt>
                    <dd class="mt-1 text-sm font-medium text-gray-900 dark:text-white">{{ auth()->user()->email }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-gray-500 dark:text-gray-400">
                        {{ __('Peran') }}
                    </dt>
                    <dd class="mt-1 text-sm font-medium text-gray-900 dark:text-white">
                        {{ auth()->user()->roles->pluck('name')->implode(', ') }}
                    </dd>
                </div>
            </dl>
        </div>
    </div>
</x-admin-layout>
