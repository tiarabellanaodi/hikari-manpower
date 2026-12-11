<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ApplicantDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ApplicantDocumentController extends Controller
{
    /**
     * Menampilkan pratinjau berkas pendaftar dari storage privat (inline).
     */
    public function show(Request $request, ApplicantDocument $document): StreamedResponse
    {
        $this->authorizeAccess($request);

        abort_unless(Storage::disk('local')->exists($document->file_path), 404, 'Berkas tidak ditemukan.');

        return Storage::disk('local')->response($document->file_path, $document->original_name);
    }

    /**
     * Mengunduh berkas pendaftar dari storage privat.
     */
    public function download(Request $request, ApplicantDocument $document): StreamedResponse
    {
        $this->authorizeAccess($request);

        abort_unless(Storage::disk('local')->exists($document->file_path), 404, 'Berkas tidak ditemukan.');

        return Storage::disk('local')->download($document->file_path, $document->original_name);
    }

    /**
     * Memastikan hanya Admin atau HR yang sudah login yang dapat mengakses berkas privat.
     */
    private function authorizeAccess(Request $request): void
    {
        $user = $request->user();

        abort_unless($user && ($user->isAdmin() || $user->isHr()), 403, 'Anda tidak memiliki izin mengakses berkas ini.');
    }
}
