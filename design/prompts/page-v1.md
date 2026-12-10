# Prompt 11 — Halaman generik v1 (`/{slug}`)

**Status: turunan `legal-v1`, belum dijalankan.** Jalankan hanya bila sudah ada
halaman CMS non-legal yang perlu tampil (pengumuman, profil perusahaan, dsb).
Sampai itu ada, `legal-v1` sudah mengesahkan satu-satunya template `/{slug}`
yang dipakai situs ini — `/privacy` dan `/terms`.

Halaman generik adalah `legal-v1` tanpa tiga hal: baris "Terakhir diperbarui",
TOC wajib, dan blok kontak. Judul, ringkasan, dan badan dokumen memakai
struktur, tipografi, dan jarak yang sama. Karena itu layarnya **diduplikat dari
layar legal yang sudah disetujui**, bukan dibangun dari nol: satu putaran Stitch
yang mahal tidak perlu diulang untuk menghapus tiga elemen.

## Keputusan desain yang harus diikuti

1. **Header ringkas satu kolom**, sama dengan legal: H1, ringkasan, hairline.
   Tanpa tanggal, tanpa eyebrow, tanpa masthead 7/5.
2. **TOC hanya bila halaman punya tiga heading atau lebih.** Tanpa heading,
   badan tetap satu kolom baca selebar ±760 px (68ch) dan rata kiri — bukan
   melebar ke 1184 px.
3. **Tanpa CTA band, tanpa gambar dekoratif, tanpa breadcrumb.** Halaman berakhir
   setelah blok terakhir yang dibuat editor.
4. **Copy contoh adalah milik editor.** Judul dan ringkasan pada prompt di bawah
   adalah isi CMS contoh; saat port, keduanya datang dari `pages.title` dan
   `pages.excerpt`, jadi tidak ada teks karangan yang ikut terkirim.

## Sebelum paste

1. Buka **project Stitch yang sama**.
2. **Duplikat screen `Quananta — Legal (Desktop)`** yang sudah disetujui, lalu
   ganti nama menjadi "Quananta — Halaman (Desktop)". Jangan menimpa sumbernya.
3. Hapus baris "Terakhir diperbarui", hapus band kontak ivory, dan ganti delapan
   bagian legal dengan dua bagian contoh. TOC juga dihapus: dua bagian tidak
   memenuhi ambang tiga heading, dan layar ini menguji tampilan tanpa TOC.
4. Header dan footer identik dengan layar legal, tanpa nav item aktif.
5. Jalankan **A** (desktop 1440), lalu **B** (mobile 390) setelah A disetujui.

Tidak ada aset yang perlu diunggah.

---

## A — Desktop 1440

```text
Duplicate the approved legal screen (Quananta — Legal, Desktop) and turn it into
the generic CMS page template. Keep the approved header, footer, container,
hairline system and type scale. Remove three things from the content area: the
"Terakhir diperbarui" line, the table of contents, and the ivory contact band.
Replace the eight legal sections with the two sections below. Do not rebuild the
page from scratch and do not restyle the header.

CONTEXT
Quananta is an Indonesian financial consulting firm. This template renders any
page an editor creates in the CMS. The reader arrived from a footer link or a
search result and wants to read one short document. Tone: authoritative, calm,
editorial.

CRITICAL — COPY IS FIXED
Use the copy below exactly, character for character, including Indonesian
spelling and punctuation. Do not rewrite, translate, shorten or add sentences. Do
not invent a date, a breadcrumb, a "back" link, share buttons, reading time,
author line, tags, or related links. Do not add a table of contents: with two
sections this page has none. The page has exactly: one H1, one summary
paragraph, and two numbered sections with one paragraph each.

VISUAL DIRECTION
Same as the approved legal screen: premium editorial corporate, thin rules,
generous white space, no cards, no panels, no callouts, no shadows, no rounded
corners, no badges, no icons, no gradients.

DESIGN TOKENS — unchanged from the approved screen:
ink #0F172A; ink-soft #1A2542; paper #FFFFFF; ivory #FAF8F3; ivory-deep #F3F0E8;
line #E4E1D8; line-strong #CFCBBD; muted #5B6472; gold #D4A843; gold-text #7A6608;
footer-text #E8E6DF; footer-muted #A3B0C2. Merriweather for headings, Figtree for
body and UI. Border radius 0, no shadow, no gradient.

────────────────────────────────────────
SECTION 1 — data-section="page-hero"  (dark #0F172A)

Keep the approved legal header geometry: 88px top padding, 72px bottom padding,
one column starting at column 1. The date line is gone, so the summary sits 24px
below the H1 instead of 36px.

- H1, exactly: "Panduan Perusahaan"
  Merriweather 400, 64px, line-height 1.08, letter-spacing -0.02em, color ivory.
  One line at 1440.
- Summary, exactly: "Halaman contoh untuk template CMS: dua bagian, tanpa daftar
  isi, tanpa tanggal."
  Figtree 400, 20px, line-height 1.55, color footer-text, max-width 60ch.
- A single 1px horizontal rule in footer-text #E8E6DF inside the container, 48px
  below the summary. Nothing else in this section.

────────────────────────────────────────
SECTION 2 — data-section="page-body"  (paper #FFFFFF)

88px top padding, 112px bottom padding. **No table of contents.** The body is a
single column starting at column 1, width 760px (columns 1–8 of the 12-column
grid), with columns 9–12 empty. Do not stretch the text to the container.

- Two sections in this order, each starting with a 1px top hairline in line
  #E4E1D8 and 40px padding above its number; 48px between sections:
  01  Ruang Lingkup
  02  Hubungi Kami
  Number: Figtree 600, 12px, uppercase, letter-spacing 0.16em,
  color gold-text. Heading: Merriweather 400, 26px, line-height 1.25, color ink,
  8px below the number.
- Body paragraph, exactly: "[ISI OLEH PENASIHAT HUKUM]"
  Figtree 400, 17px, line-height 1.75, color ink, max-width 68ch, 20px below the
  heading. Not italic, not muted, not boxed.
- The last section ends the page. No closing rule, no CTA, no "back to top".
```

