# Content Review — Task 4.3

Tanggal: 2026-12-08
Metode: audit DB dev, crawl 68 halaman publik (ID + EN) dengan Chromium,
inspeksi seeders/lang, dan uji form kontak lewat browser sungguhan.

Laporan otomatis: `docs/qa/content-audit-latest.md` / `.json`
(`npm run qa:content`, 68 halaman, 0 hard failure).

## Status CMS

| Entitas | Total | Active | meta_title | meta_description | EN lengkap |
|---|---:|---:|---:|---:|---:|
| Page | 1 | 1 | 1 | 1 | 1 |
| Service | 6 | 6 | 6 | 6 | 6 |
| Case Study | 3 | 3 | 3 | 3 | 3 |
| Blog Post | 4 | 4 | 4 | 4 | 4 |
| Team | 4 | 4 | — (tanpa field SEO) | — | 4 |

Perubahan data:

- 4 Page residu uji (`test-01M…`, draft, judul "Test") dihapus. Tersisa 1 Page
  `about` yang sekarang CMS-driven.
- Seeder mengisi `meta_title`/`meta_description` ID + EN untuk seluruh
  Service, Case Study, Blog Post, dan Page `about`.
- `risk-advisory` dilengkapi: sebelumnya hanya judul ID dan dibuat manual;
  sekarang punya EN title, short description, dan meta lengkap.
- `php artisan media-library:regenerate` → 13/13 media, 25 file WebP conversion.
- Cache konten dibersihkan setelah seeding.

SEO yang terverifikasi di render: semua 68 halaman punya `<title>` dan
`meta description` tidak kosong, satu `<h1>`, dan tidak ada gambar rusak.

## Hasil uji form kontak (end-to-end aplikasi)

1. Form diisi dan dikirim lewat Chromium ke `POST /contact`.
2. Muncul pesan sukses "Terima kasih! Pesan Anda telah dikirim."
3. Row `contact_submissions` tersimpan dengan status `new`.
4. Email notifikasi ter-render di `storage/logs/laravel.log`
   (subject "New Contact Submission: Uji E2E Konten", penerima sesuai
   `MAIL_FROM_ADDRESS`).
5. Row uji dihapus kembali agar DB dev bersih.

Batas: `MAIL_MAILER=log`. Pengiriman SMTP nyata belum diuji karena belum ada
provider/relay; itu bagian konfigurasi deploy (4.4). Yang terbukti adalah
validasi, penyimpanan, dan pembentukan email di aplikasi.

## Peringatan yang tersisa

| Peringatan | Dampak | Tindakan |
|---|---|---|
| Nama klien `PT Contoh Nusantara` di 10 halaman | Terlihat seperti data demo | Ganti dengan nama asli (dengan izin) atau label anonim |
| Meta description identik di halaman listing blog, 4 kategori, 5 tag (ID & EN) | Sinyal SEO lemah | Beri deskripsi unik per kategori/tag (perubahan view/controller) |
| `<title>` `risk-advisory` sama di ID & EN | Duplikasi lintas locale | Wajar karena nama layanan sama; bisa diberi pembeda bila perlu |
| `full_content` Service tidak dirender di halaman detail | Editor bisa mengisi konten yang tidak tampil | Perbaiki view detail layanan sebelum konten panjang diisi |
| Kedalaman konten: service ±103–119 kata, case study ±132–140, blog ±152–183 | Konten tipis untuk SEO | Tambah isi editorial final |

## Klaim yang butuh persetujuan pemilik konten

Angka dan nama berikut sudah ada di kode/seed dan **belum diverifikasi**. Tidak
boleh dianggap final tanpa konfirmasi.

| Klaim | Lokasi | Status |
|---|---|---|
| `Rp 2T+` total pembiayaan terstruktur | Homepage metrics | Belum diverifikasi |
| `15+` bank & institusi mitra | Homepage metrics | Belum diverifikasi |
| `92%` tingkat persetujuan pengajuan | Homepage metrics | Belum diverifikasi |
| Bank Mandiri, BCA, BNI, CIMB Niaga, Maybank sebagai mitra | Homepage trust row | Butuh izin penggunaan nama |
| Nilai proyek Rp 250 miliar / 420 miliar / 1,2 triliun | 3 case study | Belum diverifikasi |
| Klien `PT Contoh Nusantara` | 3 case study | Placeholder |
| 4 profil tim (Budi Santoso, Aulia Rahayu, Citra Dewi, Dewi Lestari) | Team | Persona demo |
| Telepon `+62-21-1234-5678`, email `info@quananta.com`, alamat "Jakarta, Indonesia" | Homepage JSON-LD, halaman kontak | Perlu konfirmasi |

## Aset gambar

Struktur optimasi sudah berjalan (conversion WebP + `srcset` di blog), tetapi
sumber gambarnya masih placeholder:

- Foto tim: PNG 300×200 sintetis.
- Case study dan blog: gambar sintetis/`perf-*`.
- Tidak ada gambar asli brand, kantor, atau tim.

Upload aset final lalu jalankan `php artisan media-library:regenerate` sebelum
situs dianggap siap.

## Kesimpulan

Pekerjaan teknis 4.3 selesai: copy ID/EN terisi di CMS, SEO lengkap, halaman uji
dibersihkan, tautan/gambar diaudit, dan form kontak terbukti end-to-end di
aplikasi. Gate 4.3 **belum bisa dicentang penuh** karena keputusan konten masih
menunggu: verifikasi angka/klaim, izin nama bank, identitas tim, nama klien, dan
aset gambar final. Item tersebut tercantum di atas agar bisa diputuskan satu per
satu.
