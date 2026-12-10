# Score — Kontak v1, blok B (mobile 390)

Tanggal: 10 Desember 2026
Prompt: `design/prompts/contact-v1.md` (blok B)
Artefak: `./mobile.html`, `./measure-b.mjs`, `./report-b.json`, `./axe-b.mjs`,
`./axe-b-report.json`, `./mobile-render-390.png`, `./mobile-render-360.png`,
`./mobile-render-390-menu.png`, `./mobile-render-390-error.png`,
`./mobile-render-390-toast.png`.

Breakpoint diperiksa: 390 / 360. Angka 768/1024 diukur hanya untuk memastikan
artboard ini memang mobile-only; port memakai CSS responsif yang sama dengan
layar lain, bukan file ini apa adanya.

## Ringkasan

Blok B mengikuti brief: header 64 px dengan tombol menu 44 px dan overlay
bernavigasi, hero H1 36 px + subjudul 17 px, form satu kolom dengan padding
20 px, tombol full width 52 px, rail 64 px di bawah tombol, peta 4:3, dan toast
16 px dari tepi. Tidak ada nav item aktif; CTA header tetap ink di dalam menu.

| Pemeriksaan | Hasil |
|---|---|
| Header | 64 px, logo + menu 44 px, overlay 390×884, tanpa baris kedua |
| Copy | 100%; H1, subjudul, enam label, placeholder, tombol, empat baris info |
| Form | 350 px (390), field 48 px, textarea 162 px, tombol 350×52 |
| Rail | 350 px, 64 px di bawah form, peta 350×263 (4:3) |
| State | error summary 350×141, 3 field invalid, toast 358×66 (16/16), close 44 |
| Overflow | tidak ada di 390 dan 360 (`scrollWidth` = viewport) |
| Menu | overlay `role="dialog"`, axe 0, CTA dan bahasa di dalam panel |

## Pengukuran

| Metrik | Target | 390 | 360 |
|---|---|---|---|
| Header | 64, menu 44 | 64 / 44 | 64 / 44 |
| H1 | 36 px, 1 baris | 36, 1 (350) | 36, 1 (320) |
| Subjudul | 17 px, 1.55 | 17, 2 baris (350) | 17, 2 (320) |
| Padding | 20 px | 20 | 20 |
| Form / rail | full width | 350 / 350 | 320 / 320 |
| Jarak form→rail | 64 px | 64 | 64 |
| Field | 48 px | 48 | 48 |
| Textarea | min 160 | 350×162 | 320×162 |
| Tombol | full, 52 px | 350×52 | 320×52 |
| Peta | 4:3 | 350×263 | 320×240 |
| Error summary | full width | 350×141 | — |
| Toast | 16 px tepi | 358×66, 16/16 | — |
| Tinggi dokumen | — | 3.091 | 3.088 |

Jarak vertikal di 390: hero 40 + teks + 32 + garis; form 40 masuk, label→input
6–8, antar baris 32, textarea→tombol 8, tombol→rail 64; rail tiap baris 20
atas/bawah, baris→peta 40. Semua sesuai brief.

## Aksesibilitas

- axe-core penuh di 390/360: **0 violations**. Overlay menu juga **0**.
- Tab walk 39 stop: 33 bersih; 6 stop adalah iframe peta yang belum punya
  indikator fokus. Port menambahkan outline 2 px `gold-text` offset 2 px,
  sama seperti temuan di blok A.
- Fokus field di file B sudah benar: garis bawah 2 px + outline 2 px offset
  2 px (bukan kotak emas penuh seperti ekspor A). Ini yang dipakai di port.
- Tombol tutup toast 44×44, tombol menu 44×44, semua target sentuh ≥44.
- Error summary `role="alert"`, toast `role="status"`, field invalid memakai
  garis merah 2 px dan pesan 14 px; kontras tetap ≥6:1.

## Temuan

| # | Temuan | Dampak | Tindakan |
|---|---|---|---|
| 1 | Peta tampak kosong di screenshot pertama | Persepsi | Artefak waktu tile; render 6 detik terisi penuh (sama dengan A) |
| 2 | Iframe peta bisa difokuskan tanpa indikator | Aksesibilitas | Port: outline 2 px `gold-text` offset 2 px |
| 3 | File B adalah artboard mobile-only; di 768/1024 padding tetap 20 dan H1 36 | Porting | Port memakai kelas responsif; aturan tablet dari skor A (rail max 560) |
| 4 | Header di file B tidak memuat baris bahasa/CTA di luar menu | Struktur | Disengaja: sesuai chrome mobile yang disetujui; CTA dan bahasa ada di overlay |

Tidak ada temuan yang membatalkan struktur, copy, atau kontrak visual.

## Skor

| Dimensi | Bobot | Nilai | Kontribusi | Catatan |
|---|---|---|---|---|
| Struktur | 20% | 5,0 | 1,00 | Hero + form + rail + state, menu overlay lengkap, tanpa elemen baru |
| Daya tarik | 25% | 4,5 | 1,13 | Form lapang, tombol penuh, rail dan peta seimbang; tetap tenang di layar sempit |
| Hierarki | 15% | 4,5 | 0,68 | H1 → form → rail; label kapital memandu, tanpa heading tambahan |
| Brand | 15% | 5,0 | 0,75 | Token, garis, radius 2, tanpa kartu/shadow; emas hanya fokus |
| Responsif | 10% | 5,0 | 0,50 | 390/360 presisi, 0 overflow, target 44–52 px |
| Aksesibilitas | 10% | 4,5 | 0,45 | axe 0 termasuk menu; iframe belum punya indikator fokus |
| Porting | 5% | 5,0 | 0,25 | CSS token, markup semantik, state lengkap, fokus field sudah benar |
| **Total** | 100% | | **4,75 / 5** | | |

**Lolos ambang 4,5.** Blok A 4,65 + B 4,75. Layar Kontak siap diport.

Keputusan port yang ditambahkan dari B:

- Padding 20 px, H1 36 px, subjudul 17 px, tombol full width 52 px, toast 16 px
  dari tepi di ≤600. Di 768–1024 tetap memakai aturan tablet dari skor A:
  form selebar kontainer, rail max 560, peta max 560×420.
- Fokus field memakai garis bawah 2 px + outline 2 px offset 2 px dari file B,
  bukan kotak emas penuh dari file A.
- Overlay menu memakai chrome yang sudah ada; file B hanya referensi markup
  state, bukan sumber header.
- Iframe peta tetap `loading="lazy"`, latar `ivory-deep`, outline fokus emas.