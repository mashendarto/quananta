# 00 — Inventaris Section per Template

Sumber: view Laravel di `/Users/mashendarto/WebApp/Quananta/app/resources/views/`
(bukan tebakan). Setiap section diberi **ID stabil** yang harus dipakai Stitch
sebagai `data-section="<id>"`.

Aturan keras:

- Section bertanda **WAJIB** tidak boleh dihapus, digabung, atau diubah urutannya.
- Section **KONDISIONAL** hanya tampil bila ada data; Stitch tetap harus mendesain
  contohnya (dengan data contoh) supaya komponennya siap.
- Jangan menambah section baru. Usulan section baru dicatat terpisah, tidak
  langsung dieksekusi.
- Satu prompt = satu template. Chrome (header/footer) tidak digambar ulang di
  prompt halaman; ia ditempel sebagai referensi "identik, jangan didesain ulang".

## 1. Daftar template family

| # | Family | Route | View | Prompt |
|---|---|---|---|---|
| C | Chrome (header, nav, footer, language switcher) | semua | `partials/header`, `partials/footer`, `partials/navigation`, `components/public/language-switcher` | `chrome-v1` |
| 1 | Home | `/` | `public/home.blade.php` | `home-v1` |
| 2 | Listing — Layanan | `/services` | `public/services.blade.php` | `listing-services-v1` |
| 3 | Listing — Studi Kasus | `/case-studies` | `public/case-studies.blade.php` | `listing-cases-v1` |
| 4 | Listing — Wawasan (blog) | `/blog` | `public/blog.blade.php` | `listing-insights-v1` |
| 5 | Arsip taksonomi | `/blog/kategori/{category}`, `/blog/tag/{tag}` | `public/blog/archive.blade.php` | `archive-v1` |
| 6 | Detail — Layanan | `/service/{slug}` | `public/services/show.blade.php` | `detail-service-v1` |
| 7 | Detail — Studi Kasus | `/case-studies/{slug}` | `public/case-studies/show.blade.php` | `detail-case-v1` |
| 8 | Detail — Artikel | `/blog/{slug}` | `public/blog/show.blade.php` | `detail-post-v1` |
| 9 | Tim | `/team` | `public/team.blade.php` | `team-v1` |
| 10 | Tentang | `/about` | `public/about.blade.php` | `about-v1` |
| 11 | Kontak | `/contact` (GET + POST) | `public/contact.blade.php` | `contact-v1` |
| 12 | Halaman generik / legal | `/{slug}` → `public/page.blade.php` | `public/page.blade.php` | `page-v1` + `legal-v1` |

Di luar scope desain: `sitemap.blade.php`, `blog/rss.blade.php`, `robots`,
halaman error (ditangani terpisah setelah 12 template selesai).

Catatan route: halaman legal **tidak butuh route baru**. `Route::get('/{slug}')`
sudah menangkap `/privacy` dan `/terms` sebagai halaman CMS. Yang perlu ditambah
adalah view/template `legal` dan entri CMS-nya.

---

## 2. Home — `/`

Tujuh section, urutan tetap (ditambah header dan footer). Tinggi halaman saat ini
5.862 px @1440.

| # | `data-section` | Status | Slot konten | Sumber data |
|---|---|---|---|---|
| 1 | `hero` | WAJIB | eyebrow, H1, subheadline, 2 CTA, panel 3 metrik, baris 5 mitra bank | i18n + `config/site.php` |
| 2 | `methodology` | WAJIB | judul, subjudul, 6 langkah (nomor, judul, deskripsi) | i18n array |
| 3 | `services` | WAJIB | judul, subjudul, kartu layanan (ikon, judul, deskripsi singkat, tautan) | DB `services`, maks. 6 |
| 4 | `case-studies` | WAJIB | judul, subjudul, 3 kartu (gambar, judul, nama klien, ringkasan, tautan) | DB, `take(3)` |
| 5 | `team` | KONDISIONAL | judul, subjudul, 4 orang (foto, nama, jabatan) | DB, `take(4)` |
| 6 | `insights` | WAJIB | judul, subjudul, 3 kartu artikel (gambar, judul, ringkasan, tautan) | DB `featuredPosts` |
| 7 | `cta-band` | WAJIB | H2, subjudul, 1 tombol | i18n |

Catatan struktur:

- Metrik (3) dan mitra bank (5) **di dalam** section hero. Jangan dijadikan dua
  section terpisah tanpa persetujuan — itu mengubah hierarki.
- Metrik: angka (`Rp 2T+`, `15+`, `92%`) berasal dari config; label dari i18n.
  Jangan mengarang angka baru.
- Kartu layanan di home memakai ikon; di halaman listing layanan **tidak**. Itu
  perbedaan yang disengaja.
- Section team hilang seluruhnya bila tidak ada anggota. Desain harus tetap
  menyisakan komponen kartu orang yang bisa dipakai di halaman Tim.

---

