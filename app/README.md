<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## Login admin lokal Quananta

Pastikan `.env` menggunakan `APP_ENV=local` dan koneksi database pengembangan yang benar. Lingkungan lokal saat perbaikan login memakai PostgreSQL database `quananta`; `.env.example` masih menyediakan pilihan SQLite.

Dari direktori ini, jalankan:

```sh
php artisan migrate
php artisan db:seed
php artisan serve --host=127.0.0.1 --port=8000
```

Buka `http://localhost:8000/admin/login` dengan email **admin@quananta.com** dan password awal **password**. Seeder membuat role `admin` dan `editor` untuk guard `web`, lalu memberikan role `admin` ke akun tersebut. Pengguna lain tidak dihapus. Menjalankan seeder ulang tidak menggandakan akun/role atau menimpa password dan profil yang sudah diubah.

Kredensial demo ini hanya disediakan pada environment `local` dan `testing`. Seeder tidak membuat akun demo di staging atau production, termasuk ketika dipanggil dengan `--force`.

Tes regresi login dapat dijalankan tanpa mengubah database pengembangan:

```sh
DB_CONNECTION=sqlite DB_DATABASE=:memory: DB_URL='' ./vendor/bin/pest tests/Feature/Admin/LocalAdminSeederTest.php tests/Feature/Admin/AuthTest.php tests/Feature/Admin/MiddlewareTest.php tests/Feature/Admin/AdminLayoutTest.php
```

## Testing

Seluruh suite (unit, feature, browser):

```sh
VIEW_COMPILED_PATH=$PWD/storage/framework/views ./vendor/bin/pest
```

Browser test memakai Pest Browser + Playwright:

```sh
npm install playwright && npx playwright install chromium firefox webkit
./vendor/bin/pest tests/Browser                 # Chromium (default)
./vendor/bin/pest tests/Browser --browser firefox
./vendor/bin/pest tests/Browser --browser safari  # WebKit
```

Cakupan lintas browser + viewport 320–1920 (butuh aset build):

```sh
npm run build && npm run qa:cross-browser
```

Laporan: `docs/qa/cross-browser-latest.md` + screenshot di
`docs/qa/screenshots/`. Di macOS ini Firefox butuh `CFFIXED_USER_HOME` yang
writable; harness mengaturnya otomatis. Jika menjalankan Pest `--browser
firefox` langsung, set sendiri:

```sh
CFFIXED_USER_HOME=$(mktemp -d) ./vendor/bin/pest tests/Browser --browser firefox
```

Konten demo bilingual untuk pengembangan (butuh minimal satu user):

```sh
php artisan db:seed --class=ServiceContentSeeder
php artisan db:seed --class=CaseStudyContentSeeder
php artisan db:seed --class=BlogPostContentSeeder
php artisan db:seed --class=PageContentSeeder
```

Audit konten, tautan, gambar, dan meta (68 halaman ID + EN):

```sh
npm run build && npm run qa:content
```

Laporan: `docs/qa/content-audit-latest.md`; checklist review dan klaim yang
butuh persetujuan: `docs/qa/content-review.md`.

Coverage butuh driver `pcov` atau Xdebug; tanpa driver PHPUnit berhenti
dengan "No code coverage driver is available". Batas minimum 80%:

```sh
./vendor/bin/pest --coverage --min=80
```

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com/)**
- **[Tighten Co.](https://tighten.co)**
- **[WebReinvent](https://webreinvent.com/)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel/)**
- **[Cyber-Duck](https://cyber-duck.co.uk)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Jump24](https://jump24.co.uk)**
- **[Redberry](https://redberry.international/laravel/)**
- **[Active Logic](https://activelogic.com)**
- **[byte5](https://byte5.de)**
- **[OP.GG](https://op.gg)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
