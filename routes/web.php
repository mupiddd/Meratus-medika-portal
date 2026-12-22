<?php

use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\SiteSettingController;
use App\Http\Controllers\Admin\StudyProgramController;
use App\Http\Controllers\Admin\TrainingController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicPortalController;
use Illuminate\Support\Facades\Route;

// Public Portal Routes
Route::get('/', [PublicPortalController::class, 'home'])->name('home');
Route::get('/profil', [PublicPortalController::class, 'profile'])->name('profile');

Route::get('/program-studi', [PublicPortalController::class, 'programs'])->name('programs.index');
Route::get('/program-studi/{slug}', [PublicPortalController::class, 'programShow'])->name('programs.show');

Route::get('/fasilitas', [PublicPortalController::class, 'facilities'])->name('facilities.index');
Route::get('/fasilitas/{slug}', [PublicPortalController::class, 'facilityShow'])->name('facilities.show');

// Modul Khusus Project No. 11: Jadwal Pelatihan & Sertifikasi
Route::get('/pelatihan', [PublicPortalController::class, 'trainings'])->name('trainings.index');
Route::get('/pelatihan/{slug}', [PublicPortalController::class, 'trainingShow'])->name('trainings.show');

// Berita & Pengumuman
Route::get('/berita', fn (\Illuminate\Http\Request $r) => app(PublicPortalController::class)->articles($r, 'berita'))->name('news.index');
Route::get('/pengumuman', fn (\Illuminate\Http\Request $r) => app(PublicPortalController::class)->articles($r, 'pengumuman'))->name('announcements.index');
Route::get('/artikel', [PublicPortalController::class, 'articles'])->name('articles.index');
Route::get('/artikel/{slug}', [PublicPortalController::class, 'articleShow'])->name('articles.show');

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Admin Panel (Admin & Editor)
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin,editor'])
    ->group(function (): void {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('trainings', TrainingController::class)->except(['show']);
        Route::resource('articles', ArticleController::class)->except(['show']);

        // Admin-only Modules (Editor receives 403 Forbidden)
        Route::middleware('role:admin')->group(function (): void {
            Route::resource('study-programs', StudyProgramController::class)->except(['show']);
            Route::resource('facilities', FacilityController::class)->except(['show']);
            Route::get('settings', [SiteSettingController::class, 'edit'])->name('settings.edit');
            Route::put('settings', [SiteSettingController::class, 'update'])->name('settings.update');
            Route::resource('users', UserController::class)->except(['show']);
        });
    });
