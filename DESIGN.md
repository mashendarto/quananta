# Design System — Quananta Financial Consulting

<!-- impeccable:design-schema 1 -->

## Frontmatter

```yaml
world: none
platform: web
stack:
  - Laravel 11+
  - Blade + Alpine.js
  - Tailwind CSS v4
  - Livewire 3 (admin)
  - PostgreSQL 15+
```

## Palette

| Role | Value | Token | Usage |
|------|-------|-------|-------|
| Primary Navy (brand) | `#0F172A` | `--color-primary` / `--color-primary-500` | Header, footer, primary buttons, headings, key CTAs |
| Primary Scale | `#E8EAF5` → `#D0D5E5` → `#B8BDD9` → `#9FA6C7` → `#868FB5` → `#0F172A` → `#1A2542` → `#253055` → `#303B6A` → `#0F172A` | `--color-primary-50` … `--color-primary-900` | Backgrounds, borders, text hierarchy, hover states |
| Accent Gold | `#D4A843` | `--color-accent` / `--color-accent-500` | Focus rings, accent buttons, highlights, decorative lines |
| Accent Scale | `#FFDB99` → `#EAB308` → `#D4A843` → `#B58900` → `#927C0C` | `--color-accent-300` … `--color-accent-700` | Hover/active gradients, badges, secondary CTAs |
| Emerald | `#059669` | `--color-emerald-brand` | Success states, trust indicators, positive metrics |
| Neutral | Tailwind `slate` / `gray` | default | Body text, muted backgrounds, dividers |

## Typography

| Role | Font | Fallback | Scale |
|------|------|----------|-------|
| Heading | **Merriweather** | Georgia, serif | `text-4xl`–`text-6xl` (mobile: `text-3xl`–`text-4xl`), `font-medium`–`font-semibold`, `leading-tight` |
| Body | **Figtree** | system-ui, sans-serif | `text-base` (`16px`), `leading-relaxed` (`1.625`), `font-normal` |
| UI / Label | Figtree | system-ui, sans-serif | `text-sm`–`text-lg`, `font-medium`, `tracking-wide` for uppercase labels |

All font sizes use Tailwind's default scale; fluid scaling via `clamp()` where appropriate.

## Spacing & Rhythm

- Base unit: `4px` (Tailwind `1`).
- Vertical rhythm: heading `mb-4` → `mb-6`, paragraph `mb-6`–`mb-8`.
- Section padding: `py-16` (mobile) → `py-24` (desktop).
- Container: `max-w-7xl` (`1280px`), `px-4 sm:px-6 lg:px-8`.

## Border Radius

- `rounded-lg` (`0.5rem`) — buttons, cards, inputs.
- `rounded-xl` (`0.75rem`) — hero panels, featured cards.
- `rounded-full` — pills, avatar, toggle.

## Shadows & Elevation

| Level | Token | Usage |
|-------|-------|-------|
| `shadow-sm` | `0 1px 2px 0 rgb(0 0 0 / 0.05)` | Cards, inputs |
| `shadow-md` | `0 4px 6px -1px rgb(0 0 0 / 0.1)` | Dropdowns, modals |
| `shadow-lg` | `0 10px 15px -3px rgb(0 0 0 / 0.1)` | Mobile nav panel, elevated CTAs |
| `shadow-glow` | `0 0 0 3px var(--color-accent-300)` | Focus-visible ring (accent; implemented globally as `outline: 2px solid var(--color-accent); outline-offset: 2px` in `app.css`) |

## Motion

- Tokens (from `app.css` `@theme`):
  - `--duration-micro: 150ms` — hover, focus, small state changes
  - `--duration-macro: 300ms` — panels, dropdowns, reveal
  - `--duration-page: 400ms` — page-level transition
  - `--ease-brand: cubic-bezier(0.4, 0, 0.2, 1)` — default brand easing
- Reduced motion: all transitions collapse to `0.01ms` via `prefers-reduced-motion: reduce` media query.
- Key transitions: color (`transition-colors`), opacity (`transition-opacity`), transform (`transition-transform`), all (`transition-all`).

## Components

### Button

| Variant | Classes | States |
|---------|---------|--------|
| Primary | `bg-primary text-white hover:bg-primary-700 focus-visible:ring-2 focus-visible:ring-accent` | hover, focus, active, disabled |
| Accent | `bg-accent text-primary hover:bg-accent-400 focus-visible:ring-2 focus-visible:ring-accent` | hover, focus, active, disabled |
| Outline | `border-2 border-primary text-primary hover:bg-primary/10 focus-visible:ring-2 focus-visible:ring-accent` | hover, focus, active, disabled |
| Ghost | `text-primary hover:bg-primary/5 focus-visible:ring-2 focus-visible:ring-accent` | hover, focus, active |
| Sizes | `px-4 py-2` (sm), `px-6 py-3` (md), `px-8 py-4` (lg) | — |
| Full width | `w-full` on mobile, `w-auto` on desktop | — |

