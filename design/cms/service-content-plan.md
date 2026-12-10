# CMS — Konten Layanan yang Benar-Benar Dapat Diedit

Status: **P0 selesai dikerjakan** (commit `feat(cms): make service content editable from the dashboard`).
P1 belum. Dokumen ini tetap menyimpan analisis dan keputusan, supaya alasan di balik
perubahan tidak hilang.

Tujuan: admin bisa mengubah isi layanan (judul, ringkasan, isi berblok, SEO) dari
dashboard, untuk keenam layanan, tanpa menyentuh kode. Studi kasus terkait juga
harus berupa data yang bisa diedit, bukan HTML contoh.

---

## 1. Temuan (dengan bukti)

### 1.1 Admin tidak bisa menyunting isi layanan sama sekali

- `app/Http/Controllers/Admin/ServiceController.php` memvalidasi hanya
  `title, slug, short_description, description, icon, status, published_at`.
  `full_content` tidak pernah divalidasi, tidak pernah disimpan.
- `resources/views/admin/services/create-edit.blade.php` tidak punya field isi
  dan tidak memuat `<x-admin.block-editor>`.
- Padahal `Service::$translatable` dan cast `full_content => array` sudah ada, dan
  halaman publik merender `full_content` lewat `BlockRenderer`.

Artinya: kolomnya ada, renderer-nya ada, editornya tidak.

### 1.2 Menyimpan layanan dari admin justru mematikan halamannya

Dua bug yang saling menutupi:

1. Form hanya menawarkan `draft` dan `published`, sementara `App\Enums\Status`
   **tidak punya case `published`**. Menyimpan dengan pilihan "Published"
   melempar `ValueError: "published" is not a valid backing value` (diverifikasi
   dengan tinker).
2. `old('status', $service->status) === 'draft'` membandingkan **enum dengan
   string**, selalu `false`. Akibatnya form edit selalu menampilkan "Draft" dan
   menyimpan tanpa sadar menurunkan layanan `active` menjadi `draft`.
   `PublicPageController::showService()` menolak status selain `ACTIVE` → 404.

Bug perbandingan yang sama ada di
`resources/views/admin/case-studies/create-edit.blade.php` (baris status), jadi
studi kasus juga bisa "berubah sendiri" jadi draf setelah disimpan.

### 1.3 SEO tidak bisa diedit

`meta_title` dan `meta_description` dipakai publik lewat `seo_title` /
`seo_description`, tetapi tidak ada di form layanan.

### 1.4 Belum ada editor per bahasa

`title`, `short_description`, `full_content`, `meta_*` semuanya translatable
(`id`/`en`), tetapi admin menulis untuk locale aktif saja. Halaman EN akan jatuh
ke fallback `id`. Untuk sekarang ini dapat diterima; jangan dipalsukan seolah EN
sudah terisi.

### 1.5 Kartu studi kasus tidak punya gambar

Ketiga record studi kasus (`case-study-1`, `id` 7–9) berstatus `active` dan
masing-masing terkait satu layanan, tetapi **tidak satu pun punya media
`featured_image`**. Kartu publik memakai `firstMediaUrl('featured_image','card')`,
jadi saat ini kartu akan tampil tanpa gambar.

### 1.6 View blok tidak bisa dipakai di kolom prosa

`resources/views/blocks/*.blade.php` masing-masing membungkus diri dengan
`<section class="max-w-7xl mx-auto px-4 ... py-10">`. Kalau dirender di dalam
kolom 8/12, hasilnya padding ganda dan lebar yang salah. `BlockRenderer` juga
tidak punya konsep varian.

Tambahan: `@tailwindcss/typography` tidak terpasang, jadi kelas `prose` yang
dipakai blok teks **tidak berefek apa pun**. Styling isi harus eksplisit.

### 1.7 Model blok belum punya judul bagian

`BlockRegistry` menyediakan `hero, text, image, cta, stats, testimonial,
accordion, divider`. Tidak ada `heading` dan tidak ada `list`. `text` adalah teks
polos dengan `white-space: pre-line`, jadi isi layanan saat ini hanya bisa berupa
paragraf — tidak ada subjudul dan tidak ada daftar berpoin.

