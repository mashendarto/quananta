<x-admin-layout :breadcrumbs="[['label' => 'Dashboard', 'url' => route('admin.dashboard')], ['label' => 'Menu Utama']]">
    <div class="max-w-4xl"
         x-data="mainMenuEditor(
             {{ Js::from($items) }},
             {{ Js::from($rootGroups) }},
             {{ Js::from($childGroups) }},
             {{ Js::from(['maxItems' => $maxItems, 'maxChildren' => $maxChildren]) }}
         )"
         x-effect="syncPayload()">

        <div class="mb-6 flex flex-wrap items-start justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">Menu Utama</h1>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Atur item di header desktop dan dialog menu mobile. Keduanya membaca satu struktur yang sama.
                </p>
            </div>

            <a href="{{ localized_route('home') }}" target="_blank" rel="noopener noreferrer"
               class="inline-flex items-center gap-2 rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700">
                Lihat situs
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                </svg>
            </a>
        </div>

        @if (session('success'))
            <div class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800 dark:border-green-800 dark:bg-green-900/30 dark:text-green-200"
                 role="status">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 dark:border-red-800 dark:bg-red-900/30"
                 role="alert">
                <p class="text-sm font-semibold text-red-800 dark:text-red-200">Menu belum tersimpan:</p>
                <ul class="mt-2 list-inside list-disc text-sm text-red-700 dark:text-red-300">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="mb-6 rounded-lg border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-800 dark:border-blue-800 dark:bg-blue-900/30 dark:text-blue-200">
            <p class="font-medium">{{ $isCustom ? 'Menu kustom aktif' : 'Memakai menu bawaan' }}</p>
            <p class="mt-1">
                @if ($isCustom)
                    Perubahan disimpan di sini dan langsung menggantikan menu bawaan di situs.
                @else
                    Situs sedang memakai menu bawaan. Menyimpan perubahan akan mengaktifkan menu kustom.
                @endif
            </p>
            @if ($isCustom)
                <form method="POST" action="{{ route('admin.main-menu.reset') }}" class="mt-3"
                      x-data
                      @submit="if (! confirm('Kembalikan menu ke bawaan? Menu kustom saat ini akan dihapus.')) { $event.preventDefault(); }">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="inline-flex items-center gap-2 rounded-lg border border-blue-300 px-3 py-1.5 text-sm font-medium text-blue-800 hover:bg-blue-100 dark:border-blue-700 dark:text-blue-200 dark:hover:bg-blue-900/50">
                        Kembalikan menu bawaan
                    </button>
                </form>
            @endif
        </div>

        <form method="POST" action="{{ route('admin.main-menu.update') }}">
            @csrf
            @method('PUT')

            <input type="hidden" name="menu" x-ref="json" value="{{ json_encode($items) }}">

            <div class="space-y-3">
                <template x-for="(item, index) in items" :key="item.id">
                    <div class="rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
                        <div class="flex flex-wrap items-center gap-2 border-b border-gray-100 px-4 py-3 dark:border-gray-700">
                            <span class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-gray-100 text-xs font-semibold text-gray-600 dark:bg-gray-700 dark:text-gray-300"
                                  x-text="index + 1"></span>

                            <button type="button"
                                    class="flex-1 text-left text-sm font-semibold text-gray-900 dark:text-white"
                                    @click="toggle(item.id)"
                                    :aria-expanded="isOpen(item.id) ? 'true' : 'false'">
                                <span x-text="item.label.id || '(tanpa label)'"></span>
                                <span class="ml-2 text-xs font-normal text-gray-400"
                                      x-text="item.link === 'services' ? 'daftar layanan otomatis' : ''"></span>
                            </button>

                            <div class="flex items-center gap-1">
                                <button type="button" @click="moveUp(index)" :disabled="index === 0"
                                        class="rounded p-1.5 text-gray-500 hover:bg-gray-100 disabled:opacity-30 dark:hover:bg-gray-700"
                                        aria-label="Naikkan item">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
                                    </svg>
                                </button>
                                <button type="button" @click="moveDown(index)" :disabled="index === items.length - 1"
                                        class="rounded p-1.5 text-gray-500 hover:bg-gray-100 disabled:opacity-30 dark:hover:bg-gray-700"
                                        aria-label="Turunkan item">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>
                                <button type="button" @click="removeItem(index)"
                                        class="rounded p-1.5 text-red-500 hover:bg-red-50 dark:hover:bg-red-900/30"
                                        aria-label="Hapus item">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <div class="space-y-4 px-4 py-4" x-show="isOpen(item.id)" x-cloak>
                            <div class="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">
                                        Label (Indonesia)
                                    </label>
                                    <input type="text" x-model="item.label.id" maxlength="40"
                                           class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
                                </div>
                                <div>
                                    <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">
                                        Label (Inggris)
                                    </label>
                                    <input type="text" x-model="item.label.en" maxlength="40" placeholder="Kosongkan untuk memakai label Indonesia"
                                           class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
                                </div>
                            </div>

                            <div>
                                <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">
                                    Tujuan tautan
                                </label>
                                <select x-model="item.link"
                                        class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
                                    <template x-for="group in itemLinkGroups()" :key="group.label">
                                        <optgroup :label="group.label">
                                            <template x-for="option in group.options" :key="option.value">
                                                <option :value="option.value" x-text="option.label"></option>
                                            </template>
                                        </optgroup>
                                    </template>
                                </select>
                            </div>

                            <div x-show="isCustomUrl(item)" x-cloak>
                                <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">
                                    URL
                                </label>
                                <input type="text" x-model="item.custom_url" placeholder="https://contoh.com atau /halaman"
                                       class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
                                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                    Harus diawali http(s)://, /, mailto:, atau tel:.
                                </p>
                            </div>

                            <div class="rounded-lg border border-gray-200 bg-gray-50 p-3 dark:border-gray-700 dark:bg-gray-900/40">
                                <div class="mb-2 flex items-center justify-between">
                                    <h3 class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">
                                        Sub-menu
                                    </h3>
                                    <button type="button" @click="addChild(item)"
                                            :disabled="! canAddChild(item)"
                                            class="inline-flex items-center gap-1 rounded-md border border-gray-300 bg-white px-2.5 py-1 text-xs font-medium text-gray-700 hover:bg-gray-100 disabled:opacity-40 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700">
                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                        </svg>
                                        Tambah sub-menu
                                    </button>
                                </div>

                                <p x-show="isAutoServices(item)" x-cloak class="text-xs text-gray-500 dark:text-gray-400">
                                    Item ini otomatis menampilkan daftar layanan yang terbit. Sub-menu manual tidak dipakai.
                                </p>

                                <div class="space-y-2" x-show="! isAutoServices(item)">
                                    <template x-for="(child, childIndex) in (item.children ?? [])" :key="child.id">
                                        <div class="rounded-lg border border-gray-200 bg-white p-3 dark:border-gray-700 dark:bg-gray-800">
                                            <div class="grid gap-2 sm:grid-cols-2">
                                                <input type="text" x-model="child.label.id" maxlength="40" placeholder="Label Indonesia"
                                                       class="rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
                                                <input type="text" x-model="child.label.en" maxlength="40" placeholder="Label Inggris (opsional)"
                                                       class="rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
                                            </div>
                                            <div class="mt-2 flex items-start gap-2">
                                                <select x-model="child.link"
                                                        class="flex-1 rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
                                                    <template x-for="group in childLinkGroups()" :key="group.label">
                                                        <optgroup :label="group.label">
                                                            <template x-for="option in group.options" :key="option.value">
                                                                <option :value="option.value" x-text="option.label"></option>
                                                            </template>
                                                        </optgroup>
                                                    </template>
                                                </select>
                                                <button type="button" @click="moveChild(item, childIndex, childIndex - 1)"
                                                        :disabled="childIndex === 0"
                                                        class="rounded p-1.5 text-gray-500 hover:bg-gray-100 disabled:opacity-30 dark:hover:bg-gray-700"
                                                        aria-label="Naikkan sub-menu">
                                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
                                                    </svg>
                                                </button>
                                                <button type="button" @click="moveChild(item, childIndex, childIndex + 1)"
                                                        :disabled="childIndex === (item.children ?? []).length - 1"
                                                        class="rounded p-1.5 text-gray-500 hover:bg-gray-100 disabled:opacity-30 dark:hover:bg-gray-700"
                                                        aria-label="Turunkan sub-menu">
                                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                                    </svg>
                                                </button>
                                                <button type="button" @click="removeChild(item, childIndex)"
                                                        class="rounded p-1.5 text-red-500 hover:bg-red-50 dark:hover:bg-red-900/30"
                                                        aria-label="Hapus sub-menu">
                                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                    </svg>
                                                </button>
                                            </div>
                                            <div class="mt-2" x-show="child.link === 'url'" x-cloak>
                                                <input type="text" x-model="child.custom_url" placeholder="https://contoh.com atau /halaman"
                                                       class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
                                            </div>
                                            <label class="mt-2 flex items-center gap-2 text-xs text-gray-600 dark:text-gray-300">
                                                <input type="checkbox" x-model="child.emphasis"
                                                       class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900">
                                                <span>Tampilkan sebagai judul grup (tebal + garis pemisah)</span>
                                            </label>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <div class="mt-4">
                <button type="button" @click="addItem()" :disabled="! canAddItem"
                        class="inline-flex items-center gap-2 rounded-lg border-2 border-dashed border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-600 hover:border-indigo-400 hover:text-indigo-600 disabled:opacity-40 dark:border-gray-600 dark:text-gray-300 dark:hover:border-indigo-500 dark:hover:text-indigo-300">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah item menu
                </button>
            </div>

            <div class="mt-8 flex items-center justify-end gap-3 border-t border-gray-200 py-4 dark:border-gray-700">
                <a href="{{ route('admin.dashboard') }}"
                   class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700">
                    Batal
                </a>
                <button type="submit"
                        class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                    Simpan menu
                </button>
            </div>
        </form>
    </div>
</x-admin-layout>
