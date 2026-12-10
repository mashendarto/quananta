# Prompt 03b — Listing Layanan v2 (`/services`)

Ronde 2 dari maksimal 3. v1 (grid 3 kolom, tanpa gambar) selesai dengan skor
**3,90 / 5**: struktur dan copy bersih, tetapi daya tarik rendah — enam blok kecil
di grid 3 kolom terbaca sebagai template, bukan indeks laporan tahunan.

Ronde ini mengganti **bentuk visual**, bukan struktur informasi:

| # | Perubahan | Alasan |
|---|---|---|
| 1 | Masthead asimetris 7/5 (H1 kiri, subjudul kanan bawah) | Menghentikan tumpukan kiri yang datar |
| 2 | "Cari" jadi text link, bukan blok emas | Menghapus satu-satunya elemen bergaya toolbar SaaS |
| 3 | Band gambar arsitektur 3:1 di antara search dan indeks | Memberi napas dan bobot visual; gambar dekoratif, tanpa teks |
| 4 | Grid 3 kolom → **editorial rows** 6/6 | Kontrak §4.3; judul 30px + deskripsi kanan memberi hierarki |
| 5 | Skala dan ritme dirapatkan | H1 56px (skala Home), baris 28/32, penutup garis emas 48px |

Chrome, copy, empat state, dan jumlah section tidak berubah. Halaman tetap tanpa
CTA band, tanpa breadcrumb, tanpa filter.

## Sebelum paste

1. Buka **project Stitch yang sama**.
2. **Duplikat screen v1 "Quananta — Layanan (Desktop)"** (bukan Home), beri nama
   `Quananta — Layanan (Desktop) v2`. v1 **jangan ditimpa** — ia pembanding skor.
3. Di screen v2, pilih seluruh **AREA KONTEN** antara header dan footer, lalu ganti
   dengan lima section di bawah. Header/footer identik; satu-satunya perubahan
   chrome tetap state aktif nav: **Layanan** semibold + underline emas 2px offset
   6px, Beranda tidak aktif. Trigger Layanan tetap `<button>` dengan chevron dan
   `aria-expanded`; `aria-current="page"` ada di tautan **"Semua Layanan"** di dalam
   dropdown, **bukan** di tombol trigger.
4. Jangan unggah referensi visual, jangan pakai template, jangan minta
   "make it more attractive".
5. Jalankan **A2** (desktop 1440). Berhenti. Kirim HTML + screenshot penuh.

---

## A2 — Desktop 1440

