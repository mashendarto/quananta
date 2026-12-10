# Score — Legal v1, blok B (mobile 390)

Tanggal: 10 Desember 2026
Prompt: `design/prompts/legal-v1.md` (blok B)
Artefak: `./mobile.html`, `./measure-b.mjs`, `./report-b.json`,
`./axe-b.mjs`, `./axe-b-report.json`, `./render-390.png`, `./render-360.png`,
`./render-390-menu.png`.

Breakpoint diperiksa: 390 / 360. Angka 1440/1024/768 diukur hanya untuk
memastikan artboard ini memang mobile-only; port memakai CSS responsif yang sama
dengan layar lain, bukan file ini apa adanya.

## Ringkasan

Blok B mengikuti brief: header 64 px dengan tombol menu 44 px dan drawer
bernavigasi, hero H1 36 px + baris tanggal 13 px + ringkasan 17 px, hairline
32 px, TOC datar 8 baris 44 px, delapan section dengan hairline 1 px dan jarak
40 px, band kontak ivory dengan email bergaris bawah. Tidak ada nav item aktif.

| Pemeriksaan | Hasil |
|---|---|
| Header | 64 px, logo + tombol menu 44×44, drawer 390×884 dengan 21 tautan |
| Hero | H1 36/41, tanggal 12 px di bawahnya, ringkasan 17/26,35 dua baris, hairline 32 |
| TOC | 8 baris × 44 px, label 12 px, nomor gold-text, tanpa sticky |
| Body | 8 section, hairline 1 px, jarak 40 px, H2 22/28,6, body 17/29,75 |
| Band kontak | ivory, teks 17 px dua baris, email bergaris bawah |
| Overflow | 0 di 390 dan 360 (`scrollWidth` = viewport) |

## Pengukuran

| Metrik | Target | 390 | 360 |
|---|---|---|---|
| H1 | 36 px, 1,14 | 36/41,04, 1 baris | 36/41,04, 1 baris |
| Padding hero | 64 atas / 40 bawah | 64 / 40 | 64 / 40 |
| Tanggal | 13 px, 12 px di bawah H1 | 13, jarak 12 | 13, jarak 12 |
| Ringkasan | 17 px, 1,55, 12 px di bawah tanggal | 17/26,35, 2 baris | 17/26,35, 2 baris |
| Hairline hero | 32 px di bawah ringkasan | 32 | 32 |
| TOC | baris 44 px, datar | 350×389, 8×44 | 320×389, 8×44 |
| Body | 48 px masuk, 56 px keluar | 350 px | 320 px |
| Section | 8, hairline 1, jarak 40 | 8/1/40 | 8/1/40 |
| H2 | 22 px, 1,3 | 22/28,6 | 22/28,6 |
| Body teks | 17 px, 1,75 | 17/29,75 | 17/29,75 |
| Band kontak | ivory, 24 + 56 | 390×159 | 360×159 |
| Tinggi dokumen | — | 3.529 | 3.577 |

Jarak vertikal di 390: header 64 + 64 + H1 41 + 12 + tanggal 18 + 12 +
ringkasan 53 + 32 + garis 1 + 40 = 337; TOC 48 px masuk, 8 baris 44 px, lalu
40 px ke body; tiap section 24 px di atas nomor, 8 px nomor→judul, 16 px
judul→body, 40 px antar section; 56 px ke band kontak.

## Responsif

- 390 dan 360: satu kolom, padding 20 px, tidak ada overflow
  (`scrollWidth` 390/360).
- H1 tetap satu baris di 360; tidak ada kata yang terpotong.
- TOC tidak sticky di mobile — sesuai kontrak; tautan tetap melompat ke section
  dengan `scroll-margin-top: 80px`.
- Target sentuh: tombol menu 44×44, setiap baris TOC 44 px, tautan footer 44 px.
- Drawer terbuka selebar 390, memuat lima item bernomor, dua accordion, bahasa,
  email/telepon, dan CTA ink.

## Aksesibilitas

