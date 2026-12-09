# Score — Detail Artikel v1

Tanggal: 9 Desember 2026
Prompt: `design/prompts/detail-blog-v1.md` (blok A; blok B 390 belum dijalankan)
Artefak: `./desktop.html`, `./desktop.render.html`, `./images/`, `./measure.mjs`,
`./report.json`, `./render-1440.png` … `./render-360.png`, `./crop-hero.png`,
`./crop-body.png`, `./crop-related.png`, `./crop-related-1024.png`,
`./crop-mobile-hero.png`.

Breakpoint diperiksa: 1440 / 1280 / 1024 / 768 / 390 / 360. Blok B (mobile 390)
belum dijalankan.

Catatan render: `desktop.html` masih memakai hotlink Stitch untuk empat gambar.
`desktop.render.html` menggantinya dengan tiga foto Home (`insight-1..3-card.webp`)
supaya bisa diukur; alamat asli tetap tersimpan di `data-stitch-original-src`.
Karena prompt memakai foto insight pertama untuk cover **dan** kartu terkait
pertama, kedua slot itu memakai gambar yang sama. Di CMS nanti cover memakai
`featured_image` artikel dan kartu terkait memakai gambar artikel lain, jadi
duplikasi ini artefak sampel, bukan cacat desain.

## Ringkasan

Lima section sesuai urutan: `article-hero`, `cover`, `article-body`,
`related-posts`, `cta-band`. Tidak ada section tambahan, tidak ada
`href="#"`, tidak ada teks placeholder di luar state kosong yang `hidden`.
Header hanya berbeda pada state aktif nav (Wawasan aktif, Studi Kasus tidak);
footer identik byte dengan chrome yang dibekukan. Tinggi halaman 3.649 px di
1440.

| Pemeriksaan | Hasil |
|---|---|
| Section | 5/5, urutan benar |
| Copy antarmuka | 100% sesuai `02-copy-deck.md` §9 dan `lang/id/site.php` |
| Satu H1 | ya; 2 baris di 1440/1024/768, 4 baris di 390 |
| Cover | 720×405 (16:9), bukan full-bleed, tanpa caption |
| Kolom baca | 720 px di semua lebar ≥768; tidak ada teks selebar 1184 px |
| Prosa | lede 20/32 + 5 paragraf 18/31,5; 24 px antarparagraf |
| Tag & share | 3 tag teks bergaris bawah; LinkedIn + X ber-`aria-label` |
| Penulis | monogram 40 px tanpa foto; nama 16 px, afiliasi 14 px |
| State kosong | `.article-empty` ada, `hidden`, tidak tampil |
| Overflow 360/390 | tidak ada (`scrollWidth` = viewport) |

## Pengukuran

| Metrik | Target | 1440 | 1024 | 768 | 390 |
|---|---|---|---|---|---|
| H1 | 56 / 48 / 40 / 36 | 56 px, 2 baris | 48 px, 2 baris | 40 px, 2 baris | 36 px, 4 baris |
| Kolom baca | 720 | 720 | 720 | 720 | 342 (penuh) |
| Cover | 720×405 | 720×405 | 720×405 | 720×405 | 342×192 |
| Lede | 20 / 1,6 | 20/32 | 20/32 | 20/32 | 20/32 |
| Prosa | 18 / 1,75 | 18/31,5 | 18/31,5 | 18/31,5 | 18/31,5 |
| Tag | 44 px tinggi | 44 | 44 | 44 | 44 |
| Kartu terkait | 3 / 2 / 1 kolom | 373×378 | 304×370 | 344 | 342 |
| CTA | H2 40 | 380 px | 380 | 368 | 466 |

Jarak vertikal di 1440 semuanya tepat: 28 px H1→remah-balik, 24 px H1→meta,
72 px hero→cover, 48 px cover→lede, 40 px lede→prosa, 24 px antarparagraf,
40 px prosa→tag, 32 px tag→garis, 28 px garis→bagikan, 40 px bagikan→garis,
28 px garis→penulis; 72/80 px padding related; 20/10/16 px di dalam kartu.

## Responsif

- 1280 dan 1024: H1 tetap 2 baris, kolom 720 px, related tetap 3 kolom.
- 768: H1 40 px, kolom selebar kontainer (720), related 2 kolom per baris.
- 390/360: H1 36 px, cover penuh, prosa 18 px, related 1 kolom, CTA 466/495 px.
- Tidak ada overflow horizontal; semua tautan ≥44 px.

