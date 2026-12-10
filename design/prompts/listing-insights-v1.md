# Prompt 05 — Listing Wawasan v1 (`/blog`)

Halaman kelima. Tujuannya memindahkan sistem editorial ke indeks artikel: satu
hero tipografis, satu artikel unggulan, grid dua kolom, dan sidebar taksonomi —
tanpa mengubah chrome dan tanpa menambah section.

Chrome tetap beku. Satu-satunya perbedaan chrome adalah state aktif nav:
**Wawasan** memakai state aktif yang sudah disetujui (semibold, underline emas
2px, offset 6px), dan item "Semua Wawasan" di dalam dropdown memakai
`aria-current="page"`. Beranda, Layanan, Studi Kasus, dan Tentang tidak aktif.
Home A/B tetap style anchor; kartu artikel mengikuti pola kartu Studi Kasus dan
Artikel Terkait yang sudah disetujui (foto 16:9, kicker tanggal emas, judul
Merriweather, tautan "Baca →" yang didorong ke dasar kartu).

> **Keputusan copy:** H1 memakai usulan copy deck §5 — `Wawasan` — dengan meta
> title `Wawasan — Quananta` (kunci baru `blog.index_title` saat porting).
> Alasannya sama dengan yang tertulis di deck: nav sudah memakai "Wawasan", jadi
> H1 dan nav harus sejalan. `site.blog.title` ("Terbaru dari Blog") tetap dipakai
> judul section di Home dan judul RSS, jadi jangan mengubahnya.

Lima section (hero, unggulan, grid, pagination tersembunyi, sidebar), urutan tetap.
Desktop dulu; mobile hanya setelah desktop disetujui. Halaman ini tidak punya CTA
band, filter, breadcrumb, atau kotak pencarian.

## Sebelum paste

1. Buka **project Stitch yang sama**. Jangan buat project baru.
2. **Duplikat screen chrome yang sudah disetujui** —
   `Quananta — Desktop Chrome Specimen` (header + footer + area konten netral),
   atau screen **Detail Artikel** yang baru disetujui bila specimen sudah tidak
   ada. Jangan menimpa sumbernya. Beri nama "Quananta — Wawasan (Desktop)".
3. Ganti hanya **AREA KONTEN** antara header dan footer. Header/footer identik.
4. Jangan unggah referensi visual baru. Jangan pakai template. Jangan minta
   "make it more attractive".
5. Jalankan **A** (desktop 1440). Berhenti. Kirim HTML + screenshot. Baru **B**
   (mobile 390) setelah A disetujui.

---

## A — Desktop 1440

