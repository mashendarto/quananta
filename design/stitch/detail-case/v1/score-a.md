# Score — Detail Studi Kasus v1

Tanggal: 9 Desember 2026
Prompt: `design/prompts/detail-case-v1.md` (blok A2)
Artefak: `./desktop.html`, `./desktop.render.html`, `./report.json`,
`./render-1440.png` … `./render-360.png`, `./crop-hero.png`,
`./crop-story.png`, `./crop-results.png`, `./crop-related.png`,
`./crop-mobile-top.png`.

Breakpoint diperiksa: 1440 / 1280 / 1024 / 768 / 390 / 360. Bagian B (mobile
390) belum dijalankan.

## Ringkasan

Enam section sesuai urutan: `detail-hero`, `story`, `results`, `gallery`,
`related-services`, `cta-band`. Tidak ada section tambahan. Header hanya berbeda
pada state aktif nav (Studi Kasus aktif, Layanan tidak); footer identik byte
dengan chrome yang dibekukan. Tinggi halaman 3.806 px di 1440.

| Pemeriksaan | Hasil |
|---|---|
| Section | 6/6, urutan benar |
| Copy antarmuka | 100% sesuai `02-copy-deck.md` §8 dan `lang/id/site.php` |
| CTA band | headline 1 baris di 1440 (perbaikan dari Detail Layanan v3) |
| State kosong | kelas `.story-empty` ada, `hidden`, tidak tampil |
| `href="#"` | tidak ada (hanya skip link `#main`) |
| Overflow 360/390 | tidak ada (`scrollWidth` = viewport) |

## Pengukuran

| Metrik | Target | 1440 | 1024 | 768 | 390 |
|---|---|---|---|---|---|
| H1 | 56 / 48 / 40 / 36 | 56 ✓ | 48 ✓ | 40 ✓ | 36 ✓ |
| Kolom prosa | 8/12, 773 px @1440 | 773 ✓ | 635 | 720 (stack) | 342 (stack) |
| Grid story | 4/8 + rail sticky | 12 kol, gap 48, rail 363 sticky 120 | rail 293 sticky | rail stack | rail stack |
| Foto utama | 3:2 di kolom prosa | 773×516, r1,50 ✓ | 635×423 ✓ | 720×480 ✓ | 342×228 ✓ |
| Prosa | 19 px @≥1025, 18 px di bawah | 19/1,75, 4 paragraf | 18, 4 paragraf | 18, 4 paragraf | 18, 4 paragraf |
| Hasil | 3 kolom, tanpa kartu | 3×373, garis atas 1 px | 3×304 | 2 kolom | 1 kolom |
| Label hasil | 12 px uppercase `#7A6608` | ✓ | ✓ | ✓ | ✓ |
| Nilai hasil | Merriweather 32 px | ✓ | ✓ | ✓ | ✓ |
| Galeri | 3-up 3:2 | 3×373, r1,50 | 3×304 | 2 kolom | 1 kolom |
| Chip | radius 2 px, ≥44 px | 44 px, border `#CFCBBD` | 44 | 44 | 44 |
| CTA band | H2 40, padding 88 | 1 baris ✓ | 1 baris | 30 px | 30 px |

## Penyimpangan yang dicatat

1. **Rail di 1024 tetap 4/8 dan sticky.** Prompt menulis “lebih sempit dari
   1025px”, tetapi Detail Layanan v3 yang disetujui juga mempertahankan rail di
   1024; port akan memakai ambang 769 seperti template detail. Ini keselarasan
   keluarga, bukan regresi.
2. **Di ≤768 item rail menjadi satu baris** (Bagikan di kiri, “Kembali” di
   kanan) dan garis pemisah kedua hilang. B akan menata ulang urutannya; di port
   ini ditangani kelas responsif, bukan ronde Stitch.
3. **Galeri mengulang foto utama** karena hanya ada tiga foto studi kasus dan
   satu dipakai sebagai lead. Di produksi galeri memakai koleksi media
   `gallery`; bila hanya dua foto tersedia, grid menampilkan dua dan tidak
   meregangkan satu gambar.
