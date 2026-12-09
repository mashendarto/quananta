# Prompt 03 — Listing Layanan v1 (`/services`)

Halaman kedua setelah Home dibekukan. Tujuannya menguji apakah sistem editorial
Home bisa turun ke halaman utilitatif **tanpa** kehilangan karakter: tanpa hero
gambar, tanpa kartu berbayar, hanya tipografi, hairline, dan satu baris pencarian.

Home A/B sudah beku (4,25 / 4,35) dan menjadi *style anchor*. Prompt ini tidak
boleh mengubah apa pun di chrome; satu-satunya perbedaan chrome adalah state
aktif nav (Layanan). Token, tipografi, radius, dan ritme section mengikuti
`stitch/home/v1/PORTING-NOTES.md`.

Empat section, urutan tetap. Desktop dulu; mobile hanya setelah desktop disetujui.

## Sebelum paste

1. Buka **project Stitch yang sama**. Jangan buat project baru.
2. **Duplikat screen Home** (atau screen chrome) menjadi screen baru, beri nama
   "Quananta — Layanan (Desktop)". Screen Home yang approved **tidak boleh
   ditimpa** — ia style anchor.
3. Di screen baru, pilih seluruh **AREA KONTEN** antara header dan footer, lalu
   ganti dengan empat section di bawah. Header/footer tetap identik; satu-satunya
   perubahan yang diizinkan: nav **Layanan** memakai state aktif yang sudah
   disetujui — semibold, underline emas 2px, offset 6px — dan Beranda kehilangan
   state itu. Trigger Layanan tetap berupa tombol dengan chevron (bukan link
   biasa); di dalam dropdown-nya, "Semua Layanan" memakai `aria-current="page"`.
4. Jangan unggah referensi visual. Jangan pakai template. Jangan minta
   "make it more attractive".
5. Jalankan **A** (desktop 1440). Berhenti. Kirim HTML + screenshot. Baru **B**
   (mobile 390) setelah A disetujui.

---

## A — Desktop 1440

```text
Build the Services listing page (/services) inside the existing approved chrome
project. Keep the approved header and footer exactly as they are — same markup,
colors, fonts, nav items, language switcher and "Hubungi Kami" CTA. The only
allowed change is the active nav state: underline "Layanan" and mark it
aria-current="page"; remove the active state from Beranda.

Replace only the content area with the four sections below, in this order.

CONTEXT
Quananta is an Indonesian financial consulting firm: structured project
financing, bank relationship management, credit portfolio advisory. Audience:
CFOs, finance directors, corporate finance teams, partner banks. Tone:
authoritative, calm, editorial, understated — a business newspaper, not a SaaS
landing page. This page is an index of six services, not a sales page.

VISUAL DIRECTION
Premium editorial corporate. Large calm typography, thin rules, generous white
space, asymmetric composition where useful, no decorative imagery. It must feel
like the index page of a printed annual report. Do not copy any specific brand.

DESIGN TOKENS — use exactly these values, no other colors:
ink #0F172A; ink-soft #1A2542; paper #FFFFFF; ivory #FAF8F3; ivory-deep #F3F0E8;
line #E4E1D8; line-strong #CFCBBD; muted #5B6472; gold #D4A843; gold-text #7A6608;
footer-text #E8E6DF; footer-muted #A3B0C2; dark-hairline #24324D.
Fonts: Merriweather (400, 700) for all headings and numerals; Figtree (400, 500,
600) for body, labels and UI. Border radius 2px on buttons and inputs; 0 on
images and section blocks; never above 4px. The only shadow allowed is the
approved dropdown shadow. No gradient anywhere.

PAGE RHYTHM — navy page hero · ivory search strip · white service grid ·
navy footer. No CTA band on this page. Do NOT add hairline dividers between
sections; separation comes from the surface change. Container max-width 1280px,
horizontal padding 48px.

TYPOGRAPHY
One H1 only. H1: Merriweather 400, 56px from 1025 to 1279, 64px from 1280,
line-height 1.08, letter-spacing -0.02em. Card titles: Merriweather 400, 24–26px, line-height 1.3. Body: Figtree
400, 16–17px, line-height 1.65. Index numerals: Figtree 600, 12px, uppercase,
letter-spacing 0.16em, gold-text. Never center-align anything on this page.

────────────────────────────────────────
SECTION 1 — data-section="page-hero"  (dark #0F172A)

Compact masthead, not the homepage hero. Padding 88px top / 72px bottom, left
aligned. No image, no eyebrow, no buttons, no metrics.

H1: "Layanan Kami"
Subheadline below, max-width 680px, 20px, color footer-text, exactly one line at
1440 (do not wrap it by narrowing the measure):
"Solusi keuangan komprehensif untuk pertumbuhan bisnis Anda."

A single 1px horizontal rule in dark-hairline #24324D at the bottom of the
section, inside the container, is allowed. Nothing else.

────────────────────────────────────────
SECTION 2 — data-section="search"  (ivory #FAF8F3)

A single search row, left aligned, max-width 720px, padding 40px 0. It must be a
real GET form (`<form method="get" action="/services">`) so the port keeps the
query string.
- Text input, `type="search"`, `name="q"`, height 48px, width 420px, background white, 1px border
  var(--color-line-strong), radius 2px, placeholder exactly "Cari layanan...".
  Include a visually hidden label "Cari layanan" for the input.
- Button to its right: gold accent, navy text, label exactly "Cari", height 48px,
  padding 0 32px, radius 2px, 12px gap from the input.
- A clear button labeled exactly "Hapus pencarian" must exist in the markup but
  be hidden by default (the page opens with no query).
- Results line: "Hasil untuk \":term\"" must exist in the markup with
  aria-live="polite" and be hidden by default / contain a placeholder term.
  Do not show a result count.

No select, no filters, no sort, no pagination.

────────────────────────────────────────
SECTION 3 — data-section="service-grid"  (white #FFFFFF)

Padding 96px top / 120px bottom. No section heading — the H1 already names the
page. Do not invent an H2, a count, a category label, or a "Lihat semua" link.

Grid: 3 columns from 1025, 2 columns from 768 to 1024, gap 32px column / 40px
row. Six items, in this exact order — the order comes from the CMS, not
alphabetical, so do not re-sort them.
Each item is an editorial block separated by a 1px top hairline (var(--color-line));
no card box, no border, no shadow, no background, no icon, no image.

Each item:
- index "01"…"06" — Figtree 600, 12px, uppercase, letter-spacing 0.16em,
  gold-text, 16px above the title;
- title as h2, ink, 24–26px;
- short description, muted #5B6472, 16px, max-width 34ch;
- text link "Pelajari lebih lanjut" with a → arrow, navy, underline with 4px
  offset, gold underline on hover.

Items (use verbatim, including punctuation):

01 Pembiayaan Proyek Terstruktur
Kombinasi utang, ekuitas, dan modal mezzanine untuk proyek berskala kompleks.

02 Manajemen Relasi Bank
Akses ke jaringan bank mitra dan lembaga pembiayaan pembangunan yang terkurasi.

03 Advisory Portofolio Kredit
Evaluasi portofolio, restrukturisasi, dan optimalisasi kapasitas kredit.

04 Instrumen Bank & Penjaminan
Fasilitasi LC, SBLC, dan bank garansi untuk mendukung transaksi bisnis.

05 Transaksi Perdagangan Internasional
Struktur pembiayaan ekspor-impor dan mitigasi risiko perdagangan global.

06 Risk Advisory
Identifikasi, penilaian, dan mitigasi risiko keuangan pada struktur pembiayaan
dan operasional bisnis.

Every link points to its own detail path:
/service/structured-project-financing, /service/bank-relationship-management,
/service/credit-portfolio-advisory, /service/bank-instruments-guarantees,
/service/international-trade-transactions, /service/risk-advisory.

────────────────────────────────────────
SECTION 4 — data-section="empty-state"  (hidden by default)

Include this block after the grid but hidden with the `hidden` attribute so it
does not appear on the default page. It is required for the empty search result.

Content: one line "Belum ada konten." and a text link "Hapus pencarian" pointing
to /services. No illustration, no large icon, no card.

────────────────────────────────────────
RULES
- Do not add sections, breadcrumbs, counts, categories, testimonials, CTA bands,
  client logos, or article teasers.
- Do not change any word of copy. Do not add punctuation or capitalize differently.
- Do not use images or icons anywhere on this page.
- All links must be real paths; no href="#".
- Hover: title underline or gold underline on the text link, arrow shifts 2px.
- Focus-visible: 2px gold-text outline, 2px offset, on every interactive element.
```

