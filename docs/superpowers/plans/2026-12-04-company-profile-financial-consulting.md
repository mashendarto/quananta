# Implementation Plan: Company Profile Website - Financial Consulting Services

## Overview
Build a company profile website for a financial consulting firm offering project financial planning, project financing, bank instruments for credit collateral, trade transactions, and project financial planning.

**Tech Stack**: Laravel 11+, Alpine.js, Tailwind CSS, Livewire 3, PostgreSQL 15+
**Target**: B2B lead generation & credibility anchor
**Language**: Indonesian (v1)

---

## Phase 0: Foundation & Setup (Week 1)

### Task 0.1: Laravel Project Initialization ✅ DONE (2026-12-04)
- [x] Create Laravel 11 project with PostgreSQL → **Laravel 13** (11 was past security-EOL; clears CVE-2026-1426xx)
- [x] Configure `.env` — SQLite for local dev, PostgreSQL for tests (`quananta_test`, verified running)
- [x] Run migrations, verify connection
- [x] Install Tailwind CSS v4 (via `@tailwindcss/vite`), Alpine.js (+6 plugins), Livewire 3 → **Livewire 4** (current major)
- [x] Configure Vite for asset compilation
- [x] Set up ESLint, Prettier, PHP CS Fixer, Pint (ESLint+Prettier done; Pint ships with Laravel)

**Files to create/modify**:
- `composer.json` (dependencies)
- `package.json` (dev dependencies)
- `vite.config.js`
- `tailwind.config.js` → removed (v4 uses CSS-first `@theme` in `resources/css/app.css`)
- `.env.example`
- `phpunit.xml` / `pest.php`

**Tests**:
- [x] `php artisan migrate` runs without error
- [x] `npm run build` compiles assets
- [ ] Health check endpoint returns 200 (`/up` route registered — runtime verify pending server start)

**Commit**: `chore: initialize Laravel 13 app with Tailwind v4, Alpine, Livewire` (f0b1e02)

---

### Task 0.2: Development Environment & Tooling ✅ DONE (2026-12-04)
- [x] Configure Laravel Sail or local Valet/Hered → local PHP 8.6 / Herd-style setup (no container)
- [x] Set up GitHub Actions CI pipeline (lint, test, build) → `.github/workflows/ci.yml` (PHP job w/ Postgres 15 service + JS job)
- [x] Configure Laravel Telescope for local debugging (v5.29, dev-only)
- [x] Set up Pest PHP for testing → Pest 5.3 + PHPUnit 13
- [x] Add `.editorconfig`, `.gitignore` enhancements (scaffold defaults kept)

**Files**:
- `docker-compose.yml` → skipped (local native PHP chosen)
- `.github/workflows/ci.yml`
- `tests/Pest.php`
- `phpstan.neon` (Larastan 3.15, level 5 — 0 errors)

**Tests**:
- [ ] CI pipeline passes on push (repo not on GitHub yet — will validate on first push)
- [x] `./vendor/bin/pest` runs (2 passed)
- [x] `./vendor/bin/pint --test` passes

**Commit**: `chore: configure CI, testing, and dev tooling`

