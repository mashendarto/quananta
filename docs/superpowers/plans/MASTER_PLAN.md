# Master Plan: Company Profile Website - Financial Consulting Services

**Project**: Quananta Company Profile Website  
**Tech Stack**: Laravel 13, Tailwind CSS v4, Alpine.js, Livewire 4, PostgreSQL 15+  
**Language**: Bilingual — Bahasa Indonesia (default) + English, language switcher di Header Menu Utama  
**Target**: B2B Lead Generation & Credibility Anchor  
**Created**: 2026-12-04  
**Last Updated**: 2026-12-04  

---

## 📊 Project Status Overview

| Phase | Status | Progress | Target Completion |
|-------|--------|----------|-------------------|
| Phase 0: Foundation | ✅ **COMPLETE** | 100% | 2026-12-04 |
| Phase 1: Admin CMS | ✅ **COMPLETE** | 100% (Gates 1A, 1B, 1C, 2A) | 2026-12-18 |
| Phase 1.5: Design System & Wireframes | ✅ **COMPLETE** | 100% | 2026-12-11 |
| Phase 2: Public Website | ✅ **COMPLETE** | 100% (Gate 2 approved) | 2026-01-08 |
| Phase 3: SEO, Performance & Polish | ✅ **COMPLETE** | 100% (Gate 3 approved 2026-12-08) | 2026-01-22 |
| Phase 4: Testing, QA & Deploy | 🟡 **IN PROGRESS** | 4.1–4.2 selesai; 4.3 teknis selesai, menunggu konten/aset final; 4.4–4.5 ditunda | 2026-01-29 |

**Overall Progress**: ~90% (kode + QA lokal; deploy belum)  
**Estimated Completion**: 2026-01-29 (27-36 working days from start; tanggal deploy menunggu keputusan hosting)

---

## 🗂️ Complete Work Sequence (Execution Order)

### PHASE 0: FOUNDATION & SETUP ✅ **COMPLETED**

| Order | Task ID | Task Name | Status | Commit | Notes |
|-------|---------|-----------|--------|--------|-------|
| 1 | 0.1 | Laravel Project Initialization | ✅ Done | f0b1e02 | Laravel 13, PostgreSQL, Tailwind v4, Alpine, Livewire 4 |
| 2 | 0.2 | Development Environment & Tooling | ✅ Done | 0e672b8 | CI/CD, Pest PHP, Larastan, Pint, Telescope |
| 3 | 0.3 | Core Architecture & Patterns | ✅ Done | 3056c07 | Base Service, Repository, DTOs, Enums, Security Headers |

---

### PHASE 1: ADMIN CMS (Content Management System)

#### Phase 1A: Core Admin Infrastructure ✅ **DONE (Gate 1A)**

| Order | Task ID | Task Name | Status | Dependencies | Est. Hours | Review Gate |
|-------|---------|-----------|--------|--------------|------------|-------------|
| 4 | 1.3.1 | **Complete Admin Layout** (fix failing tests + dark mode + mobile drawer + user dropdown) | ✅ Done | 0.3, 1.2 | 3 | Gate 1A |
| 5 | 1.3.2 | Fix `Page` model - add `HasOrdering` trait + `sort_order` migration | ✅ Done | 1.1 | 1 | Gate 1A |
| 6 | 1.3.3 | Fix `admin::app-layout` component for AuthTest | ✅ Done | 1.3 | 1 | Gate 1A |
| 7 | 1.3.4 | Implement dark mode toggle (Alpine + localStorage) | ✅ Done | 1.3 | 1 | Gate 1A |
| 8 | 1.3.5 | Implement mobile sidebar drawer (Alpine) | ✅ Done | 1.3 | 1 | Gate 1A |
| 9 | 1.3.6 | Implement user profile dropdown in header | ✅ Done | 1.2 | 1 | Gate 1A |
| 10 | 1.3.7 | Breadcrumbs component | ✅ Done | 1.3 | 1 | Gate 1A |

> **Gate 1A Criteria**: All 135+ tests pass (0 failed), admin layout fully functional, dark mode persisted, mobile drawer works, user dropdown works.

#### Phase 1B: Block-Based Content Editor ✅ **DONE (Gate 1B)**

