<x-admin-layout :breadcrumbs="[['label' => 'Dashboard', 'url' => route('admin.dashboard')], ['label' => 'Blog', 'url' => route('admin.blog-posts.index')], ['label' => $blogPost ? 'Edit' : 'Tambah', 'url' => null]]">
    <x-slot:title>{{ $blogPost ? 'Edit Postingan Blog' : 'Tambah Postingan Blog' }}</x-slot:title>

    @php
        $locales = \App\Support\Translations::LOCALES;
        $languageNames = ['id' => 'Bahasa Indonesia', 'en' => 'English'];
        $inputClasses = 'w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors';
        $titles = $blogPost?->getTranslations('title') ?? [];
        $excerpts = $blogPost?->getTranslations('excerpt') ?? [];
        $categories = $blogPost?->getTranslations('category') ?? [];
        $metaTitles = $blogPost?->getTranslations('meta_title') ?? [];
        $metaDescriptions = $blogPost?->getTranslations('meta_description') ?? [];
    @endphp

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
                <label for="slug" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Slug (URL) <span class="text-red-500">*</span></label>
                <input type="text" id="slug" name="slug" value="{{ old('slug', $blogPost->slug ?? '') }}" required
                       class="{{ $inputClasses }}"
                       placeholder="5-strategi-pembiayaan-proyek-infrastruktur">
                @error('slug')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            {{-- Everything inside this block has its own copy per language. --}}
            <div class="border-t border-gray-200 dark:border-gray-700 pt-6" x-data="{ tab: 'id' }">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h3 class="text-base font-semibold text-gray-900 dark:text-white">Konten</h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            Judul, ringkasan, isi artikel, kategori, dan meta punya versi sendiri untuk tiap bahasa.
                        </p>
                    </div>

                    <x-admin.locale-tabs label="Bahasa konten artikel" />
                </div>

                <p class="mt-3 text-sm text-gray-500 dark:text-gray-400">
                    Tab <span class="font-medium">EN</span> yang dikosongkan memakai versi Indonesia di
                    <span class="font-medium">/en</span>. Isi keduanya supaya tidak ada artikel yang tercampur bahasa.
                </p>

                @error('title')
                    <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror

                @foreach ($locales as $locale)
                    <div
                        id="panel-{{ $locale }}"
                        role="tabpanel"
                        aria-labelledby="tab-{{ $locale }}"
                        tabindex="0"
                        x-show="tab === '{{ $locale }}'"
                        x-cloak
                        class="mt-4 space-y-6 focus:outline-none"
                    >
                        <div>
                            <label for="title-{{ $locale }}" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Judul {{ $languageNames[$locale] }} @if ($locale === 'id')<span class="text-red-500">*</span>@endif
                            </label>
                            <input type="text" id="title-{{ $locale }}" name="title[{{ $locale }}]"
                                   value="{{ old('title.'.$locale, $titles[$locale] ?? '') }}"
                                   @if ($locale === 'id') required @endif
                                   class="{{ $inputClasses }}"
                                   placeholder="Contoh: 5 Strategi Pembiayaan Proyek Infrastruktur">
                            @error('title.'.$locale)
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="excerpt-{{ $locale }}" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Ringkasan (Excerpt) {{ $languageNames[$locale] }}
                            </label>
                            <textarea id="excerpt-{{ $locale }}" name="excerpt[{{ $locale }}]" rows="3"
                                      class="{{ $inputClasses }}"
                                      placeholder="Ringkasan singkat yang ditampilkan di daftar postingan...">{{ old('excerpt.'.$locale, $excerpts[$locale] ?? '') }}</textarea>
                            @error('excerpt.'.$locale)
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="border-t border-gray-100 dark:border-gray-700 pt-6">
                            <h4 class="text-sm font-semibold text-gray-900 dark:text-white mb-1">
                                Isi Artikel — {{ $languageNames[$locale] }}
                            </h4>
                            <p class="mb-4 text-sm text-gray-500 dark:text-gray-400">
                                Blok di tab ini hanya tampil di versi {{ strtoupper($locale) }}.
                            </p>
                            <x-admin.block-editor
                                :types="$types ?? []"
                                :initial-blocks="$blocks[$locale] ?? []"
                                :preview-url="route('admin.blog-posts.preview')"
                                :name="'content['.$locale.']'"
                            />
                        </div>

                        <div>
                            <label for="category-{{ $locale }}" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Kategori {{ $languageNames[$locale] }}
                            </label>
                            <input type="text" id="category-{{ $locale }}" name="category[{{ $locale }}]"
                                   value="{{ old('category.'.$locale, $categories[$locale] ?? '') }}"
                                   class="{{ $inputClasses }}"
                                   placeholder="Contoh: Manajemen Risiko">
                            @error('category.'.$locale)
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="border-t border-gray-100 dark:border-gray-700 pt-6">
                            <details class="group">
                                <summary class="cursor-pointer text-sm font-medium text-gray-700 dark:text-gray-300 select-none">
                                    Meta &amp; SEO {{ strtoupper($locale) }} (opsional)
                                </summary>
                                <div class="mt-4 space-y-4">
                                    <div>
                                        <label for="meta_title-{{ $locale }}" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Judul SEO {{ strtoupper($locale) }}</label>
                                        <input type="text" id="meta_title-{{ $locale }}" name="meta_title[{{ $locale }}]"
                                               value="{{ old('meta_title.'.$locale, $metaTitles[$locale] ?? '') }}"
                                               class="{{ $inputClasses }}"
                                               placeholder="Kosongkan untuk memakai judul artikel">
                                        @error('meta_title.'.$locale)
                                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label for="meta_description-{{ $locale }}" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Deskripsi SEO {{ strtoupper($locale) }}</label>
                                        <input type="text" id="meta_description-{{ $locale }}" name="meta_description[{{ $locale }}]"
                                               value="{{ old('meta_description.'.$locale, $metaDescriptions[$locale] ?? '') }}"
                                               class="{{ $inputClasses }}"
                                               placeholder="Kosongkan untuk memakai ringkasan artikel">
                                        @error('meta_description.'.$locale)
                                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                            </details>
                        </div>
                    </div>
                @endforeach
            </div>

            <div>
                <label for="author_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Penulis</label>
                <select id="author_id" name="author_id" class="{{ $inputClasses }}">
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
                    <label for="tags" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tags (Array JSON)</label>
                    <textarea id="tags" name="tags" rows="3"
                              class="{{ $inputClasses }} font-mono text-sm"
                              placeholder='["pembiayaan", "infrastruktur", "strategi"]'>{{ old('tags', is_array($blogPost->tags ?? null) ? json_encode($blogPost->tags, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) : ($blogPost->tags ?? '')) }}</textarea>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Format array JSON. Contoh: <code class="bg-gray-100 dark:bg-gray-800 px-1 rounded">["tag1", "tag2"]</code></p>
                    @error('tags')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status</label>
                    <select id="status" name="status" class="{{ $inputClasses }}">
                        @foreach (\App\Enums\Status::cases() as $statusOption)
                            <option value="{{ $statusOption->value }}" @selected(old('status', $blogPost?->status?->value ?? 'draft') === $statusOption->value)>
                                {{ $statusOption->label() }}
                            </option>
                        @endforeach
                    </select>
                    @error('status')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="published_at" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tanggal Terbit</label>
                <input type="datetime-local" id="published_at" name="published_at" value="{{ old('published_at', $blogPost?->published_at ? $blogPost->published_at->format('Y-m-d\TH:i') : '') }}"
                       class="{{ $inputClasses }}">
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
