{{--
    One dialog for every image field on the page.

    Mounted in the admin layout so a field only has to dispatch
    `media-picker:open` with an `apply` callback; see media-picker.js.
--}}
<div
    x-data="mediaPicker"
    data-picker-url="{{ route('admin.media-library.picker') }}"
    data-upload-url="{{ route('admin.media-library.store') }}"
    @media-picker:open.window="openPicker($event.detail)"
    x-cloak
>
    <div
        x-show="open"
        x-trap.noscroll="open"
        @keydown.escape.window="close()"
        class="fixed inset-0 z-[70] flex items-center justify-center p-4 sm:p-6"
        role="dialog"
        aria-modal="true"
        aria-labelledby="media-picker-title"
    >
        <div class="absolute inset-0 bg-gray-900/60" @click="close()" aria-hidden="true"></div>

        <div class="relative flex max-h-[90vh] w-full max-w-4xl flex-col overflow-hidden rounded-xl bg-white shadow-2xl dark:bg-gray-800">
            <div class="flex flex-wrap items-center gap-3 border-b border-gray-200 px-5 py-4 dark:border-gray-700">
                <div class="min-w-0 flex-1">
                    <h2 id="media-picker-title" class="text-lg font-semibold text-gray-900 dark:text-white">Pustaka Media</h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Pilih gambar yang sudah ada, atau unggah yang baru.</p>
                </div>

                <label class="sr-only" for="media-picker-search">Cari gambar</label>
                <input
                    type="search"
                    id="media-picker-search"
                    x-ref="search"
                    x-model="query"
                    @input="search()"
                    placeholder="Cari nama atau teks alternatif…"
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white sm:w-64"
                >

                <button
                    type="button"
                    @click="close()"
                    class="rounded-lg p-2 text-gray-400 hover:bg-gray-100 hover:text-gray-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:hover:bg-gray-700 dark:hover:text-gray-200"
                    aria-label="Tutup pemilih media"
                >
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="flex-1 overflow-y-auto p-5">
                <p x-show="error" x-cloak class="mb-4 rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-700 dark:border-red-800 dark:bg-red-900/30 dark:text-red-200" x-text="error"></p>

                <p x-show="loading" x-cloak class="py-10 text-center text-sm text-gray-500 dark:text-gray-400">Memuat gambar…</p>

                <div x-show="! loading && items.length === 0" x-cloak class="py-12 text-center">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Belum ada gambar yang cocok.</p>
                    <p class="mt-1 text-sm text-gray-400 dark:text-gray-500">Unggah gambar lewat tombol di bawah.</p>
                </div>

                <ul role="list" class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4" x-show="! loading && items.length > 0">
                    <template x-for="item in items" :key="item.id">
                        <li>
                            <button
                                type="button"
                                @click="choose(item)"
                                class="group block w-full overflow-hidden rounded-lg border border-gray-200 text-left transition hover:border-indigo-400 hover:ring-2 hover:ring-indigo-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:border-gray-700 dark:hover:border-indigo-500 dark:hover:ring-indigo-900"
                            >
                                <img :src="item.thumb" :alt="item.alt" loading="lazy"
                                     class="aspect-[4/3] w-full bg-gray-100 object-cover dark:bg-gray-900">
                                <span class="block truncate px-2 py-1.5 text-xs font-medium text-gray-700 dark:text-gray-300" x-text="item.name"></span>
                            </button>
                        </li>
                    </template>
                </ul>
            </div>

            <div class="flex flex-wrap items-center gap-3 border-t border-gray-200 bg-gray-50 px-5 py-4 dark:border-gray-700 dark:bg-gray-900/40">
                <label class="inline-flex cursor-pointer items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700 focus-within:ring-2 focus-within:ring-indigo-500 focus-within:ring-offset-2 dark:bg-indigo-500 dark:hover:bg-indigo-600">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    <span x-text="uploading ? 'Mengunggah…' : 'Unggah gambar baru'"></span>
                    <input type="file" class="sr-only" accept="image/jpeg,image/png,image/webp"
                           :disabled="uploading" @change="upload($event)">
                </label>

                <p class="text-xs text-gray-500 dark:text-gray-400">JPEG, PNG, atau WebP. Maksimal 5 MB.</p>

                <button type="button" @click="close()"
                        class="ml-auto rounded-lg border border-gray-300 px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700">
                    Batal
                </button>
            </div>
        </div>
    </div>
</div>