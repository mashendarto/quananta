# Score — Tim v1

Tanggal: 10 Desember 2026
Prompt: `design/prompts/team-v1.md` (blok A; blok B 390 tidak dijalankan)
Artefak: `./desktop.html`, `./measure.mjs`, `./report.json`, `./axe.mjs`,
`./render-1440.png` … `./render-360.png`, `./dialog-open.png`.

Breakpoint diperiksa: 1440 / 1280 / 1024 / 768 / 390 / 360.
Layar yang dinilai: desktop 1440 (blok A). Nilai 1024/768/390 di bawah adalah
perilaku responsif bawaan ekspor Stitch, bukan hasil blok B.

Catatan render: halaman tidak memuat satu pun gambar; satu-satunya aset luar
adalah Google Fonts, jadi `desktop.html` bisa diukur apa adanya. Dialog dibuka
lewat skrip ekspor untuk memeriksa state tersembunyi (`dialog-open.png`), tetapi
tidak masuk komposisi yang dinilai.

## Ringkasan

Tiga section sesuai urutan inventaris §10: `page-hero`, `team-grid`, `cta-band`.
Empty state ada di dalam grid dengan atribut `hidden`; dialog profil ada di
markup dengan state tertutup. Tidak ada section tambahan, tidak ada `href="#"`,
tidak ada tautan LinkedIn (data demo tidak punya URL), dan tidak ada satu pun
wajah atau siluet. Header hanya berbeda pada state aktif nav ("Tentang"
semibold + garis emas 2 px, "Tim" di dropdown membawa `aria-current="page"`).
Tinggi halaman 2.038 px di 1440.

| Pemeriksaan | Hasil |
|---|---|
| Section | 3/3 terlihat; empty + dialog tersembunyi |
| Copy antarmuka | 100% sesuai `02-copy-deck.md` §10 dan data terbit saat ini |
| Satu H1 | ya, "Tim Ahli Keuangan", 1 baris sampai 390 |
| Hero | masthead 7/5, H1 kiri, subjudul kanan rata bawah, hairline 48 px |
| Grid | 4 kolom 272 px (32/48), empat anggota, urutan Aulia · Budi · Citra · Dewi |
| Plat | 4:5, ivory-deep, border 1 px, inisial emas, tanpa foto |
| State | empty `hidden`; dialog tertutup; tombol membuka dialog 560 px |
| Overflow 360/390 | tidak ada (`scrollWidth` = viewport) |

## Pengukuran

| Metrik | Target | 1440 | 1024 | 768 | 390 |
|---|---|---|---|---|---|
| H1 | 64 / 48 / 40 / 36 | 64 px, 1 baris | 48, 1 | 40, 1 | 36, 1 |
| Subjudul | 20 px, ≤46ch | 20, 2 baris | 20, 3 | 20, 4 | 20, 2 |
| Hero | 88 + 72 | 278 px | 296 | 325 | 266 |
| Kolom grid | 4 / 2 / 1 | 272×4 | 472×2 | 344×2 | 342×1 |
| Plat | 4:5, border 1 px | 272×340 | 472×590 | 344×430 | 342×428 |
| Inisial | 48 px | 48 | 48 | 48 | 48 |
| Nama | 24 px | 24 | 24 | 24 | 24 |
| Jabatan | 15 px | 15 | 15 | 15 | 15 |
| "Lihat profil" | 44 px, sejajar | 44, sejajar (882) | 44 | 44 | 44 |
| CTA band | 88 pad, 40/48 | 380 px | 380 | 368 | 466 |
| Dialog | 560, 40 pad | 560×256 | — | — | — |
| Tinggi dokumen | — | 2.038 | 3.356 | 3.484 | 4.798 |

Jarak vertikal di 1440: hero 88 + 69 + 48 + garis 1 + 72; plate→nama 24,
nama→jabatan 6, jabatan→aksi 20, aksi 44; grid 72/112; CTA 88/88.
Keempat "Lihat profil" tepat sejajar di baris 882.

## Responsif

- 1440/1280: empat kolom 272 px, satu baris; tidak ada kartu yatim.
- 1024: dua kolom 472 px. Plat 472×590 adalah blok gambar terbesar di seluruh
  sistem — lebih besar dari kartu studi kasus 368×245. Diterima karena
  inventaris menetapkan 2 kolom di tablet dan empat orang tidak bisa dibagi
  tiga tanpa satu kartu yatim; dengan foto asli ukuran ini terbaca sebagai
  potret editorial, bukan kekosongan.
- 768: dua kolom 344 px; subjudul turun menjadi 4 baris karena ekspor masih
  memakai split 7/5 di lebar ini (port menumpuk di bawah 1025). Artefak
  breakpoint ekspor, bukan desain.
- 390/360: satu kolom; halaman 4.798 px karena empat plat 4:5 berturut-turut.
  Diterima: inventaris menetapkan 1 kolom, dan foto asli nanti yang membawa
  halaman. Tidak ada overflow di 360.
