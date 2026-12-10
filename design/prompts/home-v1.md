# Prompt 02 — Home v1 (style anchor)

Halaman pertama setelah chrome dibekukan. Hasilnya menjadi **acuan visual seluruh
situs**: komposisi section, ritme terang/gelap, cara gambar dipakai, dan cara
kartu/daftar editorial dibentuk.

Tujuh section, urutan tetap. Desktop dulu; mobile hanya setelah desktop disetujui.

## Sebelum paste

1. Buka **project Stitch yang sama** dengan chrome A–D. Jangan buat project baru —
   header/footer harus diwarisi, bukan digambar ulang.
2. Hapus dulu "AREA KONTEN" atau konten apa pun di project itu; yang tersisa hanya
   header dan footer yang sudah disetujui.
3. Jangan unggah referensi visual, jangan pakai template siap pakai, jangan minta
   "make it more attractive".
4. Jalankan **A** (desktop 1440). Berhenti. Kirim HTML + screenshot. Baru **B**
   (mobile 390) setelah A disetujui.
5. Satu layar = satu prompt. Kalau Stitch menolak bagian tertentu, catat; jangan
   minta ia berimprovisasi pada copy.

---

## A — Desktop 1440

```text
Build the Quananta homepage inside the existing approved chrome project. Keep the
approved header and footer exactly as they are (same markup, colors, fonts, nav
items, language switcher and CTA). Replace only the content area between them with
the seven sections below, in this exact order.

CONTEXT
Quananta is an Indonesian financial consulting firm: structured project financing,
bank relationship management, credit portfolio advisory. Audience: CFOs, finance
directors, corporate finance teams, and partner banks. Tone: authoritative, calm,
editorial, understated — a business newspaper, not a SaaS landing page.

VISUAL DIRECTION
Premium editorial corporate. Large calm typography, thin rules, generous white
space, asymmetric two-column compositions, documentary photography. The page must
feel closer to a printed annual report than to a startup marketing page. Do not copy
any specific brand.

DESIGN TOKENS — use exactly these values, no other colors:
ink #0F172A; ink-soft #1A2542; paper #FFFFFF; ivory #FAF8F3; ivory-deep #F3F0E8;
line #E4E1D8; line-strong #CFCBBD; muted #5B6472; gold #D4A843; gold-text #7A6608;
footer-text #E8E6DF; footer-muted #A3B0C2; dark-hairline #24324D.
Fonts: Merriweather (400, 700) for all headings and numerals; Figtree (400, 500, 600)
for body, labels and UI. Border radius 2px on buttons and inputs; 0 on images and
section blocks; never above 4px. The only shadow allowed is the approved dropdown
shadow. No gradient anywhere.

PAGE RHYTHM — alternating surfaces, no third tone:
1 hero dark navy · 2 methodology white · 3 services ivory · 4 case studies white ·
5 team ivory · 6 insights white · 7 CTA band dark navy · footer dark navy.
Do NOT add hairline dividers between sections; separation comes from the surface
change. Hairlines are used only inside lists, rows and the footer.
Container max-width 1280px, horizontal padding 48px. Section vertical padding
110–144px, tighter (80px) for the CTA band.

TYPOGRAPHY
One H1 only. H1: Merriweather 400, 64–72px, line-height 1.05, letter-spacing -0.02em.
Section H2: Merriweather 400, 36–40px, line-height 1.15. Card/item H3: Merriweather
400, 20–22px, line-height 1.35. Eyebrow: Figtree 600, 12px, uppercase, letter-spacing
0.16em. Lede: Figtree 400, 18–20px, line-height 1.6. Body: Figtree 400, 17px,
line-height 1.7, max-width 68ch. Stats: Merriweather 400, 56–64px, line-height 1,
tabular numerals. Never center-align a section header; only the hero and the CTA
band may be centered (the hero is left-aligned anyway).

────────────────────────────────────────
SECTION 1 — data-section="hero"  (dark #0F172A, ~760–840px tall)

Two-column composition on a 12-column grid: text 7 columns left, image 5 columns
right (image ~4:5 portrait, square corners, no radius, no overlay text, aligned to
the bottom of the hero padding).

Left column, in order:
- Eyebrow "Konsultansi Pembiayaan Proyek" in Figtree 600 12px uppercase,
  letter-spacing 0.16em, color #D4A843.
- H1 in Merriweather 400, ivory #FAF8F3, split over exactly two lines:
  "Pembiayaan Proyek yang Terstruktur,"
  "Tidak Hanya Produk Keuangan."
  ("Terstruktur" may be the only bold word; nothing else bold.)
- Subheadline in Figtree 400 18px, line-height 1.7, color #E8E6DF, max-width 56ch:
  "Quananta memetakan masalah finansial Anda menyeluruh sebelum menentukan skema
  pembiayaan — dari analisis kemampuan finansial hingga mitigasi risiko."
- Two buttons on one row with 12px gap, both 48px tall, radius 2px:
  primary "Konsultasi Proyek" — gold #D4A843 background, navy #0F172A text, Figtree 600;
  secondary "Lihat Studi Kasus" — transparent background, 1px #CFCBBD border,
  ivory #FAF8F3 text.
- Metrics bar, full width of the left column, 44px above it: three items separated
  by 1px vertical hairlines #24324D, each item padded 0 32px (first item no left
  padding):
  "Rp 2T+" / "Total Pembiayaan Terstruktur"
  "15+" / "Bank & Institusi Mitra"
  "92%" / "Tingkat Persetujuan Pengajuan"
  Numbers in Merriweather 400, 48px, ivory, tabular numerals; labels in Figtree 500,
  12px, uppercase, letter-spacing 0.08em, color #A3B0C2. No icons, no boxes, no
  progress bars.
- Partner strip at the bottom of the hero, separated from the metrics by a 1px
  hairline #24324D: label "Dipercaya oleh bank mitra strategis" in Figtree 500 12px
  uppercase #A3B0C2, then on the same line or directly below, five plain text names
  in Figtree 500 15px #E8E6DF separated by 32px gaps:
  Bank Nusantara · Bank Cakrawala · Bank Samudra · Bank Mitra Niaga · Bank Andalan.
  Text only — no logos, no logo placeholders, no boxes, no carousel.

Hero image (5 columns): one portrait 4:5 photograph, documentary style, muted
navy/ivory grade, Jakarta corporate context: a professional figure seen from behind
or in distant silhouette at a floor-to-ceiling window of a modern office tower,
morning side light, calm and quiet. Face must not be visible. No text, no logo, no
brand, no stock-photo handshake or "teamwork" cliché. If a figure cannot be generated
cleanly, fall back to an architectural interior photograph of the same building
(glass, concrete, horizontal lines) with the same light and grade. Square corners.

────────────────────────────────────────
SECTION 2 — data-section="methodology"  (white)

Asymmetric layout: left 4 columns hold the section header (H2 then subhead), right
8 columns hold six numbered rows. The left column is sticky on desktop.

H2 "Metode Pembiayaan yang Terbukti"
Sub "Enam tahapan dari identifikasi masalah hingga struktur pembiayaan akhir."

Six rows, each: 1px top hairline #E4E1D8 (the first row also has one), number in
Figtree 600 12px #7A6608 (two digits, "01"–"06"), then H3 and description.
Row padding 24px 0. No boxes, no icons, no cards, no arrows.

01 Identifikasi Masalah — Memapping tantangan finansial dan kebutuhan pembiayaan proyek Anda.
02 Analisis Kemampuan Keuangan — Menilai kesehatan finansial dan kapasitas pembayaran Anda.
03 Evaluasi Hubungan Bank — Mempelajari portofolio kredit dan hubungan Anda dengan bank mitra.
04 Penetapan Instrumen Keuangan — Menentukan instrumen keuangan yang tepat untuk skenario Anda.
05 Pemilihan Institusi Keuangan — Memilih bank dan lembaga keuangan yang paling sesuai.
06 Mitigasi Risiko & Struktur — Merancang skema dan model pembiayaan yang aman dan optimal.

(This numbering is content, not decoration. Do not add section numbers anywhere else.)

────────────────────────────────────────
SECTION 3 — data-section="services"  (ivory #FAF8F3)

Section header left-aligned, full width, 56px below it the grid.
H2 "Layanan Kami"
Sub "Solusi keuangan komprehensif untuk pertumbuhan bisnis Anda."

Six items in a 2-column × 3-row grid, separated by 1px horizontal hairlines and one
1px vertical hairline between the columns. Each item: 20px outline icon (1.5px stroke,
ink #0F172A, geometric and restrained — finance/document/bank/trade/risk motifs;
no filled shapes, no colored square backgrounds), H3, description in Figtree 400
15–16px #5B6472, then the text link "Pelajari Lebih Lanjut" with a small → that moves
2px on hover (Figtree 600 14px, navy, underline offset 4px). Item padding 28px 32px.
No borders around items, no individual cards, no shadows.

Items, in this order:
1. Pembiayaan Proyek Terstruktur — Kombinasi utang, ekuitas, dan modal mezzanine untuk proyek berskala kompleks.
2. Manajemen Relasi Bank — Akses ke jaringan bank mitra dan lembaga pembiayaan pembangunan yang terkurasi.
3. Advisory Portofolio Kredit — Evaluasi portofolio, restrukturisasi, dan optimalisasi kapasitas kredit.
4. Instrumen Bank & Penjaminan — Fasilitasi LC, SBLC, dan bank garansi untuk mendukung transaksi bisnis.
5. Transaksi Perdagangan Internasional — Struktur pembiayaan ekspor-impor dan mitigasi risiko perdagangan global.
6. Risk Advisory — Identifikasi, penilaian, dan mitigasi risiko keuangan pada struktur pembiayaan dan operasional bisnis.

────────────────────────────────────────
SECTION 4 — data-section="case-studies"  (white)

H2 "Hasil yang Terukur"
Sub "Hasil nyata yang kami capai untuk klien."

Featured case (first item), 12-column grid 7/5: photograph 3:2 on the left, text on
the right, vertically centered, 48px gap. Text block: client line "Klien: PT Nusantara
Manufaktur" in Figtree 600 12px uppercase letter-spacing 0.08em #7A6608, H3 in
Merriweather 28px, summary in Figtree 16px #5B6472, then "Pelajari Lebih Lanjut →".

Below it, 64px down, two remaining cases side by side, each 6 columns: 3:2 photograph
on top, client line above the title, H3 22px, summary, text link. No borders, no
shadows, no rounded images, no tag pills.

Case copy, verbatim (the repeated client name is real seed data — keep it, do not
"fix" it, do not invent other clients):
1. Restrukturisasi Utang Korporasi — Klien: PT Nusantara Manufaktur — Menata ulang struktur utang korporasi manufaktur nasional untuk memperpanjang tenor dan menurunkan biaya modal.
2. Pendanaan Ekspansi Pabrik — Klien: PT Nusantara Manufaktur — Menyusun paket pembiayaan campuran untuk ekspansi kapasitas produksi dan modernisasi lini pabrik.
3. Optimasi Portofolio Kredit — Klien: PT Nusantara Manufaktur — Mengevaluasi portofolio kredit dan merancang ulang kebijakan risiko untuk menekan rasio kredit bermasalah.

Images: documentary industrial/corporate photographs, muted navy/ivory grade, no
faces, no text, no logos — e.g. a manufacturing floor seen wide and empty, a
warehouse aisle, an office facade detail. Three different subjects; do not repeat
the same image.

────────────────────────────────────────
SECTION 5 — data-section="team"  (ivory #FAF8F3)

H2 "Tim Ahli Keuangan"
Sub "Profesional dengan pengalaman luas di industri perbankan dan keuangan."
Four people in one row (4 columns), 32px gaps: 1:1 frame, then name in Merriweather
20px, role in Figtree 500 13px #5B6472.

IMPORTANT: never generate AI faces for team members. Use a neutral placeholder
inside each 1:1 frame: background #F3F0E8 with the person's initials in Merriweather
400 40px, color #CFCBBD, centered, and an HTML comment
<!-- PLACEHOLDER: real team photo required -->. No silhouettes, no avatar illustrations.
Hover (desktop only): the frame background deepens to #E4E1D8; no zoom, no overlay.

Aulia Rahayu — Chief Financing Officer
Budi Santoso — Managing Partner
Citra Dewi — Senior Credit Analyst
Dewi Lestari — Advisory Partner

Do not add social icons, bios, or a "view all" link.

────────────────────────────────────────
SECTION 6 — data-section="insights"  (white)

H2 "Terbaru dari Blog"
Sub "Wawasan tentang pembiayaan terstruktur, perbankan, dan pertumbuhan bisnis."
Three cards in one row, 3 columns, 32px gaps: 16:9 image on top, H3 22px, summary
16px #5B6472, "Pelajari Lebih Lanjut →" text link. No date, no author, no category
(those live on the listing pages). Images: abstract/architectural documentary
photography in the same muted grade — no faces, no charts with legible numbers,
no text.

1. Membaca Siklus Suku Bunga untuk Keputusan Pembiayaan — Bagaimana pergerakan suku bunga memengaruhi tenor, biaya, dan struktur pembiayaan proyek.
2. Lima Pertanyaan Sebelum Mengajukan Kredit Investasi — Daftar periksa praktis agar pengajuan kredit investasi lolos analisis bank tanpa revisi berulang.
3. Restrukturisasi Utang: Kapan dan Bagaimana Memulainya — Sinyal awal tekanan arus kas dan langkah restrukturisasi yang menjaga kepercayaan kreditur.

────────────────────────────────────────
SECTION 7 — data-section="cta-band"  (dark #0F172A, centered, 80px vertical padding)

H2 in Merriweather 400 40–48px ivory: "Siap struktur pembiayaan proyek Anda?"
Sub in Figtree 400 18px #E8E6DF, max-width 60ch, centered:
"Jadwalkan konsultasi gratis dengan tim ahli Quananta dan dapatkan skema pembiayaan
yang sesuai untuk bisnis Anda."
Button "Konsultasi Gratis": gold #D4A843 background, navy text, 48px tall, radius 2px.
Nothing else — no form, no email link, no secondary button, no decoration.

────────────────────────────────────────
LINKS (real paths only, never "#")
Beranda /, Layanan /services, Studi Kasus /case-studies, Wawasan /blog,
Tentang /about, Tim /team, Kontak /contact, Privacy /privacy, Terms /terms, RSS /blog/rss.xml.
Service items → /services (demo detail: /service/<slug-kebab>).
Case cards → demo detail paths /case-studies/restrukturisasi-utang-korporasi,
/case-studies/pendanaan-ekspansi-pabrik, /case-studies/optimasi-portofolio-kredit.
Article cards → /blog/membaca-siklus-suku-bunga, /blog/lima-pertanyaan-kredit-investasi,
/blog/restrukturisasi-utang-kapan-memulai.
Hero primary and CTA band → /contact. Hero secondary → /case-studies.

SEMANTICS & ACCESSIBILITY
- header, nav[aria-label="Navigasi utama"], main#main, footer. Skip link stays.
- One H1; H2 per section; H3 for every card/step. No skipped levels.
- Every section carries data-section="<id>" exactly as listed above.
- Images: descriptive Indonesian alt, width/height attributes, loading="lazy" except
  the hero image (fetchpriority="high"). Decorative rules use aria-hidden="true".
- "Beranda" keeps aria-current="page" in the nav.
- Visible focus: 2px outline #7A6608, offset 2px (gold #D4A843 on dark surfaces).
- All numbers use font-variant-numeric: tabular-nums.
- Minimum touch target 44px. No horizontal scroll at 1440.

STRICTLY FORBIDDEN
Gradients, glassmorphism, blur, glow, colored orbs; shadows other than the dropdown;
rounded-xl/2xl/full or pill shapes; card borders plus shadows; three identical cards
used for three different content types; centered section headers; floating hero
statistics without labels; invented numbers, clients, testimonials, awards, dates or
authors; logo walls or fake bank logos; testimonial or FAQ or newsletter sections;
carousels, counters, parallax, marquee; emoji; decorative icon sets; text baked into
images; stock "handshake" or "team at laptop" photography; AI-generated faces for
team or clients; fixed-width layouts; adding or removing sections; changing any copy.

TECHNICAL
- One self-contained HTML file with embedded CSS. Tailwind CDN allowed, but every
  color, font and radius must come from CSS custom properties in :root.
- Google Fonts preview for Merriweather + Figtree is allowed; no other font family.
- No JS framework. Vanilla JS only for the existing header interactions.
- Responsive CSS welcome; this screen is judged at 1440px.
```