- axe-core penuh di 390/360 (dan 768/1024/1440 untuk memastikan tidak ada
  regresi markup): **0 violations**.
- Tab walk 39 stop di 390: 39/39 punya indikator fokus; drawer dapat dibuka
  dengan keyboard dan menutup dengan tombol yang sama.
- Satu H1, delapan H2 berurutan, TOC `<nav aria-label="Daftar isi">`, semua
  anchor valid, `scroll-margin-top: 80px`.
- Kontras sama dengan layar A: gold-text 5,7:1, footer-muted di ink 7,7:1, ink di
  putih 16,9:1.

## Temuan

| # | Temuan | Dampak | Tindakan |
|---|---|---|---|
| 1 | Padding atas tiap section 24 px, bukan 40 px seperti desktop | Ritme | Diterima: 24 + 40 jarak = 65 px bersih antar section di layar sempit; 40 + 40 akan membuat dokumen terasa berlubang |
| 2 | TOC 389 px mendorong section pertama ke bawah fold (y 814) | Hierarki | Diterima: TOC adalah navigasi dokumen legal; tautan melompat, dan menyembunyikannya di mobile akan menambah elemen baru yang tidak ada di kontrak |
| 3 | Tinggi drawer 884 px melebihi viewport 844 | Chrome | Bukan milik layar ini; drawer sama dengan chrome yang sudah disetujui dan dapat digulir |

Tidak ada temuan yang membatalkan struktur, copy, atau kontrak visual.

## Skor

| Dimensi | Bobot | Nilai | Kontribusi | Catatan |
|---|---|---|---|---|
| Struktur | 20% | 5,0 | 1,00 | Tiga section, delapan bagian persis, TOC 8 tautan, band kontak, tanpa elemen tambahan |
| Daya tarik | 25% | 4,5 | 1,13 | Tipografi dan garis konsisten dengan desktop; repetisi adalah sifat dokumen |
| Hierarki | 15% | 4,5 | 0,68 | H1 → tanggal → ringkasan → TOC → body; label TOC redam, nomor emas |
| Brand | 15% | 5,0 | 0,75 | Token tepat, tanpa kartu/shadow/ikon, emas hanya di nomor, CTA chrome tetap ink |
| Responsif | 10% | 5,0 | 0,50 | 0 overflow di 390/360, padding 20, target 44, tipe mengecil tepat, sticky mati |
| Aksesibilitas | 10% | 5,0 | 0,50 | axe 0 di lima lebar; 39/39 stop punya indikator; drawer keyboard-safe |
| Porting | 5% | 5,0 | 0,25 | Struktur dan kelas sama dengan layar A; CSS polos, tanpa JS tambahan |
| **Total** | 100% | | **4,80 / 5** | |

**Lolos ambang 4,5.** Layar ini mengesahkan `/privacy` dan `/terms` untuk
mobile; port memakai satu view dengan CSS responsif, bukan file ini apa adanya.

Keputusan implementasi yang dibawa ke port:

- **Satu view.** `public/page.blade.php` menangani varian legal dan generik;
  daftar slug legal (`privacy`, `terms`) menjadi satu konstanta.
- **Tanggal** dari `pages.updated_at` (`translatedFormat`), bukan field baru.
- **TOC** dibangun dari blok `heading` level 2 + `text`; `id="bagian-{n}"`,
  nomor dua digit, `scroll-margin-top` 104 px desktop / 80 px mobile.
- **Band kontak** memakai `ContactSettings` untuk email; kalimatnya UI copy.
- **Placeholder** tetap blok `text` biasa; `LegalPageSeeder` memakai
  `firstOrCreate` supaya teks final tidak tertimpa.
- **Mobile**: padding 20 px, H1 36 px, H2 22 px, body 17 px, section 24 px atas
  + 40 px jarak, TOC datar 44 px baris.
- **Perf**: tanpa gambar; budget default, tambahkan `/privacy` dan `/terms` ke
  `tools/perf/budgets.json`.