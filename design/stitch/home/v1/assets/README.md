# Aset Home v1 A — referensi desain

Folder ini menampung gambar hasil unduhan dari Stitch untuk **keperluan review dan
porting**, bukan aset produksi. Jangan menautkannya langsung dari Blade.

Nama file harus persis seperti di bawah (dipakai oleh `../assets.md` dan
`../PORTING-NOTES.md`):

```
hero-office-window.jpg          4:5    hero, LCP
case-manufacturing-floor.jpg    3:2    studi kasus unggulan
case-warehouse-aisle.jpg        3:2    studi kasus 2
case-office-facade.jpg          3:2    studi kasus 3
insight-rate-cycle.jpg          16:9   artikel 1
insight-credit-review.jpg       16:9   artikel 2
insight-debt-restructuring.jpg  16:9   artikel 3
```

Aturan:

- Format `.jpg` (bukan `.jpeg`/`.png`/`.webp`), huruf kecil, tanda hubung.
- Tanpa spasi, tanpa akhiran `(1)` dari hasil unduhan berulang.
- Jangan di-crop di sini. Crop dan konversi dilakukan oleh media library.
- Kalau ada gambar yang ditolak saat kurasi, hapus dari folder ini dan catat di
  `../assets.md` — jangan biarkan file yatim.

Aset ini **tidak** dipakai produksi. Saat porting, unggah lewat panel admin
(media library) agar tersimpan di `storage/app/public/media/{id}/` beserta
konversinya; jangan menyalin manual ke `public/`.