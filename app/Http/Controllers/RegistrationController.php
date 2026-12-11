<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreApplicantRequest;
use App\Models\Applicant;
use App\Models\ApplicantDocument;
use App\Models\Batch;
use App\Models\Program;
use App\Models\SiteSetting;
use App\Services\ApplicantFilterService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class RegistrationController extends Controller
{
    /**
     * Menampilkan form pendaftaran multi-langkah jika ada angkatan berstatus open.
     */
    public function create(Request $request): View
    {
        $settings = SiteSetting::query()->pluck('value', 'key');
        $whatsappDigits = preg_replace('/\D+/', '', (string) ($settings['whatsapp_number'] ?? ''));

        $openBatch = Batch::where('status', 'open')
            ->latest('id')
            ->first();

        $programs = Program::where('is_active', true)
            ->where('is_registrable', true)
            ->orderBy('sort_order')
            ->get();

        $preselectedSlug = (string) $request->query('program', '');
        $selectedProgramId = old('program_id')
            ?? $programs->firstWhere('slug', $preselectedSlug)?->id;

        return view('public.register', [
            'settings' => $settings,
            'openBatch' => $openBatch,
            'programs' => $programs,
            'selectedProgramId' => $selectedProgramId,
            'whatsappUrl' => $whatsappDigits !== '' ? 'https://wa.me/' . $whatsappDigits : null,
        ]);
    }

    /**
     * Menyimpan pendaftaran baru, menjalankan filter otomatis Tahap 1,
     * dan mengunggah seluruh berkas ke disk privat dalam satu transaksi database.
     */
    public function store(StoreApplicantRequest $request, ApplicantFilterService $filterService): RedirectResponse
    {
        $openBatch = Batch::where('status', 'open')
            ->latest('id')
            ->first();

        if (! $openBatch) {
            return redirect()
                ->route('register.index')
                ->with('error', 'Pendaftaran belum dibuka saat ini.');
        }

        $validated = $request->validated();
        $filter = $filterService->evaluate($validated);
        $storedPaths = [];

        try {
            $applicant = DB::transaction(function () use ($request, $validated, $openBatch, $filter, $filterService, &$storedPaths) {
                $registrationCode = $filterService->generateRegistrationCode();

                $applicant = Applicant::create([
                    'registration_code' => $registrationCode,
                    'batch_id' => $openBatch->id,
                    'program_id' => $validated['program_id'],
                    'full_name' => trim($validated['full_name']),
                    'nik' => trim($validated['nik']),
                    'gender' => $validated['gender'],
                    'birth_place' => trim($validated['birth_place']),
                    'birth_date' => $validated['birth_date'],
                    'whatsapp_number' => trim($validated['whatsapp_number']),
                    'email' => filled($validated['email'] ?? null) ? trim($validated['email']) : null,
                    'domicile' => trim($validated['domicile']),
                    'address' => trim($validated['address']),
                    'education_level' => $validated['education_level'],
                    'major' => filled($validated['major'] ?? null) ? trim($validated['major']) : null,
                    'school_name' => trim($validated['school_name']),
                    'graduation_year' => $validated['graduation_year'] ?? null,
                    'has_incurable_infectious_disease' => (bool) $validated['has_incurable_infectious_disease'],
                    'has_severe_disease' => (bool) $validated['has_severe_disease'],
                    'has_unhealed_fracture' => (bool) $validated['has_unhealed_fracture'],
                    'has_color_blindness' => (bool) $validated['has_color_blindness'],
                    'health_notes' => filled($validated['health_notes'] ?? null) ? trim($validated['health_notes']) : null,
                    'data_consent_at' => now(),
                    'status' => $filter['status'],
                    'filter_reason' => $filter['filter_reason'],
                ]);

                $documentTypes = ['cv', 'ktp', 'kk', 'diploma', 'transcript'];
                $directory = 'applicants/' . $openBatch->code;

                foreach ($documentTypes as $type) {
                    $file = $request->file($type);
                    $extension = $file->extension() ?: 'bin';
                    $randomFileName = Str::uuid()->toString() . '.' . $extension;
                    $storedPath = $file->storeAs($directory, $randomFileName, 'local');

                    if (! $storedPath) {
                        throw new \RuntimeException("Gagal menyimpan berkas {$type}.");
                    }

                    $storedPaths[] = $storedPath;

                    ApplicantDocument::create([
                        'applicant_id' => $applicant->id,
                        'document_type' => $type,
                        'file_path' => $storedPath,
                        'original_name' => $file->getClientOriginalName(),
                        'mime_type' => $file->getMimeType() ?? $file->getClientMimeType(),
                        'file_size' => $file->getSize(),
                    ]);
                }

                return $applicant;
            });
        } catch (Throwable $e) {
            // Hapus berkas yang telanjur terunggah jika transaksi database gagal
            foreach ($storedPaths as $path) {
                Storage::disk('local')->delete($path);
            }

            report($e);

            return back()
                ->withInput($request->except(['cv', 'ktp', 'kk', 'diploma', 'transcript']))
                ->with('error', 'Terjadi kendala saat menyimpan pendaftaran Anda. Silakan coba kembali beberapa saat lagi.');
        }

        $program = Program::find($applicant->program_id);

        return redirect()
            ->route('register.result')
            ->with('registration_result', [
                'registration_code' => $applicant->registration_code,
                'status' => $applicant->status,
                'is_over_30' => $filter['is_over_30'],
                'program_name' => $program?->name ?? '-',
                'batch_name' => $openBatch->name,
            ]);
    }

    /**
     * Menampilkan halaman hasil pendaftaran setelah submit berhasil.
     */
    public function result(): View|RedirectResponse
    {
        $result = session('registration_result');

        if (! is_array($result)) {
            return redirect()->route('register.index');
        }

        $settings = SiteSetting::query()->pluck('value', 'key');
        $whatsappDigits = preg_replace('/\D+/', '', (string) ($settings['whatsapp_number'] ?? ''));

        $jobMatchingProgram = Program::where('is_active', true)
            ->where('is_registrable', false)
            ->orderBy('sort_order')
            ->first();

        return view('public.register-result', [
            'result' => $result,
            'settings' => $settings,
            'whatsappUrl' => $whatsappDigits !== '' ? 'https://wa.me/' . $whatsappDigits : null,
            'jobMatchingProgram' => $jobMatchingProgram,
        ]);
    }
}
