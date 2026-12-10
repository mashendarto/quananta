# Prompt 04 — Detail Layanan v1 (`/service/structured-project-financing`)

Ronde 1 (baseline). Halaman pertama dari tiga template detail: layanan, studi
kasus, artikel. Template ini **menetapkan sistem prosa** yang nanti dipakai dua
template lainnya, jadi keputusan tipografi isi di sini mengikat.

**Revisi dari draf awal:** tidak ada band gambar. Tanpa gambar, bobot visual
datang dari komposisi dua kolom — mengacu pada section "Metode Pembiayaan yang
Terbukti" di Home: blok kiri yang menempel (sticky) dan kolom isi di kanan,
dipisah garis rambut. Template ini baku untuk keenam halaman layanan.

Chrome, token, dan copy mengikuti `00-inventory.md` §7 dan `02-copy-deck.md` §7.
Yang diuji di ronde ini hanya bentuk visual.

## Bentuk visual yang diajukan

| # | Keputusan | Alasan |
|---|---|---|
| 1 | Hero navy murni tipografis: breadcrumb, kembali, H1, intro. Tanpa tombol | Satu momen gelap saja; tombol di hero bersaing dengan judul |
| 2 | Section isi **dua kolom 4/8**: rail kiri sticky (Bagikan + CTA + kembali), prosa kanan | Mengacu ke section methodology Home; memberi ritme tanpa menambah section |
| 3 | Prosa rata kiri, maksimal **68ch** di kolom kanan | Margin yang lebar adalah tanda halaman editorial |
| 4 | Studi kasus terkait: **3 media card** 3:2, metadata di atas judul, seluruh kartu adalah tautan | Kontrak §4.3; tiga kartu mengisi baris, bukan satu kartu yang menggantung |
| 5 | CTA band navy menutup halaman | Ritme §3 |

**Deviasi yang disengaja** (dicatat, bukan disembunyikan): slot CTA dan share
dari `detail-hero` dipindah ke rail sticky di section isi. Keduanya tetap ada di
halaman, tetapi tombolnya menemani pembaca selama membaca alih-alih hilang di
atas. Di mobile tombol CTA di rail disembunyikan karena CTA band di bawah sudah
membawa aksi yang sama; share dan tautan kembali tetap tampil.

---

## Sebelum paste

> Kalau screen induk "Layanan (Desktop) v2" sudah tidak ada di Stitch, jangan
> membuatnya ulang dari nol. Pakai
> `service-detail-v1-content-only.md`: konten dibangun tanpa chrome, lalu
> disisipkan ke `stitch/listing-services/v2/desktop.html` yang sudah dibekukan.

> Kalau yang tersisa hanya **v1** (`Quananta — Layanan (Desktop)`), ia tetap sah
> sebagai induk: footer identik, header hanya berbeda pada state aktif nav (v1
> belum punya `nav-trigger--active` dan menaruh `aria-current` di trigger). A2 di
> bawah sudah meminta state yang benar, dan penandaan ARIA final dikerjakan di
> Blade. Bedanya saat menghapus: v1 hanya punya **empat** section konten
> (`page-hero`, `search`, `service-grid`, `empty-state`) — tidak ada
> `image-band`.

1. Buka project Stitch yang sama, **duplikat screen "Quananta — Layanan (Desktop) v2"**
   (bukan Home, bukan v1). Beri nama `Quananta — Detail Layanan (Desktop) v1`.
   Screen Home, Layanan v1, dan Layanan v2 **jangan disentuh**.
2. Header dan footer **identik** dengan screen itu. Nav state tetap sama:
   **Layanan** semibold + underline emas 2px offset 6px, `aria-current="page"`
   ada di tautan "Semua Layanan" di dalam dropdown, bukan di trigger.
3. Ganti **hanya area konten** antara header dan footer dengan empat section di bawah.
4. Jangan unggah referensi visual, jangan pakai template, jangan minta
   "make it more attractive". **Jangan menambahkan gambar apa pun** — halaman ini
   sengaja tanpa foto.
5. Jalankan **A2** (desktop 1440). Berhenti. Kirim HTML + screenshot penuh.

---

## A2 — Desktop 1440

