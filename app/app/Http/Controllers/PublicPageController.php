<?php

namespace App\Http\Controllers;

use App\Enums\LeadStatus;
use App\Enums\Status;
use App\Http\Requests\ContactSubmissionRequest;
use App\Mail\ContactSubmissionReceived;
use App\Models\BlogPost;
use App\Models\CaseStudy;
use App\Models\ContactSubmission;
use App\Models\Page;
use App\Models\Service;
use App\Models\TeamMember;
use App\Services\Blocks\BlockRenderer;
use App\Support\AboutSettings;
use App\Support\ContactSettings;
use App\Support\ContentCache;
use App\Support\HomeHeroSettings;
use App\Support\PageOutline;
use App\Support\Translations;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PublicPageController extends Controller
{
    /**
     * XML sitemap covering both locales with hreflang alternates.
     */
    public function sitemap(): Response
    {
        $locales = config('app.supported_locales', ['id', 'en']);
        $entries = collect();

        $add = function (string $name, array $params = [], ?string $lastmod = null, string $priority = '0.6') use ($entries, $locales): void {
            $entries->push([
                'urls' => collect($locales)->mapWithKeys(
                    fn (string $locale) => [$locale => localized_route($name, $params, $locale)]
                )->all(),
                'lastmod' => $lastmod,
                'priority' => $priority,
            ]);
        };

        $add('home', [], null, '1.0');
        $add('about', [], null, '0.8');
        $add('team', [], null, '0.7');
        $add('contact', [], null, '0.8');
        $add('services', [], null, '0.9');

        foreach (Service::query()->published()->orderBy('sort_order')->get() as $service) {
            $add('services.show', [$service], $service->updated_at?->toDateString(), '0.8');
        }

        $add('case-studies', [], null, '0.8');

        foreach (CaseStudy::query()->published()->get() as $caseStudy) {
            $add('case-studies.show', [$caseStudy], $caseStudy->updated_at?->toDateString(), '0.7');
        }

        $add('blog', [], null, '0.9');

        foreach (BlogPost::query()->published()->get() as $post) {
            $add('blog.show', [$post], $post->updated_at?->toDateString(), '0.7');
        }

        // CMS pages (privacy, terms, and any page an editor adds later). The
        // named routes above already cover about/contact, so skip their shell
        // rows to avoid listing the same URL twice.
        $namedPageSlugs = ['about', 'contact', 'services', 'team', 'case-studies', 'blog'];

        foreach (
            Page::query()
                ->published()
                ->whereNotIn('slug', $namedPageSlugs)
                ->orderByDesc('updated_at')
                ->get() as $page
        ) {
            $add('pages.show', [$page->slug], $page->updated_at?->toDateString(), '0.5');
        }

        return response()
            ->view('public.sitemap', ['entries' => $entries])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    /**
     * Robots.txt with absolute sitemap reference.
     */
    public function robots(): Response
    {
        $lines = [
            'User-agent: *',
            'Disallow: /admin',
            'Disallow: /admin/',
            'Allow: /',
            '',
            'Sitemap: '.url('/sitemap.xml'),
        ];

        return response(implode("\n", $lines)."\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    /**
     * Display the home page.
     */
    public function home(ContentCache $cache): View
    {
        $data = $cache->remember('home', fn () => [
            'services' => Service::query()
                ->published()
                ->ordered()
                ->get(),
            // Home only renders three case studies and four team members; limiting
            // in SQL avoids fetching rows the view immediately discards. Media is
            // eager loaded so getFirstMediaUrl() does not trigger one query per record.
            'caseStudies' => CaseStudy::query()
                ->published()
                ->ordered()
                ->with('media')
                ->limit(3)
                ->get(),
            'teamMembers' => TeamMember::query()
                ->published()
                ->ordered()
                ->with('media')
                ->limit(4)
                ->get(),
            'featuredPosts' => BlogPost::query()
                ->published()
                ->with('media')
                ->orderBy('published_at', 'desc')
                ->limit(3)
                ->get(),
            // Admin switches for the hero proof points. Cached with the rest of
            // the Home data; HomeSettingsController bumps the cache on save.
            'heroSettings' => HomeHeroSettings::current(),
            // The organization JSON-LD reads the same address, email and phone
            // as the Kontak screen, so an admin edit cannot leave the homepage
            // advertising a stale address.
            'contact' => ContactSettings::forLocale(),
        ]);

        return view('public.home', $data + [
            // Reuse the already-loaded services for the footer instead of
            // running a second, near-identical query on every request.
            'footerServices' => $data['services'],
            // Same reasoning for the contact block: the footer and the mobile
            // dialog read the copy the page already resolved.
            'footerContact' => $data['contact'],
        ]);
    }

    /**
     * Display the about page.
     */
    public function about(ContentCache $cache): View
    {
        $data = $cache->remember('about', fn () => [
            // Try to find a page with slug 'about'
            'page' => Page::query()
                ->published()
                ->where('slug', 'about')
                ->first(),
            'teamMembers' => TeamMember::query()
                ->published()
                ->ordered()
                ->with('media')
                ->limit(4)
                ->get(),
            // Every editable string on the page, already resolved for this
            // locale; the cache key carries the locale.
            'about' => AboutSettings::forLocale(),
        ]);

        return view('public.about', [
            'page' => $data['page'],
            'about' => $data['about'],
            'teamMembers' => $data['teamMembers'],
        ]);
    }

    /**
     * Display the services listing page.
     */
    public function services(Request $request, ContentCache $cache): View
    {
        $search = trim((string) $request->query('q', ''));

        $services = $cache->remember('services', fn () => Service::query()
            ->published()
            ->ordered()
            ->get());

        // The footer and the navigation need the unfiltered list; only the
        // listing itself narrows to the search term.
        $allServices = $services;

        if ($search !== '') {
            $needle = mb_strtolower($search);

            $services = $services
                ->filter(fn (Service $service) => str_contains(
                    mb_strtolower($service->title.' '.$service->short_description),
                    $needle
                ))
                ->values();
        }

        return view('public.services', [
            'services' => $services,
            'navServices' => $allServices,
            'search' => $search,
            'footerServices' => $allServices,
        ]);
    }

    /**
     * Display a single service page.
     */
    public function showService(Service $service): View
    {
        if ($service->status !== Status::ACTIVE) {
            abort(404);
        }

        $renderedContent = app(BlockRenderer::class)->render($service->contentBlocks(), 'detail');

        $relatedCaseStudies = CaseStudy::query()
            ->published()
            ->whereRelation('services', 'services.id', $service->id)
            ->ordered()
            ->with('media')
            ->limit(3)
            ->get();

        return view('public.services.show', [
            'service' => $service,
            'renderedContent' => $renderedContent,
            'relatedCaseStudies' => $relatedCaseStudies,
        ]);
    }

    /**
     * Display the team page.
     */
    public function team(ContentCache $cache): View
    {
        $teamMembers = $cache->remember('team', fn () => TeamMember::query()
            ->published()
            ->ordered()
            ->with('media')
            ->get());

        return view('public.team', compact('teamMembers'));
    }

    /**
     * Display the case studies listing page.
     */
    public function caseStudies(Request $request, ContentCache $cache): View
    {
        $search = trim((string) $request->query('q', ''));
        $serviceFilter = trim((string) $request->query('service', ''));

        $services = $cache->remember('services', fn () => Service::query()
            ->published()
            ->ordered()
            ->get());

        // Cache the full published set with its relations, then filter in memory.
        // The alternative (a cached paginator) would bake the request's page and
        // query string into the entry and serve the wrong links to other requests.
        $caseStudies = $cache->remember('case-studies', fn () => CaseStudy::query()
            ->published()
            ->with(['services', 'media'])
            ->ordered()
            ->get());

        if ($serviceFilter !== '') {
            $caseStudies = $caseStudies
                ->filter(fn (CaseStudy $caseStudy) => $caseStudy->services->contains('slug', $serviceFilter))
                ->values();
        }

        if ($search !== '') {
            $needle = mb_strtolower($search);

            $caseStudies = $caseStudies
                ->filter(fn (CaseStudy $caseStudy) => str_contains(
                    mb_strtolower($caseStudy->title.' '.$caseStudy->description.' '.$caseStudy->client_name),
                    $needle
                ))
                ->values();
        }

        $perPage = 9;
        $page = Paginator::resolveCurrentPage();

        $paginator = new LengthAwarePaginator(
            $caseStudies->forPage($page, $perPage)->values(),
            $caseStudies->count(),
            $perPage,
            $page,
            [
                'path' => Paginator::resolveCurrentPath(),
                'query' => $request->query(),
            ]
        );

        return view('public.case-studies', [
            'caseStudies' => $paginator,
            'services' => $services,
            'search' => $search,
            'serviceFilter' => $serviceFilter,
            'footerServices' => $services,
        ]);
    }

    /**
     * Display a single case study page.
     */
    public function showCaseStudy(CaseStudy $caseStudy): View
    {
        if ($caseStudy->status !== Status::ACTIVE) {
            abort(404);
        }

        return view('public.case-studies.show', [
            'caseStudy' => $caseStudy,
            'results' => $caseStudy->results ?? [],
            'gallery' => $caseStudy->getMedia('gallery'),
            'relatedServices' => Service::query()
                ->published()
                ->whereRelation('caseStudies', 'case_studies.id', $caseStudy->id)
                ->orderBy('sort_order')
                ->get(),
        ]);
    }

    /**
     * Display the blog listing page.
     */
    public function blog(ContentCache $cache): View
    {
        $data = $cache->remember('blog', fn () => [
            'posts' => BlogPost::query()
                ->published()
                ->with('media')
                ->orderByDesc('published_at')
                ->get(),
            'tags' => $this->publishedTags(),
            'categories' => $this->publishedCategories(),
        ]);

        // The newest post is featured and excluded from the paginated list, the
        // same split the previous query did in SQL.
        $featuredPost = $data['posts']->first();
        $remaining = $featuredPost
            ? $data['posts']->slice(1)->values()
            : $data['posts']->values();

        return view('public.blog', [
            'posts' => $this->paginatePosts($remaining),
            'featuredPost' => $featuredPost,
            'tags' => $data['tags'],
            'categories' => $data['categories'],
        ]);
    }

    /**
     * Display posts filtered by tag.
     */
    public function blogTag(string $tag): View
    {
        $posts = BlogPost::query()
            ->published()
            ->with('media')
            ->orderByDesc('published_at')
            ->get()
            ->filter(fn (BlogPost $post) => in_array($tag, array_map(Str::slug(...), $post->tags ?? []), true))
            ->values();

        // Tags are stored as free text, so the slug in the URL has to be matched
        // back to the term the CMS holds and the heading shows that name. Falling
        // back to the slug keeps archives of retired tags readable.
        $label = $this->publishedTags()->firstWhere('slug', $tag)['name'] ?? $tag;

        return view('public.blog.archive', [
            'heading' => __('site.blog.tag_title', ['tag' => $label]),
            'posts' => $this->paginatePosts($posts),
            'tags' => $this->publishedTags(),
            'categories' => $this->publishedCategories(),
            'activeTag' => $tag,
            'activeCategory' => null,
        ]);
    }

    /**
     * Display posts filtered by category.
     */
    public function blogCategory(string $category): View
    {
        $posts = BlogPost::query()
            ->published()
            ->with('media')
            ->orderByDesc('published_at')
            ->get()
            ->filter(fn (BlogPost $post) => filled($post->category) && Str::slug($post->category) === $category)
            ->values();

        $label = $this->publishedCategories()->firstWhere('slug', $category)['label'] ?? $category;

        return view('public.blog.archive', [
            'heading' => __('site.blog.category_title', ['category' => $label]),
            'posts' => $this->paginatePosts($posts),
            'tags' => $this->publishedTags(),
            'categories' => $this->publishedCategories(),
            'activeTag' => null,
            'activeCategory' => $category,
        ]);
    }

    /**
     * Display the blog RSS feed.
     */
    public function blogRss(): Response
    {
        $posts = BlogPost::query()
            ->published()
            ->orderByDesc('published_at')
            ->limit(20)
            ->get();

        return response()
            ->view('public.blog.rss', ['posts' => $posts])
            ->header('Content-Type', 'application/rss+xml; charset=UTF-8');
    }

    /**
     * Tag cloud from published posts.
     *
     * @return Collection<int, array{name: string, slug: string, count: int}>
     */
    private function publishedTags(): Collection
    {
        return BlogPost::query()
            ->published()
            ->pluck('tags')
            ->flatten()
            ->filter(fn ($tag) => is_string($tag) && $tag !== '')
            ->countBy()
            ->sortDesc()
            ->take(12)
            ->map(fn (int $count, string $name) => ['name' => $name, 'slug' => Str::slug($name), 'count' => $count])
            ->values();
    }

    /**
     * Categories from published posts, keyed by locale-aware slug.
     *
     * @return Collection<int, array{label: string, slug: string}>
     */
    private function publishedCategories(): Collection
    {
        return BlogPost::query()
            ->published()
            ->pluck('category')
            ->filter(fn ($category) => filled($category))
            ->map(fn (string $label) => ['label' => $label, 'slug' => Str::slug($label)])
            ->unique('slug')
            ->sortBy('label')
            ->values();
    }

    /**
     * @param  Collection<int, BlogPost>  $posts
     */
    private function paginatePosts(Collection $posts): LengthAwarePaginator
    {
        return new LengthAwarePaginator(
            $posts->forPage(Paginator::resolveCurrentPage(), 9)->values(),
            $posts->count(),
            9,
            Paginator::resolveCurrentPage(),
            ['path' => Paginator::resolveCurrentPath()]
        );
    }

    /**
     * Display a single blog post page.
     */
    public function showBlogPost(BlogPost $post): View
    {
        if ($post->status !== Status::ACTIVE) {
            abort(404);
        }

        $renderedContent = app(BlockRenderer::class)->render(Translations::unwrap($post->getTranslations('content')) ?? [], 'detail');

        // ponytail: relasi dihitung di memori; ganti query jsonb bila volume membesar.
        $postTags = $post->tags ?? [];

        $relatedPosts = BlogPost::query()
            ->published()
            ->with('media')
            ->whereKeyNot($post->getKey())
            ->orderByDesc('published_at')
            ->limit(6)
            ->get()
            ->filter(fn (BlogPost $candidate) => array_intersect($postTags, $candidate->tags ?? []) !== [])
            ->take(3);

        return view('public.blog.show', [
            'post' => $post,
            'renderedContent' => $renderedContent,
            'relatedPosts' => $relatedPosts,
            'categories' => $this->publishedCategories(),
        ]);
    }

    /**
     * Display the contact page.
     */
    public function contact(ContentCache $cache): View
    {
        $services = $cache->remember('services', fn () => Service::query()
            ->published()
            ->ordered()
            ->get());

        // The title/meta live on the page row; everything else in the masthead
        // and the info rail is edited from the Kontak screen, already resolved
        // for this locale. The cache key carries the locale.
        $data = $cache->remember('contact-page', fn () => [
            'page' => Page::query()
                ->published()
                ->where('slug', 'contact')
                ->first(),
            'contact' => ContactSettings::forLocale(),
        ]);

        return view('public.contact', [
            'page' => $data['page'],
            'contact' => $data['contact'],
            'services' => $services,
            'footerServices' => $services,
        ]);
    }

    /**
     * Display a dynamic page by slug.
     */
    public function show(string $slug, ContentCache $cache): View
    {
        $page = Page::query()
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        $outline = PageOutline::split($page->contentBlocks());

        // Legal pages only need the email for the closing band. It is the same
        // cached contact-info entry the footer reads, so a warm cache adds no
        // query and the two can never show different addresses.
        $contactEmail = $page->isLegal()
            ? $cache->remember('contact-info', static fn () => ContactSettings::forLocale())['email']
            : null;

        return view('public.page', [
            'page' => $page,
            'sections' => $outline['sections'],
            'toc' => PageOutline::toc($outline['sections']),
            'renderedContent' => app(BlockRenderer::class)->render($outline['rest'], 'detail'),
            'contactEmail' => $contactEmail,
        ]);
    }

    /**
     * Handle contact form submission.
     */
    public function storeContact(ContactSubmissionRequest $request)
    {
        // Honeypot: bots fill the hidden "website" field. Pretend success, store nothing.
        if (filled($request->input('website'))) {
            return $this->contactSuccess($request);
        }

        if ($this->turnstileConfigured() && ! $this->turnstilePasses($request)) {
            throw ValidationException::withMessages([
                'cf-turnstile-response' => __('site.contact.validation.captcha'),
            ]);
        }

        $submission = ContactSubmission::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->input('phone'),
            'company' => $request->input('company'),
            'service_interest' => $request->input('service_interest'),
            'message' => $request->message,
            'source_page' => url()->previous(),
            'status' => LeadStatus::NEW->value,
        ]);

        Mail::to(config('mail.from.address'))->send(new ContactSubmissionReceived($submission));

        return $this->contactSuccess($request);
    }

    private function contactSuccess(Request $request)
    {
        $message = __('site.contact.sent');

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => $message]);
        }

        return redirect()->to(localized_route('contact'))->with('success', $message);
    }

    private function turnstileConfigured(): bool
    {
        return filled(config('services.turnstile.secret_key')) && filled(config('services.turnstile.site_key'));
    }

    private function turnstilePasses(Request $request): bool
    {
        $token = (string) $request->input('cf-turnstile-response', '');

        if ($token === '') {
            return false;
        }

        return (bool) Http::asForm()
            ->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                'secret' => config('services.turnstile.secret_key'),
                'response' => $token,
                'remoteip' => $request->ip(),
            ])
            ->json('success');
    }
}
