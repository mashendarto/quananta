# Prompt 09 — Kontak v1 (`/contact`)

**Status: diport** (A 4,65 · B 4,75) — skor di
`design/stitch/contact/v1/score-a.md` dan `score-b.md`. Blok C tidak dijalankan
karena state sudah ada di HTML A dan sudah diuji.

Halaman ini adalah satu-satunya halaman publik yang punya formulir. Struktur,
urutan field, nama field, dan perilaku form tidak boleh berubah. Stitch hanya
bebas pada tampilan: tipografi, garis, jarak, dan susunan dua kolom.

## Keputusan desain yang harus diikuti

1. **Hero memakai masthead 7/5 yang sama dengan Tim, Layanan, dan Tentang.**
   Inventory §12 menulis subjudul "terpusat" karena itu warisan layout lama.
   Semua `page-hero` yang sudah disetujui rata kiri dengan H1 di kolom 1–7 dan
   subjudul di kolom 9–12. Halaman Kontak tidak boleh menjadi satu-satunya hero
   tengah. Copy tidak berubah.
2. **Formulir tetap delapan kontrol yang sama.** Nama*, Email*, Telepon
   (opsional), Perusahaan (opsional), Layanan yang Diminati (select, opsional),
   Pesan*, Turnstile (kondisional, tidak terlihat di mock), tombol "Kirim
   Pesan". Tidak ada field baru, tidak ada field yang dihapus, tidak ada
   penggabungan.
3. **Consent checkbox ditunda.** Inventory menandainya "baru", tetapi teks
   persetujuannya bergantung pada halaman Kebijakan Privasi yang belum ada.
   Menambah checkbox sekarang berarti mengarang teks legal. Formulir v1
   merancang state yang sudah ada; consent masuk bersama halaman Legal.
4. **Tidak ada kartu, panel, atau kotak untuk field.** Input memakai garis bawah
   1 px, label kapital kecil di atasnya. Satu-satunya kotak adalah textarea
   pesan (area menulis 5 baris) dan frame peta, karena keduanya butuh batas
   yang jelas. Tanpa radius, tanpa shadow.
5. **Info kontak menjadi rail kanan, bukan kartu ikon.** Empat baris
   definisi (Alamat, Email, Telepon, Jam Kerja) dengan hairline, lalu peta 4:3
   di bawahnya. Kotak ikon bulat lama dihapus.
6. **Tanpa CTA band.** Halaman ini sendiri adalah ajakan; menutupnya dengan
   band "Siap menyusun..." akan mengulang pesan dan menambah copy baru.
7. **State adalah bagian dari desain.** Ringkasan error, error per field, toast
   sukses, dan state mengirim harus terlihat disetujui sebelum port. Karena
   satu layar hanya menampilkan satu state, state digenerate di blok C setelah
   desktop dan mobile disetujui.

## Sebelum paste

1. Buka **project Stitch yang sama**. Jangan buat project baru.
2. **Duplikat screen `Quananta — Tentang (Desktop)`** (atau Tim) yang sudah
   disetujui. Jangan menimpa sumbernya. Beri nama "Quananta — Kontak (Desktop)".
   Alasannya: layar Tentang sudah membawa masthead 7/5, hairline, dan tipografi
   yang dipakai ulang di sini.
3. Ganti hanya **AREA KONTEN** antara header dan footer. Header/footer identik
   dengan layar Tentang.
4. Jangan unggah referensi visual baru. Jangan pakai template. Jangan minta
   "make it more attractive".
5. Jalankan **A** (desktop 1440). Berhenti. Kirim HTML + screenshot. Baru **B**
   (mobile 390) setelah A disetujui, lalu **C** (state) setelah B disetujui.

Tidak ada gambar yang perlu diunggah. Peta memakai iframe OpenStreetMap yang
sudah dipakai halaman ini; tidak ada foto, ilustrasi, atau ikon dekoratif.

---

## A — Desktop 1440