| Order | Task ID | Task Name | Status | Dependencies | Est. Hours | Review Gate |
|-------|---------|-----------|--------|--------------|------------|-------------|
| 11 | 1.4.1 | Define block types schema (hero, text, image, gallery, cta, stats, testimonial, accordion, tabs, divider) | ✅ Done | Gate 1A | 2 | Gate 1B |
| 12 | 1.4.2 | Create `HasContentBlocks` trait + JSON serialization | ✅ Done | 1.4.1 | 3 | Gate 1B |
| 13 | 1.4.3 | Build block editor UI (Blade + Alpine: drag-drop, add/remove, reorder) | ✅ Done | 1.4.2 | 8 | Gate 1B |
| 14 | 1.4.4 | Live preview in editor | ✅ Done | 1.4.3 | 4 | Gate 1B |
| 15 | 1.4.5 | Frontend block render components | ✅ Done | 1.4.2 | 4 | Gate 1B |
| 16 | 1.4.6 | Block validation per type | ✅ Done | 1.4.3 | 2 | Gate 1B |
| 17 | 1.4.7 | Tests: Block CRUD, JSON serialization, frontend render match | ✅ Done | 1.4.3-1.4.6 | 3 | Gate 1B |

> **Gate 1B Criteria**: Block editor functional end-to-end, JSON save/load works, frontend render matches preview, all block tests pass.
> **Progress (2026-12-05)**: 1.4.1–1.4.3 selesai di branch `feature/block-editor` (commit `988edf4`, `c59ded5`); berikutnya Task 1.4.4 live preview.

#### Phase 1C: Admin CRUD Modules ✅ **DONE (Gate 1C)**

| Order | Task ID | Task Name | Status | Dependencies | Est. Hours | Review Gate |
|-------|---------|-----------|--------|--------------|------------|-------------|
| 18 | 1.5 | Page Management CRUD | ✅ Done | Gate 1B | 8 | Gate 1C |
| 19 | 1.6 | Service Management CRUD | ✅ Done | Gate 1B | 6 | Gate 1C |
| 20 | 1.7 | Team Member Management CRUD | ✅ Done | Gate 1B | 5 | Gate 1C |
| 21 | 1.8 | Case Study / Project Management CRUD | ✅ Done | Gate 1B | 8 | Gate 1C |
| 22 | 1.9 | Blog / Insights Management CRUD | ✅ Done | Gate 1B | 8 | Gate 1C |
| 23 | 1.10 | Contact Form Submissions Management | ✅ Done | Gate 1B | 6 | Gate 1C |

> **Gate 1C Criteria**: All 6 admin CRUD modules functional, tests pass, audit logging works, media library integrated.
>
> **⚠️ i18n Requirement (added 2026-12-04, dari Brand Discovery)**: Content models (Page, Service, TeamMember, CaseStudy, BlogPost) wajib integrasi **Spatie Translatable** — field konten (title, excerpt, description, content) dalam ID + EN. Form CRUD admin harus punya input dua bahasa (tab ID/EN, fallback ID). **Bangun dari awal, jangan retrofit setelah Gate 1C.**

---

### PHASE 1.5: DESIGN SYSTEM & WIREFRAMES (NEW - Critical Path)

> **Must complete BEFORE Phase 2 (Public Website)**. Runs parallel with Phase 1C.