## 3. Listing — Layanan `/services`

| # | `data-section` | Status | Slot |
|---|---|---|---|
| 1 | `page-hero` | WAJIB | H1 "Layanan Kami", subjudul |
| 2 | `search` | WAJIB | input pencarian, tombol "Cari", tombol "Hapus pencarian" (kondisional), baris "Hasil untuk …" (`aria-live`) |
| 3 | `image-band` | WAJIB (BARU ronde 2) | satu foto arsitektur dekoratif, rasio 3:1 (16:9 di mobile), tanpa teks dan tanpa orang, `alt=""` |
| 4 | `service-grid` | WAJIB | baris editorial: nomor, judul, deskripsi singkat, tautan "Pelajari lebih lanjut" |
| 5 | `empty-state` | WAJIB | pesan "Belum ada konten." |

State: default, hasil pencarian, hasil kosong. Tidak ada pagination.
Jumlah item: 6.
Catatan ronde 2: grid 3 kolom diganti **editorial rows** (kontrak §4.3) karena
halaman utilitatif tanpa gambar terasa datar. Band gambar adalah satu-satunya
gambar di halaman ini; ia dekoratif, tidak membawa informasi, dan tidak boleh
menjadi elemen LCP di mobile (verifikasi saat porting).

---

## 4. Listing — Studi Kasus `/case-studies`

**Status: diport** (acuan grid kartu untuk listing berikutnya).
Sumber: `design/stitch/listing-cases/v1` (disetujui 4,58) →
`public/case-studies.blade.php`.

| # | `data-section` | Status | Slot |
|---|---|---|---|
| 1 | `page-hero` | WAJIB | H1 "Studi Kasus", subjudul |
| 2 | `filter-bar` | WAJIB | input `q`, select "Filter berdasarkan layanan" (6 opsi + "Semua layanan"), tombol Cari, tombol Hapus (kondisional), baris hasil (`aria-live`) |
| 3 | `case-grid` | WAJIB | kartu: gambar 3:2, "Klien: …", judul, ringkasan, tautan "Lihat detail" |
| 4 | `pagination` | WAJIB | kontrol halaman (label Indonesia, disembunyikan bila satu halaman) |

State: default, filter aktif, hasil kosong.
Catatan: kartu pertama adalah LCP di mobile — gambar pertama `fetchpriority="high"`
dan di-preload dari `<head>`, sisanya lazy. Foto kartu memakai konversi
`card-frame` 640×427 (3:2), bukan `card` 800 px. "Lihat detail" didorong ke dasar
kartu supaya baris CTA sejajar meski judul satu/dua baris.

---

## 5. Listing — Wawasan `/blog`

| # | `data-section` | Status | Slot |
|---|---|---|---|
| 1 | `page-hero` | WAJIB | H1, subjudul |
| 2 | `featured-post` | KONDISIONAL | label "Artikel Unggulan", gambar 16:9, judul, ringkasan, tanggal, tautan |
| 3 | `post-grid` | WAJIB | H2 "Semua Artikel", grid 2 kolom: gambar 16:9, judul, ringkasan, tanggal, tautan |
| 4 | `pagination` | WAJIB | kontrol halaman |
| 5 | `sidebar-taxonomy` | KONDISIONAL | "Kategori" (daftar tautan), "Topik" (tautan + jumlah), sticky di desktop |

State: ada/tidak ada featured post; daftar kosong; topik kosong; pagination.
Layout: 3/4 + 1/4 di desktop, sidebar turun ke bawah di mobile.

**Status: diport** (disetujui 4,55) — `design/stitch/listing-insights/v1` →
`public/blog.blade.php`.

Catatan port yang mengikat implementasi:

- Judul halaman memakai kunci baru `site.blog.index_title` (`Wawasan` / `Insights`);
  `site.blog.title` tetap untuk section Home dan RSS.
- Unggulan = artikel terbaru, dikeluarkan dari paginasi; gambar memakai
  `hero`/`card` + `srcset`, di-preload dari `<head>` dengan `fetchpriority="high"`.
- Kartu grid memakai konversi 16:9 `card-wide` (640×360, q65, ~20 kB) dengan
  fallback `card` untuk media lama. Kartu pertama lazy seperti sisanya; hanya
  unggulan yang menjadi kandidat LCP.
- Sidebar: sticky 96 px + garis kiri 1 px di ≥1025; menjadi **dua kolom
  Kategori | Topik** di 601–1024 (jumlah topik rata kanan per kolom, hairline
  pemisah dihapus); satu kolom di ≤600.
- Judul unggulan: `clamp(27px, 7.5vw, 28px)` + `text-wrap: balance` di bawah
  768 sehingga 360–390 selalu tiga baris tanpa baris yatim.
- Ringkasan unggulan dibatasi 680 px (dua baris di desktop), judul dan foto
  tetap selebar kolom.
