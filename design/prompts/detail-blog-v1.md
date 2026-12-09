# Prompt 06 — Detail Artikel v1 (`/blog/{slug}`)

Ronde 1 (baseline). Template detail ketiga, dan satu-satunya halaman dengan
**lebar baca sempit**: body artikel maksimal 720 px di tengah kontainer 1280 px.
Ia memakai sistem yang sudah disetujui — hero navy tipografis, prosa Figtree,
hairline 1 px, CTA band — lalu menambahkan dua pola baru: **cover 16:9** dan
**baris tag + kartu penulis**.

Chrome, token, dan copy mengikuti `00-inventory.md` §9 dan `02-copy-deck.md` §9.
Yang diuji di ronde ini hanya bentuk visual. Tidak ada section baru di luar enam
slot yang sudah ada.

## Bentuk visual yang diajukan

| # | Keputusan | Alasan |
|---|---|---|
| 1 | Hero navy tipografis: remah, kembali, H1, baris meta penulis + tanggal | H1 tetap elemen LCP; tanggal dan penulis adalah konteks, bukan hiasan |
| 2 | Cover 16:9 selebar 720 px (lebar baca), bukan full-bleed | Satu kolom baca yang tenang; gambar selebar 1184 px akan menenggelamkan teks |
| 3 | Body 720 px, prosa 18 px / 1.75 | Kontrak §2: body artikel 72ch; ini satu-satunya template yang tidak 4/8 |
| 4 | Excerpt menjadi lede 20 px di atas prosa, bukan blok kutipan | Excerpt sudah ada di CMS; memisahkannya dari body membuat pembuka tidak terduplikasi |
| 5 | Tag berupa teks `#slug` bergaris bawah, bukan pil | Pil bulat bukan bahasa visual Quananta; chip persegi dipakai untuk layanan terkait, bukan tag |
| 6 | Penulis berupa monogram inisial, bukan foto | Tidak ada wajah AI untuk penulis; inisial sudah dipakai di versi sekarang |
| 7 | Artikel terkait 3 kartu media 16:9 dengan tanggal di atas judul | Satu keluarga dengan kartu listing; metadata di atas judul sesuai kontrak §4.3 |
| 8 | CTA band identik dengan halaman lain | Ritme §3 |

**Catatan CMS (bukan keputusan visual):** tag dan penulis bersifat kondisional —
section tag hilang bila kosong, blok penulis hilang bila `author_id` kosong.
Peran penulis diambil dari `users.job_title`; bila kosong, tampil "Quananta".
Cover hanya dirender bila artikel punya `featured_image`.

---

## Sebelum paste

1. Buka **project Stitch yang sama**. Duplikat screen yang sudah disetujui:
   `Quananta — Detail Studi Kasus (Desktop) v1`. Beri nama
   `Quananta — Detail Artikel (Desktop) v1`.
   Screen Home, Layanan, Studi Kasus, dan Detail Layanan/Studi Kasus
   **jangan disentuh**.
2. Pertahankan header dan footer **identik byte-per-byte**. Satu-satunya
   perbedaan chrome: state aktif nav pindah ke **Wawasan** (semibold + underline
   emas 2px offset 6px, `aria-current="page"`). "Wawasan" adalah tautan langsung.
   "Studi Kasus" kembali tanpa state aktif.
3. Ganti **hanya area konten** antara header dan footer dengan lima section di
   bawah, berurutan.
4. Foto: pakai ulang **tiga foto insight yang sudah ada di screen Home**
   (`insight-1-card.webp`, `insight-2-card.webp`, `insight-3-card.webp`). Foto
   pertama menjadi cover; ketiganya mengisi kartu artikel terkait.
   **Jangan mencari foto baru.** Bila Stitch menghapus aset saat section induk
   dihapus, unggah ulang dari `app/public/images/home/insight-1-card.webp`,
   `insight-2-card.webp`, `insight-3-card.webp`.
5. Jangan unggah referensi visual, jangan pakai template, jangan minta
   "make it more attractive".
6. Jalankan **A2** (desktop 1440). Berhenti. Kirim HTML + screenshot penuh.

---

## A2 — Desktop 1440

