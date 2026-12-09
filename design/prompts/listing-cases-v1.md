# Prompt 04 — Listing Studi Kasus v1 (`/case-studies`)

Halaman keempat setelah chrome, Home A/B, dan Listing Layanan. Tujuannya
memindahkan sistem editorial ke daftar studi kasus: satu hero tipografis, satu
baris filter, dan grid kartu bergambar — tanpa mengubah chrome dan tanpa
menambah section.

Chrome tetap beku. Satu-satunya perbedaan chrome adalah state aktif nav: **Studi
Kasus** semibold, underline emas 2px, offset 6px, `aria-current="page"`.
Beranda dan Layanan kehilangan state aktif. Home A/B tetap style anchor.

Empat section, urutan tetap. Desktop dulu; mobile hanya setelah desktop disetujui.
Override performa sementara `/case-studies` (perf 92 / LCP 3200 / 400 kB)
dievaluasi ulang setelah port: kartu 3:2 lebih berat dari band 2,4:1 yang
sekarang dipakai, jadi override hanya dihapus bila pengukuran benar-benar masuk
default. Jangan menambah gambar atau animasi di luar tiga kartu 3:2 itu.

## Sebelum paste

1. Buka **project Stitch yang sama**. Jangan buat project baru.
2. **Duplikat screen chrome yang sudah disetujui** —
   `Quananta — Desktop Chrome Specimen` (header + footer + area konten netral).
   Ini basis terbersih: tidak ada konten Home yang harus dihapus. Kalau screen itu
   sudah tidak ada, duplikat screen **Home** yang approved. Jangan menimpa
   sumbernya. Beri nama "Quananta — Studi Kasus (Desktop)".
3. Ganti hanya **AREA KONTEN** antara header dan footer. Header/footer identik.
4. Jangan unggah referensi visual baru. Jangan pakai template. Jangan minta
   "make it more attractive".
5. Jalankan **A** (desktop 1440). Berhenti. Kirim HTML + screenshot. Baru **B**
   (mobile 390) setelah A disetujui.

---

## A — Desktop 1440

