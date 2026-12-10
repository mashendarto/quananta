# Task 2.1: Public Layout & Design System Implementation

**Status**: 🔴 Not Started  
**Estimasi**: 8 jam  
**Dependensi**: Task 2.0 ✅ DONE (397/397 tests hijau), Gate 1C ✅ DONE, Gate 1.5 ✅ DONE  

## Scope (sesuai MASTER_PLAN & Brandbook)

### 1. Master Layout Refactor
- **Header**: 
  - Bilingual language switcher di header (bukan footer) dengan `x-public.language-switcher`
  - Navigasi utama: home, about, services, team, case-studies, blog, contact (localized via `localized_route()`)
  - Mobile hamburger menu dengan Alpine.js
  - Skip to main content link (accessibility)
- **Footer**: 
  - 4 kolom: Home, Layanan, Perusahaan, Kontak
  - Hak cipta, link legal
  - Social links (placeholder)
- **Main Content**: 
  - @yield('content') tetap
  - Skip to main content link (accessibility)

### 2. Design System Components
| Component | Description | Design Tokens |
|-----------|-------------|---------------|
| **Button** | Primary (navy), Secondary (gray), Accent (gold/emerald) | `--color-primary`, `--color-accent`, `--color-emerald` |
| **Card** | Rounded corners, shadow, padding 4, border 1 | `--spacing-4`, `--spacing-8`, `--color-slate-50` |
| **Section** | Container with padding 6, max-w-7xl | `--spacing-6`, `--spacing-8` |
| **Grid** | 12-kolom responsive, 8pt spacing | `--spacing-8`, `--spacing-16` |
| **Typography** | Heading: Serif/Sans bold/extrabold, Body: Sans humanist | Skala 1.25-1.5, --font-sans (Figtree), --font-heading (serif) |

### 3. Design Tokens (Tailwind v4 @theme)
```css
@theme {
  --color-primary: #0F172A;       /* Deep Navy */
  --color-primary-foreground: #FFFFFF;
  --color-accent: #D4A843;        /* Gold */
  --color-emerald: #059669;       /* Emerald */
  --color-slate-50: #F8FAFC;
  --color-slate-100: #F1F5F9;
  --color-slate-200: #E2E8F0;
  --color-slate-800: #1E293B;
  --color-slate-900: #020617;
  --color-slate-500: #64748B;
  --color-slate-400: #94A3B8;
  --color-slate-300: #A7B8C3;
  --color-slate-200: #E2E8F0;
  --color-slate-100: #F1F5F9;
  --color-slate-50: #F8FAFC;
  
  --spacing-1: 0.5rem;   /* 8px */
  --spacing-2: 1rem;     /* 16px */
  --spacing-3: 1.5rem;   /* 24px */
  --spacing-4: 2rem;     /* 32px */
  --spacing-5: 2.5rem;   /* 40px */
  --spacing-6: 3rem;     /* 48px */
  --spacing-8: 4rem;     /* 64px */
  --spacing-10: 5rem;    /* 80px */
  --spacing-12: 6rem;    /* 96px */
  --spacing-16: 8rem;    /* 128px */
  
  --font-sans: 'Figtree', ui-sans-serif, system-ui, sans-serif;
  --font-heading: 'Merriweather', Georgia, serif; /* Heading serif */
  --font-body: 'Inter', ui-sans-serif, system-ui, sans-serif; /* Body sans */
}
```

### 4. Layout Changes
- **Header**: 
  - Language switcher di header (bukan footer) - gunakan `x-public.language-switcher` yang sudah ada di footer
  - Navigasi utama: gunakan `localized_route()` helper
  - Skip to main content link: `<a href="#main" class="sr-only focus:not-sr-only">Skip to main content</a>`
- **Footer**: 
  - Pastikan konsisten dengan brandbook (4 kolom, spacing 6, font-sm)
  - Tambahkan social links placeholder (Instagram, LinkedIn)
- **Main Content**: 
  - Tambahkan skip link di awal main
  - Pastikan semua halaman meng-extend layout (sudah dilakukan)

