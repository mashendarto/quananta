<x-admin-layout :breadcrumbs="[['label' => 'Dashboard', 'url' => route('admin.dashboard')], ['label' => 'Studi Kasus', 'url' => route('admin.case-studies.index')], ['label' => $caseStudy->title, 'url' => null]]">
    <x-slot:title>{{ $caseStudy->title }}</x-slot:title>

    <div class="mb-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $caseStudy->title }}</h1>
                @if ($caseStudy->client_name)
                    <p class="text-gray-600 dark:text-gray-400 mt-1">Klien: {{ $caseStudy->client_name }}</p>
                @endif
            </div>
            <div class="flex gap-3">
                <a href="{{ route('admin.case-studies.edit', $caseStudy) }}"
                   class="px-4 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                    Edit
                </a>
                <form action="{{ route('admin.case-studies.destroy', $caseStudy) }}" method="POST" class="inline"
                      x-data
                      @submit="if (!confirm('Yakin ingin menghapus studi kasus ini?')) $event.preventDefault()">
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
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Deskripsi</h2>
                <div class="prose dark:prose-invert max-w-none">{{ $caseStudy->description }}</div>
            </div>

            @if ($caseStudy->results && count($caseStudy->results))
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Hasil & Capaian</h2>
                    <ul class="list-disc list-inside space-y-2 text-gray-700 dark:text-gray-300">
                        @foreach ($caseStudy->results as $result)
                            <li>{{ $result }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Aktivitas Terbaru</h2>
                @if ($caseStudy->activitiesAsSubject()->exists())
                    <div class="space-y-3">
                        @foreach ($caseStudy->activitiesAsSubject()->latest()->take(10)->get() as $activity)
                            <div class="border-l-2 border-indigo-500 pl-4 py-2">
                                <p class="text-sm text-gray-900 dark:text-white">{{ $activity->description }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">{{ $activity->created_at->diffForHumans() }}</p>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 dark:text-gray-400 italic">Belum ada aktivitas.</p>
                @endif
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
                                @if($caseStudy->status === \App\Enums\Status::ACTIVE)
                                    bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-200
                                @elseif($caseStudy->status === \App\Enums\Status::DRAFT)
                                    bg-gray-100 text-gray-800 dark:bg-gray-900/30 dark:text-gray-200
                                @elseif($caseStudy->status === \App\Enums\Status::ARCHIVED)
                                    bg-purple-100 text-purple-800 dark:bg-purple-900/30 dark:text-purple-200
                                @else
                                    bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-200
                                @endif">
                                {{ $caseStudy->status?->label() }}
                            </span>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500 dark:text-gray-400">Slug</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white font-mono">{{ $caseStudy->slug }}</dd>
                    </div>
                    @if ($caseStudy->client_name)
                        <div>
                            <dt class="text-sm text-gray-500 dark:text-gray-400">Klien</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $caseStudy->client_name }}</dd>
                        </div>
                    @endif
                    @if ($caseStudy->project_duration)
                        <div>
                            <dt class="text-sm text-gray-500 dark:text-gray-400">Durasi</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $caseStudy->project_duration }}</dd>
                        </div>
                    @endif
                    @if ($caseStudy->project_value)
                        <div>
                            <dt class="text-sm text-gray-500 dark:text-gray-400">Nilai Proyek</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $caseStudy->project_value }}</dd>
                        </div>
                    @endif
                    <div>
                        <dt class="text-sm text-gray-500 dark:text-gray-400">Tanggal Terbit</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">
                            @if ($caseStudy->published_at)
                                {{ $caseStudy->published_at->format('d M Y H:i') }}
                            @else
                                <span class="italic text-gray-500 dark:text-gray-400">Belum dipublikasikan</span>
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500 dark:text-gray-400">Layanan</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">
                            @if ($caseStudy->services->count())
                                @foreach ($caseStudy->services as $index => $service)
                                    {{ $service->title }}{{ $index < $caseStudy->services->count() - 1 ? ', ' : '' }}
                                @endforeach
                            @else
                                <span class="italic text-gray-500 dark:text-gray-400">Tidak ada</span>
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500 dark:text-gray-400">Dibuat</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $caseStudy->created_at->format('d M Y H:i') }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500 dark:text-gray-400">Diperbarui</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $caseStudy->updated_at->format('d M Y H:i') }}</dd>
                    </div>
                </dl>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Media</h2>
                @if ($caseStudy->hasMedia('featured_image'))
                    <div class="mb-4">
                        @foreach ($caseStudy->getMedia('featured_image') as $media)
                            <img src="{{ $media->getUrl() }}" alt="{{ $caseStudy->title }}" class="w-full max-h-64 object-cover rounded-lg">
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{ $media->file_name }} ({{ $media->human_readable_size }})</p>
                        @endforeach
                    </div>
                @endif

                @if ($caseStudy->hasMedia('gallery'))
                    <div>
                        <h3 class="text-sm font-medium text-gray-900 dark:text-white mb-2">Galeri</h3>
                        <div class="grid grid-cols-2 gap-2">
                            @foreach ($caseStudy->getMedia('gallery') as $media)
                                <img src="{{ $media->getUrl() }}" alt="{{ $caseStudy->title }}" class="w-full h-24 object-cover rounded-lg">
                            @endforeach
                        </div>
                    </div>
                @endif

                @if (!$caseStudy->hasMedia('featured_image') && !$caseStudy->hasMedia('gallery'))
                    <p class="text-gray-500 dark:text-gray-400 italic">Belum ada media.</p>
                @endif
            </div>
        </div>
    </div>
</x-admin-layout>