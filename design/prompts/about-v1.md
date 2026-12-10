# Prompt 08 — Tentang v1 (`/about`)

Halaman kedelapan. Tujuannya mengubah halaman tentang yang sekarang berbentuk
panel abu-abu membulat, kartu nilai beraksen tebal, dan avatar bulat menjadi
**narasi editorial**: satu cerita yang dibaca sebagai teks, satu pernyataan visi
sebagai catatan samping, dua nilai sebagai baris bernomor, empat plat monogram
yang sama dengan halaman Tim, dan strip mitra berbasis teks. Chrome tetap beku.

Ini halaman terbesar yang tersisa: enam section, satu H1, dua belas H2/H3, dan
tidak ada satu pun gambar. Semua beban visual ada pada tipografi, jarak, dan
hairline.

Chrome tetap beku. Perbedaan chrome hanya state aktif nav: **Tentang** memakai
state aktif yang sudah disetujui (semibold, garis emas 2 px, offset 6 px), dan
item **Tentang Kami** di dalam dropdown Tentang memakai `aria-current="page"`.
Dropdown tertutup di layar, jadi state itu hanya ada di markup.

## Keputusan desain yang harus diikuti

1. **Cerita Kami adalah konten CMS tiga paragraf.** Konten CMS halaman ini
   kosong, dan fallback lama mengulang subjudul hero tepat di bawah hero. Tiga
   paragraf cerita sudah disetujui; paragraf pertama diperlakukan sebagai lead
   (21 px) dan dua sisanya sebagai badan (17 px). Di port, ketiganya disimpan
   sebagai `about.story` di CMS, jadi admin bisa mengganti kalimatnya tanpa
   menyentuh kode.
2. **Visi & Misi bukan kartu.** Panel abu-abu membulat dihapus; diganti kolom
   samping dengan hairline atas 1 px, H2 22 px, lalu pernyataan 20 px. Tidak ada
   latar, border penuh, atau padding panel.
3. **Nilai Kami hanya dua, jadi jangan dipaksa jadi tiga.** Dua nilai dirender
   sebagai baris bernomor seperti daftar metodologi di Home (border atas 1 px,
   nomor `01`/`02` emas, judul Merriweather 24 px, deskripsi 17 px). Tanpa kartu,
   tanpa ikon, tanpa aksen tebal di tepi.
4. **Tim preview memakai plat monogram yang sama dengan halaman Tim**, bukan
   avatar bulat: plat 4:5 ivory-deep, border 1 px, inisial emas. Bedanya, kartu
   preview tidak punya tombol "Lihat profil" — satu-satunya jalan masuk ke
   direktori adalah tautan "Lihat seluruh tim" di header section. Empat dialog
   profil tidak diduplikasi di halaman ini.
5. **Strip mitra berbasis teks, bukan logo.** Tidak ada aset logo bank, dan
   mengarang logo dilarang. Lima nama bank ditampilkan sebagai daftar huruf
   kapital ber-tracking di antara dua hairline — terbaca sebagai daftar klien,
   bukan sebagai logo yang gagal dimuat.
6. **Tanpa foto sama sekali.** Tidak ada potret, siluet, ilustrasi, wajah AI,
   peta, atau gambar kantor. Halaman ini murni tipografi; jangan mencari gambar
   di Unsplash atau sumber mana pun.
7. **Hero memakai masthead 7/5 yang disetujui** (H1 kiri, subjudul kanan rata
   bawah, hairline). Bar emas 64×4 dari halaman lama tidak dipakai lagi.
8. **Ritme halaman**: hero navy → cerita putih → nilai ivory → tim putih →
   mitra ivory-deep → CTA navy. Tidak ada sidebar, tidak ada garis vertikal,
   tidak ada divider antar-section.

Enam section: `page-hero`, `story-vision`, `values`, `team-preview`,
`partner-band`, `cta-band`. Desktop dulu; mobile hanya setelah desktop disetujui.
Tidak ada statistik, tahun berdiri, jumlah klien, penghargaan, testimoni,
timeline, peta, atau blok karier.

