# Prompt 07 — Tim v1 (`/team`)

Halaman ketujuh. Tujuannya mengubah halaman tim yang sekarang berbentuk kartu
berbingkai, berbayang, dan berfoto bulat menjadi **direktori editorial**: deret
potret tanpa bingkai, nama dan jabatan sebagai teks, satu tautan tenang menuju
dialog profil. Halaman ini tetap berada di sistem yang sudah beku — masthead
navy, hairline, grid, dan CTA band yang sama dengan halaman lain.

Chrome tetap beku. Perbedaan chrome hanya state aktif nav: **Tentang** memakai
state aktif yang sudah disetujui (semibold, garis emas 2px, offset 6px) karena
`/team` berada di bawah Tentang, dan item **Tim** di dalam dropdown Tentang
memakai `aria-current="page"`. Dropdown-nya tertutup di layar, jadi state itu
hanya ada di markup.

## Keputusan desain yang harus diikuti

1. **Tanpa wajah AI.** Aturan proyek melarang wajah hasil AI dipakai sebagai foto
   tim. Data demo juga belum punya satu pun foto (`media: 0` untuk keempat orang),
   jadi layar ini menampilkan **plat monogram** — bidang ivory-deep 4:5 dengan
   inisial di Merriweather — bukan potret kosong, bukan siluet, bukan avatar
   generatif. Ini keadaan yang benar-benar akan dirilis sampai foto asli diunggah,
   jadi harus terlihat disengaja dan premium, bukan seperti gambar yang gagal
   dimuat. Port nanti memakai jalur yang sama: foto bila ada, monogram bila tidak.
2. **Rasio potret 4:5**, bukan lingkaran 112 px seperti halaman lama. Pada 1440
   dengan empat kolom, plat berukuran ±272×340. Foto asli nanti memakai
   `object-fit: cover` pada slot yang sama.
3. **Empat kolom di desktop** (2 di tablet, 1 di ponsel) sesuai inventaris §10.
   Empat anggota mengisi tepat satu baris, tanpa baris kedua yang menggantung.
4. **Tanpa bingkai kartu.** Tidak ada panel, latar, sudut membulat, bayangan, atau
   efek hover yang mengangkat kartu. Pemisahnya hanya ruang.
5. **Dialog profil adalah state tersembunyi.** Layar yang dinilai adalah grid
   dengan dialog tertutup. Markup dialog tetap wajib ada dan spesifikasinya
   dijelaskan di blok A; ia dibangun dari token yang sama (paper, line, 2 px,
   tanpa bayangan) supaya tidak menjadi komponen baru yang belum disetujui.
6. **Hero memakai masthead Layanan, bukan bar emas lama.** Bar emas 64×4 dari
   halaman lama diganti hairline `footer-line` di bawah masthead, sama seperti
   `/services` dan `/case-studies`. Ini keputusan sistem, bukan perubahan copy.

Empat section: hero, grid (dengan empty state tersembunyi), CTA band. Desktop
dulu; mobile hanya setelah desktop disetujui. Tidak ada pencarian, filter
departemen, breadcrumb, hitungan orang, logo mitra, testimoni, atau blok karier.

## Sebelum paste

1. Buka **project Stitch yang sama**. Jangan buat project baru.
2. **Duplikat screen `Quananta — Layanan (Desktop)`** yang sudah disetujui. Jangan
   menimpa sumbernya. Beri nama "Quananta — Tim (Desktop)".
   Alasannya: hero Layanan sudah persis masthead 7/5 yang dibutuhkan halaman ini
   (H1 kiri, subjudul kanan rata bawah, hairline). Yang diganti hanya isi di bawah
   hero.
3. Ganti hanya **AREA KONTEN** antara header dan footer. Header/footer identik
   dengan layar Layanan, termasuk state aktif nav.
4. Jangan unggah referensi visual baru. Jangan pakai template. Jangan minta
   "make it more attractive". Jangan minta Stitch membuat foto orang.
5. Jalankan **A** (desktop 1440). Berhenti. Kirim HTML + screenshot. Baru **B**
   (mobile 390) setelah A disetujui.

Tidak ada gambar yang perlu diunggah untuk layar ini. Plat monogram dibuat dari
warna dan huruf saja. Jangan mencari foto orang di Unsplash atau sumber mana pun.

---

## A — Desktop 1440

