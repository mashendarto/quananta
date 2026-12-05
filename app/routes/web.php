<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BlogPostController;
use App\Http\Controllers\Admin\CaseStudyController;
use App\Http\Controllers\Admin\ContactSubmissionController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\TeamMemberController;
use App\Http\Controllers\PublicPageController as PublicFrontendController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [PublicFrontendController::class, 'home'])->name('home');
Route::get('/about', [PublicFrontendController::class, 'about'])->name('about');
Route::get('/services', [PublicFrontendController::class, 'services'])->name('services');
Route::get('/service/{service:slug}', [PublicFrontendController::class, 'showService'])->name('services.show');
Route::get('/team', [PublicFrontendController::class, 'team'])->name('team');
Route::get('/case-studies', [PublicFrontendController::class, 'caseStudies'])->name('case-studies');
Route::get('/case-studies/{caseStudy:slug}', [PublicFrontendController::class, 'showCaseStudy'])->name('case-studies.show');
Route::get('/blog', [PublicFrontendController::class, 'blog'])->name('blog');
Route::get('/blog/{post:slug}', [PublicFrontendController::class, 'showBlogPost'])->name('blog.show');
Route::get('/contact', [PublicFrontendController::class, 'contact'])->name('contact');
Route::post('/contact', [PublicFrontendController::class, 'storeContact'])->name('contact.store')->middleware('throttle:3,10');
Route::put('/contact/{contactSubmission}', [PublicFrontendController::class, 'updateContactSubmission'])->name('contact.update');

// Admin routes (authenticated and authorized)
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // Profile (stub — full profile management comes later)
        Route::get('/profile', fn () => view('admin.profile'))
            ->name('profile.edit');

        // Pages
        Route::resource('pages', PageController::class)
            ->names('pages');

        // Block preview (rendered server-side with the shared block views)
        Route::post('/pages/preview', [PageController::class, 'preview'])
            ->name('pages.preview');

        // Services
        Route::resource('services', ServiceController::class)
            ->names('services');

        // Team Members
        Route::resource('team-members', TeamMemberController::class)
            ->names('team-members');

        // Case Studies
        Route::resource('case-studies', CaseStudyController::class)
            ->names('case-studies');

        // Blog Posts
        Route::resource('blog-posts', BlogPostController::class)
            ->names('blog-posts');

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
            ->name('login')
            ->middleware('throttle:5,1');
    });

// Dynamic Page Route (catch-all — must stay last so it never shadows other routes)
Route::get('/{slug}', [PublicFrontendController::class, 'show'])
    ->name('pages.show');