- Pagination hanya dirender saat `hasPages()`; state kosong memakai
  `site.common.empty`. Keduanya tidak "disembunyikan" dengan `hidden` di Blade.

---

## 6. Arsip taksonomi `/blog/kategori/*`, `/blog/tag/*`

| # | `data-section` | Status | Slot |
|---|---|---|---|
| 1 | `page-hero` | WAJIB | tautan "← Kembali ke blog", H1 = judul arsip ("Kategori: …" / "Topik: …") |
| 2 | `post-grid` | WAJIB | kartu artikel 3 kolom (gambar 16:9, judul, ringkasan, tanggal, "Baca") |
| 3 | `pagination` | WAJIB | kontrol halaman |
| 4 | `taxonomy-strip` | KONDISIONAL | blok "Kategori" dan "Topik" di bawah grid, tautan aktif ditandai |

Tidak ada sidebar. Perbedaan dengan template blog index harus dipertahankan.

**Status: diport** (disetujui 4,60) — `design/stitch/archive/v1` →
`public/blog/archive.blade.php`.

Catatan port yang mengikat implementasi:

- H1 menyelesaikan nama tampilan dari `publishedTags()` / `publishedCategories()`
  berdasarkan slug (fallback ke slug). Data demo menyimpan tag sebagai slug,
  jadi `Topik: manajemen-risiko` identik antara layar dan hasil port; begitu CMS
  menyimpan nama seperti `Manajemen Risiko`, H1 memakai nama itu.
- Grid: tiga kolom di ≥1025, dua di 601–1024, satu di ≤600. Tidak ada H2 section —
  H1 sudah menamai arsip, jadi kartu memakai `<h2>` dan grid dimulai langsung.
- Kartu memakai konversi `card-wide` (640×360, q65) dengan fallback `card`;
  kartu pertama `eager` + `fetchpriority="high"` + preload dari `<head>`, dua
  kartu berikutnya lazy. Tanpa bingkai kartu, hanya border 1 px pada foto.
- Pagination hanya dirender saat `hasPages()`; state kosong memakai
  `site.common.empty`. Keduanya tidak "disembunyikan" dengan `hidden` di Blade.
- Strip taksonomi: dua blok berdampingan di ≥1025 (`1fr / 1.35fr`, gap 64),
  bersusun di bawahnya. Isi tiap blok memakai kolom tetap — kategori 2 kolom,
  topik 3 kolom — dari 601 px supaya tidak ada istilah yatim di baris kedua;
  di ≤600 kembali `flex-wrap`. Jarak label→daftar 20 px, tanpa jumlah artikel.
  Istilah aktif berwarna `gold-text` + garis bawah 1 px + `aria-current="page"`;
  yang lain `ink` dengan hover emas. Tanpa pil, chip, atau kotak.
- Nav: tautan "Semua Wawasan" di dropdown hanya memakai `aria-current="page"`
  saat halaman adalah indeks blog (`routeIs('blog')`); di arsip, trigger
  "Wawasan" yang menandai seksi dan tautan istilah yang menandai halaman.
  Diubah di `partials/navigation.blade.php` dan `partials/mobile-menu.blade.php`.
- Perf: `/blog/tag/manajemen-risiko` adalah halaman wakil (arsip kategori memakai
  view yang sama). Override LCP 3000 ms + bytes 400 kB tercatat di
  `app/tools/perf/README.md`; batas byte menampung satu halaman penuh sembilan
  kartu (~392 kB).

---

## 7. Detail — Layanan `/service/{slug}`

**Status: diport** (template 4/8, berlaku untuk keenam halaman layanan).
Sumber: `design/stitch/detail-service/v3` (disetujui 4,56) →
`public/services/show.blade.php`.

| # | `data-section` | Status | Slot |
|---|---|---|---|
| 0 | `breadcrumbs` | WAJIB | Beranda → Layanan → judul (JSON-LD BreadcrumbList + remah terlihat, `aria-current="page"` di item terakhir) |
| 1 | `detail-hero` | WAJIB | remah, tautan kembali, H1, deskripsi singkat. Tanpa tombol, tanpa gambar — H1 adalah elemen LCP |
| 2 | `rich-content` | WAJIB | dua kolom 4/8: rail kiri sticky (label "Bagikan" + LinkedIn/X + garis rambut + CTA "Konsultasi Gratis" + tautan kembali), prosa kanan dari CMS |
| 3 | `related-case-studies` | KONDISIONAL | H2 "Studi Kasus Terkait", 3 kartu (gambar 3:2, "Klien: …", judul, ringkasan 2 baris, "Lihat detail") |
| 4 | `cta-band` | WAJIB | H2, subjudul, tombol "Konsultasi Gratis" |

Deviasi tercatat: slot CTA + share pindah dari hero ke rail (disetujui pengguna).
Di ≤768 rail menjadi satu baris (share kiri, kembali kanan) dan CTA rail
disembunyikan karena CTA band di bawah membawa aksi yang sama.