```text
Build a service detail page inside our already-approved header and footer on the
same Stitch project. Duplicate the approved "Services listing" screen and replace
ONLY the content area between header and footer with the four sections below, in
this order. Keep the chrome exactly as it is: same markup, colors, fonts, nav
items, language switcher, "Hubungi Kami" CTA. Active nav state: "Layanan" is
semibold with a 2px gold underline offset 6px and aria-current="page" on the
"Semua Layanan" link inside its dropdown; Beranda has no active state.

CONTEXT
Quananta is an Indonesian financial consulting firm. This page is one service:
structured project financing. Audience: CFOs, finance directors, corporate
finance teams, partner banks. Tone: authoritative, calm, editorial — a chapter in
a printed annual report, not a SaaS product page.

DESIGN TOKENS — use exactly these values, no other colors:
ink #0F172A; ink-soft #1A2542; paper #FFFFFF; ivory #FAF8F3; ivory-deep #F3F0E8;
line #E4E1D8; line-strong #CFCBBD; muted #5B6472; gold #D4A843; gold-text #7A6608;
footer-text #E8E6DF; footer-muted #A3B0C2; dark-hairline #24324D.
Fonts: Merriweather (400, 700) for every heading; Figtree (400, 500, 600) for body,
labels, UI. Border radius 2px on buttons only; 0 on every section block; never
above 4px. The only shadow allowed is the approved dropdown shadow. No gradient.
No icons anywhere on this page — the share actions are text.

PAGE RHYTHM — navy hero · white two-column body · ivory related case studies ·
navy CTA band · footer. Container max-width 1280px, horizontal padding 48px.
12-column grid, 32px gutters. Never center-align the page; the CTA band is the
only centered block.

TYPOGRAPHY — one H1 only, Merriweather 400, 56px, line-height 1.08,
letter-spacing -0.02em, paper white. Section H2: Merriweather 400, 36px,
line-height 1.15, letter-spacing -0.01em, ink. Body: Figtree 400, 17px,
line-height 1.65. Prose: 19px, line-height 1.75, ink, max-width 68ch.

────────────────────────────────────────
SECTION 1 — data-section="detail-hero"  (dark #0F172A)

Padding 28px top / 72px bottom, left-aligned on columns 1–8. A single 1px rule in
dark-hairline #24324D closes the section inside the container.

- Breadcrumb, 13px Figtree 400, color footer-muted, separated by " / " with 10px
  either side: "Beranda" and "Layanan" are links; "Pembiayaan Proyek Terstruktur"
  is plain text with aria-current="page". Nothing above it.
- 40px below: back link, 15px Figtree 500, color footer-muted, exactly
  "← Kembali ke layanan", pointing to /services, min-height 44px inline-flex.
- 28px below: H1 "Pembiayaan Proyek Terstruktur", 56px, maximum 2 lines.
- 24px below: intro, 20px, line-height 1.55, color footer-text, max-width 58ch:
  "Kombinasi utang, ekuitas, dan modal mezzanine untuk proyek berskala kompleks."

No button, no share link, no eyebrow, no metric, no author, no reading time, no
date, no image, no scroll cue. The hero ends at the rule.

────────────────────────────────────────
SECTION 2 — data-section="rich-content"  (white #FFFFFF)

Two columns on the 12-column grid, 48px column gap, padding 80px top / 112px
bottom.

LEFT — sticky rail, columns 1–4, sticky 120px from the top of the viewport,
self-start, and it must not scroll past the prose:
- 1px top hairline in line #E4E1D8 across the rail width only.
- 28px below: label "Bagikan", Figtree 600 12px uppercase, letter-spacing 0.16em,
  color muted.
- 14px below: two text links on one row, 24px apart, Figtree 500 15px, ink,
  underline 1px offset 4px: "LinkedIn" and "X". Accessible names must read
  "Bagikan di LinkedIn" and "Bagikan di X"; hover turns the text gold-text.
  Each at least 44px tall.
- 40px below: a second 1px hairline in line.
- 32px below: CTA button, full rail width, 48px tall, background ink #0F172A,
  text ivory #FAF8F3, Figtree 600 15px, radius 2px, no border, label exactly
  "Konsultasi Gratis", pointing to /contact.
- 16px below: the back link again, 15px Figtree 500, muted, exactly
  "← Kembali ke layanan", 44px tall.
No card box, no background, no border around the rail, no icon.

RIGHT — the service body, columns 5–12, max-width 68ch, top-aligned with the top
hairline of the rail. In production this is CMS content, so it must hold up from
one paragraph to ten, with or without subheadings. Render this placeholder body
exactly as structure — every word is a placeholder and will be replaced by the
CMS:

  [p] Setiap struktur pembiayaan dimulai dari pemetaan kebutuhan modal, arus kas
      proyek, dan profil risiko para pihak. Dari situ kami menyusun komposisi
      utang, ekuitas, dan mezzanine yang sesuai dengan tenor dan jadwal
      konstruksi.
  [p] Struktur yang baik bertahan pada skenario yang buruk. Karena itu setiap
      asumsi diuji terhadap perubahan harga, keterlambatan konstruksi, dan
      pergeseran suku bunga sebelum dokumen dibawa ke kreditur.
  [h2] Cakupan
  [p] Penataan komposisi modal, penjaminan, dan pendampingan hingga financial
      close, termasuk penyusunan informasi proyek yang dibutuhkan kreditur.
  [ul] "Pemetaan dan uji kelayakan struktur" / "Penataan komposisi modal dan
      jaminan" / "Pendampingan hingga financial close"

Prose rules that must hold for any content the CMS supplies:
- Paragraphs: 19px, line-height 1.75, ink, 20px between, max-width 68ch.
- Body H2: Merriweather 400 30px, line-height 1.2, ink, 48px above / 16px below.
- Body H3: Figtree 600 19px, line-height 1.4, ink, 32px above / 12px below.
- Lists: 16px left padding, 8px between items, disc markers in gold, no nested
  decoration.
- Links in prose: ink, underline 1px offset 4px in gold-text; on hover the text
  turns gold-text.
- Images inside prose: full column width, 3:2, 0 radius, 1px line border, 16px
  below, caption 13px muted left-aligned.
- Horizontal rule: 1px line, 48px above and below.
- No drop cap, no pull quote, no indent, no justified text, no centered paragraph.

Empty state (reserve the class, do not show it): one line "Belum ada konten." in
17px muted.

On screens narrower than 1025px the rail stacks above the prose, the hairline
becomes a full-width divider, the CTA button in the rail is hidden, and share
links come first, then the back link.

────────────────────────────────────────
SECTION 3 — data-section="related-case-studies"  (ivory #FAF8F3)

H2 "Studi Kasus Terkait", Merriweather 400 36px, ink, 72px top padding.
48px below: three media cards side by side, each 4 of 12 columns, 32px gutters.
No border, no shadow, no background box, no radius — the whole card is one link.

Each card:
- image 3:2, full card width, 0 radius, object-cover;
- 20px below the image: metadata line, Figtree 600 12px uppercase,
  letter-spacing 0.16em, color gold-text: "Klien: PT Nusantara Manufaktur";
- 10px below: title, Merriweather 400 24px, line-height 1.25, ink;
- 12px below: two lines of summary, Figtree 400 15px, line-height 1.6, muted;
- 16px below: "Lihat detail" with a → arrow, Figtree 600 15px, ink, underline 1px
  offset 4px; hover turns the underline gold and shifts the arrow 2px right.
Cards, in this order, all linking to /case-studies/<slug>:
1. Restrukturisasi Utang Korporasi — /case-studies/case-study-1
2. Pendanaan Ekspansi Pabrik — /case-studies/case-study-2
3. Optimasi Portofolio Kredit — /case-studies/case-study-3
Summaries are placeholders from the CMS; use "Ringkasan hasil dan konteks proyek,
maksimal dua baris." for all three. Do not invent client names, numbers, or logos.

96px bottom padding. If only one or two cards exist in the CMS, they keep the same
1/3 width and stay left-aligned — never stretch a lone card to full width.

────────────────────────────────────────
SECTION 4 — data-section="cta-band"  (dark #0F172A)

The site-wide closing band, identical to the other pages. Padding 88px top / 88px
bottom, centered, max-width 720px.
- H2, Merriweather 400 40px, line-height 1.15, paper white, exactly:
  "Siap struktur pembiayaan proyek Anda?"
- 20px below: 17px Figtree 400, line-height 1.7, color footer-text, max-width 56ch,
  exactly: "Jadwalkan konsultasi gratis dengan tim ahli Quananta dan dapatkan skema
  pembiayaan yang sesuai untuk bisnis Anda."
- 32px below: gold #D4A843 button, navy text, 48px tall, 24px horizontal padding,
  radius 2px, label exactly "Konsultasi Gratis", pointing to /contact.
No gold rule, no image, no secondary link.

────────────────────────────────────────
RULES
- Only these four sections. No image band, no breadcrumb bar, no sidebar card, no
  table of contents, no author box, no sticky share bar, no newsletter, no FAQ,
  no related-services block, no metrics, no logos, no testimonial.
- Do not change any word of copy. Do not add punctuation or different capitalization.
- No images on this page except the three case-study thumbnails. No icons, no SVG.
- All links are real paths; no href="#".
- Focus-visible on every interactive element: 2px outline, 2px offset — gold-text
  #7A6608 on light surfaces, gold #D4A843 on dark. Never remove the outline.
- Every link and button is at least 44px tall.
- Responsive: at 1024 the H1 is 48px, prose 18px, the rail keeps 4 columns and the
  48px gutter. At 768 the H1 is 40px and the related cards become two per row.
  Below 768 everything is one column.
```

