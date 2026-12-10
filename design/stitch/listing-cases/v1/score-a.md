# Score — Listing Studi Kasus v1

Tanggal: 9 Desember 2026
Prompt: `design/prompts/listing-cases-v1.md` (blok A; blok B belum dijalankan)
Artefak: `./desktop.html`, `./desktop.render.html`, `./report.json`,
`./render-1440.png` … `./render-360.png`, `./crop-nav.png`, `./crop-hero.png`,
`./crop-filter.png`, `./crop-filter-768.png`, `./crop-cards.png`,
`./crop-links.png`, `./measure.mjs`.

Breakpoint diperiksa: 1440 / 1280 / 1024 / 768 / 390 / 360. Bagian B (mobile
390) belum dijalankan.

Catatan render: `desktop.html` masih memakai hotlink Stitch. `desktop.render.html`
mengganti tiga gambar dengan foto Home yang sama (manufacturing, warehouse,
office) supaya bisa diukur; komposisi dinilai dari keduanya.

## Ringkasan

Empat section sesuai urutan: `page-hero`, `filter-bar`, `case-grid`, `pagination`
(pagination `hidden`). Empty state dan state filter aktif ada di markup tetapi
disembunyikan sesuai prompt. Tidak ada breadcrumb, CTA band, filter kedua, sort,
atau section tambahan. Tinggi halaman 1.899 px di 1440.

| Pemeriksaan | Hasil |
|---|---|
| Section | 4/4, urutan benar; pagination `hidden` |
| Copy halaman | 100% sesuai `02-copy-deck.md` §4 dan `lang/id/site.php` |
| State | empty, clear, results line, pagination ada; semuanya `hidden` |
| `href="#"` | tidak ada (hanya skip link `#main`) |
| Overflow 360–1440 | tidak ada (`scrollWidth` = viewport) |
| Gambar | kartu 1 eager + `fetchpriority="high"`; kartu 2–3 lazy + `low` |
| Nav | satu `aria-current="page"` di Studi Kasus; 600 + underline emas 2 px, offset 6 px |
| H1 | satu, "Studi Kasus" |
| Footer 1440 | identik dengan chrome specimen yang disetujui (`2fr repeat(4,1fr)`, gap 40) |

## Pengukuran

| Metrik | Target | 1440 | 1024 | 768 | 390 |
|---|---|---|---|---|---|
| H1 | 64 / 48 / 40 / 36 | 64 ✓ | 48 ✓ | 40 ✓ | 36 ✓ |
| Hero padding | 88/72 desktop | 88/72 ✓ | 88/72 | 64/56 | 64/56 |
| Filter | input 360, select 280, btn 92, tinggi 48 | ✓, satu baris | ✓, satu baris | tombol turun ke baris 2 | full width 342 |
| Grid | 3 / 2 / 2 / 1 kolom | 3×373, gap 32 | 2×472 | 2×344 | 1×342 |
| Gambar | 3:2, border 1 px, radius 0 | 373×249, r1,50 | 472×315 | 344×229 | 342×228 |
| Klien | 12 px uppercase, `#7A6608`, tracking .16em | ✓ | ✓ | ✓ | ✓ |
| Judul | Merriweather 26 px / 1,25 | kartu 1 2 baris; 2–3 1 baris | semua 1 baris | kartu 1–2 2 baris | 2/2/1 baris |
| Ringkasan | Figtree 16 px / 1,6, clamp 3 | 3/3/3 baris | 2/2/2 | 3/3/3 | 3/3/3 |
| Tautan | ≥44 px | 44 ✓ | 44 ✓ | 44 ✓ | 44 ✓ |
| Baris CTA | sejajar | kartu 1 +33 px dari kartu 2–3 | sejajar per baris | sejajar per baris | per kartu |
| Halaman | — | 1.899 | 2.726 | 3.018 | 3.728 |

## Penyimpangan yang dicatat

1. **Baris CTA tidak sejajar di 3 kolom.** Judul kartu 1 dua baris, kartu 2–3
   satu baris; tautan kartu 1 turun 33 px. Di 1024/768 barisnya sejajar karena
   judul dalam satu baris yang sama. Ini cacat finish, bukan struktur.
2. **Tombol "Cari" turun sendirian di 768.** Input 360 + select 280 + gap 24 +
   tombol 92 melebihi 720 px, jadi tombol pindah ke baris kedua, rata kiri.
   Tidak ada overflow dan tetap bisa dipakai, tetapi terlihat menggantung.
3. **Judul kartu 1 menyisakan satu kata di baris kedua** ("Korporasi") pada
   1440/1280. Bukan pelanggaran copy, tetapi pecahan tipografis yang lemah.
4. **Tautan "Lihat detail" 15 px terasa ringan** dibanding judul 26 px. Sama
   dengan catatan Listing Layanan v2; port menaikkannya ke 16 px.
5. **Urutan slot kartu.** `00-inventory.md` §4 menulis "judul, Klien, ringkasan";
   ekspor memakai kicker "Klien: …" di atas judul, sama dengan Home dan Detail
   Studi Kasus yang sudah disetujui. Port mengikuti keluarga; baris inventory
   diperbarui. Tidak ada kata yang berubah.

## Skor

