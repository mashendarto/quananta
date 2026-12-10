# Rencana Implementasi Phase 1D: Halaman Publik & Frontend

## Status: Dalam Perencanaan
**Tanggal Mulai:** 2026-12-05
**Branch:** `feature/phase-1d-public-pages`

---

## Gambaran Umum

Phase 1D fokus pada pembuatan halaman publik untuk firmanya financial consulting **Quananta**. Semua konten akan menggunakan blok yang sudah ditentukan sebelumnya dan akan ditulis dalam bahasa Indonesia sebagai bahasa default, dengan dukungan bahasa Inggris.

---

## Tujuan Utama

1. **Halaman Landing Page Utama** - Menampilkan layanan keuangan, testimoni, dan CTA untuk lead generation
2. **Halaman Layanan** - Detail layanan keuangan dengan struktur modul
3. **Halaman Tim** - Menampilkan anggota tim dengan foto dan profil
4. **Halaman Studi Kasus** - Portfolio proyek dengan hasil kuantitatif
5. **Halaman Blog** - Artikel konten marketing
6. **Formulir Kontak** - Pengumpulan leads dengan integrasi CRM

---

## Infrakstruktur yang Diperlukan

### 1. Routing Publik
```php
// routes/web.php (dipisah dari admin routes)
Route::get('/', [PublicPageController::class, 'home'])->name('home');
Route::get('/about', [PublicPageController::class, 'about'])->name('about');
Route::get('/services', [PublicPageController::class, 'services'])->name('services');
Route::get('/service/{slug}', [PublicPageController::class, 'showService'])->name('services.show');
Route::get('/team', [PublicPageController::class, 'team'])->name('team');
Route::get('/case-studies', [PublicPageController::class, 'caseStudies'])->name('case-studies');
Route::get('/case-studies/{slug}', [PublicPageController::class, 'showCaseStudy'])->name('case-studies.show');
Route::get('/blog', [PublicPageController::class, 'blog'])->name('blog');
Route::get('/blog/{slug}', [PublicPageController::class, 'showBlogPost'])->name('blog.show');
Route::get('/contact', [PublicPageController::class, 'contact'])->name('contact');
```

### 2. Controller Publik
**File:** `app/Http/Controllers/PublicPageController.php`

- `home()` - Menampilkan halaman utama dengan hero, layanan utama, testimonial, dan CTA
- `about()` - Halaman tentang perusahaan
- `services()` - Daftar semua layanan
- `showService()` - Detail satu layanan
- `team()` - Daftar anggota tim
- `caseStudies()` - Daftar semua studi kasus
- `showCaseStudy()` - Detail satu studi kasus
- `blog()` - Daftar semua blog post
- `showBlogPost()` - Detail satu blog post
- `contact()` - Formulir kontak

### 3. Model yang Diperlukan untuk Halaman Publik

#### BlogPost (Model Publik)
- Status: `active` atau `draft` (menggunakan enum `Status`)
- Slug unik untuk URL
- Content blocks (`content_blocks`) - array JSON
- Featured image
- SEO metadata (meta_title, meta_description)
- Published_at untuk scheduling

#### TeamMember (Model Publik)
- Status: `published` atau `draft`
- Slug unik
- Foto profil
- Nama, peran, biografi singkat
- LinkedIn URL (opsional)

#### CaseStudy (Model Publik)
- Status: `published` atau `draft`
- Slug unik
- Nama klien, deskripsi
- Hasil (`results`) - array JSON
- Logo klien
- Services yang disertakan (relationship)

#### Service (Model Baru - Opsional)
Jika `Service` belum ada sebagai model:
- Slug unik
- Judul, deskripsi singkat, deskripsi panjang
- Content blocks untuk halaman detail
- Featured image
- Status publish

### 4. View yang Diperlukan

#### Layout Dasar
- `resources/views/publiclayouts/app.blade.php` - Layout utama untuk halaman publik
- `resources/views/publiclayouts/guest.blade.php` - Layout untuk form login sebagai guest

#### Halaman Publik
- `resources/views/public/home.blade.php` - Halaman utama
- `resources/views/public/about.blade.php` - Halaman tentang
- `resources/views/public/services.blade.php` - Daftar layanan
- `resources/views/public/services/show.blade.php` - Detail layanan
- `resources/views/public/team.blade.php` - Tim kami
- `resources/views/public/case-studies.blade.php` - Semua studi kasus
- `resources/views/public/case-studies/show.blade.php` - Detail studi kasus
- `resources/views/public/blog.blade.php` - Semua blog posts
- `resources/views/public/blog/show.blade.php` - Detail blog post
- `resources/views/public/contact.blade.php` - Formulir kontak

