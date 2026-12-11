<?php

use App\Http\Controllers\Admin\ApplicantDocumentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::view('/style-guide', 'style-guide')->name('style-guide');

Route::middleware('auth')
    ->prefix('admin/documents')
    ->name('admin.documents.')
    ->group(function () {
        Route::get('/{document}/preview', [ApplicantDocumentController::class, 'show'])->name('preview');
        Route::get('/{document}/download', [ApplicantDocumentController::class, 'download'])->name('download');
    });
