# Score — Kontak v1

Tanggal: 10 Desember 2026
Prompt: `design/prompts/contact-v1.md` (blok A)
Artefak: `./desktop.html` (ekspor apa adanya), `./measure.mjs`, `./report.json`,
`./axe.mjs`, `./axe-report.json`, `./render-1440.png` … `./render-360.png`,
`./render-1440-error.png`, `./render-1440-toast.png`,
`./render-1440-focus.png`, `./map-frame.png`.

Breakpoint diperiksa: 1440 / 1024 / 768 / 430 / 390 / 360.
Layar yang dinilai: desktop 1440 (blok A). Nilai 1024/768/390 di bawah adalah
perilaku responsif bawaan ekspor Stitch, bukan hasil blok B; blok B belum
dijalankan.

Catatan render: satu-satunya aset luar adalah Google Fonts dan iframe
OpenStreetMap. Pada screenshot pertama peta hanya memuat satu petak karena tile
masih berdatangan; setelah 6 detik frame terisi penuh dan terbaca sebagai peta
abu-abu (lihat `map-frame.png`). Itu artefak waktu screenshot, bukan layout.
State error dan toast diuji dari markup/JS bawaan ekspor, bukan dari frame
terpisah.

## Ringkasan

Dua section sesuai inventory §12: `page-hero` dan `contact-form` (rail info
membawa `data-section="contact-info"`, peta `data-section="map"`). Formulir
memuat enam field + select + tombol, urutan dan namanya tetap; tidak ada field
baru, tidak ada consent checkbox. Tidak ada CTA band penutup. Satu H1, tanpa H2
tambahan; rail adalah `dl` dengan `dt`/`dd`; peta adalah iframe berjudul.

| Pemeriksaan | Hasil |
|---|---|
| Section | 2/2 terlihat, urutan benar; state ada di dalam form |
| Copy antarmuka | 100%; H1, subjudul, enam label, placeholder, tombol, empat baris info |
| Satu H1 | ya, "Kontak Kami", 1 baris sampai 360 |
| Hero | masthead 7/5, H1 kiri, subjudul kanan rata bawah, hairline 48 px |
| Form | 677 px (7 kolom), 6 field + select, input garis bawah 48 px, textarea berbingkai |
| Rail | 373 px (4 kolom), 4 baris definisi, peta 4:3 grayscale |
| State | error summary + 3 field error, toast 360×66, spinner di markup |
| Overflow | tidak ada di 1440–360 (`scrollWidth` = viewport) |

## Pengukuran

| Metrik | Target | 1440 | 1024 | 768 | 390 |
|---|---|---|---|---|---|
| H1 | 64 / 48 / 40 / 36 | 64 px, 1 baris (677) | 48, 1 (556) | 40, 1 (407) | 36, 1 (342) |
| Subjudul hero | 20 px, ≤46ch | 20, 2 baris (373) | 20, 3 (304) | 20, 4 (219) | 20, 3 (342) |
| Hero | 88 + 72 | 278 px | 278 | 383 | 332 |
| Form | 7 kolom | 677 px | 976 (tumpuk) | 720 | 342 |
| Rail | 4 kolom | 373 px | 976 (tumpuk) | 720 | 342 |
| Field | tinggi 48 | 48 ×5 + select 48 | 48 | 48 | 48 |
| Textarea | min 160 | 677×162 | 976×162 | 720×162 | 342×162 |
| Tombol | 48 px | 136×48 | 136×48 | 136×48 | 136×48 |
| Peta | 4:3, 373 | 373×280 | 976×732 | 720×540 | 342×257 |
| Error summary | 20 pad, 2 px kiri | 149 px tinggi | — | — | — |
| Toast | 360, 24 tepi | 360×66, 24/24 | — | — | — |
| Tinggi dokumen | — | 1.871 | 3.246 | 3.485 | 3.415 |

