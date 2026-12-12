<?php

use App\Http\Controllers\Admin\AboutSettingsController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BlogPostController;
use App\Http\Controllers\Admin\CaseStudyController;
use App\Http\Controllers\Admin\ContactSettingsController;
use App\Http\Controllers\Admin\ContactSubmissionController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\HomeSettingsController;
use App\Http\Controllers\Admin\MainMenuController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\MediaLibraryController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\SecurityController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\TeamMemberController;
use App\Http\Controllers\PublicPageController as PublicFrontendController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public routes — locale routing
|--------------------------------------------------------------------------
| Dua grup paralel dengan nama route berbeda:
| - EN  : /en/...  → nama en.home, en.about, …  (middleware setlocale:en)
| - ID  : /...     → nama home, about, …        (locale bawaan, tanpa prefix)
|
| Grup EN didaftarkan lebih dulu agar catch-all ID /{slug} tidak
| membayangi /en dan /en/*.
|
| Helper localized_route() memilih nama grup sesuai locale aktif.
*/

$registerPublicRoutes = function () {
    Route::get('/', [PublicFrontendController::class, 'home'])->name('home');
    Route::get('/about', [PublicFrontendController::class, 'about'])->name('about');
    Route::get('/services', [PublicFrontendController::class, 'services'])->name('services');
    Route::get('/service/{service:slug}', [PublicFrontendController::class, 'showService'])->name('services.show');
    Route::get('/team', [PublicFrontendController::class, 'team'])->name('team');
    Route::get('/case-studies', [PublicFrontendController::class, 'caseStudies'])->name('case-studies');
    Route::get('/case-studies/{caseStudy:slug}', [PublicFrontendController::class, 'showCaseStudy'])->name('case-studies.show');
    Route::get('/blog', [PublicFrontendController::class, 'blog'])->name('blog');
    Route::get('/blog/kategori/{category}', [PublicFrontendController::class, 'blogCategory'])->name('blog.category');
    Route::get('/blog/tag/{tag}', [PublicFrontendController::class, 'blogTag'])->name('blog.tag');
    Route::get('/blog/rss.xml', [PublicFrontendController::class, 'blogRss'])->name('blog.rss');
    Route::get('/blog/{post:slug}', [PublicFrontendController::class, 'showBlogPost'])->name('blog.show');
    Route::get('/contact', [PublicFrontendController::class, 'contact'])->name('contact');
    Route::post('/contact', [PublicFrontendController::class, 'storeContact'])->name('contact.store')->middleware('throttle:3,10');

    // Dynamic Page Route (catch-all — harus terakhir agar tidak membayangi route lain)
    Route::get('/{slug}', [PublicFrontendController::class, 'show'])
        ->name('pages.show');
};

// Sitemap & Robots (Outside locale groups)
Route::get('/sitemap.xml', [PublicFrontendController::class, 'sitemap'])->name('sitemap')->middleware('throttle:public');
Route::get('/robots.txt', [PublicFrontendController::class, 'robots'])->name('robots')->middleware('throttle:public');

// Grup EN — /en/...
Route::prefix('en')
    ->name('en.')
    ->middleware(['setlocale:en', 'throttle:public'])
    ->group($registerPublicRoutes);

// Grup ID — tanpa prefix (locale bawaan)
Route::middleware(['setlocale', 'throttle:public'])
    ->group($registerPublicRoutes);

