CONTEXT RESUME: Quananta Company Profile Website

Project: Financial consulting firm company profile — Laravel 13, Tailwind v4, Alpine.js, Livewire 4, PostgreSQL, bilingual (ID default + EN)

Working Dir: /Users/mashendarto/WebApp/Quananta/app (artisan & vendor di sini)

Current Phase: Phase 1A Gate 1A menunggu approval Anda — Task 1.3 UI Polish SELESAI (154 tests pass)

Servers (sudah jalan, tinggal refresh):
- Laravel: php artisan serve --host=127.0.0.1 --port=8000 → http://localhost:8000
- Vite HMR: npm run dev → http://localhost:5173

Login Demo lokal: admin@quananta.com / password (role: admin, guard: web)
Provisioning: jalankan `php artisan db:seed` dari direktori `app` setelah migrasi, dengan `APP_ENV=local`. Seeder dapat diulang tanpa mereset password yang sudah diganti. Akun demo tidak dibuat di staging/production.

---
✅ YANG SUDAH SELESAI (JANGAN DIULANG)
1. Phase 0: Foundation (Laravel, CI/CD, Pest, Larastan L5, Pint, core patterns) — Gate 0 ✅ APPROVED
2. Task 1.1: 7 Content Models + 13 migrations + factories + tests
3. Task 1.2: Admin Auth + Spatie Permission (admin/editor) + Audit Log (Activitylog v5) — Gate 1A test baseline ✅
4. Task 1.3 UI Polish (TDD, 19 test baru, 154 total pass):
   - Dark mode toggle → localStorage persist + prefers-color-scheme + Alpine $watch
   - Mobile drawer → sidebarOpen, x-transition, responsive lg:static, overlay close
   - User dropdown → Profil (stub route + placeholder view), Keluar (POST logout), click-outside (@click.outside), ESC close, arrow anim, x-cloak anti-flash
   - Breadcrumbs → @forelse/@empty/@endforelse (Livewire 4 morph-aware fix), aria-current="page"
5. Task 1.5.1 Brand Discovery → brand-identity/90_SYNTHESIS.md (brandbook v1.0 DRAFT) + 7 modul + state.json — menunggu review Anda
   - Positioning: "Company Growth Architect"
   - Archetype: The Ruler + Sage/Caregiver
   - Values: Integritas + Excellence
   - Voice: Authoritative tapi accessible, sapaan "Anda", CTA halus
   - Design: Deep navy/charcoal + gold/emerald, motion presisi

---
📁 FILE KUNCI UNTUK REVIEW GATE 1A
- tests/Feature/Admin/AdminLayoutTest.php — 19 test (dark mode, drawer, dropdown, breadcrumbs)
- resources/views/admin/partials/header.blade.php — user dropdown implementation
- resources/views/admin/partials/breadcrumbs.blade.php — @forelse pattern fix
- resources/css/app.css — [x-cloak] { display: none !important; }
- routes/web.php — admin.profile.edit stub route
- resources/views/admin/profile.blade.php — placeholder view
- docs/superpowers/plans/REVIEW_GATES.md — Gate 1A criteria (baris 46-91)
- docs/superpowers/plans/PROGRESS_LOG.md — entry terbaru "2026-12-04 - Task 1.3 UI Polish Complete"

---
⚠️ KNOWN PRE-EXISTING (TIDAK BLOKIR GATE 1A)
- 8 Larastan L5 error: 4 controller missing (TeamMember, CaseStudy, BlogPost, ContactSubmission — Task 1.7-1.10), 4 view-string (create/edit/show views — Task 1.4/1.5). Sudah didokumentasikan, defer ke task masing-masing.
- Pint clean, 154 tests pass, 0 failed.

---
🎯 NEXT ACTIONS (URUTAN PRIORITAS)

1. GATE 1A APPROVAL (5 menit, manual browser):
   - Buka http://localhost:8000/admin/login → login
   - Verifikasi: dark mode persist refresh, mobile drawer 375px, user dropdown (Profil/Keluar + outside/ESC close), breadcrumbs di Pages & Profil
   - Kalau OK → "Gate 1A approved" → saya update REVIEW_GATES.md + PROGRESS_LOG.md

2. PARALEL: REVIEW BRANDBOOK (Phase 1.5):
   - Baca brand-identity/90_SYNTHESIS.md → approve/iterate
   - Kalau approve → lanjut Task 1.5.2 Design Tokens (Tailwind @theme), 1.5.3 Component Inventory, 1.5.4 Wireframes

3. LANJUT KERJA (pilih salah satu setelah Gate 1A approve):
   - Task 1.4 Block Editor (schema JSON + Alpine drag-drop UI) — bisa mulai tanpa design tokens, UI nanti pakai tokens hasil 1.5
   - Task 1.5.2 Design Tokens — implementasi brandbook ke resources/css/app.css @theme

---
🔧 COMMAND CEPAT BESOK PAGI
cd /Users/mashendarto/WebApp/Quananta/app

# Cek server (restart kalau mati)
php artisan serve --host=127.0.0.1 --port=8000 &
npm run dev &

# Verifikasi test
./vendor/bin/pest --filter=AdminLayoutTest
./vendor/bin/pest
./vendor/bin/pint --test

---
📌 CATATAN PENTING
- Bilingual (ID+EN) wajib dari Phase 2 — content models sudah pakai Spatie Translatable (Task 1.1), form CRUD nanti tab ID/EN
- Livewire 4 rule: Selalu pakai @forelse/@empty/@endforelse, JANGAN @foreach/@empty/@endforeach (morph-aware compilation bug)
- Admin layout: resources/views/components/admin-layout.blade.php (x-data darkMode + sidebarOpen), partials di resources/views/admin/partials/
- Brandbook di brand-identity/90_SYNTHESIS.md — single source of truth design

---
Siap lanjut besok. Tinggal jalankan server + verifikasi Gate 1A + approve → gas Task 1.4 / 1.5.2.
