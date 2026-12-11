<?php

namespace App\Services;

use App\Models\Applicant;
use Carbon\Carbon;

class ApplicantFilterService
{
    /**
     * Menjalankan filter otomatis Tahap 1 di server:
     * - Usia 18–30 tahun (dihitung per tanggal pendaftaran)
     * - Pendidikan minimal setara SMA (smp_below ditolak)
     * - Pernyataan kesehatan awal (gugur jika salah satu dari 4 pertanyaan bernilai ya)
     *
     * @param  array<string, mixed>  $data
     * @return array{passed: bool, status: string, filter_reason: ?string, is_over_30: bool}
     */
    public function evaluate(array $data): array
    {
        $reasons = [];
        $isOver30 = false;

        $age = Carbon::parse($data['birth_date'])->age;

        if ($age < 18) {
            $reasons[] = "Usia ({$age} tahun) belum memenuhi batas minimal 18 tahun.";
        } elseif ($age > 30) {
            $reasons[] = "Usia ({$age} tahun) melebihi batas maksimal 30 tahun.";
            $isOver30 = true;
        }

        if (($data['education_level'] ?? '') === 'smp_below') {
            $reasons[] = 'Pendidikan terakhir belum memenuhi syarat minimal setara SMA/SMK.';
        }

        $hasHealthIssue = (bool) ($data['has_incurable_infectious_disease'] ?? false)
            || (bool) ($data['has_severe_disease'] ?? false)
            || (bool) ($data['has_unhealed_fracture'] ?? false)
            || (bool) ($data['has_color_blindness'] ?? false);

        if ($hasHealthIssue) {
            $reasons[] = 'Pernyataan kesehatan awal belum memenuhi persyaratan penyaringan awal program.';
        }

        $passed = count($reasons) === 0;

        return [
            'passed' => $passed,
            'status' => $passed ? 'passed_filter' : 'ineligible',
            'filter_reason' => $passed ? null : implode(' ', $reasons),
            'is_over_30' => $isOver30,
        ];
    }

    /**
     * Membuat kode pendaftaran unik berformat HMP-TAHUN-URUTAN (mis. HMP-2026-0001).
     * Harus dipanggil di dalam database transaction.
     */
    public function generateRegistrationCode(): string
    {
        $year = now()->format('Y');
        $prefix = "HMP-{$year}-";

        $lastCode = Applicant::where('registration_code', 'like', $prefix . '%')
            ->lockForUpdate()
            ->orderByDesc('registration_code')
            ->value('registration_code');

        $nextNumber = 1;

        if ($lastCode) {
            $lastSequence = (int) substr($lastCode, strlen($prefix));
            $nextNumber = $lastSequence + 1;
        }

        return $prefix . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Menyamarkan nama pendaftar untuk halaman cek status (mis. "Rizky Pratama" -> "Rizky P***").
     */
    public function maskName(string $fullName): string
    {
        $parts = preg_split('/\s+/', trim($fullName)) ?: [];

        if (count($parts) === 0) {
            return '***';
        }

        if (count($parts) === 1) {
            $first = $parts[0];

            return mb_substr($first, 0, 1) . '***';
        }

        $firstName = $parts[0];
        $secondInitial = mb_substr($parts[1], 0, 1);

        return "{$firstName} {$secondInitial}***";
    }
}