```text
Build the contact page (/contact) inside the existing approved chrome project.
Keep the approved header and footer exactly as they are — same markup, colors,
fonts, nav items, dropdowns, language switcher and "Hubungi Kami" CTA. On this
page no nav link is active: "Beranda", "Layanan", "Studi Kasus", "Wawasan" and
"Tentang" are all inactive, and the "Hubungi Kami" CTA keeps its approved ink
style while carrying aria-current="page". Do not add a "Kontak" item to the nav.

Start from the approved About screen and replace only the content area between
the header and the footer. Keep its 7/5 masthead geometry and its typography
scale, then build the two content sections below in order. Do not add a closing
CTA band: this page is the call to action.

CONTEXT
Quananta is an Indonesian financial consulting firm: structured project
financing, bank relationship management, credit portfolio advisory. Audience:
CFOs, finance directors, corporate finance teams, partner banks. Tone:
authoritative, calm, editorial, understated. This page lets a prospective client
start a conversation; it is a working form, not a landing page.

CRITICAL — COPY AND FIELDS ARE FIXED
Use the copy below exactly, character for character, including Indonesian
spelling and punctuation. Do not rewrite, translate, shorten or add sentences.
Do not add headings, helper text, placeholders, badges, privacy notes, response
time promises, or success microcopy that is not listed here. The form has
exactly these controls in this order: Nama (required), Email (required), No.
Telepon (Opsional), Perusahaan (Opsional), Layanan yang Diminati (select,
optional), Pesan (required, textarea), submit button "Kirim Pesan". Turnstile
is conditional and invisible in the mock — reserve no visible space for it.
Do not add a consent checkbox.

VISUAL DIRECTION
Premium editorial corporate. Large calm typography, thin rules, generous white
space. No cards, no panels, no shadows, no rounded corners on blocks, no
badges, no pills, no chips, no decorative icons. Form fields are ruled lines,
not boxes. Do not copy any specific brand.

DESIGN TOKENS — use exactly these values, no other colors:
ink #0F172A; ink-soft #1A2542; paper #FFFFFF; ivory #FAF8F3; ivory-deep #F3F0E8;
line #E4E1D8; line-strong #CFCBBD; muted #5B6472; gold #D4A843; gold-text #7A6608;
footer-text #E8E6DF; footer-muted #A3B0C2; dark-hairline #24324D; error #9B2C2C;
error-wash #FCF6F5; error-line #E7C9C4.
Fonts: Merriweather (400, 700) for headings; Figtree (400, 500, 600) for body,
labels, fields and UI. Border radius 2px on the button only; 0 on fields,
textarea and map; never above 4px. No shadow anywhere on this page except the
approved header dropdown. No gradient anywhere.

PAGE RHYTHM — navy hero · white form · navy footer. Container max-width 1280px,
horizontal padding 48px, single 12-column grid with a 32px gutter.

TYPOGRAPHY
One H1 only. H1: Merriweather 400, 64px, line-height 1.08, letter-spacing -0.02em.
Hero subheadline: Figtree 400, 20px, line-height 1.45, color footer-text, max 46
characters per line. Field label: Figtree 600, 12px, uppercase, letter-spacing
0.16em, color muted. Field value and body: Figtree 400, 17px, line-height 1.5,
color ink. Info label: Figtree 600, 12px, uppercase, letter-spacing 0.16em,
color muted. Info value: Figtree 400, 17px, line-height 1.6, color ink.
Button: Figtree 600, 15px, line-height 1, no letter-spacing. Never center-align
anything except the closing footer.

────────────────────────────────────────
SECTION 1 — data-section="page-hero"  (dark #0F172A)

Keep the approved masthead geometry: 88px top padding, 72px bottom padding,
12-column grid, H1 in columns 1–7, subheadline in columns 9–12 aligned to the
bottom edge of the H1 block, 32px gutter.

- H1, exactly: "Kontak Kami"
  Merriweather 400, 64px, line-height 1.08, letter-spacing -0.02em, color ivory.
  One line at 1440. No eyebrow, no gold bar, no contact icons.
- Subheadline, exactly: "Hubungi kami untuk konsultasi gratis atau pertanyaan
  lebih lanjut."
  Figtree 400, 20px, line-height 1.45, color footer-text, max-width 46ch.
- A single 1px horizontal rule in footer-text #E8E6DF inside the container, 48px
  below the lowest text baseline. Nothing else in this section.

────────────────────────────────────────
SECTION 2 — data-section="contact-form"  (paper #FFFFFF)

88px top padding, 112px bottom padding. 12-column grid with a 32px gutter:
the form occupies columns 1–7 (677px on the 1184px content row), the contact
rail occupies columns 9–12 (373px). Column 8 stays empty, so the visible gap
between the form and the rail is one column plus two gutters (134px); that is
deliberate breathing room, not a missing element. Both start at the same top
edge. Vertical gap between form rows: 32px; between the two fields of a pair:
32px.

FORM — 7/12 column, no panel, no background, no border around the form:
- Row 1: Nama, one field, full form width.
  Label "Nama" above the field, 8px gap. Required marker: a 13px asterisk in
  ink immediately after the label text, plus visually hidden text for screen
  readers. Input: no visible box; height 48px; padding 12px 0; background
  transparent; 1px bottom border in line-strong #CFCBBD; value Figtree 400 17px
  color ink; caret color ink.
- Row 2: two fields side by side, equal width, 32px column gap:
  left "Email" (required), right "No. Telepon (Opsional)".
- Row 3: two fields side by side, equal width, 32px column gap:
  left "Perusahaan (Opsional)", right "Layanan yang Diminati".
  The select shows the placeholder option "Pilih layanan (Opsional)" in muted
  #5B6472, a 1px bottom border like the inputs, no box, and a small 12px
  chevron in ink at the right edge. Native arrow hidden.
- Row 4: Pesan (required), textarea, 5 rows, min-height 160px. This field is the
  only bordered one: 1px border in line-strong #CFCBBD, no radius, background
  paper, 16px padding, value Figtree 400 17px color ink, resize vertical.
  Placeholder, exactly: "Tuliskan detail kebutuhan atau pertanyaan Anda..."
  in muted #5B6472.
- Row 5: submit button, left-aligned, not full width at 1440. Label exactly
  "Kirim Pesan". Height 48px, padding 0 28px, radius 2px, background ink
  #0F172A, text ivory #FAF8F3, Figtree 600 15px. Hover: background ink-soft
  #1A2542.
- Focus state for every field: the 1px bottom rule becomes 2px gold-text
  #7A6608 without moving the layout (draw it as an inset bottom shadow), and a
  2px gold-text outline sits 2px outside the field. Textarea focus uses a 2px
  gold-text border plus the same outline. Never remove the visible indicator.
- No icons inside fields. No floating labels. No character counter.

RIGHT RAIL — the contact rail is one column, no card, no background:
- 1px top rule in line-strong, full rail width.
- Four definition rows, 20px vertical padding each, separated by 1px rules in
  line #E4E1D8. Each row: label in 12px uppercase muted above, value 17px ink
  below with 6px gap.
  1. "Alamat" / "Jakarta, Indonesia"
  2. "Email" / "info@quananta.com" — the value is a link, ink, 1px bottom rule
     in line-strong; hover: gold-text. No envelope icon.
  3. "No. Telepon" / "+62 21 1234 5678" — link, same treatment. No phone icon.
  4. "Jam Kerja" / "Senin – Jumat, 09:00 – 17:00 WIB"
- 40px below the last row, the map: a 4:3 frame (about 373×280) with a 1px
  border in line-strong, no radius, no shadow, no overlay, no pin graphic on
  top. Inside, an OpenStreetMap embed iframe with this exact source:
  https://www.openstreetmap.org/export/embed.html?bbox=106.815,-6.225,106.835,-6.205&layer=mapnik
  Apply filter: grayscale(1) contrast(1.03) opacity(0.92) to the iframe so the
  map reads as a document, not as a colored widget. The frame has an accessible
  title "Lokasi Kami"; no visible caption above it, no "Buka di peta" link.
- Nothing else in the rail. No office hours note, no social links, no WhatsApp.

────────────────────────────────────────
FORM STATES — build the markup, keep it hidden in the default state

These states are not visible in the default screen but must exist in the HTML
with the following design, because the next round will show them:
- Error summary at the top of the form: 1px border in error-line #E7C9C4,
  2px left border in error #9B2C2C, background error-wash #FCF6F5, 20px padding,
  no radius. Heading "Formulir belum bisa dikirim. Periksa isian berikut:"
  in Figtree 600 14px error, followed by a list of messages in Figtree 400 15px
  error with 6px row gap.
- Field error: the field's bottom rule becomes 2px error #9B2C2C and the field
  value color stays ink; 6px below the field a message in Figtree 400 14px
  error. The label does not turn red.
- Success toast: fixed to the bottom-right, 24px from the viewport edges,
  360px wide, background ink #0F172A, 2px top border in gold #D4A843, 20px
  padding, radius 2px, no shadow. Message "Terima kasih! Pesan Anda telah
  dikirim." in Figtree 400 15px line-height 1.5 color ivory, with a close
  button 24×24 at the top-right: a 1px × and no circle, color footer-muted,
  hover ivory. It sits above all content.
- Submitting state: the button keeps its size, background ink at 70% opacity,
  shows "Mengirim..." instead of "Kirim Pesan", a 16px rotating hairline ring
  in ivory on the left with 10px gap, cursor wait, and the fields are not
  disabled-looking.

RESPONSIVE RULES FOR THIS BLOCK
At 1440 the layout is exactly as described. The content area must not exceed
1280px. The form column never grows wider than 677px and the rail never wider
than 373px. At narrower widths the rail moves below the form; that is block B,
not this screen.

DO NOT
Do not add a contact form heading, eyebrow, step indicator, or "required fields"
note. Do not add icons, avatars, illustrations, maps pins, social links, or a
closing CTA band. Do not turn fields into boxes, floating labels, or filled
gray inputs. Do not round any corner above 2px. Do not center the form.
Do not change any Indonesian word, and do not translate the page to English.
```

