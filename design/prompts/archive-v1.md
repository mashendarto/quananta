# Prompt 06 — Arsip taksonomi v1 (`/blog/kategori/*`, `/blog/tag/*`)

Halaman keenam. Tujuannya memindahkan sistem editorial Wawasan ke halaman arsip:
satu masthead tipografis dengan tautan kembali, grid tiga kolom tanpa bingkai,
paginasi, dan strip taksonomi di bawahnya. Tidak ada sidebar — itu satu-satunya
perbedaan struktural dengan `/blog`.

Chrome tetap beku. Satu-satunya perbedaan chrome adalah state aktif nav:
**Wawasan** memakai state aktif yang sudah disetujui (semibold, garis emas 2px,
offset 6px) dan "Semua Wawasan" di dropdown memakai `aria-current="page"`.
Beranda, Layanan, Studi Kasus, dan Tentang tidak aktif.

> **Layar contoh: arsip Topik `manajemen-risiko`.** Dipilih karena label
> taksonominya punya tiga artikel — cukup untuk mengisi satu baris penuh grid
> tiga kolom — dan karena halaman ini memuat state aktif di strip taksonomi.
> Arsip kategori memakai template yang sama persis, hanya H1 dan letak state
> aktifnya berbeda; tidak perlu layar kedua.
>
> H1 memakai string copy deck §6 apa adanya: `Topik: <nama>`. Data demo menyimpan
> tag sebagai slug, jadi H1 yang benar untuk layar ini adalah
> `Topik: manajemen-risiko` — tulis persis begitu, huruf kecil dan bertanda
> hubung. Saat port, judul diselesaikan dari daftar topik (nama tampilan bila CMS
> menyimpannya sebagai teks biasa, slug bila tidak), sehingga untuk data demo
> hasilnya identik dengan layar ini.

Empat section: hero, grid, paginasi (tersembunyi), strip taksonomi. Desktop dulu;
mobile hanya setelah desktop disetujui. Halaman ini tidak punya CTA band, sidebar,
breadcrumb, pencarian, filter, sort, atau hitungan artikel.

## Sebelum paste

1. Buka **project Stitch yang sama**. Jangan buat project baru.
2. **Duplikat screen `Quananta — Wawasan (Desktop)`** yang baru disetujui. Jangan
   menimpa sumbernya. Beri nama "Quananta — Arsip Topik (Desktop)".
3. Ganti hanya **AREA KONTEN** antara header dan footer. Header/footer identik
   dengan layar Wawasan, termasuk state aktif nav.
4. Jangan unggah referensi visual baru. Jangan pakai template. Jangan minta
   "make it more attractive".
5. Jalankan **A** (desktop 1440). Berhenti. Kirim HTML + screenshot. Baru **B**
   (mobile 390) setelah A disetujui.

Gambar yang dipakai sudah ada di project: lengkung (insight-1), ruang rapat
(insight-2), dan menara kaca (insight-3). Jangan mencari gambar baru.

---

## A — Desktop 1440

