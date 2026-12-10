<x-admin-layout :breadcrumbs="[['label' => 'Dashboard', 'url' => route('admin.dashboard')], ['label' => 'Layanan', 'url' => route('admin.services.index')], ['label' => $service->title]]">
    <x-slot:title>{{ $service->title }}</x-slot:title>

    <div class="mb-6">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $service->title }}</h1>
                <p class="text-gray-600 dark:text-gray-400 mt-1">Slug: <code class="bg-gray-100 dark:bg-gray-800 px-2 py-0.5 rounded text-sm">{{ $service->slug }}</code></p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('admin.services.edit', $service) }}"
                   class="px-4 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                    Edit
                </a>
                <form action="{{ route('admin.services.destroy', $service) }}" method="POST" class="inline"
                      x-data
                      @submit="if (!confirm('Yakin ingin menghapus layanan ini?')) $event.preventDefault()">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition-colors">
                        Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Ringkasan</h2>
                @if (filled($service->short_description))
                    <p class="text-gray-700 dark:text-gray-300">{{ $service->short_description }}</p>
                @else
                    <p class="text-gray-500 dark:text-gray-400 italic">Belum ada ringkasan.</p>
                @endif
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Konten</h2>
                </div>

                <div class="px-6 py-4">
                    @if (filled($renderedContent ?? null))
                        <div class="prose dark:prose-invert max-w-none">
                            {{ $renderedContent }}
                        </div>
                    @else
                        <p class="text-gray-500 dark:text-gray-400 text-sm">Belum ada blok konten.</p>
                    @endif
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Studi Kasus Terkait</h2>
                @forelse ($service->caseStudies as $caseStudy)
                    <div class="border-l-2 border-indigo-500 pl-4 py-2">
                        <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $caseStudy->title }}</p>
                        @if (filled($caseStudy->client_name))
                            <p class="text-xs text-gray-500 dark:text-gray-400">{{ $caseStudy->client_name }}</p>
                        @endif
                    </div>
                @empty
                    <p class="text-gray-500 dark:text-gray-400 italic">Belum ada studi kasus terkait.</p>
                @endforelse
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Informasi</h2>
                <dl class="space-y-4">
                    <div>
                        <dt class="text-sm text-gray-500 dark:text-gray-400">Status</dt>
                        <dd class="mt-1">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium
                                @if($service->status === \App\Enums\Status::ACTIVE)
                                    bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-200
                                @else
                                    bg-gray-100 text-gray-800 dark:bg-gray-900/30 dark:text-gray-200
                                @endif">
                                {{ $service->status?->label() }}
                            </span>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500 dark:text-gray-400">Urutan</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $service->sort_order }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500 dark:text-gray-400">Icon</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white font-mono">{{ $service->icon ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500 dark:text-gray-400">Tanggal Publikasi</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $service->published_at?->format('d M Y H:i') ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500 dark:text-gray-400">Dibuat</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $service->created_at?->format('d M Y H:i') }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500 dark:text-gray-400">Diperbarui</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $service->updated_at?->format('d M Y H:i') }}</dd>
                    </div>
                </dl>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">SEO</h2>
                <dl class="space-y-4">
                    <div>
                        <dt class="text-sm text-gray-500 dark:text-gray-400">Meta Title</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $service->seo_title }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500 dark:text-gray-400">Meta Description</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $service->seo_description ?: '—' }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
</x-admin-layout>
