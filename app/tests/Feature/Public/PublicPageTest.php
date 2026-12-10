<?php

use App\Models\BlogPost;
use App\Models\CaseStudy;
use App\Models\Page;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\User;
use App\Support\AboutSettings;
use App\Support\ContentCache;
use Illuminate\Http\UploadedFile;

// ============================================================================
// HOME PAGE TESTS
// ============================================================================

test('home page renders successfully', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Quananta');
});

test('home page shows published blog posts', function () {
    $post = BlogPost::factory()->published()->create(['title' => 'Test Blog Post']);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Test Blog Post');
});

test('home page shows published case studies', function () {
    $caseStudy = CaseStudy::factory()->published()->create(['title' => 'Test Case Study']);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Test Case Study');
});

test('home page does not show draft content', function () {
    BlogPost::factory()->draft()->create();
    CaseStudy::factory()->draft()->create();

    $response = $this->get(route('home'));

    $response->assertOk();
    // Draft content should not be visible
    $this->assertStringNotContainsString('Test Blog Post', $response->getContent());
});

// ============================================================================
// SERVICES PAGE TESTS
// ============================================================================

test('services page renders successfully', function () {
    $this->get(route('services'))
        ->assertOk()
        ->assertSee('Layanan');
});

test('services page shows published services', function () {
    $service = Service::factory()->published()->create(['title' => 'Financial Planning']);

    $this->get(route('services'))
        ->assertOk()
        ->assertSee('Financial Planning');
});

test('individual service page renders successfully', function () {
    $service = Service::factory()->published()->create();

    $this->get(route('services.show', $service))
        ->assertOk()
        ->assertSee($service->title);
});

test('individual service page returns 404 for draft', function () {
    $service = Service::factory()->draft()->create();

    $this->get(route('services.show', $service))
        ->assertNotFound();
});

// ============================================================================
// TEAM PAGE TESTS
// ============================================================================

test('team page renders successfully', function () {
    $this->get(route('team'))
        ->assertOk()
        ->assertSee('Tim');
});

test('team page shows published team members', function () {
    $member = TeamMember::factory()->published()->create(['name' => 'John Doe']);

    $this->get(route('team'))
        ->assertOk()
        ->assertSee('John Doe');
});

test('team page does not show draft members', function () {
    TeamMember::factory()->draft()->create(['name' => 'Hidden Draft Person']);

    $this->get(route('team'))
        ->assertOk()
        ->assertDontSee('Hidden Draft Person');
});

test('team page renders media photo and linkedin in a new tab', function () {
    $member = TeamMember::factory()->published()->create([
        'name' => 'Photo Member T1',
        'linkedin_url' => 'https://linkedin.com/in/photo-member-t1',
    ]);
    $member->addMedia(UploadedFile::fake()->image('photo.jpg'))->toMediaCollection('photo');

    $photoUrl = $member->firstMediaUrl('photo', 'portrait');

    expect($photoUrl)->not->toBe('');

    $this->get(route('team'))
        ->assertOk()
        ->assertSee($photoUrl)
        ->assertSee('href="https://linkedin.com/in/photo-member-t1"', false)
        ->assertSee('target="_blank"', false);
});

test('team page shows bio in a modal and follows the active locale', function () {
    TeamMember::factory()->published()->create([
        'name' => 'Bilingual Member T2',
        'role' => ['id' => 'Analis Kredit', 'en' => 'Credit Analyst'],
        'bio' => ['id' => 'Bio Bahasa Indonesia.', 'en' => 'English bio.'],
    ]);

    $this->get(route('team'))
        ->assertOk()
        ->assertSee('Analis Kredit')
        ->assertSee('Bio Bahasa Indonesia.')
        ->assertSee('Lihat profil');

    $this->get('/en/team')
        ->assertOk()
        ->assertSee('Credit Analyst')
        ->assertSee('English bio.')
        ->assertSee('View profile')
        ->assertDontSee('Bio Bahasa Indonesia.');
});

test('team page falls back to a monogram plate and names each profile button', function () {
    TeamMember::factory()->published()->create(['name' => 'Monogram Member']);

    $content = $this->get(route('team'))->assertOk()->getContent();

    expect($content)->toContain('aria-hidden="true"')
        ->toContain('>MM</span>')
        ->toContain('aria-label="Lihat profil: Monogram Member"');
});

