# Prompt 05 — Detail Studi Kasus v1 (`/case-studies/{slug}`)

Ronde 1 (baseline). Halaman kedua dari tiga template detail. Ia memakai sistem
prosa yang sudah ditetapkan Detail Layanan (4/8, rail sticky, `.detail-prose`),
lalu menambahkan dua pola baru yang akan dipakai ulang: **band metrik "Hasil"**
dan **galeri 3:2**.

Chrome, token, dan copy mengikuti `00-inventory.md` §8 dan `02-copy-deck.md` §8.
Yang diuji di ronde ini hanya bentuk visual. Tidak ada section baru: foto utama
adalah figure pembuka di dalam `story`, bukan section tersendiri.

## Bentuk visual yang diajukan

| # | Keputusan | Alasan |
|---|---|---|
| 1 | Hero navy tetap tipografis: remah, kembali, H1, ringkasan, meta Klien · Durasi · Nilai | Satu momen gelap; H1 tetap elemen LCP, bukan gambar |
| 2 | Foto utama 3:2 di kolom prosa (8 kolom), bukan selebar 1280 | 3:2 selebar kontainer = 853 px tinggi di 1440 — menelan satu layar penuh sebelum narasi dimulai |
| 3 | `story` memakai grid 4/8 yang sama dengan Detail Layanan | Dua template detail harus terasa satu keluarga; rail memberi rumah untuk Bagikan, CTA, dan kembali |
| 4 | `results` berupa band ivory berisi metrik tanpa kartu | Angka adalah bukti; kartu membungkusnya jadi dashboard SaaS |
| 5 | `gallery` 3-up 3:2 tanpa caption, tanpa heading | Media library belum punya field caption; menambah heading berarti mengarang copy |
| 6 | `related-services` berupa chip persegi radius 2 px | Kontrak §4.3; pil bulat bukan bahasa visual Quananta |
| 7 | CTA band identik dengan halaman lain | Ritme §3 |

**Catatan CMS (bukan keputusan visual):** hero memakai ringkasan ≤220 karakter,
sedangkan `story` memakai deskripsi penuh. Saat porting, ringkasan diambil dari
field `summary` baru (fallback: 220 karakter pertama deskripsi) supaya pembuka
tidak tampil dua kali. `story` tetap teks polos multi-paragraf — belum blok.

---

## Sebelum paste

1. Buka **project Stitch yang sama**. Duplikat screen yang sudah disetujui:
   `Quananta — Detail Layanan (Desktop) v3`. Beri nama
   `Quananta — Detail Studi Kasus (Desktop) v1`.
   Screen Home, Layanan v1/v2, dan Detail Layanan v1/v2/v3 **jangan disentuh**.
2. Pertahankan header dan footer **identik byte-per-byte**. Satu-satunya
   perbedaan chrome: state aktif nav pindah dari **Layanan** ke **Studi Kasus**
   (semibold + underline emas 2px offset 6px). "Studi Kasus" adalah tautan
   langsung, bukan dropdown, jadi `aria-current="page"` ada di tautan itu sendiri.
   Layanan kembali tanpa state aktif.
3. Ganti **hanya area konten** antara header dan footer dengan enam section di
   bawah, berurutan.
4. Foto: pakai ulang **tiga foto studi kasus yang sudah ada di screen induk**
   (foto pada kartu "Studi Kasus Terkait"). Foto pertama menjadi foto utama;
   ketiganya mengisi galeri. **Jangan mencari foto baru.** Bila Stitch menghapus
   aset saat section induk dihapus, unggah ulang dari
   `app/public/images/home/case-1-hero.webp`, `case-2-card.webp`, `case-3-card.webp`.
5. Jangan unggah referensi visual, jangan pakai template, jangan minta
   "make it more attractive".
6. Jalankan **A2** (desktop 1440). Berhenti. Kirim HTML + screenshot penuh.

---

## A2 — Desktop 1440