Jarak vertikal di 1440: hero 88 + teks + 48 + garis + 72; form 88 masuk,
label→input 8, antar baris 32, textarea→tombol 32, keluar 112; rail
label→nilai 6, tiap baris 20 atas/bawah, baris→peta 40. Grid 12 kolom dengan
gutter 32. Kolom 8 sengaja kosong: form berhenti di 7 kolom dan rail mulai di
kolom 9, sehingga jarak visual form→rail 134 px.

## Responsif

- 1440/1280: form 677 + rail 373, tidak ada baris yatim, section berakhir di
  bawah peta (112 px padding).
- 1024: ekspor menumpuk form dan rail selebar 976 px; baris info dan peta
  (976×732) menjadi terlalu lebar untuk tablet. Port memakai aturan tablet:
  tumpuk, form selebar kontainer, rail dibatasi 560 px, peta maksimal
  560×420. Ini keputusan mekanis dari grid yang sama, dicatat di kontrak port.
- 768: sama; rail 720 px dan peta 720×540 masih terlalu besar, terkena aturan
  560 px yang sama.
- 390/360: ekspor memakai padding 24 px (bukan 20), subjudul tetap 20 px
  (bukan 17), tombol tetap 136×48 (bukan full width), dan header memecah nav
  menjadi tiga baris tanpa tombol menu. Semua ini diperbaiki di blok B; angka
  390 di tabel adalah kondisi ekspor, bukan hasil B.
- Tidak ada overflow horizontal di semua lebar.

## Aksesibilitas

- axe-core penuh di 1440/1024/768/390/360: **0 violations**.
- Satu H1; rail memakai `dl`; label field memakai `for` + `id`; field wajib
  memakai `required` + teks sr-only; error memakai `aria-describedby` dan
  `aria-invalid` (di markup state); ringkasan error `role="alert"`; toast
  `role="status"`.
- Kontras: label `#5B6472` di putih 6,0:1; error `#9B2C2C` di `#FCF6F5` 6,4:1;
  gold-text `#7A6608` di putih 5,7:1; nilai rail 15,7:1; subjudul hero di ink
  14,3:1.
- Tab walk 40 stop: 33 stop bersih; 7 stop adalah iframe peta yang bisa
  difokuskan tetapi belum punya indikator fokus. Port menambahkan outline
  2 px `gold-text` offset 2 px pada iframe.
- Fokus field di ekspor berupa kotak emas penuh; port memakai kontrak prompt:
  garis bawah 2 px + outline 2 px offset 2 px, supaya bahasa visual tetap
  garis, bukan kotak.

## Temuan

| # | Temuan | Dampak | Tindakan |
|---|---|---|---|
| 1 | Form 677 px, bukan 778 px seperti angka di prompt | Geometri | Angka 778 adalah salah hitung (8 kolom); 7 kolom = 677. Mock konsisten dengan grid. Prompt dikoreksi, bukan layar |
| 2 | Kolom 8 kosong → jarak form ke rail 134 px | Hierarki | Diterima: memberi napas antara form dan rail, dan menjaga field tetap 322 px. Kontrak menulis 1–7 / 9–12 |
| 3 | Di 1024/768 rail dan peta melebar 976/720 px | Responsif | Port: tumpuk, rail max 560, peta max 560×420 |
| 4 | Ekspor 390 memakai padding 24, subjudul 20, tombol 136, header nav pecah | Responsif | Blok B: 20 px, subjudul 17, tombol full width, header mobile dengan menu |
| 5 | Fokus field menjadi kotak emas penuh | State | Port memakai garis bawah 2 px + outline 2 px sesuai kontrak; tidak perlu round baru |
| 6 | Iframe peta bisa difokuskan tanpa indikator | Aksesibilitas | Port: outline 2 px `gold-text` offset 2 px pada iframe |
| 7 | Peta tampak kosong pada screenshot pertama (tile belum lengkap) | Persepsi | Artefak render; pada 6 detik peta penuh. Port tetap `loading="lazy"` dan memberi latar `ivory-deep` pada frame |