```text
Build the team page (/team) inside the existing approved chrome project. Keep the
approved header and footer exactly as they are — same markup, colors, fonts, nav
items, dropdowns, language switcher and "Hubungi Kami" CTA. The only allowed
change is the active nav state: "Tentang" is semibold with a 2px gold underline
offset 6px, and the "Tim" item inside its dropdown carries aria-current="page".
Every other nav item is inactive.

Start from the approved Services listing screen and replace only the content
area between the header and the footer. Keep its 7/5 masthead structure, then
replace the search bar and the service rows with the two sections below, and
close with the approved CTA band.

CONTEXT
Quananta is an Indonesian financial consulting firm: structured project
financing, bank relationship management, credit portfolio advisory. Audience:
CFOs, finance directors, corporate finance teams, partner banks. Tone:
authoritative, calm, editorial, understated. This is a directory of people, not
a recruiting page and not a sales page.

CRITICAL — NO PEOPLE PHOTOGRAPHY
The four team members have no portraits yet. Do not generate, invent, illustrate
or source any human face or silhouette. Each portrait slot is a typographic
monogram plate described below. This is the real shipped state, so it must look
intentional, calm and premium — not like a broken image.

VISUAL DIRECTION
Premium editorial corporate. Large calm typography, thin rules, generous white
space. No cards, no panels, no shadows, no rounded corners on blocks, no badges,
no pills, no chips, no icons except the text arrows specified. Do not copy any
specific brand.

DESIGN TOKENS — use exactly these values, no other colors:
ink #0F172A; ink-soft #1A2542; paper #FFFFFF; ivory #FAF8F3; ivory-deep #F3F0E8;
line #E4E1D8; line-strong #CFCBBD; muted #5B6472; gold #D4A843; gold-text #7A6608;
footer-text #E8E6DF; footer-muted #A3B0C2; dark-hairline #24324D.
Fonts: Merriweather (400, 700) for all headings and numerals; Figtree (400, 500,
600) for body, labels and UI. Border radius 2px on buttons and the dialog; 0 on
images, plates and section blocks; never above 4px. The only shadow allowed is
the approved dropdown shadow — the dialog and the grid have none. No gradient
anywhere.

PAGE RHYTHM — navy masthead · white grid · navy CTA band · navy footer. No
sidebar, no vertical rule. Do NOT add hairline dividers between sections;
separation comes from space. Container max-width 1280px, horizontal padding 48px.

TYPOGRAPHY
One H1 only. H1: Merriweather 400, 64px at 1440, line-height 1.08,
letter-spacing -0.02em. Subheadline: Figtree 400, 20px, line-height 1.45,
color footer-text, maximum 46 characters per line. Person name: Merriweather 400,
24px, line-height 1.3. Role: Figtree 400, 15px, line-height 1.5, color muted.
Body: Figtree 400, 17px, line-height 1.65. Labels and meta: Figtree 600, 12px,
uppercase, letter-spacing 0.16em. Never center-align the hero or the grid.

────────────────────────────────────────
SECTION 1 — data-section="page-hero"  (dark #0F172A)

Keep the approved Services masthead geometry: 88px top padding, 72px bottom
padding, 12-column grid, H1 in columns 1–7, subheadline in columns 9–12 aligned
to the bottom edge of the H1 block, 32px column gap.

- H1, exactly: "Tim Ahli Keuangan"
  Merriweather 400, 64px, line-height 1.08, letter-spacing -0.02em, color ivory.
  One line at 1440. No eyebrow, no gold bar, no count of people.
- Subheadline, exactly: "Profesional dengan pengalaman luas di industri
  perbankan dan keuangan."
  Figtree 400, 20px, line-height 1.45, color footer-text, max-width 46ch.
- A single 1px horizontal rule in footer-line #E8E6DF, inside the container,
  48px below the lowest text baseline. Nothing else in this section: no image,
  no button, no metrics, no logos.

────────────────────────────────────────
SECTION 2 — data-section="team-grid"  (paper #FFFFFF)

72px top padding, 112px bottom padding, full container width (1184px at 1440).
No section heading and no intro paragraph — the masthead already names the page,
so the grid starts directly with the first plate.

Grid: 4 columns at 1025px and wider, 32px column gap, 48px row gap. Each column
is 272px at 1440. Four members, one single row at 1440.

Each member is an editorial block, not a card: no box, no border around the
block, no background, no radius, no shadow, no padding frame, no hover lift.

PORTRAIT PLATE (no photo available — monogram):
- full column width, 4:5 aspect ratio (272×340 at 1440), 0 radius;
- background ivory-deep #F3F0E8 with a 1px border in line #E4E1D8;
- initials centered both horizontally and vertically: Merriweather 400, 48px,
  line-height 1, letter-spacing 0.04em, uppercase, color gold-text #7A6608;
- the plate is decorative: mark it aria-hidden="true" and give it no alt text.
  The accessible name of the person comes from the name heading below it.

24px below the plate, then the person's name as an h2:
Merriweather 400, 24px, line-height 1.3, color ink, maximum two lines.
6px below, then the role: Figtree 400, 15px, line-height 1.5, color muted.

20px below the role, an action row pushed to the bottom of the block with
margin-top:auto so every action sits on the same line even when roles wrap:
"Lihat profil →"
- a real button element, not a link: Figtree 500, 15px, line-height 1.4,
  color ink, underline 1px offset 4px, minimum height 44px;
- hover: color gold-text #7A6608, underline gold-text, the arrow glyph shifts
  2px to the right;
- focus-visible: 2px gold-text outline, 2px offset.
No second link in this specimen: none of the four demo records has a LinkedIn
URL, so do not add one and do not invent a URL. (When a member does have one, a
"LinkedIn ↗" text link appears at the right end of the same row in Figtree 400
14px muted, same 44px height and same focus ring. Do not render it here.)

The people, in this exact order (verbatim, including capitalization):

1. initials "AR" — Aulia Rahayu — Chief Financing Officer
2. initials "BS" — Budi Santoso — Managing Partner
3. initials "CD" — Citra Dewi — Senior Credit Analyst
4. initials "DL" — Dewi Lestari — Advisory Partner

────────────────────────────────────────
INLINE EMPTY STATE — inside team-grid, hidden by default

At the end of the grid, include a block with the `hidden` attribute: one line
"Belum ada konten." in Figtree 400 17px, color muted, left aligned. No
illustration, no icon, no card, no link. It is required when no member is
published; it must not show in the default screen.

────────────────────────────────────────
DIALOG PROFIL — closed state, markup required

Each member with a bio can open a profile dialog. The dialog is closed in this
screen, so design it in markup only; it is not part of the visible composition
and must not appear in the screenshot.

- native <dialog> element, centered, width min(560px, calc(100vw - 40px)),
  background paper #FFFFFF, 1px border in line-strong #CFCBBD, radius 2px,
  padding 40px, no shadow;
- backdrop: ink #0F172A at 60% opacity, no blur;
- close control: a 44×44 button at the top right, a 24px "×" glyph in muted,
  hover ink; aria-label "Tutup";
- title: the person's name as an h2, Merriweather 400, 32px, line-height 1.2,
  ink;
- 6px below, the role in Figtree 400 15px muted;
- a 1px hairline in line #E4E1D8, 24px below the role;
- 24px below the hairline, the bio in Figtree 400 17px, line-height 1.7, ink,
  max-width 48ch. Use these exact bios:
  Aulia Rahayu — "Spesialis pembiayaan proyek dan kemitraan bank, menangani
  transaksi infrastruktur dan energi terbarukan."
  Budi Santoso — "Memimpin praktik pembiayaan terstruktur dengan pengalaman
  lebih dari 20 tahun di perbankan korporasi dan pasar modal."
  Citra Dewi — "Menganalisis portofolio kredit dan merancang kebijakan risiko
  untuk lembaga keuangan dan korporasi."
  Dewi Lestari — "Mendampingi klien dalam restrukturisasi utang, tata kelola
  keuangan, dan perencanaan pertumbuhan."
- 24px below the bio, a "LinkedIn ↗" link in Figtree 600 15px ink, underline
  1px offset 4px, 44px minimum height — include it in the markup only if a URL
  exists; these demo records have none, so do not put a fake URL in the specimen.
- ESC closes, focus is trapped inside while open, focus returns to the trigger.
  aria-labelledby points at the name, aria-describedby at the bio.
- No avatar, no photo, no social row, no email button, no contact form inside.

────────────────────────────────────────
SECTION 3 — data-section="cta-band"  (dark #0F172A)

Reuse the approved CTA band exactly as it appears at the bottom of the approved
Service Detail screen — same markup, same type sizes, same button. Centered,
88px top and bottom padding, max-width 880px:
- H2 "Siap struktur pembiayaan proyek Anda?" Merriweather 400, 40px at 1440,
  line-height 1.15, ivory;
- 20px below, subheadline "Jadwalkan konsultasi gratis dengan tim ahli Quananta
  dan dapatkan skema pembiayaan yang sesuai untuk bisnis Anda." Figtree 400
  17px, line-height 1.7, footer-text, maximum 56 characters per line;
- 32px below, the approved gold button, 48px tall, 2px radius, label
  "Konsultasi Gratis", ink text on gold #D4A843;
- no third link, no form, no contact details, no logos.

────────────────────────────────────────
RULES
- Do not add sections, breadcrumbs, search, filters, department tabs, counts
  ("4 anggota"), stats, partner logos, testimonials, careers blocks, newsletter
  blocks, or a sidebar.
- Do not add any photograph, illustration, silhouette, avatar or generated face.
- Do not change any word of copy. Do not add punctuation or capitalize
  differently. Do not translate the roles.
- Do not use icons or SVG anywhere on this page except the text arrows already
  specified ("→", "↗", "×").
- All links must be real paths; no href="#".
- Focus-visible: 2px gold-text outline, 2px offset, on every interactive element,
  including the dialog close button.
```

