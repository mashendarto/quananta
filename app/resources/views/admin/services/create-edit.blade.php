<x-admin-layout>
    <x-slot:title>{{ $service ? 'Edit Layanan' : 'Tambah Layanan' }}</x-slot:title>

    @php
        $locales = \App\Support\Translations::LOCALES;
        $languageNames = ['id' => 'Bahasa Indonesia', 'en' => 'English'];
        $inputClasses = 'block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white';
        $titles = $service?->getTranslations('title') ?? [];
        $shortDescriptions = $service?->getTranslations('short_description') ?? [];
        $metaTitles = $service?->getTranslations('meta_title') ?? [];
        $metaDescriptions = $service?->getTranslations('meta_description') ?? [];
    @endphp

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
                    <label for="slug" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Slug <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="slug" name="slug" value="{{ old('slug', $service?->slug ?? '') }}" required
                           class="{{ $inputClasses }}">
                    @error('slug')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="icon" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Icon</label>
                    <input type="text" id="icon" name="icon" value="{{ old('icon', $service?->icon ?? '') }}"
                           class="{{ $inputClasses }}"
                           placeholder="heroicons-o-bookmark">
                    @error('icon')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status</label>
                    <select id="status" name="status" class="{{ $inputClasses }}">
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
                           class="{{ $inputClasses }}">
                    @error('published_at')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Everything inside this block has its own copy per language. --}}
            <div class="border-t border-gray-200 dark:border-gray-700 pt-6" x-data="{ tab: 'id' }">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h3 class="text-base font-semibold text-gray-900 dark:text-white">Konten</h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            Judul, ringkasan, isi halaman, dan meta punya versi sendiri untuk tiap bahasa.
                        </p>
                    </div>

                    <x-admin.locale-tabs label="Bahasa konten layanan" />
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
                            <label for="title-{{ $locale }}" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Judul {{ $languageNames[$locale] }} @if ($locale === 'id')<span class="text-red-500">*</span>@endif
                            </label>
                            <input type="text" id="title-{{ $locale }}" name="title[{{ $locale }}]"
                                   value="{{ old('title.'.$locale, $titles[$locale] ?? '') }}"
                                   @if ($locale === 'id') required @endif
                                   class="{{ $inputClasses }}">
                            @error('title.'.$locale)
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="short_description-{{ $locale }}" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Ringkasan {{ $languageNames[$locale] }}
                            </label>
                            <textarea id="short_description-{{ $locale }}" name="short_description[{{ $locale }}]" rows="3"
                                      class="{{ $inputClasses }}"
                                      placeholder="Satu kalimat yang muncul di hero halaman detail dan di daftar layanan">{{ old('short_description.'.$locale, $shortDescriptions[$locale] ?? '') }}</textarea>
                            @error('short_description.'.$locale)
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="border-t border-gray-100 dark:border-gray-700 pt-6">
                            <h4 class="text-sm font-semibold text-gray-900 dark:text-white mb-1">
                                Isi Halaman Detail — {{ $languageNames[$locale] }}
                            </h4>
                            <p class="mb-4 text-sm text-gray-500 dark:text-gray-400">
                                Blok di tab ini hanya tampil di versi {{ strtoupper($locale) }}.
                            </p>
                            <x-admin.block-editor
                                :types="$types ?? []"
                                :initial-blocks="$blocks[$locale] ?? []"
                                :name="'content_blocks['.$locale.']'"
                                :preview-url="route('admin.services.preview')"
                            />
                        </div>

                        <div class="border-t border-gray-100 dark:border-gray-700 pt-6">
                            <details class="group">
                                <summary class="cursor-pointer text-sm font-medium text-gray-700 dark:text-gray-300 select-none">
                                    Meta &amp; SEO {{ strtoupper($locale) }} (opsional)
                                </summary>
                                <div class="mt-4 space-y-4">
                                    <div>
                                        <label for="meta_title-{{ $locale }}" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Meta Title {{ strtoupper($locale) }}</label>
                                        <input type="text" id="meta_title-{{ $locale }}" name="meta_title[{{ $locale }}]" maxlength="255"
                                               value="{{ old('meta_title.'.$locale, $metaTitles[$locale] ?? '') }}"
                                               class="{{ $inputClasses }}">
                                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Kosongkan untuk memakai judul layanan.</p>
                                        @error('meta_title.'.$locale)
                                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label for="meta_description-{{ $locale }}" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Meta Description {{ strtoupper($locale) }}</label>
                                        <textarea id="meta_description-{{ $locale }}" name="meta_description[{{ $locale }}]" rows="3"
                                                  class="{{ $inputClasses }}">{{ old('meta_description.'.$locale, $metaDescriptions[$locale] ?? '') }}</textarea>
                                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Kosongkan untuk memakai ringkasan layanan.</p>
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
