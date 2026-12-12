# Checklist Isi Peluncuran — Situs Publik

Dokumen ini mencatat apa yang **masih berupa contoh** dan harus diganti klien
sebelum situs dinyatakan siap rilis. Aturannya: isi klien tidak dikarang. Angka,
nama, kutipan, dan teks legal baru dipasang setelah ada materi atau persetujuan
tertulis.

Semua penggantian dilakukan dari dashboard (`/admin`), bukan dari kode, kecuali
yang ditandai **kode**.

## 1. Yang masih contoh

| # | Item | Nilai saat ini | Diubah dari | Catatan |
|---|------|----------------|-------------|---------|
| 1 | Studi kasus 1 | PT Nusantara Manufaktur · 18 bulan · Rp 250 miliar · hasil 22% / 2,4× / 5 bulan | `/admin/case-studies` | Nama klien fiktif. |
| 2 | Studi kasus 2 | PT Arunika Pangan Sejahtera · 24 bulan · Rp 420 miliar · hasil +35% / 3 bank / 7 bulan | `/admin/case-studies` | Nama klien fiktif. |
| 3 | Studi kasus 3 | PT Cakrawala Niaga · 12 bulan · Rp 1,2 triliun · hasil NPL 3,8% → 1,9% / −18% / 6 minggu | `/admin/case-studies` | Nama klien fiktif. |
| 4 | Anggota tim | Budi Santoso, Aulia Rahayu, Citra Dewi, Dewi Lestari (bio menyebut 20 tahun pengalaman) | `/admin/team-members` | Nama dan bio fiktif; belum ada foto (sesuai aturan tanpa wajah AI). |
| 5 | Byline artikel | Akun contoh "Yahya Hadi Sinaga" (`jatmiko77@example.com`) | `/admin/blog-posts` (pilih Penulis) | Nama penulis tampil di halaman artikel dan kartu blog. Akun baru dibuat oleh developer; belum ada layar pengguna. |
| 6 | Metrik hero | Rp 2T+, 15+, 92% | `/admin/home-settings` (sakelar) | **Default mati**; hanya dinyalakan setelah sign-off tertulis. Nilainya ada di `config/site.php` (**kode**). |
| 7 | Strip bank mitra | 5 nama bank | `/admin/home-settings` (sakelar) | Sama seperti metrik: default mati, menunggu konfirmasi kemitraan. |
| 8 | Halaman Privasi & Syarat | Template dengan `[ISI OLEH PENASIHAT HUKUM]` | `/admin/pages` | Teks legal wajib dari penasihat hukum. |
| 9 | Checkbox persetujuan Kontak | Mengacu ke Kebijakan Privasi | `/admin/contact-settings` | Nyalakan setelah teks Privasi final, agar tautannya tidak menunjuk placeholder. |
| 10 | Gambar studi kasus | Aset abstrak `images/home/*.webp` | `/admin/case-studies` | Stand-in desain; ganti dengan visual proyek bila tersedia. |

## 2. Data yang dibutuhkan per item

**Studi kasus** (satu formulir per studi kasus):
- Nama klien yang boleh dipublikasikan (atau "Klien institusi keuangan" bila anonim).
- Durasi proyek dan nilai proyek (format tampil, mis. "Rp 250 miliar").
- 2–3 hasil terukur: label + nilai (mis. "Biaya modal" → "−22%").
- Cerita 4 paragraf: situasi, yang kami lakukan, keputusan, hasil.
- Bahasa Inggris untuk semua field di atas (tab EN).
- Status: `active` hanya setelah disetujui.

**Anggota tim** (satu formulir per orang):
- Nama lengkap, jabatan, bio 1–3 kalimat, dan foto asli (bukan wajah AI).

**Artikel**:
- Nama penulis yang ingin ditampilkan, atau putuskan byline memakai nama firma.
- Bila memakai nama orang: minta developer membuat akun penulis (belum ada layar
  pengguna), lalu pilih akun itu di kolom Penulis pada form artikel.
- Judul SEO dan deskripsi SEO opsional; kosong berarti memakai judul/ringkasan.

**Metrik & bank mitra**:
- Angka final + dasar perhitungannya (mis. "Rp 2T+" = total fasilitas yang
  difasilitasi sejak 2021).
