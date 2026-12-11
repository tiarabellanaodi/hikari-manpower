<?php

use App\Http\Controllers\Admin\ApplicantDocumentController;
use App\Http\Controllers\PublicPageController;
use Illuminate\Support\Facades\Route;

// Halaman publik informasi LPK
Route::get('/', [PublicPageController::class, 'home'])->name('home');
Route::get('/profil', [PublicPageController::class, 'profile'])->name('profile');
Route::get('/alumni', [PublicPageController::class, 'alumni'])->name('alumni');
Route::get('/program', [PublicPageController::class, 'programs'])->name('programs.index');
Route::get('/program/{program:slug}', [PublicPageController::class, 'programDetail'])->name('programs.show');
Route::get('/syarat', [PublicPageController::class, 'requirements'])->name('requirements');
Route::get('/alur', [PublicPageController::class, 'flow'])->name('flow');
Route::get('/biaya', [PublicPageController::class, 'cost'])->name('cost');
Route::get('/faq', [PublicPageController::class, 'faq'])->name('faq');
Route::get('/kontak', [PublicPageController::class, 'contact'])->name('contact');
Route::get('/daftar', [PublicPageController::class, 'registerPlaceholder'])->name('register.placeholder');

// Panduan desain (Style Guide)
Route::view('/style-guide', 'style-guide')->name('style-guide');

// Akses berkas privat pendaftar (khusus Admin & HR login)
Route::middleware('auth')
    ->prefix('admin/documents')
    ->name('admin.documents.')
    ->group(function () {
        Route::get('/{document}/preview', [ApplicantDocumentController::class, 'show'])->name('preview');
        Route::get('/{document}/download', [ApplicantDocumentController::class, 'download'])->name('download');
    });
