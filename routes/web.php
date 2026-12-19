<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ContactAdminController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EducationController;
use App\Http\Controllers\ExperienceController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProjectGalleryController;
use App\Http\Controllers\SkillController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortfolioController::class, 'home'])
    ->name('home');

Route::get('/home', [PortfolioController::class, 'home']);

Route::get('/about', [PortfolioController::class, 'about'])
    ->name('about');

Route::get('/projects', [PortfolioController::class, 'projects'])
    ->name('projects');

Route::get('/projects/{project:slug}', [PortfolioController::class, 'show'])
    ->name('projects.show');

Route::get('/contact', [ContactController::class, 'create'])
    ->name('contact');

Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:contact')
    ->name('contact.store');

// Redirect admin accounts straight to the admin dashboard after Breeze login.
Route::get('/dashboard', function () {
    if (auth()->user()->role === 'admin') {
        return redirect()->route('post.dashboard.index');
    }

    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/post/profile-saya', function () {
        return view('projects.profile-saya');
    })->name('post.profile-saya');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::prefix('post')->name('post.')->middleware('admin')->group(function () {
        Route::resource('dashboard', DashboardController::class)->only(['index']);
        Route::post('cache/clear', [DashboardController::class, 'clearCache'])
            ->name('cache.clear');

        Route::resource('projects', ProjectController::class)->except(['show']);
        Route::resource('categories', CategoryController::class)->except(['show']);
        Route::resource('experiences', ExperienceController::class)->except(['show']);
        Route::resource('educations', EducationController::class)->except(['show']);

        Route::post('projects/{project}/images', [ProjectGalleryController::class, 'store'])
            ->name('projects.images.store');
        Route::put('projects/{project}/images/{image}', [ProjectGalleryController::class, 'update'])
            ->name('projects.images.update');
        Route::delete('projects/{project}/images/{image}', [ProjectGalleryController::class, 'destroy'])
            ->name('projects.images.destroy');

        Route::resource('skills', SkillController::class)->only(['index', 'edit', 'update']);

        Route::get('contacts', [ContactAdminController::class, 'index'])
            ->name('contacts.index');
        Route::get('contacts/{contact}', [ContactAdminController::class, 'show'])
            ->name('contacts.show');
    });
});

require __DIR__.'/auth.php';