4. **Tiga chip layanan adalah data demo, bukan copy deck.** Dua judulnya tidak
   cocok dengan DB: seharusnya “Manajemen Relasi Bank” dan “Instrumen Bank &
   Penjaminan”. Port mengambil judul dari relasi `services`, bukan string ini.
5. **Metrik “2,4×” dan “5 bulan” tidak ada di record demo.** Keduanya
   placeholder CMS seperti empat paragraf cerita; tidak boleh ikut produksi.

## Skor

| Dimensi | Bobot | Nilai | Kontribusi | Catatan |
|---|---|---|---|---|
| Struktur | 20% | 5,0 | 1,00 | 6 section, semua slot, state kosong disiapkan |
| Daya tarik | 25% | 4,5 | 1,13 | Hero tipografis + band metrik kuat; galeri kehilangan makna karena foto berulang |
| Hierarki | 15% | 4,25 | 0,64 | 1440 terbaca (73 cpl); di 768 prosa selebar 720 px tanpa jeda subjudul |
| Brand | 15% | 4,5 | 0,68 | Token tepat; emas hanya aksen dan `gold-text` di ivory |
| Responsif | 10% | 4,5 | 0,45 | Tanpa overflow; stacking benar; urutan rail ≤768 dirapikan saat port |
| Aksesibilitas | 10% | 4,5 | 0,45 | Satu H1, remah ber-label, alt bermakna, target 44 px, fokus terlihat |
| Porting | 5% | 4,5 | 0,23 | Token di `:root`, section ber-`data-*`; butuh field CMS baru |
| **Total** | 100% | | **4,56 / 5** | |

Gate: struktur 5/5 ✓ · a11y ≥3 ✓ · total ≥3,8 ✓ · ambang proyek 4,5 ✓

Copy fidelity: 0 penyimpangan pada copy antarmuka. Nama layanan dan metrik
adalah data dinamis yang diganti dari DB saat port.

## Keputusan

**APPROVE (4,56/5).** Desain ini menjadi acuan template detail studi kasus.
Tidak perlu ronde Stitch kedua: tiga catatan yang tersisa adalah data dan
perilaku responsif yang diselesaikan di Blade.

## Catatan porting

1. **CMS — field baru.** Tambah `summary` (translatable, ≤220 karakter) dan
   `body` (translatable, teks multi-paragraf) pada `case_studies`. Hero memakai
   `summary`; `story` memakai `body`. `description` tetap untuk meta/SEO dan
   fallback 220 karakter pertama bila `summary` kosong. Tanpa ini pembuka akan
   tampil dua kali.
2. **Meta hero.** `client_name`, `project_duration`, dan `project_value` masih
   null di seeder; isi untuk demo (nilai saat ini tersimpan di map `results`
   dengan kunci `durasi`/`nilai_proyek`). Desain menampilkan ketiganya.
3. **Hasil.** `results` sekarang map kunci-mesin → nilai (`nilai_proyek`,
   `durasi`, `penghematan`). Ubah menjadi pasangan label/nilai translatable
   supaya “nilai_proyek” tidak pernah tampil sebagai label. Ganti metrik demo
   sebelum rilis.
4. **Layanan terkait.** Render N layanan dari relasi (`orderBy('sort_order')`),
   bukan tiga chip hardcoded. Seeder demo menempelkan keenam layanan, jadi
   halaman akan menampilkan dua baris chip; itu benar.
5. **Media & performa.** Galeri memakai koleksi `gallery` yang sudah ada; tambah
   konversi 3:2 (1200×800, WebP q70) dan sembunyikan section bila kosong. Lead
   memakai konversi besar + `width`/`height`, `fetchpriority="high"`, dan
   preload — ia elemen LCP, bukan H1. Siapkan override budget per halaman
   (perkiraan 92 / LCP 2800 ms / 480 kB) dengan alasan tertulis bila pengukuran
   tetap merah; uji dulu tanpa override.