#### Komponen Blade yang Dipakai Ulang
- `resources/views/components/public-layout.blade.php` - Komponen layout
- `resources/views/components/hero-section.blade.php` - Section hero
- `resources/views/components/testimonial-carousel.blade.php` - Karousel testimonial
- `resources/views/components/blog-card.blade.php` - Card blog post
- `resources/views/components/service-card.blade.php` - Card layanan
- `resources/views/components/team-member-card.blade.php` - Card anggota tim

---

## Struktur Data yang Diperlukan

### Service Factory Baru
Jika belum ada:

```php
// database/factories/ServiceFactory.php
[
    'title' => $this->faker->jobTitle,
    'slug' => $this->faker->slug,
    'short_description' => $this->faker->paragraph(2),
    'description' => $this->faker->paragraphs(3, true),
    'content_blocks' => [],
    'featured_image' => null,
    'status' => Status::ACTIVE->value,
    'sort_order' => 0,
]
```

---

## Checklist Tugas Phase 1D

### ✅ Dikerjakan (Gate 1C)
- [x] Admin CRUD modules (BlogPost, CaseStudy, TeamMember, ContactSubmission)
- [x] Block editor infrastructure
- [x] Media library integration
- [x] Permission system
- [x] Activity logging

### 🚧 Dikerjakan (Phase 1D - Awal)
- [ ] Buat ServiceFactory (jika belum ada)
- [ ] Buat Controller `PublicPageController`
- [ ] Definisikan route publik
- [ ] Buat layout publik (`publiclayouts/app.blade.php`)
- [ ] Buat halaman home (`public/home.blade.php`)
- [ ] Buat halaman layanan (`public/services.blade.php`)
- [ ] Buat halaman tim (`public/team.blade.php`)
- [ ] Buat halaman studi kasus (`public/case-studies.blade.php`)
- [ ] Buat halaman blog (`public/blog.blade.php`)
- [ ] Buat halaman kontak (`public/contact.blade.php`)
- [ ] Implementasi penerjemahan (Indonesia ↔ Inggris)
- [ ] SEO metadata untuk semua halaman
- [ ] Formulir kontak dengan validasi

### 🏁 Uji (Phase 1D)
- [ ] Test untuk routing publik
- [ ] Test untuk model publik yang benar
- [ ] Test untuk rendering halaman
- [ ] Test untuk SEO metadata
- [ ] Test untuk penerjemahan

---

## Teknik Pengembangan

### Pattern yang Digunakan
1. **Shared-render architecture** - BlockRenderer untuk admin preview dan public pages
2. **TDD dengan Pest** - Tulis test terlebih dahulu
3. **Livewire 4** - Untuk interaksi dinamis di halaman publik (jika diperlukan)
4. **Translatable Spatie** - Untuk dukungan bahasa ganda

### Alur Pengembangan
1. Setup routing dan controller dasar
2. Buat layout publik utama
3. Implementasi halaman utama pertama
4. Tambahkan halaman satu per satu
5. Verifikasi SEO dan penerjemahan
6. Optimalkan performa loading

---

## Estimasi Waktu

| Item | Estimasi |
|------|----------|
| Setup routing & controller | 2 hari |
| Halaman utama & navigasi | 3 hari |
| Halaman layanan | 2 hari |
| Halaman tim & studi kasus | 2 hari |
| Halaman blog | 1 hari |
| Halaman kontak & formulir | 1 hari |
| SEO & optimisasi | 1 hari |
| **Total** | **12 hari kerja** |

---

## Pendekatan Pengujian (Pest)

Contoh test untuk halaman publik:

```php
// tests/Feature/Public/PublicPageTest.php
test('home page renders successfully', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Quananta');
});

test('home page shows published blog posts', function () {
    BlogPost::factory()->published()->create(['title' => 'Test Post']);
    
    $this->get(route('home'))
        ->assertSee('Test Post');
});

test('draft pages are not visible to public', function () {
    BlogPost::factory()->draft()->create();
    
    $this->get(route('blog.show', BlogPost::first()))
        ->assertNotFound();
});
```

---

## Pertanyaan yang Perlu Dijawab

1. Apakah ada halaman khusus yang harus ada di halaman utama?
2. Apakah ada warna atau tema khusus yang ingin digunakan di halaman publik?
3. Bagaimana integrasi dengan sistem CRM untuk leads?
4. Apakah ada fitur pencarian di halaman publik?

---

## Lampiran

- [x] `resources/views/components/` - Komponen Blade tersedia
- [x] `app/Models/` - Semua model sudah ada
- [x] `blocks/` - 10 block tipe sudah didefinisikan
- [x] `AppServiceProvider.php` - Validator macro `before_or_now` sudah ada