## Sebelum paste

1. Buka **project Stitch yang sama**. Jangan buat project baru.
2. **Duplikat screen `Quananta — Tim (Desktop)`** yang sudah disetujui. Jangan
   menimpa sumbernya. Beri nama "Quananta — Tentang (Desktop)".
   Alasannya: layar Tim sudah membawa tiga hal yang dipakai ulang di sini —
   masthead 7/5, plat monogram 4:5, dan CTA band.
3. Ganti hanya **AREA KONTEN** antara header dan footer. Header/footer identik
   dengan layar Tim, termasuk state aktif nav.
4. Jangan unggah referensi visual baru. Jangan pakai template. Jangan minta
   "make it more attractive".
5. Jalankan **A** (desktop 1440). Berhenti. Kirim HTML + screenshot. Baru **B**
   (mobile 390) setelah A disetujui.

Tidak ada gambar yang perlu diunggah. Semua yang terlihat di layar ini dibuat
dari warna, huruf, dan garis.

---

## A — Desktop 1440

```text
Build the about page (/about) inside the existing approved chrome project. Keep
the approved header and footer exactly as they are — same markup, colors, fonts,
nav items, dropdowns, language switcher and "Hubungi Kami" CTA. The only allowed
change is the active nav state: "Tentang" is semibold with a 2px gold underline
offset 6px, and the "Tentang Kami" item inside its dropdown carries
aria-current="page". Every other nav item is inactive.

Start from the approved Team screen and replace only the content area between the
header and the footer. Keep its 7/5 masthead and its 4:5 monogram plate, then
build the six sections below in order, closing with the approved CTA band.

CONTEXT
Quananta is an Indonesian financial consulting firm: structured project
financing, bank relationship management, credit portfolio advisory. Audience:
CFOs, finance directors, corporate finance teams, partner banks. Tone:
authoritative, calm, editorial, understated. This page explains who the firm is;
it is not a sales page, not a recruiting page, and not a history timeline.

CRITICAL — NO IMAGERY AT ALL
This page has no photographs, no portraits, no illustrations, no maps, no icons,
and no logos. Team members appear as typographic monogram plates. Partner banks
appear as text names. Do not generate, invent or source any image, face,
silhouette or logo.

VISUAL DIRECTION
Premium editorial corporate. Large calm typography, thin rules, generous white
space. No cards, no panels, no shadows, no rounded corners on blocks, no badges,
no pills, no chips. Do not copy any specific brand.

DESIGN TOKENS — use exactly these values, no other colors:
ink #0F172A; ink-soft #1A2542; paper #FFFFFF; ivory #FAF8F3; ivory-deep #F3F0E8;
line #E4E1D8; line-strong #CFCBBD; muted #5B6472; gold #D4A843; gold-text #7A6608;
footer-text #E8E6DF; footer-muted #A3B0C2; dark-hairline #24324D.
Fonts: Merriweather (400, 700) for headings; Figtree (400, 500, 600) for body,
labels and UI. Border radius 2px on buttons only; 0 on plates and section blocks;
never above 4px. No shadow anywhere on this page except the approved header
dropdown. No gradient anywhere.

PAGE RHYTHM — navy hero · white story · ivory values · white team · ivory-deep
partners · navy CTA · navy footer. Container max-width 1280px, horizontal padding
48px, single 12-column grid with a 32px gutter.

TYPOGRAPHY
One H1 only. H1: Merriweather 400, 64px, line-height 1.08, letter-spacing -0.02em.
Hero subheadline: Figtree 400, 20px, line-height 1.45, color footer-text, max 46
characters per line. Section heading (H2): Merriweather 400, 38px, line-height
1.15. Aside heading (H2): Merriweather 400, 22px, line-height 1.3. Card name
(H3): Merriweather 400, 22px, line-height 1.3. Value title (H3): Merriweather 400,
24px, line-height 1.3. Body: Figtree 400, 17px, line-height 1.65. Lead paragraph:
Figtree 400, 21px, line-height 1.65. Labels and numbers: Figtree 600, 12px,
uppercase, letter-spacing 0.16em. Never center-align anything except the closing
CTA band.

────────────────────────────────────────
SECTION 1 — data-section="page-hero"  (dark #0F172A)

Keep the approved masthead geometry: 88px top padding, 72px bottom padding,
12-column grid, H1 in columns 1–7, subheadline in columns 9–12 aligned to the
bottom edge of the H1 block, 32px gutter.

- H1, exactly: "Tentang Quananta"
  Merriweather 400, 64px, line-height 1.08, letter-spacing -0.02em, color ivory.
  One line at 1440. No eyebrow, no gold bar, no founding year.
- Subheadline, exactly: "Quananta adalah firma financial consulting yang
  berkomitmen membantu bisnis Indonesia mencapai tujuan keuangannya."
  Figtree 400, 20px, line-height 1.45, color footer-text, max-width 46ch.
- A single 1px horizontal rule in footer-text #E8E6DF inside the container, 48px
  below the lowest text baseline. Nothing else in this section.

────────────────────────────────────────
SECTION 2 — data-section="story-vision"  (paper #FFFFFF)

88px top padding, 112px bottom padding. 12-column grid: story in columns 1–8
(778px), aside in columns 9–12 (373px), 32px gutter, both starting at the same
top edge.

LEFT COLUMN — story:
- H2, exactly: "Cerita Kami"
  Merriweather 400, 38px, line-height 1.15, color ink. 32px below the heading,
  the story body. Cap the text column at 64 characters per line (about 640px)
  even though the column is 778px wide.
- Paragraph 1 (lead), exactly: "Quananta bekerja pada satu titik yang sering
  terlewat: jarak antara rencana pertumbuhan dan akses pembiayaan. Banyak
  perusahaan tahu apa yang ingin dibangun, tetapi belum tentu tahu bagaimana
  menyusunnya agar bank bisa membiayainya."
  Figtree 400, 21px, line-height 1.65, color ink.
- 20px below, paragraph 2, exactly: "Kami memetakan kemampuan finansial klien,
  menilai portofolio kredit, memilih instrumen dan institusi keuangan, lalu
  menyiapkan mitigasi risikonya. Rekomendasi kami berangkat dari angka klien,
  bukan dari katalog produk."
  Figtree 400, 17px, line-height 1.7, color ink.
- 20px below, paragraph 3, exactly: "Pendekatan itu menuntut dua hal yang jarang
  berjalan bersama: analisis yang ketat dan relasi yang lama dengan bank.
  Keduanya kami bawa ke setiap penugasan."
  Figtree 400, 17px, line-height 1.7, color ink.

RIGHT COLUMN — aside, no panel, no background, no border box:
- a 1px top rule in line-strong #CFCBBD spanning the column width;
- 24px below the rule, H2, exactly: "Visi & Misi"
  Merriweather 400, 22px, line-height 1.3, color ink;
- 16px below, the statement, exactly: "Kami menghadirkan solusi keuangan yang
  terintegrasi, berkelanjutan, dan berbasis data."
  Figtree 400, 20px, line-height 1.55, color ink.
Nothing else in the aside: no icon, no quote mark, no button, no list of missions.

────────────────────────────────────────
SECTION 3 — data-section="values"  (ivory #FAF8F3)

112px top and bottom padding. 12-column grid: H2 in columns 1–4, the two values
in columns 5–12, 32px gutter, top aligned. This is the same split the approved
Home methodology uses.

- H2, exactly: "Nilai Kami"
  Merriweather 400, 38px, line-height 1.15, color ink. No subtitle under it.
- Two rows, stacked, in the right column. Each row has a 1px top border in line
  #E4E1D8, 24px padding above its content and 40px below. No card, no panel, no
  icon, no colored edge.
  Row 1:
  - number "01" Figtree 600, 12px, uppercase, letter-spacing 0.16em, color
    gold-text #7A6608;
  - 12px below, H3, exactly: "Integritas"
    Merriweather 400, 24px, line-height 1.3, color ink;
  - 12px below, body, exactly: "Kami menempatkan integritas di atas transaksi.
    Setiap rekomendasi dibangun untuk kepentingan terbaik klien."
    Figtree 400, 17px, line-height 1.65, color muted, max-width 60ch.
  Row 2:
  - number "02", same styling;
  - 12px below, H3, exactly: "Excellence"
    same styling as row 1;
  - 12px below, body, exactly: "Setiap penugasan kami jalankan dengan standar
    analitis dan profesional yang ketat."
    same styling.

Only two values exist. Do not invent a third, do not use a 3-column grid, and do
not leave an empty third cell.

────────────────────────────────────────
SECTION 4 — data-section="team-preview"  (paper #FFFFFF)

112px top and bottom padding. Section header on a 12-column grid, bottom-aligned:
heading block in columns 1–7, link in columns 9–12 aligned to the bottom edge.

- H2, exactly: "Tim Kami"
  Merriweather 400, 38px, line-height 1.15, color ink.
- 16px below, intro, exactly: "Tim kami terdiri dari profesional dengan
  pengalaman puluhan tahun di bidang keuangan, investasi, dan manajemen risiko."
  Figtree 400, 17px, line-height 1.65, color muted, max-width 60ch.
- The link, exactly: "Lihat seluruh tim →"
  Figtree 500, 15px, line-height 1.4, color ink, underline 1px offset 4px,
  minimum height 44px, arrow shifts 2px right on hover, 2px gold-text focus ring
  with 2px offset. Right-aligned to the column edge.

48px below the header, the grid: 4 columns at 1440, 32px gutter, 40px row gap.
Four members, one row.

Each member is an editorial block, not a card: no box, no border around the
block, no background, no radius, no shadow, no padding frame.
- plate: full column width (272px), 4:5 aspect ratio (272×340), 0 radius,
  background ivory-deep #F3F0E8, 1px border in line #E4E1D8, no image, decorative
  and aria-hidden, no alt text;
- initials centered both ways: Merriweather 400, 48px, line-height 1,
  letter-spacing 0.04em, uppercase, color gold-text #7A6608;
- 20px below the plate, name as H3: Merriweather 400, 22px, line-height 1.3,
  color ink, maximum two lines;
- 6px below, role: Figtree 400, 15px, line-height 1.5, color muted.

No "Lihat profil" button, no LinkedIn, no bio dialog, no arrow per card on this
page. The section link is the only way into the directory.

The people, in this exact order (verbatim, including capitalization):

1. initials "AR" — Aulia Rahayu — Chief Financing Officer
2. initials "BS" — Budi Santoso — Managing Partner
3. initials "CD" — Citra Dewi — Senior Credit Analyst
4. initials "DL" — Dewi Lestari — Advisory Partner

────────────────────────────────────────
SECTION 5 — data-section="partner-band"  (ivory-deep #F3F0E8)

72px top and bottom padding. Header row on a 12-column grid, bottom-aligned:
H2 in columns 1–7, subheadline in columns 9–12.

- H2, exactly: "Dipercaya Oleh Mitra Strategis"
  Merriweather 400, 30px, line-height 1.2, color ink.
- Subheadline, exactly: "Jaringan bank dan institusi keuangan terkemuka."
  Figtree 400, 17px, line-height 1.6, color muted, max-width 46ch.

40px below the header, a text list between two 1px rules in line-strong #CFCBBD:
a top rule, 24px of space, one row of five names, 24px of space, a bottom rule.
5 equal columns, 24px gutter, no vertical separators, no boxes, no hover effect.

The five names, exactly, in this order, all caps as written:
1. BANK NUSANTARA
2. BANK CAKRAWALA
3. BANK SAMUDRA
4. BANK MITRA NIAGA
5. BANK ANDALAN
Each: Figtree 600, 15px, line-height 1.4, letter-spacing 0.08em, color ink,
uppercase, left-aligned inside its column, single line.
Do not add logos, marks, asterisks, counts, or a "dan lainnya" line.

────────────────────────────────────────
SECTION 6 — data-section="cta-band"  (dark #0F172A)

Reuse the approved CTA band exactly as it appears at the bottom of the approved
Service Detail screen — same markup, same type sizes, same button. Centered,
88px top and bottom padding, max-width 880px:
- H2 "Siap struktur pembiayaan proyek Anda?" Merriweather 400, 40px, line-height
  1.15, ivory;
- 20px below, subheadline "Jadwalkan konsultasi gratis dengan tim ahli Quananta
  dan dapatkan skema pembiayaan yang sesuai untuk bisnis Anda." Figtree 400 17px,
  line-height 1.7, footer-text, max 56 characters per line;
- 32px below, the approved gold button, 48px tall, 2px radius, label "Konsultasi
  Gratis", ink text on gold #D4A843;
- no third link, no form, no contact details.

────────────────────────────────────────
RULES
- Do not add sections, breadcrumbs, stats, founding year, client counts, awards,
  timelines, mission bullet lists, testimonials, careers blocks, newsletter
  blocks, maps, or a sidebar.
- Do not add any image, icon, SVG, illustration, silhouette, logo, or photo.
- Do not change any word of copy. Do not add punctuation or capitalize
  differently. Do not translate the roles.
- The only non-letter glyphs allowed are the arrow in "Lihat seluruh tim →".
- All links must be real paths; no href="#".
- Exactly one H1. Section headings are H2; value titles and member names are H3;
  never skip a level.
- The five partner names are a list (ul/li), not headings.
- Focus-visible: 2px gold-text outline, 2px offset, on every interactive element.
- No horizontal overflow at any width.
```

