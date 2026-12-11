<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use App\Models\Program;
use App\Models\SiteSetting;
use App\Services\ApplicantFilterService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StatusCheckController extends Controller
{
    /**
     * Menampilkan halaman cek status pendaftaran.
     */
    public function index(): View
    {
        return view('public.status-check', [
            ...$this->sharedData(),
            'result' => null,
            'notFound' => false,
        ]);
    }

    /**
     * Memeriksa status pendaftaran berdasarkan kode pendaftaran dan tanggal lahir.
     * Pesan kesalahan tidak memberitahu field mana yang salah.
     */
    public function check(Request $request, ApplicantFilterService $filterService): View
    {
        $validated = $request->validate([
            'registration_code' => ['required', 'string', 'max:30'],
            'birth_date' => ['required', 'date'],
        ], [
            'registration_code.required' => 'Kode pendaftaran wajib diisi.',
            'birth_date.required' => 'Tanggal lahir wajib diisi.',
            'birth_date.date' => 'Format tanggal lahir tidak valid.',
        ]);

        $code = strtoupper(trim($validated['registration_code']));

        $applicant = Applicant::with(['program', 'batch'])
            ->where('registration_code', $code)
            ->whereDate('birth_date', $validated['birth_date'])
            ->first();

        if (! $applicant) {
            return view('public.status-check', [
                ...$this->sharedData(),
                'result' => null,
                'notFound' => true,
            ]);
        }

        $ageAtRegistration = Carbon::parse($applicant->birth_date)
            ->diffInYears($applicant->created_at ?? now());

        return view('public.status-check', [
            ...$this->sharedData(),
            'result' => [
                'registration_code' => $applicant->registration_code,
                'masked_name' => $filterService->maskName($applicant->full_name),
                'program_name' => $applicant->program?->name ?? '-',
                'batch_name' => $applicant->batch?->name ?? '-',
                'status' => $applicant->status,
                'is_over_30' => $ageAtRegistration > 30,
                'registered_at' => $applicant->created_at?->translatedFormat('d M Y, H:i'),
            ],
            'notFound' => false,
        ]);
    }

    /**
     * Data bersama untuk halaman cek status.
     *
     * @return array<string, mixed>
     */
    private function sharedData(): array
    {
        $settings = SiteSetting::query()->pluck('value', 'key');
        $whatsappDigits = preg_replace('/\D+/', '', (string) ($settings['whatsapp_number'] ?? ''));

        $jobMatchingProgram = Program::where('is_active', true)
            ->where('is_registrable', false)
            ->orderBy('sort_order')
            ->first();

        return [
            'settings' => $settings,
            'whatsappUrl' => $whatsappDigits !== '' ? 'https://wa.me/' . $whatsappDigits : null,
            'jobMatchingProgram' => $jobMatchingProgram,
        ];
    }
}
