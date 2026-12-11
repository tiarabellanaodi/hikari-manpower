<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    /**
     * Membuat 3 testimoni alumni dummy.
     * DATA DUMMY: ganti dengan data dan foto alumni resmi melalui panel admin.
     */
    public function run(): void
    {
        $testimonials = [
            [
                'name' => '[DUMMY] Rizki Pratama',
                'program_name' => 'Magang (Ginou Jisshuu)',
                'batch_year' => '2023',
                'placement' => '[DUMMY] Prefektur Aichi — Manufaktur',
                'quote' => '[DUMMY] Pelatihan 6 bulan di asrama sangat membantu saya terbiasa dengan bahasa dan etos kerja Jepang. Proses dari belajar sampai berangkat jelas karena satu pintu.',
                'photo_path' => null,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => '[DUMMY] Siti Rahmawati',
                'program_name' => 'Tokutei Ginou (TG)',
                'batch_year' => '2024',
                'placement' => '[DUMMY] Prefektur Shizuoka — Pengolahan Makanan',
                'quote' => '[DUMMY] Pengajarnya sabar membimbing dari nol hingga lulus ujian bahasa dan keterampilan. Informasi biaya dan tahapan sejak awal juga transparan.',
                'photo_path' => null,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => '[DUMMY] Ahmad Fauzan',
                'program_name' => 'Engineering',
                'batch_year' => '2024',
                'placement' => '[DUMMY] Prefektur Osaka — Teknik Mesin',
                'quote' => '[DUMMY] Pembekalan wawancara user dan budaya kerja di LPK Hikari Man Power membuat saya lebih percaya diri saat menghadapi perusahaan di Jepang.',
                'photo_path' => null,
                'is_active' => true,
                'sort_order' => 3,
            ],
        ];

        foreach ($testimonials as $item) {
            Testimonial::updateOrCreate(
                ['name' => $item['name']],
                $item,
            );
        }
    }
}