---

## B — Mobile 390 (jalankan hanya setelah A2 disetujui)

```text
Using the approved service detail page, produce the same page at 390px width.
Change layout only — keep every color, font, rule and every word of copy. Keep the
approved mobile header and footer exactly as they are.

STACKING RULES
- Hero: padding 20px top / 48px bottom. Breadcrumb 12px, may wrap to two lines,
  keep the " / " separators. Back link 15px, 32px below. H1 36px, line-height
  1.14, no single-word last line. Intro 18px, 24px below the H1.
- Body: rail first, then prose, 48px top / 64px bottom padding.
  Rail: top hairline, "Bagikan" 12px, LinkedIn and X on one row 44px tall, second
  hairline, then the back link. The rail CTA button is hidden on mobile.
  24px after the rail starts the prose.
- Prose: 18px, line-height 1.7, full width. Body H2 24px with 40px above / 12px
  below. Lists keep disc markers and 8px spacing.
- Related cases: H2 26px, 56px top padding, cards stacked one per row, full width,
  image 3:2, metadata 12px, title 22px, summary 15px, "Lihat detail" 44px tall.
- CTA band: 64px top / 64px bottom, H2 30px, body 17px, button full width.
- No horizontal scroll at 360 or 390. Every link and button at least 44px tall.
- Do not hide, truncate, or reorder anything except the rail CTA button described
  above.
```

