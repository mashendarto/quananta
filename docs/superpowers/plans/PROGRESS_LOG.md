# Progress Log: Company Profile Website - Financial Consulting Services

**Project**: Quananta Company Profile Website  
**Format**: Append-only, chronological entries  
**Sync**: Notion board (manual sync after each session)

---

## 2026-12-06 - Gate 1C & Gate 1.5 Approval Recorded, Task 2.0 Kickoff

**Session Type**: Review Gate Approval & Feature Work  
**Tasks Completed**: Gate 1C approval, Gate 1.5 approval, Task 2.0 (Locale & i18n Architecture)  
**Status**: ✅ DONE — **Gate 1C APPROVED**, **Gate 1.5 APPROVED**, **Task 2.0 IN PROGRESS**

### Approval Records:
- **Gate 1C** (Admin CRUD Modules): **APPROVED** via chat oleh Mas Hendarto (2026-12-06).
- **Gate 1.5** (Design System & Wireframes): **APPROVED** via chat oleh Mas Hendarto (2026-12-06); pembangunan komponen publik dilanjutkan di Task 2.1.

### Gate 2B Execution Order (disepakati stakeholder):
Task 2.0 → review → Task 2.1 → review → dst. (satu task per siklus review).

---

## 2026-12-04 - Project Initialization & Phase 0 Complete

**Session Type**: Foundation Setup  
**Duration**: ~4 hours  
**Tasks Completed**: 0.1, 0.2, 0.3  
**Status**: ✅ DONE

### Completed Work:
- **Task 0.1**: Laravel 13 project initialized with PostgreSQL (SQLite for local dev), Tailwind CSS v4, Alpine.js (+6 plugins), Livewire 4, Vite configured
- **Task 0.2**: CI/CD pipeline (GitHub Actions), Pest PHP 5.3, Larastan level 5, Pint, Telescope v5.29, PHP 8.6 local (Herd-style)
- **Task 0.3**: Core architecture patterns - BaseService, Repository pattern (interface + base + UserRepository), DTOs (ApiResponse, PaginatedResult), Status enum (Indonesian labels), SecurityHeaders middleware, 37 unit tests (119 assertions)

### Commits:
- `f0b1e02` - chore: initialize Laravel 13 app with Tailwind v4, Alpine, Livewire
- `0e672b8` - chore: configure CI, testing, and dev tooling
- `3056c07` - feat: security headers middleware with RED->GREEN tests
- `c0bf3f5` - feat: content models and migrations (GREEN)

### Test Results:
- Phase 0: 37 tests passed, 119 assertions
- No lint errors (Pint, PHPStan, ESLint)

### Known Issues:
- PHPUnit 13 + coverage config issue (resolved: removed coverage from config, run on demand)

### Next Session Plan:
- Begin Phase 1: Admin CMS

---

## 2026-12-04 - Phase 1.1 & 1.2 & Partial 1.3 Complete

**Session Type**: Admin CMS Foundation  
**Duration**: ~3 hours  
**Tasks Completed**: 1.1, 1.2, 1.3 (partial)  
**Status**: ✅ DONE (1.1, 1.2), 🟡 IN_PROGRESS (1.3)

### Completed Work:
- **Task 1.1**: 7 content models (Page, Service, TeamMember, CaseStudy, BlogPost, ContactSubmission, Media) + 13 migrations + factories + relationship tests + scope tests + accessor tests
- **Task 1.2**: Admin authentication with custom middleware + Spatie Permission (roles: admin, editor), session timeout 2hrs, audit log (Spatie Activitylog v5.1.6)
- **Task 1.3 (partial)**: Admin views created - dashboard, layouts, partials (sidebar, header), pages/, services/, admin-layout component, admin/app.js

### Commits:
- `34eb076` - test: add content models and migrations (RED)
- `c0bf3f5` - feat: content models and migrations (GREEN)
- `1898799` - feat: admin authentication and authorization
- `1e64911` - style: fix Pint formatting and PHPStan errors (sort_order property)

### Test Results:
- Total: 135 tests, 305 assertions
- **7 FAILING** (pre-existing):
  - 2 AuthTest: missing `admin::app-layout` component
  - 5 MiddlewareTest: `Page::ordered()` scope missing (HasOrdering trait not on Page model)

### Audit Log Fixes (this session):
- Fixed `ServiceController.php`: corrected LogsActivity import namespace (`Spatie\Activitylog\Models\Concerns\LogsActivity`), fixed validation rules (slug nullable, status accepts all enum values)
- Fixed `Service.php`: removed dead code (`getActivityDescription`, `getComparableAttributes`), added proper `getActivitylogOptions()` with `LogOptions::defaults()->logAll()->logOnlyDirty()->useLogName('service')`
- Rewrote `AuditLogTest.php` for v5.1.6 API: `attribute_changes` Collection with 'attributes'/'old' keys instead of `properties`
- **Result**: AuditLogTest 5/5 PASS (22 assertions)

### Next Session Plan:
1. Complete Task 1.3: Fix 7 failing tests + dark mode + mobile drawer + user dropdown + breadcrumbs
2. Create master plan documentation (MASTER_PLAN.md, PROGRESS_LOG.md, REVIEW_GATES.md)
3. Start Phase 1.5 Design System planning

---

## 2026-12-04 - Master Plan Documentation Created

**Session Type**: Planning & Documentation  
**Duration**: ~1 hour  
**Tasks Completed**: Documentation setup  
**Status**: ✅ DONE

### Completed Work:
- Created `MASTER_PLAN.md` - complete work sequence with 51 ordered tasks across 6 phases
- Created `PROGRESS_LOG.md` - this file (append-only progress tracking)
- Created `REVIEW_GATES.md` - gate criteria and approval records
- Defined Phase 1.5: Design System & Wireframes (critical path before Phase 2)
- Identified skills/plugins for design planning: brand-discovery, brand-voice, apple-design, impeccable, canvas-design, theme-factory, animation-vocabulary, animate

### Decisions Made:
1. **Task 1.3 completion FIRST** before Task 1.4 Block Editor (fix 7 failing tests, complete admin layout)
2. **Phase 1.5 Design System** runs parallel with Phase 1C Admin CRUD, must complete before Phase 2
3. **Review gates mandatory** - no phase progression without stakeholder approval
4. **Notion sync** - manual sync after each session

### Next Session Plan:
1. Execute Task 1.3 completion (fix HasOrdering on Page, fix admin::app-layout component, dark mode, mobile drawer, user dropdown, breadcrumbs)
2. Verify all tests pass (target: 135+ passed, 0 failed)
3. Begin Phase 1.5 Design System with brand-discovery skill

---

## 2026-12-04 - Task 1.3: Test Baseline Clean (135 passed, 0 failed)

**Session Type**: Bugfix  
**Duration**: ~1.5 hours  
**Tasks Completed**: 1.3 (test baseline portion)  
**Status**: ✅ DONE

### Completed Work:
- **Fixed Vite build for admin assets**: added `resources/js/admin/app.js` to `vite.config.js` input; fixed `./bootstrap` → `../bootstrap` import in `resources/js/admin/app.js`
- **Fixed dashboard ParseError**: Livewire v4.4.11 `SupportMorphAwareBladeCompilation` mishandles `@foreach ... @empty ... @endforeach` (compiles `@endforeach` to a second `endforeach`, causing PHP ParseError). Converted to idiomatic `@forelse ... @empty ... @endforelse` in `admin/dashboard.blade.php`
- **Fixed header breadcrumbs**: `count($breadcrumbs)` on undefined variable → `@if(isset($breadcrumbs) && count($breadcrumbs) > 1)` guard
- **Fixed flash partial**: `session->has()` invalid syntax → `session()->has()`; added `$errors->all()` rendering
- **Created `auth-layout` component**: standalone HTML shell (no sidebar/header, centered content, dark-mode init) for authentication pages
- **Migrated login page**: `<x-app-layout>` (which wrapped admin-layout with sidebar → null user crash) → `<x-auth-layout>`
- **Removed misleading `app-layout` component**: it silently wrapped admin-layout; login was its only consumer
- **Sidebar null-safety**: `auth()->user()?->name ?? 'Pengguna'` pattern for guest-safe rendering

### Test Results:
- **135 passed, 0 failed (305 assertions)** — clean baseline for Gate 1A
- Root causes were 3 distinct issues, not the previously assumed component-name/HasOrdering issues:
  1. Vite manifest missing admin entry
  2. Livewire morph-aware compilation + `@foreach/@empty` incompatibility
  3. Login page rendering admin layout as guest

### Decisions Made:
- Always use `@forelse` (never `@foreach` + `@empty`) — Livewire v4 morph-aware compilation only supports `@empty` inside `@forelse` (verified in `SupportMorphAwareBladeCompilation.php` lines 304-306)
- Auth pages get their own `auth-layout`, never reuse `admin-layout`

### Next Session Plan:
1. Commit this work
2. Complete remaining Task 1.3 UI polish: dark mode toggle button, mobile drawer behavior, user dropdown, breadcrumbs component usage
3. Begin Phase 1.5 Design System with brand-discovery skill

---

## 2026-12-04 - Phase 1.5 Kickoff: Brand Discovery Complete + Bilingual Requirement

**Session Type**: Design System Planning  
**Duration**: ~2 hours  
**Tasks Completed**: 1.5.1  
**Status**: ✅ DONE (1.5.1) — 🟡 AWAITING STAKEHOLDER REVIEW

### Completed Work:
- **Brand Discovery (Task 1.5.1)**: 8 modul interview selesai — Purpose, Positioning, Audience, Personality, Voice, Narrative, Founder Tension, Synthesis
- **Output**: `brand-identity/90_SYNTHESIS.md` (brandbook v1.0 DRAFT) + 7 module captures (`module-1`..`module-7`) + `state.json` checkpoint (resumable multi-sesi)

### Key Brand Outcomes:
| Dimensi | Keputusan |
|---------|-----------|
| **Positioning** | **"Company Growth Architect"** — arsitek pertumbuhan, bukan broker transaksional |
| **Archetype** | **The Ruler** (primary) + nuansa Sage & Caregiver |
| **Values** | **Integritas + Excellence** ("Integritas yang Excellence") |
| **Voice** | **"Authoritative tapi accessible"**; sapaan "Anda"; CTA halus & undangan (bukan urgensi/FOMO) |
| **Core Tension** | Ambisi pengembangan usaha/proyek vs kendala sumber daya keuangan |
| **Brand Promise (draft)** | "Kami membuat ambisi perusahaan Anda menjadi bankable" |
| **Design Direction** | Deep navy/charcoal + gold/emerald accent; tipografi berwibawa; motion presisi (reduced-motion support); layout "arsitektural" |

### ⚠️ REQUIREMENT CHANGE — Bilingual Website:
- **Sebelumnya**: "Indonesian language (v1)"
- **Sekarang**: **Bilingual — Bahasa Indonesia (default) + English**, dengan **language switcher link di Header Menu utama** (bukan footer)
- **Implikasi ke rencana** (MASTER_PLAN.md sudah diupdate):
  1. **Phase 1C**: catatan i18n — content models wajib Spatie Translatable (ID+EN) sejak awal, form CRUD dual-language input; jangan retrofit
  2. **Phase 2 Task 2.0 baru**: Locale & i18n Architecture (locale routing, SetLocale middleware, switcher component) — est. +6 jam
  3. **Task 2.1**: ditambah language switcher di header
  4. **Task 3.1**: hreflang ID↔EN + sitemap per locale
  5. **Task 4.3**: konten populasi ID + EN copy
- **Total estimasi tambah**: ~6 jam (Task 2.0)

### Deferred Items (dari brand discovery — bisa dilengkapi belakangan):
- Personas & JTBD (Module 3) — deferred ke Phase 2 copy
- Red lines (Module 7) — TBD
- Vision 5 tahun (Module 7) — TBD
- Name meaning "Quananta" (Module 6) — skipped
- Grand narrative "why now" (Module 6) — DRAFT, menunggu review founder

### Decisions Made:
1. **Opsi 2**: Phase 1.5 Design System didahulukan (critical path + butuh stakeholder alignment), Task 1.3 UI Polish paralel/setelahnya
2. Bilingual ID+EN sejak v1 — hindari retrofit translatable di kemudian hari
3. Language switcher di header utama, bukan footer — audiens internasional harus langsung terlihat

### Next Session Plan:
1. **Stakeholder review** `brand-identity/90_SYNTHESIS.md` (approve/iterate)
2. **Tasks 1.5.2–1.5.3**: Design Tokens (Tailwind v4 `@theme`) + Component Inventory — skills: `theme-factory`, `canvas-design`, `impeccable`, `apple-design`
3. Lanjutkan **Task 1.3 UI Polish**: dark mode toggle, mobile drawer, user dropdown, breadcrumbs

### Review Gate Status:
- Gate 1A: 🟡 CONDITIONAL — test baseline ✅ (135 passed), UI polish pending
- Gate 1.5: 🟡 IN PROGRESS — 1.5.1 ✅ done, menunggu stakeholder review brandbook

---

## 2026-12-04 - Task 1.3 UI Polish Complete: Dark Mode, Mobile Drawer, User Dropdown, Breadcrumbs

**Session Type**: Feature (TDD)  
**Duration**: ~1 hour  
**Tasks Completed**: 1.3 (UI Polish)  
**Status**: ✅ DONE — **Gate 1A FULL APPROVAL REQUESTED**

### Completed Work:
- **Dark Mode Toggle** (already existed, verified via TDD): localStorage persist, `prefers-color-scheme` fallback, Alpine `$watch` syncs HTML `dark` class, sun/moon icon swap
- **Mobile Drawer** (already existed, verified via TDD): `sidebarOpen` state, `@click="sidebarOpen = true/false"`, `x-transition` enter/leave, responsive `lg:translate-x-0 lg:static`, overlay click-to-close
- **User Dropdown** (NEW — implemented via TDD):
  - Dropdown menu with user name/email display
  - **Profil** link → `admin.profile.edit` (stub route + placeholder view created)
  - **Keluar** button → POST form to `admin.logout` with CSRF
  - Click-outside close via `@click.outside` (Alpine)
  - ESC key close via `@keydown.escape.window`
  - Arrow animation (`rotate-180` transition)
  - `x-cloak` to prevent flash (added `[x-cloak] { display: none !important; }` to app.css)
- **Breadcrumbs** (FIXED — Livewire 4 compat): `@foreach` → `@forelse/@empty/@endforelse` pattern (morph-aware compilation requirement); `aria-current="page"` on last item

### Files Changed:
- `tests/Feature/Admin/AdminLayoutTest.php` (new — 19 tests, 29 assertions)
- `resources/views/admin/partials/header.blade.php` (user dropdown implementation)
- `resources/views/admin/partials/breadcrumbs.blade.php` (`@forelse` pattern fix)
- `resources/css/app.css` (added `[x-cloak]` rule)
- `routes/web.php` (added `admin.profile.edit` stub route)
- `resources/views/admin/profile.blade.php` (new placeholder view)

### Commits:
- `7de27d5` - fix: Vite admin entry + dashboard @forelse
- `0cfa7f2` - fix: header breadcrumbs guard + flash session() syntax
- `3063355` - fix: auth-layout component + login migration + sidebar null-safety
- (Current changes to be committed)

### Test Results:
- **154 passed, 0 failed (334 assertions)** — **+19 tests** from baseline 135
- All 4 Task 1.3 UI features covered with granular TDD (RED→GREEN→REFACTOR)
- No regressions; pre-existing 8 PHPStan errors unchanged (4 missing controllers registered ahead, 4 view-string for views not yet created — planned for Task 1.4+)

### Decisions Made:
1. Profile route stub with closure + view placeholder (full profile = later task)
2. `@forelse` pattern enforced for all new Blade loops (Livewire v4 morph-aware rule)
3. `x-cloak` CSS rule required for any Alpine `x-show`/`x-cloak` usage

### Next Session Plan:
1. Commit current changes
2. **Gate 1A Full Approval** — stakeholder sign-off on completed Task 1.3
3. Parallel: Stakeholder review `brand-identity/90_SYNTHESIS.md` for Phase 1.5 continuation

### Review Gate Status:
- **Gate 1A: 🟢 READY FOR APPROVAL** — Test baseline ✅ (135→154 passed), UI polish ✅ (4/4 features TDD-verified), no regressions
- Gate 1.5: 🟡 IN PROGRESS — 1.5.1 ✅ done, awaiting stakeholder review brandbook

## 2026-12-05 - Gate 1A Review Fixes: 3 Bugs Resolved (TDD)

**Session Type**: Bug Fix (TDD)  
**Duration**: ~45 minutes  
**Tasks**: Gate 1A remediation  
**Status**: ✅ FIXED — **awaiting stakeholder re-verification in browser**

### Bugs Found (stakeholder review, Gate 1A):
1. **Dark mode tidak berfungsi** — toggle klik tapi tak ada perubahan visual
2. **Breadcrumb "Dashboard" dead link** — `href="javascript:void(0)"`
3. **Sidebar tak terlihat di semua ukuran layar** — `x-show="sidebarOpen"` set inline `display:none` yang mengalahkan `lg:static`/`lg:translate-x-0`

### Root Causes & Fixes:
1. **Tailwind v4 class-based dark mode**: `app.css` missing `@custom-variant dark (&:where(.dark, .dark *))` — tanpa deklarasi ini, semua utilitas `dark:*` inert. + Early dark init script di `<head>` (sebelum paint) mencegah flash of wrong theme. + Ikon toggle diswap: moon saat light (ajak ke dark), sun saat dark.
2. **Breadcrumbs**: partial kini menerima pasangan `{label, url}` (backward-compatible dengan string); `<a>` hanya jika `url` ada; item tengah tanpa url jadi span statis. Pemanggil diperbarui: `profile.blade.php`, `admin/pages/index.blade.php`, header partial membaca `label`.
3. **Sidebar**: ganti `x-show` → transform-based (default `-translate-x-full`, `lg:translate-x-0 lg:static`), `x-cloak` anti-flash, + **mobile overlay backdrop** (`bg-black/50 lg:hidden`, klik untuk tutup) yang sebelumnya tidak ada di komponen `admin-layout` (hanya ada di layout lama). Hapus `lg:ml-64` pada wrapper konten.