---

## B — Mobile 390 (jalankan hanya setelah A disetujui)

```text
Using the approved Services listing page, produce the same page at 390px width.
Change layout only — keep every color, font, rule, and every word of copy.
Keep the approved mobile header (64px, wordmark + menu button) and the approved
mobile footer (single column). Do not redesign the chrome.

STACKING RULES
- Page hero: H1 36px (same as Home mobile), 2 lines maximum, no single-word
  last line; subheadline 17px; padding 64px top / 48px bottom.
- Search: input full width, 48px tall; "Cari" button full width below it,
  12px gap; clear button and results line stay hidden.
- Service grid: one column, six items, 48px row gap. Keep the top hairline per
  item; index numerals 11px; titles 22px; descriptions 16px; links 44px tall.
- Empty state stays hidden.
- No horizontal scroll at 360 or 390. Every link and button at least 44px tall.
- Do not hide or truncate any of the six services. Do not add "show more".
```

---

## Setelah generate

Kirim ke saya:

1. File HTML hasil ekspor.
2. Screenshot penuh 1440 (bukan hanya viewport pertama).
3. Catatan bila Stitch menolak, menghapus, atau menambah sesuatu.
4. Nomor screen yang dihasilkan — pastikan screen Home tidak berubah.

Saya simpan di `design/stitch/listing-services/v1/`, nilai dengan
`04-evaluation-rubric.md`, dan balas maksimal 5 catatan.

## Checklist cepat sebelum kirim

- [ ] Hanya 4 section: `page-hero`, `search`, `service-grid`, `empty-state` (hidden).
- [ ] Satu H1 "Layanan Kami"; tidak ada H2 section tambahan.
- [ ] Enam layanan lengkap, urutan benar, tanpa ikon/gambar.
- [ ] Tiap kartu: nomor, judul, deskripsi, "Pelajari lebih lanjut", hairline atas.
- [ ] Tautan detail mengarah ke enam slug yang benar, bukan semua ke /services.
- [ ] Search: placeholder "Cari layanan...", tombol "Cari", clear hidden.
- [ ] Empty state ada di markup tetapi hidden.
- [ ] Nav "Layanan" aktif; Beranda tidak aktif; chrome lain identik.
- [ ] Tidak ada pagination, filter, sidebar, CTA band, atau breadcrumb.
- [ ] Tidak ada `href="#"`, tidak ada copy baru.
- [ ] Tidak ada gradient, shadow kartu, pil, atau header terpusat.