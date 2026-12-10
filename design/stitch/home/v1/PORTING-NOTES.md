# Home v1 — Porting Notes

Acuan: `./desktop.html` (skor 4,25) + `./score-a.md`. Untuk header/footer, acuan
tetap `../../chrome/v1/PORTING-NOTES.md`; file ini hanya menambah hal yang spesifik
Home.

Nilai terukur di 1440: tinggi halaman 6.993 px; container dalam 1.184 px (1280 −
2×48); hero 873 px; methodology 933; services 1.094; case-studies 1.486; team 729;
insights 803; cta-band 368. Tidak ada overflow horizontal di 390/768/1024/1440.

---

## 1. Gambar — sudah tersedia lokal

Tujuh gambar sudah diunduh dan dinamai kanonik di `./assets/`; peta lengkap,
dimensi, dan hasil kurasi ada di `./assets.md`. URL `lh3...` di `desktop.html`
tetap tidak bisa dibuka di luar Stitch — jangan dipakai sebagai sumber.

Di Blade:

- `src` diganti media library; path `design/` tidak boleh masuk repo aplikasi.
- Hero: `fetchpriority="high"`, **bukan** lazy. Kartu: `loading="lazy"` +
  `decoding="async"`.
- Wrapper rasio tetap: hero 4:5, kasus 3:2, artikel 16:9 (`aspect-ratio` di CSS,
  bukan tinggi px).
- Hero mentah 896×1200 (3:4) → akan ter-crop ±6,7% tinggi di kotak 4:5. Figur di
  tengah, aman. Bila hero dipakai full-bleed, minta versi ≥1440 px; jangan upscale.
- Kartu: 1264–1376 px, cukup untuk render 640 px CSS pada 2x.
- Tim: frame 1:1 diganti foto asli. Jangan pakai wajah AI.

## 2. H1 — satu `<br>` tambahan

Sekarang (64 px, 4 baris) baris terakhir hanya "Keuangan.":

```
Pembiayaan Proyek
yang Terstruktur,
Tidak Hanya Produk
Keuangan.
```

Target: `<br>` setelah "Hanya" agar baris terakhir "Produk Keuangan."

```html
<h1>Pembiayaan Proyek yang <strong>Terstruktur</strong>,<br>
Tidak Hanya<br>Produk Keuangan.</h1>
```

Alternatif bila ingin 3 baris: display 56 px, `max-width: 15ch` kolom teks.
Jangan mengecilkan ke bawah 48 px hanya untuk memaksa 2 baris.

## 3. Hero responsif

Sekarang, pada `max-width: 1024px`, `.hero-grid` jadi 1 kolom dan gambar 4:5
membesar mengikuti lebar (976×1220 di 1024; 720×900 di 768). Perbaikan:

| Lebar | Hero |
|---|---|
| ≥1280 | 7/5, teks kiri, gambar 5 kolom, bottom-aligned |
| 768–1279 | tetap 7/5; gambar `max-height: 520px`; H1 48–56 px |
| <768 | 1 kolom; gambar **di bawah** metrik; `max-height: 70vh`; jangan hapus gambar |

Jangan menurunkan breakpoint ke 1024: kontrak menaruh 1024–1279 sebagai desktop
(nav penuh). Ubah ke `max-width: 1023px`, dan untuk hero saja tambahkan aturan
khusus sampai 767 px.

Hairline metrik dan strip mitra tetap di dalam hero; jangan dipecah jadi section.

## 4. Ritme section

Kelas latar sudah benar: `paper` / `ivory` bergantian, hero + CTA navy.
Jangan menambah `border-top` antar-section; pemisahnya hanya pergantian latar.
Padding 120 px dipertahankan (kontrak: `clamp(4rem, 7vw, 9rem)`), CTA 80 px.
Di mobile turunkan ke 64–72 px.

## 5. Metrik & mitra

- Angka dari `config('site.metrics.*')` (placeholder, butuh sign-off klien).
  Jangan hardcode `Rp 2T+` di Blade.
- `font-variant-numeric: tabular-nums` wajib; tanpa counter animasi.
- Label uppercase 12 px, letter-spacing 0.08em, warna `#A3B0C2` di navy.
- Nama bank: teks, bukan logo. Bila nanti ada logo asli, jangan ganti menjadi
  logo wall tanpa persetujuan.

## 6. Layanan

- Kartu home memakai ikon outline 20 px, 1.5 px stroke. Di halaman `/services`
  ikon **tidak** dipakai (perbedaan disengaja di inventaris).
- 6 tautan saat ini semuanya `/services` (demo). Di Blade, arahkan tiap kartu ke
  detail layanannya sendiri (route `service.show`, slug dari DB).
- Grid 2×3 dengan hairline; jangan diubah menjadi 6 kartu ber-border.

## 7. Studi kasus

