# Score — Tentang v1

Tanggal: 10 Desember 2026
Prompt: `design/prompts/about-v1.md` (blok A; blok B 390 tidak dijalankan)
Artefak: `./desktop.html` (ekspor apa adanya), `./desktop.render.html`
(cerita diganti teks yang disetujui), `./measure.mjs`, `./report.json`,
`./axe.mjs`, `./render-1440.png` … `./render-360.png`.

Breakpoint diperiksa: 1440 / 1280 / 1024 / 768 / 390 / 360.
Layar yang dinilai: desktop 1440 (blok A). Nilai 1024/768/390 di bawah adalah
perilaku responsif bawaan ekspor Stitch, bukan hasil blok B.

Catatan render: halaman tidak memuat satu pun gambar; satu-satunya aset luar
adalah Google Fonts, jadi bisa diukur apa adanya. Satu-satunya perubahan pada
`desktop.render.html` adalah tiga paragraf Cerita Kami, yang diganti dengan teks
yang disetujui (copy deck §11). Alasannya di temuan 1.

## Ringkasan

Enam section sesuai urutan inventaris §11: `page-hero`, `story-vision`,
`values`, `team-preview`, `partner-band`, `cta-band`. Tidak ada section
tambahan, tidak ada `href="#"`, tidak ada satu pun gambar, ikon, atau logo.
Markup semantik: satu H1, satu H2 per section, H3 untuk dua nilai dan empat nama,
strip mitra sebagai `ul`/`li`. Header hanya berbeda pada state aktif nav
("Tentang" semibold + garis emas 2 px, "Tentang Kami" di dropdown membawa
`aria-current="page"`). Tinggi halaman 3.650 px di 1440.

| Pemeriksaan | Hasil |
|---|---|
| Section | 6/6 terlihat, urutan benar |
| Copy antarmuka | 5 dari 6 section 100%; Cerita Kami diganti Stitch (temuan 1) |
| Satu H1 | ya, "Tentang Quananta", 1 baris sampai 360 |
| Hero | masthead 7/5, H1 kiri, subjudul kanan rata bawah, hairline 48 px |
| Cerita | lead 21 px, 2 paragraf 17 px, teks dibatasi 656 px (64ch) |
| Visi | hairline 1 px + H2 22 px + pernyataan 20 px, tanpa panel |
| Nilai | 2 baris bernomor 01/02, border atas 1 px, tanpa kartu & item ketiga |
| Tim | 4 plat 272×340 (4:5), inisial 48 px, nama 22 px, tanpa tombol profil |
| Mitra | 5 nama kapital 15 px di antara dua hairline, tanpa logo |
| Overflow 360/390 | tidak ada (`scrollWidth` = viewport) |

## Pengukuran

| Metrik | Target | 1440 | 1024 | 768 | 390 |
|---|---|---|---|---|---|
| H1 | 64 / 48 / 40 / 36 | 64 px, 1 baris | 48, 1 | 40, 1 | 36, 1 |
| Subjudul hero | 20 px, ≤46ch | 20, 4 baris (373) | 20, 4 (304) | 20, 6 (219) | 20, 4 (342) |
| Hero | 88 + 72 | 325 px | 325 | 383 | 332 |
| Cerita lead | 21 px, ≤64ch | 21, 4 baris (656) | 21, 4 | 21, 6 (219) | 21, 8 (342) |
| Visi | hairline + 22/20 | 373, 3 baris | 304, 3 | 219, 5 | 342, 3 |
| Nilai | 2 baris 4/12 | 193 + 125 px | sama | sama | 221 + 221 |
| Tim | 4 / 2 / 2 kecil | 272×340 ×4 | 472×590 ×2 | 344×430 ×2 | 342×428 ×1 |
| Inisial | 48 px | 48 | 48 | 48 | 48 |
| Nama / jabatan | 22 / 15 | 22 / 15 | 22 / 15 | 22 / 15 | 22 / 15 |
| "Lihat seluruh tim" | 44 px, rata bawah | 132×44, sejajar intro | 44 | 44 | 44 |
| Mitra | 5 kolom | 5 × 218 | 3 kolom | 3 kolom | 1 kolom |
| CTA band | 88 pad, 40/48 | 380 px | 380 | 368 | 466 |
| Tinggi dokumen | — | 3.650 | 4.926 | 5.284 | 6.892 |

Jarak vertikal di 1440: hero 88 + 116 + 48 + garis + 72; story 88 masuk, H2→body
32, lead→p2 20, p2→p3 20, keluar 112; aside 24 di bawah hairline, H2→teks 16;
nilai 24 atas + 40 bawah per baris; tim 48 header→grid; mitra 40 header→strip,
24 di dalam strip; CTA 88/88.

## Responsif

- 1440/1280: 4 kolom 272 px; seluruh grid 12 kolom dengan gutter 32; tidak ada
  baris yatim.
- 1024: tim 2 kolom 472×590 (plat terbesar di sistem, sama dengan halaman Tim),
  mitra 3 kolom. Subjudul hero turun ke kolom 304 px.
- 768: grid 12 kolom ekspor masih dipakai, jadi subjudul hero dan kolom cerita
  hanya 219 px dan pecah menjadi 6 baris. Ini artefak breakpoint ekspor; port
  menumpuk di bawah 1025.
