# Product Capability: Company Profile Website - Financial Consulting Services

## CAPABILITY
A company profile website for a financial consulting firm offering project financial planning, project financing, bank instruments for credit collateral, trade transactions, and project financial planning. The website serves as a credibility anchor and lead capture surface for B2B clients (developers, contractors, project owners) seeking financial advisory services.

## CONSTRAINTS

### Fixed Rules & Invariants
- **Tech Stack**: Laravel 11+ (PHP 8.3+), Alpine.js, Tailwind CSS, Livewire 3 (where needed), PostgreSQL 15+
- **Single-page app feel**: Minimal page reloads; Alpine/Livewire for interactivity
- **SEO-first**: Server-rendered content, proper meta tags, structured data (JSON-LD)
- **Responsive**: Mobile-first, works on 320px - 1920px
- **Accessibility**: WCAG 2.1 AA minimum (semantic HTML, focus management, color contrast)
- **Performance**: LCP < 2.5s, CLS < 0.1, no render-blocking resources
- **Security**: CSP headers, CSRF protection, XSS prevention, SQL injection prevention via Eloquent
- **Content management**: All copy editable via admin panel (no hardcoded content in Blade)

### Scope Boundaries
- **In scope**: Home, About, Services (5 service pages), Case Studies/Projects, Team, Contact, Blog/Insights, Admin CMS
- **Out of scope**: Client portal, payment gateway, user dashboard, complex calculators, multi-language (v1), CRM integration

### Trust Boundaries
- Public website: unauthenticated access
- Admin panel: authenticated (sanctum/session), role-based (admin, editor)
- Form submissions: rate-limited, validated, sanitized

### Data Ownership
- Content (pages, services, team, blog): owned by admin users
- Contact form submissions: owned by sales team, retained 2 years
- Analytics events: anonymized, no PII

### Lifecycle Transitions
- Draft → Published → Archived (content)
- New lead → Contacted → Qualified → Proposal → Won/Lost (contact forms)

### Rollout / Migration
- Fresh install (no migration)
- Deploy to VPS/Forge with zero-downtime (Deployer/Envoyer)
- DNS cutover after staging verification

## IMPLEMENTATION CONTRACT

### Actors
| Actor | Description | Surfaces |
|-------|-------------|----------|
| Visitor | Prospective client, partner, job seeker | Public website |
| Admin | Content editor, marketing | Admin panel (/admin) |
| Sales | Lead receiver | Email notification, admin panel |

### Surfaces
| Surface | Tech | Auth |
|---------|------|------|
| Public website | Laravel + Blade + Alpine + Tailwind | None |
| Admin panel | Laravel + Livewire + Tailwind | Session + Role |
| API (future) | Laravel Sanctum | Token |

### States & Transitions (Content)
```
Draft → [publish] → Published → [archive] → Archived
                    ↘ [unpublish] → Draft
```

### Interface / Data Implications

#### Content Models
```php
// Page (Home, About, Contact, etc.)
- slug, title, meta_title, meta_description, og_image, content_blocks (JSON), status, published_at

// Service
- slug, title, short_description, full_content (JSON blocks), icon, order, status

// Team Member
- name, role, bio, photo, linkedin_url, order, status

// Case Study / Project
- slug, title, client_name, description, services_used (relation), results (metrics), featured_image, gallery, status

// Blog Post / Insight
- slug, title, excerpt, content (JSON blocks), featured_image, category, tags, author_id, status, published_at

// Contact Form Submission
- name, email, phone, company, service_interest, message, status, source_page, created_at
```

#### Admin CMS Interface
- Block-based editor (JSON) for flexible content: hero, text, image, gallery, cta, stats, testimonial, accordion, tabs
- Media library (Spatie Laravel Media Library)
- SEO fields per page (meta, OG, Twitter, JSON-LD)
- Draft/preview/publish workflow

### Security / Billing / Policy Constraints
- Contact form: honeypot + rate limit (5/min/IP) + reCAPTCHA v3 (optional)
- Admin: 2FA optional, session timeout 2hr, audit log
- No payment data on this website
- Privacy policy & cookie consent (GDPR/PDPA ready)

### Observability & Operator Requirements
- Laravel Telescope (local/staging) / Sentry (production)
- Uptime monitoring (Healthcheck endpoint)
- Form submission → email + Slack webhook + admin panel list
- 404/500 error pages with tracking
- Sitemap.xml auto-generated
- robots.txt configurable

## NON-GOALS
- Client portal / login area for clients
- Payment processing
- Multi-language (i18n) — v1 is Indonesian only
- Complex financial calculators
- CRM sync (manual export CSV for v1)
- User-generated content / comments

## OPEN QUESTIONS
1. **Hosting**: VPS (Forge/RunCloud) or shared? Affects deploy config.
2. **Email**: Transactional provider (Mailgun, SendGrid, Brevo)?
3. **Analytics**: GA4 + custom events, or Plausible/Fathom?
4. **reCAPTCHA**: v3 or Turnstile? Or honeypot only?
5. **Image optimization**: Cloudflare Images, Imgix, or local intervention/image?
6. **Backup strategy**: Spatie Laravel Backup to S3/Wasabi?
7. **Staging domain**: Separate subdomain or preview deployments?

## HANDOFF
**Next lane**: `writing-plans` — Create detailed implementation plan with bite-sized TDD tasks.
**Artifacts to carry forward**: This capability doc + any design references when available.
**Execution readiness**: Ready for implementation planning once open questions resolved (or marked as decisions with defaults).