### Files Changed (8):
- `resources/css/app.css` (+ `@custom-variant dark`)
- `resources/views/components/admin-layout.blade.php` (early dark script, overlay, hapus `lg:ml-64`)
- `resources/views/admin/partials/sidebar.blade.php` (transform-based)
- `resources/views/admin/partials/breadcrumbs.blade.php` (label+url pairs)
- `resources/views/admin/partials/header.blade.php` (label parsing, ikon swap)
- `resources/views/admin/profile.blade.php`, `resources/views/admin/pages/index.blade.php` (breadcrumbs dengan url)
- `tests/Feature/Admin/AdminLayoutTest.php` (+5 regression tests)

### Commits:
- `bbddacb` - fix(1A): resolve 3 gate review bugs — dark mode, breadcrumb links, sidebar visibility

### Test Results:
- **159 passed, 0 failed (350 assertions)** — **+5 tests** dari 154
- PHPStan L5: 8 errors (semua pre-existing, terdokumentasi; 0 baru)
- Pint: clean

### Next Steps:
1. **Stakeholder re-verifikasi browser** (Gate 1A): dark mode toggle persist + tanpa flash, breadcrumb Dashboard clickable ke /admin/dashboard, sidebar terlihat desktop + drawer+overlay di mobile
2. Bila lulus → REVIEW_GATES.md Gate 1A → ✅ APPROVED
3. Paralel: review `brand-identity/90_SYNTHESIS.md` (Gate 1.5)

### Review Gate Status:
- **Gate 1A: 🟡 RE-VERIFICATION PENDING** — 3/3 bug fixed, test baseline naik 154→159
- Gate 1.5: 🟡 IN PROGRESS — brandbook menunggu review stakeholder

### Addendum (2026-12-05, re-review):
- **Bug 4 — teks brand sidebar terpotong di atas**: `APP_NAME="Quananta Financial Consulting"` wrap ±3 baris pada `text-xl`, meluap dari bar brand `h-16` tetap → "Quananta" tumpul di tepi atas. Fix: `text-base font-bold leading-tight` + ikon `w-7` + `min-w-0` pada anchor/span agar nama panjang wrap di dalam bar. Commit `fbee79a`. Tests: 160 passed (354 assertions).

---

## 2026-12-05 - Gate 1A Approved + Task 1.4 Block Editor Foundation (1.4.1–1.4.3)

### Gate 1A — ✅ APPROVED:
- **Approver**: Mas Hendarto (stakeholder), persetujuan 2026-12-05, tercatat di `REVIEW_GATES.md`
- Closed di `main`, commit final `e96ed5b` (header flex-shrink fix)

### Work Completed (branch `feature/block-editor`):

**Task 1.4.1 ✅ — BlockRegistry** (commit `988edf4`):
- Registry 10 tipe blok: hero, text, image, gallery, cta, stats, testimonial, accordion, tabs, divider
- Per-type: label, icon, category, defaults, rules, **fields schema** (name/label/type ∈ text|textarea|url|number) — fields menggerakkan UI editor
- Divider: fields kosong; default selalu ⊆ fields

**Task 1.4.2 ✅ — HasContentBlocks trait** (commit `988edf4`):
- Normalisasi bentuk blok `['id' => ULID, 'type' => string, 'data' => array]`; blok legacy/tanpa id dapat ULID baru saat dibaca
- reorderBlocks/moveBlock + cast `content_blocks` di model

**Task 1.4.3 ✅ — Block Editor UI** (commit `c59ded5`):
- `app/Rules/ValidContentBlocks.php`: decode JSON, cek shape, tolak tipe tak dikenal/data non-array, normalisasi id (client id dipertahankan)
- `PageController`: store/update persist blok ternormalisasi; create/edit kirim `types` + `initialBlocks`
- `resources/js/admin/block-editor.js`: komponen Alpine `blockEditor` — palette per kategori, add/remove, move up/down, drag & drop, expand/collapse, serialisasi live ke hidden input via `x-effect`
- `components/admin/block-editor.blade.php` + `admin/pages/create-edit.blade.php` (form lengkap: title/slug/status/published_at, editor, Meta & SEO)
- **Bug fix kunci** (`resources/js/bootstrap.js`): hapus `Alpine.start()` prematur — dieksekusi sebelum registrasi komponen (akar error runtime `blockEditor is not defined`); entry points kini memanggil start sendiri setelah semua registrasi

### Verification:
- Full suite: **223 passed / 801 assertions**; Pint clean; PHPStan L5 tanpa error baru (error pre-existing terdokumentasi)
- Smoke test headless Chrome (`qa-shot/block-editor.mjs`): palette 10 tombol, add hero+text, ketik heading tersinkron ke hidden JSON (valid), move-down reorder OK (`text,hero`), 0 console error; screenshot `block-editor-1-empty.png` / `block-editor-2-blocks.png` untuk demo Gate 1B

### Next Steps:
1. Task 1.4.4 — Live preview di editor
2. Task 1.4.5 — Frontend block render components
3. Task 1.4.6 — Validasi per tipe via registry `rules`
4. Task 1.4.7 — Test CRUD/serialisasi/render-match
5. Gate 1B demo → review stakeholder → REVIEW_GATES.md

### Review Gate Status:
- Gate 1A: ✅ APPROVED (2026-12-05)
- Gate 1B: 🟡 IN PROGRESS — 1.4.1–1.4.3 done, tersisa 1.4.4–1.4.7
- Gate 1.5: 🟡 IN PROGRESS — brandbook menunggu review stakeholder


## 2026-12-05 - Task 1.4.6: Per-Type Block Validation via Registry Rules ✅

**Session Type**: TDD Implementation  
**Duration**: ~45 minutes  
**Tasks Completed**: 1.4.6  
**Status**: ✅ DONE

### Completed Work:
- **Per-type validation**: `ValidContentBlocks` now validates each block's `data` against `rules` from the BlockRegistry
- **Error messages**: Fail with positioned message "Blok #N (Label): error" in Indonesian
- **Security hardening**: Strip unknown data keys using registry `fields` names — prevents JSON injection of arbitrary variables into block view scope
- **Contract fix**: `normalized()` now returns `null` on any failure (was accumulating blocks before subsequent `$fail` call)
- **Field preservation**: Fields without rules (`button_text`, `button_url`, `caption`) kept intact because strip uses `fields`, not `rules`

### Files Changed:
- `app/Rules/ValidContentBlocks.php` - Added per-block validation loop, field whitelisting
- `tests/Unit/Rules/ValidContentBlocksTest.php` - NEW (7 tests, 15 assertions)
- `tests/Feature/Blocks/BlockEditorPersistenceTest.php` - Added per-type validation tests

### Test Results:
- **Suite: 272 passed, 0 failed (883 assertions)** — baseline 263 + 9 new tests
- Pint: clean
- PHPStan L5: 6 pre-existing documented errors (unchanged)

### Commits:
- `340ad79` - feat(blocks): per-type data validation via registry rules

---

## 2026-12-06 - Gate 2A Approval Recorded & Logo Fix Committed

**Session Type**: Review Gate Approval & Bugfix  
**Duration**: ~30 mins  
**Tasks Completed**: Gate 2A Approval, Logo viewBox fix  
**Status**: ✅ DONE — **Gate 2A APPROVED**, proceeding to Gate 2B Planning

### Completed Work:
- **Logo Fix**: Expanded SVG `viewBox` width in `logo-primary.svg` (from `1342` to `1842`) to fix text clipping on "Quananta". Updated header layout in `app.blade.php` to `h-24` and image container to `h-16 w-auto max-h-16 py-2`. Verified SVG rendering in browser.
- **Commit**: `52829f5` `fix(logo): expand viewBox width of logo-primary.svg to prevent text clipping & adjust header logo size`
- **Gate 2A Approval**: Recorded formal stakeholder approval in `REVIEW_GATES.md`.
- **Test Suite**: 356 passed (1,121 assertions) — full suite green.

### Next Session Plan:
1. Kick off Gate 2B planning (Public Pages & Full Integration)
2. Follow `docs/Phase-1D-Public-Pages.md` implementation plan
3. Verify public page rendering, routing, and bilingual infrastructure

---

## 2026-12-05 - Task 1.4.7: CRUD Test, Page Show View, Render Match ✅

**Session Type**: TDD Implementation + Bug Fix  
**Duration**: ~1 hour  
**Tasks Completed**: 1.4.7  
**Status**: ✅ DONE

### Completed Work:
- **Admin Page Show view**: Created `resources/views/admin/pages/show.blade.php` — displays published page content using shared BlockRenderer
- **Page CRUD tests**: Added `tests/Feature/Admin/PageCrudTest.php` — index, create/store, destroy, show coverage
- **Render-match test**: Proves public page HTML contains same block-rendered content as shared BlockRenderer

### Key Test: Render-Match Validation
Test verifies that public pages render content blocks via the **exact same BlockRenderer** used by the admin preview endpoint — guaranteeing preview = public output by construction.

### Files Changed:
- `resources/views/admin/pages/show.blade.php` - NEW view (admin page detail)
- `app/Http/Controllers/Admin/PageController.php` - Added `renderedContent` to show method
- `tests/Feature/Admin/PageCrudTest.php` - NEW (4 tests)
- `tests/Feature/Public/PageDisplayTest.php` - Added render-match test

### Test Results:
- **Suite: 277 passed, 0 failed (901 assertions)** — +5 tests
- Pint: clean
- PHPStan L5: 6 pre-existing errors (unrelated to new code)

### Commits:
- `31504db` - docs(1.4.7): CRUD test, page show view, render-match test

---

## Review Gate Status:
- **Gate 1A: 🟢 APPROVED** — 160→159 passed (stability), stakeholder re-verified in browser
- **Gate 1B: ⏳ IN PROGRESS** — Task 1.4.6 ✅ + 1.4.7 ✅; awaiting Stakeholder review for demo

---

## 2026-12-06 - Task 2.0: Locale & i18n Architecture ✅

**Session Type**: TDD Implementation  
**Duration**: ~3 hours  
**Tasks Completed**: 2.0  
**Status**: ✅ DONE — **Gate 2B (Task 2.0) APPROVED**

### Completed Work:
- **Locale Routing**: ID default (no prefix), EN under `/en/*` prefix via `SetLocale` middleware + `localized_route()` helper
- **Language Switcher Component**: `resources/views/components/public/language-switcher.blade.php` — bidirectional ID↔EN link on current page, `aria-current="locale"`, preserves route params on detail pages
- **HasTranslatable Trait**: Custom trait for models (Page, Service, TeamMember, CaseStudy, BlogPost) — wraps Spatie Translatable with fallback logic (ID → EN → key)
- **Translations Support**: Service model `translated()` scope, `getTranslationWithFallback()` for frontend queries
- **Bilingual Fields Migration**: `2026_12_06_000001_add_translatable_fields_to_content_models.php` — JSON columns for title, short_description, content, excerpt, meta fields (ID + EN)
- **CMS Catch-all**: Bilingual page rendering with fallback
- **Middleware**: `SetLocale` validates locale against `config('app.locales')`, sets `app()->setLocale()`, falls back to default

### Tests Added (41 tests):
- `LocaleRoutingTest` — 8 tests (root ID, /en prefix, all public pages under /en, 404 for unsupported locales)
- `LanguageSwitcherTest` — 5 tests (switcher links, preserves params, marks active, CMS pages)
- `TranslatableModelTest` — 12 tests (fallback, scope, frontend queries)
- `PublicPageDisplayTest` — 16 tests (home, about, services, team, case-studies, blog, contact, CMS pages — both locales)

### Test Results:
- **397 passed, 0 failed (1198 assertions)** — full suite green
- **No regressions** to Phase 0, 1A, 1B tests

### Commits:
- `085dcb9` - feat(2.0): locale routing, HasTranslatable trait, bilingual migrations, 41 tests (397/397 green)

### Approval:
- **Gate 2B (Task 2.0) APPROVED** by stakeholder via chat — proceed to Task 2.1

---

## 2026-12-06 - Task 2.1: Public Layout & Design System ✅

**Session Type**: TDD Implementation  
**Duration**: ~2 hours  
**Tasks Completed**: 2.1  
**Status**: ✅ DONE — **Gate 2B (Task 2.1) READY FOR REVIEW**

### Completed Work:
- **Master Layout Refactor**: `resources/views/publiclayouts/app.blade.php` → header/footer partials + skip-to-main link + `main` landmark
- **Header Partial**: `resources/views/partials/header.blade.php` — sticky, logo, desktop nav (7 items), **language switcher in header** (Gate 1.5), mobile menu button (Alpine `x-data`)
- **Footer Partial**: `resources/views/partials/footer.blade.php` — 4-column (Brand, Layanan, Perusahaan, Kontak) + copyright + social links (LinkedIn/IG placeholders)
- **Navigation Partial**: `resources/views/partials/navigation.blade.php` — reusable desktop nav
- **Design System Components** (`resources/views/components/public/`):
  - `button.blade.php` — 6 variants (primary, secondary, accent, emerald, outline, ghost), 3 sizes, `<button>` & `<a href>`
  - `card.blade.php` — hover shadow, padding toggle, dark-mode ready
  - `section.blade.php` — 3 sizes (sm/base/lg), container toggle
  - `grid.blade.php` — 1/2/3/4 cols, 3 gap sizes
  - `typography.blade.php` — heading-1..6 (Merriweather, text-primary), body-lg..xs (Figtree, slate scale), color/align/balance props
- **Design Tokens in `@theme`** (`resources/css/app.css`):
  - Colors: `--color-primary #0F172A`, `--color-accent #D4A843`, `--color-emerald-brand #059669`, slate scale
  - Fonts: `--font-heading Merriweather`, `--font-body Figtree`
  - Motion: `--duration-micro 150ms`, `--duration-macro 300ms`, `--duration-page 400ms`, `--ease-brand cubic-bezier(0.4, 0, 0.2, 1)`
  - Accessibility: `:focus-visible` ring (accent), `.skip-link`, `@media (prefers-reduced-motion)`

### Test Results:
- **397 passed, 0 failed (1198 assertions)** — **no regressions**, all existing tests still green

### Commits:
- `bbf90d7` - feat: public layout and design system (Task 2.1)

### Next:
- Stakeholder review for Gate 2B (Task 2.1) approval
- Then proceed to Task 2.2 (Homepage)

---

## Review Gate Status:
- **Gate 1A: 🟢 APPROVED** — 160→159 passed, stakeholder re-verified in browser
- **Gate 1B: ⏳ IN PROGRESS** — Task 1.4.6 ✅ + 1.4.7 ✅; awaiting Stakeholder review for demo
- **Gate 2A: 🟢 APPROVED** — Logo fix committed, full suite green
- **Gate 2B (Task 2.0): 🟢 APPROVED** — Locale & i18n architecture complete, 397 tests green
- **Gate 2B (Task 2.1): 🟢 APPROVED** — Public layout & design system approved 2026-12-07
- **Gate 2B (Task 2.2): 🟢 APPROVED** — Homepage redesign (`636ce4e`, fixes `98bee49`) approved 2026-12-07
- **Gate 2B (Task 2.3): 🟢 APPROVED** — About page approved after visual review 2026-12-07
- **Gate 2B (Task 2.4): 🟢 APPROVED** — Services listing approved 2026-12-07
- **Gate 2B (Task 2.5): 🟢 APPROVED** — Service detail approved after bilingual hero fix (`93f57c3`)
- **Gate 2B (Task 2.6): 🟢 APPROVED** — Case studies approved 2026-12-07; admin status enum fix (`admin/services` crash)
- **Gate 2B (Task 2.7): 🟡 READY FOR REVIEW** — Team page grid + modal bio + LinkedIn + bilingual seeder, 415 tests green

---

## 2026-12-07 - Gate 2B (Task 2.2) Approval Recorded

**Session Type**: Review Gate Approval  
**Tasks**: Gate 2B (Task 2.2) — Homepage Redesign  
**Status**: ✅ APPROVED

### Approval Record:
- **Gate 2B (Task 2.2)**: **APPROVED** via chat oleh Mas Hendarto (2026-12-07). Hero, metodologi 6 langkah, section dinamis, CTA band, i18n penuh, dan design tokens diterima. Lanjut Task 2.3 (About Page).

### Verifikasi saat approval:
- Pest 400/400 (1.210 assertions), Pint PASS, ESLint PASS, Vitest PASS, PHPStan 6 pre-existing.

### Next:
1. Task 2.3 — About Page (CMS-driven: story, mission/vision/values, team section, certifications)
2. Lanjut 2.4–2.9 satu task per siklus review
3. Phase 3 (SEO/perf/a11y/security/analytics) setelah Gate 2

---

## 2026-12-07 - Gate 2B (Task 2.1) Approval Recorded

**Session Type**: Review Gate Approval  
**Tasks**: Gate 2B (Task 2.1) — Public Layout & Design System  
**Status**: ✅ APPROVED

### Approval Record:
- **Gate 2B (Task 2.1)**: **APPROVED** via chat oleh Mas Hendarto (2026-12-07). Public layout, header/footer/nav partials, komponen publik, dan design tokens diterima. Lanjut Task 2.2.

### Catatan:
- Task 2.2 (homepage) sudah ter-commit (`636ce4e`) tetapi belum punya entri `PROGRESS_LOG`/`REVIEW_GATES` — menunggu review stakeholder.
- `pint --test` merah (21 file) setelah perubahan Task 2.2; harus dibereskan sebelum CI/push.

### Next:
1. Review Gate 2B (Task 2.2) — homepage
2. Perbaikan bug halaman publik 2.3–2.9 + i18n copy
3. Pint fix, Vitest config, script `lint`

---

## 2026-12-07 - Task 2.2 Recorded + Public Pages Bugfix & i18n Pass

**Session Type**: Bugfix + i18n + Quality Gate  
**Tasks**: Task 2.2 (dicatat), perbaikan awal 2.3–2.9  
**Status**: ✅ DONE — 400/400 tests green

### Task 2.2 (homepage redesign)
- Commit `636ce4e` (hero navy+gold, metodologi 6 langkah, services/case studies/team/blog dinamis, CTA band, lang keys `site.*`).
- Status review: 🟡 menunggu keputusan stakeholder (bundled dengan approval 2.1).

### Bug Fungsional Diperbaiki
1. **About CMS diabaikan** — `about.blade.php` sekarang merender `$renderedContent` dari Page slug `about`; fallback copy via lang keys.
2. **Gambar case study & blog tidak muncul** — view memakai kolom `cover_image`/`featured_image` yang tidak ada; diganti `getFirstMediaUrl('featured_image')` (termasuk beranda).
3. **Avatar tim selalu placeholder** — kolom `avatar` tidak ada; diganti `getFirstMediaUrl('photo')`; jabatan pakai `role` translatable.
4. **Pagination blog dead-end** — `{{ $posts->links() }}` ditambahkan; 10 post pertama tidak lagi satu-satunya halaman.
5. **Gambar page mati** — Page tidak punya koleksi `featured_image`; blok gambar dihapus.