```text
Build an article detail page inside our already-approved header and footer on the
same Stitch project. Duplicate the approved "Detail Studi Kasus" screen and replace
ONLY the content area between header and footer with the five sections below, in
this order. Keep the chrome exactly as it is: same markup, colors, fonts, nav
items, language switcher, "Hubungi Kami" CTA. Only the active nav state changes:
"Wawasan" is semibold with a 2px gold underline offset 6px and
aria-current="page" on its own link; "Studi Kasus" has no active state.

CONTEXT
Quananta is an Indonesian financial consulting firm. This page is one insight
article about reading interest-rate cycles before committing to a financing
decision. Audience: CFOs, finance directors, corporate finance teams, partner
banks. Tone: authoritative, calm, editorial — a signed essay in a printed
quarterly, not a SaaS blog post, not a marketing landing page. The page is a
reading surface first.

DESIGN TOKENS — use exactly these values, no other colors:
ink #0F172A; ink-soft #1A2542; paper #FFFFFF; ivory #FAF8F3; ivory-deep #F3F0E8;
line #E4E1D8; line-strong #CFCBBD; muted #5B6472; gold #D4A843; gold-text #7A6608;
footer-text #E8E6DF; footer-muted #A3B0C2; dark-hairline #24324D.
Fonts: Merriweather (400, 700) for every heading; Figtree (400, 500, 600) for
body, labels, UI. Border radius 2px on buttons/chips only; 0 on every section
block and every image; never above 4px. The only shadow allowed is the approved
dropdown shadow. No gradient. No icons anywhere on this page — share actions are
text, the back link is text.

PAGE RHYTHM — navy article hero · white cover · white article body · ivory related
articles · navy CTA band · footer. No hairline dividers between the cover and the
body; they read as one white column. Container max-width 1280px, horizontal
padding 48px. The article column is 720px centered. Never center-align text;
only the CTA band is centered.

TYPOGRAPHY — one H1 only, Merriweather 400, 56px, line-height 1.1, letter-spacing
-0.02em, paper white, max-width 900px. Section H2: Merriweather 400, 36px,
line-height 1.15, letter-spacing -0.01em, ink. Body: Figtree 400, 17px,
line-height 1.65. Article lede: Figtree 400, 20px, line-height 1.6, ink-soft.
Article prose: Figtree 400, 18px, line-height 1.75, ink, max-width 720px.
Meta and labels: Figtree 600, 12px, uppercase, letter-spacing 0.16em.

────────────────────────────────────────
SECTION 1 — data-section="article-hero"  (dark #0F172A)

Padding 28px top / 72px bottom, left-aligned on the 1280px container. A single 1px
rule in dark-hairline #24324D closes the section inside the container.

- Breadcrumb, 13px Figtree 400, color footer-muted, separated by " / " with 10px
  either side: "Beranda" and "Blog" are links; "Membaca Siklus Suku Bunga untuk
  Keputusan Pembiayaan" is plain text with aria-current="page". Nothing above it.
- 40px below: back link, 15px Figtree 500, color footer-muted, exactly
  "← Kembali ke blog", pointing to /blog, min-height 44px inline-flex.
- 28px below: H1 "Membaca Siklus Suku Bunga untuk Keputusan Pembiayaan",
  56px, maximum 2 lines, max-width 900px.
- 24px below: one metadata row, 32px apart, 14px Figtree 500, color footer-muted:
  "Oleh Quananta Admin" and "Dipublikasikan 8 Desember 2026". No avatars here, no
  icons, no separators other than the 32px gap.

No cover image, no share links, no excerpt, no tag, no reading time, no button in
the hero. The hero ends at the rule.

────────────────────────────────────────
SECTION 2 — data-section="cover"  (white #FFFFFF)

Padding 72px top / 0 bottom. One image, centered on the 720px article column:
- 16:9, exactly 720×405, 0 radius, object-cover, 1px border in line #E4E1D8.
- No caption, no overlay, no text on the image, no badge.
- Use the first insight photograph already present in the parent screen.
- Nothing else in this section. The 48px gap before the lede belongs to the next
  section.

────────────────────────────────────────
SECTION 3 — data-section="article-body"  (white #FFFFFF)

Padding 48px top / 96px bottom, one column, 720px wide, centered. The section is
left-aligned text inside a centered column.

Lede — the excerpt, Figtree 400 20px, line-height 1.6, color ink-soft, margin
bottom 40px, exactly:
"Bagaimana pergerakan suku bunga memengaruhi tenor, biaya, dan struktur
pembiayaan proyek."

Prose — five paragraphs, 18px, line-height 1.75, ink, 24px between paragraphs,
max-width 720px. Render exactly as written; no subheadings, no lists, no quotes:

  [p] Suku bunga bukan angka tunggal yang berdiri sendiri. Ia bergerak bersama
      inflasi, likuiditas, dan ekspektasi pasar, sehingga keputusan pembiayaan
      yang hanya membaca satu titik waktu mudah salah arah.
  [p] Bagi perusahaan yang sedang menyusun tenor, pertanyaan pertama bukan berapa
      suku bunga hari ini, melainkan seberapa besar ruang gerak yang tersedia
      bila biaya dana naik lebih cepat dari perkiraan.
  [p] Kami memetakan seluruh fasilitas yang berjalan, menguji ulang asumsi arus
      kas pada tiga skenario, lalu menghitung dampaknya terhadap rasio keuangan
      dan covenant.
  [p] Hasilnya bukan prediksi, melainkan batas: pada titik mana struktur masih
      aman, dan kapan negosiasi ulang perlu dimulai sebelum jatuh tempo.
  [p] Dengan begitu, keputusan pembiayaan dibangun di atas kesiapan, bukan
      keberuntungan.

40px below the last paragraph: tag row, 24px gaps, 14px Figtree 500, color muted,
underline 1px offset 4px, hover color gold-text. Exactly these three, lowercase,
each linking to its archive:
"#pembiayaan" → /blog/tag/pembiayaan; "#suku-bunga" → /blog/tag/suku-bunga;
"#manajemen-risiko" → /blog/tag/manajemen-risiko. Each at least 44px tall.

32px below the tags: a 1px hairline in line #E4E1D8, full 720px width.

28px below the hairline: share row. Label "Bagikan", Figtree 600 12px uppercase,
letter-spacing 0.16em, color muted. To its right, 24px apart: "LinkedIn" and "X",
Figtree 500 15px, ink, underline 1px offset 4px, hover gold-text. Accessible names
must read "Bagikan di LinkedIn" and "Bagikan di X". Each at least 44px tall.

40px below the share row: a second 1px hairline in line, full 720px width.

28px below: author block, horizontal, 16px gap, no box, no background, no border,
no shadow:
- 40px circle, background ink #0F172A, centered "Q" in Merriweather 400 18px,
  color ivory. No photograph.
- Name "Quananta Admin", Figtree 600 16px, ink.
- 4px below: "Quananta", Figtree 400 14px, muted.

Empty state (reserve the block, do not show it): one line "Belum ada konten." in
17px muted in place of the prose; tags, share row and author block stay out of the
page when their data is empty. The cover disappears when the article has no
featured image.

────────────────────────────────────────
SECTION 4 — data-section="related-posts"  (ivory #FAF8F3)

Padding 72px top / 80px bottom. H2 "Artikel Terkait", Merriweather 400 36px, ink.
40px below: three cards, 3 columns of the 12-column grid, 32px gutters. Each card
is an editorial block, not a framed card: no box, no border, no shadow, no
background inside the ivory band.

Each card, top to bottom:
- 16:9 photograph, full column width (373×210 at 1440), 0 radius, 1px border in
  line #E4E1D8, object-cover. Use the three insight photographs already present
  in the parent screen.
- 20px below: date kicker, Figtree 600 12px uppercase, letter-spacing 0.16em,
  color gold-text.
- 10px below: title as h3, Merriweather 400 24px, line-height 1.3, ink, maximum
  3 lines.
- 16px below: text link "Baca →", 16px Figtree 500, ink, underline 1px offset 4px;
  hover turns gold-text and the arrow shifts 2px. 44px minimum height.

Cards, in this order (use verbatim, including punctuation):
1. 7 Desember 2026 — "Lima Pertanyaan Sebelum Mengajukan Kredit Investasi"
   → /blog/lima-pertanyaan-sebelum-kredit-investasi
2. 6 Desember 2026 — "Restrukturisasi Utang: Kapan dan Bagaimana Memulainya"
   → /blog/restrukturisasi-utang-kapan-memulai
3. 5 Desember 2026 — "Menyusun Portofolio Kredit yang Tahan Siklus"
   → /blog/menyusun-portofolio-kredit-tahan-siklus

────────────────────────────────────────
SECTION 5 — data-section="cta-band"  (dark #0F172A)

The site-wide closing band, identical to the parent screen. Padding 88px top /
88px bottom, centered, max-width 880px.
- H2, Merriweather 400 40px, line-height 1.15, paper white, exactly:
  "Siap struktur pembiayaan proyek Anda?"
- 20px below: 17px Figtree 400, line-height 1.7, color footer-text, max-width
  56ch, exactly: "Jadwalkan konsultasi gratis dengan tim ahli Quananta dan
  dapatkan skema pembiayaan yang sesuai untuk bisnis Anda."
- 32px below: gold #D4A843 button, navy text, 48px tall, 24px horizontal padding,
  radius 2px, label exactly "Konsultasi Gratis", pointing to /contact.
No gold rule, no image, no secondary link.

────────────────────────────────────────
RULES
- Only these five sections: article-hero, cover, article-body, related-posts,
  cta-band. No table of contents, no progress bar, no newsletter block, no
  comment section, no FAQ, no pull quote, no image band outside the cover, no
  "share" rail on the side, no reading time, no category label.
- Do not change any word of copy. Do not add punctuation or different
  capitalization. The five paragraphs, the three tags and the three related
  articles are placeholders supplied by the CMS — keep them exactly as written.
- Do not source new photographs. Only the three insight photographs already in
  the parent screen.
- No icons, no SVG, no badge, no logo strip.
- All links are real paths; no href="#".
- Focus-visible on every interactive element: 2px outline, 2px offset — gold-text
  #7A6608 on light surfaces, gold #D4A843 on dark. Never remove the outline.
- Every link and button is at least 44px tall.
- Responsive: at 1024 the H1 is 48px, the article column stays 720px, related
  posts stay three columns. At 768 the H1 is 40px, the article column is the full
  container, related posts become two columns per row. Below 768 the H1 is 36px,
  the cover is full width, prose is 18px, related posts are one column.
```

