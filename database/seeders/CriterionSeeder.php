<?php

namespace Database\Seeders;

use App\Models\Criterion;
use Illuminate\Database\Seeder;

class CriterionSeeder extends Seeder
{
    /**
     * CONTOH, MENUNGGU KONFIRMASI HR.
     * 5 kriteria SAW aktif dengan total bobot tepat 100%:
     * - C1 Pendidikan (benefit, 10%, auto, skala 1-5)
     * - C2 Psikotes (benefit, 15%, manual, skala 0-100)
     * - C3 Wawancara (benefit, 15%, manual, skala 0-100)
     * - C4 Usia (cost, 25%, auto, skala 18-30)
     * - C5 MCU (benefit, 35%, manual, skala 1-5; Tidak layak menggugurkan)
     */
    public function run(): void
    {
        // CONTOH, MENUNGGU KONFIRMASI HR
        $criteria = [
            [
                'code' => 'C1',
                'name' => 'Pendidikan',
                'type' => 'benefit',
                'input_source' => 'auto',
                'weight' => 10.00,
                'min_score' => 1,
                'max_score' => 5,
                'scale_description' => 'CONTOH, MENUNGGU KONFIRMASI HR: Paket C=2, SMA=3, SMK=4, D3=4, S1=5 (dihitung otomatis dari data pendaftar)',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'code' => 'C2',
                'name' => 'Psikotes',
                'type' => 'benefit',
                'input_source' => 'manual',
                'weight' => 15.00,
                'min_score' => 0,
                'max_score' => 100,
                'scale_description' => 'CONTOH, MENUNGGU KONFIRMASI HR: Nilai hasil psikotes skala 0 sampai 100',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'code' => 'C3',
                'name' => 'Wawancara',
                'type' => 'benefit',
                'input_source' => 'manual',
                'weight' => 15.00,
                'min_score' => 0,
                'max_score' => 100,
                'scale_description' => 'CONTOH, MENUNGGU KONFIRMASI HR: Nilai hasil wawancara HR skala 0 sampai 100',
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'code' => 'C4',
                'name' => 'Usia',
                'type' => 'cost',
                'input_source' => 'auto',
                'weight' => 25.00,
                'min_score' => 18,
                'max_score' => 30,
                'scale_description' => 'CONTOH, MENUNGGU KONFIRMASI HR: Usia dalam tahun saat tanggal pendaftaran (18-30), bertipe cost (semakin muda semakin baik)',
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'code' => 'C5',
                'name' => 'MCU',
                'type' => 'benefit',
                'input_source' => 'manual',
                'weight' => 35.00,
                'min_score' => 1,
                'max_score' => 5,
                'scale_description' => 'CONTOH, MENUNGGU KONFIRMASI HR: 5=Layak tanpa catatan, 4=Catatan ringan, 3=Layak dengan catatan. Hasil Tidak layak otomatis menggugurkan pendaftar.',
                'is_active' => true,
                'sort_order' => 5,
            ],
        ];

        $activeCodes = array_column($criteria, 'code');

        foreach ($criteria as $item) {
            Criterion::updateOrCreate(
                ['code' => $item['code']],
                $item,
            );
        }

        // Hapus kriteria lama di luar C1-C5 jika belum memiliki nilai, atau nonaktifkan jika sudah pernah dipakai
        Criterion::whereNotIn('code', $activeCodes)->get()->each(function (Criterion $oldCriterion): void {
            if ($oldCriterion->scores()->exists()) {
                $oldCriterion->update(['is_active' => false]);
            } else {
                $oldCriterion->delete();
            }
        });
    }
}