```text
Build the taxonomy archive page (/blog/tag/manajemen-risiko) inside the existing
approved chrome project. Keep the approved header and footer exactly as they are
— same markup, colors, fonts, nav items, dropdowns, language switcher and
"Hubungi Kami" CTA. The only allowed change is the active nav state: "Wawasan"
is semibold with a 2px gold underline offset 6px, and the "Semua Wawasan" item
inside its dropdown carries aria-current="page". Every other nav item is inactive.

Replace only the content area with the four sections below, in this order.

CONTEXT
Quananta is an Indonesian financial consulting firm: structured project
financing, bank relationship management, credit portfolio advisory. Audience:
CFOs, finance directors, corporate finance teams, partner banks. Tone:
authoritative, calm, editorial, understated — a filtered index of articles, not a
sales page and not a search results screen.

VISUAL DIRECTION
Premium editorial corporate. Large calm typography, thin rules, generous white
space. Photographs carry the only color; the page itself stays ink, ivory and
paper. No cards with shadows, no rounded panels, no badges, no pills, no chips.
Do not copy any specific brand.

DESIGN TOKENS — use exactly these values, no other colors:
ink #0F172A; ink-soft #1A2542; paper #FFFFFF; ivory #FAF8F3; ivory-deep #F3F0E8;
line #E4E1D8; line-strong #CFCBBD; muted #5B6472; gold #D4A843; gold-text #7A6608;
footer-text #E8E6DF; footer-muted #A3B0C2; dark-hairline #24324D.
Fonts: Merriweather (400, 700) for all headings and numerals; Figtree (400, 500,
600) for body, labels and UI. Border radius 2px on buttons, inputs and the select;
0 on images and section blocks; never above 4px. The only shadow allowed is the
approved dropdown shadow. No gradient anywhere.

PAGE RHYTHM — navy page hero · white content · navy footer. No CTA band, no
sidebar, no vertical rule on this page. Do NOT add hairline dividers between
sections; separation comes from space. Container max-width 1280px, horizontal
padding 48px.

TYPOGRAPHY
One H1 only. H1: Merriweather 400, 56px from 1025 to 1279, 64px from 1280,
line-height 1.08, letter-spacing -0.02em. Section H2: Merriweather 400, 36px,
line-height 1.2. Card titles: Merriweather 400, 24px, line-height 1.3. Body:
Figtree 400, 16–17px, line-height 1.65. Labels and meta: Figtree 600, 12px,
uppercase, letter-spacing 0.16em. Never center-align anything on this page.

────────────────────────────────────────
SECTION 1 — data-section="page-hero"  (dark #0F172A)

Compact masthead, left aligned. Padding 88px top / 72px bottom. No image, no
eyebrow, no buttons, no metrics, no count of articles.

- Back link first, 32px below the header: an arrow glyph and the text
  "Kembali ke blog", Figtree 500 15px, line-height 1.4, color footer-muted,
  44px minimum height, hover ivory with a 1px gold underline offset 4px.
- 28px gap, then the H1: "Topik: manajemen-risiko"
  Merriweather 400, 64px at 1440, line-height 1.08, letter-spacing -0.02em,
  color ivory. One line at 1440.
- No subheadline, no description, no date.

A single 1px horizontal rule in dark-hairline #24324D at the bottom of the
section, inside the container, 48px below the H1. Nothing else.

────────────────────────────────────────
SECTION 2 — data-section="post-grid"  (paper #FFFFFF)

Padding 72px top / 96px bottom, full container width (1184px at 1440). No
section heading: the H1 already names the archive, so the grid starts directly
with the cards.

Grid: 3 columns at 1025px and wider, 40px column gap, 56px row gap. Each column
is 368px at 1440. Three articles in this exact order — the CMS controls the
order, so do not re-sort them.

Each item is an editorial block, not a card: no box, no border around the block,
no shadow, no background, no padding frame. Stack inside each item:
- a 16:9 photograph, full column width (368×207 at 1440), 0 radius, 1px border in
  line #E4E1D8, object-fit cover; the alt is the article title;
- 20px gap, then the date kicker, Figtree 600 12px uppercase, letter-spacing
  0.16em, color gold-text;
- 10px gap, then the title as h2, Merriweather 400 24px, line-height 1.3, ink,
  maximum three lines;
- 12px gap, then the summary, Figtree 400 16px, line-height 1.6, color muted,
  maximum three lines;
- 16px gap, then "Baca →", Figtree 500 16px, ink, underline 1px offset 4px,
  44px minimum height. The link is pushed to the bottom of the row so every
  "Baca →" sits on the same line even when titles differ by a line. Hover turns
  it gold-text and shifts the arrow 2px.
The photograph and the title both link to the article.

Articles, in this exact order (verbatim, including punctuation):

1. 8 Desember 2026
   Membaca Siklus Suku Bunga untuk Keputusan Pembiayaan
   Bagaimana pergerakan suku bunga memengaruhi tenor, biaya, dan struktur
   pembiayaan proyek.
   → /blog/membaca-siklus-suku-bunga-pembiayaan
   (arch photograph — the same image the approved Wawasan listing uses for its
   featured post)

2. 6 Desember 2026
   Restrukturisasi Utang: Kapan dan Bagaimana Memulainya
   Sinyal awal tekanan arus kas dan langkah restrukturisasi yang menjaga
   kepercayaan kreditur.
   → /blog/restrukturisasi-utang-kapan-memulai
   (meeting-room photograph — the same image the approved Wawasan listing uses
   for its second card)

3. 5 Desember 2026
   Menyusun Portofolio Kredit yang Tahan Siklus
   Diversifikasi sektor, batas konsentrasi, dan uji stres sederhana untuk
   portofolio kredit yang lebih tahan guncangan.
   → /blog/menyusun-portofolio-kredit-tahan-siklus
   (glass-tower photograph — the same image the approved Wawasan listing uses
   for its third card)

The first card image is the LCP candidate: eager, fetchpriority="high", explicit
width/height. The second and third are loading="lazy" with fetchpriority="low".

────────────────────────────────────────
INLINE EMPTY STATE — inside post-grid, hidden by default

After the grid, include a block with the `hidden` attribute: one line
"Belum ada konten." in 17px muted. No illustration, no icon, no card, no link. It
is required when the taxonomy has no posts; it must not show in the default
screen.

────────────────────────────────────────
SECTION 3 — data-section="pagination"  (paper #FFFFFF, hidden by default)

A single row under the grid with a 1px hairline top in line #E4E1D8, padding top
32px. It must exist in the markup but carry the `hidden` attribute, because this
taxonomy has one page. Controls: "Sebelumnya" (muted, aria-disabled), page "1"
with aria-current="page" and a gold underline, page "2", "Berikutnya" with a →.
Figtree 500, 15px, 44px minimum height, 24px gaps. Do not invent a record count
and do not show the row in the default screen.

────────────────────────────────────────
SECTION 4 — data-section="taxonomy-strip"  (paper #FFFFFF)

64px below the pagination row, separated from the content above by a single 1px
hairline in line #E4E1D8 across the container, then 48px of padding. Two blocks
side by side on one row: "Kategori" on the left and "Topik" on the right, aligned
to the same top edge, 64px column gap. No panel, no background, no radius, no
shadow, no pills, no chips, no tag cloud with boxes.

Block 1 — "Kategori" as h2: Figtree 600 12px uppercase, letter-spacing 0.16em,
color muted, 0 margin, 20px below. Under it, four links in one wrapping row with
24px horizontal and 8px vertical gaps, each at least 44px tall and vertically
centered, Figtree 400 16px ink, hover gold-text with a 1px underline offset 4px:
"Manajemen Risiko" → /blog/kategori/manajemen-risiko
"Pembiayaan Korporasi" → /blog/kategori/pembiayaan-korporasi
"Perbankan & Kredit" → /blog/kategori/perbankan-kredit
"Restrukturisasi" → /blog/kategori/restrukturisasi

Block 2 — "Topik" as h2, same style as "Kategori", 20px below. Under it, six
links in one wrapping row with the same gaps and the same 16px size:
"manajemen-risiko" → /blog/tag/manajemen-risiko
"pembiayaan" → /blog/tag/pembiayaan
"perbankan" → /blog/tag/perbankan
"portofolio" → /blog/tag/portofolio
"restrukturisasi" → /blog/tag/restrukturisasi
"suku-bunga" → /blog/tag/suku-bunga

Write the topic names exactly as shown, lowercase, with the hyphen. No counts
next to any name.

ACTIVE STATE — this page is the archive for the topic "manajemen-risiko", so that
one link is the current page: color gold-text #7A6608, 1px underline in gold with
4px offset, and aria-current="page". Everything else in both blocks stays ink and
unmarked. Do not box it, do not fill it, do not add a dot or an arrow.

────────────────────────────────────────
RULES
- Do not add sections, breadcrumbs, counts ("3 artikel"), search, filters, sort,
  CTA bands, testimonials, logos, newsletter blocks, related posts, or a sidebar.
- Do not change any word of copy. Do not add punctuation or capitalize differently.
- Do not use icons, SVG, badges or logos anywhere on this page.
- All links must be real paths; no href="#".
- Focus-visible: 2px gold-text outline, 2px offset, on every interactive element.
```