State: konten kosong ("Belum ada konten."), tanpa studi kasus terkait (section 3
tidak dirender).

---

## 8. Detail — Studi Kasus `/case-studies/{slug}`

**Status: diport** (template detail kedua, berlaku untuk semua studi kasus).
Sumber: `design/stitch/detail-case/v1` (disetujui 4,56) →
`public/case-studies/show.blade.php`.

CMS: `summary` (ringkasan hero, jatuh ke `description` bila kosong) dan `body`
(teks polos, baris kosong memisahkan paragraf; jatuh ke `description` untuk data
lama). `description` tetap dipakai untuk meta/SEO dan kartu daftar. `results`
adalah peta label → nilai yang dapat diterjemahkan; kunci mesin lama
(`nilai_proyek`) tetap tampil lewat `Str::headline`.

| # | `data-section` | Status | Slot |
|---|---|---|---|
| 0 | `breadcrumbs` | WAJIB | Beranda → Studi Kasus → judul (JSON-LD BreadcrumbList + remah terlihat, `aria-current="page"` di item terakhir) |
| 1 | `detail-hero` | WAJIB | remah, tautan kembali, H1, ringkasan (maks. 220 karakter), daftar meta: Klien, Durasi, Nilai proyek. Tanpa gambar — teks hero adalah elemen LCP |
| 2 | `story` | WAJIB | dua kolom 4/8: rail kiri sticky (label "Bagikan" + LinkedIn/X + garis rambut + CTA "Konsultasi Gratis" + tautan kembali), foto utama 3:2 + narasi kanan |
| 3 | `results` | KONDISIONAL | H2 "Hasil", grid metrik label + nilai di atas ivory, tanpa kartu |
| 4 | `gallery` | KONDISIONAL | grid gambar 3:2 (3 kolom, 2 di ≤768, 1 di ≤767), alt text dari media |
| 5 | `related-services` | KONDISIONAL | H2 "Layanan Terkait", chip tautan dari relasi, bukan judul hardcoded |
| 6 | `cta-band` | WAJIB | H2, subjudul, tombol "Konsultasi Gratis" |

Deviasi tercatat: foto utama memakai `loading="lazy"` dan tidak di-preload.
Lighthouse mengukur paragraf ringkasan sebagai elemen LCP; preload foto membuat
teks menunggu byte dan melewati budget 2500 ms. Konversi `lead` 1000×667 dan
`frame` 720×480 menjaga halaman di perf 97 / LCP ~2420 ms dengan override byte
500 kB (lihat `app/tools/perf/README.md`). Di ≤768 rail menjadi satu baris
(share kiri, kembali kanan) dan CTA rail disembunyikan.

State: tanpa hasil, tanpa galeri, tanpa layanan terkait (section tidak dirender);
tanpa foto utama (story mulai dari prosa); konten kosong ("Belum ada konten.").

---

## 9. Detail — Artikel `/blog/{slug}`

**Status: diport** (template detail artikel). Sumber:
`design/stitch/detail-blog/v1` (disetujui 4,58) → `public/blog/show.blade.php`.

| # | `data-section` | Status | Slot |
|---|---|---|---|
| 0 | `breadcrumbs` | WAJIB | Beranda → Blog → judul (JSON-LD BreadcrumbList + remah terlihat, `aria-current="page"` di judul) |
| 1 | `article-hero` | WAJIB | remah, tautan kembali, H1, "Oleh {nama}", "Dipublikasikan {tanggal}", garis rambut. Tanpa gambar |
| 2 | `cover` | KONDISIONAL | 16:9 di dalam lebar baca 720 px (bukan full-bleed), `srcset` `card` 800 + `hero` 1600, `sizes` 720 px, preload dari `<head>` + `fetchpriority="high"`; hilang tanpa `featured_image` |
| 3 | `article-body` | WAJIB | excerpt sebagai lede 20 px (18 px di ponsel), prosa 18 px dari blok `text` varian `detail`, tag sebagai tautan teks `#tag`, share LinkedIn + X, kartu penulis monogram |
| 4 | `related-posts` | KONDISIONAL | H2 "Artikel Terkait", 3 kartu 16:9 (3 kolom ≥1024, 2 kolom 768, 1 kolom di bawahnya), kartu flex + `mt-auto` supaya "Baca →" sejajar |
| 5 | `cta-band` | WAJIB | band penutup yang sama dengan semua halaman |

Deviasi tercatat: penulis memakai `users.name`; afiliasi dibaca defensif
`data_get($post->author, 'job_title') ?: __('site.blog.author_affiliation')`
karena belum ada kolom jabatan atau layar admin pengguna. Tag, share, dan kartu
penulis tidak dirender bila datanya kosong.