test('team page shows the empty state when no member is published', function () {
    TeamMember::factory()->draft()->create(['name' => 'Draft Only Person']);

    $this->get(route('team'))
        ->assertOk()
        ->assertSee('Belum ada konten.')
        ->assertDontSee('Draft Only Person');
});

// ============================================================================
// CASE STUDIES PAGE TESTS
// ============================================================================

test('case studies listing page renders successfully', function () {
    $this->get(route('case-studies'))
        ->assertOk()
        ->assertSee('Studi Kasus');
});

test('case studies listing shows published case studies', function () {
    $caseStudy = CaseStudy::factory()->published()->create(['title' => 'Case Study Title']);

    $this->get(route('case-studies'))
        ->assertOk()
        ->assertSee('Case Study Title');
});

test('individual case study page renders successfully', function () {
    $caseStudy = CaseStudy::factory()->published()->create();

    $this->get(route('case-studies.show', $caseStudy))
        ->assertOk()
        ->assertSee($caseStudy->title)
        ->assertSee($caseStudy->client_name);
});

test('individual case study page returns 404 for draft', function () {
    $caseStudy = CaseStudy::factory()->draft()->create();

    $this->get(route('case-studies.show', $caseStudy))
        ->assertNotFound();
});

test('case studies listing filters by search term', function () {
    CaseStudy::factory()->published()->create(['title' => 'Alpha Restructuring K1', 'client_name' => 'Alpha Co']);
    CaseStudy::factory()->published()->create(['title' => 'Beta Expansion K2', 'client_name' => 'Beta Co']);

    $content = $this->get(route('case-studies', ['q' => 'Alpha']))->assertOk()->getContent();
    [$main] = explode('<footer', $content);

    expect($main)->toContain('Alpha Restructuring K1')
        ->not->toContain('Beta Expansion K2');
});

test('case studies listing filters by related service', function () {
    $service = Service::factory()->published()->create(['slug' => 'filter-service-k3', 'title' => 'Filter Service K3']);
    $matching = CaseStudy::factory()->published()->create(['title' => 'Matching Case K4']);
    CaseStudy::factory()->published()->create(['title' => 'Unrelated Case K5']);
    $matching->services()->attach($service->id);

    $content = $this->get(route('case-studies', ['service' => 'filter-service-k3']))->assertOk()->getContent();
    [$main] = explode('<footer', $content);

    expect($main)->toContain('Matching Case K4')
        ->not->toContain('Unrelated Case K5');
});

test('case studies listing paginates results', function () {
    CaseStudy::factory()->count(10)->published()->create();

    $this->get(route('case-studies'))
        ->assertOk()
        ->assertSee('page=2', false);
});

test('case studies listing uses Indonesian pagination labels', function () {
    CaseStudy::factory()->count(10)->published()->create();

    $this->get(route('case-studies'))
        ->assertOk()
        ->assertSee('Paginasi studi kasus')
        ->assertSee('Sebelumnya')
        ->assertSee('Berikutnya')
        ->assertDontSee('Previous');
});

test('case studies listing shows the empty state and a way back when filtered', function () {
    CaseStudy::factory()->published()->create(['title' => 'Studi Yang Ada']);

    $content = $this->get(route('case-studies', ['q' => 'tidak-ada-hasil']))->assertOk()->getContent();
    [$main] = explode('<footer', $content);

    expect($main)->toContain(__('site.common.empty'))
        ->toContain(__('site.case-studies.clear_search'))
        ->toContain(e(__('site.case-studies.results_for', ['term' => 'tidak-ada-hasil'])))
        ->not->toContain('Studi Yang Ada');
});

test('case study detail shows metrics, related services, and JSON-LD', function () {
    $service = Service::factory()->published()->create(['title' => 'Advisory Service K6']);
    $caseStudy = CaseStudy::factory()->published()->create([
        'title' => 'Metrics Case K7',
        'results' => ['Penghematan biaya modal' => '22%', 'Waktu financial close' => '5 bulan'],
    ]);
    $caseStudy->services()->attach($service->id);

    $this->get(route('case-studies.show', $caseStudy))
        ->assertOk()
        ->assertSee('Penghematan biaya modal')
        ->assertSee('22%')
        ->assertSee('Waktu financial close')
        ->assertSee('Advisory Service K6')
        ->assertSee('"@type":"Article"', false);
});

