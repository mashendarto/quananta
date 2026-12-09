# Listing Layanan v2 — Bukti QA di Blade

Tanggal: 9 Desember 2026
Branch: `redesign/public-site`
Sumber aturan: `design/stitch/listing-services/v2/score-a.md` (A2 disetujui,
4,45 + daya tarik 4,5) dan `design/stitch/home/v1/PORTING-NOTES.md` (skala H1,
container, token).
Server QA: `php -S 127.0.0.1:8123 -t public tools/perf/router.php`

Halaman `/services` naik dari **3,90** (v1) ke **4,45** di Stitch. Folder ini
membuktikan render Blade-nya: struktur 5 section, indeks editorial 6 baris,
band foto 3:1, pencarian server-side yang tetap bekerja tanpa JavaScript, dan
tiga state (default, hasil, kosong) di empat lebar. Angka diambil dari render
nyata, bukan perkiraan.

## Isi

| File | Isi |
|---|---|
| `measure.mjs` | Playwright: geometri section/H1/subjudul/gambar/baris + screenshot penuh, menulis `report.json` |
| `states.mjs` | State pencarian, hasil kosong, dark mode, dan 360 px |
| `report.json` | Pengukuran 1440/1024/768/390 (bahasa Indonesia) |
| `render-{1440,1024,768,390}.jpg` | Render penuh, terang |
| `render-{1440,390}-dark.jpg` | Render penuh, dark mode |
| `render-360.jpg` | Lebar minimum yang didukung |
| `search-{1440,390}.jpg` | `?q=bank` — 2 hasil, baris "Hasil untuk", tautan hapus |
| `empty-{1440,390}.jpg` | `?q=zzzzz` — state kosong |

`measure.mjs` menulis di folder ini sendiri; `QA_PATH`, `QA_WIDTHS`, `QA_DARK`,
dan `QA_OUT` bisa diarahkan.

## Yang dibangun

- **Masthead asimetris 7/5** di ≥1025: H1 7 kolom, subjudul 4 kolom mulai
  kolom 9, keduanya berakhir di baseline yang sama; hairline `#24324D` 48 px
  di bawah grid. Di bawah 1025 menumpuk (H1 lalu subjudul, gap 16 px).
- **Search strip ivory** 36/36: input 480×48 (radius 2 px) + `Cari →` sebagai
  text link emas, bukan blok. Form `GET` sungguhan, jadi Enter dan tanpa JS
  tetap bekerja; state aktif menampilkan "Hapus pencarian" dan baris
  `Hasil untuk "…"` dengan `aria-live="polite"`.
- **Band foto dekoratif**: 1184×395 (3,00) di desktop, 16:9 di <768, contained
  di dalam container, `alt=""`, `width`/`height` dikunci, tanpa teks/orang/logo.
  Aset: `public/images/services/index-band.webp` (1200×400, 40 kB), crop 3:1
  dari `case-3-card.webp` yang sudah dipakai Home — bukan hotlink Stitch.
- **Indeks editorial**: 6 baris, hairline atas, nomor emas 13 px tabular,
  judul serif 30/26/22 px, deskripsi 17 px maks 46ch, tautan aksi 16 px
  underline offset 4 px. Grid 6/6 dengan gap 48 px (32 px di 768–1024),
  menumpuk di <768. Penutup garis emas 48×2, 24 px di bawah baris terakhir.
- **Empty state** sebagai section sendiri: "Belum ada konten." + tautan hapus
  (hanya saat ada kata kunci).

## Deviasi sadar dari ekspor A2

| Ekspor A2 | Port | Alasan |
|---|---|---|
| H1 56 px di semua ≥768 | 56 / 48 (1024) / 40 (768) / 36 (<768) | Skala H1 Home yang sudah dibekukan |
| Hero 12 kolom sampai 768 | 12 kolom hanya ≥1025, menumpuk di bawahnya | Di 768 subjudul jadi 4 baris 219 px dan mulai 56 px di atas H1 |
| Tautan aksi 15 px | 16 px | 15 px kalah dari judul 30 px (catatan 3 di `score-a.md`) |
| Garis penutup 80 px dari tautan | 56 px (24 px dari baris + padding 32) | Garis terasa lepas (catatan 4) |
| Foto hotlink `lh3.googleusercontent.com` | WebP lokal 3:1 | URL Stitch butuh sesi; aset harus self-host |
| `loading="lazy"` pada band | eager + `preload` + `fetchpriority="high"` | Band adalah elemen LCP di mobile; lazy membuat audit `lcp-discovery` gagal |
| Padding 24 px di ≤1024 | 20 px mobile / 24 px md / 48 px desk | Sama dengan container Home dan chrome yang beku |
| Footer `2fr repeat(4,1fr)` | Partial footer beku | Footer tidak digambar ulang per halaman |

## Geometri (px, `report.json`)