---

## B — Mobile 390 (jalankan hanya setelah A disetujui)

```text
Using the approved team page, produce the same page at 390px width. Change
layout only — keep every color, font, rule, and every word of copy. Keep the
approved mobile header (64px, wordmark + menu button) and the approved mobile
footer (single column). Do not redesign the chrome.

STACKING RULES
- Page hero: 64px top padding / 48px bottom. H1 "Tim Ahli Keuangan" 36px,
  line-height 1.14, maximum two lines, no single-word last line. Subheadline
  17px, line-height 1.55, below the H1 with a 16px gap. The hairline stays,
  40px below the subheadline.
- Grid: one column, 48px top padding, 80px bottom, 48px row gap. Each portrait
  plate is full width at 4:5 (350×437 at 390), same ivory-deep fill, same 1px
  border, initials 48px. Name 22px, role 15px, action row 44px tall.
- Empty state stays hidden. Dialog stays closed and out of the screenshot.
- CTA band: 64px top and bottom padding, H2 30px, subheadline 17px, gold button
  48px tall and at least 44px in both dimensions.
- No horizontal scroll at 360 or 390. Every interactive element is at least
  44px tall.
- Do not hide, truncate or reorder any of the four members.
```

---

## Setelah generate

Kirim ke saya:

1. File HTML hasil ekspor.
2. Screenshot penuh 1440 (bukan hanya viewport pertama).
3. Catatan bila Stitch menolak, menghapus, atau menambah sesuatu.
4. Nomor screen yang dihasilkan — pastikan screen Home, chrome specimen, Layanan,
   Wawasan, dan Detail Artikel tidak berubah.

