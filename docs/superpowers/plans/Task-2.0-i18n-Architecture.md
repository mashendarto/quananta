# Rencana Implementasi Task 2.0: Locale & i18n Architecture

**Gate**: 2B (Public Website — sub-gate per task)
**Status**: 🚧 In Progress
**Tanggal**: 2026-12-06
**Estimasi**: 6 jam
**Dependensi**: Gate 1C ✅ APPROVED, Gate 1.5 ✅ APPROVED

## Ruang Lingkup (sesuai MASTER_PLAN Task 2.0)

1. **Spatie Translatable pada content models** — Page, Service, TeamMember, CaseStudy, BlogPost
2. **Locale routing** — `/` (ID, default, tanpa prefix) + `/en/...` (EN)
3. **SetLocale middleware** — set locale aplikasi dari URL
4. **Language switcher component** — menggantikan stub `?lang=` di header
5. **lang/ skeleton** — `lang/id/` + `lang/en/` (site strings + validasi ID)
6. **Data migration** — bungkus data lama ke format JSON terjemahan, perlebar kolom title

## Keputusan Desain

| Keputusan | Pilihan | Alasan |
|---|---|---|
| Strategi URL | ID tanpa prefix, EN prefix `/en` (satu grup `{locale?}` + `where('locale','en')`) | ID = bahasa utama pasar; nama route tetap satu, `route('home')` tidak berubah |
| Sumber kebenaran locale | URL (bukan session/cookie) | SEO-friendly, URL dapat dibagikan, hreflang nanti di Task 3.1 |
| Slug | Tidak diterjemahkan (1 slug per model) | Sederhana; URL ID/EN identik,hindari slug ganda |
| Field translatable | title, excerpt/description/short_description, role/bio, content, full_content, content_blocks, results, meta_title, meta_description | Sesuai kebutuhan i18n MASTER_PLAN (title, excerpt, description, content) |
| `name`/`client_name` | Tidak diterjemahkan | Nama orang/klien adalah proper noun |
| Fallback locale | `id` | Konten EN kosong → tampil ID (fallback ID sesuai kebutuhan) |
| Form admin bilingual | **Di luar Task 2.0** (lanjut sebagai bagian Gate 2B — usulan Task 2.0b/2.1) | Menjaga Task 2.0 dapat direview; admin masih bisa input konten ID |

## Arsitektur

```
GET /about        → locale=id → route('about')            (tanpa prefix)
GET /en/about     → locale=en → route('about', locale=en)
GET /es/about     → 404 (where constraint gagal)
GET /{slug}       → catch-all CMS page (di dalam grup locale)
GET /en/{slug}    → catch-all CMS page versi EN
POST /contact     → contact.store (throttle:3,10) — ID
POST /en/contact  → contact.store (throttle:3,10) — EN
```

- Route publik dibungkus satu grup `Route::prefix('{locale?}')->where('locale','en')->middleware(SetLocale::class)`.
- Nama route tidak berubah → `route('home')` dll. tetap berfungsi (URL mengikuti locale aktif).
- Helper: `localized_route($name, $params, $locale)` dan `locale_url($locale)` (untuk switcher).
- Model: trait `HasTranslations` + properti `$translatable` per model.
- Migrasi: bungkus nilai lama (plain string / array) menjadi `{"id": <nilai>}`; kolom `title` diperlebar ke `text`.

## Spesifikasi Field Translatable

| Model | Kolom |
|---|---|
| Page | title, meta_title, meta_description, content_blocks |
| Service | title, short_description, full_content, meta_title, meta_description |
| TeamMember | role, bio |
| CaseStudy | title, description, results, meta_title, meta_description |
| BlogPost | title, excerpt, content, meta_title, meta_description |

## Daftar File

### Baru
- `app/Support/helpers.php` — `localized_route()`, `locale_url()`, `supported_locales()`
- `app/Support/Translations.php` — `wrap()` untuk migrasi data legacy
- `app/Http/Middleware/SetLocale.php`
- `database/migrations/2026_12_06_*_make_content_fields_translatable.php`
- `lang/id/site.php`, `lang/en/site.php`, `lang/id/validation.php`
- `resources/views/components/public/language-switcher.blade.php`
- Tests: `LocaleRoutingTest.php`, `LanguageSwitcherTest.php`, `TranslatableContentTest.php`, `TranslationsTest.php`

### Diubah
- `config/app.php` — locale/fallback `id`, tambah `supported_locales`
- `.env`, `.env.example` — `APP_LOCALE=id`, `APP_FALLBACK_LOCALE=id`
- `routes/web.php` — grup locale publik
- `bootstrap/app.php` — alias middleware `setlocale`
- `composer.json` — autoload `app/Support/helpers.php`
- 5 content models — trait `HasTranslations`
- `resources/views/publiclayouts/app.blade.php` — switcher + nav `__()`

## Kriteria Selesai (Definition of Done)

- [ ] `/en/...` merender semua halaman publik dengan locale EN; `/` dengan ID
- [ ] Locale tidak valid (`/es/...`) → 404
- [ ] Catch-all CMS bekerja untuk ID dan EN
- [ ] Switcher menautkan URL lawan locale pada setiap halaman (list + detail)
- [ ] Semua 5 model mendukung `setTranslation`/`getTranslation` + fallback ID
- [ ] `content_blocks` per-locale dirender sesuai locale
- [ ] Data legacy dibungkus JSON oleh migrasi (helper teruji)
- [ ] Nav/header memakai `__('site.nav.*')` — EN nav saat `/en`
- [ ] Pesan validasi form kontak dalam bahasa Indonesia
- [ ] Suite penuh hijau (≥356 tests)
- [ ] Migrasi dijalankan di DB dev tanpa kehilangan data