| Dimensi | Bobot | Nilai | Kontribusi | Catatan |
|---|---|---|---|---|
| Struktur | 20% | 5,0 | 1,00 | 4 section, semua slot, state kosong/filter/pagination disiapkan |
| Daya tarik | 25% | 4,5 | 1,13 | Masthead navy + strip ivory + tiga foto editorial; karakter tercapai |
| Hierarki | 15% | 4,5 | 0,68 | Jalur baca jelas; baris CTA dan tautan 15 px perlu polish |
| Brand | 15% | 4,5 | 0,68 | Token persis; emas hanya aksen; dark mode belum digambar |
| Responsif | 10% | 4,25 | 0,43 | Tanpa overflow; tombol filter 768 menggantung; chrome mobile di luar layar ini |
| Aksesibilitas | 10% | 4,5 | 0,45 | axe 0; label, alt, target 44 px, fokus terlihat; satu incomplete di chrome |
| Porting | 5% | 4,5 | 0,23 | Token + `data-*` bersih; perlu konversi gambar 3:2 dan perbaikan layout |
| **Total** | 100% | | **4,58 / 5** | |

Gate: struktur 5/5 ✓ · aksesibilitas 4,5 ≥3 ✓ · total 4,58 ≥3,8 ✓ · ambang
proyek 4,5 ✓

Copy fidelity: **0 penyimpangan pada copy halaman.** H1, subjudul, placeholder,
label filter, "Semua layanan", enam judul layanan, "Cari", "Hapus pencarian",
"Hasil untuk …", tiga klien/judul/ringkasan, "Lihat detail", "Belum ada konten.",
dan label pagination persis. Footer adalah chrome beku; nama layanan Inggris di
ekspor berasal dari chrome specimen, bukan copy halaman, dan diganti dari CMS
saat port.

Axe: 0 violation di 1440/1024/768/390 (41 passes). Incomplete hanya `color-contrast`
pada panah "→" (konten non-teks) dan `aria-prohibited-attr` pada `aria-label` di
`div` language switcher chrome; komponen Blade sudah memakai `role="group"`.
Kontras teks halaman lolos.

## Catatan chrome

- Di 1440 header/footer mengikuti chrome specimen. Di 768/390 ekspor tetap
  memakai header desktop sehingga nav membungkus; itu bukan chrome mobile yang
  disetujui. B belum dijalankan. Port memakai partial chrome Blade yang sudah
  beku, jadi cacat ini tidak masuk ke halaman.
- Footer Blade memakai `1.7fr 1.6fr 1fr 1fr 1.1fr` dan judul layanan dari CMS;
  ekspor memakai `2fr repeat(4,1fr)` dan nama Inggris. Ini perbedaan chrome,
  bukan desain halaman.
- Ekspor tidak punya dark mode. Port memakai token gelap yang sudah dipakai
  Home/Detail/Layanan; verifikasi screenshot gelap saat port.

## Keputusan

**APPROVE (4,58/5).** Desain ini menjadi acuan template listing studi kasus.
Tidak perlu ronde Stitch kedua: tiga catatan visual (baris CTA, tombol filter
768, pecahan judul) adalah perilaku layout yang diselesaikan di Blade.

Blok B tidak dijalankan sebagai layar Stitch terpisah. Aturan mobile sudah
tertulis di prompt B dan keluarga template sudah punya skala 36/40/48/56; port
langsung ke Blade lalu ukur render nyata di 390/360/768. Jika hasil render
menunjukkan masalah yang tidak bisa diselesaikan CSS, baru jalankan B.

## Catatan porting

Sudah diport ke `public/case-studies.blade.php` (lihat bukti di
`design/qa/case-listing-v1/`). Angka di bawah adalah hasil akhir, bukan rencana.

1. **CMS.** Tidak ada field baru untuk listing. Kartu memakai `summary` (≤220,
   fallback `description`) supaya kartu dan hero detail tidak berbeda; `description`
   tetap meta/SEO. Klien dari `client_name`; urutan dari CMS.
2. **Gambar.** Konversi `card-frame` 640×427 (3:2), WebP q65, ~41–50 kB per
   kartu. `card` 800×533 q82 terlalu berat untuk tiga kartu; `card-wide` 2,4:1
   dihapus karena meng-crop layout ini. Kartu pertama di-preload dari `<head>`
   dengan `fetchpriority="high"`; dua lainnya `loading="lazy"`.
3. **Layout kartu.** Item kartu `flex flex-col` dengan tautan `mt-auto`, sehingga
   baris CTA sejajar meski judul satu/dua baris. "Lihat detail" 16 px, underline
   1 px offset 4 px, hover emas + panah bergeser 2 px. Judul memakai
   `text-wrap: balance`.
4. **Filter 768.** Di 641–1023 input `flex:1; min-width:0`; di ≤640 input,
   select, dan tombol full width bertumpuk. Pada 768 ketiganya kini satu baris
   (input 324 + select 280 + tombol 92).
5. **Performa.** Total 398 kB. Harness Lighthouse: perf 95 / LCP 2885 ms / CLS 0.
   Devtools throttling (jaringan nyata): perf 98 / LCP 2263 ms. Override
   `/case-studies` dipertahankan tetapi diperketat menjadi perf 94 / LCP 3000 ms
   / 400 kB, dengan alasan tertulis di `app/tools/perf/README.md`; default 244 kB
   tidak mungkin dengan tiga foto dan tetap berlaku untuk halaman lain.
6. **Dark mode + state.** Token gelap dipasang; empty state, filter aktif (clear +
   results line), dan pagination dua halaman diuji di browser. Pagination memakai
   label Indonesia dan `aria-current="page"`.
7. **SEO.** Meta title/description dipertahankan; satu H1; tidak ada schema baru.