---

## B — Mobile 390 (jalankan hanya setelah A disetujui)

```text
Now adapt the approved contact screen to a 390px-wide phone. Keep the same
header (with its mobile menu button and closed dropdowns) and the same footer,
stacked exactly as the approved mobile screens. Keep every string, field and
state from the desktop screen. Do not add or remove anything.

PAGE-HERO
32px top padding, 40px bottom padding, 20px side padding. H1 "Kontak Kami"
Merriweather 400 36px, line-height 1.14. Subheadline "Hubungi kami untuk
konsultasi gratis atau pertanyaan lebih lanjut." Figtree 400 17px, line-height
1.55, footer-text, 20px below the H1. A 1px rule 32px below the subheadline.

FORM
40px top padding. Single column, 20px side padding, 32px between rows.
- All field pairs stack: Nama, Email, No. Telepon (Opsional), Perusahaan
  (Opsional), Layanan yang Diminati, Pesan — one per row, full width.
- Labels 12px uppercase muted; values 17px; inputs 48px tall with the same
  1px bottom rule; textarea min-height 160px with the same 1px border.
- Submit button becomes full width (100%), height 52px, radius 2px, label
  "Kirim Pesan" 15px semibold ivory on ink. 8px below the textarea.
- No horizontal scrolling. Touch targets at least 44px tall.

CONTACT RAIL
64px below the button. The 1px top rule, four definition rows with 20px
vertical padding, labels 12px uppercase muted, values 17px ink. Email and phone
are links with the same 1px underline.
Map: full width, 4:3, 1px border line-strong, grayscale filter, 32px below the
last row. No rounded corners.

STATES
The success toast spans the phone with 16px margins from the left, right and
bottom, width auto, same ink panel and gold top rule. The error summary keeps
its 2px left border, 16px padding, and full width. Field errors sit 6px below
their field at 14px.

Nothing is centered except the footer. No nav item is active; the "Hubungi
Kami" CTA keeps its approved ink style and aria-current="page".
```

