<x-admin-layout :breadcrumbs="[['label' => 'Dashboard', 'url' => route('admin.dashboard')], ['label' => 'Kontak']]">
    <div class="max-w-3xl">
        <div class="mb-6 flex flex-wrap items-start justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">Kontak</h1>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Teks halaman <span class="font-medium">/contact</span> selain judul, meta, dan label
                    formulir. Judul dan meta diatur di menu Halaman.
                </p>
            </div>

            <a href="{{ route('contact') }}" target="_blank" rel="noopener noreferrer"
               class="inline-flex items-center gap-2 rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700">
                Lihat halaman
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                </svg>
            </a>
        </div>

        <div class="mb-6 rounded-lg border border-blue-200 bg-blue-50 p-4 dark:border-blue-900/50 dark:bg-blue-900/20">
            <p class="text-sm font-semibold text-blue-900 dark:text-blue-200">
                Setiap teks punya versi ID dan EN.
            </p>
            <p class="mt-1 text-sm leading-relaxed text-blue-800 dark:text-blue-300">
                Kedua kolom harus diisi supaya <span class="font-medium">/en/contact</span> tidak
                menampilkan teks Indonesia. Mengosongkan satu kolom akan memakai teks bawaan yang
                tampil di sini — tidak ada slot yang menjadi kosong di situs. Email dan telepon di
                sini juga dipakai data terstruktur halaman dan footer.
            </p>
        </div>

        <form method="POST" action="{{ route('admin.contact-settings.update') }}" class="space-y-6">
            @csrf
            @method('PUT')

            <fieldset class="rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
                <legend class="sr-only">Hero</legend>
                <div class="mb-4">
                    <h2 class="text-base font-semibold text-gray-900 dark:text-white">Hero</h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Subjudul di samping H1. H1 dan meta diatur di menu Halaman → Kontak.
                    </p>
                </div>

                <x-admin.translated-field
                    name="hero_subtitle"
                    label="Subjudul hero"
                    :value="$content['hero_subtitle']"
                    :rows="3" />
            </fieldset>

            <fieldset class="rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
                <legend class="sr-only">Info kontak</legend>
                <div class="mb-4">
                    <h2 class="text-base font-semibold text-gray-900 dark:text-white">Info kontak</h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Empat baris di samping formulir. Email dan telepon juga muncul di footer,
                        data terstruktur, dan tautan <span class="font-medium">mailto:</span> /
                        <span class="font-medium">tel:</span>.
                    </p>
                </div>

                <div class="space-y-4">
                    <x-admin.translated-field
                        name="address"
                        label="Alamat"
                        :value="$content['address']" />

                    <x-admin.translated-field
                        name="email"
                        label="Email"
                        :value="$content['email']"
                        hint="Alamat email yang valid; dipakai oleh tautan dan data terstruktur." />

                    <x-admin.translated-field
                        name="phone"
                        label="Nomor telepon"
                        :value="$content['phone']"
                        hint="Tampil apa adanya; tautan telepon membuang spasi dan tanda baca." />

                    <x-admin.translated-field
                        name="hours"
                        label="Jam kerja"
                        :value="$content['hours']" />
                </div>
            </fieldset>

            <fieldset class="rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
                <legend class="sr-only">Peta</legend>
                <div class="mb-4">
                    <h2 class="text-base font-semibold text-gray-900 dark:text-white">Peta</h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Judul iframe peta. Dibacakan pembaca layar; tidak terlihat di layar.
                        Titik dan bingkai peta tetap di kode.
                    </p>
                </div>

                <x-admin.translated-field
                    name="map_title"
                    label="Judul peta"
                    :value="$content['map_title']" />
            </fieldset>

            <div class="flex items-center">
                <button type="submit"
                        class="rounded-lg border border-transparent bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:bg-indigo-500 dark:hover:bg-indigo-600">
                    Simpan Konten Kontak
                </button>
            </div>
        </form>
    </div>
</x-admin-layout>