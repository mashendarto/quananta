# Score — Legal v1

Tanggal: 10 Desember 2026
Prompt: `design/prompts/legal-v1.md` (blok A, `/privacy`)
Artefak: `./desktop.html` (ekspor apa adanya), `./measure.mjs`,
`./report.json`, `./axe.mjs`, `./axe-report.json`, `./render-1440.png` …
`./render-360.png`.

Breakpoint diperiksa: 1440 / 1024 / 768 / 390 / 360.
Layar yang dinilai: desktop 1440 (blok A). Angka 1024/768/390/360 di bawah
adalah perilaku responsif bawaan ekspor, bukan hasil blok B; blok B belum
dijalankan. `/terms` memakai template yang sama dan tidak perlu layar kedua.

## Ringkasan

Tiga section sesuai prompt: `legal-header` (H1 + baris tanggal + ringkasan +
hairline), `legal-content` (TOC `nav` kolom 1–3, kolom 4 kosong, dokumen kolom
5–12), dan `legal-contact` (band ivory dengan tautan email bergaris). Delapan
bagian, judul dan urutannya persis, setiap body literal
`[ISI OLEH PENASIHAT HUKUM]` sebagai paragraf ink biasa — bukan kutipan, bukan
peringatan. Tidak ada CTA band, gambar, breadcrumb, atau tautan "kembali".
Header dan footer identik dengan layar Kontak yang disetujui; tidak ada nav item
aktif.

| Pemeriksaan | Hasil |
|---|---|
| Section | 3/3 terlihat, urutan benar; TOC di dalam `legal-content` |
| Copy antarmuka | 100%; H1, tanggal, ringkasan, 8 judul, 8 placeholder, 1 kalimat kontak |
| Satu H1 | ya, "Kebijakan Privasi", 1 baris di 1440/1024/768/390 |
| Header | 88 + 72, teks satu kolom, hairline 48 px di bawah ringkasan |
| TOC | 8 tautan, semua anchor valid, sticky `top: 96px` di 1440, statis ≤1024 |
| Body | 779 px (kolom 5–12), measure 741 px (68ch), 8 section, hairline 1 px, jarak 48 px |
| Band kontak | ivory, selebar halaman, teks 17 px ink, email bergaris bawah 1 px |
| Overflow | 0 di 1440/1024/768/390; 16 px di 360 (lihat temuan 2) |

## Pengukuran

| Metrik | Target | 1440 | 1024 | 768 | 390 |
|---|---|---|---|---|---|
| H1 | 64 / 48 / 40 / 36 | 64 px, 1 baris | 48, 1 | 40, 1 | 36, 1 |
| Baris tanggal | 13 px, 16 px di bawah H1 | 13, jarak 16 | 16 | 16 | 16 |
| Ringkasan | 20 px, ≤60ch | 20/31, 1 baris (769) | 1 baris | 1 baris | 2 baris |
| Header | 88 + 72 | 363 px | 346 | 337 | 308 |
| Hairline header | 48 px di bawah ringkasan | 378 (48) | 361 | 401 | 494 |
| TOC | kolom 1–3, baris 45 | 272 px, sticky 96 | 976, statis | 720, statis | 342, statis |
| Body | kolom 5–12 | 779 px, mulai x 533 | 976 | 720 | 342 |
| Measure paragraf | 68ch | 741 px | 741 | 720 | 342 |
| Section | 8, hairline 1, jarak 48 | 8/1/48 | 8/1/48 | 8/1/48 | 8/1/48 |
| Band kontak | ivory, selebar halaman | 1440×156 | 1024×156 | 768×156 | 390×151 |
| Tinggi dokumen | — | 2.948 | 3.643 | 4.065 | 4.154 |

Jarak vertikal di 1440: header 88 + H1 69 + 16 + tanggal 18 + 20 + ringkasan 31
+ 48 + garis 1 + 72 = 363; konten 88 atas + TOC/body + 112 bawah; tiap section
40 px di atas nomor, 8 px nomor→judul, 20 px judul→body, 48 px antar section.
Gutter 32 px, kolom kosong (kolom 4) = 101 px — sengaja.

## Responsif

- 1440: TOC 272 px sticky, body 779 px, kolom 4 kosong. Tidak ada baris yatim.
- 1024: ekspor menumpuk TOC di atas body dan mematikan sticky — sesuai kontrak.
  Body melebar 976 px, tetapi paragraf tetap 741 px sehingga measure tidak
  rusak.
- 768: sama; padding turun ke 24 px, H1 40 px.
- 390: satu kolom, H1 36, TOC datar, band kontak 151 px. Tidak ada overflow.
- 360: `scrollWidth` 376. Penyebabnya grid 12 kolom dengan gutter 32:
  sebelas gutter = 352 px, sedangkan konten hanya 312 px, sehingga grid
  melebar 40 px dan halaman bergeser 16 px. Port tidak memakai grid 12 kolom di
  bawah 1025 (satu kolom), jadi cacat ini tidak ikut; blok B wajib 0 overflow.
