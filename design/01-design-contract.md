# 01 — Design Contract

Dokumen ini adalah **kontrak**. Isinya ditempel ke setiap prompt Stitch dan
dipakai sebagai dasar porting ke Blade. Bila hasil Stitch melanggar bagian
"DIKUNCI" atau "DILARANG", hasilnya ditolak tanpa diskusi visual.

Arah: **Premium Editorial** — kredibilitas korporasi (McKinsey/Goldman) +
tipografi editorial (FT/Monocle). Bukan meniru tampilan mereka.

---

## 1. Token brand

### Warna

| Token | Nilai | Pemakaian |
|---|---|---|
| `--color-ink` (primary) | `#0F172A` | teks utama, latar hero/CTA/footer, tombol primer |
| `--color-ink-soft` | `#1A2542` | hover tombol primer, surface gelap sekunder |
| `--color-paper` | `#FFFFFF` | latar section terang |
| `--color-ivory` | `#FAF8F3` | latar section alternatif, header, kartu |
| `--color-ivory-deep` | `#F3F0E8` | blok statistik, sidebar, band |
| `--color-line` | `#E4E1D8` | hairline, border 1 px |
| `--color-line-strong` | `#CFCBBD` | border input, pemisah tegas |
| `--color-muted` | `#5B6472` | teks sekunder di latar terang (≥4.5:1) |
| `--color-gold` (accent) | `#D4A843` | garis, nomor, aksen, isi tombol |
| `--color-gold-text` | `#7A6608` | **hanya** teks emas di latar terang (5.4:1) |
| `--color-emerald` | `#047857` | teks sukses, ikon sukses |
| `--color-emerald-fill` | `#059669` | isi badge sukses (teks putih 3.9:1 → hanya untuk teks besar/ikon) |
| `--color-danger` | `#B91C1C` | error |
| `--color-danger-bg` | `#FEF2F2` | latar error ringan |

Aturan kontras:

- Emas `#D4A843` **tidak boleh** jadi warna teks di latar terang (≈1.9:1).
  Untuk teks gunakan `--color-gold-text`.
- Teks putih di atas emas **dilarang** (≈2.2:1). Tombol emas selalu memakai teks navy.
- Emerald hanya untuk status sukses/validasi. **Bukan** warna dekoratif.

### Tipografi

| Token | Nilai |
|---|---|
| `--font-heading` | `'Merriweather', Georgia, serif` (weight 400, 700) |
| `--font-body` | `'Figtree', ui-sans-serif, system-ui, sans-serif` (400, 500, 600, 700) |

Font di-self-host. Untuk **mockup Stitch**, Merriweather dan Figtree boleh dimuat
dari Google Fonts CDN sebagai preview; keluarga font lain tetap dilarang. Saat
porting, CDN dibuang dan diganti file self-host. Bila Stitch butuh fallback,
gunakan stack di atas.

### Bentuk & gerak

| Token | Nilai |
|---|---|
| Radius kecil | `2px` (tombol, input, chip, kartu) |
| Radius sedang | `4px` (dialog, panel) |
| Radius besar | `0` — tidak ada `rounded-xl/2xl/3xl` |
| Border | `1px solid var(--color-line)` |
| Shadow | hanya untuk elemen mengambang: `0 12px 32px rgba(15,23,42,.10)` |
| Durasi | micro `150ms`, macro `250ms`, page `350ms` |
| Ease | `cubic-bezier(.4,0,.2,1)` |

---

## 2. Skala tipografi

Nilai desktop; mobile memakai `clamp()`.

| Peran | Font | Ukuran | Line-height | Tracking | Weight |
|---|---|---|---|---|---|
| Display (hero H1) | Merriweather | `clamp(2.5rem, 5vw, 4.5rem)` | 1.05 | -0.02em | 400 |
| H1 halaman | Merriweather | `clamp(2.25rem, 4vw, 3.5rem)` | 1.08 | -0.015em | 400 |
| H2 section | Merriweather | `clamp(1.75rem, 2.4vw, 2.5rem)` | 1.15 | -0.01em | 400 |
| H3 kartu | Merriweather | `1.25rem – 1.375rem` | 1.35 | 0 | 400 |
| Eyebrow | Figtree | `0.75rem` | 1.4 | 0.16em, uppercase | 600 |
| Lede / intro | Figtree | `1.125rem – 1.25rem` | 1.6 | 0 | 400 |
| Body | Figtree | `1.0625rem` (17px) | 1.7 | 0 | 400 |
| Body artikel | Figtree | `1.125rem` (18px) | 1.75 | 0 | 400 |
| Meta / small | Figtree | `0.8125rem – 0.875rem` | 1.5 | 0.01em | 500 |
| Statistik | Merriweather | `clamp(2.5rem, 4vw, 4rem)` | 1 | -0.02em | 400 |
| Label tombol | Figtree | `0.9375rem` | 1 | 0.01em | 600 |
| Nav | Figtree | `0.9375rem` | 1 | 0.01em | 500 |