### i18n Halaman Publik
- Copy hardcoded diganti lang keys: `site.services.*`, `site.team.*`, `site.case-studies.*`, `site.blog.*`, `site.about.*`, `site.contact.*`, `site.common.*` (ID + EN).
- Typo "pertanyaan lebihan lanjut" → "lebih lanjut".
- Meta title/description per halaman listing + detail.

### Quality Gates
- **Pest**: 400 passed, 0 failed (1,210 assertions) — +3 tests (About CMS render, EN copy, blog pagination).
- **Pint**: clean (21 file diformat; sebelumnya merah).
- **ESLint**: clean. **Vitest**: pass (dijalankan di `app/`, sebelumnya salah dijalankan di root sehingga terbaca `vendor/telescope`).
- **PHPStan L5**: 6 error pre-existing (tidak berubah).

### Sisa (belum dikerjakan)
- Gate 2B (Task 2.2) approval stakeholder.
- Fitur lanjutan 2.4–2.9: filter/pencarian, JSON-LD, Turnstile/honeypot, modal tim, kategori/tag/RSS, toast, related content.
- Phase 3 dan Phase 4 belum mulai.

---

## 2026-12-07 - Task 2.3: About Page ✅

**Session Type**: Implementation  
**Tasks**: 2.3 — About Page  
**Status**: ✅ DONE — READY FOR REVIEW

### Completed Work:
- **Controller**: `PublicPageController@about()` mengirim `teamMembers` (published, `sort_order`, limit 4) selain `page` + `renderedContent`.
- **View** `public/about.blade.php` dibangun ulang dengan urutan: hero navy → story CMS (`BlockRenderer`) → vision/mission → values → team preview → partner network → CTA.
- **CMS-driven**: isi story & vision memakai Page slug `about`; fallback copy bila page belum ada.
- **i18n**: keys baru `site.about.story_title`, `values_title`, `values[]`, `team_cta` (ID + EN); seluruh copy lain dari `site.about.*`, `site.trust.*`, `site.partners.*`, `site.cta-band.*`.
- **Media**: foto tim via `getFirstMediaUrl('photo')`, inisial bila kosong.
- **SEO**: meta title/description dari `$page->seo_title` / `seo_description` dengan fallback lang keys.
- **Tests**: +2 — team published tampil & draft tersembunyi; values tampil sesuai locale.

### Test Results:
- **402 passed, 0 failed (1.219 assertions)**
- Pint PASS, ESLint PASS, Vitest PASS, PHPStan 6 pre-existing.

### Known Gap:
- **Certifications** belum dirender — belum ada data sertifikasi resmi. Tidak dibuat klaim palsu; tunggu data dari stakeholder atau isi via CMS block.

### Next:
1. Stakeholder review Gate 2B (Task 2.3) — demo `/about` dan `/en/about`
2. Setelah approve → Task 2.4 (Services Listing: grid, filter, JSON-LD)

---

## 2026-12-07 - Gate 2B (Task 2.3) Approved + Task 2.4: Services Listing ✅

**Session Type**: Review Gate Approval + Implementation  
**Tasks**: Gate 2B (Task 2.3) approved, Task 2.4  
**Status**: ✅ DONE — READY FOR REVIEW (2.4)

### Gate 2B (Task 2.3) Approval:
- **APPROVED** setelah visual review oleh Mas Hendarto (2026-12-07). Lanjut Task 2.4.

### Task 2.4 Completed Work:
- **Filter/pencarian**: `PublicPageController@services(Request)` menerima `?q=`; filter case-insensitive pada `title + short_description` (nilai translatable sesuai locale aktif), urutan `sort_order` dipertahankan.
- **View** `public/services.blade.php`: form `role="search"`, label `sr-only`, tombol cari, tombol clear, info `results_for` dengan `aria-live`, empty state, grid responsif 1/2/3 kolom + border aksen gold.
- **JSON-LD**: `ItemList` schema.org berisi `Service` (name, description, url, provider Organization) di `@push('head')`; layout mendapat `@stack('head')`.
- **i18n**: keys `site.services.search_placeholder`, `search_button`, `clear_search`, `results_for` (ID + EN).
- **Footer**: daftar layanan kini dinamis dari 3 service published (sebelumnya nama hardcoded "Financial Planning/Investment Advisory/Risk Management").

### Test Results:
- **404 passed, 0 failed (1.226 assertions)** — +2 test (filter pencarian, JSON-LD catalog)
- Pint PASS, PHPStan 6 pre-existing.

### Next:
1. Stakeholder review Gate 2B (Task 2.4) — demo `/services` + search + view source JSON-LD
2. Setelah approve → Task 2.5 (Service Detail: hero, blocks, related case studies, CTA, share, JSON-LD)

---

## 2026-12-07 - Gate 2B (Task 2.4) Approved + Task 2.5: Service Detail ✅

**Session Type**: Review Gate Approval + Implementation  
**Tasks**: Gate 2B (Task 2.4) approved, Task 2.5  
**Status**: ✅ DONE — READY FOR REVIEW (2.5)

### Gate 2B (Task 2.4) Approval:
- **APPROVED** oleh Mas Hendarto (2026-12-07). Lanjut Task 2.5.

### Task 2.5 Completed Work:
- **Hero**: navy, back-link ke listing, title, short description, CTA kontak, share LinkedIn/X dengan `aria-label` + URL ter-encode.
- **Content blocks**: `full_content` dirender `BlockRenderer`; empty state via `site.common.empty`.
- **Related case studies**: query `CaseStudy::published()->whereRelation('services', 'services.id', ...)`, maks 3, urut `sort_order`; gambar `getFirstMediaUrl('featured_image')`.
- **JSON-LD**: schema `Service` (name, description, url, provider Organization).
- **SEO**: `seo_title`/`seo_description` accessor; canonical/hreflang dari layout.
- **i18n**: keys `back_to_services`, `related_cases`, `share`, `share_linkedin`, `share_x` (ID + EN).
- **Catatan teknis**: `whereRelation` dipakai (bukan `$service->caseStudies()->published()`) karena PHPStan menandai scope pada `BelongsToMany`; kolom `services.id` diqualify untuk menghindari ambiguous column PostgreSQL.

### Test Results:
- **406 passed, 0 failed (1.233 assertions)** — +2 test (related published-only, JSON-LD + share)
- Pint PASS, PHPStan 6 pre-existing.

### Next:
1. Stakeholder review Gate 2B (Task 2.5) — demo service detail ID/EN + share + JSON-LD
2. Setelah approve → Task 2.6 (Case Studies listing & detail)

---

## 2026-12-07 - Task 2.5 Review Fix: Hero Tidak Berubah Bahasa

**Session Type**: Bug Investigation + Fix  
**Tasks**: Task 2.5 (post-review defect)  
**Status**: ✅ FIXED

### Laporan:
Hero service detail tidak berubah saat language switcher ID ⇄ EN diklik.

### Root Cause:
Bukan bug kode. Mekanisme translasi (`HasTranslatable` → Spatie Translatable) dan switcher (`locale_url()` mempertahankan parameter route) bekerja benar. Masalahnya **data**: 3 service di DB hanya punya terjemahan `id` (isinya pun teks Inggris). Fallback ID → EN mengembalikan nilai yang sama, sehingga hero tampak tidak berubah.

Verifikasi: URL switcher benar (`/en/service/{slug}`), dan test baru dengan terjemahan `id`+`en` menunjukkan hero berganti sesuai locale.

### Perbaikan:
- **Test regresi** `service detail hero follows the active locale` — memastikan hero ID tampil Indonesia, `/en/service/{slug}` tampil Inggris (`assertDontSee` versi ID).
- **Seeder** `ServiceContentSeeder` (bilingual: title + short_description ID/EN untuk 3 service). Tidak didaftarkan di `DatabaseSeeder`; jalankan manual:
  `php artisan db:seed --class=ServiceContentSeeder`
- Data lokal sudah di-seed ulang; verifikasi live: ID "Pembiayaan Proyek Terstruktur", EN "Structured Project Financing".

### Catatan:
Konten service lain (pages, case studies, team, blog) juga belum tentu punya terjemahan EN. Entry data via admin saat ini hanya mengisi locale aktif (form admin belum punya input EN) — perlu dibenahi sebelum Phase 4 content population.

### Test Results:
- **407 passed, 0 failed (1.240 assertions)** — +1 test regresi
- Pint PASS, PHPStan 6 pre-existing.

---

## 2026-12-07 - Gate 2B (Task 2.5) Approval Recorded

**Session Type**: Review Gate Approval  
**Tasks**: Gate 2B (Task 2.5) — Service Detail  
**Status**: ✅ APPROVED

### Approval Record:
- **Gate 2B (Task 2.5)**: **APPROVED** setelah visual review oleh Mas Hendarto (2026-12-07). Hero bilingual, related case studies, share, dan JSON-LD diterima. Lanjut Task 2.6 (Case Studies Listing & Detail).

### Catatan:
- Defek hero tidak berubah bahasa sudah ditutup: root cause data EN kosong; `ServiceContentSeeder` + test regresi (`93f57c3`).
- **Backlog i18n admin**: form CRUD admin belum punya input locale EN (`en[...]`), sehingga konten baru hanya terisi 1 locale. Harus dibenahi sebelum Phase 4 content population.

### Next:
1. Task 2.6 — Case Studies Listing & Detail (filter/search/pagination, hero, challenge/solution/results, gallery, metrics, JSON-LD)

---

## 2026-12-07 - Task 2.6: Case Studies ✅

**Session Type**: Implementation  
**Tasks**: 2.6 — Case Studies Listing & Detail  
**Status**: ✅ DONE — READY FOR REVIEW

### Completed Work:
- **Listing**: grid 1/2/3 kolom; gambar `featured_image`; klien; ringkasan; pagination 9/halaman dengan query string dipertahankan.
- **Search**: `?q=` pada title + description + client_name (case-insensitive, locale-aware).
- **Filter layanan**: `?service=` memakai `whereRelation('services', 'services.slug', ...)`; dropdown dari service published.
- **Detail**: hero navy (back-link, klien, durasi, nilai proyek), story, metrik `results`, galeri media `gallery` (lazy + alt), layanan terkait, CTA.
- **JSON-LD**: `Article` (headline, description, url, about, publisher).
- **SEO fix**: `getSeoDescriptionAttribute()` pada `CaseStudy`, `Service`, `BlogPost` memakai `filled()` — sebelumnya `meta_description` null lolos cek `!== ''` sehingga meta description kosong.
- **i18n**: keys `site.case-studies.*` baru (search, filter, hasil, durasi, nilai proyek, hasil, layanan terkait) ID + EN.
- **Seeder**: `CaseStudyContentSeeder` — 3 studi kasus bilingual ID/EN + metrik + relasi ke layanan. Tidak terdaftar di `DatabaseSeeder`; jalankan manual.

### Test Results:
- **412 passed, 0 failed (1.255 assertions)** — +5 test
- Pint PASS, ESLint PASS, Vitest PASS, PHPStan 6 pre-existing.
- Live: `/case-studies`, `/en/case-studies`, detail ID/EN 200; H1 berganti bahasa; metrik + JSON-LD tampil.

### Next:
1. Stakeholder review Gate 2B (Task 2.6) — demo listing, search, filter, pagination, detail ID/EN, JSON-LD
2. Setelah approve → Task 2.7 (Team Page: grid, modal/detail, sosial, filter)

---

## 2026-12-07 - Gate 2B (Task 2.6) Approved + Fix Admin Services Crash

**Session Type**: Review Gate Approval + Bug Fix  
**Tasks**: Gate 2B (Task 2.6) approved; admin services index error  
**Status**: ✅ FIXED

### Approval:
- **Gate 2B (Task 2.6)**: **APPROVED** oleh Mas Hendarto (2026-12-07).

### Bug Report:
`GET /admin/services` → `TypeError: ucfirst(): Argument #1 ($string) must be of type string, App\Enums\Status given` di `resources/views/admin/services/index.blade.php:51`.

### Root Cause:
`Service::$casts['status'] = Status::class`, jadi `$service->status` adalah enum, bukan string. View memanggil `ucfirst($service->status)` dan membandingkan `=== 'published'` (nilai yang tidak ada di enum — enum memakai `active`).

### Perbaikan:
- `admin/services/index.blade.php`: `ucfirst($service->status)` → `$service->status?->label()`; `=== 'published'` → `=== \App\Enums\Status::ACTIVE`.
- **Kelas bug sama** di seluruh admin: perbandingan `status === 'active'|'draft'|'archived'` dan `LeadStatus` string tidak pernah cocok karena cast enum, sehingga badge selalu jatuh ke cabang `else`.
  - Diperbaiki: `admin/blog-posts/{index,show}`, `admin/case-studies/{index,show}`, `admin/team-members/{index,show}`, `admin/contact-submissions/{index,show}` → perbandingan ke `\App\Enums\Status::*` / `\App\Enums\LeadStatus::*`; fallback `ucfirst()` dihapus.
- **Test regresi** `tests/Feature/Admin/ServiceCrudTest.php` — index render dengan status ACTIVE/DRAFT, assert label `Aktif`/`Draf`.

### Test Results:
- **413 passed, 0 failed (1.259 assertions)**
- Pint PASS, PHPStan 6 pre-existing.

### Next:
1. Stakeholder verifikasi `/admin/services` (dan badge status admin lain) lalu mulai Task 2.7 (Team Page)

---

## 2026-12-07 - Task 2.7: Team Page ✅

**Session Type**: Implementation  
**Tasks**: 2.7 — Team Page  
**Status**: ✅ DONE — READY FOR REVIEW

### Completed Work:
- **Grid** 1/2/3/4 kolom responsif; kartu foto `photo`, nama, jabatan, border aksen gold, `loading="lazy"`.
- **Modal bio** memakai `<dialog>` native + Alpine `showModal()`/`close()`; tombol tutup `aria-label`; Esc/backdrop gratis dari dialog.
- **LinkedIn** di kartu dan modal, `target="_blank"` + `rel="noopener noreferrer"`.
- **Hero + CTA** mengikuti pola halaman lain (`bg-primary`, `font-heading`, `cta-band`).
- **i18n**: keys `site.team.view_profile`, `site.team.close` (ID + EN).
- **Seeder**: `TeamMemberContentSeeder` — 4 anggota, role/bio ID/EN. Tidak terdaftar di `DatabaseSeeder`.
- **Draft test** dipertegas: assert nama draft tidak tampil (sebelumnya hanya assert 200).

### Known Gap:
- Filter department/role belum dibuat — belum ada field department terstruktur; `role` teks bebas translatable.

### Test Results:
- **415 passed, 0 failed (1.273 assertions)** — +3 test
- Pint PASS, ESLint PASS, Vitest PASS, PHPStan 6 pre-existing.
- Live: `/team` dan `/en/team` 200; 4 modal bio; foto dari Media Library; bio berganti bahasa.

## 2026-12-07 - Gate 2B (Task 2.7) Approval Recorded

**Session Type**: Documentation  
**Tasks**: Gate 2B (Task 2.7) — Team Page  
**Status**: ✅ APPROVED

- **Gate 2B (Task 2.7)**: **APPROVED** oleh Mas Hendarto (2026-12-07). Lanjut Task 2.8 (Blog/Insights).

---

## 2026-12-07 - Task 2.8: Blog/Insights ✅

**Session Type**: Implementation  
**Tasks**: 2.8 — Blog/Insights  
**Status**: ✅ DONE — READY FOR REVIEW

### Completed Work:
- **Migration & Schema**: Kolom `category` (JSON translatable) ditambahkan ke `blog_posts`.
- **Listing & Sidebar** (`PublicPageController::blog()`): featured post + grid 9/halaman + sidebar kategori dinamis & tag cloud.
- **Detail** (`showBlogPost()`): hero, breadcrumb, author, tanggal terlokalisasi, share (`x.com/intent/post`), `BlockRenderer`, related posts.
- **Archives** (`blogCategory()` & `blogTag()`): arsip `/blog/kategori/{category}` dan `/blog/tag/{tag}` bilingual dengan paginasi.
- **RSS Feed** (`blogRss()`): `/blog/rss.xml` valid RSS 2.0 (`application/rss+xml`).
- **SEO & Schema**: `BlogPosting` JSON-LD di detail; meta description fallback ke excerpt.
- **i18n**: Tambah `site.blog.*` ID + EN (kategori + tag).
- **Seeder**: `BlogPostContentSeeder` dengan slug SEO-friendly, kategori bilingual, tags, block `text`.

### Test Results:
- **420 passed, 0 failed (1.297 assertions)** — +6 test baru (`PublicPageTest`).
- Pint PASS (`pint --test`), ESLint PASS, Vitest PASS, PHPStan 6 pre-existing.
- Live: `/blog`, `/en/blog`, `/blog/kategori/pembiayaan-korporasi`, `/en/blog/kategori/corporate-financing`, `/blog/tag/manajemen-risiko`, `/blog/membaca-siklus-suku-bunga-pembiayaan`, `/blog/rss.xml` HTTP 200.

## 2026-12-07 - Gate 2B (Task 2.8) Approval Recorded

**Session Type**: Documentation  
**Tasks**: Gate 2B (Task 2.8) — Blog/Insights  
**Status**: ✅ APPROVED

- **Gate 2B (Task 2.8)**: **APPROVED** oleh Mas Hendarto (2026-12-07) setelah polish kategori bilingual, arsip kategori, share X, dan slug SEO-friendly. Lanjut Task 2.9 (Contact Page).

---

## 2026-12-07 - Task 2.9: Contact Page ✅

**Session Type**: Implementation  
**Tasks**: 2.9 — Contact Page  
**Status**: ✅ DONE — APPROVED

### Completed Work:
- **Security & Anti-Spam**:
  - Honeypot field (`website`) implemented in `ContactSubmissionRequest` and controller (silent pretend success).
  - Cloudflare Turnstile integration (optional via `TURNSTILE_SITE_KEY` / `TURNSTILE_SECRET_KEY` in `.env`).
  - Public insecure route `contact.update` removed.
- **Form & UX**:
  - Extended fields: `phone`, `company`, `service_interest` (dynamic dropdown from published services).
  - Floating Success Toast: Alpine.js implementation in `contact.blade.php` (bottom-right, auto-dismiss 6s).
  - Inline error messages for all fields.
