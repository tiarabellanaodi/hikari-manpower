<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use App\Models\Faq;
use App\Models\Program;
use App\Models\SiteSetting;
use App\Models\StaffMember;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicPageController extends Controller
{
    /**
     * Beranda publik LPK Hikari Man Power.
     */
    public function home(): View
    {
        return view('public.home', [
            ...$this->sharedData(),
            'programs' => Program::where('is_active', true)
                ->orderBy('sort_order')
                ->get(),
            'testimonials' => Testimonial::where('is_active', true)
                ->orderBy('sort_order')
                ->limit(3)
                ->get(),
            'faqs' => Faq::where('is_active', true)
                ->orderBy('sort_order')
                ->limit(5)
                ->get(),
        ]);
    }

    /**
     * Halaman Profil LPK dan daftar Tim Kami.
     */
    public function profile(): View
    {
        return view('public.profile', [
            ...$this->sharedData(),
            'staffMembers' => StaffMember::where('is_active', true)
                ->orderBy('sort_order')
                ->get(),
        ]);
    }

    /**
     * Halaman daftar alumni dan testimoni aktif dengan filter per program.
     */
    public function alumni(Request $request): View
    {
        $selectedProgram = trim((string) $request->query('program', ''));

        $programFilters = Testimonial::where('is_active', true)
            ->whereNotNull('program_name')
            ->where('program_name', '!=', '')
            ->distinct()
            ->orderBy('program_name')
            ->pluck('program_name');

        $testimonials = Testimonial::where('is_active', true)
            ->when($selectedProgram !== '', fn ($query) => $query->where('program_name', $selectedProgram))
            ->orderBy('sort_order')
            ->get();

        return view('public.alumni', [
            ...$this->sharedData(),
            'testimonials' => $testimonials,
            'programFilters' => $programFilters,
            'selectedProgram' => $selectedProgram,
        ]);
    }

    /**
     * Halaman daftar program pelatihan dan penyaluran.
     */
    public function programs(): View
    {
        return view('public.programs.index', [
            ...$this->sharedData(),
            'programs' => Program::where('is_active', true)
                ->orderBy('sort_order')
                ->get(),
        ]);
    }

    /**
     * Halaman detail program berdasarkan slug.
     */
    public function programDetail(Program $program): View
    {
        abort_unless($program->is_active, 404);

        $otherPrograms = Program::where('is_active', true)
            ->where('id', '!=', $program->id)
            ->orderBy('sort_order')
            ->get();

        return view('public.programs.show', [
            ...$this->sharedData(),
            'program' => $program,
            'otherPrograms' => $otherPrograms,
        ]);
    }

    /**
     * Halaman syarat pendaftaran dan penyaringan awal.
     */
    public function requirements(): View
    {
        return view('public.requirements', $this->sharedData());
    }

    /**
     * Halaman alur pendaftaran dan seleksi.
     */
    public function flow(): View
    {
        return view('public.flow', $this->sharedData());
    }

    /**
     * Halaman informasi biaya pelatihan dan pemberangkatan.
     */
    public function cost(): View
    {
        return view('public.cost', $this->sharedData());
    }

    /**
     * Halaman FAQ lengkap.
     */
    public function faq(): View
    {
        $faqs = Faq::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('public.faq', [
            ...$this->sharedData(),
            'faqs' => $faqs,
        ]);
    }

    /**
     * Halaman kontak, alamat, dan media sosial LPK.
     */
    public function contact(): View
    {
        return view('public.contact', $this->sharedData());
    }

    /**
     * Placeholder sementara untuk halaman form pendaftaran (/daftar).
     */
    public function registerPlaceholder(): View
    {
        return view('public.register-placeholder', $this->sharedData());
    }

    /**
     * Data bersama yang diambil dari database untuk seluruh halaman publik.
     *
     * @return array<string, mixed>
     */
    private function sharedData(): array
    {
        $settings = SiteSetting::query()->pluck('value', 'key');
        $whatsappDigits = preg_replace('/\D+/', '', (string) ($settings['whatsapp_number'] ?? ''));

        $openBatch = Batch::where('status', 'open')
            ->orderBy('registration_close_at')
            ->first();

        $jobMatchingProgram = Program::where('is_active', true)
            ->where('is_registrable', false)
            ->orderBy('sort_order')
            ->first();

        return [
            'settings' => $settings,
            'openBatch' => $openBatch,
            'whatsappUrl' => $whatsappDigits !== '' ? 'https://wa.me/' . $whatsappDigits : null,
            'jobMatchingProgram' => $jobMatchingProgram,
        ];
    }
}