Dua hal yang belum rapi di layar sempit dan akan dibereskan saat port (blok B
sudah menuliskannya, jadi bukan putaran Stitch baru):

1. Di 390 H1 pecah menjadi empat baris dengan baris terakhir satu kata
   (“Pembiayaan”). Pada 31 px + `text-wrap: balance` judul ini menjadi tiga
   baris tanpa baris yatim.
2. Metadata masih satu baris flex yang membungkus (gap 32 px); blok B meminta
   dua baris bertumpuk dengan jarak 8 px. Lede juga masih 20 px (B: 18 px),
   padding body 40/72 (B: 32/64), H2 related 36 (B: 26), judul kartu 24
   (B: 22), dan paragraf 1,75 (B: 1,7).

## Aksesibilitas

- axe-core di 1440/768/390: **0 violations**, 38 passes.
- Satu H1; remah ber-`aria-label` dan `aria-current`; alt gambar deskriptif;
  tautan bagikan ber-`aria-label` “Bagikan di LinkedIn” / “Bagikan di X”;
  monogram `aria-hidden`; fokus terlihat 2 px emas.
- Tiga incomplete: `aria-prohibited-attr` pada `.article-tags` (`aria-label` di
  `div` tanpa role — label itu dibuang saat port) dan `.lang-switcher` (chrome
  beku), `color-contrast` pada panah “Baca →” (hanya glyph non-teks), dan
  `label-content-name-mismatch` pada “Bagikan di X” (nama aksesibel memuat teks
  yang terlihat; axe tidak bisa memastikannya untuk satu karakter).

## Temuan

| # | Temuan | Dampak | Tindakan |
|---|---|---|---|
| 1 | Di 1024 tautan “Baca” kartu 1–2 dan kartu 3 tidak sejajar (selisih 31 px) karena judul 3 vs 2 baris | Polish | Flex + `mt-auto` saat port, seperti listing |
| 2 | H1 390 empat baris, baris terakhir “Pembiayaan” | Tipografi | `clamp` 31→36 px + `text-balance` saat port |
| 3 | Nilai mobile menyimpang dari blok B (meta, lede, padding, H2, judul kartu) | Responsif | Terapkan blok B di Blade, bukan putaran Stitch |
| 4 | `aria-label` pada `div.article-tags` tidak valid | A11y | Buang label; tautan sudah menjelaskan diri |
| 5 | Cover dan kartu terkait 1 memakai foto yang sama | Konten sampel | Di CMS cover = `featured_image`; kartu = artikel lain |

Tidak ada temuan yang membatalkan struktur, copy, atau kontrak visual.

## Skor

| Dimensi | Bobot | Nilai | Kontribusi | Catatan |
|---|---|---|---|---|
| Struktur | 20% | 5,0 | 1,00 | 5 section, semua slot, copy dan geometri tepat; state kosong disiapkan |
| Daya tarik | 25% | 4,5 | 1,13 | Hero tipografis navy + kolom baca tenang; keluarga visual yang sama dengan detail studi kasus |
| Hierarki | 15% | 4,5 | 0,68 | Alur H1 → lede → prosa → tag → bagikan → penulis jelas; lede hanya 2 px lebih besar dari prosa |
| Brand | 15% | 4,5 | 0,68 | Token tepat; emas hanya aksen; remah “Blog” sesuai copy deck meski nav “Wawasan” |
| Responsif | 10% | 4,25 | 0,43 | Kontrak A lolos; H1 yatim dan meta belum bertumpuk di 390 (blok B) |
| Aksesibilitas | 10% | 4,5 | 0,45 | axe 0; target 44 px; fokus terlihat; satu incomplete milik desain |
| Porting | 5% | 4,5 | 0,23 | Token + `data-*` bersih; perlu CSS prosa, blok B, dan flex kartu |
| **Total** | 100% | | **4,58 / 5** | |

Gate: struktur 5/5 ✓ · aksesibilitas 4,5 ≥3 ✓ · total 4,58 ≥3,8 ✓ · ambang
proyek 4,5 ✓

## Keputusan

**APPROVE (4,58/5).** Lima catatan di atas diselesaikan saat port ke Blade; tidak
perlu putaran Stitch kedua. Blok B (mobile 390) tidak dijalankan karena nilai
mobile sudah tertulis di prompt dan akan diuji langsung di Blade.

Halaman ini menjadi acuan template detail artikel: hero navy tipografis, cover
720×405, kolom baca 720 px, dan band related ivory dengan tiga kartu 16:9.
