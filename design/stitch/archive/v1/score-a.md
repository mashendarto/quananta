# Score — Arsip taksonomi v1

Tanggal: 10 Desember 2026
Prompt: `design/prompts/archive-v1.md` (blok A; blok B 390 tidak dijalankan)
Artefak: `./desktop.html`, `./desktop.render.html`, `./images/`, `./measure.mjs`,
`./report.json`, `./render-1440.png` … `./render-360.png`,
`./crop-strip-*.png`, `./crop-h1-390-*.png`.

Breakpoint diperiksa: 1440 / 1280 / 1024 / 768 / 390 / 360.
Layar yang dinilai: desktop 1440 (blok A). Nilai mobile 390 di bawah adalah
perilaku responsif bawaan ekspor Stitch, bukan hasil blok B.

Catatan render: `desktop.html` masih memakai hotlink Stitch untuk tiga foto.
`desktop.render.html` menggantinya dengan `insight-1..3-card.webp` yang sama
dipakai listing Wawasan, supaya bisa diukur; alamat asli tetap tersimpan di
`data-stitch-original-src`. Urutan foto cocok dengan prompt (lengkung → ruang
rapat → menara kaca), jadi tidak ada duplikasi seperti pada sampel listing.

## Ringkasan

Empat section sesuai urutan inventaris §6: `page-hero`, `post-grid`,
`pagination` (ada, `hidden`), `taxonomy-strip`. Empty state ada di dalam grid
dengan atribut `hidden`. Tidak ada section tambahan, tidak ada `href="#"`,
tidak ada teks baru di luar copy deck dan state tersembunyi. Header hanya
berbeda pada state aktif nav ("Wawasan" semibold + garis emas 2 px, "Semua
Wawasan" `aria-current="page"`). Tinggi halaman 1.869 px di 1440 — sama dengan
`/blog` tanpa unggulan, sesuai desain.

| Pemeriksaan | Hasil |
|---|---|
| Section | 4/4, urutan benar |
| Copy antarmuka | 100% sesuai `02-copy-deck.md` §6 dan data terbit saat ini |
| Satu H1 | ya, "Topik: manajemen-risiko", 1 baris sampai 390 |
| Layout | konten penuh 1184, tanpa sidebar, tanpa CTA band |
| Grid | 3 kolom 368 px (40/56), tiga artikel urutan CMS |
| Strip | 4 kategori + 6 topik, tanpa jumlah, satu tautan aktif |
| State | empty `hidden`, pagination `hidden`, tidak tampil |
| Overflow 360/390 | tidak ada (`scrollWidth` = viewport) |

## Pengukuran

| Metrik | Target | 1440 | 1024 | 768 | 390 |
|---|---|---|---|---|---|
| H1 | 64 / 48 / 40 / 36 | 64 px, 1 baris | 48, 1 | 40, 1 | 36, 2 |
| Hero | 88+32 / 72 | 294 px | 277 | 268 | 271 |
| Tautan kembali | 15 px, 44 px | 44 | 44 | 44 | 44 |
| Kolom grid | 3 / 2 / 1 | 368×3 | 468×2 | 340×2 | 342×1 |
| Foto | 16:9, border 1 px | 368×207 | 468×263 | 340×191 | 342×192 |
| Judul kartu | 24 px | 24, 2 baris | 24, 2 | 24, 3/2/2 | 24, 3/2/2 |
| Ringkasan | 16 px, ≤3 baris | 16, 2/2/3 | 16, 2/2/2 | 16, 3/3/3 | 16, 3/3/3 |
| Tautan "Baca" | 44 px, sejajar | 44, sejajar (874) | 44 | 44 | 44 |
| Strip | 2 blok sebaris | 1fr/1.35fr, gap 64 | bertumpuk | bertumpuk | bertumpuk |
| Pagination / empty | `hidden` | ya / ya | ya | ya | ya |

Jarak vertikal di 1440: hero 88/32 + 44 + 28 + 64 + 48 + garis 1 + 72, section
grid 72/64, foto→tanggal 20, tanggal→judul 10, judul→ringkasan 12, ringkasan→
"Baca" 16, hairline strip 1 px + 48, label→tautan 12, antarbaris tautan 8.

## Responsif

- 1440/1280: tiga kolom, "Baca →" ketiga kartu tepat sejajar di baris 874.
- 1024: dua kolom (sesuai aturan prompt: tiga kolom hanya ≥1025).
- 768: dua kolom; strip turun menjadi dua blok bersusun, semua tautan masuk
  satu baris per blok.
- 390/360: satu kolom; H1 dua baris ("Topik:" / "manajemen-risiko") tanpa
  baris yatim; strip bertumpuk; tidak ada overflow di 360.
- Kartu ketiga jatuh sendiri di baris kedua pada 601–1024. Itu perilaku
  bawaan grid dua kolom untuk jumlah ganjil — sama dengan `/blog` — dan
  jumlah artikel dikendalikan CMS, jadi diterima, bukan cacat desain.
- Chrome 768/360 pada ekspor ini membungkus nav desktop menjadi dua sampai
  tiga baris. Itu artefak ekspor Stitch, bukan desain: chrome beku dipakai
  ulang dari partial Blade saat port.

Tiga hal yang dibereskan saat port (CSS dan markup saja, sudah diukur, jadi
tidak perlu putaran Stitch baru):

1. Strip di 1440 membungkus 3+1 kategori dan 5+1 topik, menyisakan satu item
   yatim di baris kedua tiap blok — terlihat seperti baris rusak di bagian
   paling menonjol halaman ini. Target: kolom tetap saat port, kategori 2
   kolom (2+2) dan topik 3 kolom (3+3) di ≥601 px.
2. Jarak label→tautan di strip 12 px, bukan 20 px seperti spesifikasi; label
   "KATEGORI"/"TOPIK" menempel ke daftar. Target 20 px.
3. Dua elemen membawa `aria-current="page"` (tautan "Semua Wawasan" di dropdown
   dan tautan topik aktif). Pembaca layar akan mengumumkan dua halaman aktif.
   Target: hanya tautan taksonomi yang memakai `aria-current="page"`; dropdown
   tetap tautan biasa dan trigger "Wawasan" yang menandai seksi.

## Aksesibilitas

- axe-core penuh di 1440/1024/768/390: **0 violations**, 37 passes.
- Dua incomplete yang sama dengan halaman lain: `aria-prohibited-attr` pada
  `.lang-switcher` (chrome beku) dan `color-contrast` pada panah "Baca →"
  (glyph non-teks, false positive yang sudah dikenal).
- Satu H1; H2 hanya di strip ("Kategori"/"Topik"); judul kartu H3 tanpa
  lompatan. Alt gambar = judul artikel. Strip ber-`aria-label`, pagination
  ber-`aria-label`, tautan aktif bertanda `aria-current`.
- Kontras: emas `#7A6608` di putih 5,63:1, muted `#5B6472` 5,98:1,
  footer-muted di ink 8,12:1 — semua lolos AA. Tanggal memakai gold-text,
  bukan emas `#D4A843`.
- Target sentuh: semua tautan 44 px di semua lebar.

## Temuan

| # | Temuan | Dampak | Tindakan |
|---|---|---|---|
| 1 | Strip membungkus 3+1 dan 5+1 di 1440 | Daya tarik | Kolom tetap 2/3 saat port (≥601) |
| 2 | Jarak label→tautan strip 12 px, spesifikasi 20 px | Hierarki | 20 px saat port |
| 3 | Dua `aria-current="page"` pada satu halaman | Aksesibilitas | Hanya tautan taksonomi yang aktif |
| 4 | Kartu ketiga menggantung di grid dua kolom (601–1024) | Responsif | Diterima: jumlah artikel dari CMS, sama dengan `/blog` |
| 5 | Nav/footer membungkus di 768/360 pada ekspor Stitch | Artefak | Chrome beku dari partial Blade; tidak dinilai |

Tidak ada temuan yang membatalkan struktur, copy, atau kontrak visual.

## Skor

| Dimensi | Bobot | Nilai | Kontribusi | Catatan |
|---|---|---|---|---|
| Struktur | 20% | 5,0 | 1,00 | 4 section, semua slot, empty + pagination disiapkan, copy 100% |
| Daya tarik | 25% | 4,5 | 1,13 | Masthead besar + grid tanpa bingkai + strip indeks; hanya wrap strip yang mengganggu |
| Hierarki | 15% | 4,5 | 0,68 | H1 → tanggal → 24 → 16 → "Baca"; label strip terlalu rapat ke daftar |
| Brand | 15% | 5,0 | 0,75 | Token tepat, emas hanya aksen teks gelap, tanpa pil/shadow/radius |
| Responsif | 10% | 3,5 | 0,35 | 0 overflow; kartu 2+1 menggantung dan strip turun terlalu dini |
| Aksesibilitas | 10% | 4,5 | 0,45 | axe 0; heading tanpa lompatan; `aria-current` ganda |
| Porting | 5% | 5,0 | 0,25 | Token `:root`, `data-section`, markup kartu identik, CSS polos tanpa JS |
| **Total** | 100% | | **4,60 / 5** | |