<x-admin-layout :breadcrumbs="[['label' => 'Dashboard', 'url' => route('admin.dashboard')], ['label' => 'Media', 'url' => route('admin.media-library.index')]]">
    <x-slot:title>Pustaka Media</x-slot:title>

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Pustaka Media</h1>
        <p class="text-gray-600 dark:text-gray-400 mt-1">
            Simpan gambar sekali, lalu pakai ulang di gambar bagikan, blok gambar, atau galeri.
        </p>
    </div>

    <div class="grid gap-6 xl:grid-cols-3">
        <div class="xl:col-span-1">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Unggah gambar</h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    JPEG, PNG, atau WebP. Maksimal 5 MB, 200–4000 piksel per sisi.
                </p>

                <form action="{{ route('admin.media-library.store') }}" method="POST" enctype="multipart/form-data"
                      class="mt-4 space-y-4">
                    @csrf

                    <div>
                        <label for="media-file" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Berkas gambar <span class="text-red-500">*</span>
                        </label>
                        <input type="file" id="media-file" name="file" required
                               accept="image/jpeg,image/png,image/webp"
                               class="block w-full text-sm text-gray-700 dark:text-gray-300 file:mr-3 file:px-3 file:py-1.5 file:rounded-lg file:border-0 file:bg-indigo-600 file:text-white hover:file:bg-indigo-700 file:cursor-pointer">
                        @error('file')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="media-name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Nama (opsional)
                        </label>
                        <input type="text" id="media-name" name="name" value="{{ old('name') }}"
                               placeholder="Contoh: Kantor Jakarta"
                               class="block w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Dipakai untuk mencari gambar di pemilih.</p>
                        @error('name')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="media-alt" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Teks alternatif (opsional)
                        </label>
                        <input type="text" id="media-alt" name="alt" value="{{ old('alt') }}"
                               placeholder="Deskripsi singkat untuk pembaca layar"
                               class="block w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Terisi otomatis saat gambar dipilih di blok gambar.</p>
                        @error('alt')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                            class="w-full px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:bg-indigo-500 dark:hover:bg-indigo-600 transition-colors">
                        Unggah ke pustaka
                    </button>
                </form>
            </div>
        </div>

        <div class="xl:col-span-2">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between gap-3">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">
                        {{ $assets->total() }} gambar
                    </h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Klik “Salin URL” untuk memakai di tempat lain.</p>
                </div>

                @if ($assets->isEmpty())
                    <div class="px-6 py-16 text-center">
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            Pustaka masih kosong. Unggah gambar pertama lewat formulir di samping.
                        </p>
                    </div>
                @else
                    <ul role="list" class="grid gap-4 p-6 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($assets as $asset)
                            @php($file = $asset->getFirstMedia('library'))
                            @php($usage = $asset->usageCount())
                            <li class="border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden bg-gray-50 dark:bg-gray-900/30"
                                x-data="{ copied: false }">
                                <img src="{{ $asset->thumb_url }}" alt="{{ $asset->alt }}"
                                     class="w-full aspect-[4/3] object-cover bg-gray-100 dark:bg-gray-800" loading="lazy">

                                <div class="p-3 space-y-2">
                                    <p class="text-sm font-medium text-gray-900 dark:text-white break-words">
                                        {{ $asset->display_name }}
                                    </p>

                                    @if (filled($asset->alt))
                                        <p class="text-xs text-gray-500 dark:text-gray-400 line-clamp-2">{{ $asset->alt }}</p>
                                    @endif

                                    <p class="text-xs {{ $usage > 0 ? 'font-medium text-amber-700 dark:text-amber-400' : 'text-gray-400 dark:text-gray-500' }}">
                                        {{ $usage > 0 ? "Dipakai di {$usage} tempat" : 'Belum dipakai di halaman mana pun' }}
                                    </p>

                                    <p class="text-xs text-gray-400 dark:text-gray-500">
                                        @if ($file?->getCustomProperty('width'))
                                            {{ $file->getCustomProperty('width') }}×{{ $file->getCustomProperty('height') }} ·
                                        @endif
                                        @if ($file?->size)
                                            {{ max(1, (int) round($file->size / 1024)) }} kB
                                        @endif
                                    </p>

                                    <div class="flex items-center gap-2">
                                        <button type="button"
                                                @click="navigator.clipboard.writeText(@js($asset->url)).then(() => { copied = true; setTimeout(() => copied = false, 1500) })"
                                                class="inline-flex items-center px-2.5 py-1.5 text-xs font-medium rounded-lg border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                            <span x-text="copied ? 'Tersalin' : 'Salin URL'">Salin URL</span>
                                        </button>

                                        @php($deleteMessage = $usage > 0
                                            ? "Gambar ini dipakai di {$usage} tempat. Menghapusnya membuat gambar hilang di sana. Lanjutkan?"
                                            : 'Hapus gambar ini dari pustaka?')
                                        <form action="{{ route('admin.media-library.destroy', $asset) }}" method="POST"
                                              x-data
                                              @submit="if (!confirm(@js($deleteMessage))) $event.preventDefault()">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="px-2.5 py-1.5 text-xs font-medium rounded-lg border border-red-300 dark:border-red-700 text-red-700 dark:text-red-300 hover:bg-red-50 dark:hover:bg-red-900/30 focus:outline-none focus:ring-2 focus:ring-red-500">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>

                                    <details class="pt-2 border-t border-gray-200 dark:border-gray-700">
                                        <summary class="cursor-pointer text-xs font-medium text-gray-600 dark:text-gray-300 select-none">
                                            Ubah nama &amp; teks alternatif
                                        </summary>
                                        <form action="{{ route('admin.media-library.update', $asset) }}" method="POST" class="mt-2 space-y-2">
                                            @csrf
                                            @method('PATCH')
                                            <label class="sr-only" for="name-{{ $asset->id }}">Nama gambar</label>
                                            <input type="text" id="name-{{ $asset->id }}" name="name" value="{{ $asset->name }}"
                                                   placeholder="Nama"
                                                   class="block w-full px-2 py-1.5 text-xs border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                            <label class="sr-only" for="alt-{{ $asset->id }}">Teks alternatif</label>
                                            <input type="text" id="alt-{{ $asset->id }}" name="alt" value="{{ $asset->alt }}"
                                                   placeholder="Teks alternatif"
                                                   class="block w-full px-2 py-1.5 text-xs border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                            <button type="submit"
                                                    class="px-2.5 py-1.5 text-xs font-medium rounded-lg bg-gray-900 text-white hover:bg-gray-700 dark:bg-gray-600 dark:hover:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                                Simpan detail
                                            </button>
                                        </form>
                                    </details>
                                </div>
                            </li>
                        @endforeach
                    </ul>

                    <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700">
                        {{ $assets->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-admin-layout>