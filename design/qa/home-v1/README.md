# Home v1 — Bukti QA di Blade

Tanggal: 9 Desember 2026
Branch: `redesign/public-site`
Sumber aturan: `design/stitch/home/v1/PORTING-NOTES.md` (layout/copy Home) +
`design/stitch/chrome/v1/PORTING-NOTES.md` (header/footer)
Server QA: `php -S 127.0.0.1:8123 -t public tools/perf/router.php`

Folder ini membuktikan layar Home yang disetujui (skor A 4,25 + B 4,35) sudah
hidup di Blade. Semua angka diambil dari render nyata lewat
`capture.mjs`, bukan diperkirakan.

## Isi

| File | Isi |
|---|---|
| `capture.mjs` | Playwright: 6 lebar + mode gelap, axe kontras terang/gelap, tulis `report.json` |
| `report.json` | Tinggi halaman, padding section, baris H1/CTA, overflow, rasio hero, jumlah kartu, error konsol, hasil axe |
| `home-{360,390,768,1024,1280,1440}.jpg` | Tangkapan penuh tiap lebar |
| `home-390-dark.jpg`, `home-1440-dark.jpg` | Mode gelap |

`capture.mjs` menulis di folder ini sendiri. `APP_DIR` bisa diarahkan bila
aplikasi tidak berada di `~/WebApp/Quananta/app`.

## Checklist porting

| Butir (`PORTING-NOTES.md` §14) | Hasil |
|---|---|
| H1 maksimal 4 baris, tanpa baris satu kata | 4 baris di 360–1440; baris terakhir "Produk Keuangan." (2 kata) |
| Hero 7/5 di 1024, 768, 1440; stack hanya <768 | 465/582 (0,80) di 1440; 272/340 di 768; 549/379 teks/gambar di 1024; stack di 360/390 |
| Tidak ada horizontal scroll 360–1440 | `overflow: false` di 6 lebar |
| 7 section, urutan & `data-section` sama | hero → methodology → services → case-studies → team → insights → cta-band |
| 0 penyimpangan copy; metrik dari config | Semua teks dari `lang/{id,en}/site.php`; angka dari `config('site.metrics.*')`; `HomePageTest` menjaga keduanya |
| Footer tidak wrap di 1024/1280/1440 | Lihat `../chrome-v1/` (grid 5 kolom baru aktif ≥1280) |
| Gambar lokal, resolusi cukup, alt, CLS < 0,1 | 6 aset di `public/images/home/`; tidak ada rujukan `design/`; hero 800×1071 untuk kotak terbesar 465×582; CLS 0,000 |
| Fokus keyboard terlihat terang & gelap | `npm run a11y`: 0 focus stop tanpa indikator |
| Dark mode kontras ≥4,5:1, gambar ber-hairline | axe `color-contrast`: 0 pelanggaran di terang **dan** gelap; semua gambar diberi `dark:ring-1` |
| Lighthouse a11y ≥95, tanpa serious/critical | a11y 100; 0 pelanggaran axe |

## Pengukuran (`report.json`)

| Lebar | Tinggi dok | H1 | CTA H2 | Hero (kotak) | Kartu L/K/T/W | Overflow |
|---|---|---|---|---|---|---|
| 360 | 10.155 | 4 | 2 | 320×400 | 6/3/4/3 | tidak |
| 390 | 10.104 | 4 | 2 | 350×438 | 6/3/4/3 | tidak |
| 768 | 11.411 | 4 | 2 | 272×340 | 6/3/4/3 | tidak |
| 1024 | 12.359 | 4 | 1 | 379×473 | 6/3/4/3 | tidak |
| 1280 | 6.969 | 4 | 1 | 465×582 | 6/3/4/3 | tidak |
| 1440 | 6.969 | 4 | 1 | 465×582 | 6/3/4/3 | tidak |

Di 1440 padding section: hero 88, methodology/services/case-studies/team/insights
120, cta-band 80 — sama dengan `desktop.html`. Tinggi total 6.969 px vs 6.993 px
di komp (−24 px). Tidak ada error konsol dan tidak ada gambar lazy yang gagal
decode di semua lebar.

## Penyimpangan sadar (dengan angka)

1. **Hero tanpa `fetchpriority="high"`.** Porting note meminta atribut itu, tetapi
   Lighthouse menetapkan LCP Home pada `<h1>`, bukan foto. A/B 3 run:
   dengan atribut 2.416 ms, tanpa atribut 2.268 ms (median). Atribut dihapus;
   foto tetap eager.
2. **CTA H2 `clamp(24px,6.9vw,30px)`.** Di 26 px, "Anda?" jatuh sendirian di
   baris ketiga pada 360. Pada 24,84 px (360) H2 menjadi 2 baris; 26,91 px di 390
   juga 2 baris; ≥1024 tetap 1 baris.
3. **Label metrik 3 baris di ≤375 px.** Kolom 1fr = 107 px (360) / 117 px (390);
   "TINGKAT PERSETUJUAN PENGAJUAN" butuh ±124 px untuk 2 baris pada 9,5 px +
   tracking 0,05em, jadi label ketiga menjadi 3 baris di 360 dan 390. Dua label
   lain 2 baris. Tidak ada overflow; blok label tetap rata dalam hairline.
   Target "maksimal 2 baris" hanya tercapai bila font diturunkan ke ±7,5 px
   (terlalu kecil) atau copy diubah (tidak boleh).