---

## B — Mobile 390 (jalankan hanya setelah A disetujui)

```text
Using the approved about page, produce the same page at 390px width. Change
layout only — keep every color, font, rule, and every word of copy. Keep the
approved mobile header (64px, wordmark + menu button) and the approved mobile
footer (single column). Do not redesign the chrome.

STACKING RULES
- Page hero: 64px top padding / 48px bottom. H1 "Tentang Quananta" 36px,
  line-height 1.14, one or two lines, no single-word last line. Subheadline 17px,
  line-height 1.55, 16px below the H1. The hairline stays, 40px below the
  subheadline.
- Story: 48px top padding, 80px bottom. H2 "Cerita Kami" 30px. Lead paragraph
  19px, line-height 1.6; the other two paragraphs 17px, line-height 1.7; 20px
  between paragraphs. Story first, then the aside 48px below it.
- Aside: 1px top rule, 20px below it H2 "Visi & Misi" 20px, 12px below it the
  statement 18px, line-height 1.6. Still no panel, no background.
- Values: 80px top and bottom padding. H2 "Nilai Kami" 30px, 32px above the first
  row. The two rows stack, each with a 1px top border, 20px padding above and
  32px below; number 12px, value title 22px, body 17px.
- Team preview: 80px top and bottom. H2 "Tim Kami" 30px, intro 17px 12px below,
  then "Lihat seluruh tim →" 44px tall and 24px below the intro. Grid: two
  columns, 16px column gap, 32px row gap, so the preview stays a preview instead
  of four full-height plates. Plate full column width at 4:5, initials 32px
  (they scale with the plate), name 17px, role 14px.
- Partner band: 64px top and bottom. H2 26px, subheadline 16px 12px below, then
  the list 32px below in a two-column grid with 16px column and row gaps, names
  13px, letter-spacing 0.08em. Keep both hairlines.
- CTA band: 64px top and bottom padding, H2 30px, subheadline 17px, gold button
  48px tall.
- No horizontal scroll at 360 or 390. Every interactive element is at least 44px
  tall. Do not hide, truncate or reorder any content — all three story
  paragraphs, both values, all four members and all five partner names stay.
```

