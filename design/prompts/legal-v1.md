# Prompt 10 — Legal v1 (`/privacy`, `/terms`)

**Status: diport** (A 4,70 · B 4,80) — skor
`design/stitch/legal/v1/score-a.md` dan `score-b.md`; port di
`public/page.blade.php` dengan `PageOutline` dan `LegalPageSeeder`.

Dua halaman memakai template ini: `/privacy` (Kebijakan Privasi) dan `/terms`
(Syarat & Ketentuan). Isi badan **placeholder** — bukan teks final. Stitch hanya
bebas pada tipografi, garis, dan jarak; jumlah bagian, judul bagian, dan string
placeholder tidak boleh diubah.

## Keputusan desain yang harus diikuti

1. **Header ringkas, bukan masthead 7/5.** Judul, baris "Terakhir diperbarui",
   dan ringkasan berada di satu kolom baca. Hero 7/5 tetap milik Beranda,
   Layanan, Tim, Tentang, dan Kontak.
2. **Daftar isi wajib dan spesifik.** Delapan bagian, bernomor dua digit,
   sticky di desktop, datar di mobile. TOC bukan kotak: hanya label, tautan, dan
   hairline. Tautan harus benar-benar melompat ke bagiannya.
3. **Badan dokumen satu kolom, 68 karakter per baris.** Dokumen legal dibaca,
   bukan dipindai; kolom selebar 1184 px tidak terbaca.
4. **Placeholder tampil sebagai paragraf biasa.** `[ISI OLEH PENASIHAT HUKUM]`
   tidak dibungkus kotak peringatan, kuning, atau miring: saat penasihat hukum
   menggantinya, paragraf itu harus langsung terlihat sebagai teks final.
5. **Tanpa CTA band, tanpa gambar, tanpa ikon.** Halaman legal yang menjual
   sesuatu merusak kepercayaan. Halaman berakhir setelah blok kontak.
6. **Tanpa tanggal palsu di masa depan.** Tanggal contoh "10 Desember 2026"
   hanya untuk mock; port mengambil `updated_at` halaman.

## Sebelum paste

1. Buka **project Stitch yang sama**. Jangan buat project baru.
2. **Duplikat screen `Quananta — Kontak (Desktop)`** yang sudah disetujui, lalu
   ganti nama menjadi "Quananta — Legal (Desktop)". Jangan menimpa sumbernya.
   Layar Kontak membawa masthead, hairline, dan skala tipografi yang dipakai
   ulang di sini.
3. Ganti hanya **AREA KONTEN** antara header dan footer. Header dan footer
   identik dengan layar Kontak.
4. Tidak ada nav item aktif; "Hubungi Kami" tetap CTA ink tanpa `aria-current`.
5. Jalankan **A** (desktop 1440). Berhenti. Kirim HTML + screenshot. Baru **B**
   (mobile 390) setelah A disetujui.

Tidak ada gambar, ikon, atau aset yang perlu diunggah.

---

## A — Desktop 1440

