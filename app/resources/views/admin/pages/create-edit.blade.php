<x-admin-layout>
    <x-slot:title>{{ isset($page) ? 'Edit Halaman' : 'Tambah Halaman' }}</x-slot:title>

    @php
        $locales = \App\Support\Translations::LOCALES;
        $languageNames = ['id' => 'Bahasa Indonesia', 'en' => 'English'];
        $inputClasses = 'block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white';
    @endphp

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
            {{ isset($page) ? 'Edit Halaman' : 'Tambah Halaman' }}
        </h1>
        <p class="text-gray-600 dark:text-gray-400 mt-1">
            {{ isset($page) ? 'Perbarui halaman dan konten blok' : 'Buat halaman statis baru' }}
        </p>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
            <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Formulir Halaman</h2>
        </div>

        @if (session('error'))
            <div class="px-6 py-4">
                <div class="bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800 rounded-lg p-3">
                    <p class="text-sm text-red-800 dark:text-red-200">{{ session('error') }}</p>
                </div>
            </div>
        @endif

        <form
            action="{{ isset($page) ? route('admin.pages.update', $page) : route('admin.pages.store') }}"
            method="POST"
            class="p-6 space-y-6"
        >
            @csrf
            @if (isset($page))
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label for="slug" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Slug <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="text"
                        id="slug"
                        name="slug"
                        value="{{ old('slug', $page->slug ?? '') }}"
                        required
                        class="{{ $inputClasses }}"
                    >
                    @error('slug')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Status
                    </label>
                    <select
                        id="status"
                        name="status"
                        class="{{ $inputClasses }}"
                    >
                        @foreach (\App\Enums\Status::cases() as $status)
                            <option value="{{ $status->value }}" @selected(old('status', $page->status?->value ?? 'draft') === $status->value)>
                                {{ $status->label() }}
                            </option>
                        @endforeach
                    </select>
                    @error('status')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="published_at" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Tanggal Publikasi
                    </label>
                    <input
                        type="datetime-local"
                        id="published_at"
                        name="published_at"
                        value="{{ old('published_at', isset($page) && $page->published_at ? $page->published_at->format('Y-m-d\TH:i') : '') }}"
                        class="{{ $inputClasses }}"
                    >
                    @error('published_at')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Slug, status, and the share image are shared; every other field is per language. --}}
            <div class="border-t border-gray-200 dark:border-gray-700 pt-6" x-data="{ tab: 'id' }">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h3 class="text-base font-semibold text-gray-900 dark:text-white">Konten</h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            Judul, ringkasan, isi, dan meta punya versi sendiri untuk tiap bahasa.
                        </p>
                    </div>

                    <div
                        role="tablist"
                        aria-label="Bahasa konten"
                        class="inline-flex rounded-lg border border-gray-200 bg-gray-50 p-1 dark:border-gray-600 dark:bg-gray-900/40"
                    >
                        @foreach ($locales as $locale)
                            <button
                                type="button"
                                role="tab"
                                id="tab-{{ $locale }}"
                                aria-controls="panel-{{ $locale }}"
                                @if ($locale === 'en') x-ref="tabEn" @endif
                                :aria-selected="tab === '{{ $locale }}'"
                                :tabindex="tab === '{{ $locale }}' ? 0 : -1"
                                @click="tab = '{{ $locale }}'"
                                @keydown.arrow-right.prevent="tab = 'en'; $refs.tabEn.focus()"
                                @keydown.arrow-left.prevent="tab = 'id'; $refs.tabId.focus()"
                                @if ($locale === 'id') x-ref="tabId" @endif
                                :class="tab === '{{ $locale }}'
                                    ? 'bg-white text-gray-900 shadow-sm dark:bg-gray-700 dark:text-white'
                                    : 'text-gray-600 hover:text-gray-900 dark:text-gray-300 dark:hover:text-white'"
                                class="inline-flex items-center gap-2 rounded-md px-3 py-1.5 text-sm font-medium transition focus:outline-none focus:ring-2 focus:ring-indigo-500"
                            >
                                {{ $languageNames[$locale] }}
                                <span class="rounded bg-gray-100 px-1.5 py-0.5 text-[11px] font-semibold uppercase tracking-wide text-gray-500 dark:bg-gray-800 dark:text-gray-400">
                                    {{ strtoupper($locale) }}
                                </span>
                            </button>
                        @endforeach
                    </div>
                </div>

                <p class="mt-3 text-sm text-gray-500 dark:text-gray-400">
                    Tab <span class="font-medium">EN</span> yang dikosongkan memakai versi Indonesia di
                    <span class="font-medium">/en</span>. Isi keduanya supaya tidak ada halaman yang tercampur bahasa.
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
                            <label for="{{ $locale === 'id' ? 'title' : 'title-'.$locale }}" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Judul {{ $languageNames[$locale] }} @if ($locale === 'id')<span class="text-red-500">*</span>@endif
                            </label>
                            <input
                                type="text"
                                id="{{ $locale === 'id' ? 'title' : 'title-'.$locale }}"
                                name="title[{{ $locale }}]"
                                value="{{ old('title.'.$locale, $translations['title'][$locale] ?? '') }}"
                                @if ($locale === 'id') required @endif
                                class="{{ $inputClasses }}"
                            >
                            @error('title.'.$locale)
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="excerpt-{{ $locale }}" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Ringkasan {{ $languageNames[$locale] }}
                            </label>
                            <textarea
                                id="excerpt-{{ $locale }}"
                                name="excerpt[{{ $locale }}]"
                                rows="2"
                                class="{{ $inputClasses }}"
                            >{{ old('excerpt.'.$locale, $translations['excerpt'][$locale] ?? '') }}</textarea>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                Tampil di bawah judul halaman, sebelum isi. Pada halaman legal, ringkasan ini juga menjadi pengantar di atas daftar isi.
                            </p>
                            @error('excerpt.'.$locale)
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="border-t border-gray-100 dark:border-gray-700 pt-6">
                            <h4 class="text-sm font-semibold text-gray-900 dark:text-white mb-1">
                                Konten Blok — {{ $languageNames[$locale] }}
                            </h4>
                            <p class="mb-4 text-sm text-gray-500 dark:text-gray-400">
                                Blok di tab ini hanya tampil di versi {{ strtoupper($locale) }}.
                            </p>

                            <x-admin.block-editor
                                :types="$types ?? []"
                                :initial-blocks="$blocks[$locale] ?? []"
                                :name="'content_blocks['.$locale.']'"
                            />
                        </div>

                        <div class="border-t border-gray-100 dark:border-gray-700 pt-6">
                            <details class="group">
                                <summary class="cursor-pointer text-sm font-medium text-gray-700 dark:text-gray-300 select-none">
                                    Meta &amp; SEO {{ $languageNames[$locale] }} (opsional)
                                </summary>
                                <div class="mt-4 space-y-4">
                                    <div>
                                        <label for="meta_title-{{ $locale }}" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                            Meta Title {{ strtoupper($locale) }}
                                        </label>
                                        <input
                                            type="text"
                                            id="meta_title-{{ $locale }}"
                                            name="meta_title[{{ $locale }}]"
                                            value="{{ old('meta_title.'.$locale, $translations['meta_title'][$locale] ?? '') }}"
                                            class="{{ $inputClasses }}"
                                        >
                                        @error('meta_title.'.$locale)
                                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div>
                                        <label for="meta_description-{{ $locale }}" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                            Meta Description {{ strtoupper($locale) }}
                                        </label>
                                        <textarea
                                            id="meta_description-{{ $locale }}"
                                            name="meta_description[{{ $locale }}]"
                                            rows="3"
                                            class="{{ $inputClasses }}"
                                        >{{ old('meta_description.'.$locale, $translations['meta_description'][$locale] ?? '') }}</textarea>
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

            <div class="border-t border-gray-200 dark:border-gray-700 pt-6">
                <label for="og_image" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                    OG Image URL
                </label>
                <input
                    type="url"
                    id="og_image"
                    name="og_image"
                    value="{{ old('og_image', $page->og_image ?? '') }}"
                    placeholder="/images/og/default.png"
                    class="{{ $inputClasses }}"
                >
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Gambar bagikan untuk kedua bahasa. Kosongkan untuk memakai gambar default situs.
                </p>
                @error('og_image')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-end gap-3">
                <a
                    href="{{ route('admin.pages.index') }}"
                    class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg transition"
                >Batal</a>
                <button
                    type="submit"
                    class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800"
                >
                    {{ isset($page) ? 'Perbarui' : 'Simpan' }}
                </button>
            </div>
        </form>
    </div>
</x-admin-layout>