- **Content & Info**:
  - Contact details side-bar with Address, Email, Phone, Hours (bilingual).
  - Map: Interactive OpenStreetMap iframe.
- **SEO & Schema**:
  - JSON-LD: `ContactPage` + `Organization`.
  - i18n: Added validation section to `site.php` (12 new keys ID+EN).
- **Tests**: 424 passed, 0 failed. Verified honeypot, field persistence, JSON-LD, and localized errors.

### Next:
1. ~~Stakeholder review Gate 2B (Task 2.9)~~ — **APPROVED** oleh Mas Hendarto (2026-12-07).
2. Final Review Gate 2 (All public pages).

---

## 2026-12-07 - Gate 2B (Task 2.9) Approval Recorded

**Session Type**: Documentation  
**Tasks**: Gate 2B (Task 2.9) — Contact Page  
**Status**: ✅ APPROVED

- **Gate 2B (Task 2.9)**: **APPROVED** oleh Mas Hendarto (2026-12-07). Kondisi tercatat: Turnstile belum aktif sampai `TURNSTILE_SITE_KEY`/`TURNSTILE_SECRET_KEY` diisi; peta memakai bbox Jakarta umum sampai alamat resmi tersedia. Lanjut Gate 2 final review (9 halaman publik).

---

## 2026-12-07 - Phase 2 (Gate 2) Audit & Handover 🟡

**Session Type**: Final Audit / Verification  
**Tasks**: Gate 2 — Public Website Complete  
**Status**: 🟡 READY FOR REVIEW — AUTOMATED VERIFICATION PASSED

### Audit Summary:
- **Build/Lint/Format**: Clean (Vite build successful, Pint/ESLint/Vitest PASS).
- **Tests**: 424 passed, 0 failed (100% coverage on new features).
- **Security**: Hardened (Headers present, Honeypot active, IDOR fix, Admin protected).
- **Live Smoke Check**: 14/14 listing pages ID+EN return 200. JSON-LD verified on Service/Blog.
- **Content Check**: 5 services live (3 core + 2 support) after `ServiceContentSeeder` amendment.

### Spec Amendment (2026-12-07):
- Task 2.5 criterion changed from **"Service Detail ×5"** → **"Service Detail ×3 core (+2 support)"**.
- Original spec listed 5 services where item 1 (*Perencanaan Keuangan Proyek*) and item 5 (*Perencanaan Keuangan untuk Proyek*) were duplicates.
- Updated: `2026-12-04-company-profile-financial-consulting.md` (Task 2.5), `MASTER_PLAN.md` (rows 27 & 37), `REVIEW_GATES.md` (Gate 1.5.4 & 2.5).
- Seeder now seeds actual 5 services (3 core + Instrumen Bank & Penjaminan, Transaksi Perdagangan Internasional).

### Blockers for Gate 2 Sign-off:
1. Manual responsive breakpoint sign-off.

### Next:
1. Final Gate 2 Review with stakeholder.
2. Move to Phase 3 (SEO, Performance & Polish).

---

## 2026-12-07 - Task 3.1: SEO Implementation 🟡 READY FOR REVIEW

**Session Type**: Implementation  
**Tasks**: 3.1 — SEO (Phase 3)  
**Status**: 🟡 DONE — READY FOR REVIEW

### Completed Work:
- **Sitemap** (`PublicPageController::sitemap()`): `/sitemap.xml` dinamis, 38 URL unik (ID+EN), `lastmod`/`changefreq`/`priority`, plus `xhtml:link` hreflang per URL. Draft/arsip dikecualikan.
- **Robots** (`PublicPageController::robots()`): `/robots.txt` via route (file statis dihapus) — `Disallow: /admin`, `Sitemap:` absolut mengikuti `APP_URL`.
- **Layout meta**: title + suffix brand, description fallback i18n, OG lengkap + `og:locale`/`og:locale:alternate`, `og:image` default 1200×630 + `twitter:image`.
- **OG image**: `public/images/og-default.png` (brand navy/gold, 1200×630) sebagai fallback; detail konten memakai media `featured_image` bila ada.
- **JSON-LD**: `Organization` + `WebSite` (`@graph`) di home; `BreadcrumbList` via komponen `<x-seo.breadcrumbs>` di detail service/case study/blog; schema lama (`Service`, `ItemList`, `Article`, `BlogPosting`, `ContactPage`) tetap.
- **Canonical/hreflang**: canonical per URL + hreflang id/en; URL schema mengikuti locale aktif via `localized_route()`.
- **i18n**: key baru `site.meta.default_description` (ID + EN).

### Test Results:
- **430 passed, 0 failed (1.351 assertions)** — +6 test `tests/Feature/Public/SeoTest.php`.
- Pint PASS, ESLint PASS, Vite build PASS (256ms).
- PHPStan: 6 error pre-existing (set sama, tidak ada baru).
- Live: `/sitemap.xml` 200 (XML valid via xmllint, 38 loc, 76 xhtml:link), `/robots.txt` 200; 20 route publik ID+EN 200.

### Next:
1. Stakeholder review Task 3.1 → lalu Task 3.2 (Performance).

---

## 2026-12-07 - Fix Quality Gate: Pint + 6 PHPStan Errors (Media & View)

**Session Type**: Bug Fix / Quality Gate  
**Tasks**: Task 3.4 (quality), admin services show view  
**Status**: ✅ DONE — Pint PASS, PHPStan 0 error

### Temuan yang diperbaiki

**1. Pint FAIL — `tests/Feature/Http/SecurityHardeningTest.php`**
Tiga fixer: `ordered_imports`, `fully_qualified_strict_types`, `single_quote`.
- `use App\Models\ContactSubmission;` ditambahkan (sebelumnya FQCN inline di body test).
- `"default-src *"` → `'default-src *'`.
- Body test memakai `ContactSubmission::query()`.

**2. PHPStan L5 — 6 error → 0 error**

| File | Error | Perbaikan |
|---|---|---|
| `BlogPostController:85` | `clearMediaCollections()` undefined | → `clearMediaCollection()` |
| `CaseStudyController:102` | idem (`featured_image`) | → `clearMediaCollection()` |
| `CaseStudyController:105` | idem (`gallery`) | → `clearMediaCollection()` |
| `TeamMemberController:77` | idem (`photo`) | → `clearMediaCollection()` |
| `PageController:57` | `?? []` pada nilai non-nullable | dihapus (`contentBlocks()` selalu `array`) |
| `ServiceController:43` | view `admin.services.show` tidak ada | view dibuat + `renderedContent` dari `BlockRenderer` |

**Bug nyata media**: `InteractsWithMedia` (spatie/laravel-medialibrary 11.23.15) hanya menyediakan `clearMediaCollection()`. Nama lama melempar `BadMethodCallException` — dibuktikan via tinker:

```
BadMethodCallException: Call to undefined method App\Models\BlogPost::clearMediaCollections()
```

Dampak sebelum fix: menghapus blog post/studi kasus/anggota tim **yang punya media** → HTTP 500. Tanpa media, blok `if (hasMedia(...))` tidak tereksekusi sehingga bug tersembunyi.

**Bug nyata view**: `GET /admin/services/{id}` → "View [admin.services.show] not found" (500). Route `show` terdaftar oleh `Route::resource` tetapi tidak punya view dan tidak tertaut dari index.

### Perubahan File
- `app/Http/Controllers/Admin/{BlogPost,CaseStudy,TeamMember}Controller.php` — nama method media.
- `app/Http/Controllers/Admin/PageController.php` — hapus `?? []`.
- `app/Http/Controllers/Admin/ServiceController.php` — `show()` mengirim `renderedContent`.
- `resources/views/admin/services/show.blade.php` — **baru**: ringkasan, blok konten, studi kasus terkait, info, SEO, aksi Edit/Hapus.
- `resources/views/admin/services/index.blade.php` — tautan "Detail".
- `tests/Feature/Http/SecurityHardeningTest.php` — format Pint.
- Test regresi baru (4):
  - `ServiceCrudTest` — show page merender blok konten.
  - `BlogPostCrudTest` — hapus post ber-`featured_image`, media ikut terhapus.
  - `CaseStudyCrudTest` — hapus studi kasus ber-`featured_image` + `gallery` (3 media).
  - `TeamMemberCrudTest` — hapus anggota ber-`photo`, media ikut terhapus.

### Bukti RED → GREEN
- RED: mengembalikan `clearMediaCollections()` sementara → `admin can delete a blog post that has a featured image` **failed** (500, bukan redirect).
- GREEN: setelah fix → test lulus.

### Hasil Verifikasi
| Gate | Hasil |
|---|---|
| Pest | **441 passed** (1.405 assertions), 0 failed — naik dari 437 (+4 test) |
| Pint | **PASS** |
| PHPStan L5 | **[OK] No errors** (dari 6 error) |
| ESLint | PASS |
| Vitest | PASS (1/1) |
| Vite build | PASS (296 ms) |

### Sisa Task 3.4
- File upload validation belum bisa diuji: belum ada handler upload di form admin (temuan terpisah, backlog admin media).
- Perubahan 3.4 masih **belum di-commit**.

---

## 2026-12-07 - Task 3.2 P0: Self-host Fonts + Fix CSP Font Regression

**Session Type**: Performance / Security Fix  
**Tasks**: Task 3.2 (P0) — font optimization & CSP correctness  
**Status**: ✅ DONE — 450 test pass, Pint PASS, PHPStan 0 error

### Masalah (regresi fungsional dari Task 3.4)
CSP yang dipasang di `9475065` hanya mengizinkan `fonts.googleapis.com` /
`fonts.gstatic.com`, sedangkan layout memuat stylesheet dari **`fonts.bunny.net`**.
Di browser sungguhan stylesheet font **diblokir CSP** → Figtree & Merriweather tidak
pernah termuat, situs jatuh ke font sistem. Test lama tidak menangkapnya karena tidak
menjalankan browser.

Bug kedua: `font-bold` (700) dipakai 32× di luar `font-heading`, tetapi Figtree 700
tidak pernah dimuat → browser melakukan synthetic bold (kualitas render buruk).

### Perbaikan
**Self-host 6 file woff2 (latin subset)** di `public/fonts/`:
Figtree 400/500/600/700, Merriweather 400/700 (total ≈ 144 kB, 6 request same-origin).

- `resources/css/app.css` — 6 blok `@font-face` dengan `font-display: swap`,
  `font-weight` eksplisit, `unicode-range` latin. Figtree 700 baru → menutup synthetic bold.
- `resources/views/partials/fonts.blade.php` (**baru**) — preload 2 face above-the-fold:
  Merriweather 700 (H1 = elemen LCP) + Figtree 400 (body), `crossorigin`.
- `resources/views/publiclayouts/app.blade.php` — hapus `preconnect` + stylesheet
  `fonts.bunny.net`, ganti `@include('partials.fonts')`.
- `app/Http/Middleware/SecurityHeaders.php` — `style-src` tanpa `fonts.googleapis.com`,
  `font-src 'self'` saja. Tidak ada lagi origin font pihak ketiga.

### Bukti
- Verifikasi runtime (`app()->handle('/')`): `status=200`, `fonts.bunny.net` refs = **0**,
  preload font hadir, `font-src 'self'`.
- Build: `app-*.css` 74.21 kB → 12.51 kB gzip, memuat 6 URL `/fonts/*.woff2`.

### Test regresi (baru — `tests/Feature/Public/FontLoadingTest.php`, 9 test)
1. Halaman publik tidak memuat origin font pihak ketiga, dan memuat preload 2 face kritis.
2. CSP: `font-src 'self'`, tanpa google/bunny.
3. Setiap file font yang dideklarasikan ada dan ber-magic `wOF2` (dataset 6 file).
4. `app.css` memuat `@font-face` Figtree + Merriweather, `font-display: swap`,
   `font-weight: 700`, dan `unicode-range`.

### Verifikasi
| Gate | Hasil |
|---|---|
| Pest | **450 passed** (1.434 assertions), 0 failed — naik dari 441 (+9) |
| Pint | PASS |
| PHPStan L5 | [OK] No errors |
| Vite build | PASS (444 ms) |

### Lanjutan (belum dikerjakan)
- Query optimization (N+1 media + footer ganda) — target homepage ≤ 8 query.
- Cache headers `.htaccess`, image WebP, caching database, Lighthouse baseline.

---

## 2026-12-07 - Task 3.2 Tahap 1: Query Optimization (N+1 Media + Footer)

**Session Type**: Performance  
**Tasks**: Task 3.2 — query optimization  
**Status**: ✅ DONE — 456 test pass, Pint PASS, PHPStan 0 error

### Masalah (terukur, bukan asumsi)
Pengukuran `DB::listen` pada DB lokal (5 service, 3 case study, 4 tim, 4 post, 10 media):

| Halaman | Sebelum | Media query | Sesudah | Media query |
|---|---|---|---|---|
| `/` | 18 | 10 | **10** | **3** |
| `/services` | 5 | 0 | **3** | 0 |
| `/blog` | 13 | — | **10** | 2 |
| `/case-studies` | 10 | — | **6** | 1 |
| `/team` | 9 | — | **5** | 1 |
| `/about` | 10 | — | **6** | 1 |
| `/contact` | 5 | 0 | **3** | 0 |

Angka dev menyertakan 2 query session (driver `database`); di test (driver `array`)
homepage hanya **7 query konten**. Penyebab:
1. **N+1 media** — `getFirstMediaUrl()` memicu satu query `media` per record (10 query di home).
2. **Footer query ganda** — `partials/footer.blade.php` menjalankan query `services` sendiri di setiap halaman, menduplikasi data controller.
3. **Over-fetching** — `home()` mengambil semua case study/tim padahal view hanya menampilkan 3/4.

### Perbaikan
- `PublicPageController` — `->with('media')` pada semua listing yang memakai `getFirstMediaUrl`
  (home: case study/tim/post; about; team; case-studies; blog + pagination; blog tag/kategori;
  related posts; related case studies di service detail).
- `->limit(3)` / `->limit(4)` di `home()` (case study, tim) — sesuai jumlah yang dirender.
- Ganti `orderBy('sort_order')` → scope `ordered()` (konsisten, satu sumber urutan).
- **`App\View\Composers\FooterComposer`** (baru) — footer memakai `footerServices`; controller yang
  sudah memuat services mengoper `$services->take(3)` (home, services, case-studies, contact),
  halaman lain memakai `once()` sehingga tetap 1 query per request.
- `partials/footer.blade.php` — hapus query inline.
- `AppServiceProvider` — registrasi `View::composer('partials/footer', FooterComposer::class)`.

### Catatan desain
- Footer services di halaman `/services` diambil **sebelum** filter pencarian in-memory,
  agar footer tetap menampilkan 3 layanan meski listing difilter.
- Reuse eksplisit (`footerServices`) dipilih daripada menebak dari `$services` yang ada,
  supaya tidak implicit dan tidak salah ambil data terfilter.

### Test regresi (baru — `tests/Feature/Performance/QueryCountTest.php`, 6 test)
1. Homepage query count ≤ 8.
2. Homepage media query ≤ 3 (satu batch per tipe model, bukan per baris) — dengan 6 case study.
3. `/team` dengan 6 anggota bermedia → tepat **1** query media.
4. Footer tidak menghasilkan query `services` kedua di homepage.
5. `/services` memakai satu query `services` untuk halaman + footer.
6. Footer tetap merender tautan layanan di halaman yang tidak memuat services (`/team`).

### Bukti RED → GREEN
Menghapus `->with('media')` dari `team()` sementara → test #3 **FAILED** (6 query media, bukan 1).
Dipulihkan → **PASSED**.

### Verifikasi
| Gate | Hasil |
|---|---|
| Pest | **456 passed** (1.448 assertions), 0 failed — naik dari 450 (+6) |
| Pint | PASS |
| PHPStan L5 | [OK] No errors |
| ESLint | PASS |

### Temuan di luar scope (dicatat, tidak diubah)
- `admin/partials/sidebar.blade.php` menjalankan `ContactSubmission::where(...)->count()`
  di setiap halaman admin; `admin/dashboard.blade.php` memanggil `Model::count()` langsung di view.
  Ini perf admin, bukan Task 3.2 (publik) — kandidat perbaikan terpisah.

### Lanjutan
- Cache headers `.htaccess`, image WebP, caching database + observer invalidation, Lighthouse baseline.

---

## 2026-12-07 - Task 3.2 Tahap 2: Image Hints & Cache Headers

**Session Type**: Performance  
**Tasks**: Task 3.2 — lazy loading, CLS, cache headers  
**Status**: ✅ DONE — 464 test pass, Pint PASS, PHPStan 0 error

### 1. Image hints (CLS + prioritas)

Audit 27 `<img>` menemukan 15 gambar publik. Yang **belum** punya dimensi eksplisit
adalah sumber CLS; yang above-the-fold malah `loading="lazy"`.

| Perubahan | File |
|---|---|
| `width`/`height` + `decoding="async"` pada semua gambar publik | `partials/header`, `partials/footer`, `public/{team,about,home,blog,case-studies}`, `public/blog/{archive,show}`, `public/case-studies/show`, `public/services/show` |
| Logo header **eager** (above the fold), `width="1842" height="894"` (rasio asli SVG) | `partials/header.blade.php` |
| Logo footer **lazy** | `partials/footer.blade.php` |
| Gambar featured di `/blog` → **eager + `fetchpriority="high"`** (kandidat LCP halaman itu) | `public/blog.blade.php` |
| Cover artikel → `fetchpriority="high"` + `width="1600" height="900"` (sebelumnya tinggi tidak terbatas = CLS nyata) | `public/blog/show.blade.php` |
| `decoding="async"` pada blok gambar/galeri | `blocks/image`, `blocks/gallery` |

**Catatan jujur:** `blocks/image` **tidak** diberi `width`/`height` karena URL dan rasio
gambar berasal dari penulis konten dan tidak tersimpan di data blok. Memaksakan rasio
akan memotong gambar. Sudah `loading="lazy"` sehingga tidak menjadi elemen LCP.

*IntersectionObserver untuk background image* tidak dikerjakan: tidak ada satu pun
`background-image` di view aktif (`welcome.blade.php` yang memuat CSS Tailwind inline
adalah file mati tanpa route). Tidak ada yang bisa dioptimalkan.

### 2. Cache headers

`public/.htaccess` — blok `mod_headers` + `mod_expires` (urutan penting: rewrite dulu):