- Daftar bank mitra yang menyetujui namanya ditampilkan.

**Legal**:
- Teks Kebijakan Privasi dan Syarat & Ketentuan final dari penasihat hukum.
- Kalimat checkbox persetujuan di formulir Kontak.

## 3. Dampak teknis saat isi diganti

- **Slug studi kasus** saat ini dipakai harness performa:
  `/case-studies/case-study-1`. Bila slug diganti, perbarui
  `tools/perf/budgets.json` (daftar `pages` dan blok `overrides`) agar audit
  tetap mengukur halaman yang benar. Tambahkan juga redirect 301 dari URL lama
  bila halaman sudah pernah terindeks.
- **Menghapus record contoh** dilakukan lewat tombol Hapus di dashboard. Jangan
  menghapus lewat SQL: media di koleksi model ikut dibersihkan oleh aplikasi.
- Setelah mengganti isi, jalankan audit performa dan aksesibilitas ulang pada
  halaman yang berubah (target tetap: performance 95, LCP 2500 ms, 250 kB;
  pengecualian hanya yang tertulis di `budgets.json`).
- Bila byline diganti ke user baru, periksa ulang `/blog` dan halaman artikel:
  nama penulis diambil dari relasi `author`.

- **Logo header** memakai `app/public/images/logo-primary.svg` (salinan
  teroptimasi dari `brand-identity/logo/logo-primary.svg`; koordinat dibulatkan
  ke satuan dan ditulis relatif, tampilannya identik). Untuk mengganti logo,
  ganti berkas itu — teks alternatif tetap dipegang `aria-label` tautan, jadi
  jangan menambahkan `alt` pada gambar. Tidak ada logo khusus mode gelap: situs
  publik tidak punya sakelar tema, dan `<img>` tersembunyi tetap diunduh.
- **Menu utama** diedit dari `/admin/main-menu`: label ID/EN per item, tautan
  (halaman situs, halaman CMS, URL luar, atau daftar layanan otomatis), sub-menu
  satu tingkat, dan urutan. Header desktop dan dialog mobile membaca struktur
  yang sama. "Kembalikan menu bawaan" menghapus baris kustom sehingga menu
  bawaan (Beranda, Layanan, Studi Kasus, Wawasan, Tentang) kembali. Bila tidak
  ada baris tersimpan, situs memakai menu bawaan itu.

## 4. Checklist rilis teknis

1. `php artisan migrate` — menambah `pages.excerpt` dan tabel `media_assets`.
2. `php artisan db:seed --class=LegalPageSeeder` — membuat baris halaman
   Privasi & Syarat. Saat ini halaman itu hanya ada di DB pengembangan, jadi
   tanpa seeder ini `/privacy` dan `/terms` akan 404 di produksi. Seeder
   melewati dirinya sendiri bila tabel `users` kosong, jadi buat akun admin
   dulu (`app/deploy/oracle-cloud.md` langkah 5). Isinya tetap placeholder
   `[ISI OLEH PENASIHAT HUKUM]` sampai teks final masuk.
3. `npm run build` — aset admin & publik.
4. `php artisan view:clear && php artisan config:clear`.
   Panduan server lengkap (Oracle Cloud, Nginx, TLS, backup):
   `app/deploy/oracle-cloud.md`.
5. Seeder demo **tidak** dijalankan di produksi. `DatabaseSeeder` hanya memanggil
   `LocalAdminSeeder`, dan seeder itu berhenti sendiri di luar `local`/`testing`.
6. Periksa `/sitemap.xml` dan `/robots.txt` setelah slug final.
7. Jalankan suite (`php artisan test`) dan audit performa sebelum merge ke
   `main`.

## 5. Keputusan yang menunggu klien

- [ ] Tiga studi kasus: pakai nama klien asli, anonim, atau sembunyikan seluruh
      bagian studi kasus sampai ada studi kasus nyata.
- [ ] Metrik hero dan strip bank mitra: angka/daftar final, atau biarkan mati.
- [ ] Tim: nama, jabatan, bio, dan foto asli (atau sembunyikan bagian tim).
- [ ] Byline artikel: nama penulis sungguhan atau nama firma.
- [ ] Teks legal final + kalimat persetujuan Kontak.