---

## Setelah generate

Kirim ke saya:

1. File HTML hasil ekspor.
2. Screenshot penuh 1440 (bukan hanya viewport pertama).
3. Catatan bila Stitch menolak, menghapus, atau menambah sesuatu.
4. Nomor screen yang dihasilkan — pastikan screen Home, chrome specimen, Layanan,
   Tim, Wawasan, dan Detail Artikel tidak berubah.

Saya simpan di `design/stitch/about/v1/`, nilai dengan `04-evaluation-rubric.md`,
dan balas maksimal 5 catatan.

## Checklist cepat sebelum kirim

- [ ] Enam section terlihat berurutan: `page-hero`, `story-vision`, `values`,
      `team-preview`, `partner-band`, `cta-band`.
- [ ] Satu H1 "Tentang Quananta"; subjudul persis copy deck §11.
- [ ] Cerita Kami tiga paragraf persis seperti di prompt, lead 21 px.
- [ ] Visi & Misi hanya hairline + teks, bukan panel abu-abu.
- [ ] Nilai Kami dua baris bernomor 01/02, bukan kartu, tanpa item ketiga.
- [ ] Tim: empat plat monogram AR/BS/CD/DL, nama 22 px, jabatan 15 px, tanpa
      tombol "Lihat profil", tanpa LinkedIn.