| Aset | Cache-Control |
|---|---|
| Vite build ber-hash (`-[A-Za-z0-9_-]{8}.js|css`) | `public, max-age=31536000, immutable` |
| `*.woff2` (font self-host) | `public, max-age=31536000, immutable` |
| `svg/png/jpg/webp/gif/ico/avif` | `public, max-age=2592000` |
| `php/html/xml/txt/json` | `no-cache, must-revalidate` |

`app/deploy/nginx-cache-headers.conf.example` (**baru**) — template `location` setara
untuk produksi Nginx (`/build/`, `/fonts/`, `/images/`, `/storage/`, `location /`),
sekaligus mendokumentasikan kebijakan yang sama agar tidak hanya berlaku di Apache.

### Test regresi (baru — `tests/Feature/Performance/AssetHintsTest.php`, 8 test)
1. Semua gambar homepage punya `width` + `height`.
2. Logo header eager (tidak lazy).
3. Logo footer lazy.
4. `/blog`: tepat satu gambar `fetchpriority="high"`, sisanya lazy.
5. Cover artikel: `fetchpriority="high"` + dimensi.
6. Foto tim lazy + berdimensi.
7. `.htaccess`: immutable untuk aset ber-hash & woff2, `no-cache` untuk dokumen.
8. Template Nginx mendokumentasikan kebijakan yang sama.

### Bukti RED → GREEN
Menghapus `width`/`height` dari gambar homepage sementara → test #1 **FAILED**.
Dipulihkan → **PASSED** (63 assertions).

### Verifikasi
| Gate | Hasil |
|---|---|
| Pest | **464 passed** (1.499 assertions), 0 failed — naik dari 456 (+8) |
| Pint | PASS |
| PHPStan L5 | [OK] No errors |
| ESLint | PASS |
| Vite build | PASS (432 ms) |

### Lanjutan
- Image WebP (`registerMediaConversions`), caching database + observer invalidation, Lighthouse baseline.

---

## 2026-12-07 - Task 3.2 Tahap 4: Caching Database + Invalidasi

**Session Type**: Performance  
**Tasks**: Task 3.2 — caching query data + observer invalidation  
**Status**: ✅ DONE — 475 test pass, Pint PASS, PHPStan 0 error

### Keputusan desain: cache **data**, bukan HTML

HTML tidak di-cache karena setiap respons memuat **nonce CSP**, **token CSRF**, dan state
session. Meng-cache HTML berarti membocorkan nonce/token antar pengunjung. Yang di-cache
adalah hasil query Eloquent — model bersifat *locale-agnostic* (Spatie Translatable
menerjemahkan saat atribut diakses), jadi satu koleksi bisa melayani dua bahasa.

**Kunci cache tetap memuat locale** (`content:{locale}:v{version}:{name}`). Alasannya:
sebagian nilai sudah menjadi string saat masuk cache — `pluck('tags')` dan daftar kategori
menerapkan locale aktif — sehingga kunci tanpa locale akan menyajikan label Indonesia ke
pengunjung Inggris. Ada test khusus untuk ini.

### Invalidasi: satu penghitung versi global

`App\Support\ContentCache`:
- `version()` — membaca `content:version` dari cache (default 1).
- `bump()` — `cache()->forever()` (bukan `put()`) supaya penghitung tidak pernah kedaluwarsa
  dan fragmen versi lama tidak bisa muncul lagi.
- `remember($name, $cb)` — kunci `content:{locale}:v{n}:{name}`, TTL 900 detik.

`App\Observers\ContentCacheObserver` di-daemon pada **Service, CaseStudy, BlogPost,
TeamMember, Page, dan Media**. Satu edit memengaruhi beberapa halaman sekaligus (home,
listing, footer, blok terkait), jadi penghitung global lebih aman daripada penghitung
per-resource yang bisa melewatkan kunci. TTL 15 menit hanya jaring pengaman.

**Media ikut di-observe** karena menambah/mengganti gambar mengubah hasil
`getFirstMediaUrl()` tanpa menyentuh model pemiliknya — kasus yang mudah terlewat.

Audit mass-update: semua penulisan admin memakai instance model (`$model->update()`,
`$model->delete()`, `$page->save()`), tidak ada `Model::where(...)->update()` yang melewati
event. Jadi tidak ada celah invalidasi.

### Perubahan controller

| Halaman | Yang di-cache |
|---|---|
| `/` | `home` (services + 3 case study + 4 tim + 3 post) |
| `/services` | `services` (daftar penuh; filter `?q=` dilakukan in-memory setelahnya) |
| `/blog` | `blog` (semua post + tags + kategori; featured + paginasi dihitung in-memory) |
| `/case-studies` | `services` + `case-studies` (filter service/pencarian in-memory) |
| `/team` | `team` |
| `/about` | `about` (halaman + 4 tim) |
| `/contact` | `services` saja — **HTML form tidak di-cache**, jadi CSRF aman |

**Paginator sengaja tidak di-cache.** Paginator menyimpan nomor halaman dan query string
request ke dalam objeknya; meng-cache-nya akan menyajikan tautan halaman yang salah ke
request lain. Yang di-cache adalah koleksi penuh, lalu `forPage()` dijalankan per request.

`FooterComposer` sekarang membaca entri `services` yang sama dari cache (bukan query
sendiri), sehingga footer di halaman yang tidak memuat services tetap 0 query saat hangat.

### Hasil terukur (cache database, skrip `cacheproof.php`)

| Halaman | Cold (miss) | Warm (hit) | Query konten saat warm |
|---|---|---|---|
| `/` | 13 | **4** | **0** |
| `/services` | 6 | **4** | **0** |
| `/blog` | 11 | **6** | **0** |
| `/case-studies` | 10 | **6** | **0** |
| `/team` | 9 | **6** | **0** |
| `/about` | 10 | **6** | **0** |
| `/contact` | 4 | **4** | **0** |

Empat query sisa pada request hangat: baca session, baca `content:version`, baca 1–2 fragmen
cache, tulis session. **Nol query konten.** Cold request menambah 2–3 query cache
(baca versi + tulis fragmen).

Contoh nyata isi request hangat `/`:
```
select * from "sessions" where "id" = ? limit 1
select * from "cache" where "key" in (?)
select * from "cache" where "key" in (?)
update "sessions" set "payload" = ?, ...
```

### Test regresi (baru — `tests/Feature/Performance/CacheTest.php`, 11 test)
1. Request `/` kedua dilayani cache (0 query konten).
2. Request `/services` kedua dilayani cache.
3. Request `/team` kedua dilayani cache **termasuk footer** (composer membaca cache).
4. Service baru → homepage langsung menampilkan.
5. Ubah judul service → listing langsung berubah, judul lama hilang.
6. Hapus post → hilang dari listing.
7. Publikasikan draft → muncul di request berikutnya.
8. Tambah media ke anggota tim → URL gambar muncul di request berikutnya.
9. Entri terpisah per locale (kategori `Manajemen Risiko` vs `Risk Management`).
10. Penghitung versi naik setiap ada perubahan konten.
11. Kunci versi tidak pernah kedaluwarsa.

### Bukti RED → GREEN
Menonaktifkan registrasi observer sementara → 3 test invalidasi **FAILED**
(service baru, judul berubah, post terhapus). Dipulihkan → **PASSED**.

### Verifikasi
| Gate | Hasil |
|---|---|
| Pest | **475 passed** (1.538 assertions), 0 failed — naik dari 464 (+11) |
| Pint | PASS |
| PHPStan L5 | [OK] No errors |
| ESLint | PASS |
| Vite build | PASS (300 ms) |

### Catatan / batasan yang disadari
- Pembacaan `content:version` menambah **1 query per request**. Saya **tidak** memoize-nya
  per request: instance `ContentCache` bukan singleton, dan memo di proses panjang
  (queue/Octane) bisa membuat versi basi selamanya. Satu query ini harga dari invalidasi
  yang benar.
- Cache menyimpan koleksi penuh per resource. Untuk skala situs ini (puluhan record) tidak
  masalah; kalau konten tumbuh ribuan, perlu cache per halaman.
- Deploy yang mengosongkan cache akan mengembalikan versi ke 1 — aman, karena fragmen lama
  ikut terhapus di store yang sama.

### Lanjutan
- Image WebP (`registerMediaConversions`), Lighthouse baseline.

---

## 2026-12-07 - Task 3.2 Tahap 3: WebP Conversions

**Session Type**: Performance  
**Tasks**: Task 3.2 — konversi gambar WebP + srcset  
**Status**: ✅ DONE — 486 test pass, Pint PASS, PHPStan 0 error

### Konversi yang didaftarkan

| Model | Koleksi | Konversi | Lebar | Format |
|---|---|---|---|---|
| BlogPost | `featured_image` | `card` / `hero` | 800 / 1600 | webp q82 |
| CaseStudy | `featured_image` | `card` / `hero` | 800 / 1600 | webp q82 |
| CaseStudy | `gallery` | `card` | 800 | webp q82 |
| TeamMember | `photo` | `avatar` | 256 | webp q82 |

`avatar` 256px dipilih karena foto tim dirender 96–128 CSS px → 2x untuk layar retina.
Semua konversi `nonQueued()`: file dibuat saat upload, tidak butuh queue worker
(`QUEUE_CONNECTION=database` tapi tidak ada jaminan worker jalan di produksi).

### Tiga masalah yang ditemukan saat implementasi

**1. `getFirstMediaUrl($collection, $conversion)` TIDAK punya fallback.**
Ia mengembalikan path konversi walaupun file-nya belum pernah dibuat → browser dapat
**404**, bukan gambar asli. Karena itu semua view memakai trait baru
`App\Models\Concerns\ResolvesMediaUrls`:

- `firstMediaUrl($collection, ...$conversions)` → `Media::getAvailableUrl()`, yang mengecek
  `generated_conversions` dulu lalu jatuh ke file asli.
- `mediaSrcset($collection, [conversion => width])` → string srcset.

**2. Konversi menaikkan ukuran file gambar kecil (upscaling).**
Regenerasi pertama: placeholder 300×200 706 B menjadi `card` 1440 B dan `hero` 4450 B —
**lebih besar** dari aslinya, karena dinaikkan ke 800/1600. Diperbaiki dengan
`->width($px, [Constraint::PreserveAspectRatio, Constraint::DoNotUpsize])`. Hasil ulang:
300×200 → `card`/`hero` tetap 300×200, 514 B (turun dari 706 B).

**3. `Conversion` memakai `@mixin ImageDriver`** sehingga PHPStan mengira hasil
`->width()` bertipe `ImageDriver` dan menolak `->nonQueued()`. Urutan chain diubah jadi
`performOnCollections() → nonQueued() → width() → format() → quality()` — semantiknya sama,
tapi tipe tetap `Conversion` sampai method real terakhir.

### srcset

Dua gambar cover (featured `/blog` dan cover artikel) memakai `srcset` 800w/1600w +
`sizes`, karena keduanya full-width (hingga 1280px) sementara layar ponsel hanya ~400px.

`mediaSrcset()` mengembalikan string kosong kalau **ada** konversi yang belum dibuat.
Alasannya: ladder setengah jadi lebih buruk daripada tidak ada — kalau hanya file 800px
yang ada tapi `srcset` mengiklankannya untuk slot 1280px, browser tidak punya kandidat
lebih besar dan hasilnya buram. Tanpa `srcset`, `src` (yang sudah fallback-safe) yang dipakai.

### Yang sengaja TIDAK dikonversi

- **`og:image` dan JSON-LD image** tetap memakai file asli. Sebagian scraper sosial masih
  menolak WebP, dan gambar berbagi tidak dibatasi ukuran bandwidth halaman.
- **Blok gambar penulis** (`blocks/image`) tidak punya data rasio, jadi tidak dikonversi.

### Hasil ukuran (benchmark sintetis, foto 2400×1600 kualitas JPEG 90)

| Rendisi | Ukuran | vs asli |
|---|---|---|
| JPEG asli 2400×1600 q90 | 1.357,6 kB | — |
| `hero` webp 1600w q82 | 233,8 kB | **−83%** |
| `card` webp 800w q82 | 68,5 kB | **−95%** |

**Catatan jujur:** media di DB lokal hanya placeholder 300×200 706 B, jadi angka di DB lokal
tidak bermakna (justru lebih kecil dari konversinya sebelum DoNotUpsize). Angka di atas
dihasilkan dari gambar sintetis berukuran realistis dengan pipeline yang sama.

### Bukti runtime (DB lokal setelah `media-library:regenerate`)

```
/team        → /storage/9/conversions/tm1-avatar.webp
/            → /storage/6/conversions/cs1-card.webp
/case-studies→ /storage/6/conversions/cs1-card.webp
/about       → /storage/9/conversions/tm1-avatar.webp
```

### Test regresi (baru — `tests/Feature/Performance/MediaConversionTest.php`, 11 test)
1. Upload foto tim → konversi `avatar` ada, **magic bytes** `RIFF`/`WEBP` (bukan JPEG yang
   salah nama), tanpa worker.
2. Cover blog → `card` dan `hero` ada, keduanya WebP, lebar 800 dan 1600.
3. Konversi tidak pernah memperbesar gambar yang lebih kecil.
4. Halaman `/team` menunjuk ke avatar WebP.
5. `/blog` menunjuk ke `card` WebP (post lama, bukan featured).
6. Konversi hilang → jatuh ke file asli (disimulasikan `markAsConversionNotGenerated`).
7. Model tanpa media → string kosong, tidak melempar exception.
8. `og:image` tetap format asli.
9. Galeri case study memakai `card`.
10. Cover blog memuat `srcset` 800w + 1600w dan `sizes`.
11. `srcset` kosong saat ladder tidak lengkap.

### Bukti RED → GREEN
Menghapus registrasi konversi `avatar` sementara → 2 test **FAILED** (konversi tidak ada,
halaman tidak menampilkan URL WebP). Dipulihkan → **PASSED**.

### Verifikasi
| Gate | Hasil |
|---|---|
| Pest | **486 passed** (1.570 assertions), 0 failed — naik dari 475 (+11) |
| Pint | PASS |
| PHPStan L5 | [OK] No errors |
| ESLint | PASS |
| Vite build | PASS (322 ms) |

### Langkah deploy (baru — `app/deploy/README.md`)
`php artisan media-library:regenerate` **wajib** dijalankan sekali setelah deploy, karena
media lama diupload sebelum konversi didaftarkan. Tanpa itu halaman tetap jalan (fallback ke
asli), tapi gambar lama tetap seukuran aslinya.

### Temuan data lokal (bukan bug kode)
Tiga baris `media` milik BlogPost (id 13–15) adalah **orphan** — post pemiliknya sudah
terhapus saat reseed, jadi `/blog` lokal tidak menampilkan gambar sama sekali. Perlu
pembersihan data lokal terpisah; tidak memengaruhi kode maupun test (test memakai
`Storage::fake`).

### Lanjutan
- Lighthouse baseline + script (`docs/perf/`).

---

## 2026-12-07 - Task 3.2 Tahap 5: Lighthouse Baseline + Budget

**Session Type**: Performance
**Tasks**: Task 3.2 — harness Lighthouse, budget, dan baseline
**Status**: ✅ DONE — 6/6 halaman di dalam budget, 487 test pass, Pint PASS, PHPStan 0 error

### Yang dibangun

| File | Isi |
|---|---|
| `app/tools/perf/run.mjs` | Harness: boot server, audit 3×, median, bandingkan budget, tulis laporan, exit code |
| `app/tools/perf/budgets.json` | Daftar halaman + ambang batas |
| `app/tools/perf/router.php` | Router `php -S` yang meng-gzip aset seperti Nginx |
| `app/tools/perf/seed-media.php` | Menempel gambar fixture ke DB sekali pakai (CI) |
| `docs/perf/latest.md` / `.json` | Baseline terakhir (di-commit) |
| `docs/perf/README.md` | Cara jalan, alasan desain, arti tiap budget |

Harness sengaja **tidak** masuk `app/package.json` sebagai dependency: Lighthouse +
chrome-launcher menarik puluhan paket yang tidak ada hubungannya dengan build frontend.
`package.json` hanya menambah dua alias: `npm run lighthouse` dan `npm run lighthouse:setup`.

### Empat masalah yang ditemukan saat mengukur (bukan saat menulis kode)

**1. `php -S` mengirim aset tanpa kompresi.**
Audit pertama: FCP 2754 ms, LCP 3429 ms, CSS 74 kB. Produksi mengirim CSS itu 12,5 kB
(gzip), jadi angka tadi mengukur ~2,7× byte yang sebenarnya — budget akan ditulis
mengelilingi fiksi. `router.php` meng-gzip tipe file yang sama dengan Nginx
(css/js/svg/json/html; woff2/webp tidak, sudah terkompresi). Setelah itu LCP turun ke
~1,97 s tanpa satu pun perubahan pada aplikasi.

**2. `APP_URL` tidak cocok dengan origin audit → semua gambar diblokir CSP.**
Laravel membangun URL absolut dari `APP_URL` (`http://localhost`), sementara Chrome
membuka `http://127.0.0.1:<port>`. `img-src 'self'` menolak setiap gambar: best
practices jatuh ke 92, seluruh byte gambar hilang dari laporan, dan halaman yang diukur
bukan halaman yang dilihat pengguna. Server harness sekarang dijalankan dengan
`APP_URL`/`ASSET_URL` = origin audit.

**3. Kegagalan navigasi dilaporkan sebagai skor 0, bukan error.**
Satu run mengembalikan performance `0` dengan semua metrik `null` (Chrome gagal merekam
trace). Kalau itu dicatat apa adanya, laporan berbohong: terlihat seperti regresi
katastrofik padahal halamannya baik-baik saja. Sekarang `runtimeError` melempar error.
`NO_NAVSTART`/`NO_DOCUMENT_REQUEST` di-retry sampai 3× karena itu race trace Chrome,
bukan sifat halaman — dan retry itu memang terpakai satu kali saat pengujian.

**4. Gambar LCP di `/case-studies` di-lazy-load.**
`lcp-discovery-insight` menunjukkan elemen LCP adalah kartu pertama, yang diberi
`loading="lazy"` → satu round trip tambahan. Kartu pertama sekarang
`fetchpriority="high"` (sisanya tetap lazy). LCP 2044 → 1969 ms.

### Budget dan alasannya