```text
Revise the approved Services listing page (/services) that already sits inside
our approved header and footer. Keep the chrome exactly as it is: same markup,
colors, fonts, nav items, language switcher, "Hubungi Kami" CTA. Only the active
nav state differs: "Layanan" is semibold with a 2px gold underline offset 6px and
aria-current="page" on the "Semua Layanan" link inside its dropdown; Beranda has
no active state.

Replace only the content area between header and footer with the five sections
below, in this order.

CONTEXT
Quananta is an Indonesian financial consulting firm: structured project
financing, bank relationship management, credit portfolio advisory. Audience:
CFOs, finance directors, corporate finance teams, partner banks. Tone:
authoritative, calm, editorial — the index page of a printed annual report, not
a SaaS landing page.

WHAT CHANGES FROM THE PREVIOUS VERSION
The previous version was a 3-column grid of six small blocks. It read as a
generic template. This version is a single editorial index: six full-width rows,
a large serif title on the left, the summary on the right, separated by hairlines;
one wide architectural photograph between the search and the index; an asymmetric
masthead. Keep that spirit: quiet, typographic, confident, generous but not empty.

DESIGN TOKENS — use exactly these values, no other colors:
ink #0F172A; ink-soft #1A2542; paper #FFFFFF; ivory #FAF8F3; ivory-deep #F3F0E8;
line #E4E1D8; line-strong #CFCBBD; muted #5B6472; gold #D4A843; gold-text #7A6608;
footer-text #E8E6DF; footer-muted #A3B0C2; dark-hairline #24324D.
Fonts: Merriweather (400, 700) for all headings; Figtree (400, 500, 600) for body,
labels and UI. Border radius 2px on inputs only; 0 on images and section blocks;
never above 4px. The only shadow allowed is the approved dropdown shadow. No
gradient anywhere.

PAGE RHYTHM — navy masthead · ivory search strip · white image band · white
editorial index · navy footer. No CTA band on this page. Do NOT add hairline
dividers between sections; separation comes from the surface change and the
photograph. Container max-width 1280px, horizontal padding 48px. 12-column grid,
32px gutters.

TYPOGRAPHY
One H1 only. H1: Merriweather 400, 56px, line-height 1.08, letter-spacing -0.02em,
paper white. Row titles: Merriweather 400, 30px, line-height 1.22, ink. Body:
Figtree 400, 17px, line-height 1.65. Index numerals: Figtree 600, 13px, uppercase,
letter-spacing 0.16em, gold-text. Never center-align anything on this page.

────────────────────────────────────────
SECTION 1 — data-section="page-hero"  (dark #0F172A)

Asymmetric masthead on the 12-column grid. Padding 88px top / 64px bottom.
- Left, columns 1–7: H1 "Layanan Kami", one line at 1440.
- Right, columns 9–12: the subheadline, 20px, color footer-text, two lines
  maximum, bottom-aligned with the baseline of the H1 (the two blocks end on the
  same line). Text exactly:
  "Solusi keuangan komprehensif untuk pertumbuhan bisnis Anda."
- One 1px horizontal rule in dark-hairline #24324D at the bottom of the section,
  inside the container.

No image, no eyebrow, no button, no metrics. Do not place the subheadline under
the H1.

────────────────────────────────────────
SECTION 2 — data-section="search"  (ivory #FAF8F3)

One left-aligned search row, padding 36px top / 36px bottom. Real GET form:
`<form method="get" action="/services" role="search">`.
- Input: type="search", name="q", height 48px, width 480px, white background,
  1px border var(--color-line-strong), radius 2px, placeholder exactly
  "Cari layanan...". Visually hidden label "Cari layanan".
- Submit: a text link, NOT a filled button — label exactly "Cari" followed by a
  → arrow, Figtree 600 15px, gold-text, underline 1px offset 4px, min-height 44px,
  16px gap after the input. No background, no border, no gold block.
- Hidden by default: a button labelled exactly "Hapus pencarian".
- Hidden by default: a line "Hasil untuk \":term\"" with aria-live="polite".
  Do not show a result count.

No select, no filters, no sort, no pagination.

────────────────────────────────────────
SECTION 3 — data-section="image-band"  (white #FFFFFF)

A single decorative photograph, aligned to the container (1184px wide at 1440,
full container width below that), 3:1 aspect ratio (use 16:9 below 768px), 0
border-radius, no border, no shadow, no caption, no overlay, no text on the image.
64px above the image, and 72px between the image and the index below.

Art direction — generate the photograph, do not use a stock template:
a modern concrete-and-glass office tower photographed from street level looking
up, soft overcast morning light, repetition of facade mullions on a strong
diagonal, muted warm-neutral palette, low saturation, natural grain. No people,
no faces, no hands, no logos, no signage, no readable text, no dramatic sunset,
no blue-teal grading, no HDR, no illustration, no 3D render.
Mark it as decorative: alt="", loading="lazy", decoding="async", and set width and
height attributes so the space is reserved.

If image generation is unavailable, leave a neutral #F3F0E8 block of the same
aspect ratio and say so in your reply — do not substitute an unrelated photo.

────────────────────────────────────────
SECTION 4 — data-section="service-grid"  (white #FFFFFF)

An ordered index of six services. Padding 72px top / 120px bottom. No section
heading — the H1 already names the page. Do not invent an H2, a count, a category
label, or a "Lihat semua" link.

Semantic markup: `<ol>` with six `<li>` items; each title is an `<h2>`.
Each row: 1px top hairline (var(--color-line)), 28px padding-top, 32px
padding-bottom. On the 12-column grid: left block columns 1–6, right block
columns 7–12, column gap 48px.

Left block:
- numeral "01"…"06" — Figtree 600, 13px, uppercase, letter-spacing 0.16em,
  gold-text, 14px above the title;
- title, Merriweather 400 30px, line-height 1.22, ink.

Right block, offset 30px from the top of the row so the summary's first line sits
on the same line as the title's first line:
- short description, Figtree 400 17px, line-height 1.65, muted #5B6472,
  max-width 46ch;
- 20px below it, the text link "Pelajari lebih lanjut" with a → arrow, Figtree 600
  15px, ink, underline 1px with 4px offset, min-height 44px; on hover the underline
  turns gold and the arrow shifts 2px right.

No card box, no background, no icon, no image, no border-left, no number badge.

Six items, in this exact order — the order comes from the CMS, not alphabetical:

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

Close the index with a single 48px × 2px gold rule, left aligned, 48px below the
last row. Nothing else after it.

────────────────────────────────────────
SECTION 5 — data-section="empty-state"  (hidden by default)

After the index, hidden with the `hidden` attribute: one line "Belum ada konten."
and a text link "Hapus pencarian" pointing to /services. No illustration, no icon,
no card.

────────────────────────────────────────
RULES
- Do not add sections, breadcrumbs, counts, categories, testimonials, CTA bands,
  client logos, or article teasers.
- Do not change any word of copy. Do not add punctuation or capitalize differently.
- The photograph is the only image on this page. No icons anywhere.
- All links must be real paths; no href="#".
- Focus-visible: 2px gold-text outline, 2px offset, on every interactive element.
- Responsive: at 1024 and 768 the row stays 6/6 but the title drops to 26px and
  the column gap to 32px; below 768 the row stacks (numeral, title, 12px,
  summary, 16px, link), the title is 22px, the photograph becomes 16:9 and the
  masthead stacks with the subheadline under the H1.
```

