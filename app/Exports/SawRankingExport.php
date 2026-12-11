<?php

namespace App\Exports;

use App\Filament\Resources\ApplicantResource;
use App\Models\Criterion;
use Maatwebsite\Excel\Concerns\Export;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class SawRankingExport implements Export, WithMultipleSheets
{
    /**
     * @param  array<string, mixed>  $sawResult  Hasil perhitungan dari SawService::calculate()
     */
    public function __construct(
        private readonly array $sawResult,
    ) {}

    /**
     * Membagi hasil perhitungan SAW ke dalam 4 sheet terpisah agar mudah diperiksa manual di Excel.
     *
     * @return array<int, ArraySheetExport>
     */
    public function sheets(): array
    {
        $criteria = $this->sawResult['criteria'] ?? collect();
        $decisionMatrix = $this->sawResult['decision_matrix'] ?? [];
        $normalizedMatrix = $this->sawResult['normalized_matrix'] ?? [];
        $extrema = $this->sawResult['extrema'] ?? [];
        $rankings = $this->sawResult['rankings'] ?? [];
        $statusOptions = ApplicantResource::statusOptions();

        // Sheet 1: Skor Akhir & Peringkat (NIK disamarkan, tanpa berkas KTP/KK)
        $rankingRows = [];
        foreach ($rankings as $entry) {
            $applicant = $entry['applicant'];
            $nik = (string) $applicant->nik;
            $maskedNik = strlen($nik) >= 4
                ? str_repeat('*', max(strlen($nik) - 4, 8)) . substr($nik, -4)
                : '****';

            $rankingRows[] = [
                $entry['rank'],
                $entry['within_quota'] ? 'Dalam Kuota' : 'Di Luar Kuota (Cadangan)',
                $applicant->registration_code,
                $applicant->full_name,
                $maskedNik,
                $applicant->program?->name ?? '-',
                number_format((float) $entry['saw_score'], 6, '.', ''),
                $statusOptions[$applicant->status] ?? $applicant->status,
                $applicant->admin_notes ?? '-',
            ];
        }

        // Sheet 2: Matriks Keputusan (X)
        $matrixHeadings = ['Kode Pendaftaran', 'Nama Lengkap'];
        foreach ($criteria as $criterion) {
            /** @var Criterion $criterion */
            $matrixHeadings[] = "{$criterion->code} - {$criterion->name} ({$criterion->type})";
        }

        $decisionRows = [];
        $normalizedRows = [];

        foreach ($rankings as $entry) {
            $applicant = $entry['applicant'];
            $decisionRow = [$applicant->registration_code, $applicant->full_name];
            $normalizedRow = [$applicant->registration_code, $applicant->full_name];

            foreach ($criteria as $criterion) {
                $decisionRow[] = $decisionMatrix[$applicant->id][$criterion->id] ?? 0;
                $normalizedRow[] = number_format((float) ($normalizedMatrix[$applicant->id][$criterion->id] ?? 0), 6, '.', '');
            }

            $decisionRows[] = $decisionRow;
            $normalizedRows[] = $normalizedRow;
        }

        // Sheet 4: Bobot & Kriteria
        $criteriaRows = [];
        foreach ($criteria as $criterion) {
            $criteriaRows[] = [
                $criterion->code,
                $criterion->name,
                strtoupper($criterion->type),
                $criterion->input_source === 'auto' ? 'Otomatis' : 'Manual HR',
                (float) $criterion->weight,
                round(((float) $criterion->weight) / 100, 4),
                $extrema[$criterion->id]['min'] ?? '-',
                $extrema[$criterion->id]['max'] ?? '-',
            ];
        }

        return [
            new ArraySheetExport(
                'Skor Akhir & Peringkat',
                ['Peringkat', 'Status Kuota', 'Kode Pendaftaran', 'Nama Lengkap', 'NIK (Disamarkan)', 'Program', 'Skor Akhir (V)', 'Status Keputusan', 'Catatan Admin/HR'],
                $rankingRows,
            ),
            new ArraySheetExport(
                'Matriks Keputusan (X)',
                $matrixHeadings,
                $decisionRows,
            ),
            new ArraySheetExport(
                'Matriks Normalisasi (R)',
                $matrixHeadings,
                $normalizedRows,
            ),
            new ArraySheetExport(
                'Bobot & Kriteria',
                ['Kode', 'Nama Kriteria', 'Tipe', 'Sumber', 'Bobot (%)', 'Bobot Desimal', 'Min Aktual', 'Max Aktual'],
                $criteriaRows,
            ),
        ];
    }
}