### Card

- Base: `bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6`.
- Hover: `hover:shadow-md hover:border-primary/30 transition-all`.
- Featured: add `border-2 border-accent shadow-glow`.

### Section

- Wrapper: `<section class="py-16 sm:py-24 lg:py-32">`.
- Inner: `<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">`.
- Heading group: `<header class="mb-12 text-center">` → `<h2 class="text-3xl sm:text-4xl font-heading font-semibold text-primary">`, optional `<p class="mt-4 text-lg text-gray-600 dark:text-gray-300 max-w-2xl mx-auto">`.

### Grid

- `grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8`.
- Auto-fit: `grid grid-cols-[repeat(auto-fit,minmax(280px,1fr))] gap-6`.

### Typography utilities

- `.text-balance` — `text-wrap: balance` on headings.
- `.text-pretty` — `text-wrap: pretty` on paragraphs.
- `.heading-1` through `.heading-4` — preset heading styles with font-heading, tracking-tight, text-primary.

## Layout Primitives

- **Skip link:** Fixed top-left, appears on focus, accent ring, `z-50`.
- **Header:** `sticky top-0 z-50 bg-white/95 dark:bg-gray-800/95 backdrop-blur supports-[backdrop-filter]:bg-white/80`, border-bottom, height `h-24` (mobile `h-20`).
- **Footer:** `bg-primary text-white dark:bg-primary-900`, 4-column grid, social icons Bootstrap Icons (viewBox 0 0 16 16).
- **Language switcher:** In header, inline with nav, flag + label, accessible menu.

## Accessibility

- WCAG 2.1 AA minimum.
- Semantic HTML5: `header`, `nav`, `main`, `section`, `article`, `footer`, `aside`.
- Focus management: visible focus ring (`focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2`).
- Color contrast: all text ≥ 4.5:1, large text ≥ 3:1.
- ARIA: `aria-label` on nav, `aria-expanded` on mobile menu, `role="dialog"` on modals.
- Skip link: "Langsung ke konten utama" / "Skip to main content".

## Dark Mode

- Class-based: `.dark` on `<html>` toggled by Alpine.
- All tokens work in both modes via `dark:` variants.
- Images: `logo-primary.svg` (light), `logo-white.svg` (dark) — swapped via `<picture>` or Alpine.

## Direction Contract — Homepage (Persuade)

**THESIS:** Homepage is a credibility-first narrative that proves Quananta's unique financing methodology before asking for contact. It refuses the generic "services list + contact form" template; instead it dramatizes the 6-step process (identify → analyze → evaluate → select → mitigate → structure) as a visual journey.

**OWN-WORLD:** Navy primary grounds trust; gold accent signals premium advisory; emerald marks positive outcomes. Merriweather headings bring editorial gravity; Figtree body ensures readability. Motion is restrained — only scroll-reveal on process steps and subtle hover on cards.

**STORY:** Visitor lands → understands Quananta solves complex project financing via deep analysis + bank network → sees proof (case studies, metrics, team) → believes they can handle *their* project → clicks "Konsultasi Proyek" → contact form pre-filled with interest.

**FIRST VIEWPORT:** 
- Hero: Full-width, `min-h-[90vh]` mobile / `min-h-screen` desktop. 
- Left: Headline (2 lines max), sub-headline (1 line), primary CTA "Konsultasi Proyek" + secondary "Lihat Studi Kasus". 
- Right: Abstract visual — stylized financing flow diagram (SVG) or metric cards (3 KPIs: "Rp 2T+ Terstruktur", "15+ Bank Mitra", "92% Approval Rate"). 
- Background: subtle navy gradient with gold accent line. 
- Trust badge row below fold: partner bank logos (grayscale, hover color).

**FORM:** Long-form landing page (Persuade). Sections in order: Hero → Methodology (6-step visual) → Services Overview (5 cards) → Case Studies (3 featured) → Team (4 principals) → Trust Signals (metrics + logos) → CTA Band → Footer.

**SEED REFERENCE:** `seed: none (pinned)` — "Navy primary from logo, Gold accent, Merriweather/Figtree, 6-step methodology narrative, credibility-first B2B financial consulting".

**FINISH:** unreviewed and undocumented is unfinished; this build ends with the finish review, the verdict, DESIGN.md, and every shipping raster carrying its provenance.

---

*Generated from PRODUCT.md and Task 2.1 design tokens. Ready for homepage build (Task 2.2).*