Tidak ada temuan yang membatalkan struktur, copy, atau kontrak visual. Dua
temuan responsif (3 dan 4) diselesaikan di port/blok B, bukan dengan mengulang
layar desktop.

## Skor

| Dimensi | Bobot | Nilai | Kontribusi | Catatan |
|---|---|---|---|---|
| Struktur | 20% | 5,0 | 1,00 | 2 section, semua slot, 6 field + select, rail `dl`, peta berjudul, state lengkap |
| Daya tarik | 25% | 4,5 | 1,13 | Form bergaris terasa tenang; rail + peta mengimbangi kolom kiri; ruang kosong di bawah tombol masih wajar |
| Hierarki | 15% | 4,5 | 0,68 | H1 → form → rail; tanpa H2 tambahan, sehingga halaman datar tetapi tidak membingungkan |
| Brand | 15% | 5,0 | 0,75 | Token tepat, tanpa kartu/shadow, emas hanya di fokus, CTA chrome tetap ink |
| Responsif | 10% | 4,0 | 0,40 | 0 overflow; tablet melebar dan mobile belum blok B |
| Aksesibilitas | 10% | 4,5 | 0,45 | axe 0 di lima lebar; iframe belum punya indikator fokus |
| Porting | 5% | 5,0 | 0,25 | CSS polos, token `:root`, `data-section`, markup semantik, state di HTML |
| **Total** | 100% | | **4,65 / 5** | | |

**Lolos ambang 4,5.** Rekomendasi: jalankan blok B untuk mobile, lalu port
dengan tiga perbaikan mekanis di atas. Blok C tidak perlu dijalankan: state
error, sukses, dan spinner sudah ada di HTML A dan sudah diuji; yang tersisa
hanya penyempurnaan fokus field di port.

Keputusan implementasi yang dibawa ke port:

- **Hero 7/5** dengan kelas yang sama seperti `about.blade.php` dan
  `team.blade.php`. H1 dari `pages.title` (seed slug `contact`), fallback
  `site.contact.title`; subjudul dari layar admin Kontak.
- **Form tidak berubah perilaku**: action `localized_route('contact.store')`,
  `@csrf`, honeypot, validasi server, Turnstile kondisional. Nama field mock
  (`nama`, `telepon`, `perusahaan`, `layanan`, `pesan`) dipetakan ke nama
  Laravel (`name`, `phone`, `company`, `service_interest`, `message`).
- **State mengirim** ditambahkan dengan Alpine: tombol disable, teks
  "Mengirim...", spinner 16 px; tidak ada perubahan layout.
- **Tablet**: di ≤1024 form dan rail ditumpuk; rail `max-width: 560px`; peta
  `max-width: 560px`, rasio 4:3. Di ≥1025 kembali 7/4 kolom.
- **CMS**: H1/meta lewat `pages`; subjudul, alamat, email, telepon, jam kerja,
  dan judul peta lewat `/admin/contact-settings` (pola `AboutSettings`, JSON
  `{id, en}`, fallback `lang/site.php`, simpan → `ContentCache::bump()`).
  Email/telepon yang sama dipakai JSON-LD `ContactPage`.
- **Consent checkbox** tetap ditunda sampai halaman Kebijakan Privasi berisi
  teks nyata; dicatat sebagai pekerjaan terbuka.
- **Peta**: iframe OSM `loading="lazy"`, filter grayscale, latar frame
  `ivory-deep`, outline fokus 2 px `gold-text`. Tidak ada static map atau API
  key baru.
- **Perf**: tanpa gambar; iframe di bawah fold. Budget default 95 / 2500 ms /
  250 kB dipertahankan. Bila iframe menembus LCP, tunda iframe sampai
  interaksi sebelum meminta override.
- **Aksesibilitas**: axe 0 dan Tab walk 0 tanpa indikator di 1440–360 setelah
  outline iframe ditambahkan.