---

## C — State 1440 (jalankan hanya setelah B disetujui)

```text
Return to the approved desktop contact screen. Do not change the default state
or any copy. Produce one additional frame, same width, showing the form after a
failed submit, and a second small frame showing the success toast. Keep the
header, footer, hero and contact rail identical.

FRAME 1 — ERROR STATE (1440)
- Error summary at the top of the form, above the Nama field, with 24px below
  it before the first field: 1px border error-line #E7C9C4, 2px left border
  error #9B2C2C, background error-wash #FCF6F5, 20px padding, no radius.
  Heading: "Formulir belum bisa dikirim. Periksa isian berikut:" Figtree 600
  14px error. List with 6px row gap, Figtree 400 15px error, disc markers:
  "Nama wajib diisi." and "Format email tidak valid."
- Nama field: empty, bottom rule 2px error #9B2C2C, message "Nama wajib diisi."
  6px below in Figtree 400 14px error. Label stays muted, not red.
- Email field: contains "budi@" in ink, bottom rule 2px error, message "Format
  email tidak valid." 6px below.
- All other fields keep their default state. The submit button stays default.
- The error summary uses role="alert" in the markup.

FRAME 2 — SUCCESS TOAST (1440)
- The default form, filled: Nama "Budi Santoso", Email "budi@perusahaan.co.id",
  No. Telepon "+62 812 3456 7890", Perusahaan "PT Contoh Nusantara", Layanan
  "Structured Project Financing", Pesan two short lines of Indonesian text.
- Toast fixed bottom-right, 24px from the edges, 360px wide, ink background,
  2px gold top border, 20px padding, radius 2px, no shadow. Message "Terima
  kasih! Pesan Anda telah dikirim." 15px ivory, close × at top-right in
  footer-muted. The toast overlaps the page content, not a layout block.
- The form below is still visible and unchanged.

Do not add a spinner to the toast. Do not auto-focus anything. Do not show both
frames inside one page; they are two separate artboards.
```

