# Chrome v1 — Porting Notes (WAJIB)

Daftar ini adalah **satu-satunya** sumber kebenaran saat membangun header/footer di
Blade. Semua catatan review A–D sudah dikonsolidasikan di sini; kalau sebuah poin
tidak ada di file ini, poin itu tidak wajib.

Referensi yang disetujui:

| Layar | File | Nilai |
|---|---|---|
| A — desktop 1440 | `desktop.html` | 4,25 |
| B — mobile 390 tertutup | `mobile-closed.html` | 4,40 |
| C — mobile 390 menu terbuka | `menu-open.html` | 4,50 |
| D — desktop dropdown | `dropdown.html` | 4,25 |

---

## 1. Footer — kolom tidak boleh wrap

```css
/* sekarang: 2fr repeat(4, 1fr) -> kolom Layanan sempit, 4 tautan wrap */
.footer-grid {
  grid-template-columns: 1.7fr 1.6fr 1fr 1fr 1.1fr;
  gap: 32px;
}

.footer-link,
.footer-text-item {
  line-height: 1.45;   /* sekarang 2.2 */
  padding: 5px 0;
}
```

Berlaku desktop dan tablet. Di mobile (satu kolom) tetap `line-height: 1.45`;
`gap: 40px` antar kelompok dipertahankan. Tanpa accordion.

## 2. Buang semua tinggi viewport hasil ekspor

| Selektor | Nilai sekarang | Ganti |
|---|---|---|
| `.page-shell` | `min-height: 1024px` / `884px` | `min-height: 100vh` lalu `100dvh` |
| `.mobile-menu-overlay` | `height: 884px` | `height: 100dvh` |
| `.overlay-nav-scroll` | — | tambah `min-height: 0` |

Tanpa ini: CTA menu mobile tidak terjangkau di ponsel 844 px, dan overlay tidak
menutup layar di ponsel besar.

## 3. Scroll lock bersyarat, bukan global

Ekspor C memakai `html, body { overflow: hidden; height: 100% }`. Jangan dibawa.
Kunci scroll hanya saat overlay terbuka:

```css
body.menu-open { overflow: hidden; }
```

Class ditambah/dihapus Alpine saat buka/tutup.

## 4. Breakpoint <1024 belum ada

Ekspor hanya menangani 1440 dan 390. Implementasi wajib menambahkan:

| Lebar | Header | Navigasi |
|---|---|---|
| ≥1024 | 88 px | nav inline + CTA |
| 768–1023 | 72 px | nav disembunyikan, tombol menu 44×44 |
| <768 | 64 px | tombol menu; language switcher masuk overlay |

Hapus aturan `flex-wrap` pada header dan nav di `@media (max-width: 768px)` — itu
yang membuat header pecah di tablet.

## 5. ARIA

1. Tombol menu: `aria-controls="mobile-navigation"` + `aria-expanded` dinamis.
2. Buang `aria-haspopup` dari tombol menu **dan** dari ketiga trigger dropdown/akordeon.
3. Akordeon "Wawasan" dan "Tentang" di overlay butuh `aria-controls` + id submenu
   yang stabil, seperti "Layanan".
4. Language switcher: `role="group"` + label **"Pemilih bahasa"** (bukan "Pilihan bahasa").
5. Overlay: `role="dialog"`, `aria-modal="true"`; latar diberi `inert` +
   `aria-hidden="true"` selama terbuka.
6. Label nav mobile: **"Navigasi utama (seluler)"** (bukan "Navigasi seluler").
7. Focus trap di dialog, ESC menutup, fokus kembali ke tombol menu setelah tutup.
8. Fokus terlihat: outline 2 px `#7A6608`, offset 2–4 px, di terang dan gelap.

## 6. Dropdown desktop

1. Hapus item ketiga "Studi Kasus" dari dropdown **Tentang**. Kontrak: Tentang Kami, Tim.
2. Tutup zona mati 8 px: bungkus panel dengan `padding-top: 8px` (panel di dalam,
   shadow di panel), atau beri jeda tutup 150 ms pada handler hover.
3. Perilaku: hover delay 120 ms **dan** klik/Enter/Space; ESC menutup dan
   mengembalikan fokus; Tab keluar menutup; hanya satu terbuka.
4. Hapus class demo `nav-dropdown-link--hovered` dari markup; biarkan hanya `:hover`.
5. Panel: 320 px, ivory, radius 2 px, padding `12px 0`, item 44 px — pertahankan.

## 7. Navigasi: logika aktif berubah

Nav sekarang 5 item + CTA. Tim dan Blog pindah ke dropdown, jadi `routeIs()` di
`partials/header.blade.php` harus diperbarui:

| Item | Aktif bila |
|---|---|
| Beranda | `home` |
| Layanan | `services.*` / `service.show` (trigger ikut aktif) |
| Studi Kasus | `case-studies.*` |
| Wawasan | `blog.*` termasuk kategori/tag/detail |
| Tentang | `about` **dan** `team` |
| CTA Hubungi Kami | `contact` (tombol, bukan item nav) |

Language switcher harus mempertahankan halaman aktif (bukan selalu ke beranda).

## 8. Aset & token

1. Wordmark sementara = teks Merriweather 700 (22 px desktop / 18 px mobile,
   tracking 0.06em). Bukan gambar, bukan logo karangan.
2. `logo-white.svg` dan `logo-gold.svg` **dilarang dipakai** (huruf hilang).
   Lockup horizontal final dibutuhkan sebelum rilis, bukan sebelum porting.
3. Dark mode: latar `#0B1120`, hairline `#24324D`, teks `#F1F5F9`, CTA terbalik
   (ivory di atas navy). Logo light wajib ada saat itu.
4. Font: buang Google Fonts CDN, pakai Merriweather + Figtree self-host yang sudah
   ada di `resources/css/app.css`.
5. Semua tautan memakai `localized_route()`, bukan path hardcoded. Tidak ada `href="#"`.
6. Copyright satu titik: `© 2026 Quananta. Hak cipta dilindungi undang-undang.`
7. Ikon sosial tidak dipasang sampai URL asli tersedia.

## 9. Checklist sebelum chrome dianggap selesai di Blade

- [ ] Footer: tidak ada tautan wrap di 1024, 1280, 1440.
- [ ] Tidak ada tinggi viewport hardcoded di mana pun.
- [ ] Halaman bisa di-scroll saat menu tertutup.
- [ ] Menu overlay menutup layar penuh di 390×844 dan 390×1200.
- [ ] Nav hilang di <1024, tombol menu muncul, header 72/64 px.
- [ ] Dropdown "Tentang" hanya 2 item.
- [ ] Hover + keyboard pada dropdown bekerja tanpa kedip.
- [ ] Tab tidak bisa keluar dari dialog yang terbuka.
- [ ] `aria-current` benar untuk Tim dan Blog (lewat dropdown Tentang/Wawasan).
- [ ] Dark mode: logo light, kontras ≥4.5:1, CTA terbalik.
- [ ] Tidak ada horizontal scroll di 360, 390, 768, 1024, 1440.
- [ ] Lighthouse accessibility ≥95, tanpa pelanggaran axe serious/critical.