| Metrik | Budget | Baseline | Alasan |
|---|---:|---:|---|
| performance | 95 | 98–99 | Cukup ketat untuk menangkap regresi nyata |
| accessibility | 95 | 95–99 | Lantai hari ini; 95 di `/` dan `/blog` karena temuan kontras (lingkup 3.3) |
| best-practices | 100 | 100 | Di bawah 100 = error console / peringatan keamanan |
| seo | 100 | 100 | Di bawah 100 = meta tag atau crawlability rusak |
| FCP | 2000 ms | ~1660 ms | Di atas hasil ukur, di bawah 2754 ms baseline sebelum perbaikan font/CSP |
| LCP | 2500 ms | 1962–2115 ms | Ambang "good" Core Web Vitals; baseline lama 3429 ms |
| TBT | 200 ms | 0 ms | Ambang lab standar; tidak ada script blocking |
| CLS | 0.05 | ~0.000 | Setengah ambang standar; dimensi gambar sudah dicadangkan |
| total-byte-weight | 250 kB | 162–181 kB | Menangkap regresi yang justru dicegah WebP: satu JPEG asli 1357 kB langsung menembus |

### Baseline (median 3 run, mobile 412×823, simulated throttling)

| Halaman | Perf | A11y | BP | SEO | LCP | CLS | TBT | Berat |
|---|---:|---:|---:|---:|---:|---:|---:|---:|
| `/` | 99 | 95 | 100 | 100 | 1967 ms | 0.000 | 0 ms | 165 kB |
| `/services` | 99 | 98 | 100 | 100 | 1977 ms | 0.000 | 0 ms | 162 kB |
| `/blog` | 98 | 95 | 100 | 100 | 2115 ms | 0.000 | 0 ms | 181 kB |
| `/case-studies` | 99 | 99 | 100 | 100 | 1969 ms | 0.000 | 0 ms | 164 kB |
| `/team` | 99 | 98 | 100 | 100 | 2029 ms | 0.000 | 0 ms | 165 kB |
| `/about` | 99 | 98 | 100 | 100 | 1962 ms | 0.000 | 0 ms | 165 kB |

Target Gate 3 (LCP < 2,5 s, CLS < 0,1, Performance > 90, A11y > 95) **terpenuhi semua**.

### Temuan yang dibawa ke Task 3.3 (tidak diperbaiki di sini)

- `color-contrast` gagal di `/` dan `/blog` — skor A11y 95 tepat di lantai budget.
- `heading-order` gagal di **semua** halaman (urutan heading tidak menurun berurutan).

Keduanya sengaja tidak disentuh: Task 3.2 soal performa, dan memperbaikinya sekarang
akan mencampur dua lingkup dalam satu commit.

### CI: mingguan, non-blocking

Job `lighthouse` di `ci.yml`: `schedule` Senin 03:00 UTC + `workflow_dispatch`,
`continue-on-error: true`, `--runs=1`, artefak `latest.md`/`latest.json` disimpan 30 hari.
Runner bersama di bawah simulated throttling terlalu bising untuk dijadikan gerbang merge;
job merah berarti "baca laporannya", bukan "branch rusak".

### Test regresi
Test baru `the first case study card is prioritized and the rest are lazy` (AssetHintsTest).
**Bukti RED → GREEN:** `git checkout` pada `case-studies.blade.php` (kembali ke
`loading="lazy"` di semua kartu) → 1 test **FAILED** di baris 147. Dipulihkan → **PASSED**.

### Verifikasi
| Gate | Hasil |
|---|---|
| Lighthouse | 6/6 halaman di dalam budget, 0 violation |
| Pest | **487 passed** (1.574 assertions) — naik dari 486 (+1) |
| Pint | PASS |
| PHPStan L5 | [OK] No errors |
| ESLint | PASS |
| Vite build | PASS (342 ms) |

### Catatan data lokal
`tools/perf/seed-media.php --yes` menempel 3 gambar fixture ke 3 post blog lokal
(sebelumnya post tidak punya gambar karena media-nya orphan). Ini data lokal, bukan kode;
tidak dijalankan otomatis di dev.

### Lanjutan
- Task 3.3 Accessibility (kontras + heading order) — Gate 3 belum bisa ditutup tanpanya.
- Task 3.5 Analytics.
- Catatan approval Task 3.1 di `REVIEW_GATES.md` masih placeholder.

---

## 2026-12-07 - Task 3.2.1: Perbaikan temuan a11y dari baseline Lighthouse

**Session Type**: Performance / Accessibility
**Tasks**: Task 3.2.1 — menutup defect yang ditemukan tapi belum diperbaiki di Task 3.2
**Status**: ✅ DONE — A11y 95/98/99 → **100 di 6 halaman**, 0 audit gagal, 491 test pass

### Kenapa ada tahap ini

Laporan Task 3.2 menulis "6/6 halaman di dalam budget, 0 violation". Itu benar, tapi
menyesatkan: **budget lulus ≠ tidak ada audit gagal**. Ada dua defect nyata yang tidak
diperbaiki dan tidak terlihat dari angka ringkasan.

### Tiga defect yang diperbaiki

