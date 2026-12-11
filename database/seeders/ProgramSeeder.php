<?php

namespace Database\Seeders;

use App\Models\Program;
use Illuminate\Database\Seeder;

class ProgramSeeder extends Seeder
{
    /**
     * Membuat data awal 4 program LPK Hikari Man Power.
     * DATA DUMMY: deskripsi dan syarat di bawah adalah placeholder sementara,
     * silakan lengkapi dengan materi resmi LPK melalui panel admin.
     */
    public function run(): void
    {
        $programs = [
            [
                'name' => 'Magang (Ginou Jisshuu)',
                'slug' => 'magang',
                'short_description' => '[DUMMY] Program pemagangan resmi ke Jepang dengan pelatihan bahasa dan budaya 6 bulan di asrama.',
                'description' => '[DUMMY] Deskripsi lengkap program Magang ke Jepang melalui LPK Hikari Man Power (berstatus Sending Organization). Pelatihan dan pemberangkatan dilakukan satu pintu.',
                'requirements' => '[DUMMY] Usia 18-30 tahun, pendidikan minimal setara SMA/SMK, sehat jasmani dan rohani, tidak buta warna.',
                'duration' => '6 bulan pelatihan asrama',
                'is_registrable' => true,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Tokutei Ginou (TG)',
                'slug' => 'tokutei-ginou',
                'short_description' => '[DUMMY] Program pekerja berketerampilan khusus (Specified Skilled Worker) ke Jepang.',
                'description' => '[DUMMY] Deskripsi lengkap program Tokutei Ginou (TG) termasuk persiapan bahasa Jepang dan ujian keterampilan bidang kerja.',
                'requirements' => '[DUMMY] Usia 18-30 tahun, pendidikan minimal setara SMA/SMK, sehat jasmani dan rohani, siap mengikuti pelatihan persiapan ujian.',
                'duration' => '6 bulan pelatihan asrama',
                'is_registrable' => true,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Engineering',
                'slug' => 'engineering',
                'short_description' => '[DUMMY] Program penempatan tenaga teknik/engineer ke perusahaan di Jepang.',
                'description' => '[DUMMY] Deskripsi lengkap program Engineering bagi lulusan bidang teknik dengan pembekalan bahasa dan budaya kerja Jepang.',
                'requirements' => '[DUMMY] Usia 18-30 tahun, lulusan D3/S1 atau sesuai ketentuan bidang teknik, sehat jasmani dan rohani.',
                'duration' => '6 bulan pelatihan asrama',
                'is_registrable' => true,
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Job Matching',
                'slug' => 'job-matching',
                'short_description' => '[DUMMY] Layanan informasi penyaluran kerja bagi kandidat yang sudah memiliki sertifikasi bahasa dan bidang.',
                'description' => '[DUMMY] Halaman informasi Job Matching. Program ini khusus untuk kandidat yang telah memiliki sertifikat bahasa Jepang dan sertifikasi keterampilan bidang. Pendaftaran tidak melalui form daring; silakan hubungi LPK langsung via WhatsApp.',
                'requirements' => '[DUMMY] Sudah memiliki sertifikat bahasa Jepang (misal JLPT/JFT) dan sertifikat keterampilan bidang kerja terkait.',
                'duration' => 'Sesuai jadwal wawancara user',
                'is_registrable' => false, // Hanya halaman informasi, tanpa form pendaftaran
                'is_active' => true,
                'sort_order' => 4,
            ],
        ];

        foreach ($programs as $item) {
            Program::updateOrCreate(
                ['slug' => $item['slug']],
                $item,
            );
        }
    }
}