```text
Build a legal page (Kebijakan Privasi, /privacy) inside the existing approved
chrome project. Keep the approved header and footer exactly as they are — same
markup, colors, fonts, nav items, dropdowns, language switcher and "Hubungi Kami"
CTA. On this page no nav link is active and the CTA keeps its approved ink style
without aria-current. Do not add a nav item for this page.

Start from the approved Contact screen and replace only the content area between
the header and the footer. Keep its container, hairline system and type scale,
then build the three sections below in order. Do not add a closing CTA band, a
sidebar card, or a breadcrumb.

CONTEXT
Quananta is an Indonesian financial consulting firm. This page is its privacy
policy. The reader arrived from the footer and wants to find one clause quickly.
Tone: authoritative, calm, editorial — a document, not a marketing page.

CRITICAL — COPY IS FIXED
Use the copy below exactly, character for character, including Indonesian
spelling, punctuation and the square brackets. Do not rewrite, translate,
shorten, summarise, or add sentences. Do not fill in the legal placeholders: they
stay literal. Do not invent a date other than the one given, an email address, a
response time, a company address, a "back" link, share buttons, reading time,
tags, or related links. Do not add sections. The page has exactly: one H1, one
"Terakhir diperbarui" line, one summary paragraph, a table of contents with
eight links, eight numbered sections, and one closing contact block.

VISUAL DIRECTION
Premium editorial corporate. Large calm typography, thin rules, generous white
space. No cards, no panels, no callouts, no shadows, no rounded corners, no
badges, no pills, no chips, no decorative icons, no gradients. Do not copy any
specific brand.

DESIGN TOKENS — use exactly these values, no other colors:
ink #0F172A; ink-soft #1A2542; paper #FFFFFF; ivory #FAF8F3; ivory-deep #F3F0E8;
line #E4E1D8; line-strong #CFCBBD; muted #5B6472; gold #D4A843; gold-text #7A6608;
footer-text #E8E6DF; footer-muted #A3B0C2. Fonts: Merriweather (400, 700) for
headings; Figtree (400, 500, 600) for body and UI. Border radius 0 everywhere on
this page. No shadow anywhere. No gradient anywhere.

PAGE RHYTHM — navy header · white body · navy footer. Container max-width
1280px, horizontal padding 48px, single 12-column grid with a 32px gutter.

TYPOGRAPHY
One H1 only. H1: Merriweather 400, 64px, line-height 1.08, letter-spacing
-0.02em, color ivory. Date line: Figtree 500, 13px, line-height 1.4,
letter-spacing 0.04em, color footer-muted. Summary: Figtree 400, 20px,
line-height 1.55, color footer-text, max-width 60ch. Section number: Figtree 600,
12px, uppercase, letter-spacing 0.16em, color gold-text. Section heading:
Merriweather 400, 26px, line-height 1.25, color ink. Body paragraph: Figtree 400,
17px, line-height 1.75, color ink, max-width 68ch, 20px between paragraphs.
Never center-align anything except the closing footer.

────────────────────────────────────────
SECTION 1 — data-section="legal-header"  (dark #0F172A)

88px top padding, 72px bottom padding, 12-column grid. H1, date line and summary
share one column starting at column 1; they stack in that order.

- H1, exactly: "Kebijakan Privasi"
  Merriweather 400, 64px, line-height 1.08, letter-spacing -0.02em, color ivory.
  One line at 1440. No eyebrow, no gold bar, no icon.
- Date line, exactly: "Terakhir diperbarui: 10 Desember 2026"
  Figtree 500, 13px, letter-spacing 0.04em, color footer-muted, 16px below the
  H1. On one line; do not break it into a label and a value.
- Summary, exactly: "[RINGKASAN 1–2 KALIMAT — DIISI OLEH PENASIHAT HUKUM]"
  Figtree 400, 20px, line-height 1.55, color footer-text, max-width 60ch, 20px
  below the date line.
- A single 1px horizontal rule in footer-text #E8E6DF inside the container, 48px
  below the summary. Nothing else in this section.

────────────────────────────────────────
SECTION 2 — data-section="legal-content"  (paper #FFFFFF)

88px top padding, 112px bottom padding. 12-column grid with a 32px gutter. The
sticky table of contents (a <nav data-section="legal-toc">) occupies columns
1–3, column 4 stays empty, and the body (<article data-section="legal-document">)
occupies columns 5–12 (779px on the 1184px content row). The 96px of air between
them is deliberate. No vertical rule between the two, no box around either.

- Table of contents, inside a <nav aria-label="Daftar isi">:
  · Label, exactly: "Di halaman ini"
    Figtree 600, 12px, uppercase, letter-spacing 0.16em, color muted, 16px above
    the list.
  · Eight links, one per row, 12px vertical padding, 1px bottom hairline in line
    #E4E1D8 except the last:
    "01  Ruang Lingkup", "02  Informasi yang Kami Kumpulkan", "03  Dasar dan
    Tujuan Pemrosesan", "04  Retensi Data", "05  Hak Anda sebagai Subjek Data",
    "06  Cookie dan Analitik", "07  Perubahan Kebijakan", "08  Hubungi Kami".
    Number: Figtree 600, 12px, letter-spacing 0.16em, color gold-text, fixed
    28px column. Title: Figtree 400, 15px, line-height 1.4, color ink. Hover:
    title color gold-text with a 1px gold-text underline. Sticky at top: 96px;
    every link jumps to its section.
  · No active-state highlight, no box, no background, no counters beyond the
    two-digit number.

- Body, eight sections in this order. Each section starts with a 1px top
  hairline in line #E4E1D8 and 40px padding above its number; 48px between
  sections. Inside a section: number, then heading 8px below, then body 20px
  below the heading.
  01  Ruang Lingkup
  02  Informasi yang Kami Kumpulkan
  03  Dasar dan Tujuan Pemrosesan
  04  Retensi Data
  05  Hak Anda sebagai Subjek Data
  06  Cookie dan Analitik
  07  Perubahan Kebijakan
  08  Hubungi Kami
  Section headings are Merriweather 400, 26px, line-height 1.25, color ink.
- Every section body, exactly: "[ISI OLEH PENASIHAT HUKUM]"
  Figtree 400, 17px, line-height 1.75, color ink, max-width 68ch. Do not style it
  as a warning, a box, a quote, or a comment; do not make it italic or muted.
  One paragraph per section, no lists, no sub-headings.
- The last section ends the body. Do not add a closing rule across the container,
  a CTA, or a "back to top" link.

────────────────────────────────────────
SECTION 3 — data-section="legal-contact"  (ivory #FAF8F3)

0 top padding, 88px bottom padding, container aligned. This is a full-width band
below the two-column block, not a third column. It is the only element on the
page with an ivory background.

- A 1px top hairline in line #E4E1D8 across the container, then 40px, then:
- One line, exactly: "Pertanyaan tentang privasi dapat dikirim ke
  info@quananta.com."
  Figtree 400, 17px, line-height 1.6, color ink, max-width 60ch. The email
  address is a link in ink with a 1px line-strong underline; hover makes the
  text and underline gold-text. No button, no form, no icon, no card.
- Nothing else in this band. The navy footer follows immediately.

RESPONSIVE NOTE FOR THIS SCREEN
At 1440 the table of contents is a sticky left column. Below 1025px it becomes a
plain list above the body (same eight rows, no stickiness), and the body drops to
one column with the same 68ch measure.
```