---

## B — Mobile 390 (jalankan hanya setelah A disetujui)

```text
Using the approved Quananta homepage, produce the same page at 390px width.
Change layout only — keep every color, font, rule, image, and every word of copy.
Keep the approved mobile header (64px, wordmark + menu button) and the approved
mobile footer (single column). Do not redesign the chrome.

STACKING RULES
- Hero: single column. Eyebrow → H1 (36–40px, 3–4 lines, controlled breaks,
  no single-word last line) → subheadline (17px) → buttons stacked full width,
  12px gap → metrics. Image goes BELOW the metrics as a full-width 4:5 portrait,
  cropped no tighter than the face-less composition allows. Partner strip closes
  the hero.
- Touch: every link and button at least 44px tall; body text never below 17px.
- Metrics: keep all three on one row with 1px vertical hairlines; numbers 32px,
  labels 10–11px uppercase, 2-line maximum.
- Methodology: header, then six rows full width. Numbers stay left of the title on
  the same line; no sticky column.
- Services: one column, six items; vertical hairlines removed, horizontal hairlines
  kept.
- Case studies: featured case stacks image → client line → title → summary → link;
  the other two follow, also stacked. Images stay 3:2 full width.
- Team: 2 × 2 grid, 1:1 placeholder frames, 16px gap, names 18px.
- Insights: three stacked cards, 16:9 images full width.
- CTA band: centered, H2 28–32px, button full width.
- Section padding 64–72px. No horizontal scroll at 360 or 390.

Do not remove any section, card, metric, partner name or link. Do not invent
sections. Everything must be reachable by scrolling.
```

