<x-admin-layout :breadcrumbs="[['label' => 'Dashboard', 'url' => route('admin.dashboard')], ['label' => 'Beranda']]">
    <div class="max-w-3xl">
        <div class="mb-6 flex flex-wrap items-start justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">Beranda</h1>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Atur bukti sosial dan metrik yang tampil di hero homepage.
                </p>
            </div>

            <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer"
               class="inline-flex items-center gap-2 rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700">
                Lihat beranda
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                </svg>
            </a>
        </div>

        <div class="mb-6 rounded-lg border border-amber-200 bg-amber-50 p-4 dark:border-amber-900/50 dark:bg-amber-900/20">
            <p class="text-sm font-semibold text-amber-900 dark:text-amber-200">
                Klaim harus bisa dibuktikan.
            </p>
            <p class="mt-1 text-sm leading-relaxed text-amber-800 dark:text-amber-300">
                Quananta masih baru, jadi angka pembiayaan, jumlah bank mitra, tingkat persetujuan, dan
                daftar bank nonaktif secara bawaan. Aktifkan hanya yang sudah terbukti. Menonaktifkan
                hanya menyembunyikan blok dari situs publik: teks dan datanya tetap tersimpan di sini
                dan bisa diaktifkan kembali kapan saja tanpa mengetik ulang.
            </p>
        </div>

        <form method="POST" action="{{ route('admin.home-settings.update') }}">
            @csrf
            @method('PUT')

            <fieldset class="mb-6 rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
                <legend class="sr-only">Metrik hero</legend>

                <div class="mb-4">
                    <h2 class="text-base font-semibold text-gray-900 dark:text-white">Metrik hero</h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Tiga angka di bawah tombol hero. Aktifkan satu per satu hanya setelah angkanya
                        bisa dibuktikan.
                    </p>
                </div>

                <div class="space-y-3">
                    @foreach($metrics as $key => $item)
                        @php($enabled = $state[$key] ?? false)
                        <label class="flex items-start justify-between gap-4 rounded-lg border border-gray-200 p-4 hover:border-gray-300 dark:border-gray-700 dark:hover:border-gray-600">
                            <span class="min-w-0">
                                <span class="flex flex-wrap items-center gap-2">
                                    <span class="font-heading text-xl leading-none text-gray-900 dark:text-white">{{ $item['value'] }}</span>
                                    <span @class([
                                        'rounded-full px-2 py-0.5 text-xs font-medium',
                                        'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300' => $enabled,
                                        'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300' => ! $enabled,
                                    ])>
                                        {{ $enabled ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </span>
                                <span class="mt-1 block text-sm font-medium text-gray-900 dark:text-white">{{ $item['label'] }}</span>
                                <span class="mt-1 block text-xs text-gray-500 dark:text-gray-400">{{ $item['description'] }}</span>
                            </span>

                            <span class="mt-0.5 inline-flex shrink-0 items-center">
                                <input type="checkbox"
                                       name="settings[{{ $key }}]"
                                       value="1"
                                       @checked($enabled)
                                       class="peer sr-only">
                                <span class="relative h-6 w-11 rounded-full bg-gray-300 transition-colors peer-checked:bg-emerald-600 peer-focus-visible:ring-2 peer-focus-visible:ring-emerald-500 peer-focus-visible:ring-offset-2 dark:bg-gray-600 dark:peer-focus-visible:ring-offset-gray-800
                                             after:absolute after:left-0.5 after:top-0.5 after:h-5 after:w-5 after:rounded-full after:bg-white after:shadow after:transition-transform after:content-[''] peer-checked:after:translate-x-5"
                                      aria-hidden="true"></span>
                            </span>
                        </label>
                    @endforeach
                </div>
            </fieldset>

            <fieldset class="mb-6 rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
                <legend class="sr-only">Bukti sosial</legend>

                <div class="mb-4">
                    <h2 class="text-base font-semibold text-gray-900 dark:text-white">Bukti sosial</h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Strip bank mitra di bawah metrik. Satu sakelar untuk judul dan seluruh nama bank.
                    </p>
                </div>

                @php($partnersEnabled = $state[$partners['key']] ?? false)
                <label class="flex items-start justify-between gap-4 rounded-lg border border-gray-200 p-4 hover:border-gray-300 dark:border-gray-700 dark:hover:border-gray-600">
                    <span class="min-w-0">
                        <span class="flex flex-wrap items-center gap-2">
                            <span class="font-heading text-lg leading-tight text-gray-900 dark:text-white">{{ $partners['label'] }}</span>
                            <span @class([
                                'rounded-full px-2 py-0.5 text-xs font-medium',
                                'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300' => $partnersEnabled,
                                'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300' => ! $partnersEnabled,
                            ])>
                                {{ $partnersEnabled ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </span>
                        <span class="mt-2 block text-xs text-gray-500 dark:text-gray-400">
                            {{ implode(' · ', $partners['names']) }}
                        </span>
                        <span class="mt-1 block text-xs text-gray-500 dark:text-gray-400">{{ $partners['description'] }}</span>
                    </span>

                    <span class="mt-0.5 inline-flex shrink-0 items-center">
                        <input type="checkbox"
                               name="settings[{{ $partners['key'] }}]"
                               value="1"
                               @checked($partnersEnabled)
                               class="peer sr-only">
                        <span class="relative h-6 w-11 rounded-full bg-gray-300 transition-colors peer-checked:bg-emerald-600 peer-focus-visible:ring-2 peer-focus-visible:ring-emerald-500 peer-focus-visible:ring-offset-2 dark:bg-gray-600 dark:peer-focus-visible:ring-offset-gray-800
                                     after:absolute after:left-0.5 after:top-0.5 after:h-5 after:w-5 after:rounded-full after:bg-white after:shadow after:transition-transform after:content-[''] peer-checked:after:translate-x-5"
                              aria-hidden="true"></span>
                    </span>
                </label>
            </fieldset>

            <div class="flex items-center">
                <button type="submit"
                        class="rounded-lg border border-transparent bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:bg-indigo-500 dark:hover:bg-indigo-600">
                    Simpan Pengaturan
                </button>
            </div>
        </form>
    </div>
</x-admin-layout>