---

## Setelah generate

Kirim ke saya:

1. File HTML hasil ekspor.
2. Screenshot penuh 1440 (bukan hanya viewport pertama).
3. Catatan bila Stitch menolak, menghapus, atau menambah sesuatu.
4. Nomor screen baru, untuk memastikan Home dan kedua screen Layanan tidak berubah.

Saya simpan di `design/stitch/detail-service/v1/`, ukur pada 1440/1024/768/390,
nilai dengan `04-evaluation-rubric.md`, dan balas maksimal 5 catatan. Baru setelah
skor ≥ 4,5 dan kamu setuju, halaman ini diport ke Blade.

## Checklist cepat sebelum kirim

- [ ] Empat section: `detail-hero`, `rich-content`, `related-case-studies`, `cta-band`.
- [ ] H1 56px, maksimal dua baris — bukan 60/64.
- [ ] Breadcrumb 13px di dalam hero, item terakhir bukan tautan, `aria-current`.
- [ ] Dua kolom 4/8 dengan rail sticky: garis rambut, Bagikan + LinkedIn/X, CTA navy,
      tautan kembali. Tidak ada kartu, background, atau ikon di rail.
- [ ] Prosa 68ch di kolom kanan, rata kiri, tanpa sidebar/TOC.
- [ ] Tidak ada gambar sama sekali selain tiga thumbnail studi kasus.
- [ ] Tiga media card 1/3 lebar, seluruh kartu adalah tautan, tanpa border/shadow.
- [ ] CTA band navy menutup halaman, copy persis seperti di atas.
- [ ] Tidak ada ikon, badge, metrik, tanggal, penulis, atau section baru.
- [ ] Nav "Layanan" aktif; `aria-current` di tautan dropdown, bukan di trigger.