- [ ] "Lihat seluruh tim →" ada di header section, 44 px.
- [ ] Lima nama bank sebagai teks kapital di antara dua hairline, tanpa logo.
- [ ] CTA band identik dengan band Detail Layanan.
- [ ] Tidak ada gambar, ikon, SVG, atau logo di seluruh halaman.
- [ ] Nav: "Tentang" aktif; "Tentang Kami" di dropdown membawa
      `aria-current="page"`.

## Kontrak port (mengikat implementasi)

Halaman ini harus sepenuhnya bisa diedit dari dashboard. Pemetaan sumber data:

| Slot | Sumber | Status CMS |
|---|---|---|
| H1, meta title, meta description | `pages.title`, `meta_title`, `meta_description` | sudah ada (Pages) |
| Subjudul hero | `about.hero_subtitle` (settings) → fallback `site.about.subtitle` | **baru** |
| Cerita Kami 3 paragraf | `about.story` (settings) → fallback `site.about.story` | **baru** |
| Visi & Misi | `about.vision` (settings) → fallback `site.about.vision` | **baru** |
| Nilai Kami (2 × judul+deskripsi) | `about.values` (settings) → fallback `site.about.values` | **baru** |
| Intro Tim Kami | `about.team_intro` (settings) → fallback `site.about.team_intro` | **baru** |
| Nama 4 anggota | `TeamMember` (published, ordered, limit 4) | sudah ada |
| Judul + subjudul mitra | `about.partners.title` / `about.partners.subtitle` (settings) → fallback `site.trust.*` | **baru** |
| Lima nama bank | `about.partners.names` (settings) → fallback `site.partners.*` | **baru** |
| CTA band | `site.cta-band.*` | sudah ada |

- Layar admin baru **"Tentang"** (`/admin/about-settings`) mengedit subjudul hero,
  cerita, visi, dua nilai, intro tim, dan judul/subjudul/lima nama mitra —
  masing-masing dengan input ID dan EN. Mengikuti pola `HomeSettingsController` +
  `HomeHeroSettings`: nilai disimpan di tabel `settings` sebagai JSON
  `{id, en}`, kosong berarti memakai fallback lang, dan menyimpan wajib
  `ContentCache::bump()`. Cerita berada di layar ini, bukan di blok halaman,
  supaya admin dapat menyunting versi ID dan EN dari satu tempat (editor blok
  halaman belum punya tab locale).
- Semua string di atas wajib punya versi EN; `/en/about` tidak boleh menampilkan
  teks Indonesia.
- Seed demo hanya membuat baris halaman (`pages`) bila belum ada — idempoten,
  dan tidak menimpa suntingan admin. Cerita dan nilai memakai fallback
  `lang/site.php` sampai admin menyuntingnya di layar Tentang.