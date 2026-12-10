<x-admin-layout :breadcrumbs="[['label' => 'Dashboard', 'url' => route('admin.dashboard')], ['label' => 'Studi Kasus', 'url' => route('admin.case-studies.index')], ['label' => $caseStudy ? 'Edit' : 'Tambah', 'url' => null]]">
    <x-slot:title>{{ $caseStudy ? 'Edit Studi Kasus' : 'Tambah Studi Kasus' }}</x-slot:title>

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $caseStudy ? 'Edit Studi Kasus' : 'Tambah Studi Kasus' }}</h1>
        <p class="text-gray-600 dark:text-gray-400 mt-1">{{ $caseStudy ? 'Perbarui informasi studi kasus' : 'Buat studi kasus baru' }}</p>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow max-w-4xl">
        <form action="{{ $caseStudy ? route('admin.case-studies.update', $caseStudy) : route('admin.case-studies.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
            @csrf
            @if ($caseStudy)
                @method('PUT')
            @endif

            @if ($errors->any())
                <div class="bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800 rounded-lg p-4">
                    <p class="text-sm text-red-800 dark:text-red-200 font-medium mb-2">Terdapat kesalahan validasi:</p>
                    <ul class="list-disc list-inside text-sm text-red-700 dark:text-red-300 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div>
                <label for="title" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Judul <span class="text-red-500">*</span></label>
                <input type="text" id="title" name="title" value="{{ old('title', $caseStudy->title ?? '') }}" required
                       class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors"
                       placeholder="Contoh: Proyek Pembiayaan Infrastruktur Toll Jakarta">
                @error('title')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="slug" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Slug (URL) <span class="text-red-500">*</span></label>
                <input type="text" id="slug" name="slug" value="{{ old('slug', $caseStudy->slug ?? '') }}" required
                       class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors"
                       placeholder="proyek-pembiayaan-infrastruktur-toll-jakarta">
                @error('slug')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Deskripsi singkat (SEO &amp; kartu) <span class="text-red-500">*</span></label>
                <textarea id="description" name="description" rows="3" required
                          class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors"
                          placeholder="Satu kalimat untuk meta description dan ringkasan kartu.">{{ old('description', $caseStudy->description ?? '') }}</textarea>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Dipakai untuk meta description dan ringkasan di kartu daftar.</p>
                @error('description')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="summary" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Ringkasan hero</label>
                <textarea id="summary" name="summary" rows="3" maxlength="220"
                          class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors"
                          placeholder="Kosongkan untuk memakai deskripsi singkat.">{{ old('summary', $caseStudy->summary ?? '') }}</textarea>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Tampil di bawah judul. Maksimal 220 karakter; bila kosong, deskripsi singkat dipakai.</p>
                @error('summary')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="body" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Isi studi kasus</label>
                <textarea id="body" name="body" rows="12"
                          class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors"
                          placeholder="Tulis cerita studi kasus. Pisahkan paragraf dengan satu baris kosong.">{{ old('body', $caseStudy->body ?? '') }}</textarea>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Teks polos; baris kosong memisahkan paragraf. Bila kosong, halaman menampilkan “Belum ada konten.”</p>
                @error('body')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="results" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Hasil (label dan nilai)</label>
                <textarea id="results" name="results" rows="6"
                          class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors font-mono text-sm"
                          placeholder='{"Penghematan biaya modal": "22%", "Rasio utang terhadap ekuitas": "2,4×", "Waktu financial close": "5 bulan"}'>{{ old('results', is_array($caseStudy->results ?? null) ? json_encode($caseStudy->results, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) : ($caseStudy->results ?? '')) }}</textarea>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Objek JSON berpasangan label dan nilai. Label tampil sebagai judul metrik, nilai sebagai angka besar. Contoh: <code class="bg-gray-100 dark:bg-gray-800 px-1 rounded">{"Penghematan biaya modal": "22%"}</code></p>
                @error('results')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label for="client_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nama Klien</label>
                    <input type="text" id="client_name" name="client_name" value="{{ old('client_name', $caseStudy->client_name ?? '') }}"
                           class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors"
                           placeholder="Contoh: PT Infrastruktur Nusantara">
                    @error('client_name')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="project_duration" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Durasi Proyek</label>
                    <input type="text" id="project_duration" name="project_duration" value="{{ old('project_duration', $caseStudy->project_duration ?? '') }}"
                           class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors"
                           placeholder="Contoh: 6 bulan">
                    @error('project_duration')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="project_value" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nilai Proyek</label>
                    <input type="text" id="project_value" name="project_value" value="{{ old('project_value', $caseStudy->project_value ?? '') }}"
                           class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors"
                           placeholder="Contoh: Rp 500 Miliar">
                    @error('project_value')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status</label>
                    <select id="status" name="status"
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors">
                        @foreach (\App\Enums\Status::cases() as $statusOption)
                            <option value="{{ $statusOption->value }}" @selected(old('status', $caseStudy?->status?->value ?? 'draft') === $statusOption->value)>
                                {{ $statusOption->label() }}
                            </option>
                        @endforeach
                    </select>
                    @error('status')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="published_at" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tanggal Terbit</label>
                    <input type="datetime-local" id="published_at" name="published_at" value="{{ old('published_at', $caseStudy?->published_at ? $caseStudy->published_at->format('Y-m-d\TH:i') : '') }}"
                           class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors">
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Kosongkan jika belum dipublikasikan.</p>
                    @error('published_at')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Layanan Terkait</label>
                <div class="space-y-2">
                    @foreach ($services as $service)
                        <label class="inline-flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="services[]" value="{{ $service->id }}"
                                   {{ $caseStudy && $caseStudy->services->contains('id', $service->id) ? 'checked' : '' }}
                                   class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                            <span class="text-sm text-gray-900 dark:text-white">{{ $service->title }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="pt-4 border-t border-gray-200 dark:border-gray-700 flex justify-end gap-3">
                <a href="{{ route('admin.case-studies.index') }}"
                   class="px-4 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                    Batal
                </a>
                <button type="submit"
                        class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:bg-indigo-500 dark:hover:bg-indigo-600 transition-colors">
                    {{ $caseStudy ? 'Perbarui' : 'Buat' }}
                </button>
            </div>
        </form>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow max-w-4xl mt-6 p-6 space-y-6">
        <x-admin.media-field :model="$caseStudy" target="case-study" collection="featured_image"
                             label="Gambar Utama (Featured Image)" />

        @if ($caseStudy)
            <div x-data>
                <span class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Galeri</span>

                @php($gallery = $caseStudy->getMedia('gallery'))

                @if ($gallery->isNotEmpty())
                    <div class="flex flex-wrap gap-3 mb-3">
                        @foreach ($gallery as $item)
                            <div class="relative">
                                <img src="{{ $item->getUrl() }}" alt=""
                                     class="h-24 w-24 rounded-lg object-cover border border-gray-200 dark:border-gray-700">
                                <form action="{{ route('admin.media.destroy', $item) }}" method="POST"
                                      x-data
                                      @submit="if (!confirm('Hapus gambar ini?')) $event.preventDefault()"
                                      class="absolute -top-2 -right-2">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" aria-label="Hapus gambar galeri"
                                            class="h-6 w-6 rounded-full bg-red-600 text-white text-xs leading-none hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                                        &times;
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('admin.media.store') }}" method="POST" enctype="multipart/form-data"
                      class="flex flex-wrap items-end gap-3">
                    @csrf
                    <input type="hidden" name="target" value="case-study">
                    <input type="hidden" name="target_id" value="{{ $caseStudy->getKey() }}">
                    <input type="hidden" name="collection" value="gallery">

                    <div class="flex-1 min-w-56">
                        <label for="file-case-study-gallery" class="block text-sm text-gray-600 dark:text-gray-400 mb-1">
                            Tambah ke galeri
                        </label>
                        <input type="file" id="file-case-study-gallery" name="file" required
                               accept="image/jpeg,image/png,image/webp"
                               class="block w-full text-sm text-gray-700 dark:text-gray-300 file:mr-3 file:px-3 file:py-1.5 file:rounded-lg file:border-0 file:bg-indigo-600 file:text-white hover:file:bg-indigo-700 file:cursor-pointer">
                    </div>

                    <button type="submit"
                            class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:bg-indigo-500 dark:hover:bg-indigo-600 transition-colors">
                        Unggah
                    </button>

                    <button type="button"
                            @click="$dispatch('media-picker:open', { apply: (item) => { $refs.galleryAssetId.value = item.id; $refs.attachGallery.requestSubmit() }, trigger: $el })"
                            class="px-4 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition-colors">
                        Pilih dari pustaka
                    </button>
                </form>

                <form x-ref="attachGallery" action="{{ route('admin.media-library.attach') }}" method="POST" class="hidden">
                    @csrf
                    <input type="hidden" name="media_asset_id" x-ref="galleryAssetId">
                    <input type="hidden" name="target" value="case-study">
                    <input type="hidden" name="target_id" value="{{ $caseStudy->getKey() }}">
                    <input type="hidden" name="collection" value="gallery">
                </form>

                <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                    JPEG, PNG, atau WebP. Maksimal 5 MB, 200–4000 piksel per sisi.
                </p>
            </div>
        @endif
    </div>
</x-admin-layout>