- Padding mobile di ekspor 24 px, bukan 20 px seperti kontrak; blok B memakai 20.

## Aksesibilitas

- axe-core penuh di 1440/1024/768/390/360: **0 violations**.
- Satu H1; delapan H2 berurutan; TOC `<nav aria-label="Daftar isi">`; semua
  `href` menunjuk `id` yang ada; `scroll-margin-top: 104px` pada section.
- Tab walk 40 stop di 1440: 40/40 punya indikator fokus; tautan TOC, tautan
  email, dan seluruh chrome aman.
- Kontras: `gold-text` #7A6608 di putih 5,7:1; `footer-muted` #A3B0C2 di ink
  #0F172A 7,7:1; `footer-text` di ink 13,9:1; ink di putih 16,9:1.
- Placeholder legal adalah paragraf biasa, jadi saat penasihat hukum mengganti
  teksnya tidak ada gaya "komentar" yang perlu dibongkar.

## Temuan

| # | Temuan | Dampak | Tindakan |
|---|---|---|---|
| 1 | Body 779 px, bukan 760 px seperti angka di prompt | Geometri | Angka 760 salah hitung; 8 kolom × 69,33 + 7 × 32 = 779. Mock benar, prompt dikoreksi |
| 2 | Overflow 16 px di 360 karena gutter grid | Responsif | Port memakai satu kolom di bawah 1025; blok B diuji 0 overflow di 360 |
| 3 | Padding mobile 24 px, bukan 20 px | Responsif | Blok B memakai 20 px; tidak perlu ulang layar desktop |
| 4 | Ekspor membawa blok `<style>` dua kali (48,8 kB) | Porting | Artefak ekspor; port memakai `app.css`, bukan HTML ini |

Tidak ada temuan yang membatalkan struktur, copy, atau kontrak visual. Dua
temuan responsif (2 dan 3) diselesaikan di blok B/port, bukan dengan mengulang
layar desktop.

## Skor

| Dimensi | Bobot | Nilai | Kontribusi | Catatan |
|---|---|---|---|---|
| Struktur | 20% | 5,0 | 1,00 | 3 section, 8 bagian persis, TOC 8 tautan valid, band kontak, tanpa elemen tambahan |
| Daya tarik | 25% | 4,5 | 1,13 | Tipografi tenang dan garis yang rapi; repetisi delapan section adalah sifat dokumen legal, bukan cacat layout |
| Hierarki | 15% | 4,5 | 0,68 | H1 → tanggal → ringkasan → TOC → body; label TOC redam, nomor emas hanya penanda |
| Brand | 15% | 5,0 | 0,75 | Token tepat, tanpa kartu/shadow/ikon, emas hanya di nomor dan hover, CTA chrome tetap ink |
| Responsif | 10% | 4,0 | 0,40 | Sticky mati tepat di ≤1024 dan tipe mengecil benar; 360 overflow 16 px dan padding 24 |
| Aksesibilitas | 10% | 5,0 | 0,50 | axe 0 di lima lebar; 40/40 stop punya indikator; anchor dan heading bersih |
| Porting | 5% | 5,0 | 0,25 | CSS polos, token `:root`, `data-section`, markup semantik, tanpa JS |
| **Total** | 100% | | **4,70 / 5** | |

**Lolos ambang 4,5.** Rekomendasi: jalankan blok B (390) untuk mobile, lalu
port. Blok C tidak perlu: tidak ada state interaktif selain hover dan anchor.

Keputusan implementasi yang dibawa ke port:

- **Satu view untuk `/privacy` dan `/terms`.** `public/page.blade.php` menangani
  varian legal dan generik; daftar slug legal (`privacy`, `terms`) menjadi satu
  konstanta, bukan cabang template.
- **Tanggal** dari `pages.updated_at` dengan `translatedFormat` per locale;
  tidak ada kolom baru, dan menyimpan halaman dari menu **Halaman** memang
  memperbarui baris itu.
- **TOC dari blok.** Pasangan blok `heading` (level 2) + `text` dirender
  `BlockRenderer`; view memberi `id="bagian-{n}"`, menomori dua digit, dan
  menautkannya. Halaman dengan kurang dari tiga heading tidak menampilkan TOC.
- **Band kontak** memakai `ContactSettings` untuk email, sehingga halaman legal,
  halaman Kontak, dan footer tidak bisa berbeda alamat. Kalimatnya UI copy di
  `lang/site.php`.
- **Placeholder** adalah blok `text` biasa; penasihat hukum mengganti isinya.
  `LegalPageSeeder` memakai `firstOrCreate` supaya teks final tidak tertimpa.
- **Aksesibilitas**: `scroll-margin-top` 104 px, fokus terlihat di tautan TOC
  dan email, heading berurutan.
- **Perf**: tanpa gambar; budget default 95 / 2500 ms / 250 kB, tanpa override.
  Tambahkan `/privacy` dan `/terms` ke `tools/perf/budgets.json`.