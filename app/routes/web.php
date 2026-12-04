<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\ServiceController;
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

        // Pages
        Route::resource('pages', PageController::class)
            ->names('pages');

        // Services
        Route::resource('services', ServiceController::class)
            ->names('services');

        // Team Members
        Route::resource('team-members', \App\Http\Controllers\Admin\TeamMemberController::class)
            ->names('team-members');

        // Case Studies
        Route::resource('case-studies', \App\Http\Controllers\Admin\CaseStudyController::class)
            ->names('case-studies');

        // Blog Posts
        Route::resource('blog-posts', \App\Http\Controllers\Admin\BlogPostController::class)
            ->names('blog-posts');

        // Contact Submissions
        Route::resource('contact-submissions', \App\Http\Controllers\Admin\ContactSubmissionController::class)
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