---

## 2. Rencana kerja

### P0 — wajib sebelum porting halaman detail

**A. Editor isi layanan**

- Generalisasi `<x-admin.block-editor>`: tambah prop `name` (default
  `content_blocks`) dan `previewUrl` (default `admin.pages.preview`), supaya bisa
  dipakai ulang tanpa menduplikasi Alpine component.
- `ServiceController`: validasi `content_blocks` dengan `ValidContentBlocks`,
  simpan ke `full_content`, tambah `meta_title`/`meta_description`, dan ganti
  aturan status menjadi `Rule::enum(Status::class)`.
- Tambah route `admin.services.preview` yang memakai `BlockRenderer` yang sama
  (pratinjau identik dengan hasil publik).
- Form layanan: field judul, slug, ringkasan (textarea), isi blok, status
  (semua case enum), tanggal terbit, dan blok SEO yang bisa dilipat — mengikuti
  pola `admin/pages/create-edit.blade.php`.
- Perbaiki perbandingan status di form layanan **dan** form studi kasus.

**B. Varian render untuk halaman detail**

- `BlockRenderer::render($blocks, string $variant = 'default')`, view
  `blocks/{variant}/{type}.blade.php` bila ada, jika tidak `blocks/{type}`.
- Buat `resources/views/blocks/detail/{text,image,accordion,divider,stats}.blade.php`
  yang **hanya mengeluarkan isi** (tanpa `<section>`, tanpa `max-w-7xl`, tanpa
  padding), lalu gayanya diatur oleh kontainer prosa halaman.
- Halaman detail memakai varian `detail`; halaman statis tetap memakai `default`
  sampai halaman statis ikut didesain ulang.

**C. Isi layanan yang sebenarnya**

- Isi 6 layanan, 5 paragraf masing-masing, bahasa Indonesia, struktur per layanan:
  1. Konteks masalah klien (tanpa angka dan tanpa klaim hasil),
  2. Pendekatan Quananta,
  3. Cakupan pekerjaan,
  4. Cara kami bekerja dengan kreditur / pihak terkait,
  5. Penutup yang mengarah ke konsultasi.
- Tanpa angka, tanpa nama klien, tanpa janji hasil — supaya tidak ada klaim yang
  tidak bisa dipertanggungjawabkan. Draf saya tulis, kamu edit di CMS.
- Disimpan lewat seeder (`ServiceContentSeeder`) agar setiap instalasi punya isi
  awal yang bisa langsung diedit admin, bukan halaman kosong.

**D. Studi kasus terkait yang bisa diedit**

- Bukan HTML dummy. Buat record `CaseStudy` sungguhan (status `active`), terkait
  ke layanan lewat pivot `case_study_service`, lengkap dengan `client_name`
  (pakai seed `PT Nusantara Manufaktur`), ringkasan, dan `featured_image` yang
  dilampirkan lewat media library dari aset abstrak yang sudah ada
  (`images/home/case-1-hero.webp`, `case-2-card.webp`, `case-3-card.webp`).
- Minimal 3 per layanan sehingga baris kartu penuh; total 6 layanan × 3 = 18
  relasi. Boleh memakai record yang sama untuk beberapa layanan selama masuk akal.
- Beri tanda jelas di dokumen peluncuran: gambar dan teks ini **contoh** dan harus
  diganti sebelum publikasi. Status `active` berarti ia juga muncul di
  `/case-studies`, jadi isinya harus tetap masuk akal.

### P1 — setelah halaman detail disetujui

- Tab bahasa ID/EN di editor layanan (komponen `locale-tabs` yang bisa dipakai
  ulang oleh halaman, artikel, studi kasus).
- Blok `heading` (H2/H3) dan `list` (satu item per baris) di `BlockRegistry`.
- Pemilih media untuk blok gambar, menggantikan tempel URL.
- Samakan editor artikel: saat ini `admin/blog-posts` memakai textarea JSON mentah
  ("Konten (Array JSON - Blok Editor)") — ganti dengan komponen blok yang sama.