| Lebar | H1 | Sub | Hero | Search | Band | Grid | Baris | Judul | Deskripsi | Rule | Doc |
|---:|---:|---:|---:|---:|---:|---:|---:|---:|---:|---:|---:|
| 1440 | 56 | 20 | 261 | 120 | 459 | 1.461 | 211 | 30 | 501 | 48×2 | 2.895 |
| 1024 | 48 | 20 | 298 | 120 | 389 | 1.461 | 211 | 26 | 472 | 48×2 | 3.247 |
| 768 | 40 | 20 | 291 | 120 | 304 | 1.489 | 211 | 26 | 344 | 48×2 | 3.303 |
| 390 | 36 | 17 | 272 | 172 | 261 | 1.722 | 246 | 22 | 350 | 48×2 | 3.905 |

Tidak ada `overflow-x` di 360–1440. H1 dan subjudul berjarak tepat 16 px di
≤1024. Di ≥768 setiap baris 211 px dan tautan aksi rata di kolom yang sama
(selisih antar-baris 211 px); di 390 baris memanjang hanya saat judul atau
deskripsi perlu 2–3 baris. Foto selalu 3:1 di ≥768 dan 16:9 di 390.

## State pencarian

| State | Section | Tinggi 1440 | Tinggi 390 |
|---|---|---:|---:|
| Default | hero · search · band · grid | 261 · 120 · 459 · 1.461 | 272 · 172 · 261 · 1.722 |
| `?q=bank` | idem, 2 baris + results line | 261 · 159 · 459 · 616 | 272 · 211 · 261 · 685 |
| `?q=zzzzz` | hero · search · band · **empty-state** | 261 · 159 · 459 · 252 | 272 · 211 · 261 · 252 |

Pencarian memfilter `title + short_description` di server; nomor baris
mengikuti hasil yang tersisa. `/en/services` juga diukur: tidak ada overflow,
tidak ada baris yang bertabrakan; judul Inggris terpanjang
("International Trade Transactions") menjadi 2 baris di 390 (baris 272 px).

## Aksesibilitas

- axe-core (WCAG 2.0/2.1 A+AA + best-practice): **0 violation** di
  `/services` 1440 dan 390, state hasil, state kosong, dan dark mode.
- Tab walk Lighthouse/axe harness: **78 stop, 0 tanpa indikator fokus**.
- Struktur: satu `h1`, `h2` per layanan di dalam `ol`/`li`, `role="search"`
  pada form, label `sr-only`, `aria-live` pada baris hasil, `aria-hidden` pada
  panah dan garis penutup, `alt=""` pada band dekoratif.
- `aria-current="page"` hanya di tautan **Semua Layanan** saat berada di
  listing; trigger dropdown tetap `<button aria-expanded aria-haspopup>`.
  Halaman detail tetap menandai "Semua Layanan" (konvensi chrome beku; test
  `FormAndNavAccessibilityTest` mengunci perilaku ini).
- Dark mode: `#0B1120` untuk canvas, hairline `#24324D`, emas `#D4A843`;
  kontras teks emas di ivory 5,3:1 dan di night 8,7:1.

## Performa (Lighthouse, median 3 run, mobile 412×823)

| Halaman | Perf | A11y | LCP | CLS | Byte | Audit gagal |
|---|---:|---:|---:|---:|---:|---:|
| `/` | 97 | 100 | 2.426 ms | 0,000 | 235 kB | 0 |
| `/services` | 97 | 100 | 2.444 ms | 0,000 | 238 kB | 0 |
| `/blog` | 99 | 100 | 1.976 ms | 0,000 | 198 kB | 0 |
| `/case-studies` | 99 | 100 | 1.994 ms | 0,000 | 198 kB | 0 |
| `/team` | 99 | 100 | 1.974 ms | 0,000 | 198 kB | 0 |
| `/about` | 99 | 100 | 1.991 ms | 0,000 | 198 kB | 0 |

Baseline `/services` sebelum redesign: 99 / 202 kB / LCP 1.985 ms. Halaman baru
menambah satu foto 40 kB dan satu permintaan, dan foto itu kini menjadi elemen
LCP di mobile — jadi angkanya bergerak ke profil yang sama dengan Home
(2.426 ms pada run yang sama), bukan ke profil halaman teks. Semua tetap di
bawah budget (perf 95, LCP 2.500 ms, byte 244 kB) dan seluruh audit lulus.

`preload` + `fetchpriority="high"` memang perlu: tanpanya LCP sempat 2.456 ms
pada run tunggal karena band baru ditemukan setelah CSS render-blocking
selesai. Menurunkan prioritas foto (mis. `loading="lazy"`) membuat audit
`lcp-discovery` gagal; menghapus foto mengembalikan LCP teks tetapi juga
menghapus elemen desain yang diminta. Trade-off ini dicatat, bukan disembunyikan.

## Cara mengulang

```bash
cd app
php -S 127.0.0.1:8123 -t public tools/perf/router.php
node ../design/qa/services-listing-v1/measure.mjs
node ../design/qa/services-listing-v1/states.mjs
node tools/perf/run.mjs            # 3 run, median
node tools/a11y/run.mjs --path=/services
```