test('case study detail renders the summary and story paragraphs', function () {
    $caseStudy = CaseStudy::factory()->published()->create([
        'summary' => 'Ringkasan hero K9',
        'body' => "Paragraf pertama K9.\n\nParagraf kedua K9.",
    ]);

    $this->get(route('case-studies.show', $caseStudy))
        ->assertOk()
        ->assertSee('Ringkasan hero K9')
        ->assertSee('<p>Paragraf pertama K9.</p>', false)
        ->assertSee('<p>Paragraf kedua K9.</p>', false)
        ->assertSee('class="story-prose"', false);
});

test('case study detail falls back to the description when the story is empty', function () {
    $caseStudy = CaseStudy::factory()->published()->create([
        'description' => 'Deskripsi cadangan K10.',
        'body' => null,
    ]);

    $this->get(route('case-studies.show', $caseStudy))
        ->assertOk()
        ->assertSee('<p>Deskripsi cadangan K10.</p>', false);
});

test('case study detail hides the gallery when the collection is empty', function () {
    $caseStudy = CaseStudy::factory()->published()->create();

    $this->get(route('case-studies.show', $caseStudy))
        ->assertOk()
        ->assertDontSee('data-section="gallery"', false);
});

test('case study detail renders related service chips from the relation', function () {
    $service = Service::factory()->published()->create(['title' => 'Layanan Relasi K11']);
    $caseStudy = CaseStudy::factory()->published()->create();
    $caseStudy->services()->attach($service->id);

    $this->get(route('case-studies.show', $caseStudy))
        ->assertOk()
        ->assertSee('Layanan Relasi K11')
        ->assertDontSee('Manajemen Hubungan Bank');
});

test('case study meta description falls back to its description', function () {
    $caseStudy = CaseStudy::factory()->published()->create([
        'description' => 'Fallback meta description K8',
        'meta_description' => null,
    ]);

    $this->get(route('case-studies.show', $caseStudy))
        ->assertOk()
        ->assertSee('content="Fallback meta description K8"', false);
});

// ============================================================================
// BLOG PAGE TESTS
// ============================================================================

test('blog listing page renders successfully', function () {
    $this->get(route('blog'))
        ->assertOk()
        ->assertSee('Blog');
});

test('blog listing shows published posts', function () {
    $post = BlogPost::factory()->published()->create(['title' => 'Blog Title']);

    $this->get(route('blog'))
        ->assertOk()
        ->assertSee('Blog Title');
});

test('individual blog post page renders successfully', function () {
    $post = BlogPost::factory()->published()->create();

    $this->get(route('blog.show', $post))
        ->assertOk()
        ->assertSee($post->title);
});

test('individual blog post page returns 404 for draft', function () {
    $post = BlogPost::factory()->draft()->create();

    $this->get(route('blog.show', $post))
        ->assertNotFound();
});

test('blog tag archive shows only matching posts', function () {
    BlogPost::factory()->published()->create(['title' => 'Tagged Post T3', 'tags' => ['risk']]);
    BlogPost::factory()->published()->create(['title' => 'Other Post T4', 'tags' => ['other']]);

    $content = $this->get(route('blog.tag', ['tag' => 'risk']))->assertOk()->getContent();
    [$main] = explode('<footer', $content);

    expect($main)->toContain('Tagged Post T3')
        ->not->toContain('Other Post T4');
});

test('blog tag archive heading uses the stored term, not the url slug', function () {
    BlogPost::factory()->published()->create(['title' => 'Tagged Post T3c', 'tags' => ['Manajemen Risiko']]);

    $content = $this->get(route('blog.tag', ['tag' => 'manajemen-risiko']))->assertOk()->getContent();

    expect($content)->toContain('Topik: Manajemen Risiko')
        ->toContain('Tagged Post T3c');
});

test('blog category archive shows only matching posts', function () {
    BlogPost::factory()->published()->create([
        'title' => 'Category Post T3b',
        'category' => ['id' => 'Manajemen Risiko', 'en' => 'Risk Management'],
    ]);
    BlogPost::factory()->published()->create([
        'title' => 'Other Category Post T4b',
        'category' => ['id' => 'Perbankan & Kredit', 'en' => 'Banking & Credit'],
    ]);

    $content = $this->get(route('blog.category', ['category' => 'manajemen-risiko']))->assertOk()->getContent();
    [$main] = explode('<footer', $content);

    expect($main)->toContain('Category Post T3b')
        ->not->toContain('Other Category Post T4b');

    $english = $this->get('/en/blog/kategori/risk-management')->assertOk()->getContent();
    [$englishMain] = explode('<footer', $english);

    expect($englishMain)->toContain('Category Post T3b')
        ->not->toContain('Other Category Post T4b')
        ->toContain('Category: Risk Management');
});

