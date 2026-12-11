<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    /**
     * Membuat 5 FAQ dummy (biaya, syarat, alur, kesehatan, durasi).
     * DATA DUMMY: ganti dengan konten resmi LPK melalui panel admin.
     */
    public function run(): void
    {
        $faqs = [
            [
                'category' => 'Biaya',
                'question' => '[DUMMY] Bagaimana rincian dan skema pembayaran biaya pelatihan?',
                'answer' => '[DUMMY] Rincian resmi biaya pelatihan, asrama, dokumen, serta skema pembayaran akan diumumkan langsung oleh admin LPK pada halaman Informasi Biaya. Tidak ada pungutan tersembunyi di luar ketentuan resmi LPK.',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'category' => 'Syarat',
                'question' => '[DUMMY] Apa saja syarat usia dan pendidikan minimal untuk mendaftar?',
                'answer' => '[DUMMY] Pendaftar program Magang, Tokutei Ginou (TG), dan Engineering wajib berusia 18–30 tahun dengan pendidikan minimal setara SMA (SMA, SMK, Paket C, D3, atau S1). Jika usia di atas 30 tahun dan sudah memiliki sertifikasi bahasa serta bidang, silakan melihat informasi jalur Job Matching.',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'category' => 'Alur',
                'question' => '[DUMMY] Bagaimana alur seleksi peserta di LPK Hikari Man Power?',
                'answer' => '[DUMMY] Calon peserta mendaftar online dan mengunggah berkas, lalu sistem melakukan penyaringan awal otomatis (usia, pendidikan, dan pernyataan kesehatan). Peserta yang lolos mengikuti psikotes dan wawancara di LPK, kemudian diranking memakai metode SAW sesuai kuota angkatan.',
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'category' => 'Kesehatan',
                'question' => '[DUMMY] Kondisi kesehatan apa saja yang tidak memenuhi syarat pendaftaran?',
                'answer' => '[DUMMY] Pada penyaringan awal, calon peserta tidak memenuhi syarat jika memiliki riwayat penyakit menular tak tersembuhkan (HIV, TBC, hepatitis), penyakit berat (jantung, kanker), patah tulang yang tidak dapat disembuhkan, atau buta warna (parsial maupun total). MCU resmi tetap dilakukan LPK di luar sistem.',
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'category' => 'Durasi',
                'question' => '[DUMMY] Berapa lama masa pelatihan sebelum keberangkatan ke Jepang?',
                'answer' => '[DUMMY] Pelatihan dilaksanakan selama 6 bulan di asrama LPK Hikari Man Power, meliputi pembelajaran bahasa Jepang, budaya kerja, kedisiplinan, dan pembinaan fisik. Karena berstatus Sending Organization (SO), pelatihan dan pemberangkatan dilakukan satu pintu.',
                'is_active' => true,
                'sort_order' => 5,
            ],
        ];

        foreach ($faqs as $item) {
            Faq::updateOrCreate(
                ['question' => $item['question']],
                $item,
            );
        }
    }
}