Aturan:

- **Satu H1 per halaman.** H2 per section, H3 untuk item. Tidak boleh melompat.
- Bold (700) hanya untuk penekanan satu frasa di display, bukan seluruh heading.
- Italic Merriweather dipakai sebagai aksen editorial (maks. 1–2 kali per halaman).
- Body maksimal `68ch`; body artikel `72ch`.
- Angka statistik memakai `font-variant-numeric: tabular-nums`.

---

## 3. Layout, grid, spacing

- Container: `max-width: 1280px`, padding `20px` (mobile) / `32px` (≥768) / `48px` (≥1280).
- Grid: 12 kolom, gutter `24px` (mobile) / `32px` (desktop).
- Asimetri **diizinkan** (7/5, 8/4, 5/7) selama stacking rapi di mobile.
- Section padding: `clamp(4rem, 7vw, 9rem)` vertikal. Section bertema gelap
  boleh lebih pendek (`clamp(3.5rem, 5vw, 6rem)`).
- Jarak antar blok di dalam section: `32/48/64`.
- Hairline pemisah section **boleh** menggantikan latar berbeda. Jangan memakai
  dua cara sekaligus (latar selang-seling **dan** garis) di halaman yang sama.
- Full-bleed media hanya untuk hero dan galeri; konten tetap di container.
- Tidak ada lebar fixed px, tidak ada absolute positioning untuk layout.
- Tinggi section tidak boleh dipaksa `100vh`.

Ritme halaman yang diharapkan: hero gelap → section terang bergantian putih/ivory →
penutup gelap (CTA band) + footer. Hanya **dua nada terang** (putih dan ivory) yang
boleh bergantian; gelap hanya untuk hero, CTA band, dan footer. Jangan menambah
nada ketiga (abu-abu, krem gelap, dsb.).

---

## 4. Komponen wajib

Semua komponen harus punya state: default, hover, focus-visible, active, disabled
(bila relevan), dark mode.

### 4.1 Section header
- Rata kiri (default). Boleh terpusat hanya untuk hero dan CTA band.
- Susunan: eyebrow kecil → H2 → subjudul 1–2 baris → tautan "Lihat semua" di kanan
  (desktop) atau di bawah (mobile).
- Nomor section (`01`, `02`, …) boleh dipakai sebagai aksen emas di atas H2,
  bukan hiasan besar.
- Hairline 1 px di atas section header bila section memakai latar ivory.

### 4.2 Tombol
| Varian | Isi | Teks | Border |
|---|---|---|---|
| Primary | navy | ivory | tidak |
| Accent | gold | navy | tidak |
| Outline | transparan | navy / ivory (di gelap) | 1 px |
| Text link | — | navy / gold-text | underline offset 4 px |

- Tinggi minimal `44px`, padding horizontal `24–32px`, radius `2px`.
- Tanpa ikon dekoratif. Boleh panah `→` pada text link, bergeser 2 px saat hover.
- Label dari copy deck, tidak boleh diubah.

### 4.3 Kartu → daftar editorial
Kartu ber-border + shadow tebal **tidak lagi** menjadi default. Pilih salah satu
per jenis konten, konsisten di seluruh situs:

- **Editorial row** (disarankan untuk layanan & artikel): nomor/ikon kecil, judul,
  ringkasan, tautan; dipisah hairline; tanpa kotak.
- **Media card** (studi kasus, artikel unggulan): gambar dengan rasio tetap,
  metadata di atas judul, tanpa border, tanpa shadow; seluruh kartu adalah tautan.
- **Feature split** (studi kasus utama): 7/5 atau 8/4, gambar besar + teks.

Jangan memakai tiga bentuk berbeda untuk tiga section yang setara.

### 4.4 Baris metrik
Angka besar (Merriweather) + label kecil (Figtree), dipisah hairline vertikal.
Bukan kartu kaca, bukan badge pil.

### 4.5 Form
- Label di atas field, `0.875rem`, weight 600.
- Input tinggi `44px`, border 1 px `--color-line-strong`, radius 2 px, latar putih.
- Focus: outline 2 px `--color-gold-text`, offset 2 px (bukan `ring` biru).
- Error: border danger + pesan 13 px + ikon; `aria-invalid`, `aria-describedby`.
- Wajib: penanda `*` visual + teks sr-only "(wajib diisi)".
- Select memakai chevron sederhana, bukan styling bawaan yang berbeda platform.
- Checkbox consent dengan label 2 baris, target 44 px.