---

## Setelah generate

Kirim ke saya:

1. File HTML hasil ekspor (A dulu, B menyusul setelah A disetujui).
2. Screenshot penuh 1440, bukan hanya viewport pertama.
3. Prompt yang dipakai (sebut "home-v1 A" atau "home-v1 B").
4. Catatan bila Stitch menolak, menghapus, atau menambah sesuatu.

Saya simpan di `design/stitch/home/v1/`, nilai dengan `04-evaluation-rubric.md`,
dan balas maksimal 5 catatan. Home adalah style anchor: kalau ia gagal di gate
struktur atau brand, seluruh antrean halaman menunggu.

## Checklist cepat sebelum kirim

- [ ] Tujuh section, urutan tepat, `data-section` benar.
- [ ] Satu H1; tidak ada heading yang dilompati.
- [ ] Hero: eyebrow, H1 3–4 baris tanpa baris satu kata, subheadline 26 kata, 2 CTA, 3 metrik, 5 mitra.
- [ ] Tidak ada angka, klien, atau kutipan baru.
- [ ] Metode: 6 langkah bernomor, bukan kartu.
- [ ] Layanan: 6 item, tanpa gambar, tanpa kotak kartu.
- [ ] Studi kasus: 1 unggulan + 2, gambar 3:2, "Klien: PT Nusantara Manufaktur" ×3.
- [ ] Tim: 4 orang, placeholder monogram, tanpa wajah AI.
- [ ] Wawasan: 3 kartu 16:9, tanpa tanggal.
- [ ] CTA band + footer seperti chrome.
- [ ] Tidak ada gradient, shadow kartu, pil, atau header section terpusat.
- [ ] Semua tautan path nyata, tidak ada `href="#"`.
- [ ] Footer tidak ada tautan yang wrap dua baris.