Saya simpan di `design/stitch/team/v1/`, nilai dengan `04-evaluation-rubric.md`,
dan balas maksimal 5 catatan.

## Checklist cepat sebelum kirim

- [ ] Hanya 3 section terlihat: `page-hero`, `team-grid`, `cta-band`. Empty state
      dan dialog ada di markup tetapi tidak terlihat.
- [ ] Satu H1 "Tim Ahli Keuangan"; subjudul persis seperti copy deck §10.
- [ ] Hero tanpa bar emas, tanpa hitungan orang, tanpa gambar.
- [ ] Grid 4 kolom, 4 anggota, urutan Aulia · Budi · Citra · Dewi.
- [ ] Plat monogram 4:5 ivory-deep, inisial AR/BS/CD/DL emas, bukan foto, bukan
      siluet, bukan wajah AI.
- [ ] Nama sebagai h2 24px, jabatan 15px muted, "Lihat profil →" 44px.
- [ ] Tidak ada LinkedIn di layar (data demo tidak punya URL), tidak ada `href="#"`.
- [ ] Tidak ada bingkai kartu, bayangan, sudut membulat, atau efek hover angkat.
- [ ] CTA band identik dengan band Detail Layanan.
- [ ] Nav: "Tentang" aktif; "Tim" di dropdown membawa `aria-current="page"`.