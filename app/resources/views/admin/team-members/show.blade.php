<x-admin-layout :breadcrumbs="[['label' => 'Dashboard', 'url' => route('admin.dashboard')], ['label' => 'Tim', 'url' => route('admin.team-members.index')], ['label' => $teamMember->name, 'url' => null]]">
    <x-slot:title>{{ $teamMember->name }}</x-slot:title>

    <div class="mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $teamMember->name }}</h1>
                <p class="text-gray-600 dark:text-gray-400 mt-1">{{ $teamMember->role ?? 'Tidak ada peran' }}</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('admin.team-members.edit', $teamMember) }}"
                   class="px-4 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                    Edit
                </a>
                <form action="{{ route('admin.team-members.destroy', $teamMember) }}" method="POST" class="inline"
                      x-data
                      @submit="if (!confirm('Yakin ingin menghapus anggota tim ini?')) $event.preventDefault()">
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
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Bio</h2>
                @if ($teamMember->bio)
                    <div class="prose dark:prose-invert max-w-none">{{ $teamMember->bio }}</div>
                @else
                    <p class="text-gray-500 dark:text-gray-400 italic">Belum ada bio.</p>
                @endif
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Aktivitas Terbaru</h2>
                @if ($teamMember->activitiesAsSubject()->exists())
                    <div class="space-y-3">
                        @foreach ($teamMember->activitiesAsSubject()->latest()->take(10)->get() as $activity)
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
                                @if($teamMember->status === \App\Enums\Status::ACTIVE)
                                    bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-200
                                @else
                                    bg-gray-100 text-gray-800 dark:bg-gray-900/30 dark:text-gray-200
                                @endif">
                                {{ $teamMember->status?->label() }}
                            </span>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500 dark:text-gray-400">Slug</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white font-mono">{{ $teamMember->slug }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500 dark:text-gray-400">Urutan</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $teamMember->sort_order }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500 dark:text-gray-400">LinkedIn</dt>
                        <dd class="mt-1">
                            @if ($teamMember->linkedin_url)
                                <a href="{{ $teamMember->linkedin_url }}" target="_blank" rel="noopener noreferrer"
                                   class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300 text-sm">
                                    {{ $teamMember->linkedin_url }}
                                </a>
                            @else
                                <span class="text-gray-500 dark:text-gray-400 text-sm italic">Tidak ada</span>
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500 dark:text-gray-400">Dibuat</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $teamMember->created_at->format('d M Y H:i') }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500 dark:text-gray-400">Diperbarui</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $teamMember->updated_at->format('d M Y H:i') }}</dd>
                    </div>
                </dl>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Media</h2>
                @if ($teamMember->hasMedia('photo'))
                    <div class="space-y-3">
                        @foreach ($teamMember->getMedia('photo') as $media)
                            <div>
                                <img src="{{ $media->getUrl() }}" alt="{{ $teamMember->name }}" class="w-32 h-32 object-cover rounded-lg">
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{ $media->file_name }} ({{ $media->human_readable_size }})</p>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 dark:text-gray-400 italic">Belum ada foto.</p>
                @endif
            </div>
        </div>
    </div>
</x-admin-layout>