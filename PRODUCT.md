# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Users

Project Owner atau perusahaan yang sedang membutuhkan pembiayaan proyek dan pembiayaan investasi. User utama adalah pemutus keuangan di sisi klien B2B (developers, contractors, project owners) yang bekerja sama dengan bank dan institusi keuangan untuk keperluan project financing, credit collateral, dan trade transactions.

## Product Purpose

Company profile website untuk Quananta Financial Consulting, sebuah financial consulting firm yang melayani konsultasi merancang skenario pembiayaan proyek. Prosesnya mencakup: mappping dan identifikasi masalah klien, memahami kemampuan finansial klien, mempelajari hubungan klien dengan bank serta portofolio kredit, menetapkan instrumen keuangan yang perlu dilibatkan, menentukan institusi keuangan yang terlibat, mitigasi risiko, lalu menentukan skema dan model pembiayaan. Website ini berfungsi sebagai credibility anchor dan lead capture surface.

## Positioning

Quananta memetakan masalah finansial klien secara menyeluruh sebelum menentukan skema pembiayaan — bukan hanya menawarkan produk keuangan generik. Metode: identifikasi masalah klien → analisis kemampuan finansial → evaluasi hubungan dan portofolio kredit klien dengan bank → penetapan instrumen dan institusi keuangan → mitigasi risiko → penentuan skema dan model pembiayaan. Mekanisme ini sulit ditiru oleh kompetitor yang hanya jualan produk tanpa analisis mendalam.

## Operating Context

- Visitor membuka website publik (tanpa autentikasi) untuk mengevaluasi kepercayaan dan memulai kontak konsultasi.
- Admin mengelola seluruh konten melalui admin panel (Laravel + Livewire + Tailwind) dengan workflow Draft → Published → Archived.
- Sales menerima notifikasi lead dari contact form via email dan Slack webhook.
- Konten server-rendered via Laravel Blade untuk SEO-first, interaksi tambahan via Alpine.js.

## Capabilities and Constraints

- **Tech Stack:** Laravel 11+ (PHP 8.3+), Alpine.js, Tailwind CSS v4, Livewire 3 (where needed), PostgreSQL 15+.
- **Rendering:** Server-rendered content, proper meta tags, JSON-LD structured data. Tidak ada konten statis hardcode di Blade — semua copy editable via admin panel.
- **Responsive:** Mobile-first, bekerja pada 320px – 1920px.
- **Accessibility:** WCAG 2.1 AA minimum — semantic HTML, focus management, color contrast.
- **Performance:** LCP < 2.5s, CLS < 0.1, tanpa render-blocking resources.
- **Security:** CSP headers, CSRF protection, XSS prevention, SQL injection prevention via Eloquent.
- **Rate limit:** contact.store throttle 3,10; admin login throttle 5,1. Jangan `config:cache` di dev lokal.
- **Breakpoint navigasi:** `lg` (1024px). Mobile menu menggunakan Alpine `x-show`/`x-cloak` dengan toggle dan `absolute top-full` di bawah header.
- **Out of scope:** client portal, payment gateway, user dashboard, complex calculators, multi-language (v1), CRM integration.

## Brand Commitments

- Nama: Quananta (Quananta Financial Consulting).
- Logo: `brand-identity/logo/logo-primary.svg`, `logo-white.svg`, `logo-gold.svg`, `Quananta Navy Globe Logo.png`.
- Warna primary (dari logo): Navy `#0F172A`.
- Warna accent: Gold `#D4A843`.
- Warna tambahan: Emerald `#059669`.
- Typography: Merriweather (heading, serif), Figtree (body, sans-serif).
- Design tokens: skala `--color-primary-50` s.d `900`, `--color-accent-300` s.d `700`, font, motion token, dan `:focus-visible` ring — tersedia di `app/resources/css/app.css`.

## Accessibility & Inclusion

- Skip link: "Langsung ke konten utama" di pojok kiri atas saat halaman pertama dimuat.
- `:focus-visible` ring berwarna accent (gold).
- a11y label dari `__('site.a11y.*')` di `app/lang/{id,en}/site.php`.
- `[x-cloak]` untuk mencegah flash elemen sebelum Alpine siap.
- Reduced-motion untuk pengguna yang mengaktifkannya.

## Evidence on Hand

- Lang keys: `site.nav.*`, `site.footer.layanan/perusahaan/kontak`, `site.a11y.*`, `site.cta.*` di `app/lang/id/site.php` dan `app/lang/en/site.php`.
- Footer social icons: Bootstrap Icons SVG asli (viewBox 0 0 16 16).
- Layout frame sudah terselesaikan di Task 2.1 (header, footer, navigation, language switcher, design tokens, components public) — 397/397 test Pest green.
- Konten homepage (`home.blade.php`) masih versi lama/placeholder — akan didesain ulang di Task 2.2.

## Product Principles

1. **Credibility first:** Setiap elemen desain harus memperkuat kepercayaan klien B2B terhadap Quananta sebagai konsultan keuangan yang profesional.
2. **Content via admin panel:** Tidak ada konten statis hardcode di Blade — semua copy harus bisa diedit admin.
3. **Bilingual by design:** Bahasa Indonesia dan Bahasa Inggris sebagai default, tanpa duplikasi key translate (jangan `site.site.nav.home`).
4. **Performance non-negotiable:** LCP < 2.5s dan CLS < 0.1 di semua perangkat.
5. **Aksesibilitas standar:** WCAG 2.1 AA minimal, termasuk skip link dan focus-visible ring.

## Open Decisions

- Hosting: VPS (Forge/RunCloud) atau shared?
- Email: Mailgun, SendGrid, atau Brevo?
- Analytics: GA4 + custom events, atau Plausible/Fathom?
- reCAPTCHA: v3, Turnstile, atau honeypot saja?
- Image optimization: Cloudflare Images, Imgix, atau local intervention/image?
- Backup: Spatie Laravel Backup ke S3/Wasabi?
- Staging domain: subdomain terpisah atau preview deployments?
