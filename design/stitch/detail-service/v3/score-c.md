# Score — Detail Layanan v3 (ronde 3, satu string)

**Status: DISETUJUI (4,56/5).** Ronde 3 hanya mengganti satu paragraf; tidak ada
perubahan desain lain. Skor ronde 2 (`../v2/score-b.md`) naik dari 4,46 ke 4,56
karena satu-satunya penyimpangan copy hilang.

Tanggal: 9 Desember 2026
Prompt: `design/prompts/service-detail-v3.md`
Artefak: `./desktop.html`, `./desktop.render.html`, `./report.json`,
`./measure-2.json`, `./probe.json`, `./render-1440.jpg` … `./render-390.jpg`,
`./crop-band.png`, `./crop-header.png`, `./crop-hero.png`.

## Diff terhadap ronde 2

| Pemeriksaan | Hasil |
|---|---|
| Node teks berubah | **1** — paragraf CTA band |
| Baris CSS berubah | **0** |
| Markup berubah | 0 elemen (hanya 3 URL gambar hotlink Stitch, token acak) |
| Header | 4.015 B, identik byte dengan chrome yang disetujui |
| Footer | 3.285 B, identik byte dengan chrome yang disetujui |
| Tinggi halaman | 3.083 px (tidak berubah) |

Teks baru: "Jadwalkan konsultasi gratis dengan tim ahli Quananta dan dapatkan
skema pembiayaan yang sesuai untuk bisnis Anda." — sama persis dengan
`lang/id/site.php` → `cta-band.subheadline`.

## Pengukuran (tidak berubah dari ronde 2)

| Metrik | Target | Hasil |
|---|---|---|
| `scrollWidth` 390 / 360 | = viewport | 390 / 360 ✓ |
| H1 390 / 768 / 1024 / 1440 | 36 / 40 / 48 / 56 | ✓ |
| Kolom prosa 1440 | 773 px | 773 px ✓ |
| Standfirst | 22 px/1,6 `#1A2542` | ✓ (8 baris di 390, 3 di 1440) |
| Blok badan | 2p + H2 + 1p + 3li | ✓ |
| Rail 1024 | 4 kolom, CTA tampil | 293 px, CTA flex ✓ |
| Kartu | 3-up ≥1025, 2-up di 768, 1-up di 390 | ✓ |
| CTA band | headline + subjudul kanonik | ✓ 2 baris subjudul, bukan 3 |

## Skor

| Dimensi | Bobot | Nilai | Kontribusi |
|---|---|---|---|
| Struktur | 20% | 5,0 | 1,00 |
| Daya tarik | 25% | 4,5 | 1,13 |
| Hierarki | 15% | 4,25 | 0,64 |
| Brand | 15% | 4,5 | 0,68 |
| Responsif | 10% | 4,5 | 0,45 |
| Aksesibilitas | 10% | 4,5 | 0,45 |
| Porting | 5% | 4,5 | 0,23 |
| **Total** | 100% | | **4,56 / 5** |

Catatan skor: struktur naik ke 5,0 karena string terakhir sudah kanonik dan
markup bersih. Hierarki tetap 4,25: H2 CTA band masih memecah "Anda?" ke baris
kedua di 1440 — diperbaiki saat porting dengan `max-width` pada headline, bukan
di Stitch.

## Keputusan

Disetujui untuk diport. Dua hal dikerjakan di Blade, bukan di Stitch:

1. H2 CTA band diberi lebar maksimum supaya 38 karakter duduk satu baris.
2. Standfirst di ≤768 dibiarkan 22 px (terbaca baik dengan badan 18 px).

Hasil porting: `design/port/detail-service/PORTING-NOTES.md`.