---

## Setelah generate

1. Simpan HTML ke `design/stitch/contact/v1/desktop.html` (A) dan
   `mobile.html` (B). Jangan menaruhnya di folder layar lain.
2. Screenshot penuh 1440 (A) dan 390 (B).
3. Jalankan pengukuran sebelum menilai. Yang diperiksa: lebar form 677 dan rail
   373 di 1440, posisi H1 dan subjudul, tinggi field 48, jarak antar baris 32,
   border 1 px, radius tombol 2, dan tidak ada overflow horizontal di 390.
4. Skor dengan rubrik 7 dimensi yang sama. Ambang minimum 4,5. Di bawah itu,
   revisi maksimal 3 putaran dan maksimal 5 catatan per putaran.
5. Jangan port sebelum skor ≥4,5. State error, sukses, dan mengirim sudah diuji
   dari HTML A; blok C hanya perlu bila B mengubah markup form.

## Checklist cepat sebelum kirim

- [ ] H1 persis "Kontak Kami", subjudul persis seperti prompt, hero 7/5.
- [ ] Tidak ada nav item aktif; CTA "Hubungi Kami" tetap ink.
- [ ] Delapan kontrol dan urutannya persis; tidak ada field atau checkbox baru.
- [ ] Label field kapital 12 px, input garis bawah 1 px, tinggi 48 px.
- [ ] Textarea satu-satunya field berbingkai; peta satu-satunya elemen berbingkai.
- [ ] Info kontak empat baris, tanpa kotak ikon.
- [ ] Peta 4:3, grayscale, iframe OSM dengan bbox yang sama.
- [ ] Tombol "Kirim Pesan" ink 48 px, radius 2 px, rata kiri di desktop.
- [ ] Tidak ada CTA band penutup dan tidak ada copy tambahan.
- [ ] State error, sukses, dan mengirim ada di markup A, bukan frame terpisah.

