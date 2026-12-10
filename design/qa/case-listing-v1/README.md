# Listing Studi Kasus v1 — Bukti QA di Blade

Tanggal: 9 Desember 2026
Branch: `redesign/public-site`
Sumber: `design/stitch/listing-cases/v1/score-a.md` (disetujui 4,58) →
`public/case-studies.blade.php`.
Server QA: `php -S 127.0.0.1:8123 -t public tools/perf/router.php`

Folder ini membuktikan render Blade dari layar yang disetujui: masthead navy,
strip filter ivory, grid kartu foto 3:2, pagination editorial, dan tiga state
(default, filter aktif, hasil kosong) di enam lebar. Angka diambil dari render
nyata, bukan perkiraan.

## Isi

| File | Isi |
|---|---|
| `measure.mjs` | Playwright: geometri section/H1/subjudul/filter/kartu/CTA + screenshot penuh, menulis `report.json` |
| `states.mjs` | State filter aktif dan hasil kosong di 1440/390, menulis `states.json` |
| `report.json` | Pengukuran 1440/1280/1024/768/390/360 (terang) |
| `report-dark.json` | Pengukuran yang sama dalam dark mode |
| `render-{1440,1280,1024,768,390,360}.png` | Render penuh, terang |
| `dark-{1440,1280,1024,768,390,360}.png` | Render penuh, dark mode |
| `state-filtered-{1440,390}.png` | `?q=Nusantara` — satu kartu, baris hasil, tautan hapus |
| `state-empty-{1440,390}.png` | `?q=zzzznothing` — state kosong + tautan hapus |
| `crop-cards-2x.png` | Crop kartu 2× untuk memeriksa ketajaman `card-frame` 640 px |

`measure.mjs` menerima `QA_BASE`, `QA_PATH`, `QA_WIDTHS`, `QA_DARK`, `QA_OUT`.
Pagination tidak muncul di data demo (3 studi kasus, 9 per halaman); markupnya
diuji di `PublicPageTest` dan diverifikasi manual dengan sepuluh record sementara
(tidak tersisa di database).

## Geometri akhir

| Metrik | 1440 | 1280 | 1024 | 768 | 390 | 360 |
|---|---|---|---|---|---|---|
| H1 | 64 | 64 | 48 | 40 | 36 | 36 |
| Hero padding | 88/72 | 88/72 | 88/72 | 64/56 | 64/56 | 64/56 |
| Filter | 1 baris | 1 baris | 1 baris | 1 baris (input melebar) | tumpuk | tumpuk |
| Grid | 3×373 | 3×373 | 2×472 | 2×344 | 1×350 | 1×320 |
| Foto | 373×249 | 373×249 | 472×315 | 344×229 | 350×233 | 320×213 |
| Baris CTA | sejajar | sejajar | sejajar per baris | sejajar per baris | per kartu | per kartu |
| Tinggi halaman | 1784 | 1784 | 2725 | 2646 | 3688 | 3713 |

Tidak ada overflow horizontal di lebar mana pun.

## Yang dibangun

- **Masthead navy** dengan H1 36/40/48/64 px, subjudul 20 px maks 680 px, dan
  hairline `footer-line` 56 px di bawahnya. Hero 88/72 di desktop, 64/56 di
  mobile — sama dengan angka ekspor yang disetujui.
- **Filter GET ivory**: input 360×48, select 280×48, tombol emas 92×48, tautan
  hapus dan baris `Hasil untuk "…"` (`aria-live`). Tanpa JavaScript.
  Di 641–1023 input `flex:1; min-width:0` sehingga tombol tidak lagi turun
  sendirian di 768 seperti di ekspor; di ≤640 ketiganya full width.
- **Grid kartu 3:2**: klien uppercase emas di atas judul (sesuai Home dan Detail),
  judul Merriweather 26 px `text-balance`, ringkasan 16 px clamp 3 baris,
  "Lihat detail" 16 px didorong `mt-auto` sehingga baris CTA sejajar.
  Foto memakai konversi `card-frame` 640×427 q65; kartu pertama preload +
  `fetchpriority="high"`, sisanya lazy.
- **Pagination** hanya saat `hasPages()`: hairline atas, label Indonesia
  "Sebelumnya / 1 / 2 / Berikutnya →", `aria-current="page"`.
- **Empty state**: "Belum ada konten." dengan tautan hapus hanya ketika ada
  kata kunci atau filter layanan.

## Deviasi sadar dari ekspor

| Ekspor | Port | Alasan |
|---|---|---|
| Container 24 px di 390 | 20 px | Container publik yang sudah dibekukan (`px-5`) |
| Tombol Cari turun ke baris 2 di 768 | Satu baris, input melebar | Cacat finish yang dicatat di `score-a.md` |
| CTA kartu tidak sejajar di 1440 (33 px) | Sejajar (`mt-auto`) | Cacat finish yang dicatat di `score-a.md` |
| `card-wide` 720×300 | `card-frame` 640×427 | Grid baru 3:2; band 2,4:1 meng-crop foto |
| Footer chrome specimen | Footer Blade beku | Chrome bukan bagian layar ini; judul layanan dari CMS |

## Performa dan aksesibilitas

- Lighthouse harness (simulated mobile, 3 run): **perf 95, LCP 2885 ms, CLS 0**,
  398 kB. Devtools throttling: perf 98, LCP 2263 ms.
- Override `/case-studies` diperketat menjadi perf 94 / LCP 3000 ms / 400 kB.
  Alasan tertulis di `app/tools/perf/README.md`. Default 244 kB tetap berlaku
  untuk halaman lain dan tidak mungkin dengan tiga foto.
- `node tools/a11y/run.mjs --path=/case-studies`: **0 axe violation, 78 focus
  stops, 0 tanpa indikator** — terang dan gelap.
- `php artisan test`: 638 lulus. PHPStan 0 error. Pint bersih.