```text
Build the Insights listing page (/blog) inside the existing approved chrome
project. Keep the approved header and footer exactly as they are — same markup,
colors, fonts, nav items, dropdowns, language switcher and "Hubungi Kami" CTA.
The only allowed change is the active nav state: "Wawasan" is semibold with a 2px
gold underline offset 6px, and the "Semua Wawasan" item inside its dropdown
carries aria-current="page". Every other nav item is inactive.

Replace only the content area with the four sections below, in this order.

CONTEXT
Quananta is an Indonesian financial consulting firm: structured project
financing, bank relationship management, credit portfolio advisory. Audience:
CFOs, finance directors, corporate finance teams, partner banks. Tone:
authoritative, calm, editorial, understated — the index page of a printed annual
report, not a SaaS blog. This page is an index of articles, not a sales page.

VISUAL DIRECTION
Premium editorial corporate. Large calm typography, thin rules, generous white
space. Photographs carry the only color; the page itself stays ink, ivory and
paper. No cards with shadows, no rounded panels, no badges, no chips. Do not copy
any specific brand.

DESIGN TOKENS — use exactly these values, no other colors:
ink #0F172A; ink-soft #1A2542; paper #FFFFFF; ivory #FAF8F3; ivory-deep #F3F0E8;
line #E4E1D8; line-strong #CFCBBD; muted #5B6472; gold #D4A843; gold-text #7A6608;
footer-text #E8E6DF; footer-muted #A3B0C2; dark-hairline #24324D.
Fonts: Merriweather (400, 700) for all headings and numerals; Figtree (400, 500,
600) for body, labels and UI. Border radius 2px on buttons, inputs and the select;
0 on images and section blocks; never above 4px. The only shadow allowed is the
approved dropdown shadow. No gradient anywhere.

PAGE RHYTHM — navy page hero · white content with a 3/4 + 1/4 split · white
pagination row (hidden) · navy footer. No CTA band on this page. Do NOT add
hairline dividers between sections; separation comes from space. Container
max-width 1280px, horizontal padding 48px.

TYPOGRAPHY
One H1 only. H1: Merriweather 400, 56px from 1025 to 1279, 64px from 1280,
line-height 1.08, letter-spacing -0.02em. Section H2: Merriweather 400, 36px,
line-height 1.2. Featured title: Merriweather 400, 40px, line-height 1.2. Card
titles: Merriweather 400, 26px, line-height 1.3. Body: Figtree 400, 16–17px,
line-height 1.65. Labels and meta: Figtree 600, 12px, uppercase, letter-spacing
0.16em. Never center-align anything on this page.

────────────────────────────────────────
SECTION 1 — data-section="page-hero"  (dark #0F172A)

Compact masthead, not the homepage hero. Padding 88px top / 72px bottom, left
aligned. No image, no eyebrow, no buttons, no metrics.

H1: "Wawasan"
Subheadline below, max-width 680px, 20px, color footer-text:
"Wawasan tentang pembiayaan terstruktur, perbankan, dan pertumbuhan bisnis."

A single 1px horizontal rule in dark-hairline #24324D at the bottom of the
section, inside the container, is allowed. Nothing else.

────────────────────────────────────────
CONTENT LAYOUT — 3/4 + 1/4

Below the hero, a two-column region: an 8-column content column and a 4-column
sidebar, 64px column gap, max-width 1280px. The content column holds sections 2,
3 and 4. The sidebar is section 5 and starts level with the featured post. The
sidebar is separated from the content by a single 1px vertical rule in line
#E4E1D8 with 48px of breathing room, not by a panel, background, or border box.

────────────────────────────────────────
SECTION 2 — data-section="featured-post"  (paper #FFFFFF)

Padding 0 top / 64px bottom. This is the page's opening editorial block, not a
framed card: no border, no shadow, no background, no radius.

Stack, left aligned, in the content column:
- Label, Figtree 600 12px uppercase, letter-spacing 0.16em, color gold-text:
  "Artikel Unggulan"
- 16px gap, then a 16:9 photograph, full content-column width (888×500 at 1440),
  1px border in line #E4E1D8, object-fit cover, 0 radius.
- 24px gap, then the title as h2, Merriweather 400 40px, line-height 1.2, ink,
  maximum two lines.
- 12px gap, then the summary, Figtree 400 17px, line-height 1.65, color muted,
  maximum two lines.
- 20px gap, then one meta row: date, Figtree 600 12px uppercase letter-spacing
  0.16em color muted, then 24px, then "Baca →", Figtree 500 16px, ink, underline
  1px offset 4px, 44px minimum height. Hover turns the link gold-text and shifts
  the arrow 2px.
The photograph and the title both link to the article. The label is not a link.

Featured article (verbatim):
Label: Artikel Unggulan
Date: 8 Desember 2026
Title: Membaca Siklus Suku Bunga untuk Keputusan Pembiayaan
Summary: Bagaimana pergerakan suku bunga memengaruhi tenor, biaya, dan struktur
pembiayaan proyek.
Link: /blog/membaca-siklus-suku-bunga-pembiayaan

This photograph is the LCP element on mobile: it must be eager, not lazy, with
fetchpriority="high" and explicit width/height.

────────────────────────────────────────
SECTION 3 — data-section="post-grid"  (paper #FFFFFF)

Padding 0 top / 0 bottom inside the content column (the pagination row owns the
bottom space).

H2: "Semua Artikel", Merriweather 400 36px, ink, 0 top margin and 40px bottom
margin.

Grid: 2 columns, 40px column gap / 56px row gap, three items in this exact order
— the CMS controls the order, so do not re-sort them.

Each item is an editorial block, not a card: no box, no border, no shadow, no
background, no padding frame. Stack inside each item:
- a 16:9 photograph, full column width (424×239 at 1440), 0 radius, 1px border in
  line #E4E1D8, object-fit cover; the alt is the article title;
- 20px gap, then the date kicker, Figtree 600 12px uppercase, letter-spacing
  0.16em, color gold-text;
- 10px gap, then the title as h3, Merriweather 400 26px, line-height 1.3, ink,
  maximum three lines;
- 12px gap, then the summary, Figtree 400 16px, line-height 1.6, color muted,
  maximum three lines;
- 16px gap, then "Baca →", Figtree 500 16px, ink, underline 1px offset 4px,
  44px minimum height. The link is pushed to the bottom of the row so every
  "Baca →" in a row sits on the same line even when titles differ by a line.
  Hover turns it gold-text and shifts the arrow 2px.
The photograph and the title both link to the article.

Articles, in this exact order (verbatim, including punctuation):

1. 7 Desember 2026
   Lima Pertanyaan Sebelum Mengajukan Kredit Investasi
   Daftar periksa praktis agar pengajuan kredit investasi lolos analisis bank
   tanpa revisi berulang.
   → /blog/lima-pertanyaan-sebelum-kredit-investasi

2. 6 Desember 2026
   Restrukturisasi Utang: Kapan dan Bagaimana Memulainya
   Sinyal awal tekanan arus kas dan langkah restrukturisasi yang menjaga
   kepercayaan kreditur.
   → /blog/restrukturisasi-utang-kapan-memulai

3. 5 Desember 2026
   Menyusun Portofolio Kredit yang Tahan Siklus
   Diversifikasi sektor, batas konsentrasi, dan uji stres sederhana untuk
   portofolio kredit yang lebih tahan guncangan.
   → /blog/menyusun-portofolio-kredit-tahan-siklus

The three card photographs are the meeting-room, glass-tower and arch photographs
already used on the approved Home insights and on the approved article detail.
Do not source new images. (The arch photo appears twice because the demo CMS
reuses it for two posts; in production every card has its own photo.)

All card images are loading="lazy" with fetchpriority="low".

────────────────────────────────────────
INLINE EMPTY STATE — inside post-grid, hidden by default

After the grid, include a block with the `hidden` attribute: one line
"Belum ada konten." in 17px muted. No illustration, no icon, no card, no link. It
is required when the CMS has no posts; it must not show in the default screen.

────────────────────────────────────────
SECTION 4 — data-section="pagination"  (paper #FFFFFF, hidden by default)

A single row under the grid with a 1px hairline top in var(--color-line), padding
top 32px and 96px bottom. It must exist in the markup but carry the `hidden`
attribute, because the demo has one page. Controls: "Sebelumnya" (muted,
aria-disabled), page "1" with aria-current="page" and a gold underline, page "2",
"Berikutnya" with a →. Figtree 500, 15px, 44px minimum height, 24px gaps. Do not
invent a record count and do not show the row in the default screen.

────────────────────────────────────────
SECTION 5 — data-section="sidebar-taxonomy"  (paper #FFFFFF)

Sticky at 96px from the top of the viewport while the content column scrolls.
Left padding 48px, 1px left border in line #E4E1D8, no background, no radius, no
shadow. Two blocks separated by a 1px hairline in line #E4E1D8 with 40px above
and below it. Do not add a third block, a newsletter box, a search box, a CTA, or
"terbaru" links.

Block 1:
- Heading "Kategori" as h2: Figtree 600 12px uppercase, letter-spacing 0.16em,
  color muted, 0 margin, 16px below.
- Four links, stacked, 12px apart, Figtree 400 16px, ink, 44px minimum height,
  hover gold-text underline offset 4px:
  "Manajemen Risiko" → /blog/kategori/manajemen-risiko
  "Pembiayaan Korporasi" → /blog/kategori/pembiayaan-korporasi
  "Perbankan & Kredit" → /blog/kategori/perbankan-kredit
  "Restrukturisasi" → /blog/kategori/restrukturisasi

Block 2:
- Heading "Topik" as h2, same style as "Kategori", 16px below.
- Six links, stacked, 12px apart, 44px minimum height, each a full-width row with
  the topic name on the left and its count on the right, both on the same
  baseline. Topic name Figtree 400 16px ink; count Figtree 400 13px muted.
  Hover turns the name gold-text with underline offset 4px; the count stays muted.
  "manajemen-risiko" (3) → /blog/tag/manajemen-risiko
  "pembiayaan" (2) → /blog/tag/pembiayaan
  "perbankan" (1) → /blog/tag/perbankan
  "portofolio" (1) → /blog/tag/portofolio
  "restrukturisasi" (1) → /blog/tag/restrukturisasi
  "suku-bunga" (1) → /blog/tag/suku-bunga
  Write the topic names exactly as shown, lowercase, with the hyphen.

────────────────────────────────────────
RULES
- Do not add sections, breadcrumbs, counts ("N artikel"), search, filters, sort,
  CTA bands, testimonials, logos, or newsletter blocks.
- Do not change any word of copy. Do not add punctuation or capitalize differently.
- Do not use icons, SVG, badges or logos anywhere on this page.
- All links must be real paths; no href="#".
- Focus-visible: 2px gold-text outline, 2px offset, on every interactive element.
```