| Order | Task ID | Task Name | Status | Dependencies | Est. Hours | Review Gate |
|-------|---------|-----------|--------|--------------|------------|-------------|
| 24 | 1.5.1 | **Brand Discovery & Guidelines** (logo, colors, typography, tone, personality) | ✅ **Done** | — | 4 | Gate 1.5 |
| 25 | 1.5.2 | **Design Tokens Definition** (Tailwind v4 `@theme`: colors, spacing, typography, shadows, radius, breakpoints, z-index) | ✅ **Done** | 1.5.1 | 3 | Gate 1.5 |
| 26 | 1.5.3 | **Component Inventory & Specs** (Button, Card, Input, Modal, Dropdown, Table, Badge, Avatar, Toast, Accordion, Tabs, Carousel, Form, Navigation, Footer, Hero, Section, Grid, Container) | ✅ **Done** | 1.5.1 | 4 | Gate 1.5 |
| 27 | 1.5.4 | **Page Wireframes/Figma** (Homepage, About, Services Listing, Service Detail ×3 core (+2 support), Case Study Listing, Case Study Detail, Team, Blog Listing, Blog Detail, Category/Tag Archive, Contact) | ✅ **Done** | 1.5.1 | 8 | Gate 1.5 |
| 28 | 1.5.5 | **Responsive Strategy** (breakpoints: 320, 375, 768, 1024, 1440, 1920; mobile-first approach) | ✅ **Done** | 1.5.2 | 1 | Gate 1.5 |
| 29 | 1.5.6 | **Accessibility Baseline** (WCAG AA: contrast ratios, focus states, ARIA patterns, semantic HTML, skip links) | ✅ **Done** | 1.5.2 | 2 | Gate 1.5 |
| 30 | 1.5.7 | **Icon System Selection** (Heroicons / Lucide / Custom SVG sprite) | ✅ **Done** | 1.5.2 | 1 | Gate 1.5 |
| 31 | 1.5.8 | **Motion/Animation Guidelines** (duration, easing, reduced-motion, scroll animations, micro-interactions) | ✅ **Done** | 1.5.2 | 2 | Gate 1.5 |
| 32 | 1.5.9 | **Design Handoff & Implementation** (implement tokens in `resources/css/app.css`, build component library in `resources/views/components/`) | ✅ **Done** | 1.5.2-1.5.8, Gate 1B | 6 | Gate 1.5 |

> **Gate 1.5 Criteria**: Design tokens implemented in Tailwind config, component library built and documented, all wireframes approved, accessibility baseline verified.
>
> **Task 1.5.1 Output (2026-12-04)**: `brand-identity/90_SYNTHESIS.md` (brandbook v1.0 DRAFT) + 7 module captures (`module-1`..`module-7`) + `state.json` checkpoint. Status: **awaiting stakeholder review**. Key outcomes: positioning "Company Growth Architect", archetype The Ruler, values Integritas+Excellence, voice "Authoritative tapi accessible", design direction deep navy/charcoal + gold/emerald accent.

**Skills/Plugins to Use for Design Planning**:
- `brand-discovery` - Structured brand identity interview
- `brand-voice` - Source-derived writing style profile
- `apple-design` - Apple's interface design & motion principles
- `impeccable` - Frontend interface design/audit/polish
- `canvas-design` - Visual design artifacts (PNG/PDF)
- `theme-factory` - Theme toolkit for styling artifacts
- `animation-vocabulary` - Motion effect naming reference
- `animate` / `animate-expo` - Animation implementation patterns

---

### PHASE 2: PUBLIC WEBSITE - CORE PAGES ✅ **COMPLETED (Gate 2 APPROVED)**

> **Dependencies**: Gate 1C (Admin CRUD done) + Gate 1.5 (Design System ready)
> **Bilingual**: Semua halaman tersedia dalam ID (default) + EN via language switcher di header (Task 2.0)

| Order | Task ID | Task Name | Status | Dependencies | Est. Hours | Review Gate |
|-------|---------|-----------|--------|--------------|------------|-------------|
| 32.5 | 2.0 | **Locale & i18n Architecture** (Spatie Translatable pada content models, locale routing `/` + `/en`, SetLocale middleware, language switcher component) | ✅ Done | Gate 1C (i18n-ready models), Gate 1.5 | 6 | Gate 2 |
| 33 | 2.1 | Public Layout & Design System Implementation (incl. language switcher di header) | ✅ Done | 2.0, Gate 1C, Gate 1.5 | 8 | Gate 2 |
| 34 | 2.2 | Homepage (CMS-driven: hero, services overview, stats, featured case studies, testimonials, CTA) | ✅ Done | 2.1 | 6 | Gate 2 |
| 35 | 2.3 | About Page (company story, mission/vision/values, team section, certifications) | ✅ Done | 2.1 | 4 | Gate 2 |
| 36 | 2.4 | Services Listing Page (grid, filter, JSON-LD Service catalog) | ✅ Done | 2.1, 1.6 | 4 | Gate 2 |
| 37 | 2.5 | Service Detail Pages (3 core services + 2 support: hero, blocks, related case studies, CTA, share, JSON-LD) | ✅ Done | 2.1, 1.6 | 10 | Gate 2 |
| 38 | 2.6 | Case Studies Listing & Detail (filter, search, pagination, gallery, metrics, JSON-LD) | ✅ Done | 2.1, 1.8 | 8 | Gate 2 |
| 39 | 2.7 | Team Page (grid, modal/detail, LinkedIn, responsive) | ✅ Done | 2.1, 1.7 | 4 | Gate 2 |
| 40 | 2.8 | Blog/Insights Pages (listing, detail, category/tag archive, RSS, JSON-LD) | ✅ Done | 2.1, 1.9 | 8 | Gate 2 |
| 41 | 2.9 | Contact Page (form, honeypot, rate limit, Turnstile, success toast, JSON-LD) | ✅ Done | 2.1, 1.10 | 6 | Gate 2 |