---

## B — Mobile 390 (jalankan hanya setelah A2 disetujui)

```text
Using the approved article detail page, produce the same page at 390px width.
Change layout only — keep every color, font, rule and every word of copy. Keep the
approved mobile header and footer exactly as they are.

STACKING RULES
- Article hero: padding 20px top / 48px bottom. Breadcrumb 12px, may wrap to three
  lines, keep the " / " separators. Back link 15px, 32px below. H1 36px,
  line-height 1.14, no single-word last line. Metadata stacks in one column, 8px
  between items, 14px, 24px below the H1.
- Cover: full width, 16:9, 0 radius, 1px border; 40px top padding, no bottom
  padding.
- Article body: 32px top / 64px bottom padding. Lede 18px, 24px below the cover.
  Prose 18px, line-height 1.7, 20px between paragraphs. Tags wrap with 12px gaps,
  44px tall. Share row: label above, LinkedIn and X on one row 24px apart, 44px
  tall. Author block: monogram 40px, name 16px, affiliation 14px, 12px gap.
- Related posts: H2 26px, 56px top / 64px bottom padding, one column, 40px between
  cards. Image full width 16:9, title 22px, "Baca →" 44px tall.
- CTA band: 64px top / 64px bottom, H2 30px, body 17px, button full width.
- No horizontal scroll at 360 or 390. Every link and button at least 44px tall.
- Do not hide, truncate, or reorder anything.
```

