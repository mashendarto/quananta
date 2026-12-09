# Score — Chrome v1 (B: mobile 390, menu tertutup)

Tanggal: 8 Desember 2026
Sumber: HTML hasil Stitch (paste) + screenshot 390
Breakpoint diperiksa: 390 (render), sisanya code review
Artefak bersih: `./mobile-closed.html`

## Skor

| Dimensi | Bobot | Nilai | Kontribusi | Catatan |
|---|---|---|---|---|
| Struktur | 20% | 5 | 1,00 | Semua elemen B ada; tidak ada nav/CTA yang bocor ke bar 64 px |
| Daya tarik | 25% | 4 | 1,00 | Bersih dan tenang; footer terasa panjang tapi tidak berisik |
| Hierarki | 15% | 4 | 0,60 | Pemisah antar kelompok footer jelas; legal bar terbaca |
| Brand | 15% | 5 | 0,75 | Token sama persis dengan A; emas hanya di rule dan garis legal |
| Responsif | 10% | 4 | 0,40 | 390 bersih, tanpa overflow; `min-height: 884px` hardcoded |
| Aksesibilitas | 10% | 4 | 0,40 | Tombol 44 px berlabel; `aria-controls` hilang, `aria-haspopup` salah pakai |
| Porting | 5% | 5 | 0,25 | CSS flat, token di `:root`, tanpa JS, mudah dipetakan ke Blade |
| **Total** | 100% | | **4,40 / 5** | |

Gate: struktur 5/5 ✓ · a11y ≥3 ✓ · total ≥3,8 ✓
Copy fidelity: **0 penyimpangan.** Semua label, urutan kolom, dan copyright identik
dengan A.

## Keputusan

**APPROVE.** Lanjut ke blok C (menu overlay terbuka).

Tidak ada yang perlu digenerate ulang. Semua catatan di bawah adalah pekerjaan
porting.

## Catatan (maks. 5)

1. **[WAJIB] Tombol menu belum terhubung ke apa pun.**
   `aria-controls` tidak ada, padahal kontrak meminta `aria-controls="mobile-navigation"`.
   `aria-haspopup="true"` juga salah di sini: overlay penuh bukan widget `menu`.
   Saat porting: `aria-controls="mobile-navigation"`, buang `aria-haspopup`,
   pertahankan `aria-expanded` dinamis, dan beri id yang sama pada panel di C.

2. **[WAJIB] `min-height: 884px` adalah artefak ekspor, bukan desain.**
   Angka itu berasal dari tinggi viewport Stitch saat generate. Di perangkat 844 px
   (iPhone 14) halaman akan memaksa scroll 40 px ekstra; di tablet 1024 px muncul
   celah putih di bawah footer. Ganti dengan `min-height: 100vh` lalu
   `min-height: 100dvh` (agar aman terhadap address bar mobile).

3. **[SEBAIKNYA] Tinggi baris tautan footer masih 2.2 di mobile.**
   Kolom Layanan punya 7 item, jadi footer di 390 menjadi ±1.250 px — hampir dua
   kali tinggi konten. Ini kelanjutan catatan 1 dari A. Target: `line-height: 1.45;
   padding: 5px 0;` (menyisakan ±100 px) dan pertahankan `gap: 40px` antar kelompok.
   Jangan pakai accordion — kontrak sudah menolaknya.

4. **[SEBAIKNYA] Dark mode belum ada di hasil Stitch mana pun.**
   Ini bukan cacat B, tetapi tercatat: A dan B hanya terang. Pemetaan gelap
   dikerjakan saat porting (`dark:` + token `#0B1120` / `#24324D` / logo light).
   Kalau kamu ingin melihatnya lebih awal, blok D bisa diperluas; kalau tidak,
   cukup diuji di Blade.

5. **[INFO] Keputusan kecil yang sudah benar dan jangan diubah.**
   Language switcher tidak muncul di bar 64 px — memang begitu kontraknya untuk
   <480 px (pindah ke dalam menu C / bar legal footer). Hamburger 2 garis 20×2 px,
   bukan 3 garis. Wordmark 18 px, bukan diperkecil lagi. Negative margin -10 px
   pada tombol menu adalah trik optik yang benar agar garis sejajar padding 20 px;
   pertahankan.

## Yang sudah benar

- Header 64 px, ivory, hairline, sticky, tanpa shadow.
- Hanya dua elemen: wordmark dan tombol menu 44×44. Tidak ada CTA atau
  language switcher yang tersisa di bar.
- Footer satu kolom, urutan brand → Layanan → Perusahaan → Wawasan → Kontak.
- Legal bar bertumpuk: copyright dulu, lalu tautan, `ID / EN` menyusul.
- Copyright satu titik; tidak ada `href="#"`; Privacy/Terms ada.
- Tanpa sosial, newsletter, gambar, atau accordion.