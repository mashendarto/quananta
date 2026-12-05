# Audit kegagalan login admin — 5 Desember 2026

> Status setelah perbaikan: akun `admin@quananta.com` dan role admin sudah disediakan pada database lokal melalui `LocalAdminSeeder`. Login HTTP ke dashboard (200), persistensi sesi, logout, dan pengalihan tamu telah diverifikasi dengan remember-me aktif maupun nonaktif. Sebanyak 48 tes terkait lulus (118 assertions), dan Pint lulus. Seeder sekarang dapat diulang tanpa menimpa password/profil, hanya berjalan pada environment local/testing, dan dokumentasi kredensial sudah diselaraskan. Isi audit di bawah merekam kondisi sebelum perbaikan.

## Kesimpulan

Login `admin@quananta.com` gagal karena akun tersebut tidak ada di database aktif PostgreSQL `quananta`. Database hanya memiliki satu pengguna, `test@example.com`, tanpa role. Tabel `roles` dan `model_has_roles` kosong. Karena itu, sekadar mengganti password atau membuat pengguna tanpa memberikan role belum cukup untuk membuka dashboard.

Dokumentasi `RESUME_PROMPT.md:13` menyebut akun demo `admin@quananta.test`, tetapi akun ini juga tidak ada. Mengganti domain `.com` menjadi `.test` tidak menyelesaikan kondisi saat audit.

Audit mencakup kode, konfigurasi runtime, data akun/role, database SQLite alternatif, rute/middleware, form, log, reproduksi HTTP, dan tes terkait. Tidak ada perubahan kode aplikasi, akun, password, role, atau migrasi. Permintaan HTTP audit menghasilkan aktivitas sesi/cache/log normal; tes menggunakan SQLite in-memory terpisah.

## Temuan utama

### 1. Penghalang langsung: akun admin tidak tersedia

- Koneksi runtime: `pgsql`, database `quananta`, environment `local`.
- Jumlah pengguna: 1.
- Pengguna: `test@example.com`, ID 1, `created_at` tersimpan `2026-12-05 16:26:58`.
- Pencarian tepat `admin@quananta.com` dan `admin@quananta.test`: tidak menghasilkan baris.
- `AuthController.php:34` memanggil `Auth::attempt()` dengan email/password dari form. Akun yang tidak ditemukan membuat autentikasi gagal dan menghasilkan pesan validasi generik pada baris 36.
- Tidak ada hash password akun admin yang dapat dibandingkan karena akunnya tidak ada. Bukti ini tidak menunjukkan adanya password admin yang salah atau rusak.

### 2. Penghalang berikutnya: role belum tersedia

- Jumlah role: 0; jumlah penugasan role: 0.
- `app/Http/Middleware/Admin.php:24` mewajibkan role `admin` atau `editor`.
- Pengguna dengan kredensial benar tetapi tanpa role dapat melewati autentikasi, lalu ditolak `403` ketika membuka dashboard.
- Perbaikan perlu membuat role untuk guard `web` dan menghubungkannya ke akun admin, bukan hanya menambahkan email/password.

### 3. Seeder tidak menyediakan akun admin

- `database/seeders/DatabaseSeeder.php:18` hanya membuat `Test User` dengan email `test@example.com` menggunakan factory.
- Seeder tidak membuat role maupun memberikan role kepada pengguna.
- `database/factories/UserFactory.php` menentukan password default factory, tetapi tidak membuat akun sebelum factory dijalankan dan tidak memberi hak admin.
- Tidak ditemukan seeder lain yang menyediakan akun admin di direktori seeders.
- Menjalankan seeder saat ini bukan perbaikan; penggunaan `create()` dengan email unik tetap juga membuatnya tidak aman untuk dijalankan berulang tanpa penanganan duplikasi.

### 4. Dokumentasi dan lingkungan tidak konsisten

- `RESUME_PROMPT.md:13` menyatakan akun demo `.test` tersedia, sementara data runtime tidak mendukung pernyataan itu.
- Rencana awal menyebut SQLite untuk pengembangan, tetapi runtime saat audit memakai PostgreSQL.
- File `database/database.sqlite` juga diperiksa baca-saja: tabel pengguna dan role ada, tetapi keduanya kosong.
- Tidak ada bukti cukup untuk menyimpulkan siapa atau proses apa yang menghapus/mengganti data sebelumnya. Waktu pembuatan pengguna dan log lama bukan bukti bahwa pengujian menghapus database lokal.

## Verifikasi alur HTTP dan konfigurasi

Percobaan dilakukan dengan cookie jar baru, token CSRF dari halaman login, dan satu pengiriman kredensial yang dilaporkan pengguna.

