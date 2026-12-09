# Home hero switches — Bukti QA di Blade

Tanggal: 9 Desember 2026
Branch: `redesign/public-site`
Sumber aturan: `design/stitch/home/v1/PORTING-NOTES.md` (layout/copy Home) +
`design/stitch/chrome/v1/PORTING-NOTES.md` (header/footer)
Server QA: `php -S 127.0.0.1:8123 -t public tools/perf/router.php`

Quananta masih firma baru: `Rp 2T+`, `15+`, `92%`, dan strip lima bank mitra
belum boleh tayang sebelum terbukti. Alih-alih menghapusnya dari kode, admin
sekarang punya empat sakelar di **Dashboard → Kelola Konten → Beranda**. Mati
berarti blok tidak dirender sama sekali; teks dan datanya tetap tersimpan dan
bisa dinyalakan lagi tanpa mengetik ulang. Semua sakelar **bawaannya mati**.

Folder ini membuktikan sakelar itu bekerja lewat form admin asli, dan mengukur
dampaknya ke hero di tiga lebar. Angka diambil dari render nyata.

## Isi

| File | Isi |
|---|---|
| `capture.mjs` | Playwright: login admin, set 6 kombinasi sakelar lewat form, tangkap admin + hero, tulis `report.json` |
| `report.json` | Geometri hero per kombinasi × lebar, jumlah metrik/kolom/bank, overflow, state admin |
| `admin-off-1440.jpg`, `admin-off-390.jpg` | Halaman admin saat semua sakelar mati (bawaan) |
| `admin-on-1440.jpg` | Halaman admin saat keempat sakelar hidup |
| `home-off-{390,1440}.jpg`, `home-all-{390,1024,1440}.jpg` | Hero tanpa blok bukti, dan dengan semua blok |
| `home-one-390.jpg`, `home-two-1440.jpg` | Satu metrik (mobile), dua metrik (desktop) |
| `perf-off.{md,json}` | Lighthouse 6 halaman saat bawaan mati (laporan yang dikirim) |
| `perf-all.{md,json}` | Lighthouse 6 halaman saat keempat sakelar hidup |

`capture.mjs` menulis di folder ini sendiri. `APP_DIR` / `BASE_URL` bisa
diarahkan bila aplikasi atau server tidak di lokasi bawaan.

## Bentuk halaman admin

- 4 sakelar: tiga metrik + satu strip mitra. `checkedByDefault: 0`.
- Tiap baris menampilkan nilai yang akan tayang (`Rp 2T+`), labelnya, dan badge
  `Aktif` / `Nonaktif`; strip mitra juga menampilkan kelima nama bank, sehingga
  admin melihat persis apa yang disembunyikan.
- Tanpa overflow di 390 (`overflow390: false`).
- Tidak ada skrip baru: sakelar memakai `peer` + `after:` Tailwind, bukan Alpine.

## Kombinasi sakelar (`report.json`)

| Kombinasi | 390 | 1024 | 1440 |
|---|---|---|---|
| `off` | 0 metrik | 0 | 0 |
| `one` (`15+`) | 1 metrik, 1 kolom | 1 kolom (stack) | 1 kolom |
| `two` (`Rp 2T+`, `92%`) | 2 metrik, 2 kolom | 1 kolom (stack) | 2 kolom |
| `three` | 3 metrik, 3 kolom | 1 kolom (stack) | 3 kolom |
| `partners` | 0 metrik, 5 bank | 5 bank | 5 bank |
| `all` | 3 metrik, 3 kolom + 5 bank | stack + 5 bank | 3 kolom + 5 bank |

Tidak ada `overflow: true` di semua kombinasi × lebar. Jumlah kolom mengikuti
jumlah metrik yang hidup (`grid-cols-1/2/3` + `desk:`), jadi satu metrik tidak
meninggalkan dua kolom kosong; pada 768–1024 metrik tetap menumpuk seperti Home
yang disetujui.

## Geometri hero (px)

| Kombinasi | Lebar | Teks | Foto | Hero |
|---|---:|---:|---:|---:|
| `off` | 390 | 459 | 438 | 1.057 |
| `off` | 1440 | 473 | 582 | 734 |
| `one` | 390 | 546 | 438 | 1.143 |
| `two` | 1440 | 610 | 582 | 794 |
| `all` | 390 | 570 | 438 | 1.303 |
| `all` | 1440 | 627 | 582 | 889 |