```text
Build a case study detail page inside our already-approved header and footer on
the same Stitch project. Duplicate the approved "Detail Layanan" screen and
replace ONLY the content area between header and footer with the six sections
below, in this order. Keep the chrome exactly as it is: same markup, colors,
fonts, nav items, language switcher, "Hubungi Kami" CTA. Only the active nav
state changes: "Studi Kasus" is semibold with a 2px gold underline offset 6px and
aria-current="page" on its own link (it has no dropdown); "Layanan" has no active
state.

CONTEXT
Quananta is an Indonesian financial consulting firm. This page is one client
case study: a corporate debt restructuring for a national manufacturer. Audience:
CFOs, finance directors, corporate finance teams, partner banks. Tone:
authoritative, calm, editorial — a case study in a printed annual report, not a
SaaS customer story, not a marketing landing page.

DESIGN TOKENS — use exactly these values, no other colors:
ink #0F172A; ink-soft #1A2542; paper #FFFFFF; ivory #FAF8F3; ivory-deep #F3F0E8;
line #E4E1D8; line-strong #CFCBBD; muted #5B6472; gold #D4A843; gold-text #7A6608;
footer-text #E8E6DF; footer-muted #A3B0C2; dark-hairline #24324D.
Fonts: Merriweather (400, 700) for every heading; Figtree (400, 500, 600) for
body, labels, UI. Border radius 2px on buttons/chips only; 0 on every section
block and every image; never above 4px. The only shadow allowed is the approved
dropdown shadow. No gradient. No icons anywhere on this page — share actions are
text.

PAGE RHYTHM — navy hero · white story with lead photo · ivory results · white
gallery · ivory related services · navy CTA band · footer. Container max-width
1280px, horizontal padding 48px. 12-column grid, 32px gutters. Never
center-align, except the CTA band.

TYPOGRAPHY — one H1 only, Merriweather 400, 56px, line-height 1.08,
letter-spacing -0.02em, paper white. Section H2: Merriweather 400, 36px,
line-height 1.15, letter-spacing -0.01em, ink. Body: Figtree 400, 17px,
line-height 1.65. Prose: 19px, line-height 1.75, ink, max-width 68ch.

────────────────────────────────────────
SECTION 1 — data-section="detail-hero"  (dark #0F172A)

Padding 28px top / 72px bottom, left-aligned on columns 1–8. A single 1px rule in
dark-hairline #24324D closes the section inside the container.

- Breadcrumb, 13px Figtree 400, color footer-muted, separated by " / " with 10px
  either side: "Beranda" and "Studi Kasus" are links; "Restrukturisasi Utang
  Korporasi" is plain text with aria-current="page". Nothing above it.
- 40px below: back link, 15px Figtree 500, color footer-muted, exactly
  "← Kembali ke studi kasus", pointing to /case-studies, min-height 44px
  inline-flex.
- 28px below: H1 "Restrukturisasi Utang Korporasi", 56px, maximum 2 lines.
- 24px below: summary, 20px, line-height 1.55, color footer-text, max-width 58ch,
  exactly: "Menata ulang struktur utang korporasi manufaktur nasional untuk
  memperpanjang tenor dan menurunkan biaya modal."
- 32px below: three metadata pairs in one row, 40px apart:
  "Klien" / "PT Nusantara Manufaktur"; "Durasi" / "18 bulan"; "Nilai proyek" /
  "Rp 250 miliar". Label: Figtree 600 12px uppercase, letter-spacing 0.16em,
  color footer-muted. Value: Figtree 600 15px, paper white, 6px below the label.
  No separators, no icons, no cards.

No button, no share link, no image, no metric, no author, no date, no reading
time, no scroll cue. The hero ends at the rule.

────────────────────────────────────────
SECTION 2 — data-section="story"  (white #FFFFFF)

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
  "← Kembali ke studi kasus", 44px tall.
No card box, no background, no border around the rail, no icon.

RIGHT — columns 5–12, top-aligned with the top hairline of the rail. This column
opens with the lead photograph, then the story.

Lead photograph (part of this section, not a new band):
- 3:2, full width of the 8 columns (773px at 1440), 0 radius, object-cover, 1px
  border in line #E4E1D8.
- No caption, no overlay, no text on the image, no badge.
- Use the first case-study photograph already present in the parent screen.
- 32px below the image the story begins.

Story text: plain multi-paragraph CMS content, no subheadings, no lists inside
this section. Render exactly these four paragraphs, 19px, line-height 1.75, ink,
20px between, max-width 68ch:

  [p] Perusahaan menghadapi jatuh tempo utang jangka pendek yang menumpuk,
      sementara arus kas operasional masih positif. Tujuannya bukan menghindari
      kewajiban, melainkan menyelaraskan jadwal pembayaran dengan siklus
      produksi.
  [p] Kami memetakan seluruh fasilitas yang berjalan, menguji asumsi arus kas
      terhadap skenario harga dan suku bunga, lalu menyusun urutan negosiasi
      dengan para kreditur.
  [p] Setiap kreditur melihat risiko dari sisinya sendiri. Karena itu usulan
      disusun per kelompok: tenor dan jaminan untuk bank, struktur pembayaran
      untuk pemegang obligasi, serta ruang modal kerja untuk operasional.
  [p] Hasilnya adalah perpanjangan tenor tanpa menambah agunan baru, dengan biaya
      modal yang lebih rendah dan ruang gerak yang cukup untuk modal kerja.

Empty state (reserve the class, do not show it): one line "Belum ada konten." in
17px muted, in place of the story paragraphs; the lead photograph disappears too.

On screens narrower than 1025px the rail stacks above the prose, the hairline
becomes a full-width divider, the CTA button in the rail is hidden, and share
links come first, then the back link. The lead photograph follows the rail.

────────────────────────────────────────
SECTION 3 — data-section="results"  (ivory #FAF8F3)

Padding 72px top / 80px bottom. H2 "Hasil", Merriweather 400 36px, ink.
40px below: a metric grid of three columns, 32px gutters, holding 2 to 6 items.
Each item has NO box, NO background, NO border, NO icon:
- 1px top hairline in line #E4E1D8, full item width;
- 24px below the rule: label, Figtree 600 12px uppercase, letter-spacing 0.16em,
  color gold-text #7A6608;
- 10px below: value, Merriweather 400 32px, line-height 1.15, ink.

Items in this order (all values are placeholders from the CMS `results` map, not
claims to publish):
1. "Penghematan biaya modal" — "22%"
2. "Rasio utang terhadap ekuitas" — "2,4×"
3. "Waktu financial close" — "5 bulan"

If a fourth to sixth item exists they continue on a second row with the same
column width and the same 32px gutters; never stretch one item to full width.

────────────────────────────────────────
SECTION 4 — data-section="gallery"  (white #FFFFFF)

Padding 72px top / 80px bottom. No heading, no intro line.
Three images side by side, 4 of 12 columns each, 32px gutters:
- 3:2, 0 radius, object-cover, 1px border in line #E4E1D8;
- no caption, no overlay, no text on the image;
- use the three case-study photographs already present in the parent screen.
If fewer than three gallery images exist, the remaining slots stay empty and the
images stay left-aligned — never stretch one image to full width.

────────────────────────────────────────
SECTION 5 — data-section="related-services"  (ivory #FAF8F3)

Padding 72px top / 80px bottom. H2 "Layanan Terkait", Merriweather 400 36px,
ink. 32px below: a wrapped row of link chips, 12px gaps.
Each chip: Figtree 500 15px, ink, 1px border in line-strong #CFCBBD, radius 2px,
0 20px horizontal padding, min-height 44px, no fill, no icon. Hover: border
gold #D4A843, text gold-text #7A6608. Exactly these three, in this order:
1. "Pembiayaan Proyek Terstruktur" → /service/structured-project-financing
2. "Manajemen Hubungan Bank" → /service/bank-relationship-management
3. "Instrumen & Garansi Bank" → /service/bank-instruments-guarantees

────────────────────────────────────────
SECTION 6 — data-section="cta-band"  (dark #0F172A)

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
- Only these six sections: detail-hero, story, results, gallery,
  related-services, cta-band. No client logo, no quote, no timeline, no table of
  contents, no author box, no date, no reading time, no newsletter, no FAQ, no
  "challenge / solution" columns, no image band outside the story and gallery.
- Do not change any word of copy. Do not add punctuation or different
  capitalization. The four story paragraphs and the three metric values are
  placeholders supplied by the CMS — keep them exactly as written.
- Do not source new photographs. Only the three case-study photographs already
  in the parent screen.
- No icons, no SVG, no badge, no logo strip.
- All links are real paths; no href="#".
- Focus-visible on every interactive element: 2px outline, 2px offset — gold-text
  #7A6608 on light surfaces, gold #D4A843 on dark. Never remove the outline.
- Every link and button is at least 44px tall.
- Responsive: at 1024 the H1 is 48px, prose 18px, the rail keeps 4 columns and the
  48px gutter, results stay three columns, gallery stays three columns. At 768
  the H1 is 40px, results become two columns, gallery becomes two columns per
  row, chips wrap. Below 768 everything is one column; the lead photograph is
  full width.
```