### 4.6 Alert / notifikasi
- Error summary: latar `--color-danger-bg`, garis kiri 2 px danger, judul tebal,
  daftar error, `role="alert"`.
- Sukses: surface terang, garis kiri 2 px emerald, ikon centang, `role="status"`.
- Tidak memakai toast mengambang besar kecuali untuk konfirmasi kirim pesan.

### 4.7 Navigasi & breadcrumb
- Breadcrumb: 13 px, muted, pemisah `/`, item terakhir bukan tautan, `aria-current`.
- Pagination: Prev/Next + nomor, target 44 px, halaman aktif bergaris bawah emas.
  Jangan mengandalkan komponen bawaan Laravel tanpa styling.

### 4.8 Dialog (profil tim)
- Lebar maks. 560 px, surface terang, radius 4 px, overlay navy 60%.
- `role="dialog"`, `aria-modal="true"`, `aria-labelledby`, ESC, focus trap,
  fokus kembali ke tombol pemicu.

### 4.9 TOC (halaman legal)
- Sticky di desktop, daftar 13 px, garis kiri 1 px, item aktif emas.
- Di mobile menjadi daftar ringkas di atas body (bukan accordion berat).

### 4.10 Gambar & figure
- Semua gambar dalam wrapper ber-`aspect-ratio`.
- Caption 13 px muted, di bawah gambar, rata kiri.
- Tanpa overlay teks di atas gambar (kecuali hero dengan kontras terukur).

---

## 5. DIKUNCI vs BEBAS

### DIKUNCI — Stitch tidak boleh mengubah
1. Urutan, jumlah, dan tujuan section (lihat `00-inventory.md`).
2. Slot konten tiap section: judul, subjudul, CTA, jumlah item, field kartu.
3. Label navigasi, label CTA, dan target href.
4. Seluruh isi copy (lihat `02-copy-deck.md`) — kata per kata.
5. Token warna dan font.
6. Header/footer hasil `chrome-v1`.
7. Breakpoint dan perilaku stacking.
8. Struktur heading: satu H1, H2 per section, tanpa lompatan.
9. Rasio gambar per slot.
10. Bahasa: Indonesia (versi EN menyusul dengan layout sama).

### BEBAS — silakan dirombak
- Komposisi dalam section: split ratio, posisi gambar, jumlah kolom visual.
- Bentuk kartu vs daftar editorial, cara menampilkan metadata.
- Skala display, line break, italic, kapitalisasi display.
- Treatment latar (ivory, hairline, nomor section), dekorasi tipografis.
- Gaya ikon (outline 1.5 px) atau penghapusan ikon bila tidak menambah makna.
- Spacing internal, alignment, density.
- Gaya visual keseluruhan selama masih dalam token dan larangan di §11.

### DILARANG mengubah tanpa persetujuan
- Menambah section, halaman, atau item navigasi.
- Menulis ulang headline, menambah statistik/klien/testimoni.
- Mengubah label CTA atau href.
- Menghapus disclaimer, catatan, atau teks legal.
- Mengganti bahasa.

---

## 6. Breakpoint & responsif

| Nama | Lebar | Perilaku kunci |
|---|---|---|
| Mobile | 360–639 | 1 kolom, nav hamburger, section padding minimum, teks 16–17 px |
| Tablet | 640–1023 | 2 kolom untuk kartu, sidebar turun, nav masih hamburger |
| Desktop | 1024–1279 | nav penuh, 3 kolom, sidebar sticky |
| Wide | 1280–1535 | container 1280, grid 12 kolom |
| Max | ≥1536 | konten tetap 1280; jangan melebarkan teks |

Aturan:

- Uji wajib: **390, 768, 1440**. Tambahan: 360 (no overflow) dan 1024 (nav).
- Tidak boleh ada horizontal scroll di lebar mana pun.
- Grid 4 → 2 → 1; grid 3 → 2 → 1.
- Target sentuh minimal 44×44 px; jarak antar target ≥8 px.
- Input minimal 16 px agar iOS tidak zoom.
- Sidebar blog dan TOC legal non-sticky di bawah 1024.
- Tabel (bila muncul di konten) harus bisa scroll horizontal di dalam wrapper.

---

## 7. Dark mode

- Mengikuti sistem (`prefers-color-scheme: dark`). Tidak ada toggle manual.
- Token mapping:

| Peran | Terang | Gelap |
|---|---|---|
| Latar halaman | `#FFFFFF` | `#0B1120` |
| Latar alternatif | `#FAF8F3` | `#0F172A` |
| Surface / kartu | `#FFFFFF` | `#111C33` |
| Surface naik | `#F3F0E8` | `#16233D` |
| Teks utama | `#0F172A` | `#F1F5F9` |
| Teks sekunder | `#5B6472` | `#A3B0C2` |
| Hairline | `#E4E1D8` | `#24324D` |
| Aksen emas | `#D4A843` | `#D4A843` |
| Teks emas | `#7A6608` | `#D4A843` |

- Hero dan CTA band tetap gelap di kedua mode (tidak berubah).
- Logo: `logo-primary.svg` di terang, `logo-light.svg` di gelap.
- Gambar **tidak** di-invert atau difilter. Beri hairline 1 px pada gambar terang
  agar tidak "bocor" ke latar gelap.
- Jangan memakai hitam murni `#000` atau putih murni untuk teks di mode gelap.

---

## 8. Aksesibilitas (gate keras)

1. Skip link "Langsung ke konten utama" → `#main`.
2. Landmark: `header`, `nav` (label unik), `main#main`, `footer`.
3. Satu H1; hierarki tanpa lompatan.
4. Fokus terlihat: outline 2 px, offset 2 px, tidak pernah `outline: none` tanpa pengganti.
5. Kontras AA: 4.5:1 teks normal, 3:1 teks besar/ikon fungsional.
6. Form: label eksplisit, `aria-invalid`, `aria-describedby`, error summary `role="alert"`,
   fokus dipindah ke field pertama yang salah.
7. Dialog: `aria-modal`, `aria-labelledby`, ESC, focus trap, kembalikan fokus.
8. Menu mobile: `aria-expanded`, `aria-controls`, scroll lock, ESC, focus trap.
9. Dropdown: bisa keyboard, `aria-expanded`, ESC menutup, klik luar menutup.
10. Gambar: alt bermakna; dekoratif `alt=""`; tanpa teks di dalam gambar.
11. `prefers-reduced-motion` dihormati (tanpa animasi selain opacity instan).
12. Tidak ada autoplay video/carousel.
13. Teks tautan deskriptif — bukan "klik di sini".
14. Bahasa: `lang="id"`; tautan bahasa memakai `hreflang` + `lang`.
15. Target sentuh ≥24 px (kita targetkan 44 px).

---

## 9. State yang wajib digambar

| State | Template | Bentuk |
|---|---|---|
| Default | semua | — |
| Empty | listing, arsip, tim, detail | pesan 1 baris + tautan keluar, tanpa ilustrasi besar |
| No image | kartu tanpa media | blok tipografis/monogram, bukan kotak abu kosong |
| Search results | layanan, studi kasus | baris "Hasil untuk …" (`aria-live="polite"`) |
| Filter active | studi kasus | chip/tombol "Hapus" terlihat |
| Pagination | listing, arsip | minimal 2 halaman |
| Form error | kontak | ringkasan + 2 field error |
| Form success | kontak | konfirmasi jelas, bukan toast yang hilang |
| Loading | kontak | tombol disabled + label "Mengirim…" |
| Dialog | tim | profil terbuka |
| Long content | detail | paragraf panjang, blockquote, list, tabel |

Stitch hanya membuat happy path bila tidak diminta. Karena itu state diminta
eksplisit, dan untuk kontak dibuat file terpisah (`contact-states.html`).

---

## 10. Kebijakan gambar

- Rasio per slot ada di `00-inventory.md` §14; dikunci lewat CSS.
- Generate gambar diperbolehkan, termasuk hero dengan manusia.
- **Dilarang** memakai wajah hasil AI untuk foto tim atau klien. Gunakan foto asli
  atau placeholder netral (monogram/arsitektur/netral).
- Di dalam gambar: tanpa teks, tanpa logo, tanpa merek dagang, tanpa watermark.
- Gaya: fotografi dokumenter, cahaya natural, palet muted navy/ivory, konteks
  bisnis Indonesia. Hindari: jabat tangan, tangan di atas meja, "teamwork" generik.
- Kualitas produksi (dinilai per gambar): lebar ≥2000 px untuk hero, tanpa artefak
  anatomi/teks, konsisten color grade, lisensi jelas.
- Alt text disediakan oleh kita saat porting, bukan dikarang Stitch.
- Placeholder yang dipakai Stitch harus diberi label jelas di komentar HTML.

---

## 11. DILARANG (auto-reject bila muncul)

