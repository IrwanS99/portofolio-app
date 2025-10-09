<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\SocialLinkController;
use App\Http\Controllers\Admin\SkillController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\ProjectImageController;
use App\Http\Controllers\Admin\ExperienceController;
use App\Http\Controllers\Admin\EducationController;
use App\Http\Controllers\Admin\CertificationController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\ContactController;

// Public Portfolio Routes
Route::get('/', [PortfolioController::class, 'home'])->name('home');
Route::get('/skills', [PortfolioController::class, 'skills'])->name('skills');
Route::get('/projects', [PortfolioController::class, 'projects'])->name('projects');
Route::get('/experience', [PortfolioController::class, 'experience'])->name('experience');
Route::get('/education', [PortfolioController::class, 'education'])->name('education');
Route::get('/certifications', [PortfolioController::class, 'certifications'])->name('certifications');
Route::get('/testimonials', [PortfolioController::class, 'testimonials'])->name('testimonials');
Route::get('/contact', [PortfolioController::class, 'contact'])->name('contact');

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin Routes (protected by auth middleware)
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

    // User Management
    Route::resource('users', UserController::class);

    // Social Links Management
    Route::resource('social-links', SocialLinkController::class);

    // Skills Management
    Route::resource('skills', SkillController::class);

    // Projects Management
    Route::resource('projects', ProjectController::class);

    // Project Images Management
    Route::resource('project-images', ProjectImageController::class);

    // Experiences Management
    Route::resource('experiences', ExperienceController::class);

    // Education Management
    Route::resource('educations', EducationController::class);

    // Certifications Management
    Route::post('certifications/reorder', [CertificationController::class, 'reorder'])->name('certifications.reorder');
    Route::resource('certifications', CertificationController::class);

    // Testimonials Management
    Route::resource('testimonials', TestimonialController::class);

    // Contacts Management
    Route::resource('contacts', ContactController::class);
    Route::patch('contacts/{contact}/toggle-read', [ContactController::class, 'toggleRead'])->name('contacts.toggle-read');
});
