<?php

use App\Http\Controllers\Admin\ApplicantDocumentController;
use App\Http\Controllers\PublicPageController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\StatusCheckController;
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

// Pendaftaran peserta multi-langkah & filter tahap 1
Route::get('/daftar', [RegistrationController::class, 'create'])->name('register.index');
Route::post('/daftar', [RegistrationController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('register.store');
Route::get('/daftar/hasil', [RegistrationController::class, 'result'])->name('register.result');

// Cek status pendaftaran
Route::get('/cek-status', [StatusCheckController::class, 'index'])->name('status.index');
Route::post('/cek-status', [StatusCheckController::class, 'check'])
    ->middleware('throttle:10,1')
    ->name('status.check');

// Panduan desain (Style Guide — hanya aktif di lingkungan local, tidak diekspos di produksi)
if (app()->isLocal()) {
    Route::view('/style-guide', 'style-guide')->name('style-guide');
}

// Akses berkas privat pendaftar (khusus Admin & HR login)
Route::middleware('auth')
    ->prefix('admin/documents')
    ->name('admin.documents.')
    ->group(function () {
        Route::get('/{document}/preview', [ApplicantDocumentController::class, 'show'])->name('preview');
        Route::get('/{document}/download', [ApplicantDocumentController::class, 'download'])->name('download');
    });