## Kontrak port (mengikat implementasi)

- **Struktur Blade.** Dua section halaman: `page-hero` dan `contact-form`.
  Rail info membawa `data-section="contact-info"` dan frame peta membawa
  `data-section="map"` di dalam section form, supaya inventory §12 tetap
  terpetakan tanpa memecah grid menjadi dua baris.
- **Masthead** memakai kelas yang sama dengan `about.blade.php` dan
  `team.blade.php`: H1 36/40/48/56/64, subjudul 20 px rata bawah, hairline
  `footer-line` 48 px di bawah blok. H1 dari `pages.title` bila ada, fallback
  `site.contact.title`.
- **Form 7 kolom / rail 4 kolom dengan kolom 8 kosong** di ≥1025: form 677 px,
  rail 373 px, jarak visual 134 px. Di ≤1024 keduanya ditumpuk; form selebar
  kontainer, rail `max-width: 560px`, peta `max-width: 560px` dengan rasio 4:3.
  Tanpa aturan ini rail dan peta menjadi 976 px di tablet — sudah diuji dan
  terlalu lebar.
- **Form tidak berubah perilaku.** Action tetap `localized_route('contact.store')`,
  `@csrf`, honeypot `website`, validasi server tetap, Turnstile kondisional,
  error summary memakai `role="alert"`, toast sukses memakai `role="status"`.
  Tambahan satu-satunya: state mengirim (Alpine `x-data`, disable tombol,
  teks "Mengirim...") yang sudah diminta inventory. Nama field mock
  (`nama`, `telepon`, `perusahaan`, `layanan`, `pesan`) dipetakan ke nama
  Laravel (`name`, `phone`, `company`, `service_interest`, `message`).
- **Tanpa checkbox consent** sampai halaman Kebijakan Privasi berisi teks nyata;
  dicatat sebagai pekerjaan terbuka, bukan lupa.
- **CMS.** Seluruh teks halaman harus bisa diedit dari dashboard. H1 dan meta
  lewat `pages` (seed baru untuk slug `contact`); subjudul hero, alamat, email,
  telepon, jam kerja, dan judul peta lewat layar admin **Kontak**
  (`/admin/contact-settings`, pola `AboutSettings`, JSON `{id, en}` di tabel
  `settings`, simpan → `ContentCache::bump()`). Email dan telepon dipakai juga
  oleh JSON-LD `ContactPage`, jadi controller harus membaca nilai yang sama.
  Bbox peta tetap di kode (teknis, bukan konten).
- **Perf.** Halaman ini tidak menambah gambar; peta adalah iframe OSM. Budget
  default tetap: perf 95, LCP 2500 ms, 250 kB. `loading="lazy"` saja tidak cukup —
  Chrome memuat frame sebelum terlihat dan embed membawa ±350 kB Leaflet + tile —
  jadi port memasang iframe saat frame masuk 300 px dari viewport (atau langsung
  bila sudah terlihat di layar lebar), dengan `<noscript>` sebagai fallback.
  Tidak ada override byte: `/contact` 99 / LCP 1.968 ms / CLS 0 pada budget
  default, dan audit bf-cache Lighthouse lolos.
- **Aksesibilitas.** Semua field punya `<label for>`, wajib ditandai
  `required` + teks sr-only, error memakai `aria-invalid` dan `aria-describedby`.
  Fokus terlihat di semua kontrol, termasuk select dan textarea; iframe peta
  juga butuh outline 2 px `gold-text` offset 2 px karena ia bisa difokuskan.
  Peta punya `title`. Tab walk dan axe harus 0 di 1440–360.
- **Dark mode.** Di port, paper→night, line→footer-line, ink→slate-100,
  muted→footer-muted, dan error memakai versi kontras yang tetap lolos axe.
  Layar Stitch tetap versi terang.