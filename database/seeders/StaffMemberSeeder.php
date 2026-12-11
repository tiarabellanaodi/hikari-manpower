<?php

namespace Database\Seeders;

use App\Models\StaffMember;
use Illuminate\Database\Seeder;

class StaffMemberSeeder extends Seeder
{
    /**
     * Membuat 4 data staf LPK dummy (tanpa nama atau foto asli).
     * DATA DUMMY: ganti dengan nama, jabatan, dan foto resmi melalui panel admin.
     */
    public function run(): void
    {
        $staffMembers = [
            [
                'name' => '[DUMMY] Staf Pimpinan LPK',
                'position' => '[DUMMY] Direktur / Pimpinan LPK',
                'photo_path' => null,
                'bio' => '[DUMMY] Bertanggung jawab atas tata kelola lembaga, kemitraan Sending Organization (SO), dan penjaminan mutu pelatihan.',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => '[DUMMY] Staf HR & Seleksi',
                'position' => '[DUMMY] Koordinator HR & Seleksi Peserta',
                'photo_path' => null,
                'bio' => '[DUMMY] Menangani verifikasi berkas pendaftar, pelaksanaan psikotes, wawancara, dan seleksi calon peserta per angkatan.',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => '[DUMMY] Sensei Bahasa Jepang',
                'position' => '[DUMMY] Instruktur Bahasa & Budaya Jepang',
                'photo_path' => null,
                'bio' => '[DUMMY] Membimbing pelatihan bahasa Jepang intensif, tata krama kerja, dan persiapan ujian kemampuan bahasa di asrama.',
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'name' => '[DUMMY] Staf Administrasi & Pemberangkatan',
                'position' => '[DUMMY] Staf Dokumen & Pemberangkatan',
                'photo_path' => null,
                'bio' => '[DUMMY] Mendampingi pengurusan dokumen administrasi, paspor, visa, serta koordinasi keberangkatan peserta ke Jepang.',
                'is_active' => true,
                'sort_order' => 4,
            ],
        ];

        foreach ($staffMembers as $item) {
            StaffMember::updateOrCreate(
                ['name' => $item['name']],
                $item,
            );
        }
    }
}