- 1 unggulan 7/5 + 2 kartu 6/6. Pertahankan `Klien: …` di atas judul.
- Tiga kartu memakai klien yang sama di data seed; jangan "memperbaiki" dengan
  mengarang klien lain. Perbaikan data adalah keputusan klien.
- Label klien memakai `#7A6608` (gold-text), bukan `#D4A843` (gagal kontras di putih).

## 8. Tim

- Placeholder monogram hanya untuk mockup. Produksi: foto asli 1:1.
- Bila foto belum ada saat rilis, naikkan kontras inisial ke `#A8A18C` atau tinta
  30% agar tidak terbaca sebagai kotak kosong.
- Tanpa ikon sosial, tanpa bio, tanpa tautan "lihat semua" (tidak ada di copy deck).

## 9. Wawasan

- 3 kartu 16:9, tanpa tanggal/kategori/penulis di home. Metadata itu milik listing.
- Tautan demo (`/blog/...`) diganti `localized_route('blog.show', $post)`.

## 10. CTA band

- Tombol emas (`#D4A843` + teks navy) adalah varian **accent** di permukaan gelap;
  jangan diganti navy (akan hilang di latar navy).
- Satu tombol saja. Tanpa form, tanpa email, tanpa tombol sekunder.

## 11. Warisan chrome yang wajib ikut dibereskan

Dari `../../chrome/v1/PORTING-NOTES.md`, terlihat juga di layar ini:

- Footer: 4 tautan Layanan wrap (tinggi 62 px). Pakai grid `1.7fr 1.6fr 1fr 1fr 1.1fr`,
  `gap: 32px`, `line-height: 1.45`, `padding: 5px 0`.
- Dropdown Tentang: hapus item ketiga "Studi Kasus".
- Buang `aria-haspopup` dari ketiga trigger.
- `aria-label` language switcher → "Pemilih bahasa".
- `min-height: 1024px` pada `.page-shell` → `100vh`/`100dvh` (masih ada di ekspor).

## 12. Dark mode (belum digambar)

Tidak ada `prefers-color-scheme` di ekspor. Saat porting:

- Hero, CTA band, footer: tetap navy (tidak berubah).
- Putih → `#0B1120`; ivory → `#0F172A`; surface → `#111C33`; hairline → `#24324D`;
  teks → `#F1F5F9`; sekunder → `#A3B0C2`.
- Gambar diberi hairline 1 px `#24324D` agar tidak "bocor" ke latar gelap.
- Logo light belum ada — wordmark teks tetap dipakai sampai lockup final tersedia.

## 13. Mobile 390 — hasil blok B

`./mobile.html` (10.231 px, skor 4,35) adalah **layout mobile terpisah**, bukan
stylesheet responsif: tanpa media query, kelas berbeda (`hero-stack`,
`methodology-list`, `case-stack`), header tanpa nav. Jangan menempel dua file;
tulis satu CSS responsif + satu partial header/footer dengan breakpoint.

Angka acuan 390:

| Bagian | Tinggi | Catatan |
|---|---|---|
| Hero | 1.309 | eyebrow → H1 36/41 → sub → 2 tombol 350×48 → metrik → gambar 350×438 → mitra |
| Metode | 1.124 | 6 baris, nomor 10 px di kiri judul |
| Layanan | 1.763 | 1 kolom, hairline horizontal, tanpa hairline vertikal |
| Studi kasus | 1.747 | 3 tumpukan, gambar 350×233 |
| Tim | 744 | 2×2, frame 167×167 |
| Wawasan | 1.621 | 3 tumpukan, gambar 350×197 |
| CTA | 412 | H2 30/36, tombol penuh |
| Footer | 1.447 | 1 kolom, tautan 44 px |

Perbaikan wajib di mobile:

- **Widow.** H1 4 baris di 390 (5 di 360) dengan "Keuangan." sendirian; CTA H2
  3 baris dengan "Anda?" sendirian. Pakai `text-wrap: balance` **dan** `<br>`
  manual: setelah "Hanya" di H1, sebelum "pembiayaan" di CTA.
- **Label metrik.** Kolom sekarang `1.16fr .88fr 1.16fr` (127/96/127 px); label
  10/13 px jadi 3 baris. Jadikan tiga kolom `1fr`, atau 9,5 px + `letter-spacing
  .06em`; target maksimal 2 baris.
- **Footer.** 44 px per tautan + gap grup 40 px = 1.447 px. Pertahankan target
  44 px; rapatkan gap grup ke 28–32 px. Target ±1.150 px.
- **ARIA.** Hapus `aria-haspopup="true"` dari tombol menu mobile juga; pakai
  `aria-expanded` + `aria-controls`. Bungkus ID/EN di
  `nav aria-label="Pemilih bahasa"`.