| Pemeriksaan | Hasil |
| --- | --- |
| Server port 8000 | Proses PHP menggunakan direktori `Quananta/app/public` |
| GET `/admin/login` | HTTP 200 |
| Action form yang dirender | `http://localhost:8000/admin/login` |
| Pengiriman kredensial `.com` | Kembali ke halaman login; pesan kredensial salah tampil |
| Nilai email setelah gagal | Dipertahankan pada form |
| GET `/admin/dashboard` setelah gagal | Dialihkan kembali ke login |
| Guard/provider | `web`, driver session, Eloquent `App\Models\User` |
| Session | Driver database, lifetime 120 menit, path `/`, domain null, SameSite lax |
| Cookie secure | Null; tidak dikonfigurasi wajib HTTPS |
| APP_KEY | Tersedia; nilainya tidak dicetak |
| Cache konfigurasi/rute | Keduanya tidak aktif |

Reproduksi mencapai validasi kredensial dan mempertahankan pesan error melalui sesi. Tidak ditemukan error CSRF 419, throttle 429, atau server 500 pada percobaan ini. `APP_URL` runtime bernilai `http://localhost`, tetapi form pada request nyata menggunakan port 8000 dengan benar; ini bukan penyebab kegagalan yang direproduksi.

Log memuat error historis pada halaman layanan dan template email. Error tersebut tidak membuktikan masalah pada login ini. Error koneksi `Operation not permitted` sekitar audit berasal dari pembatasan sandbox saat probe CLI pertama; koneksi berhasil setelah akses lokal diizinkan.

## Temuan tambahan

1. **Checkbox “Ingat saya” tidak efektif saat tidak dicentang.** `resources/views/admin/auth/login.blade.php:15` memiliki hidden input `remember=1`, sementara baris 47–50 memiliki checkbox bernama sama. Ketika checkbox tidak dicentang, hidden input tetap mengirim `1`, sehingga controller mengaktifkan remember-me. Ini terpisah dari penyebab login gagal. Perbaikan: hilangkan hidden input atau gunakan nilai default `0`, dengan checkbox bernilai `1`.
2. **Percobaan berulang dapat menambahkan blokir sementara.** POST login memakai `throttle:5,1` di `routes/web.php`. Percobaan keenam dalam jendela pembatasan dapat menerima 429. Ini tidak teramati pada reproduksi audit dan bukan penyebab akun tidak ditemukan.
3. **Cakupan tes belum memvalidasi kesiapan akun hasil seeding.** Tes membuat pengguna/role sendiri. Tes login sukses mengecek autentikasi dan redirect, sedangkan akses dashboard diperiksa terpisah menggunakan `actingAs`. Tidak ada tes yang menjalankan seeder lalu login sebagai akun admin yang didokumentasikan dan mengikuti redirect sampai dashboard.

## Pengujian

Perintah berikut dijalankan dengan database SQLite in-memory, tanpa mengubah PostgreSQL lokal maupun database tes PostgreSQL:

```sh
cd app
DB_CONNECTION=sqlite DB_DATABASE=:memory: DB_URL='' ./vendor/bin/pest tests/Feature/Admin/AuthTest.php tests/Feature/Admin/MiddlewareTest.php tests/Feature/Admin/AdminLayoutTest.php
```

Hasil: **41 tes lulus, 78 assertions**. Ini mendukung bahwa autentikasi dan otorisasi bekerja ketika fixture akun/role tersedia. Ini bukan pengujian seluruh aplikasi, bukan pengujian browser interaktif, dan tidak membuktikan login admin di PostgreSQL berhasil karena akun admin belum tersedia.

## Perbaikan yang diperlukan

1. Sediakan akun admin lokal dengan alamat yang disepakati, buat role `admin` untuk guard `web`, lalu berikan role itu kepada akun tersebut. Kredensial demo yang diminta hanya untuk lingkungan lokal.
2. Buat proses provisioning/seeder admin yang dapat dijalankan berulang tanpa duplikasi dan tanpa mereset password akun yang sudah ada secara tidak sengaja.
3. Selaraskan dokumentasi akun demo dan database pengembangan dengan konfigurasi sebenarnya.
4. Tambahkan tes seeding dan login sampai dashboard, termasuk pengulangan seeder serta pemeriksaan role.
5. Perbaiki default remember-me dan uji kondisi checkbox dicentang/tidak dicentang.

Setelah perbaikan, verifikasi ulang melalui HTTP: login akun admin → dashboard 200 → logout → dashboard kembali mengarah ke login. Audit ini tidak menjalankan provisioning atau reset database.
