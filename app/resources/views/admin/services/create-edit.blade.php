<x-admin-layout>
    <x-slot:title>{{ $service ? 'Edit Layanan' : 'Tambah Layanan' }}</x-slot:title>

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
            {{ $service ? 'Edit Layanan' : 'Tambah Layanan' }}
        </h1>
        <p class="text-gray-600 dark:text-gray-400 mt-1">
            {{ $service ? 'Perbarui informasi layanan dan isi halaman detail' : 'Buat layanan baru' }}
        </p>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
            <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Formulir Layanan</h2>
        </div>

        @if (session('error'))
            <div class="px-6 py-4">
                <div class="bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800 rounded-lg p-3">
                    <p class="text-sm text-red-800 dark:text-red-200">{{ session('error') }}</p>
                </div>
            </div>
        @endif

        <form action="{{ $service ? route('admin.services.update', $service) : route('admin.services.store') }}" method="POST" class="p-6 space-y-6">
            @if ($service)
                @method('PUT')
            @endif
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Judul <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="title" name="title" value="{{ old('title', $service?->title ?? '') }}" required
                           class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    @error('title')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="slug" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Slug <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="slug" name="slug" value="{{ old('slug', $service?->slug ?? '') }}" required
                           class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    @error('slug')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="short_description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                    Ringkasan
                </label>
                <textarea id="short_description" name="short_description" rows="3"
                          class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                          placeholder="Satu kalimat yang muncul di hero halaman detail dan di daftar layanan">{{ old('short_description', $service?->short_description ?? '') }}</textarea>
                @error('short_description')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label for="icon" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Icon</label>
                    <input type="text" id="icon" name="icon" value="{{ old('icon', $service?->icon ?? '') }}"
                           class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                           placeholder="heroicons-o-bookmark">
                    @error('icon')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status</label>
                    <select id="status" name="status"
                            class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        @foreach (\App\Enums\Status::cases() as $statusOption)
                            <option value="{{ $statusOption->value }}" @selected(old('status', $service?->status?->value ?? 'draft') === $statusOption->value)>
                                {{ $statusOption->label() }}
                            </option>
                        @endforeach
                    </select>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Hanya status <strong>Aktif</strong> yang tampil di situs publik.</p>
                    @error('status')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="published_at" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tanggal Publikasi</label>
                    <input type="datetime-local" id="published_at" name="published_at"
                           value="{{ old('published_at', $service?->published_at?->format('Y-m-d\TH:i')) }}"
                           class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    @error('published_at')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="border-t border-gray-200 dark:border-gray-700 pt-6">
                <h3 class="text-base font-semibold text-gray-900 dark:text-white mb-1">Isi Halaman Detail</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">
                    Blok dirender sebagai prosa di kolom kanan halaman layanan. Urutan blok menentukan urutan teks.
                </p>
                <x-admin.block-editor
                    :types="$types ?? []"
                    :initial-blocks="$initialBlocks ?? []"
                    :preview-url="route('admin.services.preview')"
                />
            </div>

            <div class="border-t border-gray-200 dark:border-gray-700 pt-6">
                <details class="group">
                    <summary class="cursor-pointer text-sm font-medium text-gray-700 dark:text-gray-300 select-none">
                        Meta &amp; SEO (opsional)
                    </summary>
                    <div class="mt-4 grid grid-cols-1 gap-4">
                        <div>
                            <label for="meta_title" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Meta Title</label>
                            <input type="text" id="meta_title" name="meta_title" maxlength="255"
                                   value="{{ old('meta_title', $service?->meta_title ?? '') }}"
                                   class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Kosongkan untuk memakai judul layanan.</p>
                            @error('meta_title')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="meta_description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Meta Description</label>
                            <textarea id="meta_description" name="meta_description" rows="3"
                                      class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">{{ old('meta_description', $service?->meta_description ?? '') }}</textarea>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Kosongkan untuk memakai ringkasan layanan.</p>
                            @error('meta_description')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </details>
            </div>

            <div class="flex justify-end gap-3 border-t border-gray-200 dark:border-gray-700 pt-6">
                <a href="{{ route('admin.services.index') }}"
                   class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 dark:text-gray-300 dark:bg-gray-700 dark:hover:bg-gray-600">
                    Batal
                </a>
                <button type="submit"
                        class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 border border-transparent rounded-lg hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:bg-indigo-500 dark:hover:bg-indigo-600">
                    {{ $service ? 'Simpan Perubahan' : 'Buat Layanan' }}
                </button>
            </div>
        </form>
    </div>
</x-admin-layout>