---

## B — Mobile 390 (jalankan hanya setelah A disetujui)

```text
Using the approved Insights listing page, produce the same page at 390px width.
Change layout only — keep every color, font, rule, and every word of copy. Keep
the approved mobile header (64px, wordmark + menu button) and the approved mobile
footer (single column). Do not redesign the chrome.

STACKING RULES
- Page hero: H1 36px, one line; subheadline 17px; padding 64px top / 48px bottom.
- Content becomes one column; the sidebar moves below the grid. Drop the vertical
  rule; the sidebar gets a 1px top hairline instead.
- Featured post: 40px top padding, 48px bottom; 16:9 image full width; label 11px;
  title 28px, maximum three lines, no single-word last line; summary 16px;
  meta row stays one line with the date and "Baca →" 16px apart.
- Post grid: H2 "Semua Artikel" 26px, 48px top, 32px bottom; one column, 40px row
  gap; card images 16:9 full width; date 11px; titles 22px; summaries 16px;
  "Baca →" 44px tall.
- Sidebar: 48px top padding / 64px bottom; "Kategori" and "Topik" 11px; links
  16px, 44px tall; 12px apart; counts 13px.
- Empty state and pagination stay hidden.
- No horizontal scroll at 360 or 390. Every link at least 44px tall.
- Do not hide, truncate or reorder any of the four articles.
```