- Gradient (termasuk `bg-gradient-to-*`), glassmorphism, blur orb, glow.
- Shadow tebal, `rounded-xl/2xl/3xl/full` untuk tombol/kartu (pil dilarang).
- Semua section header terpusat.
- Tiga kartu identik untuk semua jenis konten.
- Hero dengan angka mengambang tanpa konteks, atau metrik fiktif.
- Ikon dekoratif berlebihan, emoji sebagai ikon, ilustrasi vektor generik.
- Carousel otomatis, parallax, animated counter, marquee.
- Warna/font di luar token, termasuk ungu/biru SaaS, neon, hitam murni.
- Teks di dalam gambar, logo palsu, foto stok klise.
- Layout dengan lebar fixed px atau absolute positioning.
- Copy lorem ipsum, klaim/statistik/klien baru.
- Menambah section atau nav item.

---

## 12. Kontrak output HTML dari Stitch

Setiap hasil harus memenuhi ini agar bisa diporting:

1. **Satu file HTML per layar**, self-contained. Tailwind CDN boleh untuk preview,
   tetapi semua warna/font/radius lewat CSS variable di `:root` — bukan hex acak.
2. `<html lang="id">`, `header/nav/main/footer`, `main id="main"`.
3. Setiap section: `data-section="<id>"` sesuai inventaris.
4. Setiap komponen berulang: markup **identik**; beri `data-component="service-row"`
   atau komentar `<!-- component: service-row -->`.
5. Copy ditulis **verbatim** dari copy deck. Tidak ada lorem, tidak ada parafrase.
6. Tautan memakai path kita: `/`, `/services`, `/case-studies`, `/blog`, `/team`,
   `/about`, `/contact`, `/privacy`, `/terms`, dan detail memakai `#` contoh.
7. Gambar: `alt` deskriptif, wrapper rasio, `loading="lazy"` kecuali LCP,
   `decoding="async"`, `width`/`height` bila mungkin.
8. Tanpa framework JS. Interaksi demo (menu, dropdown, dialog) boleh vanilla.
9. Tidak ada horizontal scroll pada 360/390/768/1440.
10. Fokus keyboard terlihat di semua elemen interaktif.
11. State non-happy-path diletakkan di file terpisah (`*-states.html`), bukan
    ditumpuk di bawah halaman utama.
12. Sertakan komentar pembuka: nama template, versi, prompt yang dipakai, tanggal.

Yang membantu tapi tidak diandalkan: nama class semantik (`.section-header`,
`.card-case`), urutan CSS yang rapi, penggunaan `clamp()`.

---

## 13. Kontrak porting ke Blade

Saat HTML Stitch diubah menjadi Blade:

| Aspek | Aturan |
|---|---|
| Layout | `publiclayouts/app.blade.php` tidak diubah strukturnya; hanya style/komponen |
| Chrome | `partials/header`, `partials/footer`, `partials/navigation`, `x-public.language-switcher` |
| Section | `x-public.section` (size) + `x-public.grid` bila grid |
| Kartu | Perluas `x-public.card` atau buat varian baru; jangan duplikasi markup |
| Tombol | `x-public.button` (variant/size) — tambah varian bila perlu |
| Token | `@theme` di `resources/css/app.css`; jangan hardcode hex di Blade |
| Copy | `__('site.*')`; tidak ada teks hardcoded |
| Link | `localized_route()`; tidak ada href hardcoded |
| Gambar | Media library + conversion (`card`, `hero`, `avatar`); wrapper rasio |
| Konten CMS | `{!! $renderedContent !!}` di dalam `.prose` |
| JS | Alpine yang sudah ada; tanpa dependensi baru |
| Route/SEO | Tidak berubah: meta title/description, canonical, JSON-LD, breadcrumb |
| i18n | id + en; kunci baru harus ditambahkan di keduanya |
| A11y | Atribut dari §8 dipertahankan saat rewrite |

Langkah porting per halaman:

1. Diff copy HTML Stitch vs copy deck → perbaiki penyimpangan.
2. Ganti markup statis dengan komponen + data binding.
3. Pindahkan style ke token/utility, hapus CDN dan style sekali pakai.
4. Uji 390/768/1440 + dark mode + keyboard + screen reader dasar.
5. Bandingkan screenshot dengan referensi Stitch; catat deviasi yang disengaja.

---

## 14. Batas kerja Stitch

- Stitch **tidak** menghasilkan kode produksi, tidak menyentuh repo, tidak
  memutuskan IA, dan tidak menulis copy.
- Setiap output adalah kandidat visual, bukan final.
- Kita yang menilai, memilih, dan memorting.