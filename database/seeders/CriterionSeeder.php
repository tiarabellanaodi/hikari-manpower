<?php

namespace Database\Seeders;

use App\Models\Criterion;
use Illuminate\Database\Seeder;

class CriterionSeeder extends Seeder
{
    /**
     * CONTOH, MENUNGGU KONFIRMASI HR.
     * Kriteria, tipe, bobot (total = 100%), dan skala nilai ini hanya data contoh awal
     * dan dapat diubah langsung dari panel admin.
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
                'weight' => 15.00,
                'min_score' => 1,
                'max_score' => 5,
                'scale_description' => 'CONTOH, MENUNGGU KONFIRMASI HR: 1=Paket C, 2=SMA, 3=SMK, 4=D3, 5=S1',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'code' => 'C2',
                'name' => 'Nilai Psikotes',
                'type' => 'benefit',
                'input_source' => 'manual',
                'weight' => 25.00,
                'min_score' => 0,
                'max_score' => 100,
                'scale_description' => 'CONTOH, MENUNGGU KONFIRMASI HR: Skala nilai 0 sampai 100 dari hasil psikotes',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'code' => 'C3',
                'name' => 'Nilai Wawancara',
                'type' => 'benefit',
                'input_source' => 'manual',
                'weight' => 25.00,
                'min_score' => 0,
                'max_score' => 100,
                'scale_description' => 'CONTOH, MENUNGGU KONFIRMASI HR: Skala nilai 0 sampai 100 dari hasil wawancara HR',
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'code' => 'C4',
                'name' => 'Kesiapan Biaya',
                'type' => 'benefit',
                'input_source' => 'manual',
                'weight' => 15.00,
                'min_score' => 1,
                'max_score' => 5,
                'scale_description' => 'CONTOH, MENUNGGU KONFIRMASI HR: 1=Belum siap, 3=Sebagian siap, 5=Siap penuh',
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'code' => 'C5',
                'name' => 'Domisili',
                'type' => 'benefit',
                'input_source' => 'auto',
                'weight' => 10.00,
                'min_score' => 1,
                'max_score' => 5,
                'scale_description' => 'CONTOH, MENUNGGU KONFIRMASI HR: 5=Purwakarta, 3=Jawa Barat lain, 1=Luar Jawa Barat',
                'is_active' => true,
                'sort_order' => 5,
            ],
            [
                'code' => 'C6',
                'name' => 'Usia',
                'type' => 'cost',
                'input_source' => 'auto',
                'weight' => 10.00,
                'min_score' => 18,
                'max_score' => 30,
                'scale_description' => 'CONTOH, MENUNGGU KONFIRMASI HR: Usia dalam tahun (18-30), bertipe cost (semakin muda semakin baik)',
                'is_active' => true,
                'sort_order' => 6,
            ],
        ];

        foreach ($criteria as $item) {
            Criterion::updateOrCreate(
                ['code' => $item['code']],
                $item,
            );
        }
    }
}