> **Gate 2 Criteria**: All 9 public pages functional, responsive on all breakpoints, CMS-driven content, JSON-LD validates, forms work end-to-end.

---

### PHASE 3: SEO, PERFORMANCE & POLISH

> **Can run parallel after Gate 2**

| Order | Task ID | Task Name | Status | Dependencies | Est. Hours | Review Gate |
|-------|---------|-----------|--------|--------------|------------|-------------|
| 42 | 3.1 | SEO Implementation (meta tags, JSON-LD, canonical, sitemap.xml per locale, robots.txt, OG images, hreflang ID↔EN) | ✅ Done | Gate 2 | 6 | Gate 3 |
| 43 | 3.2 | Performance Optimization (image optimization, lazy loading, critical CSS, font optimization, asset versioning, cache headers, Redis caching) | ✅ Done | Gate 2 | 8 | Gate 3 |
| 44 | 3.3 | Accessibility Audit & Fixes (semantic HTML, contrast, focus management, ARIA, form labels, alt text, keyboard nav, screen reader) | ✅ Done | Gate 2, 1.5.6 | 6 | Gate 3 |
| 45 | 3.4 | Security Hardening (CSP headers, security headers, CSRF, rate limiting, input sanitization, file upload validation, admin 2FA) | ✅ Done | Gate 2 | 4 | Gate 3 |
| 46 | 3.5 | Analytics & Monitoring (GA4 consent-aware, custom events, Sentry, health check, uptime monitoring) | ✅ Done | Gate 2 | 3 | Gate 3 |

> **Gate 3 Criteria**: Lighthouse CI passes (LCP < 2.5s, CLS < 0.1), axe-core > 95, security headers present, GA4 events firing, Sentry capturing errors.

---

### PHASE 4: TESTING, QA & DEPLOY

> **Sequential after Gate 3**

| Order | Task ID | Task Name | Status | Dependencies | Est. Hours | Review Gate |
|-------|---------|-----------|--------|--------------|------------|-------------|
| 47 | 4.1 | Test Suite Completion (unit 80%+, feature all CRUD, browser tests critical flows) | ✅ Done (approved 2026-12-08) | Gate 3 | 8 | Gate 4 |
| 48 | 4.2 | Cross-Browser & Device Testing (Chrome, Firefox, Safari, Edge; iOS Safari, Chrome Android; viewports 320-1920) | ✅ Done + approved (2026-12-08) | 4.1 | 4 | Gate 4 |
| 49 | 4.3 | Content Population & Review (ID + EN copy, images, SEO fields, form testing) | 🟡 Technical complete (2026-12-08); final copy/assets pending | Gate 3 | 6 | Gate 4 |
| 50 | 4.4 | Staging Deployment & Verification (SSL, env vars, migrations, seed admin, perf test, security scan) | ⏸️ Ditunda (2026-12-08) | 4.3 | 4 | Gate 4 |
| 51 | 4.5 | Production Deployment (DNS cutover, health verify, Sentry monitor, GSC sitemap, uptime monitoring, handover) | ⏸️ Ditunda (2026-12-08) | 4.4 | 3 | **PROJECT COMPLETE** |

> **Gate 4 / Project Complete Criteria**: All tests pass, staging verified, production deployed, monitoring active, documentation handed over.

---

## 🔀 Parallelization Strategy