Foto tidak berubah ukuran di semua kombinasi; yang memendek/memanjang hanya
kolom teks, sesuai isi yang dirender.

## Performa

| Halaman | Sakelar | Perf | A11y | LCP | CLS | Byte | Audit gagal |
|---|---|---:|---:|---:|---:|---:|---:|
| `/` | bawaan (mati) | 97 | 100 | 2.421 ms | 0,000 | 240.739 B | 0 |
| `/` | semua hidup | 98 | 100 | 2.267 ms | 0,000 | 241.187 B | 0 |
| `/services` | — | 99 | 100 | 1.985 ms | 0,000 | 202.261 B | 0 |
| `/blog` | — | 99 | 100 | 1.974 ms | 0,000 | 202.737 B | 0 |
| `/case-studies` | — | 99 | 100 | 1.998 ms | 0,000 | 202.130 B | 0 |
| `/team` | — | 99 | 100 | 1.971 ms | 0,000 | 202.544 B | 0 |
| `/about` | — | 99 | 100 | 1.971 ms | 0,000 | 202.487 B | 0 |

0 pelanggaran budget, 0 strict failure di kedua keadaan. Baseline yang dijaga
(perf 97–98, a11y 100, CLS 0) tetap terpenuhi.

**Kenapa LCP bawaan 2.421 ms, bukan 2.267 ms.** Dengan blok bukti mati, kolom
teks hero memendek dan foto menjadi elemen LCP di ponsel (Lighthouse:
`H1 55.440 px²` → `IMG 74.400 px²`). Tanpa petunjuk prioritas, audit
`lcp-discovery-insight` gagal walau skornya tetap 97. A/B 3 run per keadaan
(server 8123, jadi angkanya untuk perbandingan relatif, bukan angka harness):

| Keadaan | `fetchpriority` | LCP (median) | `lcp-discovery-insight` |
|---|---|---:|---|
| bawaan mati | tanpa | 2.719 ms | gagal |
| bawaan mati | `high` | 2.715 ms | lolos |
| metrik hidup | `high` | 2.862 ms | n/a (LCP = H1) |
| metrik hidup | tanpa | 2.715 ms | n/a (LCP = H1) |

Jadi atribut itu dipasang **hanya saat tidak ada metrik yang dirender**
(`@if($metricCount === 0)`). Keadaan bawaan lolos audit tanpa biaya, dan begitu
klien menyalakan metrik, LCP kembali ke 2.267 ms — angka persis Gate 2 — karena
petunjuk itu berhenti bersaing dengan dua muka Merriweather yang dipakai H1.
`HomePageTest` mengunci kedua sisi kondisi ini.

Foto tetap eager tanpa `loading="lazy"` di semua keadaan. Byte Home praktis
tidak berubah: 240.739 B saat mati dan 241.187 B saat hidup (Gate 2: 240.754 B).
Teks yang tidak dirender hanya ±0,4 kB setelah gzip; yang berubah adalah elemen
LCP dan tinggi kolom teks, bukan berat halaman.

## Verifikasi lain

- `php artisan test`: 617 passed / 3.578 assertions (sebelumnya 607 / 3.530).
  `HomeSettingsTest` (8 tes): tamu ditolak, halaman memuat 4 sakelar mati,
  admin bisa menyalakan, mematikan tidak menghapus baris, menyalakan lagi
  memulihkan copy yang sama, simpan langsung membuang cache Home, editor boleh,
  key asing diabaikan. `HomePageTest` menambah: klaim tidak ada di markup
  bawaan, hanya metrik yang dipilih yang dirender, `fetchpriority` hanya saat
  metrik mati.
- `npm run lint`, `vendor/bin/pint --dirty`, `npx prettier --check
  resources/css/app.css`: bersih.
- Tangkapan admin menampilkan CSP console error. Itu bawaan halaman admin
  (`/admin/pages` menghasilkan error yang sama), bukan dari halaman ini; tidak
  ada skrip inline baru di `admin/home-settings/edit.blade.php`.

## Catatan porting

Metrik dan strip mitra tetap memakai `config('site.metrics.*')` dan
`lang/{id,en}/site.php`; sakelar hanya memutuskan apakah bloknya dirender.
Tidak ada copy yang diduplikasi ke tabel `settings` dan tidak ada nilai yang
di-hardcode di Blade. State dibaca sekali per request lewat
`HomeHeroSettings::current()` di dalam fragmen `ContentCache` Home, dan
`HomeSettingsController` memanggil `ContentCache::bump()` setelah menyimpan.
