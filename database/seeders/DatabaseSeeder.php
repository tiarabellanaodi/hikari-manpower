<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seeder data awal yang diperlukan untuk lingkungan produksi maupun lokal:
     * - Akun awal Admin & HR (WAJIB segera ganti email & password di produksi!)
     * - 4 program LPK (Magang, Tokutei Ginou, Engineering, Job Matching)
     * - 5 kriteria SAW awal (CONTOH, MENUNGGU KONFIRMASI HR)
     * - Kunci pengaturan situs awal (kontak, alamat, medsos, profil, biaya, gambar header)
     *
     * Catatan: Data DUMMY pengujian (angkatan, FAQ, testimoni, staf, pendaftar, dan uji SAW)
     * dipisahkan ke DummyDataSeeder agar TIDAK pernah terpasang secara tidak sengaja di produksi.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            ProgramSeeder::class,
            CriterionSeeder::class,
            SiteSettingSeeder::class,
        ]);
    }
}
