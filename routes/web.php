<?php

use App\Http\Controllers\Admin\AspirationController as AdminAspirationController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\ProgramController as AdminProgramController;
use App\Http\Controllers\Admin\SiteProfileController as AdminSiteProfileController;
use App\Http\Controllers\Admin\UmkmPartnerController as AdminUmkmPartnerController;
use App\Http\Controllers\CommunityController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/aspirasi', [HomeController::class, 'submitAspiration'])->name('aspirations.store');
Route::post('/aspirasi/{aspiration}/upvote', [HomeController::class, 'upvoteAspiration'])->name('aspirations.upvote');
Route::post('/mitra-umkm', [HomeController::class, 'registerPartner'])->name('partners.store');

Route::get('/berita', [NewsController::class, 'index'])->name('news.index');
Route::get('/berita/{post:slug}', [NewsController::class, 'show'])->name('news.show');

Route::get('/ruang-peka', [CommunityController::class, 'ruangPeka'])->name('ruang-peka');
Route::get('/direktori-umkm', [CommunityController::class, 'umkmDirectory'])->name('umkm.directory');

// Admin Authentication Routes
Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Protected Admin CRUD Routes
    Route::middleware('admin')->group(function (): void {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('posts', AdminPostController::class)->except(['show']);
        Route::resource('programs', AdminProgramController::class)->except(['show']);
        Route::resource('partners', AdminUmkmPartnerController::class)->except(['show']);
        Route::resource('events', AdminEventController::class)->except(['show']);

        Route::get('profiles', [AdminSiteProfileController::class, 'index'])->name('profiles.index');
        Route::get('profiles/{siteProfile}/edit', [AdminSiteProfileController::class, 'edit'])->name('profiles.edit');
        Route::put('profiles/{siteProfile}', [AdminSiteProfileController::class, 'update'])->name('profiles.update');

        Route::get('aspirations', [AdminAspirationController::class, 'index'])->name('aspirations.index');
        Route::get('aspirations/{aspiration}/edit', [AdminAspirationController::class, 'edit'])->name('aspirations.edit');
        Route::put('aspirations/{aspiration}', [AdminAspirationController::class, 'update'])->name('aspirations.update');
        Route::delete('aspirations/{aspiration}', [AdminAspirationController::class, 'destroy'])->name('aspirations.destroy');
    });
});
