<x-admin-layout :breadcrumbs="[['label' => 'Dashboard', 'url' => route('admin.dashboard')], ['label' => 'Blog', 'url' => route('admin.blog-posts.index')], ['label' => $blogPost->title, 'url' => null]]">
    <x-slot:title>{{ $blogPost->title }}</x-slot:title>

    <div class="mb-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $blogPost->title }}</h1>
                <p class="text-gray-600 dark:text-gray-400 mt-1">Oleh: {{ $blogPost->author->name ?? 'Tidak diketahui' }}</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('admin.blog-posts.edit', $blogPost) }}"
                   class="px-4 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                    Edit
                </a>
                <form action="{{ route('admin.blog-posts.destroy', $blogPost) }}" method="POST" class="inline"
                      x-data
                      @submit="if (!confirm('Yakin ingin menghapus postingan ini?')) $event.preventDefault()">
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
                @if ($blogPost->excerpt)
                    <div class="prose dark:prose-invert max-w-none text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-700/50 p-4 rounded-lg">{{ $blogPost->excerpt }}</div>
                @else
                    <p class="text-gray-500 dark:text-gray-400 italic">Belum ada ringkasan.</p>
                @endif
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Konten (JSON)</h2>
                @if ($blogPost->content && count($blogPost->content))
                    <pre class="bg-gray-50 dark:bg-gray-700/50 p-4 rounded-lg overflow-x-auto text-sm font-mono text-gray-700 dark:text-gray-300 max-h-96">{{ json_encode($blogPost->content, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                @else
                    <p class="text-gray-500 dark:text-gray-400 italic">Belum ada konten.</p>
                @endif
            </div>

            @if ($blogPost->tags && count($blogPost->tags))
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Tags</h2>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($blogPost->tags as $tag)
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-indigo-100 dark:bg-indigo-900/30 text-indigo-800 dark:text-indigo-200">{{ $tag }}</span>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Aktivitas Terbaru</h2>
                @if ($blogPost->activitiesAsSubject()->exists())
                    <div class="space-y-3">
                        @foreach ($blogPost->activitiesAsSubject()->latest()->take(10)->get() as $activity)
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
                                @if($blogPost->status === \App\Enums\Status::ACTIVE)
                                    bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-200
                                @elseif($blogPost->status === \App\Enums\Status::DRAFT)
                                    bg-gray-100 text-gray-800 dark:bg-gray-900/30 dark:text-gray-200
                                @elseif($blogPost->status === \App\Enums\Status::ARCHIVED)
                                    bg-purple-100 text-purple-800 dark:bg-purple-900/30 dark:text-purple-200
                                @else
                                    bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-200
                                @endif">
                                {{ $blogPost->status?->label() }}
                            </span>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500 dark:text-gray-400">Slug</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white font-mono">{{ $blogPost->slug }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500 dark:text-gray-400">Penulis</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $blogPost->author->name ?? 'Tidak diketahui' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500 dark:text-gray-400">Tanggal Terbit</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">
                            @if ($blogPost->published_at)
                                {{ $blogPost->published_at->format('d M Y H:i') }}
                            @else
                                <span class="italic text-gray-500 dark:text-gray-400">Belum dipublikasikan</span>
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500 dark:text-gray-400">Dibuat</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $blogPost->created_at->format('d M Y H:i') }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500 dark:text-gray-400">Diperbarui</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $blogPost->updated_at->format('d M Y H:i') }}</dd>
                    </div>
                </dl>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Media</h2>
                @if ($blogPost->hasMedia('featured_image'))
                    <div>
                        @foreach ($blogPost->getMedia('featured_image') as $media)
                            <img src="{{ $media->getUrl() }}" alt="{{ $blogPost->title }}" class="w-full max-h-64 object-cover rounded-lg">
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{ $media->file_name }} ({{ $media->human_readable_size }})</p>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 dark:text-gray-400 italic">Belum ada gambar unggulan.</p>
                @endif
            </div>
        </div>
    </div>
</x-admin-layout>