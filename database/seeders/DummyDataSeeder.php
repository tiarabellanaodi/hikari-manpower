<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DummyDataSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seeder gabungan data DUMMY untuk pengujian lokal / UAT.
     * PERINGATAN: JANGAN jalankan seeder ini di server produksi!
     *
     * Cara menjalankan di lokal:
     * php artisan db:seed --class=DummyDataSeeder
     */
    public function run(): void
    {
        $this->call([
            BatchSeeder::class,
            FaqSeeder::class,
            TestimonialSeeder::class,
            StaffMemberSeeder::class,
            DummyApplicantSeeder::class,
            DummySawSeeder::class,
        ]);
    }
}