Tipografi ponsel: H1 `clamp(26px, 10vw − 8px, 36px)` sehingga 390 px = 31 px dan
360 px = 28 px, keduanya tiga baris tanpa baris yatim (diukur, bukan ditebak);
≥768 px memakai tangga 40/48/56. Blok B dijalankan langsung di Blade (meta
bertumpuk 8 px, lede 18 px, padding body 32/64, H2 terkait 26 px, judul kartu
22 px, jarak tag 12 px, prose 18/1.7).

Catatan: ini satu-satunya template dengan **lebar baca sempit** (maks. 720 px)
untuk body; jangan dibuat full-width. Prosa memakai CSS `.article-prose` di
`resources/css/app.css` karena plugin Tailwind Typography tidak terpasang.
Lighthouse: perf 95 / LCP 2791 ms / CLS 0 pada build ber-gzip; override hanya
LCP 3000 ms dan byte 400 kB (cover 16:9 + tiga kartu terkait), lihat
`app/tools/perf/README.md`.

---

## 10. Tim `/team`

| # | `data-section` | Status | Slot |
|---|---|---|---|
| 1 | `page-hero` | WAJIB | H1 "Tim Ahli Keuangan", subjudul, hairline |
| 2 | `team-grid` | WAJIB | kartu orang: plat 4:5 (foto atau monogram), nama, jabatan, "Lihat profil" (membuka dialog bio), LinkedIn |
| 3 | `cta-band` | WAJIB | H2, subjudul, tombol |

Empty state dan dialog bukan section sendiri: keduanya hidup di dalam markup
`team-grid` (empty state menggantikan grid, dialog dirender per anggota).
Interaksi yang harus didesain: dialog profil (judul = nama, jabatan, bio,
LinkedIn, tombol tutup, ESC, focus trap). Desktop 4 kolom, tablet 2, mobile 1.
Tidak boleh memakai wajah hasil AI untuk foto tim.

**Status: diport** (disetujui 4,65) — `design/stitch/team/v1` →
`public/team.blade.php`.

Catatan port yang mengikat implementasi:

- Masthead 7/5 yang sama dengan Layanan: H1 36/40/48/56/64 px di kiri, subjudul
  20 px rata bawah di kanan, lalu hairline `footer-line` 48 px di bawah blok.
  Bar emas lama tidak dipakai lagi.
- Grid 4 kolom ≥1025 (272 px), 2 di 768–1024 (472 / 344 px), 1 di bawahnya;
  gap kolom 32 px, gap baris 48 px. Tanpa bingkai kartu, shadow, atau radius —
  hanya border 1 px pada plat.
- Plat selalu 4:5. Tanpa foto, plat jatuh ke monogram `ivory-deep`: inisial dua
  kata pertama, uppercase, `gold-text`, diskalakan `clamp(48px, 17.5cqw, 88px)`
  dengan `container-type: inline-size` pada kartu (48 px di 1440 — layar yang
  disetujui tidak berubah; 82 px di 1024). Monogram `aria-hidden`.
- Foto memakai konversi `portrait` (640×800, q78, nonQueued) dengan fallback
  `avatar` lalu file asli. Semua potret `loading="lazy"`: H1 adalah elemen LCP
  di halaman ini, jadi tidak ada gambar yang boleh menyalipnya.
- Dialog memakai `<dialog>` native per anggota dan bio dirender server (bukan
  satu dialog yang diisi JS). 560 px, padding 40, border 1 px `line-strong`,
  radius 2 px, tanpa shadow, backdrop `ink/60`, tombol tutup 44×44, ESC dan
  focus trap native. Kelas `m-auto` wajib: preflight Tailwind menghapus
  `margin: auto` bawaan `<dialog>`, dan `relative` tidak boleh dipakai karena
  menimpa `position: fixed` saat modal terbuka.
- Baris aksi memakai `mt-auto` + `pt-5` supaya keempat "Lihat profil" duduk di
  baseline yang sama; tiap tombol membawa `aria-label="Lihat profil: {nama}"`
  karena teks visualnya identik. LinkedIn hanya muncul bila CMS punya URL.
- Perf: `/team` 98 / LCP 2.146 ms / 212 kB — lolos budget default tanpa
  override.

---

## 11. Tentang `/about`

| # | `data-section` | Status | Slot |
|---|---|---|---|
| 1 | `page-hero` | WAJIB | H1 (dari CMS atau i18n), subjudul, hairline; tanpa bar emas |
| 2 | `story-vision` | WAJIB | kolom 2/3: H2 "Cerita Kami" + tiga paragraf cerita; kolom 1/3: H2 "Visi & Misi" + pernyataan |
| 3 | `values` | WAJIB | H2 "Nilai Kami", 2 baris bernomor (Integritas, Excellence) |
| 4 | `team-preview` | WAJIB | H2 "Tim Kami", intro, tautan "Lihat seluruh tim", 4 plat monogram |
| 5 | `partner-band` | WAJIB | H2 "Dipercaya Oleh Mitra Strategis", subjudul, 5 nama bank |
| 6 | `cta-band` | WAJIB | H2, subjudul, tombol |