---

## Setelah generate

Kirim ke saya:

1. File HTML hasil ekspor.
2. Screenshot penuh 1440 (bukan hanya viewport pertama).
3. Catatan bila Stitch menolak, menghapus, atau menambah sesuatu.
4. Nomor screen yang dihasilkan — pastikan screen Home, chrome specimen, dan
   Detail Artikel tidak berubah.

Saya simpan di `design/stitch/listing-insights/v1/`, nilai dengan
`04-evaluation-rubric.md`, dan balas maksimal 5 catatan.

## Checklist cepat sebelum kirim

- [ ] Hanya 5 section: `page-hero`, `featured-post`, `post-grid`, `pagination`,
      `sidebar-taxonomy`. Pagination dan empty state ada di markup tetapi hidden.
- [ ] Satu H1 "Wawasan"; H2 "Semua Artikel", "Kategori", "Topik"; judul artikel
      h3.
- [ ] Featured: label "Artikel Unggulan", foto 16:9, judul 40px, ringkasan,
      tanggal 8 Desember 2026, "Baca →".
- [ ] Grid 2 kolom berisi tiga artikel, urutan benar, tanpa kartu berbingkai.
- [ ] Sidebar: 4 kategori + 6 topik dengan jumlah, urutan benar, sticky di
      desktop, garis vertikal 1px.
- [ ] Foto featured eager + `fetchpriority="high"`; tiga foto grid lazy.
- [ ] Pagination ada di markup tetapi hidden; tidak ada hitungan artikel.
- [ ] Nav "Wawasan" aktif (dan "Semua Wawasan" `aria-current="page"`); chrome lain
      identik.
- [ ] Tidak ada CTA band, filter, breadcrumb, pencarian, atau newsletter.
- [ ] Tidak ada `href="#"`, tidak ada copy baru.
- [ ] Tidak ada gradient, shadow kartu, pil, ikon, atau header terpusat.