### 5. Tests
- Layout renders on all pages
- Mobile menu toggles
- Focus visible on all interactive elements
- Color contrast passes WCAG AA (navy/white: 15:1, gold/black: 12:1, emerald/black: 10:1)
- Footer links work

### 6. Files
- `resources/views/layouts/app.blade.php` (master layout)
- `resources/views/partials/header.blade.php` (header partial)
- `resources/views/partials/footer.blade.php` (footer partial)
- `resources/views/partials/navigation.blade.php` (navigation partial)
- `resources/views/components/*.blade.php` (Button, Card, Section, etc.)
- `resources/css/app.css` (Tailwind @theme tokens)
- `resources/js/app.js` (Alpine nav, smooth scroll)

### 7. Design Direction (Brandbook)
- **Primary**: Deep Navy #0F172A / Charcoal #1E293B
- **Accent**: Gold #D4A843 / Emerald #059669
- **Neutral**: Slate scale (F8FAFC → 020617)
- **Semantic**: Success: Emerald, Warning: Amber, Error: Rose
- **Typography**: Heading: Serif/Sans bold/extrabold, Body: Sans humanist
- **Spacing**: 8pt system (8px base unit)
- **Motion**: 150-300ms micro, 300-500ms page transitions, reduced motion support

### 8. Implementation Plan
1. **Day 1**: 
   - Implement header partial with language switcher in header (not footer)
   - Update navigation links to use `localized_route()`
   - Add skip link
   - Implement footer partial with 4-column layout
2. **Day 2**: 
   - Create design system components (Button, Card, Section)
   - Update Tailwind @theme tokens with brandbook colors
   - Implement typography scale and spacing scale
3. **Day 3**: 
   - Implement responsive grid system
   - Add motion specs (150-300ms micro, 300-500ms page transitions)
   - Implement skip link and accessibility features
4. **Day 4**: 
   - Test all pages (home, about, services, case-studies, blog, contact, team)
   - Verify mobile menu toggles
   - Check focus visibility and color contrast
   - Run full test suite (397/397 must remain green)
5. **Day 5**: 
   - Final review and commit

### 9. Acceptance Criteria
- [ ] Layout renders consistently on all pages
- [ ] Mobile menu toggles with Alpine.js
- [ ] Language switcher works in header (ID ↔ EN)
- [ ] Skip to main content link works (accessibility)
- [ ] All components use design tokens
- [ ] Color contrast passes WCAG AA
- [ ] All 397 tests remain green
- [ ] Footer links work correctly

### 10. Risks & Mitigation
- **Risk**: Language switcher breaking existing tests → Mitigation: Test language switcher first (existing tests cover this)
- **Risk**: Layout breaking existing pages → Mitigation: All pages extend publiclayouts.app, changes will be backward compatible
- **Risk**: Design tokens not matching brandbook → Mitigation: Use exact hex codes from brandbook

### 11. Commit Message
`feat: public layout and design system (Task 2.1) - implements bilingual header, design system components, and brandbook design tokens`

### 12. Dependencies
- Task 2.0 ✅ DONE (397/397 tests green)
- Gate 1C ✅ DONE (Admin CRUD modules)
- Gate 1.5 ✅ DONE (Brand discovery completed, design system approved)

### 13. Notes
- Language switcher di header (bukan footer) - ini adalah kebutuhan baru dari Gate 1.5
- Gunakan helper `localized_route()` untuk semua link
- Gunakan `x-public.language-switcher` yang sudah ada di footer, tapi pindahkan ke header
- Pastikan skip to main content link (accessibility)
- Gunakan design tokens dari brandbook (navy, gold, emerald, slate scale)
- Gunakan skala spacing 8pt (8px = --spacing-1)
- Gunakan skala typografi 1.25-1.5 (text-xs = 1.25, text-xl = 1.3)
- Gunakan font: Figtree (body), Merriweather (heading)
- Gunakan motion: 150-300ms micro, 300-500ms page transitions
- Gunakan reduced motion support