---

## B — Mobile 390 (jalankan hanya setelah A disetujui)

```text
Now produce the mobile version of the approved legal page at 390px width, inside
the same project. Duplicate the desktop screen you just approved; do not
overwrite it. Keep the approved mobile header (64px bar, menu button 44px, drawer
with the five nav items, language switcher, and ink "Hubungi Kami" CTA) and the
approved mobile footer exactly as they are.

CONTEXT
Same document on a phone. The reader scrolls; legibility and rhythm matter more
than density. Nothing may overflow horizontally at 360px.

COPY — do not change a single character. Same H1, same date line, same summary,
same eight section titles, same placeholder string in every body, same closing
contact line.

TOKENS AND FONTS — identical to the desktop screen. No new colors, no new
shadows, no cards.

LAYOUT
- Horizontal padding 20px, container full width.
- Hero: 64px top padding, 40px bottom padding. H1 Merriweather 400, 36px,
  line-height 1.14, letter-spacing -0.02em, color ivory; it may wrap to two
  lines. Date line 13px footer-muted, 12px below the H1. Summary 17px,
  line-height 1.55, color footer-text, 12px below the date line. Hairline 32px
  below the summary.
- Body: 48px top padding, 56px bottom padding.
- Table of contents: a plain list above the body, full width, no stickiness.
  Label "Di halaman ini" 12px uppercase, tracking 0.16em, muted. Each row 44px
  tall with a 1px bottom hairline; number 12px gold-text, title 15px ink.
- Body sections: 40px between sections, each with the 1px top hairline. Number
  12px uppercase gold-text; heading 22px Merriweather, line-height 1.3, 8px
  below the number; placeholder paragraph 17px, line-height 1.75, 16px below the
  heading, full width.
- Contact band: 1px top hairline, 24px above the line, 24px below it, 56px bottom
  padding, ivory background, one paragraph 17px with the email as an underlined
  ink link.
- No horizontal scroll at 360 or 390. Long words wrap; nothing is clipped.
- No CTA band, no sticky bottom bar, no share row.
```

