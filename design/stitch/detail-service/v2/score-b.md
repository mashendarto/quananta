# Score — Detail Layanan v2 (ronde 2, delta)

**Status: BELUM DISETUJUI — ronde 2 dari 3.** Satu penyimpangan copy tersisa
(subheadline CTA band). Skor indikatif **4,46**; dengan string itu diperbaiki
hitungannya menjadi **4,56**. Ronde 3 hanya perlu satu penggantian teks.

Tanggal: 9 Desember 2026
Prompt: `design/prompts/service-detail-v2.md`
Artefak: `./desktop.html`, `./desktop.render.html`, `./report.json`,
`./measure-2.json`, `./probe.json`, `./render-1440.jpg` … `./render-390.jpg`,
`./crop-footer.png`, `./measure.mjs`, `./measure-2.mjs`, `./probe.mjs`,
`./probe2.mjs`.

## Hasil pengukuran

| Metrik | Target | Ronde 1 | Ronde 2 |
|---|---|---|---|
| `scrollWidth` 390 / 360 | = viewport | 552 / 552 | **390 / 360** ✓ |
| H1 390 | 36 px | 40 px | **36 px** ✓ |
| H1 1024 / 1440 | 48 / 56 | 48 / 56 | 48 / 56 ✓ |
| Intro hero | 58ch, ≤2 baris | 743 px, 3 baris | **743 px, 1 baris** ✓ |
| Kolom prosa 1440 | 773 px (8 kolom) | 697 px | **773 px** ✓ |
| Karakter/baris (badan 19 px) | ≤68 | 61,4 | **66,0** ✓ |
| Karakter/baris (standfirst 22 px) | — | — | 74,7 (lihat catatan 2) |
| Rail 1024 | 4 kolom | 4 kolom | 4 kolom ✓ |
| Blok badan | 2p + H2 + 1p + 3li | 7p + 2H2 + 3H3 + 4li | **tepat** ✓ |
| Kembali (2 tempat) | "← Kembali ke layanan" | "← Semua Layanan" | ✓ |
| Share | LinkedIn + X | LinkedIn + Salin tautan | ✓ |
| Tombol rail + band | "Konsultasi Gratis" | "Hubungi Kami" | ✓ |

Tinggi halaman turun dari 4.265 ke **3.083 px** karena badan tulisan sekarang
pendek. Section: hero 489, `rich-content` 752, studi kasus 709, CTA band 426.

## Skor indikatif

| Dimensi | Bobot | Nilai | Kontribusi | Catatan |
|---|---|---|---|---|
| Struktur | 20% | 4,5 | 0,90 | Blok badan, urutan, rail, kartu semua tepat; satu string CTA salah |
| Daya tarik | 25% | 4,5 | 1,13 | Standfirst memberi bobot kedua; kolom rata kanan kini menyatu |
| Hierarki | 15% | 4,25 | 0,64 | CTA band patah 2 baris dengan "Anda?" sendirian (118 px) |
| Brand | 15% | 4,5 | 0,68 | Token persis, chrome identik byte, garis rambut & emas konsisten |
| Responsif | 10% | 4,5 | 0,45 | Overflow hilang; rail menumpuk; kartu 2-up di 768, 1-up di 390 |
| Aksesibilitas | 10% | 4,5 | 0,45 | `Bagikan di …` ada, tanpa tombol clipboard, target 44 px, fokus utuh |
| Porting | 5% | 4,5 | 0,23 | Section bersih; `100vh` + CSS ganda + gambar hotlink dibersihkan |
| **Total** | 100% | | **4,46 / 5** | Tanpa perbaikan copy. Dengan struktur 5/5 → **4,56** |

## Penyimpangan yang tersisa

**Subheadline CTA band masih karangan ronde 1.**

- Sekarang: "Tim penasihat kami mendampingi direksi keuangan dan komite investasi
  dalam merancang fasilitas kredit yang selaras dengan siklus proyek."
- Kanonik (`lang/id/site.php` → `cta-band.subheadline`): "Jadwalkan konsultasi gratis
  dengan tim ahli Quananta dan dapatkan skema pembiayaan yang sesuai untuk bisnis
  Anda."

Ini kelalaian prompt ronde 2 — CHANGE 8 hanya menyebut headline dan tombol, tidak
subheadline, jadi teks karangan ronde 1 bertahan. Bukan pembangkangan Stitch.

## Dua catatan untuk port (tidak perlu ronde baru)

1. **CTA band 1440 patah jelek.** H2 40 px dalam 720 px memecah menjadi
   "Siap struktur pembiayaan proyek" (641 px) + "Anda?" (118 px). Di 390 juga
   3 baris dengan "Anda?" sendirian (88 px); di 768 justru pas 1 baris.
   Rekomendasi: beri H2 ukurannya sendiri, `max-width: 820px` di ≥1025, sehingga
   38 karakter itu duduk satu baris (770 px). Subheadline tetap 56ch/720.
   Alternatif yang sudah dipakai Home (`heading_line1` + `<br>` sebelum
   "pembiayaan") tidak menyelesaikan 390 karena "pembiayaan proyek Anda?" masih
   380 px di kolom 342 px.
2. **Standfirst 74,7 karakter/baris di 1440.** Bukan cacat: ia memakai kolom yang
   sama dengan badan (773 px) dan ukurannya lebih besar, jadi karakter per baris
   otomatis lebih banyak. Dibiarkan agar tepi kanan lead dan badan tetap rata.
   Batas 68 karakter berlaku untuk badan 19 px (terukur 66,0).
   Di ≤768 standfirst masih 22 px padahal spesifikasi menyebut 20 px — selisih yang
   bisa diputuskan saat porting (22 px terbaca baik dengan badan 18 px).

## Koreksi atas catatan saya di ronde 1

- **"Rail 1024 ≈ 3 kolom" salah.** Rail memang `grid-column: 1 / span 4`; lebarnya
  293 px karena 528 dari 976 px habis untuk gutter. Tidak ada yang perlu diperbaiki.
- **"3 paragraf sebelum H2" salah.** Spesifikasi asli (`service-detail-v1.md`
  §SECTION 2) memang 2 paragraf → H2 → 1 paragraf → 3 butir. Ekspor ronde 2 sudah
  tepat, dan prompt ronde 2 sudah dikoreksi (`service-detail-v2.md`).
- **Kesan "prosa justified" dan "paragraf terakhir rata tengah" di ronde 1 salah.**
  Keduanya artefak screenshot kecil; render penuh menunjukkan `text-align: left`.

## Ronde 3 (satu perubahan)

Ganti satu paragraf di `cta-band` dengan string kanonik di atas. Kalau sekalian
mau membereskan catatan 1, tambahkan `max-width: 820px` pada H2 band di ≥1025.
Tidak ada perubahan lain — ekspor ronde 2 disimpan sebagai pembanding.