<x-admin-layout :breadcrumbs="[['label' => 'Dashboard', 'url' => route('admin.dashboard')], ['label' => 'Blog', 'url' => route('admin.blog-posts.index')], ['label' => $blogPost ? 'Edit' : 'Tambah', 'url' => null]]">
    <x-slot:title>{{ $blogPost ? 'Edit Postingan Blog' : 'Tambah Postingan Blog' }}</x-slot:title>

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $blogPost ? 'Edit Postingan Blog' : 'Tambah Postingan Blog' }}</h1>
        <p class="text-gray-600 dark:text-gray-400 mt-1">{{ $blogPost ? 'Perbarui postingan blog' : 'Buat postingan blog baru' }}</p>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow max-w-4xl">
        <form action="{{ $blogPost ? route('admin.blog-posts.update', $blogPost) : route('admin.blog-posts.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
            @csrf
            @if ($blogPost)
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
                <input type="text" id="title" name="title" value="{{ old('title', $blogPost->title ?? '') }}" required
                       class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors"
                       placeholder="Contoh: 5 Strategi Pembiayaan Proyek Infrastruktur">
                @error('title')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="slug" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Slug (URL) <span class="text-red-500">*</span></label>
                <input type="text" id="slug" name="slug" value="{{ old('slug', $blogPost->slug ?? '') }}" required
                       class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors"
                       placeholder="5-strategi-pembiayaan-proyek-infrastruktur">
                @error('slug')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="excerpt" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Ringkasan (Excerpt)</label>
                <textarea id="excerpt" name="excerpt" rows="3"
                          class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors"
                          placeholder="Ringkasan singkat yang ditampilkan di daftar postingan...">{{ old('excerpt', $blogPost->excerpt ?? '') }}</textarea>
                @error('excerpt')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <span class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Isi Artikel</span>
                <x-admin.block-editor
                    :types="$types ?? []"
                    :initial-blocks="$initialBlocks ?? []"
                    :preview-url="route('admin.blog-posts.preview')"
                    name="content"
                />
                @error('content')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="category" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Kategori</label>
                <input type="text" id="category" name="category" value="{{ old('category', $blogPost->category ?? '') }}"
                       class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors"
                       placeholder="Contoh: Manajemen Risiko">
                @error('category')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="author_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Penulis</label>
                <select id="author_id" name="author_id"
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors">
                    @foreach ($authors ?? [] as $author)
                        <option value="{{ $author['id'] }}" {{ (string) old('author_id', $blogPost->author_id ?? auth()->id()) === (string) $author['id'] ? 'selected' : '' }}>
                            {{ $author['name'] }}
                        </option>
                    @endforeach
                </select>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Nama ini yang tampil sebagai byline di halaman artikel.</p>
                @error('author_id')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="meta_title" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Judul SEO</label>
                    <input type="text" id="meta_title" name="meta_title" value="{{ old('meta_title', $blogPost->meta_title ?? '') }}"
                           class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors"
                           placeholder="Kosongkan untuk memakai judul artikel">
                    @error('meta_title')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="meta_description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Deskripsi SEO</label>
                    <input type="text" id="meta_description" name="meta_description" value="{{ old('meta_description', $blogPost->meta_description ?? '') }}"
                           class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors"
                           placeholder="Kosongkan untuk memakai ringkasan artikel">
                    @error('meta_description')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="tags" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tags (Array JSON)</label>
                    <textarea id="tags" name="tags" rows="3"
                              class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors font-mono text-sm"
                              placeholder='["pembiayaan", "infrastruktur", "strategi"]'>{{ old('tags', is_array($blogPost->tags ?? null) ? json_encode($blogPost->tags, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) : ($blogPost->tags ?? '')) }}</textarea>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Format array JSON. Contoh: <code class="bg-gray-100 dark:bg-gray-800 px-1 rounded">["tag1", "tag2"]</code></p>
                @error('tags')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
                </div>

                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status</label>
                    <select id="status" name="status"
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors">
                        <option value="draft" {{ (old('status', $blogPost->status?->value ?? 'draft') === 'draft') ? 'selected' : '' }}>Draf</option>
                        <option value="pending" {{ (old('status', $blogPost->status?->value ?? 'draft') === 'pending') ? 'selected' : '' }}>Menunggu</option>
                        <option value="active" {{ (old('status', $blogPost->status?->value ?? 'draft') === 'active') ? 'selected' : '' }}>Aktif</option>
                        <option value="inactive" {{ (old('status', $blogPost->status?->value ?? 'draft') === 'inactive') ? 'selected' : '' }}>Tidak Aktif</option>
                        <option value="archived" {{ (old('status', $blogPost->status?->value ?? 'draft') === 'archived') ? 'selected' : '' }}>Diarsipkan</option>
                        <option value="rejected" {{ (old('status', $blogPost->status?->value ?? 'draft') === 'rejected') ? 'selected' : '' }}>Ditolak</option>
                    </select>
                    @error('status')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="published_at" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tanggal Terbit</label>
                <input type="datetime-local" id="published_at" name="published_at" value="{{ old('published_at', $blogPost?->published_at ? $blogPost->published_at->format('Y-m-d\TH:i') : '') }}"
                       class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors">
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Kosongkan jika belum dipublikasikan. Otomatis terisi saat status diubah ke Aktif.</p>
                @error('published_at')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-4 border-t border-gray-200 dark:border-gray-700 flex justify-end gap-3">
                <a href="{{ route('admin.blog-posts.index') }}"
                   class="px-4 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                    Batal
                </a>
                <button type="submit"
                        class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:bg-indigo-500 dark:hover:bg-indigo-600 transition-colors">
                    {{ $blogPost ? 'Perbarui' : 'Buat' }}
                </button>
            </div>
        </form>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow max-w-4xl mt-6 p-6">
        <x-admin.media-field :model="$blogPost" target="blog-post" collection="featured_image"
                             label="Gambar Utama (Featured Image)" />
    </div>
</x-admin-layout>