```text
Build the Case Studies listing page (/case-studies) inside the existing approved
chrome project. Keep the approved header and footer exactly as they are — same
markup, colors, fonts, nav items, language switcher and "Hubungi Kami" CTA. The
only allowed change is the active nav state: "Studi Kasus" is semibold with a 2px
gold underline offset 6px and aria-current="page" on its own link (it has no
dropdown); "Beranda" and "Layanan" have no active state.

Replace only the content area with the four sections below, in this order.

CONTEXT
Quananta is an Indonesian financial consulting firm: structured project
financing, bank relationship management, credit portfolio advisory. Audience:
CFOs, finance directors, corporate finance teams, partner banks. Tone:
authoritative, calm, editorial, understated — the index page of a printed annual
report, not a SaaS blog. This page is an index of client case studies, not a
sales page.

VISUAL DIRECTION
Premium editorial corporate. Large calm typography, thin rules, generous white
space. Photographs carry the only color; the page itself stays ink, ivory and
paper. No cards with shadows, no rounded panels, no badges. Do not copy any
specific brand.

DESIGN TOKENS — use exactly these values, no other colors:
ink #0F172A; ink-soft #1A2542; paper #FFFFFF; ivory #FAF8F3; ivory-deep #F3F0E8;
line #E4E1D8; line-strong #CFCBBD; muted #5B6472; gold #D4A843; gold-text #7A6608;
footer-text #E8E6DF; footer-muted #A3B0C2; dark-hairline #24324D.
Fonts: Merriweather (400, 700) for all headings and numerals; Figtree (400, 500,
600) for body, labels and UI. Border radius 2px on buttons, inputs and the select;
0 on images and section blocks; never above 4px. The only shadow allowed is the
approved dropdown shadow. No gradient anywhere.

PAGE RHYTHM — navy page hero · ivory filter strip · white case grid ·
white pagination row with a hairline top · navy footer. No CTA band on this page.
Do NOT add hairline dividers between sections; separation comes from the surface
change. Container max-width 1280px, horizontal padding 48px.

TYPOGRAPHY
One H1 only. H1: Merriweather 400, 56px from 1025 to 1279, 64px from 1280,
line-height 1.08, letter-spacing -0.02em. Card titles: Merriweather 400, 26px,
line-height 1.25. Body: Figtree 400, 16–17px, line-height 1.65. Labels and meta:
Figtree 600, 12px, uppercase, letter-spacing 0.16em. Never center-align anything
on this page.

────────────────────────────────────────
SECTION 1 — data-section="page-hero"  (dark #0F172A)

Compact masthead, not the homepage hero. Padding 88px top / 72px bottom, left
aligned. No image, no eyebrow, no buttons, no metrics.

H1: "Studi Kasus"
Subheadline below, max-width 680px, 20px, color footer-text:
"Hasil nyata yang kami capai untuk klien."

A single 1px horizontal rule in dark-hairline #24324D at the bottom of the
section, inside the container, is allowed. Nothing else.

────────────────────────────────────────
SECTION 2 — data-section="filter-bar"  (ivory #FAF8F3)

One row, left aligned, padding 40px 0. It must be a real GET form:
<form method="get" action="/case-studies">. Do not add a second filter row.

- Text input, type="search", name="q", height 48px, width 360px, background
  paper, 1px border var(--color-line-strong), radius 2px, placeholder exactly
  "Cari studi kasus...". Include a visually hidden label reading exactly
  "Cari studi kasus...".
- Select, name="service", height 48px, width 280px, background paper, 1px border
  var(--color-line-strong), radius 2px. Include a visually hidden label "Filter
  berdasarkan layanan". First option value="" reads exactly "Semua layanan".
  The remaining six options are the six service titles, in this order:
  "Pembiayaan Proyek Terstruktur", "Manajemen Relasi Bank",
  "Advisory Portofolio Kredit", "Instrumen Bank & Penjaminan",
  "Transaksi Perdagangan Internasional", "Risk Advisory".
- Button to their right: gold accent #D4A843, navy text #0F172A, label exactly
  "Cari", height 48px, padding 0 32px, radius 2px, 12px gap between controls.
- A clear link labeled exactly "Hapus pencarian" must exist in the markup but be
  hidden by default (the page opens with no query).
- Results line "Hasil untuk \"restrukturisasi\"" must exist in the markup with
  aria-live="polite" and be hidden by default. Do not show a result count.

No sort control, no category chips, no sidebar.

────────────────────────────────────────
SECTION 3 — data-section="case-grid"  (white #FFFFFF)

Padding 96px top / 120px bottom. No section heading — the H1 already names the
page. Do not invent an H2, a count, a category label, or a "Lihat semua" link.

Grid: 3 columns from 1025, 2 columns from 768 to 1024, gap 32px column / 56px
row. Three items, in this exact order — the CMS controls the order, so do not
re-sort them.

Each item is an editorial block, not a card: no box, no border, no shadow, no
background, no padding frame. Stack inside each item:
- a 3:2 photograph, full width of the column, 0 radius, 1px border var(--color-line),
  object-fit cover. Use the same three case-study photographs already used on the
  approved Home case cards (manufacturing floor, warehouse aisle, office facade)
  in that order. The image alt is the case-study title.
- 20px gap, then the client line, Figtree 600, 12px, uppercase, letter-spacing
  0.16em, color gold-text: "Klien: PT Nusantara Manufaktur".
- 10px gap, then the title as h2, ink, Merriweather 400, 26px.
- 12px gap, then the summary, muted #5B6472, 16px, line-height 1.6, max 3 lines.
- 16px gap, then a text link "Lihat detail" with a → arrow, navy, underline with
  4px offset, gold underline on hover. 44px minimum height.

Items (use verbatim, including punctuation):

1. Klien: PT Nusantara Manufaktur
   Restrukturisasi Utang Korporasi
   Menata ulang struktur utang korporasi manufaktur nasional untuk memperpanjang
   tenor dan menurunkan biaya modal.

2. Klien: PT Arunika Pangan Sejahtera
   Pendanaan Ekspansi Pabrik
   Menyusun paket pembiayaan campuran untuk ekspansi kapasitas produksi dan
   modernisasi lini pabrik.

3. Klien: PT Cakrawala Niaga
   Optimasi Portofolio Kredit
   Mengevaluasi portofolio kredit dan merancang ulang kebijakan risiko untuk
   menekan rasio kredit bermasalah.

Every "Lihat detail" link points to its own path:
/case-studies/case-study-1, /case-studies/case-study-2, /case-studies/case-study-3.

The first card's photograph is the LCP element on mobile: give it eager loading
and fetchpriority="high" (no loading="lazy"). The other two are loading="lazy"
with fetchpriority="low".

────────────────────────────────────────
INLINE EMPTY STATE — inside case-grid, hidden by default

After the grid, include a block with the `hidden` attribute: one line
"Belum ada konten." and a text link "Hapus pencarian" pointing to /case-studies.
No illustration, no large icon, no card. It is required for the empty search
result; it must not show in the default screen.

────────────────────────────────────────
SECTION 4 — data-section="pagination"  (white #FFFFFF, hidden by default)

A single row under the grid with a 1px hairline top in var(--color-line), padding
top 32px. It must exist in the markup but carry the `hidden` attribute, because
the demo has one page. Controls: "Sebelumnya" (muted, aria-disabled), page "1"
with aria-current="page" and a gold underline, page "2", "Berikutnya" with a →.
Figtree 500, 15px, 44px minimum height, 24px gaps. Do not invent a record count
and do not show the row in the default screen.

────────────────────────────────────────
RULES
- Do not add sections, breadcrumbs, counts, categories, testimonials, CTA bands,
  client logos, or article teasers.
- Do not change any word of copy. Do not add punctuation or capitalize differently.
- Do not use icons, SVG, badges or logos anywhere on this page.
- All links must be real paths; no href="#".
- Hover: title underline or gold underline on the text link, arrow shifts 2px.
- Focus-visible: 2px gold-text outline, 2px offset, on every interactive element.
```