---

## 3. Kriteria selesai

- [ ] Admin membuka Layanan → Pembiayaan Proyek Terstruktur, mengubah satu
      paragraf, menyimpan, dan perubahan tampil di `/service/structured-project-financing`
      tanpa deploy.
- [ ] Menyimpan layanan tidak mengubah statusnya diam-diam.
- [ ] Tombol "Published" tidak pernah lagi melempar 500.
- [ ] Pratinjau di editor identik dengan hasil publik.
- [ ] Studi kasus terkait di halaman detail berasal dari pivot yang bisa diedit
      lewat form studi kasus.
- [ ] Enam layanan punya isi 5 paragraf, bukan satu kalimat bahasa Inggris.
- [ ] `ServiceCrudTest` bertambah: simpan blok, simpan status `active`,
      tolak tipe blok tak dikenal, pratinjau mengembalikan HTML.
- [ ] Suite penuh hijau, Pint bersih.

---

## 4. Catatan risiko

- **Isi berblok + translatable** berarti JSON di dalam JSON. `HasTranslatable`
  menulis nilai array ke locale aktif; jangan mengirim string JSON mentah dari
  form (normalisasi dulu lewat `ValidContentBlocks`, seperti di `PageController`).
- Jangan mengubah `blocks/*` yang lama: halaman statis dan pratinjau admin
  memakainya. Varian `detail` harus aditif.
- `full_content` lama (`[{"type":"paragraph", ...}]`) memakai tipe `paragraph`
  yang **tidak ada** di registry, jadi blok itu dibuang diam-diam oleh renderer.
  Saat menulis isi baru, pakai tipe `text`.
- Setelah mengubah setelan/isi, bersihkan cache bila ada fragmen yang di-cache;
  halaman detail saat ini tidak memakai `ContentCache`, tetapi `php artisan cache:clear`
  tetap aman setelah perubahan manual.

---

## 5. Yang sudah dikerjakan (P0)

- `ServiceController` sekarang menyimpan `content_blocks` lewat
  `ValidContentBlocks`, dengan daftar tipe yang dibatasi ke
  `text, heading, list, image, divider, accordion, stats` — blok tata letak
  seperti `hero`/`cta` sengaja ditolak karena tidak muat di kolom prosa.
- Form layanan memakai ulang `<x-admin.block-editor>` (kini punya prop `name`
  dan `previewUrl`) plus endpoint `admin.services.preview`.
- `BlockRenderer::render($blocks, 'detail')` dengan view `blocks/detail/*` yang
  hanya mengeluarkan isi, tanpa pembungkus `max-w-7xl`.
- Dua tipe blok baru: `heading` (H2/H3) dan `list` (satu item per baris).
- Bug status diperbaiki di form layanan dan form studi kasus; validasi memakai
  `Rule::enum(Status::class)` sehingga nilai `published` yang tidak ada di enum
  tidak lagi bisa masuk.
- `ServiceContentSeeder` mengisi 7 blok (5 paragraf + 1 subjudul + 1 daftar)
  untuk keenam layanan dalam `id` dan `en`.
- `CaseStudyContentSeeder` melampirkan `featured_image` (dari aset abstrak
  `images/home/*.webp`) dan menghubungkan ketiga studi kasus ke keenam layanan,
  supaya setiap halaman layanan menampilkan tiga kartu.
- Tes baru: simpan blok dan tampil di publik, form menampilkan status aktif yang
  benar, pratinjau memakai varian detail, tipe blok terlarang ditolak, status di
  luar enum ditolak.
- Suite penuh: 628 passed / 3677 assertions. Pint bersih.

Catatan yang masih terbuka:

- Isi EN ditulis sejajar dengan ID, tetapi setelah admin mengubah isi lewat
  dashboard, hanya locale aktif yang berubah. Tab bahasa ID/EN tetap P1.
- Tiga studi kasus kini terkait ke keenam layanan (18 relasi). Itu keadaan demo
  supaya baris kartu penuh; relasi sebenarnya diatur dari form studi kasus.