---

## B — Mobile 390

```text
Now produce the mobile version of this generic CMS page at 390px width.
Duplicate the desktop screen you just approved; do not overwrite it. Keep the
approved mobile header and footer exactly as they are.

COPY — do not change a single character: same H1, same summary, same two section
titles, same placeholder string in both bodies.

LAYOUT
- Horizontal padding 20px. Hero: 64px top, 40px bottom. H1 Merriweather 400,
  36px, line-height 1.14, color ivory. Summary 17px, line-height 1.55, color
  footer-text, 16px below the H1. Hairline 32px below the summary.
- Body: 48px top, 72px bottom. No table of contents at any width.
- Sections: 40px between them, 1px top hairline each. Number 12px uppercase
  gold-text; heading 22px Merriweather, line-height 1.3, 8px below; placeholder
  paragraph 17px, line-height 1.75, 16px below the heading, full width.
- No horizontal scroll at 360 or 390. No CTA band, no sticky bar.
```

---

## Setelah generate

1. Simpan HTML ke `design/stitch/page/v1/desktop.html` dan `mobile.html`.
2. Screenshot penuh 1440 dan 390.
3. Ukur: tidak ada date line, tidak ada TOC, body 760 px di desktop dan penuh di
   mobile, dua section dengan hairline, tanpa overflow di 360.
4. Skor dengan rubrik 7 dimensi; ambang 4,5; maksimal 3 putaran.
5. Jangan port sebelum skor ≥4,5.

## Checklist cepat sebelum kirim

- [ ] Tidak ada baris tanggal, TOC, dan band kontak.
- [ ] Body satu kolom 760 px di desktop, bukan selebar container.
- [ ] Dua section bernomor dengan placeholder persis, tampil sebagai paragraf.
- [ ] Header dan footer identik dengan layar legal yang disetujui.
- [ ] Tanpa CTA band dan tanpa overflow di 390/360.

## Kontrak port (mengikat implementasi)

- **Satu view untuk semua `/{slug}`.** `public/page.blade.php` menangani halaman
  legal dan generik; tidak ada cabang view. Perbedaan hanya data: tanggal
  (`updated_at`) ditampilkan bila halaman memilikinya sebagai dokumen legal,
  TOC muncul bila ada ≥3 blok `heading`, dan band kontak muncul pada halaman
  legal.
- **Penanda varian tidak dikarang dari slug.** Port memakai daftar slug legal
  (`privacy`, `terms`) di satu konstanta; bila kelak ada halaman legal lain,
  daftar itu yang diperbarui, bukan template baru.
- **Body dari blok.** H1 dari `pages.title`, ringkasan dari `pages.excerpt`,
  bagian dari pasangan blok `heading` + `text` yang dirender `BlockRenderer`.
  Dengan begitu template ini otomatis mengikuti jumlah bagian yang dibuat editor.
- **CMS.** Judul, ringkasan, meta, dan blok dapat disunting dari menu
  **Halaman**; tidak ada field baru.
- **Aksesibilitas dan perf** sama dengan `legal-v1`: satu H1, heading berurutan,
  fokus terlihat, kontras lulus axe, budget default tanpa override.