- **Menu.** Ekspor tidak punya script; state buka/tutup diambil dari chrome C,
  bukan dari layar ini.

Yang sudah benar: tidak ada overflow di 360/390; semua 6/6/3/4/3/5 item ada;
tombol dan tautan ≥44 px; fokus emas terlihat; gambar memakai rasio kontrak;
footer satu kolom tanpa wrap.

## 14. Checklist sebelum Home dianggap selesai di Blade

- [ ] H1 maksimal 4 baris, tanpa baris satu kata.
- [ ] Hero 7/5 di 1024, 768, 1440; stack hanya <768; gambar tidak >70vh di mobile.
- [ ] Tidak ada horizontal scroll di 360/390/768/1024/1440.
- [ ] 7 section, urutan dan `data-section` sama.
- [ ] 0 penyimpangan copy; angka metrik dari config.
- [ ] Footer tidak wrap di 1024/1280/1440.
- [ ] Gambar: aset lokal, resolusi cukup, alt dipertahankan, CLS < 0,1.
- [ ] Fokus keyboard terlihat di terang dan gelap.
- [ ] Dark mode: kontras ≥4.5:1, gambar ber-hairline.
- [ ] Lighthouse a11y ≥95; tanpa pelanggaran axe serious/critical.
---

## 15. Addendum Blade (Gate 2, 9 Des 2026)

Home sudah di-port dan checklist §14 diverifikasi lewat render nyata; bukti dan
angka lengkap ada di `design/qa/home-v1/README.md`. Tiga keputusan menyimpang
dari catatan di atas, semuanya karena pengukuran, bukan selera:

1. **Hero tanpa `fetchpriority="high"` saat metrik tampil.** Lighthouse
   menetapkan LCP Home pada `<h1>`, bukan foto. A/B 3 run: dengan atribut
   2.416 ms, tanpa 2.268 ms. Foto tetap eager tanpa `loading="lazy"`. Atribut
   dipasang kembali secara bersyarat saat semua blok bukti mati — lihat §16.
2. **CTA H2 `clamp(24px,6.9vw,30px)`.** Pada 26 px, "Anda?" menjadi baris
   ketiga di 360. Pada 24,84 px H2 dua baris di 360 dan 390, satu baris ≥1024.
   `text-wrap: balance` saja tidak cukup; `<br class="md:hidden">` tetap dipakai.
3. **Label metrik ketiga 3 baris di ≤375 px.** Kolom 1fr = 107 px (360) dan
   117 px (390); "TINGKAT PERSETUJUAN PENGAJUAN" butuh ±124 px untuk dua baris
   pada 9,5 px + 0,05em. Dua label lain dua baris; tidak ada overflow.

Selain itu, foto Home memakai aset statis di `public/images/home/` dan
`config('site.home_media.*')`, bukan lampiran media model — melampirkan foto ke
`CaseStudy`/`BlogPost` menaikkan `/blog` 212→293 kB dan `/case-studies`
188→406 kB (LCP 2.184→3.242 ms), padahal kedua layar itu belum disetujui ulang.

## 16. Addendum CMS (9 Des 2026)

Tiga metrik hero dan strip mitra sekarang punya sakelar admin (**Beranda**) dan
bawaannya mati: klaim itu belum boleh tayang sebelum terbukti. Bukti lengkap
ada di `design/qa/home-settings-v1/README.md`. Aturan visual §4–§10 tidak
berubah; yang berubah hanya apakah bloknya dirender.

1. **Grid metrik mengikuti jumlah yang hidup.** 1 → 1 kolom, 2 → 2 kolom,
   3 → 3 kolom di <768 dan ≥1025; 768–1024 tetap menumpuk seperti §5. Hairline
   hanya dipasang saat ada lebih dari satu metrik, jadi satu metrik tidak
   meninggalkan dua kolom kosong.
2. **`fetchpriority="high"` bersyarat.** Aturan §15.1 hanya berlaku saat metrik
   hidup (LCP = H1). Saat semua bukti mati — keadaan bawaan — foto menjadi
   elemen LCP di ponsel dan audit `lcp-discovery-insight` gagal tanpa
   petunjuk. Karena itu atribut dipasang `@if($metricCount === 0)`. A/B 3 run:
   metrik hidup 2.715 ms tanpa petunjuk vs 2.862 ms dengan; bawaan mati
   2.719 ms tanpa (audit gagal) vs 2.715 ms dengan (audit lolos). Keadaan
   semua hidup kembali ke 2.267 ms, angka Gate 2.
3. **Strip mitra hilang utuh saat mati.** Tidak ada border atau jarak yang
   ditinggalkan; hero hanya berisi heading, subjudul, CTA, dan foto. Nama bank
   dan judul strip tetap di `lang/{id,en}/site.php`, tidak diduplikasi ke
   `settings`.

