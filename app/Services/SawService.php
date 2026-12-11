<?php

namespace App\Services;

use App\Models\Applicant;
use App\Models\Batch;
use App\Models\Criterion;
use App\Models\Score;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class SawService
{
    /**
     * Menghitung peringkat peserta pada satu angkatan menggunakan metode
     * Simple Additive Weighting (SAW).
     *
     * Hanya memproses pendaftar berstatus 'passed_filter' pada angkatan tersebut
     * yang seluruh nilai kriteria manual aktifnya sudah terisi.
     *
     * @return array<string, mixed>
     */
    public function calculate(Batch $batch, bool $persist = true): array
    {
        // 1. Ambil seluruh kriteria aktif beserta validasi total bobot harus tepat 100%
        $criteria = Criterion::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        if ($criteria->isEmpty()) {
            throw new InvalidArgumentException('Belum ada kriteria SAW yang aktif.');
        }

        $totalWeight = round((float) $criteria->sum('weight'), 2);

        if (abs($totalWeight - 100.0) >= 0.01) {
            throw new InvalidArgumentException(
                "Total bobot kriteria aktif saat ini {$totalWeight}%. Total bobot harus tepat 100% sebelum menghitung ranking SAW."
            );
        }

        $manualCriteria = $criteria->where('input_source', 'manual')->values();
        $autoCriteria = $criteria->where('input_source', 'auto')->values();

        // 2. Ambil seluruh pendaftar berstatus passed_filter pada angkatan ini
        $eligibleApplicants = Applicant::with(['program', 'scores'])
            ->where('batch_id', $batch->id)
            ->where('status', 'passed_filter')
            ->orderBy('created_at')
            ->orderBy('id')
            ->get();

        // Saring pendaftar yang nilai kriteria manual aktifnya sudah lengkap
        $completeApplicants = collect();
        $incompleteCount = 0;

        foreach ($eligibleApplicants as $applicant) {
            $scoresByCriterion = $applicant->scores->keyBy('criterion_id');
            $isComplete = $manualCriteria->every(
                fn (Criterion $criterion): bool => $scoresByCriterion->has($criterion->id)
            );

            if ($isComplete) {
                $completeApplicants->push($applicant);
            } else {
                $incompleteCount++;
            }
        }

        // Kasus tepi: belum ada pendaftar yang nilainya lengkap (kembalikan pesan, bukan error)
        if ($completeApplicants->isEmpty()) {
            return [
                'status' => 'empty',
                'message' => $eligibleApplicants->isEmpty()
                    ? 'Belum ada pendaftar berstatus Lolos Filter pada angkatan ini.'
                    : 'Belum ada pendaftar dengan nilai kriteria manual lengkap pada angkatan ini.',
                'batch' => $batch,
                'criteria' => $criteria,
                'decision_matrix' => [],
                'normalized_matrix' => [],
                'rankings' => [],
                'incomplete_count' => $incompleteCount,
            ];
        }

        // 3. Langkah (a): Bentuk Matriks Keputusan X (x_ij)
        // Nilai kriteria otomatis dihitung dari data pendaftar & config/saw.php
        // lalu disimpan ke tabel scores dengan scored_by = null.
        $decisionMatrix = [];
        $autoScoresToPersist = [];

        foreach ($completeApplicants as $applicant) {
            $scoresByCriterion = $applicant->scores->keyBy('criterion_id');
            $row = [];

            foreach ($criteria as $criterion) {
                if ($criterion->input_source === 'auto') {
                    $rawValue = $this->resolveAutoCriterionValue($applicant, $criterion);
                    $row[$criterion->id] = $rawValue;
                    $autoScoresToPersist[] = [
                        'applicant_id' => $applicant->id,
                        'criterion_id' => $criterion->id,
                        'value' => $rawValue,
                    ];
                } else {
                    $row[$criterion->id] = (float) $scoresByCriterion->get($criterion->id)->value;
                }
            }

            $decisionMatrix[$applicant->id] = $row;
        }

        // 4. Hitung nilai maksimum (benefit) dan minimum (cost) aktual per kriteria
        $extrema = [];
        foreach ($criteria as $criterion) {
            $columnValues = collect($decisionMatrix)->pluck($criterion->id);
            $extrema[$criterion->id] = [
                'max' => (float) $columnValues->max(),
                'min' => (float) $columnValues->min(),
            ];
        }

        // 5. Langkah (b): Normalisasi Matriks R (r_ij)
        // - Benefit: r_ij = x_ij / max(x_j)
        // - Cost:    r_ij = min(x_j) / x_ij
        // Kasus pembagi 0 ditangani aman dengan hasil 0.0.
        $normalizedMatrix = [];

        foreach ($completeApplicants as $applicant) {
            $normRow = [];

            foreach ($criteria as $criterion) {
                $x = $decisionMatrix[$applicant->id][$criterion->id];
                $max = $extrema[$criterion->id]['max'];
                $min = $extrema[$criterion->id]['min'];

                if ($criterion->type === 'benefit') {
                    $r = $max > 0.0 ? ($x / $max) : 0.0;
                } else {
                    $r = ($x > 0.0 && $min > 0.0) ? ($min / $x) : 0.0;
                }

                $normRow[$criterion->id] = round($r, 6);
            }

            $normalizedMatrix[$applicant->id] = $normRow;
        }

        // 6. Langkah (c): Hitung Skor Akhir Preferensi V_i = Σ ((bobot_j / 100) × r_ij)
        $rankedRows = [];

        foreach ($completeApplicants as $applicant) {
            $preferenceScore = 0.0;

            foreach ($criteria as $criterion) {
                $normalizedWeight = ((float) $criterion->weight) / 100.0;
                $preferenceScore += $normalizedWeight * $normalizedMatrix[$applicant->id][$criterion->id];
            }

            $rankedRows[] = [
                'applicant' => $applicant,
                'applicant_id' => $applicant->id,
                'saw_score' => round($preferenceScore, 6),
                'created_at_ts' => $applicant->created_at?->getTimestamp() ?? 0,
            ];
        }

        // 7. Langkah (d): Urutkan menurun berdasarkan saw_score;
        // jika skor sama (tie-break), pendaftar yang lebih dulu mendaftar berada di peringkat lebih tinggi.
        usort($rankedRows, function (array $a, array $b): int {
            $scoreComparison = $b['saw_score'] <=> $a['saw_score'];
            if ($scoreComparison !== 0) {
                return $scoreComparison;
            }

            $timeComparison = $a['created_at_ts'] <=> $b['created_at_ts'];
            if ($timeComparison !== 0) {
                return $timeComparison;
            }

            return $a['applicant_id'] <=> $b['applicant_id'];
        });

        // Tetapkan nomor peringkat dan penanda batas kuota angkatan
        $rankings = [];
        foreach ($rankedRows as $index => $row) {
            $rank = $index + 1;
            $rankings[] = [
                'rank' => $rank,
                'applicant' => $row['applicant'],
                'applicant_id' => $row['applicant_id'],
                'saw_score' => $row['saw_score'],
                'within_quota' => $rank <= $batch->quota,
            ];
        }

        // 8. Langkah (e): Simpan skor otomatis, saw_score (6 desimal), dan saw_rank dalam satu transaksi
        if ($persist) {
            DB::transaction(function () use ($batch, $autoScoresToPersist, $rankings): void {
                foreach ($autoScoresToPersist as $item) {
                    Score::updateOrCreate(
                        [
                            'applicant_id' => $item['applicant_id'],
                            'criterion_id' => $item['criterion_id'],
                        ],
                        [
                            'value' => $item['value'],
                            'scored_by' => null,
                        ],
                    );
                }

                $rankedApplicantIds = array_column($rankings, 'applicant_id');

                // Bersihkan skor/peringkat peserta lain di angkatan ini yang tidak masuk ranking
                Applicant::where('batch_id', $batch->id)
                    ->whereNotIn('id', $rankedApplicantIds)
                    ->update([
                        'saw_score' => null,
                        'saw_rank' => null,
                    ]);

                foreach ($rankings as $entry) {
                    Applicant::where('id', $entry['applicant_id'])->update([
                        'saw_score' => number_format($entry['saw_score'], 6, '.', ''),
                        'saw_rank' => $entry['rank'],
                    ]);
                }

                $batch->update([
                    'saw_calculated_at' => now(),
                    'saw_needs_recalculation' => false,
                ]);
            });
        }

        return [
            'status' => 'ok',
            'message' => 'Perhitungan ranking SAW berhasil diselesaikan untuk ' . count($rankings) . ' peserta.',
            'batch' => $batch->fresh(),
            'criteria' => $criteria,
            'decision_matrix' => $decisionMatrix,
            'normalized_matrix' => $normalizedMatrix,
            'extrema' => $extrema,
            'rankings' => $rankings,
            'incomplete_count' => $incompleteCount,
        ];
    }

    /**
     * Memuat ulang snapshot hasil ranking SAW yang sudah tersimpan di database
     * untuk satu angkatan (termasuk pendaftar yang statusnya sudah diputuskan menjadi
     * accepted atau rejected setelah ranking dihitung), beserta matriks keputusan dan normalisasinya.
     *
     * @return array<string, mixed>|null
     */
    public function getRankedSnapshot(Batch $batch): ?array
    {
        $rankedApplicants = Applicant::with(['program', 'scores'])
            ->where('batch_id', $batch->id)
            ->whereNotNull('saw_rank')
            ->orderBy('saw_rank')
            ->get();

        if ($rankedApplicants->isEmpty()) {
            return null;
        }

        $criteria = Criterion::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $decisionMatrix = [];
        foreach ($rankedApplicants as $applicant) {
            $scoresByCriterion = $applicant->scores->keyBy('criterion_id');
            $row = [];

            foreach ($criteria as $criterion) {
                $existing = $scoresByCriterion->get($criterion->id);
                if ($existing !== null) {
                    $row[$criterion->id] = (float) $existing->value;
                } elseif ($criterion->input_source === 'auto') {
                    $row[$criterion->id] = $this->resolveAutoCriterionValue($applicant, $criterion);
                } else {
                    $row[$criterion->id] = 0.0;
                }
            }

            $decisionMatrix[$applicant->id] = $row;
        }

        $extrema = [];
        foreach ($criteria as $criterion) {
            $columnValues = collect($decisionMatrix)->pluck($criterion->id);
            $extrema[$criterion->id] = [
                'max' => (float) $columnValues->max(),
                'min' => (float) $columnValues->min(),
            ];
        }

        $normalizedMatrix = [];
        foreach ($rankedApplicants as $applicant) {
            $normRow = [];

            foreach ($criteria as $criterion) {
                $x = $decisionMatrix[$applicant->id][$criterion->id];
                $max = $extrema[$criterion->id]['max'];
                $min = $extrema[$criterion->id]['min'];

                if ($criterion->type === 'benefit') {
                    $r = $max > 0.0 ? ($x / $max) : 0.0;
                } else {
                    $r = ($x > 0.0 && $min > 0.0) ? ($min / $x) : 0.0;
                }

                $normRow[$criterion->id] = round($r, 6);
            }

            $normalizedMatrix[$applicant->id] = $normRow;
        }

        $rankings = [];
        foreach ($rankedApplicants as $applicant) {
            $rank = (int) $applicant->saw_rank;
            $rankings[] = [
                'rank' => $rank,
                'applicant' => $applicant,
                'applicant_id' => $applicant->id,
                'saw_score' => (float) $applicant->saw_score,
                'within_quota' => $rank <= $batch->quota,
            ];
        }

        return [
            'status' => 'ok',
            'message' => 'Menampilkan hasil ranking terakhir yang tersimpan.',
            'batch' => $batch,
            'criteria' => $criteria,
            'decision_matrix' => $decisionMatrix,
            'normalized_matrix' => $normalizedMatrix,
            'extrema' => $extrema,
            'rankings' => $rankings,
            'incomplete_count' => 0,
        ];
    }

    /**
     * Menghitung nilai mentah untuk kriteria otomatis dari data pendaftar dan config/saw.php.
     */
    private function resolveAutoCriterionValue(Applicant $applicant, Criterion $criterion): float
    {
        $code = strtoupper($criterion->code);
        $nameLower = mb_strtolower($criterion->name);

        // Kriteria Pendidikan (C1): konversi berdasarkan config/saw.php
        if ($code === 'C1' || str_contains($nameLower, 'pendidikan')) {
            $educationMap = config('saw.education_scores', []);

            return (float) ($educationMap[$applicant->education_level] ?? 0);
        }

        // Kriteria Usia (C4): usia dalam tahun penuh saat tanggal pendaftaran (cost)
        if ($code === 'C4' || str_contains($nameLower, 'usia')) {
            $registeredAt = $applicant->created_at ?? now();

            return (float) (int) floor(Carbon::parse($applicant->birth_date)->diffInYears($registeredAt));
        }

        return 0.0;
    }
}
