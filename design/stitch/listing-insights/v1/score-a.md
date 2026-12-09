# Score — Listing Wawasan v1

Tanggal: 10 Desember 2026
Prompt: `design/prompts/listing-insights-v1.md` (blok A; blok B 390 tidak dijalankan)
Artefak: `./desktop.html`, `./desktop.render.html`, `./images/`, `./measure.mjs`,
`./report.json`, `./render-1440.png` … `./render-360.png`.

Breakpoint diperiksa: 1440 / 1280 / 1024 / 768 / 390 / 360.
Layar yang dinilai: desktop 1440 (blok A). Nilai mobile 390 di bawah adalah
perilaku responsif bawaan ekspor Stitch, bukan hasil blok B.

Catatan render: `desktop.html` masih memakai hotlink Stitch untuk empat gambar.
`desktop.render.html` menggantinya dengan tiga foto Home (`insight-1..3-card.webp`)
supaya bisa diukur; alamat asli tetap tersimpan di `data-stitch-original-src`.
Karena prompt memakai foto lengkung yang sama untuk artikel unggulan dan kartu
ketiga, kedua slot itu menampilkan gambar identik. Di CMS nanti unggulan memakai
`featured_image` artikel dan kartu memakai gambar artikel lain, jadi duplikasi
ini artefak sampel, bukan cacat desain.

## Ringkasan

Lima section sesuai urutan inventaris §5: `page-hero`, `featured-post`,
`post-grid`, `pagination` (ada, `hidden`), `sidebar-taxonomy`. Tidak ada section
tambahan, tidak ada `href="#"`, tidak ada teks placeholder di luar state kosong
dan pagination yang `hidden`. Header hanya berbeda pada state aktif nav
("Wawasan" semibold + garis emas 2 px, "Semua Wawasan" `aria-current="page"`).
Tinggi halaman 3.115 px di 1440.

| Pemeriksaan | Hasil |
|---|---|
| Section | 5/5, urutan benar |
| Copy antarmuka | 100% sesuai `02-copy-deck.md` §5 dan data terbit saat ini |
| Satu H1 | ya, "Wawasan", 1 baris di semua lebar |
| Layout | 3/4 + 1/4 (`840 + 64 + 280`), sidebar sticky 96 px |
| Unggulan | foto 840×473 (16:9), judul 40 px 2 baris, ringkasan 1 baris |
| Grid | 2 kolom 400 px, 56/40 px, tiga artikel urutan CMS |
| Sidebar | 4 kategori + 6 topik berjumlah, semua 44 px |
| State | empty `hidden`, pagination `hidden`, tidak tampil |
| Overflow 360/390 | tidak ada (`scrollWidth` = viewport) |

## Pengukuran

| Metrik | Target | 1440 | 1024 | 768 | 390 |
|---|---|---|---|---|---|
| H1 | 64 / 48 / 40 / 36 | 64 px, 1 baris | 48, 1 | 40, 1 | 36, 1 |
| Kolom konten | 3/4 | 840 | 976 (penuh) | 720 (penuh) | 342 |
| Sidebar | 1/4, sticky | 280, sticky | turun ke bawah | turun | turun |
| Foto unggulan | 16:9 | 840×473 | 976×549 | 720×405 | 342×192 |
| Judul unggulan | 40 | 40, 2 baris | 40, 2 | 32, 2 | 28, 3 |
| Kartu | 2 kolom | 400×225 | 468×263 | 340×191 | 342×192 |
| Tautan "Baca" | 44 px | 44, sejajar per baris | 44 | 44 | 44 |
| Garis vertikal | 1 px | ada, 678 px tinggi | — | — | — |
| Pagination / empty | `hidden` | ya / ya | ya | ya | ya |

Jarak vertikal di 1440 tepat: hero 88/72 + garis 48, section konten 72/96,
label→foto 16, foto→judul 24, judul→ringkasan 12, ringkasan→meta 20,
meta 44 px, unggulan→grid 64, H2→kartu 40, antarbaris 56, antarkolom 40,
sidebar padding kiri 48, kategori/topik 44 px dengan jarak 12, hairline 40/40.

## Responsif

- 1440/1280: dua kolom, sticky bekerja (520 → 96 px saat digulir), tidak ada overflow.
- 1024/768: grid dan sidebar turun ke satu kolom. Kartu tetap 2 kolom (468/340).
- 390/360: satu kolom kartu, sidebar di bawah, footer satu kolom.
- Chrome 768/390 pada ekspor ini membungkus nav desktop menjadi dua baris
  ("Tentang" jatuh sendiri di 360). Itu perilaku responsif artefak Stitch, bukan
  desain: chrome beku dipakai ulang dari partial Blade saat port.

Tiga hal yang belum rapi dan akan dibereskan saat port (bukan putaran Stitch
baru, karena semuanya CSS dan sudah diukur):

