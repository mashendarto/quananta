# Porting notes — Detail Layanan (template 4/8)

Sumber: `design/stitch/detail-service/v3` (disetujui, 4,56/5).
Target: `app/resources/views/public/services/show.blade.php` +
`app/resources/css/app.css` (`.detail-prose`).
Berlaku untuk keenam halaman layanan; halaman lain hanya mengganti isi CMS.

## Yang diport apa adanya

- Grid 4/8 dengan gutter 48px, rail sticky 120px, prosa 773px di 1440.
- Skala H1 36 / 40 / 48 / 56 pada 390 / 768 / 1024 / 1440, leading 1.08,
  tracking −0,02em. Tidak ada gambar di hero: intro adalah elemen LCP.
- Rail: label 12px/0,16em, dua tautan 15px `min-h-44`, garis rambut dua kali,
  CTA 48px penuh lebar rail, tautan kembali di bawahnya.
- Kartu studi kasus: gambar 3:2 tanpa radius, meta 12px emas, judul 24px
  Merriweather, ringkasan 15px dua baris, "Lihat detail" + panah.
- CTA band navy, H2 Merriweather, subjudul 17px/1.7 maks 56ch, satu tombol emas.

## Keputusan saat porting (tidak perlu ronde Stitch baru)

1. **Tinggi kartu disamakan.** Ekspor memakai tiga ringkasan contoh yang sama
   panjang, jadi CTA-nya sejajar. Dengan isi CMS nyata, `items-start` membuat
   CTA tidak rata. Kartu sekarang `h-full` + flex kolom dan CTA `mt-auto`,
   sehingga dalam satu baris CTA duduk sebaris. Ringkasan dibatasi 2 baris.
2. **H2 CTA band tidak lagi patah "Anda?".** Inner band 880px (bukan 720px)
   supaya 38 karakter muat satu baris pada 40px. Di ≤767 dipakai
   `clamp(24px, 6.9vw, 30px)` + `<br>` sebelum "pembiayaan" — pola yang sama
   dengan Home — supaya di 390 tidak ada baris berisi "Anda?" saja.
3. **Gutter mobile 20px**, bukan 24px seperti ekspor. Ini gutter situs
   (`px-5 md:px-6 desk:px-12`) yang dipakai semua halaman lain; kolom mobile
   jadi 350px, bukan 342px.
4. **Prosa menang atas utilitas blok.** Blok detail (`blocks/detail/text`,
   `list`, `heading`) membawa utilitasnya sendiri. `.detail-prose` di `app.css`
   sengaja tidak berlapis supaya bisa menetapkan skala yang disetujui
   (18px → 19px hanya ≥1025, H2 24px → 30px hanya ≥1025). Warna tetap milik
   blok supaya mode gelap tidak perlu diduplikasi — kecuali standfirst, yang
   diberi `var(--color-ink-soft)` / `var(--color-footer-text)` di mode gelap.
5. **Standfirst hanya bila blok pertama paragraf.** Diungkapkan sebagai
   `.detail-prose > p:first-child`, jadi heading pertama otomatis meniadakannya
   tanpa flag dari CMS.
6. **Share X memakai `x.com/intent/post`** (bukan `twitter.com/intent/tweet`).
7. **Mode gelap**: kanvas `#0B1120`, garis rambut `#24324D`, teks `#F1F5F9`;
   rail CTA jadi ivory dengan teks ink.
8. **Kunci baru**: `site.a11y.breadcrumb`, `site.services.page_actions`
   (ID + EN). Tidak ada perubahan skema CMS.

## Isi CMS vs isi contoh di Stitch

Badan tulisan di ekspor adalah **placeholder** (dinyatakan di
`prompts/service-detail-v1.md` §SECTION 2: setiap kata akan diganti CMS).
Halaman jadi menampilkan isi seeder: 5 paragraf + H2 "Cakupan" + 4 butir, bukan
2p + H2 + 1p + 3 butir. Strukturnya tetap sah — spesifikasi memang meminta
template tahan 1–10 paragraf dengan atau tanpa subjudul.

Kartu studi kasus memakai tiga record demo (`PT Nusantara Manufaktur`,
gambar `images/home/case-*.webp`). Ketiganya masih demo dan harus diganti
sebelum peluncuran, bersama `/case-studies`.

## Anggaran byte dan LCP

`total-byte-weight` default 244 kB tidak lagi berlaku untuk halaman ini: desain
yang disetujui mewajibkan tiga foto kartu 3:2 (~76 kB per file sebelum
optimasi). Keputusan pengguna: override per halaman, bukan menaikkan default.

- `tools/perf/budgets.json` memberi halaman ini `total-byte-weight` 500 kB.
  Halaman terukur 440 kB; anggaran tetap menangkap regresi (foto keempat gagal).
- Alasan tiap override ditulis di `tools/perf/README.md`, termasuk kapan
  override harus dicabut.
- `/case-studies` (halaman lama, belum diport) memakai override sementara
  `performance` 92 / LCP 3200 ms / 400 kB: kartu bergambar membuat foto jadi
  elemen LCP, dan simulasi Lighthouse memberi ~2,7–3,0 s untuk LCP bergambar
  sekecil apa pun. Terukur dengan throttle devtools (jaringan nyata) 2201 ms.
  Override ini dicabut saat halaman studi kasus didesain ulang.

Optimasi media yang ikut dikerjakan (bukan mengubah desain):

- Konversi baru `card-wide` (720×300, WebP q70, crop) untuk band kartu 2,4:1 di
  halaman daftar: 43 kB, dari sebelumnya 76 kB untuk bingkai 3:2 yang dipotong
  CSS. Halaman detail tetap memakai `card` 3:2.
- Kartu pertama di halaman daftar di-`preload` dari `<head>` dengan
  `fetchpriority="high"`; kartu lain `loading="lazy"` + `fetchpriority="low"`.
- Hasil: `/case-studies` 319 kB (dari 427 kB) dan LCP 2665 ms (dari 3319 ms).

## Verifikasi

- `scrollWidth` 390/360 = 390/360, tanpa overflow horizontal.
- Prosa 773px di 1440; karakter/baris badan 73,7 pada 19px dengan isi nyata
  (ekspor 70,4 pada 18–19px — selisihnya panjang kata, bukan lebar kolom).
- H1 36/40/48/56; rail 293px di 1024; kartu 3-up di ≥1025, 2-up di 768.
- axe: 0 pelanggaran; Tab walk 78 stop, 0 tanpa indikator fokus.
- Lighthouse (7 halaman, median 3): halaman ini perf 97, a11y 100, LCP 2421 ms,
  CLS 0, 440 kB (di dalam override 500 kB). Seluruh gate hijau.