- Chrome 768/390 pada ekspor membungkus nav desktop menjadi dua baris; artefak
  ekspor Stitch (chrome beku dipakai ulang dari partial Blade). Tidak dinilai.
- CTA band di 390 memecah "Anda?" sendirian karena ekspor mengabaikan
  `heading_line1/heading_line2`. Komponen Blade yang disetujui sudah memakai
  `<br class="md:hidden">`, jadi hasil port dua baris dan tidak yatim.

Dua hal yang dibereskan saat port (CSS/markup saja, tidak mengubah struktur):

1. **Inisial tidak ikut skala plat.** 48 px tetap di plat 472 px (1024) dan
   342 px (390), sehingga monogram terlihat kecil saat plat melebar. Target:
   `font-size: clamp(48px, 17.5cqw, 88px)` dengan `container-type: inline-size`
   pada kartu, fallback 48 px. Di 1440 hasilnya tetap 48 px — layar yang
   disetujui tidak berubah.
2. **Empat tombol "Lihat profil" punya nama aksesibel identik.** Pembaca layar
   mengumumkan empat tombol yang sama tanpa tahu milik siapa. Target:
   `aria-label="Lihat profil {nama}"` per tombol; teks visual tidak berubah.

## Aksesibilitas

- axe-core penuh di 1440/1024/768/390/360: **0 violations**.
- Satu H1; empat nama sebagai H2; H2 CTA; tidak ada lompatan heading. Dialog
  memakai `aria-labelledby` + `aria-describedby`, fokus awal ke tombol tutup,
  ESC dan focus trap native `<dialog>`.
- Kontras: inisial `#7A6608` di ivory-deep `#F3F0E8` 4,94:1 (teks besar, lolos
  AA), jabatan `#5B6472` di putih 5,98:1, sub CTA `#E8E6DF` di ink 14,3:1,
  label tombol `#0F172A` di emas `#D4A843` 8,06:1.
- Target sentuh 44 px di semua lebar; focus-visible 2 px gold-text offset 2 px
  pada tombol profil, tombol tutup, nav, dan footer.
- Temuan aksesibilitas yang tidak terlihat di layar: nama tombol yang identik
  (lihat port fix 2).

## Temuan

| # | Temuan | Dampak | Tindakan |
|---|---|---|---|
| 1 | Inisial 48 px tidak ikut melebar saat plat menjadi 472 px di 1024 | Daya tarik / Responsif | Scale proporsional saat port; 1440 tetap 48 px |
| 2 | Empat tombol "Lihat profil" tanpa nama aksesibel pembeda | Aksesibilitas | `aria-label` berisi nama anggota saat port |
| 3 | Plat 472×590 di 1024 adalah blok gambar terbesar di sistem | Responsif | Diterima: 2 kolom sesuai inventaris; monogram proporsional mengurangi kekosongan |
| 4 | Halaman 390 mencapai 4.798 px karena empat plat 4:5 | Responsif | Diterima: 1 kolom sesuai inventaris; foto asli akan mengisi |
| 5 | Nav membungkus di 768/390; CTA 390 memecah "Anda?" | Artefak ekspor | Chrome beku dari partial; CTA memakai komponen yang sudah dipecah |
| 6 | Empat plat monogram identik mendominasi halaman | Daya tarik | Diterima: keadaan rilis sebenarnya sampai foto asli diunggah; bukan gambar gagal |

Tidak ada temuan yang membatalkan struktur, copy, atau kontrak visual.

## Skor

| Dimensi | Bobot | Nilai | Kontribusi | Catatan |
|---|---|---|---|---|
| Struktur | 20% | 5,0 | 1,00 | 3 section, semua slot, empty + dialog disiapkan, copy 100% |
| Daya tarik | 25% | 4,5 | 1,13 | Direktori editorial yang tenang; monogram jujur dan premium, tetapi empat plat identik adalah seluruh beban visual sampai foto datang |
| Hierarki | 15% | 4,5 | 0,68 | H1 → subjudul → plat → nama → jabatan → aksi; aksi sejajar; inisial dekoratif tidak melawan nama |
| Brand | 15% | 5,0 | 0,75 | Token tepat, hairline menggantikan bar emas, tanpa bingkai/shadow/radius, CTA identik |
| Responsif | 10% | 4,0 | 0,40 | 0 overflow 360–1440; plat 472×590 di 1024 dan skala monogram belum proporsional |
| Aksesibilitas | 10% | 4,5 | 0,45 | axe 0; heading rapi; kontras lolos; nama tombol belum unik |
| Porting | 5% | 5,0 | 0,25 | Token `:root`, `data-section`, markup kartu identik, CSS polos tanpa aset gambar |
| **Total** | 100% | | **4,65 / 5** | |

**Lolos ambang 4,5.** Rekomendasi: port sekarang, dengan dua port fix di atas
dan satu keputusan implementasi — dialog dirender per anggota (bio sudah ada di
DOM), bukan satu dialog yang diisi JavaScript seperti ekspor, supaya isi bio
tetap ada tanpa JS dan mengikuti pola Alpine halaman lama.