---

## Setelah generate

1. Simpan HTML ke `design/stitch/legal/v1/desktop.html` dan `mobile.html`.
2. Screenshot penuh 1440 (A) dan 390 (B).
3. Ukur sebelum menilai: H1/date/summary satu kolom, TOC kolom 1–3 dengan kolom
   4 kosong, body 779 px dengan measure 68ch, hairline 1 px, jarak antar section
   48 px, band kontak ivory selebar container, tanpa overflow di 390/360.
4. Skor dengan rubrik 7 dimensi. Ambang minimum 4,5. Maksimal 3 putaran, 5
   catatan per putaran.
5. Jangan port sebelum skor ≥4,5. Satu layar ini mengesahkan `/privacy` dan
   `/terms` sekaligus; `/terms` memakai template yang sama dengan judul dan
   bagiannya sendiri.

## Checklist cepat sebelum kirim

- [ ] Satu H1; date line satu baris; ringkasan persis, dengan tanda kurung siku.
- [ ] Delapan bagian, judul persis, urutan persis, tanpa bagian tambahan.
- [ ] Setiap body persis "[ISI OLEH PENASIHAT HUKUM]", tampil sebagai paragraf.
- [ ] TOC delapan baris bernomor, sticky di desktop, datar di mobile.
- [ ] Band kontak ivory dengan tautan email bergaris bawah, tanpa tombol.
- [ ] Tanpa CTA band, gambar, ikon, breadcrumb, atau tautan "kembali".
- [ ] Tanpa overflow horizontal di 390 dan 360.

## Kontrak port (mengikat implementasi)

- **View.** `public/page.blade.php` diganti total: `legal-header`,
  `legal-content` (band putih), `legal-toc` (nav, kolom 1–3),
  `legal-document` (kolom 5–12), dan `legal-contact`. H1 dari `pages.title`, ringkasan
  dari `pages.excerpt`, badan dari blok konten yang dirender `BlockRenderer`.
  `/terms` memakai view yang sama; tidak ada cabang terpisah per slug.
- **Tanggal "Terakhir diperbarui"** diambil dari `pages.updated_at` yang
  diformat per locale (`10 Desember 2026` / `10 December 2026`) memakai
  `translatedFormat`. Tidak ada kolom baru: menyimpan halaman dari menu
  **Halaman** memang memperbarui tanggal itu, dan itulah arti baris tersebut.
- **TOC dibangun dari blok.** Pasangan blok `heading` (level 2) + `text` menjadi
  section; view memberi `id="bagian-{n}"`, menomori dua digit, dan menautkannya.
  Jumlah tautan mengikuti jumlah heading, jadi menambah bagian dari CMS tidak
  membuat TOC berbohong. Halaman dengan kurang dari tiga heading tidak
  menampilkan TOC (aturan yang sama dipakai `page-v1`).
- **Blok kontak** memakai `ContactSettings` untuk email, sehingga alamat di
  halaman legal, footer, dan halaman Kontak tidak bisa berbeda. Kalimatnya UI
  copy di `lang/site.php`, bukan konten legal.
- **CMS.** Semua teks dapat disunting dari menu **Halaman**: judul, ringkasan
  (excerpt), meta, heading bagian, dan body. Placeholder adalah blok `text`
  biasa; penasihat hukum mengganti isinya, bukan menambah field. Menjalankan
  ulang `LegalPageSeeder` tidak menimpa teks final (`firstOrCreate`).
- **Aksesibilitas.** Satu H1, heading berurutan tanpa lompatan, `<nav
  aria-label="Daftar isi">` dengan anchor yang benar, fokus terlihat di tautan
  TOC dan email, kontras lulus axe di terang dan gelap. `scroll-margin-top` pada
  setiap section supaya anchor tidak tertutup header.
- **Perf.** Tanpa gambar; budget default (perf 95, LCP 2500 ms, 250 kB) tanpa
  override. Tambahkan `/privacy` dan `/terms` ke `tools/perf/budgets.json`.
- **Consent checkbox Kontak** baru boleh ditambahkan setelah halaman ini berisi
  teks final; selama placeholder, checkbox tetap ditunda.