```
Phase 0 (Done)
    │
    ▼
Phase 1A: Admin Layout Completion (Sequential - 3-4 hrs)
    │
    ▼
Gate 1A ✓
    │
    ▼
Phase 1B: Block Editor (Sequential - ~26 hrs)
    │
    ▼
Gate 1B ✓
    │
    ├──▶ Phase 1C: Admin CRUD (Parallel 6 modules - ~41 hrs total)
    │       │
    │       ▼
    │   Gate 1C ✓
    │
    └──▶ Phase 1.5: Design System & Wireframes (Parallel - ~31 hrs)
            │
            ▼
        Gate 1.5 ✓
            │
            ▼
Phase 2: Public Pages (Parallel 9 pages after 2.1-2.2 - ~58 hrs)
            │
            ▼
        Gate 2 ✓
            │
            ▼
Phase 3: SEO/Perf/A11y/Security/Analytics (Parallel 5 tracks - ~27 hrs)
            │
            ▼
        Gate 3 ✓
            │
            ▼
Phase 4: Test/QA/Deploy (Sequential - ~25 hrs)
            │
            ▼
        PROJECT COMPLETE ✓
```

---

## 📋 Definition of Done (Per Task)

- [ ] Code follows Laravel/Pest/Tailwind/Alpine conventions
- [ ] Unit/Feature tests pass (Pest)
- [ ] Browser tests pass (critical flows)
- [ ] No Pint/PHPStan errors (`./vendor/bin/pint --test`, `./vendor/bin/phpstan analyse`)
- [ ] No ESLint/Prettier errors (`npm run lint`)
- [ ] Accessibility check passes (axe-core in CI)
- [ ] Security headers present on all responses
- [ ] Responsive on all breakpoints (320, 375, 768, 1024, 1440, 1920)
- [ ] Content editable via admin (where applicable)
- [ ] Documented in code comments or README
- [ ] Progress logged in `PROGRESS_LOG.md`
- [ ] Review gate approved by stakeholder

---

## 🎯 Current Immediate Next Steps (This Week)

| Priority | Task | Owner | Target | Status |
|----------|------|-------|--------|--------|
| 1 | Complete Task 1.3 UI Polish (dark mode toggle, mobile drawer, user dropdown, breadcrumbs) | Dev | 2026-12-05 | 🟡 Pending (test baseline ✅ 135 passed) |
| 2 | ~~Create MASTER_PLAN, PROGRESS_LOG, REVIEW_GATES~~ | Dev | 2026-12-04 | ✅ Done |
| 3 | ~~Brand Discovery (Task 1.5.1)~~ → **Stakeholder review `brand-identity/90_SYNTHESIS.md`** | Dev + Stakeholder | 2026-12-05 | 🟡 Awaiting review |
| 4 | Design Tokens + Component Inventory (Tasks 1.5.2–1.5.3) | Dev | 2026-12-06 | 🔴 Next |
| 5 | ~~Begin Task 1.4 Block Editor after Gate 1A full approval~~ → lanjut Tasks 1.4.4–1.4.7 (1.4.1–1.4.3 ✅) | Dev | 2026-12-06 | 🟡 In Progress (`c59ded5`) |

---

## 📁 Documentation Index

| File | Purpose | Location |
|------|---------|----------|
| `MASTER_PLAN.md` | This file - complete work sequence | `docs/superpowers/plans/` |
| `PROGRESS_LOG.md` | Append-only session progress log | `docs/superpowers/plans/` |
| `REVIEW_GATES.md` | Gate criteria & approval records | `docs/superpowers/plans/` |
| `90_SYNTHESIS.md` | **Brandbook** — master brand identity document (Task 1.5.1 output) | `brand-identity/` (project root) |
| `module-1`..`module-7` + `state.json` | Brand discovery module captures & resumable checkpoint | `brand-identity/` (project root) |
| `2026-12-04-company-profile-financial-consulting.md` | Original implementation plan | `docs/superpowers/plans/` |
| `capability.md` | Product capability document | `docs/product/` |

---

## 🔄 Plan Mutation Protocol

If scope/timeline changes:
1. Update `MASTER_PLAN.md` with new tasks/order
2. Log change in `PROGRESS_LOG.md` with reason
3. Get stakeholder approval before proceeding
4. Adjust dependent task estimates
5. Update Notion board sync

---

*This master plan is a living document. All changes must be logged in PROGRESS_LOG.md and approved via review gates.*