Catatan: hanya ada **2** nilai. Jangan memaksakan grid 3 atau 4 kolom yang
menyisakan lubang; desain harus terlihat utuh dengan 2 item.

**Status: diport** (disetujui 4,61) — `design/stitch/about/v1` →
`public/about.blade.php`.

Keputusan yang mengikat prompt (dan port):

- Cerita Kami adalah tiga paragraf dari CMS (copy deck §11), bukan fallback lama
  yang mengulang subjudul hero. Paragraf pertama dirender sebagai lead 21 px.
- Visi & Misi bukan panel: hairline atas 1 px + H2 22 px + pernyataan 20 px.
- Nilai Kami dirender sebagai dua baris bernomor gaya metodologi Home (border
  atas, nomor emas, judul 24 px), bukan dua kartu. Tidak ada item ketiga.
- Tim preview memakai plat monogram yang sama dengan `/team` (4:5, ivory-deep,
  inisial emas) tanpa tombol "Lihat profil" dan tanpa dialog; hanya satu tautan
  "Lihat seluruh tim" di header section. Di ≤600 preview memakai 2 kolom supaya
  halaman tidak menjadi empat plat setinggi direktori.
- Strip mitra berbasis teks: lima nama bank kapital di antara dua hairline, tanpa
  logo (tidak ada aset logo; mengarang logo dilarang).
- Tanpa satu pun gambar di halaman ini.
- CMS: seluruh teks halaman harus bisa diedit dari dashboard. Subjudul hero,
  cerita, visi, dua nilai, intro tim, dan judul/subjudul/lima nama mitra
  diedit dari layar admin `Tentang` (`/admin/about-settings`, pola
  `HomeHeroSettings`, nilai `{id, en}` di tabel `settings`, simpan →
  `ContentCache::bump()`). Cerita ikut di layar ini — bukan blok halaman —
  supaya versi ID dan EN bisa disunting dari satu tempat. Semua wajib punya
  versi EN, dengan fallback `lang/site.php` saat kolom dikosongkan.

Catatan port yang mengikat implementasi:

- Hero memakai masthead 7/5 yang sama dengan Tim dan Layanan; H1 36/40/48/56/64,
  subjudul 20 px rata bawah, hairline `footer-line` 48 px di bawah blok. H1
  diambil dari `pages.title`, subjudul dari `about.hero_subtitle`.
- Cerita: tiga paragraf `about.story` (fallback `site.about.story`), paragraf
  pertama 19/21 px sebagai lead dan dua sisanya 17 px, kolom dibatasi 64ch.
  Visi adalah aside dengan hairline atas 1 px, bukan panel.
- Nilai: dua baris `<li>` bernomor `01`/`02` (bukan kartu, bukan grid 3 kolom),
  border atas 1 px, nomor `gold-text`, judul 22/24 px, deskripsi 17 px.
- Tim preview: empat plat monogram 4:5 tanpa foto, nama/jabatan tanpa tombol
  "Lihat profil" dan tanpa dialog; hanya tautan "Lihat seluruh tim" di header.
  Grid 2 kolom di bawah 1025 (bukan 1) supaya tidak menjadi empat plat setinggi
  direktori; inisial memakai `clamp(32px, 17.5cqw, 88px)` lewat
  `.team-preview-initials`. Bila belum ada anggota terbit, grid diganti
  `site.common.empty`.
- Mitra: lima nama sebagai `<li>` kapital di antara dua hairline, 2 kolom di
  ponsel, 3 di 768–1024, 5 di ≥1025. Tanpa logo atau tautan.
- Semua teks halaman dapat disunting dari admin: `Tentang` untuk subjudul hero,
  cerita, visi, dua nilai, intro tim, dan strip mitra (ID + EN); `Halaman` untuk
  H1/meta; `Tim` untuk nama dan jabatan.
- Perf: `/about` 99 / LCP 1.992 ms / CLS 0, lolos budget default tanpa override.
  axe 0 dan Tab walk 0 tanpa indikator fokus di 1440–360.

---

## 12. Kontak `/contact`

| # | `data-section` | Status | Slot |
|---|---|---|---|
| 1 | `page-hero` | WAJIB | H1 "Kontak Kami", subjudul (terpusat) |
| 2 | `contact-form` | WAJIB | Nama*, Email*, Telepon (opsional), Perusahaan (opsional), Layanan diminati (select 6 + placeholder), Pesan*, consent checkbox (baru), Turnstile (kondisional), tombol "Kirim Pesan" |
| 3 | `contact-info` | WAJIB | Alamat, Email, Telepon, Jam Kerja |
| 4 | `map` | WAJIB | peta OpenStreetMap (iframe, rasio tetap) |
| 5 | `form-states` | WAJIB | error summary (`role="alert"`), error per field, sukses (toast/`role="status"`), loading saat submit |

State yang harus digambar: default, error validasi (ringkasan + 2 field error),
sukses, dan Turnstile aktif. Tanpa state, hasil Stitch hanya happy path.

