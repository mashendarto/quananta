# Score — Home v1 (B: mobile 390)

Tanggal: 9 Desember 2026
Prompt: `design/prompts/home-v1.md` blok B
Diperiksa: **390** (render penuh 10.231 px) dan **360** (10.339 px), keduanya tanpa
overflow horizontal. 768/1024 tetap milik blok A dan belum diselesaikan.
Artefak: `./mobile.html` · `./render-390.jpg`

## Skor

| Dimensi | Bobot | Nilai | Kontribusi | Catatan |
|---|---|---|---|---|
| Struktur | 20% | 5 | 1,00 | 7 section, urutan tepat, semua item utuh; tidak ada yang disembunyikan |
| Daya tarik | 25% | 4 | 1,00 | Tenang dan konsisten; hero kuat; footer terlalu lapang |
| Hierarki | 15% | 4 | 0,60 | Jalur baca jelas; dua widow dan label metrik 3 baris |
| Brand | 15% | 5 | 0,75 | Token dan ritme permukaan persis; emas hanya aksen |
| Responsif | 10% | 4 | 0,40 | 360/390 bersih; tablet 768–1279 belum dibuktikan |
| Aksesibilitas | 10% | 4 | 0,40 | Target 44 px, alt, fokus; sisa ARIA warisan + inisial pudar |
| Porting | 5% | 4 | 0,20 | Token bersih, tapi ini layout terpisah, bukan stylesheet responsif |
| **Total** | 100% | | **4,35 / 5** | |

Gate: struktur 5/5 ✓ · aksesibilitas 4 ≥3 ✓ · total 4,35 ≥3,8 ✓

**Copy fidelity: 0 penyimpangan.** 6 langkah, 6 layanan, 3 studi kasus (klien
diulang 3×), 4 tim, 3 artikel, 5 mitra, 12× "Pelajari Lebih Lanjut", 3×
"Klien: PT Nusantara Manufaktur". H1 dipecah `<strong>` + `<br>` setelah
"Terstruktur," persis seperti A. Tidak ada section, angka, atau tautan karangan;
tidak ada `href="#"`.

**Struktur: 5.** Semua aturan tumpukan dipatuhi: hero satu kolom dengan gambar
**di bawah** metrik, metrik tetap satu baris, metode 6 baris tanpa sticky,
layanan satu kolom dengan hairline horizontal saja, tiga kasus bertumpuk,
tim 2×2, wawasan bertumpuk, CTA terpusat, footer satu kolom. Tidak ada item
yang dipotong atau diganti "Lihat semua".

**Yang terukur di 390:** hero 1.309 px · metode 1.124 · layanan 1.763 · kasus
1.747 · tim 744 · wawasan 1.621 · CTA 412 · footer 1.447. Tombol 350×48,
menu 44×44, tautan footer 44 px. Gambar 350×438 (hero), 350×233 (kasus 3:2),
350×197 (artikel 16:9). Tidak ada elemen melewati 390.

## Catatan (maks. 5)

1. **[SEBAIKNYA] Dua widow, bukan satu.** Hero H1 36 px/41 di 390 memecah jadi
   `Pembiayaan Proyek` / `yang Terstruktur,` / `Tidak Hanya Produk` / `Keuangan.`
   — baris terakhir satu kata; di 360 jadi 5 baris. CTA H2 30 px/36 memecah
   `Siap struktur` / `pembiayaan proyek` / `Anda?` — widow yang lebih terlihat.
   Perbaikan saat porting: `text-wrap: balance` + `<br>` manual setelah "Hanya"
   dan sebelum "pembiayaan" di CTA. Bukan alasan generate ulang.

2. **[SEBAIKNYA] Label metrik 3 baris.** Di 390 kolom 127/96/127 px; label 10 px
   dengan line-height 13 px, sehingga "Bank & Institusi Mitra" dan "Tingkat
   Persetujuan Pengajuan" jadi 39 px (3 baris). Prompt meminta maksimal 2.
   Perbaikan: tiga kolom `1fr` sama lebar, atau label 9,5 px + letter-spacing
   0,06em; jaga padding 10 px dari hairline.

3. **[SEBAIKNYA] Footer terlalu tinggi.** Tautan 44 px + gap grup 40 px membuat
   footer 1.447 px — 14% dari seluruh halaman. Target sentuh 44 px **jangan**
   diturunkan; yang dirapatkan gap antar-grup (28–32 px) dan padding vertikal
   di dalam 44 px. Target footer ±1.150 px.

4. **[WAJIB saat porting] Ini layout terpisah, bukan versi responsif.**
   `mobile.html` tidak punya media query dan memakai kelas berbeda
   (`hero-stack`, `methodology-list`, `case-stack`), plus header tanpa nav.
   Jangan menempel dua file; tulis satu stylesheet responsif dan satu partial
   header/footer dengan breakpoint. Sisa warisan: `aria-haspopup="true"` di
   tombol menu, dan language switcher mobile tidak punya label grup — bungkus
   `nav aria-label="Pemilih bahasa"`.

5. **[SEBAIKNYA] Inisial tim masih 1,3:1** (`#CFCBBD` di `#F3F0E8`) — frame
   terbaca sebagai kotak kosong, sama seperti A. Naikkan ke `#A8A18C` untuk
   mockup; produksi memakai foto asli.

## Yang sudah benar (kunci)

- Ritme navy → putih → ivory → putih → ivory → putih → navy, tanpa hairline
  pemisah antar-section.
- Hero: eyebrow emas, H1 36 px, subheadline 26 kata, dua tombol **350×48 penuh**,
  metrik berhairline, gambar 4:5 di bawah metrik, strip mitra menutup hero.
- Metode bernomor dengan judul sebaris, bukan kartu.
- Layanan satu kolom: hanya hairline horizontal, ikon outline 20 px, tanpa kotak.
- Kasus: gambar 3:2 → label klien emas → judul → ringkasan → tautan.
- Tim 2×2, frame 1:1, tanpa wajah AI dan tanpa ikon sosial.
- Wawasan 3 kartu bertumpuk, 16:9, tanpa tanggal di home.
- CTA satu tombol emas penuh; footer satu kolom tanpa tautan wrap.
- Fokus keyboard terlihat di terang dan gelap (`:focus-visible` emas).
- 0 script di ekspor; menu mobile adalah state statis — perilaku buka/tutup
  diambil dari chrome C saat porting.

## Keputusan

**APPROVE.** Home beku sebagai style anchor: A 4,25 + B 4,35. Tidak ada ronde
Stitch tambahan untuk Home. Semua catatan di atas deterministik dan dikerjakan
di Blade.