1. Di 601–1024 sidebar turun selebar konten, sehingga jumlah topik duduk
   ~550 px (768) sampai ~950 px (1024) dari namanya — terbaca seperti baris
   rusak. Target: dua kolom `Kategori | Topik` berdampingan (gap 48), garis atas
   di atas pasangan, hairline dalam dihapus; jumlah tetap rata kanan per kolom.
   Di ≤600 tetap satu kolom seperti blok B.
2. Judul unggulan di 360 pecah 4 baris dengan dua baris satu kata
   ("Keputusan" / "Pembiayaan"). `text-wrap: balance` + 27 px menghasilkan
   3 baris tanpa yatim di 360; 28 px + balance sudah 3 baris di 375/390.
   Target: `clamp(27px, 7.5vw, 28px)` + `balance` di bawah 768, 3 baris di
   360–390, 4 baris hanya di 320 (di bawah lantai 360, diterima).
3. Ringkasan unggulan di 1440 hanya satu baris selebar 840 px (~99 karakter),
   melewati pedoman 65–72 karakter untuk teks baca. Target: batasi ringkasan
   (bukan judul/foto) ke 680 px sehingga menjadi dua baris.

## Aksesibilitas

- axe-core penuh di 1440/1024/768/390: **0 violations**, 37 passes.
- Dua incomplete yang sama dengan halaman detail: `aria-prohibited-attr` pada
  `.lang-switcher` (chrome beku) dan `color-contrast` pada panah "Baca →"
  (hanya glyph non-teks — kelas false-positive yang sudah dikenal).
- Satu H1; H2 "Semua Artikel"/"Kategori"/"Topik"; judul kartu H3 tanpa lompatan.
  Alt gambar = judul artikel. Pagination ber-`aria-label`.
- Kontras: emas `#7A6608` di putih 5,63:1, muted `#5B6472` 5,98:1,
  footer-muted di ink 8,12:1 — semua lolos AA.

## Temuan

| # | Temuan | Dampak | Tindakan |
|---|---|---|---|
| 1 | Sidebar turun selebar konten di 601–1024; jumlah topik jauh dari nama | Responsif | Dua kolom Kategori/Topik saat port |
| 2 | Judul unggulan 4 baris + dua baris yatim di 360 | Tipografi | `clamp(27,7.5vw,28)` + `balance` di <768 |
| 3 | Ringkasan unggulan 840 px, ~99 karakter per baris | Hierarki | Batasi 680 px saat port |
| 4 | Unggulan dan kartu ketiga memakai foto yang sama | Konten sampel | Di CMS unggulan = `featured_image`; kartu = artikel lain |
| 5 | Nav/footer 768/390 membungkus di ekspor Stitch | Artefak | Chrome beku dari partial Blade; tidak dinilai |

Tidak ada temuan yang membatalkan struktur, copy, atau kontrak visual.

## Skor

| Dimensi | Bobot | Nilai | Kontribusi | Catatan |
|---|---|---|---|---|
| Struktur | 20% | 5,0 | 1,00 | 5 section, semua slot, state empty + pagination disiapkan, copy 100% |
| Daya tarik | 25% | 4,5 | 1,13 | Masthead tipografis + foto unggulan besar; sidebar tenang; grid masih konvensional tetapi disiplin |
| Hierarki | 15% | 4,5 | 0,68 | H1 → label → 40 → 36 → 26 jelas; ringkasan unggulan terlalu lebar |
| Brand | 15% | 4,5 | 0,68 | Token tepat, emas hanya aksen teks gelap, tanpa shadow/radius |
| Responsif | 10% | 3,75 | 0,38 | 0 overflow di semua lebar; sidebar menumpuk terlalu dini dan judul 360 yatim |
| Aksesibilitas | 10% | 4,5 | 0,45 | axe 0; heading tanpa lompatan; target 44 px; dua incomplete milik chrome |
| Porting | 5% | 5,0 | 0,25 | Token `:root`, `data-section`, markup kartu identik, CSS polos tanpa JS |
| **Total** | 100% | | **4,55 / 5** | |

Gate: struktur 5/5 ✓ · aksesibilitas 4,5 ≥3 ✓ · total 4,55 ≥3,8 ✓ · ambang
proyek 4,5 ✓

## Keputusan

**APPROVE (4,55/5).** Tiga catatan responsif/tipografi diselesaikan saat port ke
Blade dan diverifikasi ulang dengan `measure.mjs` di 360/390/768/1024. Blok B
(mobile 390) tidak dijalankan: ekspor A sudah memberi layout 390 satu kolom, dan
selisih yang tersisa adalah CSS yang bisa diukur langsung di Blade — sama seperti
Detail Artikel.

Halaman ini menjadi acuan template indeks editorial: masthead navy tipografis,
satu unggulan tanpa bingkai, grid dua kolom tanpa kartu berbingkai, dan sidebar
taksonomi sticky dengan garis rambut 1 px.