**Status: diport** (A 4,65 · B 4,75) — `design/stitch/contact/v1` →
`public/contact.blade.php`. Blok B (mobile 390) disetujui 4,75; blok C tidak
dijalankan karena state sudah ada di HTML A dan sudah diuji.

Keputusan yang mengikat prompt (dan port):

- Hero memakai masthead 7/5 yang sama dengan Tim dan Tentang: H1 di kolom 1–7,
  subjudul rata bawah di kolom 9–12, hairline `footer-line` 48 px. Catatan
  "terpusat" di tabel di atas adalah sisa layout lama; halaman ini tidak boleh
  menjadi satu-satunya hero tengah. Copy tidak berubah.
- Halaman berakhir setelah form dan rail info — **tanpa CTA band**, karena
  halaman ini sendiri adalah ajakan dan band penutup akan menambah copy baru.
- Formulir tetap delapan kontrol yang sama, urutan dan namanya tidak berubah.
  Input berupa garis bawah 1 px; hanya textarea pesan dan frame peta yang
  berbingkai penuh. Tidak ada kartu, panel, atau kotak ikon.
- Rail kanan: empat baris definisi (Alamat, Email, Telepon, Jam Kerja) dengan
  hairline, lalu peta OpenStreetMap 4:3 dengan filter grayscale. Tanpa pin,
  tanpa tautan "Buka di peta".
- State error, sukses, dan mengirim adalah bagian dari desain (blok C), bukan
  detail implementasi yang muncul belakangan.
- **Consent checkbox ditunda** sampai halaman Kebijakan Privasi berisi teks
  nyata; menambahkannya sekarang berarti mengarang teks legal. Ini pekerjaan
  terbuka, dicatat di prompt dan bukan lupa.
- CMS: H1 dan meta lewat `pages` (seed slug `contact`); subjudul hero, alamat,
  email, telepon, jam kerja, dan judul peta lewat layar admin **Kontak**
  (`/admin/contact-settings`, pola `AboutSettings`, JSON `{id, en}`, simpan →
  `ContentCache::bump()`). Email dan telepon dipakai juga oleh JSON-LD
  `ContactPage`. Bbox peta tetap di kode.

Catatan port yang mengikat implementasi:

- Form 677 px (7 kolom) + rail 373 px (4 kolom) dengan kolom 8 kosong di ≥1025;
  jarak visual 134 px. Angka 778 di prompt lama adalah salah hitung 8 kolom.
- Di ≤1024 form dan rail ditumpuk; rail dibatasi 560 px dan peta maksimal
  560×420. Tanpa batas ini peta menjadi 976×732 di tablet.
- Fokus field memakai garis bawah 2 px + outline 2 px `gold-text` offset 2 px;
  ekspor Stitch memakai kotak emas penuh, tetapi kontrak garis dipertahankan.
- Iframe peta bisa difokuskan, jadi port menambahkan outline 2 px `gold-text`
  offset 2 px dan latar frame `ivory-deep` selama tile dimuat.
- Nama field mock dipetakan ke nama Laravel (`nama`→`name`, `telepon`→`phone`,
  `perusahaan`→`company`, `layanan`→`service_interest`, `pesan`→`message`).
- Masthead memakai spasi bersama `/about` dan `/team`
  (`pb-12 pt-16` → `min-[769px]:pb-[72px] pt-[88px]`, hairline `mt-10` →
  `min-[769px]:mt-12`), bukan hero 32/40 milik layar B. Alasannya bukan selera:
  halaman live di 390 memang 64 px padding atas dengan H1 di 128 px, dan tiga
  halaman yang berdampingan di menu tidak boleh punya tinggi hero berbeda.
  Ukuran huruf B (H1 36, subjudul 17, field 48) tetap dipakai.
- Jarak tombol kirim ke field di atasnya tetap 32 px (`gap-8` form), bukan trik
  `-24px` milik layar B; trik itu hanya menutup celah grid, bukan keputusan desain.
- Peta tidak dimuat saat halaman dibuka: iframe dipasang saat frame masuk 300 px
  dari viewport (scroll/wheel/touchmove pertama) atau langsung bila sudah terlihat
  di layar lebar. `loading="lazy"` saja tidak cukup — Chrome sudah memuat frame
  sebelum terlihat, dan embed OSM membawa ±350 kB Leaflet + tile. Tanpa JS,
  `<noscript>` memuat peta seperti biasa. Efeknya `/contact` tetap di budget
  default (tanpa override byte) dan bf-cache Lighthouse tidak lagi gagal karena
  frame yang belum selesai dimuat.
- Email, telepon, dan alamat pada satu layar ini juga dipakai footer, dialog menu
  mobile, dan JSON-LD `Organization` di beranda, supaya satu suntingan admin tidak
  meninggalkan alamat lama di tempat lain.
