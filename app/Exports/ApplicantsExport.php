<?php

namespace App\Exports;

use App\Filament\Resources\ApplicantResource;
use App\Models\Applicant;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class ApplicantsExport implements FromCollection, ShouldAutoSize, WithHeadings, WithTitle
{
    public function __construct(
        private readonly ?int $batchId = null,
        private readonly ?int $programId = null,
        private readonly ?string $status = null,
    ) {}

    public function title(): string
    {
        return 'Daftar Pendaftar';
    }

    /**
     * @return array<int, string>
     */
    public function headings(): array
    {
        return [
            'Kode Pendaftaran',
            'Angkatan',
            'Program',
            'Nama Lengkap',
            'NIK (Disamarkan)',
            'Jenis Kelamin',
            'Tempat Lahir',
            'Tanggal Lahir',
            'WhatsApp',
            'Email',
            'Domisili',
            'Pendidikan',
            'Asal Sekolah',
            'Status',
            'Alasan Filter',
            'Catatan Admin/HR',
            'Skor SAW',
            'Peringkat SAW',
            'Tanggal Daftar',
        ];
    }

    /**
     * @return Collection<int, array<int, mixed>>
     */
    public function collection(): Collection
    {
        $statusOptions = ApplicantResource::statusOptions();

        return Applicant::with(['batch', 'program'])
            ->when($this->batchId, fn ($q) => $q->where('batch_id', $this->batchId))
            ->when($this->programId, fn ($q) => $q->where('program_id', $this->programId))
            ->when($this->status, fn ($q) => $q->where('status', $this->status))
            ->orderByDesc('created_at')
            ->get()
            ->map(function (Applicant $applicant) use ($statusOptions): array {
                // NIK disamarkan, hanya tampilkan 4 digit terakhir; berkas KTP/KK tidak disertakan
                $maskedNik = strlen((string) $applicant->nik) >= 4
                    ? str_repeat('*', max(strlen((string) $applicant->nik) - 4, 8)) . substr((string) $applicant->nik, -4)
                    : '****';

                return [
                    $applicant->registration_code,
                    $applicant->batch?->name ?? '-',
                    $applicant->program?->name ?? '-',
                    $applicant->full_name,
                    $maskedNik,
                    $applicant->gender === 'male' ? 'Laki-laki' : 'Perempuan',
                    $applicant->birth_place,
                    $applicant->birth_date?->format('Y-m-d') ?? '-',
                    $applicant->whatsapp_number,
                    $applicant->email ?? '-',
                    $applicant->domicile,
                    ApplicantResource::educationLabel($applicant->education_level),
                    $applicant->school_name,
                    $statusOptions[$applicant->status] ?? $applicant->status,
                    $applicant->filter_reason ?? '-',
                    $applicant->admin_notes ?? '-',
                    $applicant->saw_score !== null ? number_format((float) $applicant->saw_score, 6, '.', '') : '-',
                    $applicant->saw_rank ?? '-',
                    $applicant->created_at?->format('Y-m-d H:i') ?? '-',
                ];
            });
    }
}
