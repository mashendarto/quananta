# Score — Chrome v1 (A: desktop 1440)

Tanggal: 8 Desember 2026
Sumber: HTML hasil Stitch (paste) + screenshot 1440
Breakpoint diperiksa: 1440 (render), 768/1024 (code review), 390 (belum — B/C)

## Skor

| Dimensi | Bobot | Nilai | Kontribusi | Catatan |
|---|---|---|---|---|
| Struktur | 20% | 5 | 1,00 | Semua elemen A ada; tidak ada section liar; copy tepat |
| Daya tarik | 25% | 4 | 1,00 | Tenang dan profesional; belum ada momen yang khas |
| Hierarki | 15% | 4 | 0,60 | Header jelas; kolom Layanan footer mendominasi karena wrap |
| Brand | 15% | 5 | 0,75 | Token persis; emas hanya aksen; tipografi konsisten |
| Responsif | 10% | 3 | 0,30 | <1024 tidak ada hamburger; nav wrap/berpotensi overflow |
| Aksesibilitas | 10% | 4 | 0,40 | Landmark, skip link, fokus, aria-current; 2 label perlu dibetulkan |
| Porting | 5% | 4 | 0,20 | Token di :root, class semantik, JS minimal; ada artefak ekspor |
| **Total** | 100% | | **4,25 / 5** | |

Gate: struktur 5/5 ✓ · a11y ≥3 ✓ · total ≥3,8 ✓

Copy fidelity: **2 penyimpangan**, keduanya dihapus saat porting, bukan alasan tolak:

1. Dropdown "Tentang" menambah item ketiga **Studi Kasus** (kontrak: hanya Tentang
   Kami + Tim). Redundan karena Studi Kasus sudah jadi item nav utama.
2. Label a11y language switcher memakai "Pilihan bahasa" (kontrak: "Pemilih bahasa").

Tidak ada perubahan makna pada copy yang ada. Tidak ada teks lorem.

## Keputusan

**APPROVE** sebagai arah chrome. Tiga koreksi wajib diterapkan saat porting, bukan
generate ulang — semuanya deterministik (CSS / hapus satu baris markup / breakpoint),
bukan keputusan desain yang perlu diuji ulang di Stitch.

## Catatan (maks. 5)

1. **[WAJIB] Footer — kolom Layanan terlalu sempit.**
   "Structured Project Financing", "Bank Relationship Management", "Bank Instruments
   & Guarantees", "International Trade Transactions" pecah 2 baris; dengan
   `line-height: 2.2` jaraknya jadi tidak wajar dan kolom itu jauh lebih tinggi
   dari yang lain.
   Target: `grid-template-columns: 1.7fr 1.6fr 1fr 1fr 1.1fr; gap: 32px;` dan ganti
   `line-height: 2.2` menjadi `line-height: 1.45; padding: 5px 0;`.

2. **[WAJIB] <1024 — tidak ada jalur mobile.**
   Di 768–1023 nav tetap inline dan berdesakan; di ≤768 `header` menjadi
   `height: auto` dan nav wrap menjadi beberapa baris. Tidak ada tombol menu.
   Target: sembunyikan `.primary-nav` di bawah 1024, tampilkan tombol 44×44,
   tinggi header 72 px (768–1023) dan 64 px (<768). Hapus aturan wrap di 768.

3. **[WAJIB] Dropdown "Tentang" berisi item yang tidak ada di kontrak.**
   Ia menambahkan "Studi Kasus" sebagai item ketiga. Kontrak (`03-chrome-brief.md`
   §2) hanya: Tentang Kami, Tim. Karena "Studi Kasus" sudah menjadi item nav utama,
   item ini duplikat dan harus dihapus saat porting.

4. **[SEBAIKNYA] Dua label aksesibilitas.**
   `.lang-switcher` adalah `<div aria-label="Pilihan bahasa">` tanpa role; label
   pada div generik tidak andal diumumkan. Tambahkan `role="group"` dan pakai
   teks kontrak "Pemilih bahasa". Tombol dropdown memakai `aria-haspopup="true"`
   padahal panelnya bukan menu — cukup `aria-expanded` + `aria-controls`.

5. **[SEBAIKNYA] Dropdown menyimpang dari kontrak — diselesaikan di prompt D.**
   Latar putih (kontrak: ivory `#FAF8F3`), lebar 264 px (kontrak: 320 px),
   tinggi item ±40 px (kontrak: 44 px), ada divider di bawah item lead, dan hanya
   terbuka lewat klik (kontrak: hover delay 120 ms + klik + tutup saat fokus keluar).
   Jangan direvisi sekarang; blok D yang akan memaksa spesifikasi ini, dan
   implementasi Alpine saat porting yang menutup sisanya.

## Artefak ekspor (teknis, bukan desain)

HTML asli dari Stitch mengandung `<style data-stitch-css-vh="…===` tanpa penutup,
blok CSS kedua yang identik, dan entity (`&#39;`, `&#34;`) di dalam CSS. Browser
tetap merender karena blok kedua valid, tetapi file mentah tidak layak diporting.

Versi bersih disimpan di `./desktop.html` (blok rusak dibuang, entity di-decode,
CSS digabung, markup tidak diubah selain komentar penanda deviasi). Itu yang
menjadi acuan porting.

## Yang sudah benar

- Header 88 px, ivory, hairline, tanpa shadow/gradient.
- Wordmark teks; tidak ada logo karangan.
- Nav 5 item; Tim dan Blog hanya di dropdown.
- Active state memakai garis emas 2 px, bukan warna saja.
- CTA navy "Hubungi Kami", radius 2 px, 44 px.
- Footer 4 kolom tanpa duplikasi label; copyright satu titik; Privacy/Terms ada.
- Tanpa sosial, newsletter, search, gambar.
- Kontras teks aman di terang maupun navy.