**1. Kontras di `/` — `text-accent-700` (#927c0c) di atas slate-50 = 3,93:1.**
Dipakai untuk label peran tim di home. Butuh 4,5:1 untuk teks normal.
Diperbaiki dengan token baru `--color-accent-800: #7a6608` = **5,38:1** (5,63:1 di atas putih).

**2. Kontras di `/blog` — label "FEATURED" `text-accent` (#D4A843) di atas slate-50 = 2,12:1.**
Ini yang paling parah: bukan "sedikit di bawah standar", praktis tidak terbaca.
Sekarang memakai `text-accent-800` yang sama.

Token `--color-accent` **tidak** diubah: emas brand itu dipakai untuk border, fill, focus
ring, dan teks mode gelap — semuanya sah. Yang salah hanya pemakaiannya sebagai teks di
atas latar terang. Komentar di CSS menjelaskan aturan itu supaya tidak terulang.

**3. `heading-order` gagal di keenam halaman — footer memakai `<h4>` setelah `<h2>`.**
Lompat dua level. Karena heading terakhir setiap halaman adalah `h2`, footer diubah ke
`<h3>` (valid: `h2`→`h3`), satu file, tiga tag.

### Dua kesalahan proses yang saya perbaiki, bukan hanya gejalanya

**Budget A11y saya pasang tepat di angka skor.** 95 = 95. Itu bukan pagar, itu deskripsi —
skor 95 justru **dihasilkan oleh** defect kontras. Sekarang budget A11y = **100**.

**Harness menganggap "di dalam budget" = sukses.** Audit gagal bisa bersembunyi di balik
skor yang lolos. Ditambahkan:
- `--strict` (aktif default lewat `budgets.json`): **audit gagal = run gagal**, bukan hanya
  budget lewat.
- Kolom **Failed audits** di tabel laporan, dan hitungannya juga dicetak di konsol tiap
  halaman — terlihat bahkan saat run tidak strict.
- `latest.json` menyimpan `strictFailures`.

### Hasil ukur (strict, median 3 run)

| Halaman | Perf | A11y | BP | SEO | Audit gagal |
|---|---:|---:|---:|---:|---:|
| `/` | 99 | **100** | 100 | 100 | 0 |
| `/services` | 99 | **100** | 100 | 100 | 0 |
| `/blog` | 98 | **100** | 100 | 100 | 0 |
| `/case-studies` | 98 | **100** | 100 | 100 | 0 |
| `/team` | 99 | **100** | 100 | 100 | 0 |
| `/about` | 99 | **100** | 100 | 100 | 0 |

LCP tetap 1,96–2,12 s, CLS ~0,000. Tidak ada regresi performa dari perubahan warna
(token CSS, bukan gambar/script).

### Test regresi — `tests/Feature/Accessibility/ContrastAndHeadingTest.php` (4 test)

1. Token emas untuk teks memenuhi 4,5:1 terhadap slate-50 **dan** putih. Rasio dihitung
   dari nilai token di CSS, bukan dari string hex — jadi mengganti shade tetap boleh
   selama hasilnya terbaca.
2. `text-accent-700` tidak boleh muncul lagi di view mana pun (token itu 3,93:1).
3. **Tidak ada halaman publik yang melompati level heading** — 10 URL (6 listing + 3
   detail + contact), dialog/template dikeluarkan karena tidak dirender (sama seperti axe).
4. Footer memakai `h3`, bukan `h4`.

**Bukti RED → GREEN:** `git checkout` pada footer + dua view dan menghapus token
`accent-800` → **4 test FAILED**; harness juga keluar dengan **exit 1** dan melaporkan
`accessibility 98 > 100` di 5 halaman + `heading-order` di 6 halaman. Dipulihkan →
**4 passed**, harness exit 0.

### Verifikasi
| Gate | Hasil |
|---|---|
| Lighthouse (strict) | 6/6 dalam budget, **0 audit gagal**, A11y 100 |
| Pest | **491 passed** (1.742 assertions) — naik dari 487 (+4) |
| Pint | PASS |
| PHPStan L5 | [OK] No errors |
| ESLint | PASS |
| Vite build | PASS (304 ms) |

### Batas yang tetap jujur

Ini **bukan** Task 3.3. Yang belum diperiksa sama sekali: keyboard navigation, focus
management/visible focus, ARIA pada komponen interaktif, alt text di luar yang sudah ada,
dan uji screen reader. A11y 100 dari Lighthouse hanya berarti audit otomatis lulus —
bukan berarti situs ramah pembaca layar.

### Lanjutan
- Task 3.3 Accessibility (audit manual: keyboard, focus, ARIA, screen reader).
- Task 3.5 Analytics.

---

## 2026-12-07 - Task 3.3: Accessibility audit & fixes

**Session Type**: Accessibility
**Tasks**: Task 3.3 — semantic HTML, kontras, focus, ARIA, label form, alt text, keyboard nav, screen reader
**Status**: ✅ DONE & APPROVED — 38 halaman, **0 axe violation, 0 focus stop tanpa indikator**, 499 test pass, uji manual VoiceOver + Safari di 10 halaman **tanpa temuan**.

### Kenapa harness baru, bukan hanya Lighthouse

Lighthouse menjalankan axe, tapi hanya sebagian aturan dan melaporkan **skor**, bukan
rule id + node. Ia juga tidak bisa menilai hal yang paling sering rusak di keyboard:
apakah elemen yang menerima fokus benar-benar menampilkan indikator. Jadi dibuat
`app/tools/a11y/` — axe-core penuh (semua aturan) **plus** Tab walk nyata: harness
menekan Tab sampai 80 kali per halaman dan mencatat apakah fokus punya outline atau
box-shadow.

`color-contrast` sengaja dimatikan di axe: matematika warnanya berbeda dari Lighthouse
di beberapa kasus gradient, dan kontras sudah dijaga dua kali (budget Lighthouse 100 +
`ContrastAndHeadingTest` yang menghitung rasio dari token CSS). Menyalakannya lagi di
sini hanya menambah false positive di hero gradient.

### Defect yang ditemukan harness (dan diperbaiki)

**1. Language switcher — dua bug sekaligus.**
`aria-current="locale"` bukan token ARIA yang sah; assistive tech tidak membacanya.
Diganti `"true"`. Lalu setelah diganti, harness menangkap `label-content-name-mismatch`
(WCAG 2.5.3): teks terlihat "ID"/"EN" tidak termuat dalam `aria-label="Bahasa Indonesia"`.
Nama aksesibel sekarang `"ID — Bahasa Indonesia"` / `"EN — English"`.

**2. Navigasi tidak menandai halaman aktif.** Ditambahkan `aria-current="page"` di
desktop **dan** mobile, dengan pola `match` (`services*`) supaya halaman detail
(`/service/{slug}`) tetap menandai "Layanan". Label navigasi mobile yang tadinya
hardcoded `"Mobile navigation"` sekarang memakai terjemahan.

**3. Form kontak — error tidak pernah sampai ke pembaca layar.** Sebelumnya `<p>` error
berdiri sendiri tanpa `id`, dan input tidak menunjuk ke sana. Sekarang tiap field punya
`aria-describedby="<field>-error"` + `aria-invalid="true"`, plus ringkasan error
`role="alert"` di atas form saat submit gagal. Tanda wajib `*` sekarang `aria-hidden`
dengan teks sr-only "(wajib diisi)" — sebelumnya pembaca layar tidak pernah tahu field
itu wajib.

**4. Dialog profil tim.** Native `<dialog>` sudah menangani focus trap dan `Esc`, tapi
belum punya nama aksesibel. Ditambahkan `aria-labelledby` ke heading nama +
`aria-haspopup="dialog"` pada tombol pemicu.

**5. Ikon dekoratif.** 5 dari 6 `<svg>` di halaman kontak tidak `aria-hidden`, jadi
pembaca layar mengumumkannya sebagai grafik tanpa nama. Semua ikon dekoratif sekarang
`aria-hidden="true"`.

**6. Kontras focus ring (WCAG 1.4.11).** Ring emas `#D4A843` di latar putih hanya 2,1:1;
indikator fokus butuh 3:1. Ring di latar terang diganti `accent-800` (5,38:1), mode
gelap tetap `accent`. Komponen tombol memakai ring navy dengan offset putih.

### Hasil ukur

```
0 axe violation(s), 0 focus stop(s) without indicator   (38 URL, ID + EN)
```

Lighthouse tetap: A11y **100** di 6 halaman, 0 audit gagal, LCP 1,96–2,12 s.

### Test regresi — `FormAndNavAccessibilityTest.php` (7 test)

Asosiasi error per field, ringkasan `role="alert"`, teks wajib sr-only, semua ikon kontak
`aria-hidden`, label-in-name language switcher, `aria-current="page"` di kedua layout +
halaman detail, dan skip link → `<main>`.

`LanguageSwitcherTest` lama ternyata **mengunci bug**: ia meng-assert
`aria-current="locale"`. Diperbarui ke `"true"`.

**Bukti RED → GREEN:** `git stash` seluruh perubahan view → **6 test FAILED**; `git stash
pop` → **7 passed**.

### CI

Job `a11y` baru: blocking (bukan `continue-on-error`) di setiap push/PR, karena axe
deterministik — ia membaca DOM, bukan timing. Lighthouse tetap mingguan/non-blocking
karena alasan sebaliknya.

### Uji manual — dijalankan, lulus

Approver menjalankan pass penuh **§4 (keyboard) + §5 (screen reader)** di **10 halaman**,
dengan **VoiceOver + Safari** di macOS, **tanpa temuan** (2026-12-07).

| Lapis | Cakupan | Hasil |
|---|---|---|
| axe-core penuh + Tab walk | 38 URL | 0 violation, 0 focus stop tanpa indikator |
| Lighthouse a11y (strict) | 6 halaman | 100 ×6, 0 audit gagal |
| Test regresi | 8 test | PASS |
| Keyboard manual (§4) | 10 halaman | Lulus |
| Screen reader manual (§5) | 10 halaman, VoiceOver + Safari | Lulus |

Yang diuji manual mencakup hal yang tidak bisa dibuktikan mesin: skip link benar-benar
melompat ke konten, urutan fokus masuk akal, dialog tim mengembalikan fokus ke tombol
pemicu, error form diumumkan, hierarki heading terbaca urut, landmark tidak ambigu,
alt text dan ikon dekoratif diucapkan dengan benar.

**Batas yang tetap dicatat:** satu pasangan AT + browser (VoiceOver + Safari), karena
approver memakai MacBook dan NVDA bersifat Windows-only. Kriteria Gate 3 berbunyi
"NVDA/VoiceOver" sehingga terpenuhi lewat screen reader natif platform. Panduan +
`npm run a11y:serve` tetap tersedia bila suatu saat perlu pass di Windows.

Admin panel tidak termasuk cakupan. Lighthouse a11y 100 + axe 0 tetap **bukan** bukti
ramah pembaca layar dengan sendirinya — uji manual di atas yang menutup celah itu.

### Akses uji manual (untuk pengujian berikutnya)

- `npm run a11y:serve` → `http://127.0.0.1:8123` dengan build produksi + router gzip,
  `APP_URL`/`ASSET_URL` dikunci ke origin yang sama supaya CSP tidak memblokir gambar
  saat menguji alt text.
- `docs/a11y/manual-checklist-id.md` — panduan referensi berbahasa Indonesia: perintah
  VoiceOver dan NVDA, outline heading yang diharapkan per halaman, urutan landmark,
  langkah uji error form. Bukan formulir tanda tangan.
- Menemukan satu defect lagi saat menyiapkan uji ini: dua landmark `<nav>` memakai nama
  aksesibel yang sama ("Navigasi utama"), sehingga daftar landmark membingungkan. Nav
  mobile sekarang bernama "Navigasi utama (seluler)"; dijaga test baru.

### Verifikasi
| Gate | Hasil |
|---|---|
| axe-core (38 URL) | **0 violation** |
| Tab walk (38 URL) | **0 focus stop tanpa indikator** |
| Lighthouse (strict) | A11y **100** ×6, 0 audit gagal |
| Pest | **499 passed** (1.790 assertions) — naik dari 491 (+8) |
| Pint | PASS |
| PHPStan L5 | [OK] No errors |
| ESLint | PASS |
| Vite build | PASS |

### Lanjutan
- Task 3.4 Security.
- Task 3.5 Analytics.
- Opsional: pass NVDA di Windows memakai `npm run a11y:serve` +
  `docs/a11y/manual-checklist-id.md` (tidak tersedia di lingkungan Mac approver;
  VoiceOver sudah lulus).

---

## 2026-12-07 - Task 3.4: Security hardening & headers

**Tasks**: Task 3.4 — CSP nonce, security headers, CSRF, rate limiting, sanitasi input, validasi upload, 2FA admin  
**Status**: implementasi selesai, menunggu review Gate 3

### Temuan audit: sebagian sudah dibangun di Task 2.0

Task ini **bukan** greenfield. Commit `9475065` sudah memasang CSP nonce, security
headers, TOTP 2FA, dan sanitasi input. Audit menemukan empat celah nyata dan satu
celah konfigurasi; sisanya diverifikasi ulang, bukan ditulis ulang.

| Komponen | Sebelum | Tindakan |
|---|---|---|
| CSP nonce per request | Ada, enforcing (bukan report-only) | Dipertahankan; tambah `Cross-Origin-Resource-Policy` + `X-Permitted-Cross-Domain-Policies` |
| Security headers | `nosniff`, `XFO`, `Referrer-Policy`, `Permissions-Policy`, `X-XSS-Protection`, `COOP` | Ditambah 2 header di atas |
| HSTS | Hanya kalau `$request->secure()` | Diperbaiki akar masalahnya: trusted proxy (lihat bawah) |
| CSRF | 21/21 form punya `@csrf` | Diverifikasi, tidak berubah |
| Sanitasi input | `strip_tags` di form kontak; block editor memakai allowlist | Diverifikasi, tidak berubah |
| SQL injection | 0 `DB::raw`/`whereRaw`/`selectRaw`; hanya Eloquent | Diverifikasi, tidak berubah |
| 2FA TOTP | Ada; tidak ada recovery code, kode bisa di-replay dalam window 30 detik | Recovery code + anti-replay |
| Rate limit login | `throttle:5,1` — **per IP saja** | Limiter `login` dua bucket: per IP **dan** per email |
| Rate limit global | Tidak ada | Limiter `public` 300/menit per IP |
| Upload berkas | **Tidak ada endpoint sama sekali** (tidak ada `type="file"` di view mana pun) | Endpoint + rule validasi ketat + UI admin |
| Trusted proxy | Tidak ada | `TRUSTED_PROXIES` → HSTS & secure cookie hidup di belakang proxy |
| Cookie sesi | `SESSION_SECURE_COOKIE` tidak diset | Didokumentasikan di `.env.example` + `deploy/README.md` |

**Celah yang paling berbahaya bukan yang terlihat:** throttle login lama hanya
mengunci per alamat IP. Botnet dengan seribu IP tetap mendapat lima tebakan per
menit untuk satu akun — cukup untuk menebak password lemah. Limiter baru mengunci
per email, jadi rotasi IP tidak menambah kuota.

### Perubahan

**1. Rate limiting** (`AppServiceProvider::configureRateLimiting()`)

- `public`: 300/menit per IP, dipasang di semua route publik (grup ID + EN,
  sitemap, robots). Cukup longgar untuk NAT kantor dan crawler, cukup ketat untuk
  mencegah enumerasi.
- `login`: 20/menit per IP **dan** 5/menit per email. Email dinormalisasi
  (`Str::lower`). Konsekuensi yang diterima: penyerang bisa mengunci satu email
  selama satu menit — lebih murah daripada password yang berhasil ditebak.
- Throttle form kontak (`3/10 menit`) dan upload admin (`30/menit`) tidak berubah.

**2. Upload gambar admin**

- `POST /admin/media` + `DELETE /admin/media/{media}`, hanya untuk role
  `admin`/`editor` (FormRequest `authorize`).
- `MediaUploadRequest`: MIME terdeteksi (`image/jpeg|png|webp`), ekstensi
  (`jpg|jpeg|png|webp`), maksimal 5 MB, dimensi 200–4000 px. **SVG dikecualikan**
  karena bisa membawa `<script>` dan disajikan dari origin yang sama.
- Target tidak pernah berupa nama kelas dari request: `MediaTargets` adalah
  allowlist (`blog-post`, `case-study`, `team-member`) beserta koleksi yang sah.
  Model di-resolve dari peta itu, jadi request tidak bisa menyentuh model lain.
- Hapus dibatasi ke media yang menempel pada model allowlist, sehingga route ini
  bukan endpoint penghancur media generik.
- UI: komponen `<x-admin.media-field>` (preview, ganti, hapus) di form blog, studi
  kasus (termasuk galeri), dan tim. Pada form "create" komponen menampilkan
  instruksi simpan-dulu, karena media butuh ID record.

**3. 2FA: recovery code + anti-replay**

- Migrasi `two_factor_recovery_codes` (JSON, hash) dan
  `two_factor_last_used_step`.
- Konfirmasi 2FA membuat **8 kode sekali pakai** (`XXXXX-XXXXX`, alfabet tanpa
  karakter mirip: tanpa I/L/O/0/1). Plaintext hanya ada di session flash satu
  halaman; yang tersimpan hanya `Hash::make()` dari kode ternormalisasi.
- Kode pemulihan diterima di halaman challenge (huruf besar/kecil dan tanda hubung
  diabaikan). Setiap kode dihapus dari set setelah dipakai.
- TOTP anti-replay: langkah waktu yang cocok disimpan; kode dengan step ≤ step
  terakhir ditolak. Tanpa ini, kode yang terlihat (shoulder surfing, log proxy,
  screenshot) bisa dipakai ulang selama window 30 detik + toleransi drift ±1 step.
- Regenerasi kode pemulihan butuh password saat ini dan membatalkan seluruh set
  lama. Disable 2FA membersihkan secret, kode, dan state replay.

**4. Trusted proxy & cookie**

- `bootstrap/app.php` membaca `TRUSTED_PROXIES` (`*` atau daftar CIDR) lewat
  `App\Support\TrustedProxies::parse()`. Header yang dipercaya:
  `X-Forwarded-For|Host|Port|Proto`.
- Tanpa ini, di belakang Cloudflare/Nginx `$request->secure()` selalu false:
  HSTS tidak pernah dikirim dan cookie `Secure` tidak pernah dipasang — dua
  kontrol yang tampak "ada di kode" tapi mati di produksi.
- `.env.example` mendokumentasikan `TRUSTED_PROXIES`, `SESSION_SECURE_COOKIE`,
  `SESSION_SAME_SITE`, `SESSION_ENCRYPT`, `TELESCOPE_ENABLED`.
- `deploy/README.md` diperluas: peringatan bahwa `TRUSTED_PROXIES=*` hanya boleh
  dipakai kalau app tidak bisa diakses langsung, dan batas upload PHP
  (`upload_max_filesize`, `post_max_size`) harus ≥ 6 MB agar pesan error berasal
  dari validasi aplikasi.

### Test baru (33)

| Berkas | Cakupan |
|---|---|
| `tests/Feature/Admin/MediaUploadTest.php` (11) | upload sah (admin/editor), guest ditolak, SVG ditolak, PHP script bernama `.png` ditolak, PNG berekstensi `.php` ditolak, >5 MB ditolak, dimensi terlalu kecil ditolak, target/koleksi tak dikenal ditolak, hapus, form upload tidak bersarang di form konten |
| `tests/Feature/Http/RateLimitTest.php` (4) | konfigurasi limiter `public`, dua bucket `login`, 6 kegagalan dari 6 IP berbeda tetap 429, route publik memakai `throttle:public` |
| `tests/Feature/Http/TwoFactorRecoveryTest.php` (7) | 8 kode tersimpan sebagai hash, kode pemulihan sekali pakai, format longgar diterima, TOTP replay ditolak, step tidak lebih baru ditolak, kode setup tidak bisa dipakai ulang untuk login, regenerasi butuh password + membatalkan set lama, disable membersihkan state, halaman keamanan merender state pending/aktif |
| `tests/Feature/Http/TrustedProxiesTest.php` (6) | parsing env (null/`*`/satu/list), proxy tepercaya + `X-Forwarded-Proto` → HSTS, header dari IP tak tepercaya diabaikan |
| `SecurityHardeningTest` / `SecurityHeadersTest` (+2) | `script-src` non-local tanpa `'unsafe-inline'`; `Cross-Origin-Resource-Policy` + `X-Permitted-Cross-Domain-Policies` |

`phpunit.xml` menetapkan `TRUSTED_PROXIES=127.0.0.1` supaya dua test perilaku
proxy bisa berjalan tanpa mengubah default aplikasi.

### Verifikasi

| Gate | Hasil |
|---|---|
| Pest | **532 passed** (1.922 assertions) — naik dari 499 (+33) |
| Pint | PASS |
| PHPStan | [OK] No errors |
| ESLint | PASS |
| Vite build | PASS |
| axe-core (38 URL) | 0 violation, 0 focus stop tanpa indikator |
| Lighthouse (strict, 3 run median) | Perf 98–99, A11y 100 ×6, 0 audit gagal |

### Risiko residual (dicatat, tidak disembunyikan)

1. **CSP masih mengizinkan `'unsafe-eval'`** karena Alpine.js mengevaluasi
   ekspresi `x-*` dengan `Function`. Menghapusnya berarti mengganti mekanisme
   reaktivitas Alpine; itu perubahan arsitektur front-end, bukan hardening.
2. **`img-src https:`** membolehkan gambar dari origin https mana pun. Dilonggarkan
   untuk media/OG image eksternal; `default-src 'self'` tetap menahan script/style.
3. **2FA bersifat opt-in per user**, bukan dipaksa global — sesuai kriteria
   "configurable". Enforcement global butuh keputusan operasional (siapa yang
   boleh dikecualikan) dan belum diminta.
4. **Rate limiter memakai cache store.** Di produksi store-nya database; kalau
   cache dibersihkan, hitungan throttle ikut hilang. Ini dapat diterima, tetapi
   bukan penghitung yang tahan restart.
5. **Upload belum punya virus scan** dan tidak memeriksa EXIF. Keduanya di luar
   cakupan Task 3.4; MIME + ekstensi + dimensi menutup vektor upload paling umum.

### Lanjutan
- Task 3.5 Analytics.
- Review Gate 3 (3.1–3.4 sudah terpenuhi; 3.5 masih terbuka).

---

---

## 2026-12-08 - Task 3.4 lanjutan: penutupan risiko residual A, B, C

**Tasks**: tindak lanjut review Task 3.4 — header file statis (A), throttle 2FA
per akun (B), hitungan login hanya untuk kegagalan + command unlock (C)
**Status**: implementasi selesai, menunggu review
**Branch**: `feature/gate-2-b2b-lead-generation` (belum di-push)

Review Task 3.4 menemukan tiga celah yang tidak tertutup oleh test saat itu.
Ketiganya ditutup sekarang, masing-masing dengan commit yang bisa di-revert
sendiri:

| Commit | Isi |
|---|---|
| `55c5752` | nosniff + CSP sandbox untuk file statis (A, versi awal) |
| `201a7c1` | menutup celah runtime Nginx `location /`, config server-level Apache, skrip verifikasi (A lanjutan) |
| `f2e6a8c` | throttle challenge 2FA per akun (B) |
| `7b667f9` | hanya kegagalan login yang dihitung + `admin:unlock-login` (C) |
| commit docs ini | PROGRESS_LOG, REVIEW_GATES, plan doc |

### Koreksi klaim Task 3.4

Laporan Task 3.4 menyebut `nosniff` sebagai mitigasi untuk berkas upload.
Itu **salah untuk file statis**: `SecurityHeaders` adalah middleware Laravel,
dan berkas di `public/` serta `public/storage/` dilayani Apache/Nginx langsung
tanpa melewati PHP. Sebelum commit A, `GET /build/manifest.json` hanya membawa
`Content-Type` — tanpa `nosniff`, tanpa CSP. Klaim yang benar: header baseline
berlaku untuk respons PHP; header file statis baru aktif setelah perubahan A.

### A. Header keamanan untuk file statis

| | Sebelum | Sesudah |
|---|---|---|
| `/build/manifest.json` | hanya `Content-Type` | `X-Content-Type-Options: nosniff` |
| `/favicon.ico` (Nginx) | tanpa nosniff | `nosniff` |
| `/storage/<upload>` | tanpa header | `nosniff` + `CSP: default-src 'none'; sandbox` |
| `/` (halaman PHP) | 1 CSP | tetap **tepat 1** CSP |

Perubahan: `public/.htaccess` (nosniff untuk ekstensi statis, CSP sandbox
di-scope ke `/storage/`), `deploy/nginx-cache-headers.conf.example` (nosniff di
empat `^~` location **dan** `location /`), `deploy/apache-static-headers.conf.example`
(ekuivalen level server untuk `AllowOverride None`, memakai `<LocationMatch>`
karena target symlink `/storage/` ada di luar document root), dan
`deploy/verify-static-headers.sh` (cek runtime yang exit non-zero bila gagal).

Bukti runtime: **Apache 2.4.67 + mod_php** (dua mode: `.htaccess` dengan
`AllowOverride All`, dan config server-level dengan `AllowOverride None`) serta
**Nginx 1.31.10 + PHP-FPM 8.6**. Skrip verifikasi lolos di keduanya. Skrip juga
gagal sesuai harapan terhadap `php artisan serve` (yang tidak menerapkan
`.htaccess`) dan terhadap simulasi CSP level server (2 header CSP → gagal),
membuktikan guard terhadap gotcha pewarisan `add_header` Nginx.

Catatan desain: CSP `always` sengaja menempel pada respons error di `/storage/`.
Berkas yang tidak ada tetap harus tersandbox kalau server menyajikan halaman
error HTML.

Test: `tests/Feature/Http/StaticAssetHeadersTest.php` (7 test, config test —
bukan runtime test; batas ini ditulis di komentar file).

### B. Throttle challenge 2FA per akun

`throttle:5,1` pada `admin.two-factor.verify` adalah bucket per IP. Kalau
password sudah bocor, kode 6 digit adalah satu-satunya penghalang, dan rotasi
alamat IP membeli kuota baru setiap kali. Limiter `two-factor` sekarang di-key
pada akun yang sedang menantang (`login.2fa.id`), dengan fallback ke IP hanya
bila tidak ada challenge tertunda.

Bukti runtime (`php artisan serve`, dua akun 2FA terkonfirmasi, satu alamat IP):

| | Sebelum | Sesudah |
|---|---|---|
| Akun A, tebakan 1–5 | 302 | 302 |
| Akun A, tebakan 6 | 429 | 429 |
| Akun B (IP sama), tebakan 1 | **429** (A mengunci B) | **302** |
| Akun B, tebakan 6 | 429 | 429 |

Test: 5 test baru di `RateLimitTest`, termasuk rotasi `REMOTE_ADDR` untuk akun
yang sama. Mengembalikan route ke `throttle:5,1` atau mengganti key limiter
kembali ke IP membuat test gagal (dijalankan, lalu dikembalikan).

### C. Hanya kegagalan yang menghitung + `admin:unlock-login`

`ThrottleRequests` memanggil `hit()` sebelum controller berjalan, jadi login
dengan password benar pun memakan kuota. Limiter `login` sekarang dibaca dan
ditulis lewat satu sumber kebenaran, `App\Support\LoginThrottle`:

- `check()` sebelum `Auth::attempt` → melempar 429 yang sama dengan middleware
  (termasuk `Retry-After`);
- `hit()` hanya saat password ditolak;
- `clear()` saat sukses, mereset bucket akun **dan** alamat (penting untuk NAT
  kantor);
- key memakai `md5($name.$key)` yang sama dengan `ThrottleRequests`, sehingga
  menambahkan kembali middleware tidak membuat bucket kedua yang tidak efektif.

Route `admin.login` tidak lagi memakai `throttle:login`; test lama yang
meng-assert middleware itu **diperbarui**, bukan dihapus.

Bukti runtime (lima browser berbeda, host sama, `php artisan serve`):

| Skenario | Sebelum | Sesudah |
|---|---|---|
| Login sukses 1–5 | 302 | 302 |
| Login sukses ke-6 | **429** — kuota habis oleh login sukses | **302** |
| 5 password salah lalu password benar | 429 | 429 (trade-off diterima) |
| Setelah `admin:unlock-login` | — | 302 |

Lockout per akun adalah konsekuensi yang **diterima**, bukan bug: OWASP ASVS
2.2.1 mewajibkan lockout per akun, dan lockout yang meloloskan password benar
bukan lockout. Jalur pemulihan operator: `php artisan admin:unlock-login <email>`
(menghapus bucket email dan bucket 2FA akun itu, dan melaporkan bila tidak ada
bucket aktif).

Test: 6 test baru di `RateLimitTest`. Menambahkan kembali `throttle:login` atau
menghapus `clear()` saat sukses membuat test gagal (dijalankan, lalu
dikembalikan).

### Verifikasi

| Gate | Hasil |
|---|---|
| Pest | **550 passed** (2.072 assertions) — 532 baseline → 539 setelah A → 544 setelah B → 550 setelah C |
| Pint | PASS |
| PHPStan | `[OK] No errors` |
| ESLint | PASS |
| Vite build | PASS |
| axe-core (38 URL) | 0 violation, 0 focus stop tanpa indikator |
| Lighthouse (strict) | A11y 100 ×6, perf 98–99, CLS 0, TBT 0 |

### Risiko residual yang masih terbuka

1. **Host produksi belum diuji.** Bukti A dibuat di Apache/Nginx lokal, bukan
   staging/produksi. `deploy/verify-static-headers.sh` disediakan untuk dijalankan
   di host nyata sebelum/sesudah deploy.
2. **CDN/proxy di depan** bisa menelan atau mengganti header statis; skrip akan
   menangkapnya, tetapi perbaikannya ada di konfigurasi CDN.
3. **Apache tetap butuh `mod_headers`** (dan `mod_expires` untuk cache). Tanpa
   modul itu blok `<IfModule>` dilewati tanpa error — skrip verifikasi yang
   menangkapnya.
4. **Bucket rate limiter memakai cache store.** Kalau cache dibersihkan, hitungan
   lockout ikut hilang. Untuk operasi normal ini tidak masalah; untuk audit
   forensik, hitungan tidak tahan restart. `admin:unlock-login` juga bergantung
   pada store yang sama.
5. **Lockout per akun masih bisa dipakai menekan pemilik akun** selama satu
   menit. Diterima dengan alasan di atas; command unlock adalah jalur keluar.
6. **`img-src https:` dan `'unsafe-eval'`** pada CSP halaman PHP tidak berubah —
   alasan lama tetap berlaku (media eksternal, reaktivitas Alpine.js).
7. **2FA tetap opt-in per user**, belum dipaksa global.

### Lanjutan
- Task 3.5 Analytics belum dimulai.

---

## 2026-12-08 - Task 3.5: Analytics & Monitoring

**Tasks**: GA4 consent-aware + custom events, Sentry, health check `/up`,
uptime monitoring, Telescope local/staging saja
**Status**: selesai, menunggu review

### Keputusan desain

- **GA4 mati total tanpa `GA_MEASUREMENT_ID`.** Bukan hanya "tidak memuat
  script": partial tidak dirender, banner tidak muncul, dan `SecurityHeaders`
  tidak menambahkan origin Google ke CSP. Situs tanpa GA tidak membawa izin
  yang tidak dipakai.
- **Consent disimpan di `localStorage`** (`quananta_analytics_consent`), bukan
  cookie: nilainya tidak ikut terkirim ke server di setiap request, dan
  penolakan sama permanennya dengan persetujuan. Event yang terjadi sebelum
  keputusan diantrekan di memori; diteruskan hanya bila pengunjung menerima,
  dibuang bila menolak.
- **`form_submit` dikirim saat event submit**, yaitu niat mengirim, bukan bukti
  tersimpan. Konversi sebenarnya tetap ada di `contact_submissions`; angka GA4
  tidak boleh diperlakukan sebagai hitungan lead.
- **Sentry tanpa PII.** `send_default_pii=false`; cookie, header otorisasi, dan
  IP tidak dilampirkan. Tanpa DSN, client tetap ada tetapi setiap pengiriman
  di-skip — tidak ada yang keluar dari server.
- **`/up` benar-benar menyentuh database.** Route bawaan framework hanya
  melaporkan "aplikasi bisa boot"; listener `DiagnosingHealth` membuka koneksi
  PDO, jadi container yang hidup tetapi tidak bisa query menjawab 500.
- **Telescope dipaksa mati di luar `local`/`staging`** oleh provider, dan gate
  `viewTelescope` membaca `TELESCOPE_ALLOWED_EMAILS`. Daftar kosong berarti
  tidak ada yang boleh, bukan semua boleh.

### Perubahan

- `resources/views/partials/analytics.blade.php` — blok config JSON
  (`#ga-config`, di-escape Blade) + banner consent tersembunyi.
- `resources/js/analytics.js` — loader consent-aware, antrean event,
  delegasi `data-ga-event` untuk click/submit, `data-ga-event-onload` untuk
  `service_view`/`case_study_view`.
- `app.js` memanggil `initAnalytics()` setelah DOM siap.
- `SecurityHeaders` menambah `googletagmanager.com` (script+connect) dan
  `*.google-analytics.com` / `*.analytics.google.com` (connect) hanya saat GA
  dikonfigurasi.
- Atribut event di hero, CTA band, blok CTA, form kontak, halaman service, dan
  case study.
- `sentry/sentry-laravel ^4.31` + `config/sentry.php` +
  `Integration::handles()` di `bootstrap/app.php`.
- `TelescopeServiceProvider` env-gating + allowlist email.
- `/up` + listener DB di `AppServiceProvider`.
- `deploy/uptime-monitoring.example.json` dan bagian 7 di `deploy/README.md`.
- i18n `site.analytics.*` (id/en).

### Test baru (25 PHP + 13 JS)

| File | Isi |
|---|---|
| `tests/Feature/Public/AnalyticsTest.php` (12) | markup tidak ada tanpa ID; banner+config ada dengan ID; config tidak memuat script; escaping ID berbahaya; CSP dengan/tanpa origin Google; atribut CTA/form/service/case study; tidak ada di halaman admin; dua locale |
| `tests/Feature/Http/HealthCheckTest.php` (6) | 200 HTML + JSON; listener DB benar-benar jalan; 500 saat probe melempar; tetap 200 saat maintenance; tidak memakai limiter publik |
| `tests/Feature/Http/SentryReportingTest.php` (4) | exception tertangkap lewat transport palsu; tidak ada user/PII; tanpa DSN tidak ada tujuan; halaman 500 tetap dirender |
| `tests/Feature/Http/TelescopeTest.php` (3) | mati di luar local/staging; allowlist; daftar kosong menolak semua |
| `resources/js/tests/analytics.test.js` (13) | tanpa config = null; tidak ada request sebelum keputusan; accept memuat GA + flush antrean; decline membuang antrean; keputusan tersimpan; parameter event; JSON rusak tidak melempar; ID kosong; klik di anak elemen; localStorage diblokir |

### Verifikasi

- Pest: **576 passed** (2153 assertions), 0 failed.
- Pint: PASS. PHPStan: `[OK] No errors`. ESLint: PASS. Vite build: PASS.
- Vitest: 13 passed (2 file).
- Axe (38 URL): **0 violations**. Lighthouse 6 halaman: a11y **100** semua,
  perf 98–99, CLS 0.000.
- Bukti runtime consent (Chrome headless, `php artisan serve`,
  `GA_MEASUREMENT_ID=G-RUNTIMEPROOF`, request Google di-abort agar tidak ada
  data keluar):
  - sebelum accept: banner terlihat, **0** request ke Google;
  - sesudah accept: **1** request (`googletagmanager.com/gtag/js?id=…`),
    `localStorage` = `granted`, banner hilang;
  - CSP memuat GTM dan `*.google-analytics.com`.
- Axe pada halaman live dengan banner terlihat: 0 violations.
- `/up` runtime: 200 `{"status":"up"}` saat app + DB hidup.

### Batas bukti (jujur)

- GA diuji dengan ID palsu dan request di-abort; tidak ada properti GA4 nyata
  yang menerima data dalam pengujian ini.
- Sentry diuji lewat transport in-memory; tidak ada event yang dikirim ke
  project Sentry nyata.
- `uptime-monitoring.example.json` adalah referensi impor; belum dipasang ke
  layanan monitor mana pun.
- Banner belum punya tautan kebijakan privasi karena halaman itu belum ada.

### Lanjutan

- Review Task 3.5. Setelah disetujui, lanjut ke Gate 3 (3.1–3.5 selesai) atau
  Task 4.x sesuai arahan.

---

## 2026-12-08 - Gate 3 approval + Task 4.1: Test Suite Completion

**Tasks**: tutup Gate 3 (3.1–3.5), lengkapi coverage + browser test
**Status**: selesai, menunggu review

### Gate 3

Approver menyatakan review Task 3.5 selesai tanpa temuan serius. Gate 3
ditandai **APPROVED** di `REVIEW_GATES.md` (tanggal 2026-12-08, approver Mas
Hendarto), dengan catatan bukti dan batas bukti Task 3.5. Commit `7218982`
belum di-push.

### Coverage

Target: > 80%. Hasil: **93,1%**.

Driver: Xdebug 3.5.3 dibangun untuk PHP 8.4 (`/opt/homebrew/opt/php@8.4`).
PHP 8.6 yang dipakai sehari-hari belum didukung Xdebug 3.5.3 (`< 8.6.0`) dan
pcov 1.0.12 gagal kompilasi (`INI_BOOL`/`INI_INT` sudah dihapus). Tanpa driver,
Pest berhenti dengan "No code coverage driver is available". Perintah lengkap
ada di README bagian Testing.

File terendah:

| File | Coverage | Catatan |
|---|---:|---|
| `Http/Controllers/PageController` | 0% | Tidak dirutekan; duplikat lama dari `Admin\PageController`/`PublicPageController`. Kandidat dihapus, belum disentuh. |
| `Support/helpers` | 70% | Helper global; sebagian hanya dipakai di view. |
| `Repositories/BaseRepository` | 71,7% | Jalur pagination/edge case belum tersentuh. |
| `Models/Concerns/HasOrdering` | rendah | Hanya `ordered()` + `getNextSortOrder()` yang diuji; lihat temuan di bawah. |

Tidak ada Policies di aplikasi ini. Otorisasi memakai middleware `admin` +
role Spatie; tidak ada policy yang perlu diuji atau dibuat hanya demi angka.

### Browser test

Paket: `pestphp/pest-plugin-browser ^5.3` + `playwright 1.65.2`
(Chromium headless). Server HTTP berjalan in-process (Amp), memakai database
test yang sama, sehingga `RefreshDatabase` tetap berlaku.

Tiga flow di `tests/Browser/CriticalFlowsTest.php`:

1. Homepage → klik nav Layanan → klik kartu layanan → klik CTA → isi form
   kontak → submit → pesan sukses + baris `contact_submissions`.
2. Login admin → buat halaman (`status=active`) → lihat di halaman publik
   `/halaman-browser`.
3. Blog listing → buka post → tautan share LinkedIn dan X ada dan membawa
   `url=`/`text=`.

Ketiganya juga memeriksa tidak ada JavaScript error di halaman awal.

### Temuan di luar scope (tidak diperbaiki)

- `Models/Concerns/HasOrdering::moveUp()` dan `moveDown()` **rusak**:
  `protected int $sort_order = 0` di trait membuat `$this->sort_order` di dalam
  scope kelas selalu 0, bukan atribut Eloquent. Tidak ada pemanggil di kode
  maupun view, jadi belum berdampak. Scope `ordered()` dan
  `getNextSortOrder()` benar dan sudah diuji.
- `Http/Controllers/PageController` tidak dipakai (0%) — dead code.
- `phpunit.xml` sebelumnya tidak punya testsuite `Browser`; ditambahkan.

### Test baru

- `tests/Browser/CriticalFlowsTest.php` (3 test, 30 assertions).
- `tests/Feature/Models/ConcernsTest.php` (2 test, 11 assertions): scope status
  draft/published/archived + predicate, scope `ordered()` +
  `getNextSortOrder()`.
- `tests/Pest.php`: `RefreshDatabase` diperluas ke `Browser`.
- `.gitignore`: `tests/Browser/Screenshots`, `tests/Browser/Traces`.

### Verifikasi

- Pest penuh: **581 passed** (2194 assertions) — dijalankan **dua kali**,
  hasil sama, 0 failed/tidak ada flaky.
- Browser saja: 3 passed (30 assertions).
- Coverage: **93,1%**, `--min=80` lulus.
- Pint, PHPStan, ESLint, Vite build: dijalankan ulang setelah perubahan.
- Visual regression tidak dikerjakan (opsional di plan).

### Batas bukti

- Coverage diukur di PHP 8.4 + Xdebug lokal, bukan di CI. CI perlu memasang
  `pcov` (PHP 8.4) atau Xdebug agar target yang sama bisa diverifikasi.
- Browser test hanya Chromium headless di mesin ini. Firefox/Safari dan
  viewport perangkat adalah lingkup Task 4.2.
- Playwright tidak dijalankan di CI pada task ini.

### Lanjutan

- Review Task 4.1. Setelah disetujui, lanjut Task 4.2 (cross-browser & device)
  atau sesuai arahan.

---

## 2026-12-08 - Pembersihan dead code (tindak lanjut temuan Task 4.1)

**Tasks**: hapus dua temuan di luar scope Task 4.1 setelah disetujui
**Status**: selesai, menunggu review

### Yang dihapus

- `app/Http/Controllers/PageController.php` — tidak dirutekan; tergantikan
  `PublicPageController` sejak Task 2.0 (`085dcb9`).
- `resources/views/pages/show.blade.php` — hanya dipakai controller di atas.
- `resources/views/layouts/app.blade.php` — hanya dipakai view di atas
  (satu-satunya `@extends('layouts.app')`).
- `HasOrdering::moveUp()`, `moveDown()`, `swapSortOrder()`, dan properti
  `protected int $sort_order = 0;` — nol pemanggil di app, routes, views, dan
  tests; properti itulah yang membuat metode selalu membaca `0`.

`ordered()` dan `getNextSortOrder()` dipertahankan dan tetap diuji di
`tests/Feature/Models/ConcernsTest.php`.

### Bukti sebelum hapus

Runtime check pada dua Service (`sort_order` 1 dan 2): `moveUp()` → `false`,
`moveDown()` → `true` tetapi tidak ada UPDATE, urutan DB tidak berubah,
`updated_at` tidak berubah. Jadi bug laten, bukan kerusakan data.

Grep referensi sebelum dan sesudah: nol sisa `PageController`,
`view('pages.show')`, `layouts.app`, `moveUp`, `moveDown`, `swapSortOrder`
di `app/`, `routes/`, `resources/`, `tests/`, `config/`, `database/`.
(`moveUp/moveDown` di `resources/js/admin/block-editor.js` adalah metode
penyusun blok, tidak terkait trait.)

### Verifikasi

- Pest penuh: **581 passed** (2194 assertions), 0 failed.
- Coverage: **94,8%** (naik dari 93,1%), `--min=80` lulus.
- Pint PASS, PHPStan `[OK] No errors`.
- ESLint PASS, Vite build PASS.
- `php artisan route:list --path=admin` tetap 57 route.

### Commit

`refactor: remove dead ordering methods and unused page controller`

---

## 2026-12-08 - Task 4.1 approved + sinkronisasi dokumen

**Tasks**: approval Task 4.1, koreksi klaim CI a11y, sinkronisasi MASTER_PLAN
**Status**: selesai

### Approval

Mas Hendarto menyatakan Task 4.1 **APPROVED** (2026-12-08). Commit yang disetujui:
`133fe6c` (`test: complete test suite`) dan `f73f854`
(`refactor: remove dead ordering methods and unused page controller`).
Catatan: kedua commit sudah ada di branch; repo belum punya remote, jadi belum
di-push.

### Koreksi dokumen

- `REVIEW_GATES.md` Task 3.3 sebelumnya mengklaim ada job CI `a11y` yang
  blocking. Faktanya `.github/workflows/ci.yml` hanya berisi job `php`
  (Pint, PHPStan, Pest) dan `js` (ESLint, Vitest, build) — tidak ada job a11y,
  dan workflow belum pernah jalan karena repo belum punya remote. Klaim
  diganti dengan kondisi sebenarnya + saran menambah job sebelum deploy.
- `MASTER_PLAN.md` status basi: Phase 3 dan Phase 4 tertulis "NOT STARTED",
  overall 75%. Diperbarui: Phase 3 **COMPLETE** (Gate 3 approved), Phase 4
  **IN PROGRESS** (4.1 approved, 4.2 berjalan, 4.4–4.5 ditunda atas keputusan
  stakeholder 2026-12-08), overall ~90%.

### Lanjutan

Task 4.2 cross-browser & device.

---

## 2026-12-08 - Task 4.2: Cross-browser & device testing

**Tasks**: uji lintas engine + viewport, interaksi dasar
**Status**: selesai, menunggu review

### Eksekusi

1. **Flow kritis per engine** — tiga flow Task 4.1 dijalankan ulang:
   `./vendor/bin/pest tests/Browser --browser chrome|firefox|safari`
   → **3 passed (30 assertions) per engine** (Chromium, Firefox, WebKit).
2. **Matriks viewport** — harness baru `app/tools/qa/cross-browser.mjs`
   (`npm run qa:cross-browser`):
   - 3 engine × 6 viewport (320, 375, 768, 1024, 1440, 1920) × 8 halaman
     (`/`, `/about`, `/services`, `/blog`, `/case-studies`, `/team`,
     `/contact`, `/admin/login`) = **144 page load**.
   - Cek per halaman: status HTTP, console error, uncaught JS error, overflow
     horizontal, satu `<main>` + satu `<h1>` (publik), gambar rusak, kontrol
     header responsif (menu < 1024 px, nav desktop >= 1024 px).
   - Interaksi di 375 px per engine: menu mobile buka/tutup, dialog profil tim
     buka, form kontak valid saat diisi + field wajib tetap ada.
   - Hasil: **0 failure**.
   - Screenshot: homepage 375 & 1440 px per engine + dialog tim 375 px,
     di `docs/qa/screenshots/` (JPEG).
3. Laporan: `docs/qa/cross-browser-latest.md` + `.json`.

### Temuan

Tidak ada bug UI lintas engine. Satu masalah lingkungan: Firefox di macOS ini
gagal membuat profil karena `~/Library` tidak writable; solusinya
`CFFIXED_USER_HOME` ke direktori writable. Harness menangani otomatis dan
README mencatat cara manual untuk Pest.

### Batas bukti

- Yang diuji adalah build Playwright: Chromium mewakili Chrome/Edge, WebKit
  mewakili Safari. Biner vendor, Edge asli, dan perangkat fisik iOS/Android
  tidak dipakai; BrowserStack tidak tersedia.
- "Latest 2 versions" tidak bisa direproduksi lokal — versi mengikuti Playwright.
- Carousel tidak ada di UI saat ini; yang diuji menu, dialog, dan form.
- Server uji adalah `php -S` + fixture gzip, bukan web server produksi.

---

## 2026-12-08 - Task 4.2 approved

Mas Hendarto menyatakan Task 4.2 **APPROVED** (2026-12-08). Commit
`571a382` (`test: cross-browser and viewport verification`). Bukti dan batas
bukti tercatat di entri sebelumnya dan di `REVIEW_GATES.md` Gate 4.

Lanjutan: penjelasan lingkup Task 4.3–4.5; 4.4/4.5 tetap ditunda sampai
keputusan hosting/domain.

---

## 2026-12-08 - Task 4.3: Content population & review

**Status**: pekerjaan teknis selesai; gate menunggu keputusan konten/aset final.

### Yang dikerjakan

1. **CMS bilingual** — `ServiceContentSeeder`, `CaseStudyContentSeeder`,
   `BlogPostContentSeeder` diisi `meta_title`/`meta_description` ID+EN.
   `risk-advisory` dilengkapi EN title + copy + meta (sebelumnya hanya judul ID
   hasil input manual).
2. **Page `about`** — `PageContentSeeder` baru: Page aktif, bilingual, dengan
   dua blok teks yang sama dengan copy fallback. Bagian "Cerita Kami" kini bisa
   diedit dari admin.
3. **Bersih-bersih** — 4 Page residu uji (`test-01M…`, draft "Test") dihapus;
   tersisa 1 Page.
4. **Media** — `media-library:regenerate`: 13/13 media, 25 file WebP conversion.
5. **Audit konten** — `tools/qa/content-audit.mjs` (`npm run qa:content`)
   merangkak 68 halaman ID+EN (listing, detail, kategori, tag):
   **0 hard failure** (HTTP, title/meta, `<h1>`, gambar rusak, tautan).
   13 warning: nama klien `PT Contoh Nusantara`, meta description kategori/tag
   identik, `<title>` risk-advisory sama lintas locale.
6. **Form kontak end-to-end** — submit lewat Chromium: pesan sukses, row
   `contact_submissions` status `new`, email notifikasi ter-render di
   `storage/logs/laravel.log`. Row uji dihapus lagi.
7. **Tes baru** — `LocalizationTest` (paritas kunci + nilai non-kosong ID/EN),
   `ContentSeederTest` (6 service, 3 case study, 4 post, 1 page; judul/SEO
   bilingual), assertion email `ContactSubmissionReceived`.

### Temuan yang tidak diperbaiki (di luar keputusan konten)

- `full_content` Service tidak dirender di halaman detail; hanya
  `short_description` yang tampil. Perlu perubahan view sebelum konten panjang
  diisi.
- Halaman listing kategori/tag memakai meta description yang sama dengan
  listing blog (15 halaman per locale).
- Kedalaman konten masih tipis: service ±103–119 kata, case study ±132–140,
  blog ±152–183.

### Batas bukti

- Aset gambar final belum ada; foto tim masih PNG 300×200 sintetis.
- Klaim bisnis (Rp 2T+, 15+ bank, 92%, nama bank mitra, angka/klien studi
  kasus, identitas tim, kontak) belum diverifikasi dan didaftar di
  `docs/qa/content-review.md`.
- Email hanya diuji sampai transport `log`; SMTP nyata menunggu provider di 4.4.