test('blog post shows related posts by shared tag and author', function () {
    $author = User::factory()->create(['name' => 'Author T5']);
    $post = BlogPost::factory()->published()->create([
        'title' => 'Main Post T6',
        'tags' => ['risk', 'banking'],
        'author_id' => $author->id,
    ]);
    BlogPost::factory()->published()->create(['title' => 'Related Post T7', 'tags' => ['risk']]);
    BlogPost::factory()->published()->create(['title' => 'Unrelated Post T8', 'tags' => ['design']]);

    $content = $this->get(route('blog.show', $post))->assertOk()->getContent();
    [$main] = explode('<footer', $content);

    expect($main)
        ->toContain('Author T5')
        ->toContain('Related Post T7')
        ->not->toContain('Unrelated Post T8');
});

test('blog post exposes BlogPosting JSON-LD and share links', function () {
    $post = BlogPost::factory()->published()->create(['title' => 'JSON-LD Post T9']);

    $this->get(route('blog.show', $post))
        ->assertOk()
        ->assertSee('"@type":"BlogPosting"', false)
        ->assertSee('JSON-LD Post T9')
        ->assertSee('linkedin.com/sharing', false)
        ->assertSee('x.com/intent/post', false);
});

test('blog rss feed returns valid xml items', function () {
    BlogPost::factory()->published()->create(['title' => 'RSS Post T10']);

    $this->get(route('blog.rss'))
        ->assertOk()
        ->assertHeader('content-type', 'application/rss+xml; charset=UTF-8')
        ->assertSee('<rss version="2.0"', false)
        ->assertSee('RSS Post T10');
});

// ============================================================================
// CONTACT PAGE TESTS
// ============================================================================

test('contact page renders successfully', function () {
    $this->get(route('contact'))
        ->assertOk()
        ->assertSee('Kontak');
});

test('contact page shows form', function () {
    $this->get(route('contact'))
        ->assertOk()
        ->assertSee('name="name"', false)
        ->assertSee('name="email"', false)
        ->assertSee('name="message"', false);
});

// ============================================================================
// SEO AND METADATA TESTS
// ============================================================================

test('service page has SEO metadata', function () {
    $service = Service::factory()->published()->create([
        'title' => 'Service Title',
        'meta_title' => 'Custom Meta Title',
        'meta_description' => 'Custom meta description',
    ]);

    $this->get(route('services.show', $service))
        ->assertOk()
        ->assertSee('<title>Custom Meta Title — '.config('app.name').'</title>', false);
});

test('blog post page has SEO metadata', function () {
    $post = BlogPost::factory()->published()->create([
        'title' => 'Post Title',
        'meta_title' => 'Blog Meta Title',
        'meta_description' => 'Blog meta description',
    ]);

    $this->get(route('blog.show', $post))
        ->assertOk()
        ->assertSee('<title>Blog Meta Title — '.config('app.name').'</title>', false);
});

// ============================================================================
// ALL PUBLIC ROUTES TEST
// ============================================================================

test('all public routes are accessible', function () {
    // Base test to ensure all routes are defined
    $routes = [
        route('home'),
        route('services'),
        route('team'),
        route('case-studies'),
        route('blog'),
        route('contact'),
    ];

    foreach ($routes as $url) {
        $this->get($url)->assertOk();
    }
});

// ============================================================================
// CMS & I18N REGRESSION TESTS
// ============================================================================

test('about page renders the story from the about settings in both locales', function () {
    AboutSettings::save([
        'story' => [
            ['id' => 'Paragraf pertama dari CMS.', 'en' => 'First paragraph from the CMS.'],
            ['id' => 'Paragraf kedua dari CMS.', 'en' => 'Second paragraph from the CMS.'],
            ['id' => 'Paragraf ketiga dari CMS.', 'en' => 'Third paragraph from the CMS.'],
        ],
    ]);
    app(ContentCache::class)->bump();

    $this->get(route('about'))
        ->assertOk()
        ->assertSee('Paragraf pertama dari CMS.')
        ->assertSee('Paragraf ketiga dari CMS.');

    $this->get('/en/about')
        ->assertOk()
        ->assertSee('First paragraph from the CMS.')
        ->assertSee('Third paragraph from the CMS.');
});

