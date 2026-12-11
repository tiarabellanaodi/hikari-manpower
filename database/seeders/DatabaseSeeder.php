<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Menjalankan seluruh seeder awal aplikasi.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            ProgramSeeder::class,
            BatchSeeder::class,
            CriterionSeeder::class,
            FaqSeeder::class,
            TestimonialSeeder::class,
            StaffMemberSeeder::class,
            SiteSettingSeeder::class,
        ]);
    }
}
