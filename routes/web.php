<?php

use App\Http\Controllers\LandingController;
use App\Http\Controllers\Admin\FormDocumentController;
use App\Http\Controllers\Admin\PhoneExtensionController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// Sisi Landing / Publik
Route::get('/', [LandingController::class, 'index'])->name('landing.index');
Route::get('/profil', [LandingController::class, 'profile'])->name('landing.profile');
Route::get('/panduan', [LandingController::class, 'panduan'])->name('landing.panduan');
Route::get('/berita', [LandingController::class, 'news'])->name('landing.news');
Route::get('/berita/{slug}', [LandingController::class, 'show'])->name('landing.news.show');
Route::get('/galeri', [LandingController::class, 'gallery'])->name('landing.gallery');
Route::get('/kontak', [LandingController::class, 'contact'])->name('landing.contact');
Route::get('/portal/pdf/{id}', [LandingController::class, 'viewPdf'])->name('landing.view-pdf');
Route::get('/panduan/pdf/{id}', [LandingController::class, 'viewInternalPdf'])->name('landing.view-internal-pdf');

// Segala Jenis Form (Landing / User)
Route::get('/forms', [LandingController::class, 'forms'])->name('landing.forms');
Route::get('/forms/{id}/download', [LandingController::class, 'downloadForm'])->name('landing.forms.download');

// Daftar Telepon / Extension (Landing / Publik)
Route::get('/telepon', [LandingController::class, 'telepon'])->name('landing.telepon');

// Auth
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Sisi Admin
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // User Profile
    Route::get('/profile', [\App\Http\Controllers\Admin\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [\App\Http\Controllers\Admin\ProfileController::class, 'update'])->name('profile.update');

    Route::resource('news', \App\Http\Controllers\Admin\NewsController::class);

    // Profile
    Route::get('/company-profiles', [\App\Http\Controllers\Admin\CompanyProfilesController::class, 'edit'])->name('company-profiles.edit');
    Route::put('/company-profiles', [\App\Http\Controllers\Admin\CompanyProfilesController::class, 'update'])->name('company-profiles.update');

    // Internal Informations / Panduan & Memo
    Route::resource('internal-informations', \App\Http\Controllers\Admin\InternalInformationController::class);

    // Leaders
    Route::resource('company-leaders', \App\Http\Controllers\Admin\CompanyLeaderController::class)->only(['store', 'update', 'destroy']);

    // Media Gallery
    Route::resource('media-galleries', \App\Http\Controllers\Admin\MediaGalleryController::class);

    // Form Documents (Upload Form Pengajuan & Lainnya)
    Route::resource('form-documents', FormDocumentController::class);

    // Phone Extensions (Daftar Telepon MHJS)
    Route::get('phone-extensions/export', [PhoneExtensionController::class, 'export'])->name('phone-extensions.export');
    Route::get('phone-extensions/template', [PhoneExtensionController::class, 'downloadTemplate'])->name('phone-extensions.template');
    Route::post('phone-extensions/import', [PhoneExtensionController::class, 'import'])->name('phone-extensions.import');
    Route::resource('phone-extensions', PhoneExtensionController::class)->except(['show']);

    // Contact
    Route::get('/contact', [\App\Http\Controllers\Admin\CompanyContactsController::class, 'edit'])->name('contact.edit');
    Route::put('/contact', [\App\Http\Controllers\Admin\CompanyContactsController::class, 'update'])->name('contact.update');

    // Landing Page Settings
    Route::get('/landing-settings', [\App\Http\Controllers\Admin\LandingSettingController::class, 'edit'])->name('landing-settings.edit');
    Route::put('/landing-settings', [\App\Http\Controllers\Admin\LandingSettingController::class, 'update'])->name('landing-settings.update');

    // Carousels
    Route::resource('carousels', \App\Http\Controllers\Admin\CarouselController::class);

    // Featured Programs
    Route::resource('featured-programs', \App\Http\Controllers\Admin\FeaturedProgramController::class)->names('featured-programs');

    // Manajemen User
    Route::resource('users', \App\Http\Controllers\Admin\UserController::class);
    Route::post('users/{user}/reset-password', [\App\Http\Controllers\Admin\UserController::class, 'resetPassword'])->name('users.reset-password');
});