---

## B — Mobile 390 (jalankan hanya setelah A disetujui)

```text
Using the approved taxonomy archive page, produce the same page at 390px width.
Change layout only — keep every color, font, rule, and every word of copy. Keep
the approved mobile header (64px, wordmark + menu button) and the approved mobile
footer (single column). Do not redesign the chrome.

STACKING RULES
- Page hero: back link 15px on its own line; H1 "Topik: manajemen-risiko" 36px,
  line-height 1.14, maximum two lines, no single-word last line; padding 64px top
  / 48px bottom; the hairline stays.
- Grid: one column, 48px top padding, 64px bottom, 40px row gap. Card images 16:9
  full width; date 11px; titles 22px, maximum three lines; summaries 16px,
  maximum three lines; "Baca →" 44px tall.
- Pagination stays hidden; the empty state stays hidden.
- Taxonomy strip: 48px top padding / 64px bottom; the two blocks stack, "Kategori"
  first then "Topik", 32px apart; labels 11px; links 16px, 44px tall, 8px between
  rows; the active topic keeps the gold-text color and gold underline.
- No horizontal scroll at 360 or 390. Every link at least 44px tall.
- Do not hide, truncate or reorder any of the three articles.
```

---

## Setelah generate

Kirim ke saya:

1. File HTML hasil ekspor.
2. Screenshot penuh 1440 (bukan hanya viewport pertama).
3. Catatan bila Stitch menolak, menghapus, atau menambah sesuatu.
4. Nomor screen yang dihasilkan — pastikan screen Home, chrome specimen, Wawasan,
   dan Detail Artikel tidak berubah.

Saya simpan di `design/stitch/archive/v1/`, nilai dengan `04-evaluation-rubric.md`,
dan balas maksimal 5 catatan.

## Checklist cepat sebelum kirim

- [ ] Hanya 4 section: `page-hero`, `post-grid`, `pagination`, `taxonomy-strip`.
      Pagination dan empty state ada di markup tetapi hidden.
- [ ] Satu H1 "Topik: manajemen-risiko" (huruf kecil, bertanda hubung); tiga judul
      artikel sebagai h2; H2 "Kategori" dan "Topik" di strip.
- [ ] Hero berisi tautan "← Kembali ke blog" dan H1 saja — tanpa subjudul,
      tanpa hitungan artikel.
- [ ] Grid tiga kolom berisi tiga artikel, urutan benar, tanpa kartu berbingkai.
- [ ] Kartu pertama eager + `fetchpriority="high"`; dua kartu lain lazy.
- [ ] Strip taksonomi: 4 kategori + 6 topik, tanpa jumlah, "manajemen-risiko"
      ditandai aktif (emas + garis bawah + `aria-current="page"`).
- [ ] Tidak ada sidebar, CTA band, breadcrumb, pencarian, filter, atau sort.
- [ ] Tidak ada `href="#"`, tidak ada copy baru, tidak ada pil/ikon/shadow kartu.