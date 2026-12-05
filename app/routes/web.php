<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BlogPostController;
use App\Http\Controllers\Admin\CaseStudyController;
use App\Http\Controllers\Admin\ContactSubmissionController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\TeamMemberController;
use App\Http\Controllers\PageController as PublicPageController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', function () {
    return view('welcome');
});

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
            ->only(['index', 'show', 'destroy', 'update']);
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
Route::get('/{slug}', [PublicPageController::class, 'show'])
    ->name('pages.show');