> Known issue solved: PHPUnit 13 + `phpunit.xml` `<coverage>` reports + no coverage driver (pcov) = PHPUnit silently skips test execution. Coverage reports removed from config; run coverage on demand via `--coverage` where a driver exists (pcov doesn't compile on PHP 8.6 yet; CI uses PHP 8.4 + pcov).

---

### Task 0.3: Core Architecture & Patterns ✅ DONE (2026-12-04)
- [x] Create base Service class pattern → `app/Services/BaseService.php`
- [x] Create base Repository pattern → `app/Contracts/Repositories/RepositoryInterface.php` + `app/Repositories/BaseRepository.php` (filters, sorting, pagination) + concrete `UserRepository`
- [ ] Set up Form Request classes for validation → **deferred to Phase 1** (created with first controllers; empty abstractions now = dead code)
- [ ] Create API Resource transformers → **deferred to Phase 1** (same reasoning)
- [x] DTOs: `app/Data/DTOs/ApiResponse.php`, `app/Data/DTOs/PaginatedResult.php` (PHPStan-clean, tested)
- [x] Enum: `app/Enums/Status.php` (Indonesian labels, badge colors)
- [ ] Configure global exception handler → **deferred to Phase 1** (Laravel 13 bootstrap slot ready in `bootstrap/app.php`)
- [x] Set up middleware: SecurityHeaders (baseline: nosniff, X-Frame-Options, Referrer-Policy, Permissions-Policy, XSS=0) — CSP deferred to Task 3.4
- [x] Unit tests for base classes (Pest) → 37 tests, 119 assertions
- [x] Middleware tests (security headers present on 200 + 404)

**TDD Evidence**: `.claude/tdd/phase0-architecture.tdd.md`

**Commit**: `feat: establish core architecture patterns`

---

## Phase 1: Content Models & Admin CMS (Week 1-2)

### Task 1.1: Content Models & Migrations
- [ ] Create migrations for: pages, services, team_members, case_studies, blog_posts, contact_submissions, media
- [ ] Create Eloquent models with relationships
- [ ] Add scopes (published, draft, ordered)
- [ ] Add accessors for SEO fields, URLs
- [ ] Configure Spatie Media Library for images

**Files**:
- `database/migrations/*_create_pages_table.php`
- `database/migrations/*_create_services_table.php`
- `database/migrations/*_create_team_members_table.php`
- `database/migrations/*_create_case_studies_table.php`
- `database/migrations/*_create_blog_posts_table.php`
- `database/migrations/*_create_contact_submissions_table.php`
- `app/Models/Page.php`
- `app/Models/Service.php`
- `app/Models/TeamMember.php`
- `app/Models/CaseStudy.php`
- `app/Models/BlogPost.php`
- `app/Models/ContactSubmission.php`

**Tests**:
- [ ] Model factories for each model
- [ ] Relationship tests
- [ ] Scope tests (published, draft)
- [ ] Accessor tests (url, seo fields)

**Commit**: `feat: content models and migrations`

---

### Task 1.2: Admin Authentication & Authorization
- [ ] Install Laravel Breeze or custom admin auth
- [ ] Create Admin middleware (role: admin, editor)
- [ ] Set up password reset, email verification
- [ ] Configure session timeout (2 hours)
- [ ] Add audit log (Spatie Activitylog)

**Files**:
- `app/Http/Middleware/Admin.php`
- `app/Models/Admin.php` (or use User with roles)
- `config/permission.php` (Spatie Laravel Permission)

**Tests**:
- [ ] Login/logout flow
- [ ] Role-based access (admin vs editor)
- [ ] Session timeout
- [ ] Audit log records changes

**Commit**: `feat: admin authentication and authorization`

---

### Task 1.3: Admin Panel - Layout & Navigation
- [ ] Create admin layout (sidebar, header, breadcrumbs)
- [ ] Build navigation menu (Pages, Services, Team, Case Studies, Blog, Contacts, Settings)
- [ ] Responsive sidebar (mobile drawer)
- [ ] Dark mode toggle (persisted)
- [ ] User profile dropdown

**Files**:
- `resources/views/admin/layouts/app.blade.php`
- `resources/views/admin/partials/sidebar.blade.php`
- `resources/views/admin/partials/header.blade.php`
- `resources/js/admin/app.js` (Alpine for sidebar, dark mode)

**Tests**:
- [ ] Visual regression (optional)
- [ ] Navigation links work
- [ ] Mobile drawer opens/closes
- [ ] Dark mode persists

**Commit**: `feat: admin panel layout and navigation`

---

### Task 1.4: Block-Based Content Editor
- [ ] Define block types: hero, text, image, gallery, cta, stats, testimonial, accordion, tabs, divider
- [ ] Create Block component system (Blade + Alpine)
- [ ] Build block editor UI (drag-drop, add/remove, reorder)
- [ ] Live preview in editor
- [ ] Save as JSON to `content_blocks` column

**Block Schema Example**:
```json
{
  "type": "hero",
  "props": {
    "headline": "Financial Consulting Excellence",
    "subheadline": "Your partner in project success",
    "cta_text": "Get Started",
    "cta_url": "/contact",
    "background_image": "media-id"
  }
}
```

**Files**:
- `app/Models/Concerns/HasContentBlocks.php`
- `resources/views/admin/blocks/*.blade.php` (editor + preview)
- `resources/js/admin/blocks.js` (Alpine block editor)
- `resources/views/components/blocks/*.blade.php` (frontend render)

**Tests**:
- [ ] Block CRUD (add, edit, delete, reorder)
- [ ] JSON serialization/deserialization
- [ ] Frontend render matches editor preview
- [ ] Required field validation per block type

**Commit**: `feat: block-based content editor`

---

### Task 1.5: Page Management (CRUD)
- [ ] List pages with status badges, search, filter
- [ ] Create/Edit page form (slug, title, SEO, blocks)
- [ ] Preview mode (draft)
- [ ] Publish/Unpublish/Archive actions
- [ ] Duplicate page feature

**Files**:
- `app/Http/Controllers/Admin/PageController.php`
- `app/Http/Requests/Admin/PageRequest.php`
- `resources/views/admin/pages/index.blade.php`
- `resources/views/admin/pages/create.blade.php`
- `resources/views/admin/pages/edit.blade.php`

**Tests**:
- [ ] Page CRUD operations
- [ ] Slug uniqueness
- [ ] SEO field validation
- [ ] Status transitions (draft → published → archived)
- [ ] Preview shows draft content

**Commit**: `feat: page management CRUD`

---

### Task 1.6: Service Management
- [ ] CRUD for services (5 core services + extensible)
- [ ] Service-specific fields: icon, short_description, full_content (blocks), order
- [ ] Service listing page (public) with cards

**Files**:
- `app/Http/Controllers/Admin/ServiceController.php`
- `resources/views/admin/services/*.blade.php`
- `resources/views/services/index.blade.php` (public)
- `resources/views/services/show.blade.php` (public)

**Tests**:
- [ ] Service CRUD
- [ ] Order field works (drag-drop in admin)
- [ ] Public listing displays correctly
- [ ] Service detail page renders blocks

**Commit**: `feat: service management`

---

### Task 1.7: Team Member Management
- [ ] CRUD for team members
- [ ] Fields: name, role, bio, photo, linkedin_url, order
- [ ] Public team page with grid layout

**Files**:
- `app/Http/Controllers/Admin/TeamMemberController.php`
- `resources/views/admin/team-members/*.blade.php`
- `resources/views/team/index.blade.php` (public)

**Tests**:
- [ ] Team member CRUD
- [ ] Photo upload via Media Library
- [ ] LinkedIn link opens in new tab
- [ ] Public team page responsive grid

**Commit**: `feat: team member management`

---

### Task 1.8: Case Study / Project Management
- [ ] CRUD for case studies
- [ ] Fields: slug, title, client_name, description, services (many-to-many), results (metrics JSON), featured_image, gallery, status
- [ ] Public case study listing & detail pages

**Files**:
- `app/Http/Controllers/Admin/CaseStudyController.php`
- `resources/views/admin/case-studies/*.blade.php`
- `resources/views/case-studies/index.blade.php`
- `resources/views/case-studies/show.blade.php`

**Tests**:
- [ ] Case study CRUD with relationships
- [ ] Services sync (many-to-many)
- [ ] Metrics JSON validation
- [ ] Gallery lightbox on detail page

**Commit**: `feat: case study management`

---

### Task 1.9: Blog / Insights Management
- [ ] CRUD for blog posts
- [ ] Fields: slug, title, excerpt, content (blocks), featured_image, category, tags, author, status, published_at
- [ ] Category & Tag management
- [ ] Public blog listing (paginated), detail page, category/tag archives

**Files**:
- `app/Http/Controllers/Admin/BlogPostController.php`
- `app/Http/Controllers/Admin/CategoryController.php`
- `app/Http/Controllers/Admin/TagController.php`
- `resources/views/admin/blog-posts/*.blade.php`
- `resources/views/blog/index.blade.php`
- `resources/views/blog/show.blade.php`
- `resources/views/blog/category.blade.php`

**Tests**:
- [ ] Blog post CRUD with categories/tags
- [ ] Slug generation from title
- [ ] Published at scheduling
- [ ] Pagination on listing
- [ ] Related posts by category/tag

**Commit**: `feat: blog/insights management`

---

### Task 1.10: Contact Form Submissions
- [ ] Admin list with filters (status, service, date)
- [ ] Detail view with full submission
- [ ] Status workflow: New → Contacted → Qualified → Proposal → Won/Lost
- [ ] Export to CSV
- [ ] Email notification on new submission

**Files**:
- `app/Http/Controllers/Admin/ContactSubmissionController.php`
- `resources/views/admin/contact-submissions/*.blade.php`
- `app/Notifications/NewContactSubmission.php`
- `app/Jobs/ProcessContactSubmission.php`

**Tests**:
- [ ] Submission listing with filters
- [ ] Status transitions
- [ ] CSV export
- [ ] Email notification queued

**Commit**: `feat: contact submission management`

---

## Phase 2: Public Website - Core Pages (Week 2-3)

### Task 2.1: Public Layout & Design System
- [ ] Create master layout (header, footer, navigation)
- [ ] Design system components: Button, Card, Section, Container, Grid, Typography
- [ ] Color palette, spacing scale, typography scale (Tailwind config)
- [ ] Responsive navigation (mobile hamburger menu with Alpine)
- [ ] Footer with links, social, newsletter signup
- [ ] Skip to main content link (accessibility)

**Files**:
- `resources/views/layouts/app.blade.php`
- `resources/views/partials/header.blade.php`
- `resources/views/partials/footer.blade.php`
- `resources/views/partials/navigation.blade.php`
- `resources/views/components/*.blade.php` (Button, Card, etc.)
- `tailwind.config.js` (design tokens)
- `resources/js/app.js` (Alpine nav, smooth scroll)

**Tests**:
- [ ] Layout renders on all pages
- [ ] Mobile menu toggles
- [ ] Focus visible on all interactive elements
- [ ] Color contrast passes WCAG AA
- [ ] Footer links work

**Commit**: `feat: public layout and design system`

---

### Task 2.2: Homepage
- [ ] Hero section (headline, subheadline, CTA, background)
- [ ] Services overview (3-5 cards linking to services)
- [ ] Stats/achievements counter (animated on scroll)
- [ ] Featured case studies (3 max)
- [ ] Testimonials carousel
- [ ] CTA section (contact us)
- [ ] All content from CMS (Page model with blocks)

**Files**:
- `app/Http/Controllers/HomeController.php`
- `resources/views/home.blade.php`
- `resources/views/components/blocks/*.blade.php` (frontend render)

**Tests**:
- [ ] Homepage loads with CMS content
- [ ] Hero CTA links to contact
- [ ] Service cards link to service pages
- [ ] Case study cards link to detail
- [ ] Testimonials carousel works (Alpine)
- [ ] Stats animate on scroll (IntersectionObserver)

**Commit**: `feat: homepage with CMS-driven content`

---

### Task 2.3: About Page
- [ ] Company story (blocks)
- [ ] Mission/Vision/Values (stats or icon cards)
- [ ] Team section (link to full team page)
- [ ] Certifications/Partners logos
- [ ] All from CMS

**Files**:
- `resources/views/about.blade.php`
- Route: `/tentang-kami`

**Tests**:
- [ ] Content renders from CMS
- [ ] Team link works
- [ ] Partner logos display

**Commit**: `feat: about page`

---

### Task 2.4: Services Listing Page
- [ ] Grid of all services with icon, title, short description
- [ ] Link to service detail
- [ ] Filter by category (if implemented)
- [ ] SEO: structured data for Service catalog

**Files**:
- `resources/views/services/index.blade.php`

**Tests**:
- [ ] All services display
- [ ] Cards link to detail pages
- [ ] JSON-LD Service schema present

**Commit**: `feat: services listing page`

---

### Task 2.5: Service Detail Pages (3 core services + 2 support)
- [ ] Each service: Hero, Full content (blocks), Related case studies, CTA
- [ ] Service-specific content from CMS
- [ ] Breadcrumb navigation
- [ ] Share buttons (LinkedIn, Twitter, WhatsApp)
- [ ] JSON-LD Service schema per page

**Services**:
1. Pembiayaan Proyek Terstruktur (Structured Project Financing) - Core
2. Manajemen Relasi Bank (Bank Relationship Management) - Core
3. Advisory Portofolio Kredit (Credit Portfolio Advisory) - Core
4. Instrumen Bank & Penjaminan (Bank Instruments & Guarantees)
5. Transaksi Perdagangan Internasional (International Trade Transactions)

**Files**:
- `resources/views/services/show.blade.php`

**Tests**:
- [ ] Each service page loads correct content
- [ ] Related case studies display
- [ ] CTA leads to contact with pre-filled service interest
- [ ] JSON-LD schema validates

**Commit**: `feat: service detail pages`

---

### Task 2.6: Case Studies Listing & Detail
- [ ] Listing: filter by service, search, pagination
- [ ] Detail: hero, challenge/solution/results, gallery, metrics, client logo, CTA
- [ ] Related case studies
- [ ] JSON-LD CaseStudy schema

**Files**:
- `resources/views/case-studies/index.blade.php`
- `resources/views/case-studies/show.blade.php`

**Tests**:
- [ ] Listing filters work
- [ ] Detail page shows all fields
- [ ] Gallery lightbox
- [ ] Metrics display correctly
- [ ] JSON-LD schema validates

**Commit**: `feat: case studies pages`

---

### Task 2.7: Team Page
- [ ] Grid layout with photo, name, role, LinkedIn
- [ ] Modal or detail page for bio
- [ ] Filter by department/role (if applicable)

**Files**:
- `resources/views/team/index.blade.php`

**Tests**:
- [ ] All team members display
- [ ] LinkedIn links open new tab
- [ ] Photos load from Media Library
- [ ] Responsive grid (1/2/3/4 columns)

**Commit**: `feat: team page`

---

### Task 2.8: Blog/Insights Pages
- [ ] Listing: featured post, paginated grid, category/tags sidebar
- [ ] Detail: hero, content blocks, author bio, related posts, share, newsletter CTA
- [ ] Category/Tag archive pages
- [ ] JSON-LD BlogPosting schema
- [ ] RSS feed (`/blog/rss.xml`)

**Files**:
- `resources/views/blog/index.blade.php`
- `resources/views/blog/show.blade.php`
- `resources/views/blog/category.blade.php`
- `resources/views/blog/tag.blade.php`
- `app/Http/Controllers/BlogController.php` (RSS)

**Tests**:
- [ ] Listing pagination
- [ ] Category/tag filters
- [ ] Detail page renders blocks
- [ ] Related posts by category
- [ ] RSS feed valid XML
- [ ] JSON-LD schema validates

**Commit**: `feat: blog/insights pages`

---

### Task 2.9: Contact Page
- [ ] Contact form (name, email, phone, company, service_interest dropdown, message)
- [ ] Honeypot field + rate limiting (5/min/IP)
- [ ] reCAPTCHA v3 or Turnstile (configurable)
- [ ] Success toast/redirect with reference number
- [ ] Contact info: address, phone, email, map embed
- [ ] Office hours
- [ ] JSON-LD ContactPage schema

**Files**:
- `app/Http/Controllers/ContactController.php`
- `app/Http/Requests/ContactRequest.php`
- `resources/views/contact.blade.php`
- `app/Jobs/ProcessContactSubmission.php`
- `app/Notifications/NewContactSubmission.php`

**Tests**:
- [ ] Form validation (required, email format, phone)
- [ ] Honeypot rejects bots
- [ ] Rate limit enforced
- [ ] Submission stored in DB
- [ ] Email notification queued
- [ ] Success message displayed
- [ ] JSON-LD schema validates

**Commit**: `feat: contact page with form`

---

## Phase 3: SEO, Performance & Polish (Week 3-4)

### Task 3.1: SEO Implementation
- [ ] Meta tags per page (title, description, og:, twitter:)
- [ ] JSON-LD structured data: Organization, WebSite, Service, BlogPosting, CaseStudy, ContactPage, BreadcrumbList
- [ ] Canonical URLs
- [ ] Sitemap.xml (auto-generated, includes all public pages)
- [ ] Robots.txt (configurable via admin settings)
- [ ] Open Graph images (dynamic from CMS media)
- [ ] Hreflang ready (for future i18n)

**Files**:
- `app/Services/SeoService.php`
- `resources/views/partials/seo.blade.php`
- `app/Http/Controllers/SitemapController.php`
- `config/seo.php`

**Tests**:
- [ ] Each page has unique meta tags
- [ ] JSON-LD validates (Google Rich Results Test)
- [ ] Sitemap.xml returns 200, valid XML
- [ ] Robots.txt accessible
- [ ] Canonical URLs correct

**Commit**: `feat: comprehensive SEO implementation`

---

### Task 3.2: Performance Optimization
- [ ] Image optimization (Spatie Image Optimizer + WebP conversion)
- [ ] Lazy loading images (native `loading="lazy"` + Alpine IntersectionObserver for backgrounds)
- [ ] Critical CSS inlining (optional)
- [ ] Font optimization (preload, font-display: swap)
- [ ] Asset versioning (Vite manifest)
- [ ] Cache headers (Nginx/Apache config)
- [ ] Database query optimization (eager loading, indexes)
- [ ] Redis caching for: homepage, services listing, blog listing

**Files**:
- `vite.config.js` (build optimization)
- `resources/views/partials/fonts.blade.php`
- `config/cache.php` (Redis)
- `nginx.conf` / `.htaccess` (cache headers)

**Tests**:
- [ ] Lighthouse CI in GitHub Actions (LCP < 2.5s, CLS < 0.1)
- [ ] Images serve WebP
- [ ] Fonts preloaded
- [ ] Cache headers present

**Commit**: `perf: optimization and caching`

---

### Task 3.3: Accessibility Audit & Fixes
- [ ] Semantic HTML audit (landmarks, headings hierarchy)
- [ ] Color contrast verification (WCAG AA)
- [ ] Focus management (visible focus, skip links)
- [ ] ARIA labels where needed
- [ ] Form labels associated
- [ ] Alt text for all images (from CMS)
- [ ] Keyboard navigation test all pages
- [ ] Screen reader test (NVDA/VoiceOver)

**Files**:
- Update existing Blade templates

**Tests**:
- [ ] axe-core automated test in CI
- [ ] Manual keyboard navigation checklist
- [ ] Lighthouse accessibility score > 95

**Commit**: `a11y: accessibility improvements`

---

### Task 3.4: Security Hardening
- [x] CSP headers (strict, nonce-based for inline scripts)
- [x] Security headers: X-Frame-Options, X-Content-Type-Options, Referrer-Policy, Permissions-Policy
- [x] CSRF protection on all forms
- [x] Rate limiting: global + per-route (contact, login)
- [x] Input sanitization (Purifier for rich text)
- [x] SQL injection prevention (Eloquent only, no raw)
- [x] File upload validation (type, size, MIME)
- [x] Admin 2FA (optional, configurable)

**Files**:
- `app/Http/Middleware/SecurityHeaders.php`
- `config/cors.php`
- `config/sanctum.php`

**Tests**:
- [x] Security headers present
- [x] CSP blocks inline scripts (report-only first)
- [x] Rate limit works
- [x] File upload rejects invalid types

**Catatan implementasi (2026-12-07):**
- CSP langsung **enforcing**, bukan report-only: nonce sudah dipakai seluruh inline
  script (JSON-LD) sejak Task 2.0, jadi tidak ada fase report-only yang perlu.
- Rich text tidak disimpan sebagai HTML bebas. Block editor menyimpan struktur
  blok tervalidasi (`ValidContentBlocks`) dan renderer meng-escape tiap field,
  sehingga HTMLPurifier tidak diperlukan — allowlist blok lebih ketat daripada
  purifikasi string HTML.
- 2FA tetap opt-in per user (kriteria "optional, configurable"), ditambah 8
  recovery code sekali pakai dan penolakan TOTP replay.
- Header untuk **file statis** (nosniff, CSP sandbox untuk `/storage/`) ditangani
  di level web server (Apache `.htaccess`/config, Nginx snippet), bukan middleware:
  file di `public/` tidak melewati PHP sehingga `SecurityHeaders` tidak pernah
  berjalan untuknya. Diverifikasi runtime dengan Apache dan Nginx nyata.
- Login throttle menghitung **hanya password yang ditolak** (lewat
  `App\Support\LoginThrottle`), dan `admin:unlock-login <email>` menjadi jalur
  pemulihan operator untuk lockout per akun.
- Bukti lengkap: `PROGRESS_LOG.md` (2026-12-07 Task 3.4, 2026-12-08 Task 3.4
  lanjutan) dan `REVIEW_GATES.md` (Gate 3, Task 3.4 Evidence).

**Commit**: `security: hardening and headers`

---

### Task 3.5: Analytics & Monitoring
- [x] GA4 integration (consent-aware)
- [x] Custom events: form_submit, cta_click, service_view, case_study_view
- [x] Sentry error tracking (production)
- [x] Health check endpoint (`/up` or `/health`)
- [x] Uptime monitoring config
- [x] Laravel Telescope (local/staging only)

**Files**:
- `resources/views/partials/analytics.blade.php`
- `config/sentry.php`
- `routes/web.php` (health route)

**Tests**:
- [x] GA4 events fire in debug view
- [x] Sentry captures test error
- [x] Health endpoint returns 200

**Commit**: `feat: analytics and monitoring`

**Catatan implementasi (2026-12-08):**
- GA4 hanya aktif bila `GA_MEASUREMENT_ID` diisi. Tanpa ID: tidak ada banner,
  tidak ada blok config, dan CSP tidak mengizinkan origin Google sama sekali
  (bukan sekadar tidak memakainya). Persetujuan disimpan di `localStorage`
  (`quananta_analytics_consent`); event sebelum keputusan diantrekan di memori,
  dibuang bila pengunjung menolak.
- `form_submit` sengaja dikirim saat submit (bukan setelah server menerima),
  jadi angka GA4 adalah niat kirim, bukan konversi tersimpan. Konversi nyata
  tetap terlihat di tabel `contact_submissions`.
- Sentry tidak memakai `send_default_pii`: cookie, header auth, dan IP tidak
  dikirim. Tanpa DSN seluruh pengiriman di-skip.
- Health check memakai `/up` bawaan framework dan `DiagnosingHealth` listener
  yang membuka koneksi database; monitor melihat DB mati sebagai 500, bukan
  200.
- Telescope dipaksa mati di luar `local`/`staging` lewat provider, dan gate
  `viewTelescope` membaca `TELESCOPE_ALLOWED_EMAILS` (default kosong = tidak
  ada yang boleh).
- Belum ada halaman kebijakan privasi; banner menjelaskan tujuan tanpa tautan.
  Tautan wajib ditambahkan sebelum aktif di yurisdiksi yang mensyaratkannya.

---

## Phase 4: Testing, QA & Deploy (Week 4)

### Task 4.1: Test Suite Completion
- [x] Unit tests: Models, Services, Policies (target 80%+)
- [x] Feature tests: All CRUD, Auth, Form submissions
- [x] Browser tests (Pest + Playwright): Critical user flows
  - Homepage → Service → Contact
  - Admin login → Create page → Publish → View public
  - Blog listing → Read post → Share
- [ ] Visual regression (optional): Key pages

**Files**:
- `tests/Unit/**`
- `tests/Feature/**`
- `tests/Browser/**`

**Tests**:
- [x] `./vendor/bin/pest --coverage` > 80%
- [x] All browser tests pass
- [x] No flaky tests

**Commit**: `test: complete test suite`

**Catatan implementasi (2026-12-08):**
- Coverage diukur dengan PHP 8.4 + Xdebug 3.5.3 (PHP 8.6 belum didukung Xdebug
  maupun pcov). Total **93,1%**, naik menjadi **94,8%** setelah dead code
  dihapus. File terendah setelah pembersihan: `Support/helpers` 70%,
  `Repositories/BaseRepository` 71,7%. Tidak ada Policies di aplikasi ini —
  otorisasi memakai middleware `admin` + role Spatie, jadi tidak ada yang perlu
  diuji sebagai policy.
- Browser test memakai `pestphp/pest-plugin-browser` + Playwright (Chromium).
  Server HTTP-nya berjalan in-process (Amp), jadi database test yang sama
  dipakai dan `RefreshDatabase` tetap berlaku.
- `HasOrdering::moveUp()`/`moveDown()` tidak punya pemanggil dan **rusak**:
  trait mendeklarasikan `protected int $sort_order = 0`, sehingga di dalam
  scope kelas `$this->sort_order` selalu 0, bukan atribut Eloquent. Dihapus
  bersama `swapSortOrder()` dan properti tersebut pada commit terpisah
  `refactor: remove dead ordering methods and unused page controller`;
  `ordered()` dan `getNextSortOrder()` dipertahankan (benar + diuji).
- `Http/Controllers/PageController`, `resources/views/pages/show.blade.php`,
  dan `resources/views/layouts/app.blade.php` adalah jalur render lama sebelum
  i18n; tidak dirutekan dan 0% coverage. Ketiganya dihapus di commit yang sama.
- Visual regression tidak dikerjakan (opsional).

---

### Task 4.2: Cross-Browser & Device Testing
- [x] Chrome, Firefox, Safari, Edge (latest 2) — *level engine: Chromium (Chrome/Edge), Firefox, WebKit (Safari). Versi vendor tertentu dan Edge asli tidak dijalankan.*
- [x] Mobile: iOS Safari, Chrome Android — *emulasi engine + viewport; perangkat fisik tidak dipakai.*
- [x] Viewports: 320, 375, 768, 1024, 1440, 1920
- [x] Test: forms, navigation, modals, carousels — *carousel tidak ada di UI; yang diuji menu mobile, dialog profil tim, dan validitas form kontak.*

**Tools**: BrowserStack or local device lab → **Playwright lokal + Pest Browser**

**Deliverable**: Testing checklist with screenshots → `docs/qa/cross-browser-latest.md` + `docs/qa/screenshots/`

**Catatan implementasi (2026-12-08):**
- Tiga flow kritis Task 4.1 dijalankan ulang per engine lewat
  `./vendor/bin/pest tests/Browser --browser chrome|firefox|safari`: 3 passed
  (30 assertions) di masing-masing Chromium, Firefox, dan WebKit.
- Harness `tools/qa/cross-browser.mjs` (`npm run qa:cross-browser`) memuat 8
  halaman × 6 viewport × 3 engine = **144 page load**, plus interaksi di 375 px.
  Cek per halaman: status HTTP, console error, uncaught JS error, overflow
  horizontal, satu `<main>` + satu `<h1>` (halaman publik), gambar rusak, dan
  kontrol header responsif. Hasil: **0 failure**.
- Temuan: tidak ada bug lintas engine pada UI saat ini. Satu-satunya masalah
  adalah lingkungan: Firefox di macOS ini butuh `CFFIXED_USER_HOME` karena
  `~/Library` tidak writable; harness menanganinya otomatis.
- Batas: yang diuji adalah build Playwright, bukan biner vendor. BrowserStack
  tidak dipakai (tidak ada akun), jadi "latest 2 versions" dan perangkat iOS
  fisik belum diverifikasi.

---

### Task 4.3: Content Population & Review
- [x] Populate all CMS content (Indonesian copy) — *seeder bilingual mengisi 6 Service, 3 Case Study, 4 Blog Post, dan Page `about`; 4 Page residu uji dihapus.*
- [ ] Upload images (optimized) — *13 media / 25 WebP conversion diregenerasi; sumber gambar masih placeholder (foto tim 300×200 sintetis), aset final belum tersedia.*
- [x] Review all pages for copy, links, images — *crawl 68 halaman ID+EN, 0 hard failure (status, title/meta, `<h1>`, gambar, tautan); klaim bisnis dan konten tipis dicatat di `docs/qa/content-review.md`.*
- [x] Verify SEO fields populated — *meta_title + meta_description ID+EN lengkap untuk 6 Service, 3 Case Study, 4 Blog Post, 1 Page. Halaman kategori/tag masih memakai deskripsi listing (dicatat).*
- [x] Test all forms end-to-end — *form kontak diuji lewat Chromium: row `contact_submissions` tersimpan + email ter-render di log. Pengiriman SMTP nyata menunggu provider (4.4).*

**Tools**: browser lokal + Playwright (bukan BrowserStack)

**Deliverable**: `docs/qa/content-review.md` + `docs/qa/content-audit-latest.md`/`.json`

**Catatan implementasi (2026-12-08):**
- `npm run qa:content` (`tools/qa/content-audit.mjs`) merangkak 68 halaman
  (ID + EN, termasuk detail dan listing kategori/tag): 0 hard failure.
- Peringatan tersisa: nama klien `PT Contoh Nusantara`, meta description
  kategori/tag yang identik, `full_content` Service tidak dirender di halaman
  detail, dan kedalaman konten ±100–180 kata.
- Klaim yang belum diverifikasi (Rp 2T+, 15+ bank, 92%, nama bank mitra, angka
  studi kasus, identitas tim, kontak) didaftar eksplisit untuk keputusan pemilik
  konten.
- Tes baru: paritas terjemahan ID/EN (`LocalizationTest`), kelengkapan
  seeder/SEO (`ContentSeederTest`), dan assertion email notifikasi kontak.

---

### Task 4.4: Staging Deployment & Verification
- [ ] Deploy to staging (Forge/RunCloud/VPS)
- [ ] Configure SSL (Let's Encrypt)
- [ ] Set up environment variables
- [ ] Run migrations, seed admin user
- [ ] Verify all functionality on staging
- [ ] Performance test (k6 or Lighthouse CI)
- [ ] Security scan (OWASP ZAP or similar)

---

### Task 4.5: Production Deployment
- [ ] DNS cutover
- [ ] Verify production health
- [ ] Monitor errors (Sentry)
- [ ] Submit sitemap to Google Search Console
- [ ] Configure uptime monitoring
- [ ] Hand over admin credentials & documentation

---

## Task Dependencies & Parallelization

```
Phase 0 (Foundation) → Phase 1 (Admin CMS) → Phase 2 (Public) → Phase 3 (SEO/Perf) → Phase 4 (Deploy)
     │                     │                    │                    │                  │
     ▼                     ▼                    ▼                    ▼                  ▼
  0.1-0.3               1.1-1.3              2.1-2.2              3.1-3.2             4.1-4.2
                        1.4 (blocks)          │                    │                  │
                           │                 2.3-2.9              3.3-3.5             4.3-4.5
                           ▼                 (parallel after      (parallel)           (sequential)
                        1.5-1.10            2.1-2.2 done)
            (parallel after 1.4)
```

**Parallel groups**:
- 1.5-1.10: All admin CRUD modules (after block editor 1.4)
- 2.3-2.9: All public pages (after layout 2.1 and homepage 2.2)
- 3.1-3.5: SEO, Perf, A11y, Security, Analytics (can run parallel)

---

## Definition of Done (Per Task)

- [ ] Code written following Laravel/Pest/Tailwind conventions
- [ ] Unit/Feature tests pass (Pest)
- [ ] Browser test passes (critical flows)
- [ ] No Pint/PHPStan errors
- [ ] No ESLint/Prettier errors
- [ ] Accessibility check passes (axe-core)
- [ ] Security headers present
- [ ] Responsive on all breakpoints
- [ ] Content editable via admin (where applicable)
- [ ] Documented in README or code comments

---

## Risks & Mitigations

| Risk | Impact | Likelihood | Mitigation |
|------|--------|------------|------------|
| Block editor complexity | High | Medium | Start simple, iterate; use proven Alpine patterns |
| Image optimization pipeline | Medium | Medium | Use Spatie packages, test early |
| SEO structured data errors | Medium | Low | Validate with Google Rich Results Test in CI |
| reCAPTCHA/Turnstile integration | Low | Low | Make configurable, honeypot as fallback |
| Content migration (if any) | N/A | N/A | Fresh install, no migration |

---

## Estimated Effort

| Phase | Tasks | Est. Days |
|-------|-------|-----------|
| 0: Foundation | 3 | 3-4 |
| 1: Admin CMS | 10 | 8-10 |
| 2: Public Pages | 9 | 8-10 |
| 3: SEO/Perf/Polish | 5 | 5-7 |
| 4: Test/Deploy | 5 | 3-5 |
| **Total** | **32** | **27-36 days** |

---

## Next Steps

1. **Review this plan** — Use `plan-canvas` to visualize and approve
2. **Resolve open questions** from capability doc (hosting, email, analytics, etc.)
3. **Begin Phase 0** — Initialize Laravel project with TDD
4. **Set up plan-canvas** for ongoing review gates

---

*Plan created using `writing-plans` skill. Ready for `plan-canvas` review.*