// Admin routes (authenticated and authorized)
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // Home hero switches (metrics and partner strip) — content is kept,
        // only the public rendering is toggled.
        Route::get('/home-settings', [HomeSettingsController::class, 'edit'])
            ->name('home-settings.edit');
        Route::put('/home-settings', [HomeSettingsController::class, 'update'])
            ->name('home-settings.update');

        // About page copy (hero subtitle, story, vision, values, team intro,
        // partner band) — title and meta stay in Pages, the roster in Team.
        Route::get('/about-settings', [AboutSettingsController::class, 'edit'])
            ->name('about-settings.edit');
        Route::put('/about-settings', [AboutSettingsController::class, 'update'])
            ->name('about-settings.update');

        // Contact page copy (hero subtitle, info rail, map title) — the title
        // and meta stay in Pages, the form labels are UI copy.
        Route::get('/contact-settings', [ContactSettingsController::class, 'edit'])
            ->name('contact-settings.edit');
        Route::put('/contact-settings', [ContactSettingsController::class, 'update'])
            ->name('contact-settings.update');

        // Main navigation (header dropdowns + mobile dialog) — one structure
        // rendered by both surfaces. Reset deletes the row, restoring defaults.
        Route::get('/main-menu', [MainMenuController::class, 'edit'])
            ->name('main-menu.edit');
        Route::put('/main-menu', [MainMenuController::class, 'update'])
            ->name('main-menu.update');
        Route::delete('/main-menu', [MainMenuController::class, 'reset'])
            ->name('main-menu.reset');

        // Profile (stub — full profile management comes later)
        Route::get('/profile', fn () => view('admin.profile'))
            ->name('profile.edit');

        // Security (Task 3.4) — two-factor authentication management
        Route::get('/security', [SecurityController::class, 'index'])
            ->name('security.index');
        Route::post('/security/two-factor/enable', [SecurityController::class, 'enable'])
            ->name('security.2fa.enable');
        Route::post('/security/two-factor/confirm', [SecurityController::class, 'confirm'])
            ->name('security.2fa.confirm');
        Route::post('/security/two-factor/disable', [SecurityController::class, 'disable'])
            ->name('security.2fa.disable');
        Route::post('/security/recovery-codes', [SecurityController::class, 'regenerateRecoveryCodes'])
            ->name('security.recovery-codes.regenerate');

        // Media uploads (validated, allowlisted target + collection)
        Route::post('/media', [MediaController::class, 'store'])
            ->name('media.store')
            ->middleware('throttle:30,1');
        Route::delete('/media/{media}', [MediaController::class, 'destroy'])
            ->name('media.destroy');

        // Media library — reusable images picked by URL from any editor.
        Route::get('/media-library', [MediaLibraryController::class, 'index'])
            ->name('media-library.index');
        Route::post('/media-library', [MediaLibraryController::class, 'store'])
            ->name('media-library.store')
            ->middleware('throttle:30,1');
        Route::get('/media-library/picker', [MediaLibraryController::class, 'picker'])
            ->name('media-library.picker')
            ->middleware('throttle:120,1');
        Route::post('/media-library/attach', [MediaLibraryController::class, 'attach'])
            ->name('media-library.attach')
            ->middleware('throttle:30,1');
        Route::patch('/media-library/{mediaAsset}', [MediaLibraryController::class, 'update'])
            ->name('media-library.update');
        Route::delete('/media-library/{mediaAsset}', [MediaLibraryController::class, 'destroy'])
            ->name('media-library.destroy');

        // Pages
        Route::resource('pages', PageController::class)
            ->names('pages');

        // Block preview (rendered server-side with the shared block views)
        Route::post('/pages/preview', [PageController::class, 'preview'])
            ->name('pages.preview');

        // Services
        Route::resource('services', ServiceController::class)
            ->names('services');

        // Service block preview (detail-prose variant, same views as public)
        Route::post('/services/preview', [ServiceController::class, 'preview'])
            ->name('services.preview');

        // Team Members
        Route::resource('team-members', TeamMemberController::class)
            ->names('team-members');

        // Case Studies
        Route::resource('case-studies', CaseStudyController::class)
            ->names('case-studies');

        // Blog Posts
        Route::resource('blog-posts', BlogPostController::class)
            ->names('blog-posts');

        // Blog block preview (detail-prose variant, same views as public)
        Route::post('/blog-posts/preview', [BlogPostController::class, 'preview'])
            ->name('blog-posts.preview');

        // Contact Submissions
        Route::resource('contact-submissions', ContactSubmissionController::class)
            ->names('contact-submissions')
            ->only(['index', 'show', 'edit', 'create', 'store', 'destroy', 'update']);
    });

// Logout (authenticated users only)
Route::post('/admin/logout', [AuthController::class, 'logout'])
    ->name('admin.logout')
    ->middleware('auth');

// Guest routes for login
Route::prefix('admin')
    ->name('admin.')
    ->middleware('guest')
    ->group(function () {
        Route::get('/login', [AuthController::class, 'login'])
            ->name('login');

        Route::post('/login', [AuthController::class, 'authenticate'])
            ->name('login.attempt');
        // The `login` limiter is enforced inside AuthController through
        // LoginThrottle, not as route middleware: ThrottleRequests charges every
        // request before the controller runs, so a correct password would spend
        // quota and five requests a minute could lock the real admin out.

        // Two-factor challenge (user is logged out until the code verifies).
        // Throttled per pending account, not per address: see the `two-factor`
        // limiter in AppServiceProvider.
        Route::get('/two-factor-challenge', [AuthController::class, 'showChallenge'])
            ->name('two-factor.challenge');
        Route::post('/two-factor-challenge', [AuthController::class, 'verifyChallenge'])
            ->name('two-factor.verify')
            ->middleware('throttle:two-factor');
    });