test('about page falls back to the approved story when settings are empty', function () {
    $this->get(route('about'))
        ->assertOk()
        ->assertSee(__('site.about.story.0'))
        ->assertSee(__('site.about.story.2'));
});

test('public listing pages render english copy under en locale', function () {
    $this->get('/en/services')->assertOk()->assertSee('Our Services');
    $this->get('/en/team')->assertOk()->assertSee('Financial Experts Team');
    $this->get('/en/case-studies')->assertOk()->assertSee('Case Studies');
    $this->get('/en/contact')->assertOk()->assertSee('Send Message');
});

test('blog listing paginates posts', function () {
    BlogPost::factory()->count(11)->published()->create();

    $this->get(route('blog'))
        ->assertOk()
        ->assertSee('page=2', false);
});

test('about page shows published team members and hides drafts', function () {
    $published = TeamMember::factory()->published()->create(['name' => 'Budi Santoso']);
    TeamMember::factory()->draft()->create(['name' => 'Draft Person']);

    $this->get(route('about'))
        ->assertOk()
        ->assertSee($published->name)
        ->assertDontSee('Draft Person');
});

test('about page renders brand values in the active locale', function () {
    $this->get('/en/about')
        ->assertOk()
        ->assertSee('Our Values')
        ->assertSee('Integrity');

    $this->get('/about')
        ->assertOk()
        ->assertSee('Nilai Kami')
        ->assertSee('Integritas');
});

test('services listing filters by search term', function () {
    Service::factory()->published()->create(['title' => 'Alpha Advisory X1', 'short_description' => 'Advisory']);
    Service::factory()->published()->create(['title' => 'Beta Capital Y2', 'short_description' => 'Capital']);

    $content = $this->get(route('services', ['q' => 'Alpha']))->assertOk()->getContent();

    // The header dropdown lists every service, so the search assertion has to
    // look at <main> only.
    preg_match('/<main\b.*?<\/main>/s', $content, $matches);
    $main = $matches[0];

    expect($main)->toContain('Alpha Advisory X1')
        ->not->toContain('Beta Capital Y2');
});

test('services listing exposes a JSON-LD service catalog', function () {
    Service::factory()->published()->create(['title' => 'Gamma Structuring Z3']);

    $this->get(route('services'))
        ->assertOk()
        ->assertSee('"@type":"ItemList"', false)
        ->assertSee('"@type":"Service"', false)
        ->assertSee('Gamma Structuring Z3');
});

test('service detail shows related published case studies only', function () {
    $service = Service::factory()->published()->create(['title' => 'Debt Structuring A9']);
    $related = CaseStudy::factory()->published()->create(['title' => 'Related Case B8']);
    $draft = CaseStudy::factory()->draft()->create(['title' => 'Draft Case C7']);
    $service->caseStudies()->attach([$related->id, $draft->id]);

    $content = $this->get(route('services.show', $service))->assertOk()->getContent();
    [$main] = explode('<footer', $content);

    expect($main)
        ->toContain('Related Case B8')
        ->not->toContain('Draft Case C7');
});

test('service detail exposes Service JSON-LD and share links', function () {
    $service = Service::factory()->published()->create(['title' => 'Equity Advisory D6']);

    $this->get(route('services.show', $service))
        ->assertOk()
        ->assertSee('"@type":"Service"', false)
        ->assertSee('Equity Advisory D6')
        ->assertSee('linkedin.com/sharing', false);
});

test('service detail hero follows the active locale', function () {
    $service = Service::factory()->published()->create([
        'slug' => 'bilingual-service',
        'title' => ['id' => 'Pembiayaan Proyek Terstruktur', 'en' => 'Structured Project Financing'],
        'short_description' => ['id' => 'Deskripsi Bahasa Indonesia', 'en' => 'English description'],
    ]);

    $this->get(route('services.show', $service))
        ->assertOk()
        ->assertSee('Pembiayaan Proyek Terstruktur')
        ->assertSee('Deskripsi Bahasa Indonesia');

    $this->get('/en/service/'.$service->slug)
        ->assertOk()
        ->assertSee('Structured Project Financing')
        ->assertSee('English description')
        ->assertDontSee('Pembiayaan Proyek Terstruktur');
});