---

## Setelah generate

Kirim ke saya:

1. File HTML hasil ekspor.
2. Screenshot penuh 1440 (bukan hanya viewport pertama).
3. Catatan bila Stitch menolak, menghapus, atau menambah sesuatu.
4. Nomor screen baru, untuk memastikan Home, Layanan, Studi Kasus, dan kedua
   detail tidak berubah.

Saya simpan di `design/stitch/detail-blog/v1/`, ukur pada 1440/1024/768/390,
nilai dengan `04-evaluation-rubric.md`, dan balas maksimal 5 catatan. Baru setelah
skor ≥ 4,5 dan kamu setuju, halaman ini diport ke Blade.

## Checklist cepat sebelum kirim

- [ ] Lima section: `article-hero`, `cover`, `article-body`, `related-posts`,
      `cta-band`.
- [ ] Satu H1, maksimal dua baris; remah + kembali + meta penulis/tanggal lengkap.
- [ ] Cover 16:9 tepat 720 px, bukan full-bleed, tanpa caption.
- [ ] Lede dari excerpt, lalu lima paragraf prosa 18 px / 1.75 tanpa subjudul.
- [ ] Kolom baca 720 px; tidak ada teks yang melebar ke 1184 px.
- [ ] Tag `#pembiayaan`, `#suku-bunga`, `#manajemen-risiko` sebagai teks, bukan pil.
- [ ] Share LinkedIn + X dengan label aksesibel; blok penulis monogram, tanpa foto.
- [ ] Tiga kartu artikel terkait 16:9, tanggal di atas judul, "Baca →".
- [ ] CTA band identik dengan halaman lain, copy persis.
- [ ] Nav "Wawasan" aktif; Studi Kasus tidak aktif; chrome lain identik.
- [ ] Tidak ada TOC, progress bar, newsletter, komentar, kutipan, atau ikon.