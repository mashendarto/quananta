# Score — Chrome v1 (C: mobile 390, menu overlay terbuka)

Tanggal: 8 Desember 2026
Sumber: HTML hasil Stitch (paste) + screenshot 390
Bukti render ulang: `./render-c-390x844-compare.png` (as-exported vs fix, 390×844)
Artefak bersih: `./menu-open.html`

## Skor

| Dimensi | Bobot | Nilai | Kontribusi | Catatan |
|---|---|---|---|---|
| Struktur | 20% | 5 | 1,00 | Semua elemen C ada; 5 baris bernomor; Layanan terbuka dengan 7 item |
| Daya tarik | 25% | 5 | 1,25 | Layar terbaik sejauh ini: daftar editorial bernomor, serif 24 px, emas sebagai penanda |
| Hierarki | 15% | 4 | 0,60 | Urutan jelas; blok bawah menempel terlalu rapat pada baris terakhir |
| Brand | 15% | 5 | 0,75 | Token sama dengan A/B; emas hanya di indeks, garis submenu, underline aktif |
| Responsif | 10% | 3 | 0,30 | `height: 884px` membuat CTA terpotong di 844 dan menyisakan celah di 1200 |
| Aksesibilitas | 10% | 4 | 0,40 | `role=dialog`, `aria-modal`, `inert` pada latar; wiring `aria-controls` belum lengkap |
| Porting | 5% | 4 | 0,20 | Markup bersih dan mudah di-Alpine; dua artefak tinggi fixed |
| **Total** | 100% | | **4,50 / 5** | |

Gate: struktur 5/5 ✓ · a11y ≥3 ✓ · total ≥3,8 ✓
Copy fidelity: **2 penyimpangan label a11y**, keduanya tidak terlihat di UI:

1. `aria-label="Navigasi seluler"` — kontrak: "Navigasi utama (seluler)".
2. `aria-label="Pilihan bahasa"` — kontrak: "Pemilih bahasa" (+ butuh `role="group"`).

## Keputusan

**APPROVE.** Chrome lengkap: A (desktop), B (mobile tertutup), C (menu terbuka).
Satu cacat fungsional nyata (catatan 1) diperbaiki saat porting, bukan generate ulang.

## Bukti cacat tinggi (catatan 1)

Dirender ulang di 390×844 (iPhone 14) dan 390×1200:

| Viewport | Perilaku as-exported | Penyebab |
|---|---|---|
| 390×844 | CTA "Hubungi Kami" terpotong ±40 px di bawah layar dan **tidak bisa dijangkau** karena `body { overflow: hidden }` | overlay 884 px > viewport 844 px |
| 390×1200 | Overlay berhenti di 884 px, menyisakan ±316 px putih di bawahnya | overlay 884 px < viewport |

Angka 884 px adalah tinggi viewport Stitch saat generate, dibekukan ke CSS. Bukan desain.

## Catatan (maks. 5)

1. **[WAJIB] `.mobile-menu-overlay { height: 884px }` → `height: 100dvh`.**
   Tambahkan juga `min-height: 0` pada `.overlay-nav-scroll` agar blok bawah tetap
   terpaku di dasar layar saat daftar panjang dan area tengah yang men-scroll.
   Tanpa ini, CTA tidak bisa dijangkau di ponsel 844 px dan overlay tidak menutup
   layar di ponsel besar. Bukti: `render-c-390x844-compare.png` (kiri rusak, kanan benar).

2. **[WAJIB] `html, body { overflow: hidden; height: 100% }` tidak boleh global.**
   Di ekspor ini scroll halaman dikunci permanen — kalau CSS-nya dibawa apa adanya,
   halaman tidak bisa di-scroll sama sekali saat menu tertutup. Saat porting:
   kembalikan `overflow` normal, lalu kunci lewat class (mis. `body.menu-open`)
   yang ditambah/dihapus Alpine saat overlay dibuka/ditutup.

3. **[WAJIB] Wiring ARIA tombol menu belum lengkap.**
   Tombol pembuka tidak punya `aria-controls` (kontrak: `mobile-navigation`), dan
   `aria-haspopup="true"` salah pakai karena overlay bukan widget `menu`. Tombol
   akordeon "Wawasan" dan "Tentang" juga belum punya `aria-controls` — hanya
   "Layanan" yang punya. Saat diimplementasikan, ketiganya perlu id submenu yang
   stabil, dan pemicu harus memakai `aria-expanded` saja.

4. **[SEBAIKNYA] Dua label aksesibilitas disamakan dengan kontrak.**
   "Navigasi seluler" → "Navigasi utama (seluler)"; "Pilihan bahasa" →
   "Pemilih bahasa" dan beri `role="group"` pada pembungkusnya (div dengan
   `aria-label` tanpa role tidak andal diumumkan).

5. **[SEBAIKNYA] Perilaku yang belum bisa digambar statis — kerja Alpine.**
   Focus trap di dalam dialog, ESC menutup, dan fokus kembali ke tombol menu setelah
   tutup. Animasi 150 ms fade + 4 px translate, dan versi instan untuk
   `prefers-reduced-motion`. Di mockup ini semuanya belum ada; jangan dianggap selesai.

## Yang sudah benar (kunci, jangan diubah)

- Top bar 64 px: wordmark + tombol tutup 44×44, hairline bawah.
- 5 baris bernomor 01–05, Merriweather 24 px, hairline antar baris.
- "Beranda" aktif: weight 700 + `aria-current="page"`.
- "Layanan" terbuka sebagai akordeon inline (bukan dropdown mengambang), submenu
  Figtree 16 px menjorok 44 px dengan garis kiri emas — persis kontrak.
- Blok bawah: email + telepon, `ID / EN` dengan ID aktif bergaris emas, CTA
  selebar panel 48 px navy.
- Latar halaman diberi `inert` + `aria-hidden="true"` saat overlay terbuka.
- Tanpa kartu, gambar, ikon dekoratif, atau item menu karangan.