4. **Hero 800×1071, 22,7 kB.** Kotak render terbesar 465×582 px, jadi 800 px
   memberi rasio 1,72× (DPR 1–1,75); kualitas WebP 70. Ukuran turun dari 121 kB
   (JPEG awal) tanpa perubahan crop.
5. **Foto Home adalah aset statis, bukan lampiran media model.** Melampirkan foto
   ke `CaseStudy`/`BlogPost` membuat `/blog` (212 → 293 kB) dan `/case-studies`
   (188 → 406 kB, LCP 2.184 → 3.242 ms) memuat foto yang tidak pernah ada di
   layar itu — melanggar "jangan port layar yang belum disetujui" dan "baseline
   performa tidak boleh turun". Home memakai `config('site.home_media.*')`
   sebagai fallback; unggahan editorial tetap menang
   (`firstMediaUrl(...) ?: fallback`), jadi saat gate listing memasang foto,
   tidak ada perubahan template.
6. **Konversi media model dikembalikan.** Percobaan menurunkan `hero` 1600→1440
   dan kualitas 82→78 memecahkan kontrak `MediaConversionTest` (1600 px) dan
   tidak diperlukan lagi setelah foto Home tidak lagi lewat media library.
7. **`heading_line1` / `heading_line2`.** Dipakai hanya oleh Home untuk
   mematahkan CTA sebelum "pembiayaan"; halaman lain tetap memakai `heading`.
   Tidak ada duplikasi copy permanen — dua kunci itu jumlahnya = `heading`.

## Performa (`docs/perf/latest.md`)

| Halaman | Perf | A11y | LCP | CLS | TBT | Byte |
|---|---|---|---|---|---|---|
| `/` | 98 | 100 | 2.267 ms | 0,000 | 9 ms | 240.754 |
| `/services` | 98 | 100 | 2.133 ms | 0,000 | 0 ms | 201.856 |
| `/blog` | 99 | 100 | 1.972 ms | 0,000 | 0 ms | 202.333 |
| `/case-studies` | 99 | 100 | 1.994 ms | 0,000 | 0 ms | 201.726 |
| `/team` | 99 | 100 | 1.969 ms | 0,000 | 0 ms | 202.137 |
| `/about` | 99 | 100 | 1.971 ms | 0,000 | 0 ms | 202.083 |

0 pelanggaran budget, 0 strict failure. Anggaran byte 250 kB; sisa Home
**9,2 kB**. Rincian transfer Home: font 133,1 kB (Merriweather 400/700 + Figtree
400/500/600), script 56,9 kB (`bootstrap-*.js`, pre-existing), stylesheet 14,9 kB,
dokumen 12,6 kB (gzip), hero 22,9 kB. Baseline yang dijaga: perf 97–98, a11y 100,
LCP 2,1–2,3 s, CLS 0 — semua masih di dalam atau lebih baik.

`/blog` dan `/case-studies` kembali ke ukuran baseline (≈202 kB, 0 gambar) dan
LCP ≈2,0 s, sama seperti sebelum Gate 2.

> Sejak 9 Des 2026 metrik hero dan strip mitra punya sakelar admin dan
> bawaannya **mati**. Tabel di atas adalah keadaan semua blok hidup. Keadaan
> bawaan diukur ulang — LCP berpindah ke foto, 97 / 2.421 ms / 240.739 B — di
> `design/qa/home-settings-v1/README.md`.

## Verifikasi lain

- `php artisan test`: **607 passed / 3.530 assertions**, termasuk 12 tes
  `HomePageTest` (urutan section, `<br>` H1, metrik dari config, tautan
  layanan/kasus/wawasan, fallback inisial, fallback foto komp, unggahan
  editorial menang, tanpa rujukan `design/`, copy EN).
- `npm run a11y`: 0 pelanggaran axe, 0 focus stop tanpa indikator (semua halaman
  publik, ID + EN).
- `npm run lint` bersih; `vendor/bin/pint --dirty` bersih; `app.css` lolos
  Prettier.
- `npm run lighthouse` (mobile, simulasi): tabel di atas.

## Reproduksi

```bash
# terminal 1 — dari root repo
cd app && php -S 127.0.0.1:8123 -t public tools/perf/router.php

# terminal 2 — dari root repo
cd app && npm run build && php artisan view:clear
cd .. && node design/qa/home-v1/capture.mjs
cd app && npm run lighthouse && npm run a11y
```

Catatan: server `php -S` polos tidak mengaktifkan `zlib.output_compression`,
sehingga HTML mentah terlihat ±89 kB. Harness Lighthouse menyalakan kompresi dan
mengukur dokumen ±12,6 kB — pakai angka harness, bukan server polos.

## Untuk Gate 3 (listing Layanan)

- `design/prompts/listing-services-v1.md` sudah siap; jangan dijalankan sebelum
  Home lolos review.
- Bila kartu listing mulai memuat foto, putuskan pengiriman responsif (srcset,
  AVIF, rasio) di gate itu, lalu pindahkan `config('site.home_media.*')` menjadi
  lampiran media. Jangan mengaktifkan foto di `/blog` atau `/case-studies`
  sebelum layarnya disetujui.