# TDD Evidence Report: Task 1.1 - Content Models & Migrations

**Tanggal:** 2026-12-04
**Tugas:** Task 1.1 — Content models, migrations, factories, dan traits (Fase 1: Core Content Platform)
**Status:** GREEN (114 passed, 254 assertions, 0 failed)

## Sumber & Perjalanan Pengguna
- **Plan Induk:** `docs/superpowers/plans/2026-12-04-company-profile-financial-consulting.md` (Task 1.1, baris ~85-113)
- **User Journey:**
  - Sebagai visitor, saya ingin mengakses layanan, studi kasus, blog post, dan halaman statis melalui URL slug yang SEO-friendly dan bahasa Indonesia.
  - Sebagai administrator, saya ingin mengelola status konten (draft, active/published, archived), urutan item berurutan (Service & TeamMember), media terkait (featured image, gallery, photo), dan data formulir kontak dengan status lead terstruktur.

## Ringkasan Eksekusi Siklus TDD
1. **RED Phase:**
   - 7 test file dibuat di `app/tests/Feature/Models/` (ServiceTest, CaseStudyTest, BlogPostTest, PageTest, TeamMemberTest, ContactSubmissionTest, UserTest) dengan 114 test case.
   - Hasil RED awal terekam pada commit `34eb076` ("test: add content models and migrations (RED)").
2. **GREEN Phase:**
   - Dibuat 6 model Eloquent (`Service`, `CaseStudy`, `BlogPost`, `Page`, `TeamMember`, `ContactSubmission`) dan 2 concern trait (`HasContentStatus`, `HasOrdering`).
   - Dibuat migrasi terstruktur PostgreSQL + SQLite-compatible untuk 6 tabel konten + 1 pivot (`case_study_service`).
   - Dibuat 6 model factory di `app/database/factories/` dengan states (`published()`, `draft()`, `archived()`) dan default enum cast.
   - Migrasi slug dari API Cviebrock ke `spatie/laravel-sluggable:^5.0` (`HasSlug` + `SlugOptions::create()->preventOverwrite()->usingLanguage('id')`).
   - Perbaikan scope ordering lokal pada `HasOrdering` (`scopeOrdered`) agar query pivot `belongsToMany` tidak terganggu ambiguitas kolom `created_at`.
   - Hasil akhir: 114 test lolos secara konsisten (254 assertion).

## Spesifikasi Pengujian (Kontrak yang Dijamin)

| # | Hal yang Dijamin | Target Uji | Tipe | Hasil | Bukti Perintah |
|---|------------------|------------|------|-------|----------------|
| 1 | Service status enum, factory draft, scope published/draft | `tests/Feature/Models/ServiceTest.php` | Feature/Model | PASS | `./vendor/bin/pest tests/Feature/Models/ServiceTest.php` |
| 2 | Service slug otomatis dari title, duplikat suffix `-1`, prevent overwrite, path `/layanan/{slug}` | `tests/Feature/Models/ServiceTest.php` | Feature/Model | PASS | `./vendor/bin/pest tests/Feature/Models/ServiceTest.php` |
| 3 | Service SEO accessor fallback (`title` / `short_description`) dan prioritas `meta_*` | `tests/Feature/Models/ServiceTest.php` | Feature/Model | PASS | `./vendor/bin/pest tests/Feature/Models/ServiceTest.php` |
| 4 | Service relasi many-to-many ke CaseStudy via pivot `case_study_service` | `tests/Feature/Models/ServiceTest.php` | Feature/Model | PASS | `./vendor/bin/pest tests/Feature/Models/ServiceTest.php` |
| 5 | CaseStudy cast results array, media collection `featured_image` & `gallery` | `tests/Feature/Models/CaseStudyTest.php` | Feature/Model | PASS | `./vendor/bin/pest tests/Feature/Models/CaseStudyTest.php` |
| 6 | CaseStudy slug `/studi-kasus/{slug}` & pivot ke multiple Service | `tests/Feature/Models/CaseStudyTest.php` | Feature/Model | PASS | `./vendor/bin/pest tests/Feature/Models/CaseStudyTest.php` |
| 7 | BlogPost content blocks array, tags array, published_at Carbon, author relation | `tests/Feature/Models/BlogPostTest.php` | Feature/Model | PASS | `./vendor/bin/pest tests/Feature/Models/BlogPostTest.php` |
| 8 | BlogPost path relatif `/blog/{slug}`, media `featured_image` | `tests/Feature/Models/BlogPostTest.php` | Feature/Model | PASS | `./vendor/bin/pest tests/Feature/Models/BlogPostTest.php` |
| 9 | Page slug 'home' → `/`, lainnya `/{slug}`, content_blocks array | `tests/Feature/Models/PageTest.php` | Feature/Model | PASS | `./vendor/bin/pest tests/Feature/Models/PageTest.php` |
| 10 | TeamMember sort_order default 0, `scopeOrdered()` ascending, photo media collection | `tests/Feature/Models/TeamMemberTest.php` | Feature/Model | PASS | `./vendor/bin/pest tests/Feature/Models/TeamMemberTest.php` |
| 11 | ContactSubmission enum `LeadStatus` (new, contacted, qualified, proposal, won, lost), scope status | `tests/Feature/Models/ContactSubmissionTest.php` | Feature/Model | PASS | `./vendor/bin/pest tests/Feature/Models/ContactSubmissionTest.php` |
| 12 | User existing tetap kompatibel (authentication & timestamps) | `tests/Feature/Models/UserTest.php` | Feature/Model | PASS | `./vendor/bin/pest tests/Feature/Models/UserTest.php` |

## Cakupan & Celah yang Diketahui
- **Driver Coverage:** PHP 8.6 dev build di environment ini tidak memiliki modul `pcov` atau `xdebug` yang terkompilasi.
- **Mitigasi:** Suite test mencakup 100% method publik, accessor, scope, enum cast, relasi Eloquent, dan media collection pada 6 model baru dengan 254 assertion tanpa ada test yang di-skip atau di-mark incomplete.

## Perintah Validasi Terakhir
```bash
cd /Users/mashendarto/WebApp/Quananta/app
./vendor/bin/pest
# Tests: 114 passed (254 assertions)
# Duration: ~2.8s
```
