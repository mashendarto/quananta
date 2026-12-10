<x-admin-layout :breadcrumbs="[['label' => 'Dashboard', 'url' => route('admin.dashboard')], ['label' => 'Tentang']]">
    <div class="max-w-3xl">
        <div class="mb-6 flex flex-wrap items-start justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">Tentang</h1>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Semua teks halaman <span class="font-medium">/about</span> yang tidak dikelola di
                    Halaman atau Tim. Judul, meta, dan anggota tim punya layarnya sendiri.
                </p>
            </div>

            <a href="{{ route('about') }}" target="_blank" rel="noopener noreferrer"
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
                Kedua kolom harus diisi supaya <span class="font-medium">/en/about</span> tidak
                menampilkan teks Indonesia. Mengosongkan satu kolom akan memakai teks bawaan
                (terlihat sebagai placeholder) — tidak ada slot yang menjadi kosong di situs.
            </p>
        </div>

        <form method="POST" action="{{ route('admin.about-settings.update') }}" class="space-y-6">
            @csrf
            @method('PUT')

            <fieldset class="rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
                <legend class="sr-only">Hero</legend>
                <div class="mb-4">
                    <h2 class="text-base font-semibold text-gray-900 dark:text-white">Hero</h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Subjudul di samping H1. H1 dan meta diatur di menu Halaman → Tentang.
                    </p>
                </div>

                <x-admin.translated-field
                    name="hero_subtitle"
                    label="Subjudul hero"
                    :value="$content['hero_subtitle']"
                    :rows="3" />
            </fieldset>

            <fieldset class="rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
                <legend class="sr-only">Cerita Kami</legend>
                <div class="mb-4">
                    <h2 class="text-base font-semibold text-gray-900 dark:text-white">Cerita Kami</h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Tiga paragraf. Paragraf pertama tampil sebagai lead yang lebih besar.
                    </p>
                </div>

                <div class="space-y-4">
                    @foreach($content['story'] as $index => $paragraph)
                        <x-admin.translated-field
                            :name="'story['.$index.']'"
                            :label="'Paragraf '.($index + 1).($index === 0 ? ' (lead)' : '')"
                            :value="$paragraph"
                            :rows="5" />
                    @endforeach
                </div>
            </fieldset>

            <fieldset class="rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
                <legend class="sr-only">Visi &amp; Misi</legend>
                <div class="mb-4">
                    <h2 class="text-base font-semibold text-gray-900 dark:text-white">Visi &amp; Misi</h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Satu pernyataan di kolom kanan, di bawah garis tipis.
                    </p>
                </div>

                <x-admin.translated-field
                    name="vision"
                    label="Pernyataan visi"
                    :value="$content['vision']"
                    :rows="3" />
            </fieldset>

            <fieldset class="rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
                <legend class="sr-only">Nilai Kami</legend>
                <div class="mb-4">
                    <h2 class="text-base font-semibold text-gray-900 dark:text-white">Nilai Kami</h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Tepat dua nilai, ditampilkan sebagai baris bernomor 01 dan 02.
                    </p>
                </div>

                <div class="space-y-6">
                    @foreach($content['values'] as $index => $value)
                        <div class="space-y-4 rounded-lg border border-gray-100 p-4 dark:border-gray-700">
                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-400 dark:text-gray-500">
                                Nilai {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                            </p>

                            <x-admin.translated-field
                                :name="'values['.$index.'][title]'"
                                label="Judul"
                                :value="$value['title']" />

                            <x-admin.translated-field
                                :name="'values['.$index.'][desc]'"
                                label="Deskripsi"
                                :value="$value['desc']"
                                :rows="3" />
                        </div>
                    @endforeach
                </div>
            </fieldset>

            <fieldset class="rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
                <legend class="sr-only">Tim Kami</legend>
                <div class="mb-4">
                    <h2 class="text-base font-semibold text-gray-900 dark:text-white">Tim Kami</h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Pengantar di atas empat plat monogram. Nama dan jabatan diatur di menu
                        <a href="{{ route('admin.team-members.index') }}" class="font-medium text-indigo-600 hover:underline dark:text-indigo-400">Tim</a>.
                    </p>
                </div>

                <x-admin.translated-field
                    name="team_intro"
                    label="Pengantar"
                    :value="$content['team_intro']"
                    :rows="3" />
            </fieldset>

            <fieldset class="rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
                <legend class="sr-only">Mitra</legend>
                <div class="mb-4">
                    <h2 class="text-base font-semibold text-gray-900 dark:text-white">Mitra</h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Judul strip, subjudul, dan lima nama bank. Nama dirender sebagai teks
                        kapital, bukan logo.
                    </p>
                </div>

                <div class="space-y-4">
                    <x-admin.translated-field
                        name="partners_title"
                        label="Judul strip"
                        :value="$content['partners_title']" />

                    <x-admin.translated-field
                        name="partners_subtitle"
                        label="Subjudul"
                        :value="$content['partners_subtitle']"
                        :rows="2" />
                </div>

                <div class="mt-6 space-y-4">
                    @foreach($content['partner_names'] as $index => $name)
                        <x-admin.translated-field
                            :name="'partner_names['.$index.']'"
                            :label="'Nama bank '.($index + 1)"
                            :value="$name" />
                    @endforeach
                </div>
            </fieldset>

            <div class="flex items-center">
                <button type="submit"
                        class="rounded-lg border border-transparent bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:bg-indigo-500 dark:hover:bg-indigo-600">
                    Simpan Konten Tentang
                </button>
            </div>
        </form>
    </div>
</x-admin-layout>