- 390/360: tim jatuh ke 1 kolom (ekspor), mitra 1 kolom, halaman 6.892 px.
  Blok B meminta 2 kolom untuk keduanya; hasil port akan lebih pendek dan
  memakai inisial yang ikut skala plat.
- CTA band di 390 memecah "Anda?" sendirian karena ekspor mengabaikan pemecahan
  dua baris; komponen Blade yang disetujui sudah memakai `heading_line1/2` +
  `<br class="md:hidden">`.

Dua hal yang dibereskan saat port (CSS/markup saja, tidak mengubah layar 1440):

1. **Preview tim 2 kolom di ≤600** dan strip mitra 2 kolom di ≤600, sesuai blok
   B. Ekspor memakai 1 kolom untuk keduanya.
2. **Inisial ikut skala plat** di preview (`clamp(32px, 17.5cqw, 88px)`; 48 px di
   1440), karena plat preview bisa selebar 167 px di ponsel.

## Aksesibilitas

- axe-core penuh di 1440/1280/1024/768/390/360: **0 violations**.
- Satu H1; H2 per section; H3 untuk nilai dan nama; tidak ada lompatan heading.
  Strip mitra adalah daftar, bukan heading.
- Kontras: nomor nilai `#7A6608` di ivory `#FAF8F3` 5,30:1; deskripsi nilai
  `#5B6472` di ivory 5,64:1; inisial di ivory-deep 4,94:1; nama mitra 15,68:1;
  subjudul mitra 5,25:1; subjudul hero di ink 14,30:1.
- 33 elemen fokusable, semuanya punya indikator fokus; tautan "Lihat seluruh
  tim" 44 px, tombol CTA 48 px.
- Plat monogram `aria-hidden`; tidak ada gambar yang butuh alt.

## Temuan

| # | Temuan | Dampak | Tindakan |
|---|---|---|---|
| 1 | Stitch mengganti Cerita Kami dengan cerita rekaan ("didirikan di Jakarta oleh praktisi perbankan…") | Struktur / copy | Teks disetujui dipakai; port mengambil dari CMS. Tidak perlu round 2 karena teks tidak berasal dari Stitch |
| 2 | Di 768 subjudul hero dan kolom cerita hanya 219 px → 6 baris | Responsif | Artefak grid ekspor; port menumpuk di ≤1024 |
| 3 | Di ≤767 tim dan strip mitra jatuh ke 1 kolom → 6.892 px di 390 | Responsif | Port memakai 2 kolom sesuai blok B |
| 4 | CTA 390 memecah "Anda?" sendirian | Artefak ekspor | Komponen Blade sudah dua baris (`heading_line1/2`) |
| 5 | Jarak teks cerita (64ch) ke hairline visi 154 px di 1440 | Hierarki | Diterima: batas baca 64ch; hairline tetap menandai kolom kanan |

Tidak ada temuan yang membatalkan struktur, copy (setelah koreksi), atau kontrak
visual.

## Skor

| Dimensi | Bobot | Nilai | Kontribusi | Catatan |
|---|---|---|---|---|
| Struktur | 20% | 4,5 | 0,90 | 6 section, semua slot, markup semantik; copy cerita harus diganti |
| Daya tarik | 25% | 4,5 | 1,13 | Narasi tenang, dua nilai bernomor, empat plat, strip mitra teks; tidak ada gambar tapi tidak terasa kosong |
| Hierarki | 15% | 4,5 | 0,68 | H1 → H2 → lead → body → H3; link sejajar intro; kolom kanan agak jauh dari teks |
| Brand | 15% | 5,0 | 0,75 | Token tepat, hairline menggantikan panel, emas hanya nomor & inisial, CTA identik |
| Responsif | 10% | 4,0 | 0,40 | 0 overflow 360–1440; grid tablet ekspor menyempit dan tim/mitra jatuh ke 1 kolom |
| Aksesibilitas | 10% | 5,0 | 0,50 | axe 0 di enam lebar; heading rapi; kontras ≥4,94; fokus & target 44 px |
| Porting | 5% | 5,0 | 0,25 | Token `:root`, `data-section`, markup semantik, CSS polos tanpa aset gambar |
| **Total** | 100% | | **4,61 / 5** | | |

**Lolos ambang 4,5.** Rekomendasi: port sekarang, dengan dua port fix responsif
di atas dan kontrak CMS yang sudah dicatat di prompt — cerita dan lima kelompok
teks lain lewat layar admin "Tentang".

Keputusan implementasi yang dibawa ke port:

- **Cerita dari CMS, bukan hardcode.** Tiga paragraf di `about.story` (satu
  entri `{id, en}` per paragraf, fallback `site.about.story`); paragraf pertama
  dirender sebagai lead.
- **Layar admin `/admin/about-settings`** untuk subjudul hero, visi, dua nilai,
  intro tim, dan judul/subjudul/lima nama mitra (pola `HomeHeroSettings`, nilai
  `{id, en}` di tabel `settings`, simpan → `ContentCache::bump()`).
- **Tim preview tanpa dialog.** Empat anggota dirender sebagai plat + nama +
  jabatan; hanya "Lihat seluruh tim" yang menuju direktori. Bila tidak ada
  anggota terbit, grid diganti `site.common.empty`.
- **Tanpa gambar** di halaman ini, jadi tidak ada konversi media baru dan LCP
  tetap teks (H1).