---

## B — Mobile 390 (jalankan hanya setelah A disetujui)

```text
Using the approved Case Studies listing page, produce the same page at 390px
width. Change layout only — keep every color, font, rule, and every word of copy.
Keep the approved mobile header (64px, wordmark + menu button) and the approved
mobile footer (single column). Do not redesign the chrome.

STACKING RULES
- Page hero: H1 36px, two lines maximum, no single-word last line; subheadline
  17px; padding 64px top / 48px bottom.
- Filter bar: input full width, 48px tall; select full width, 48px tall, 12px
  gap; "Cari" button full width below them, 12px gap. Clear link and results
  line stay hidden.
- Case grid: one column, three items, 40px row gap. Image 3:2 full width. Client
  line 11px; titles 24px; summaries 16px; "Lihat detail" 44px tall.
- Empty state and pagination stay hidden.
- No horizontal scroll at 360 or 390. Every link, input, select and button at
  least 44px tall.
- Do not hide, truncate or reorder any of the three case studies. Do not add
  "show more".
```

---

## Setelah generate

Kirim ke saya:

1. File HTML hasil ekspor.
2. Screenshot penuh 1440 (bukan hanya viewport pertama).
3. Catatan bila Stitch menolak, menghapus, atau menambah sesuatu.
4. Nomor screen yang dihasilkan — pastikan screen Home dan chrome specimen
   tidak berubah.

Saya simpan di `design/stitch/listing-cases/v1/`, nilai dengan
`04-evaluation-rubric.md`, dan balas maksimal 5 catatan.

## Checklist cepat sebelum kirim

- [ ] Hanya 4 section: `page-hero`, `filter-bar`, `case-grid`, `pagination`
      (empty state dan pagination ada di markup tetapi hidden).
- [ ] Satu H1 "Studi Kasus"; tidak ada H2 section tambahan.
- [ ] Tiga studi kasus lengkap, urutan benar, tanpa kartu berbingkai.
- [ ] Tiap kartu: foto 3:2, "Klien: …", judul, ringkasan, "Lihat detail".
- [ ] Kartu pertama eager + `fetchpriority="high"`; dua lainnya lazy.
- [ ] Filter: placeholder "Cari studi kasus...", select "Semua layanan" + enam
      layanan, tombol "Cari", clear hidden, baris hasil hidden + aria-live.
- [ ] Empty state ada di markup tetapi hidden.
- [ ] Nav "Studi Kasus" aktif; Beranda dan Layanan tidak aktif; chrome lain identik.
- [ ] Tidak ada breadcrumb, CTA band, filter kedua, sidebar, atau sort.
- [ ] Tidak ada `href="#"`, tidak ada copy baru.
- [ ] Tidak ada gradient, shadow kartu, pil, ikon, atau header terpusat.