---

## B — Mobile 390 (jalankan hanya setelah A2 disetujui)

```text
Using the approved case study detail page, produce the same page at 390px width.
Change layout only — keep every color, font, rule and every word of copy. Keep the
approved mobile header and footer exactly as they are.

STACKING RULES
- Hero: padding 20px top / 48px bottom. Breadcrumb 12px, may wrap to two lines,
  keep the " / " separators. Back link 15px, 32px below. H1 36px, line-height
  1.14, no single-word last line. Summary 18px, 24px below the H1. Metadata stack
  in one column, 16px between pairs, label 11px, value 15px.
- Story: rail first, then the lead photograph, then prose; 48px top / 64px bottom
  padding. Rail: top hairline, "Bagikan" 12px, LinkedIn and X on one row 44px
  tall, second hairline, then the back link. The rail CTA is hidden on mobile.
  The lead photograph is full width, 3:2, 24px below the rail. Prose starts 24px
  below the photograph: 18px, line-height 1.7.
- Results: H2 26px, 56px top / 64px bottom padding, items stacked one per row,
  24px between items, value 28px.
- Gallery: 48px top / 64px bottom padding, images stacked one per row, 24px gap.
- Related services: H2 26px, chips become full-width rows, 10px apart, 44px tall.
- CTA band: 64px top / 64px bottom, H2 30px, body 17px, button full width.
- No horizontal scroll at 360 or 390. Every link and button at least 44px tall.
- Do not hide, truncate, or reorder anything except the rail CTA button.
```