---

## B — Mobile 390 (jalankan hanya setelah A2 disetujui)

```text
Using the approved Services listing page v2, produce the same page at 390px
width. Change layout only — keep every color, font, rule, photograph and every
word of copy. Keep the approved mobile header and footer exactly as they are.

STACKING RULES
- Masthead: H1 36px, 2 lines maximum, no single-word last line; subheadline 17px
  below it, 2 lines; padding 64px top / 48px bottom; keep the bottom hairline.
- Search: input full width, 48px tall; "Cari →" text link below the input, left
  aligned, 12px gap; clear button and results line stay hidden.
- Image band: 16:9, full container width, 0 radius, 40px above, 48px below.
  alt="" stays empty.
- Index: one column, six rows. Each row: numeral 11px, 12px gap, title 22px,
  12px gap, summary 16px, 16px gap, link 44px tall. Keep the top hairline per
  row and 24px padding-top / 28px padding-bottom. Keep the closing gold rule.
- Empty state stays hidden.
- No horizontal scroll at 360 or 390. Every link and button at least 44px tall.
- Do not hide or truncate any of the six services. Do not add "show more".
```

---

## Setelah generate

Kirim ke saya:

1. File HTML hasil ekspor.
2. Screenshot penuh 1440 (bukan hanya viewport pertama).
3. Catatan bila Stitch menolak, menghapus, atau menambah sesuatu — termasuk bila
   gambar gagal digenerate.
4. Nomor screen v2, untuk memastikan screen v1 dan Home tidak berubah.

Saya simpan di `design/stitch/listing-services/v2/`, nilai dengan
`04-evaluation-rubric.md`, dan balas maksimal 5 catatan.

## Checklist cepat sebelum kirim

- [ ] Lima section: `page-hero`, `search`, `image-band`, `service-grid`, `empty-state` (hidden).
- [ ] H1 kiri 7 kolom, subjudul kanan 5 kolom, keduanya berakhir di garis yang sama.
- [ ] H1 56px — bukan 60, bukan 64.
- [ ] Search: input 480px + "Cari →" sebagai text link; tidak ada blok emas.
- [ ] Satu foto arsitektur 3:1, tanpa orang/teks/logo, `alt=""`.
- [ ] Enam baris 6/6, hairline atas, nomor 01–06, judul 30px, tautan rata bawah.
- [ ] Tautan detail mengarah ke enam slug yang benar, bukan semua ke /services.
- [ ] Garis emas 48×2 menutup indeks.
- [ ] Nav "Layanan" aktif; `aria-current` di tautan dropdown, bukan di trigger.
- [ ] Tidak ada kartu, ikon, pagination, filter, CTA band, breadcrumb, atau copy baru.