- Perf: `/contact` 99 / LCP 1.968 ms / CLS 0, lolos budget default tanpa override.
  axe 0 dan Tab walk 0 tanpa indikator fokus.

---

## 13. Halaman generik & legal `/{slug}`

Struktur sekarang hanya satu kolom konten tanpa hero. Untuk konsistensi chrome,
kita tambahkan header halaman ringkas.

Header ringkas satu kolom (bukan masthead 7/5), badan satu kolom baca 68ch.

| # | `data-section` | Status | Slot |
|---|---|---|---|
| 1 | `page-hero` | WAJIB | H1, excerpt/ringkasan, hairline |
| 2 | `page-body` | WAJIB | konten prose, measure 68ch |
| 3 | `page-toc` | OPSIONAL | daftar isi di dalam `page-body`, muncul bila ≥3 heading, sticky ≥1025 |

### Varian legal (Privacy / Terms)

| # | `data-section` | Status | Slot |
|---|---|---|---|
| 1 | `legal-header` | WAJIB | H1, "Terakhir diperbarui: …", ringkasan 1–2 kalimat, hairline |
| 2 | `legal-content` | WAJIB | band putih berisi TOC + dokumen |
| 3 | `legal-toc` | WAJIB | `nav` 8 tautan bernomor, sticky ≥1025, datar di bawahnya |
| 4 | `legal-document` | WAJIB | 8 bagian bernomor: Ruang Lingkup, Informasi yang Kami Kumpulkan, Dasar dan Tujuan Pemrosesan, Retensi Data, Hak Anda sebagai Subjek Data, Cookie dan Analitik, Perubahan Kebijakan, Hubungi Kami |
| 5 | `legal-contact` | WAJIB | band ivory, satu kalimat + email dari `ContactSettings` |

Isi legal **placeholder** — bukan teks final. Jangan mengarang kewajiban hukum.

**Status: diport** (A 4,70 · B 4,80) — `design/stitch/legal/v1` →
`public/page.blade.php`. Body 779 px (kolom 5–12), measure 741 px (68ch), sticky
mati di ≤1024; mobile padding 20 px, H1 36 px, TOC datar 44 px. `/terms` memakai
layar yang sama; hanya judul dan bagian yang berbeda.

**Prompt: `design/prompts/legal-v1.md`** (satu layar untuk `/privacy` dan
`/terms`); halaman CMS non-legal memakai turunannya, `page-v1.md`. Port memakai
satu view (`public/page.blade.php`): varian legal dikenali dari daftar slug, TOC
dibangun dari pasangan blok `heading` (level 2) + `text` lewat `PageOutline`,
dan tanggal "Terakhir diperbarui" dari `pages.updated_at`. Ringkasan memakai
kolom baru `pages.excerpt` (translatable) yang juga tampil di halaman generik
dan dapat diedit dari form halaman di admin; meta description tetap terpisah.

---

## 14. Inventaris slot gambar

Rasio dikunci di CSS (`aspect-ratio`), bukan dari dimensi file.

| Slot | Rasio | Lebar render maks. | Jumlah | Sumber |
|---|---|---|---|---|
| Hero home | 4:5 (potret) atau 3:2 (landscape) — pilih satu, konsisten | 720 px | 1 | generate (boleh manusia) |
| Kartu layanan | tanpa gambar (ikon) | — | 6 | — |
| Kartu studi kasus | 3:2 | 640 px | 3 + N | media library |
| Kartu artikel | 16:9 | 640 px | 3 + N | media library |
| Cover artikel | 16:9 | 896 px | 1 | media library |
| Foto tim | 1:1 | 320 px (kartu), 96 px (preview) | N | **foto asli saja** |
| Galeri studi kasus | 3:2 | 640 px | 3–6 | media library |
| Tentang (opsional) | 3:2 | 720 px | 0–1 | generate |
| OG default | 1.91:1 | 1200×630 | 1 | desain |

Aturan: tanpa teks, logo, atau merek yang dikenali di dalam gambar; color grade
muted navy/ivory; konteks bisnis Indonesia; hindari klise jabat tangan/teamwork.

---

## 15. Backlog prompt (urutan eksekusi)

1. `chrome-v1` — header, nav, dropdown, language switcher, footer, mobile menu.
2. `home-v1` — style anchor; wajib approve sebelum yang lain.
3. `listing-services-v1`
4. `listing-cases-v1`
5. `listing-insights-v1`
6. `archive-v1`
7. `detail-service-v1`
8. `detail-case-v1`
9. `detail-post-v1`
10. `team-v1`
11. `about-v1`
12. `contact-v1` (termasuk seluruh state)
13. `legal-v1` — `/privacy` + `/terms` dalam satu layar. **Diport.**
14. `page-v1` — turunan layar legal; hanya dijalankan bila ada halaman CMS
    non-legal (menghapus tanggal, TOC, dan band kontak).

Total 14 prompt, 13 layar inti + chrome. Bukan 20+.