---

## Setelah generate

Kirim ke saya:

1. File HTML hasil ekspor.
2. Screenshot penuh 1440 (bukan hanya viewport pertama).
3. Catatan bila Stitch menolak, menghapus, atau menambah sesuatu.
4. Nomor screen baru, untuk memastikan Home, Layanan, dan Detail Layanan tidak
   berubah.

Saya simpan di `design/stitch/detail-case/v1/`, ukur pada 1440/1024/768/390,
nilai dengan `04-evaluation-rubric.md`, dan balas maksimal 5 catatan. Baru setelah
skor ≥ 4,5 dan kamu setuju, halaman ini diport ke Blade.

## Checklist cepat sebelum kirim

- [ ] Enam section: `detail-hero`, `story`, `results`, `gallery`,
      `related-services`, `cta-band`.
- [ ] H1 56px, maksimal dua baris; ringkasan dan meta lengkap di hero.
- [ ] Foto utama 3:2 **di kolom prosa 8/12**, bukan selebar 1280.
- [ ] Rail sticky identik dengan Detail Layanan: Bagikan, garis, CTA, kembali.
- [ ] Prosa 68ch, empat paragraf, tanpa subjudul/list di dalam story.
- [ ] Hasil: tiga metrik dengan garis atas tipis, tanpa kartu/bayangan.
- [ ] Galeri tiga gambar 3:2, tanpa heading dan tanpa caption.
- [ ] Chip layanan terkait radius 2px, 44px, bukan pil bulat.
- [ ] CTA band identik dengan halaman lain, copy persis.
- [ ] Nav "Studi Kasus" aktif (tautan langsung, bukan dropdown).
- [ ] Tidak ada logo klien, kutipan, tanggal, penulis, atau ikon.