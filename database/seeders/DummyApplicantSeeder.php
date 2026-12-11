<?php

namespace Database\Seeders;

use App\Models\Applicant;
use App\Models\Batch;
use App\Models\Program;
use Illuminate\Database\Seeder;

class DummyApplicantSeeder extends Seeder
{
    /**
     * Membuat 2 data pendaftar DUMMY untuk pengujian manual halaman /cek-status dan /admin/applicants.
     * Jalankan dengan: php artisan db:seed --class=DummyApplicantSeeder
     */
    public function run(): void
    {
        $batch = Batch::where('status', 'open')->latest('id')->first();
        $magang = Program::where('is_registrable', true)->orderBy('sort_order')->first();

        if (! $batch || ! $magang) {
            $this->command?->warn('Seeder dilewati: pastikan minimal ada 1 angkatan berstatus open dan 1 program aktif.');

            return;
        }

        // 1. Pendaftar DUMMY lolos filter tahap 1
        Applicant::updateOrCreate(
            ['registration_code' => 'HMP-2026-9001'],
            [
                'batch_id' => $batch->id,
                'program_id' => $magang->id,
                'full_name' => 'Rizky Pratama (DUMMY)',
                'nik' => '3214011505020001',
                'gender' => 'male',
                'birth_place' => 'Purwakarta',
                'birth_date' => '2002-05-15',
                'whatsapp_number' => '081200009001',
                'email' => 'rizky-dummy@hikari.test',
                'domicile' => 'Kabupaten Purwakarta',
                'address' => '[DUMMY] Jl. Contoh Pendaftar No. 1, Purwakarta',
                'education_level' => 'smk',
                'major' => 'Teknik Mesin',
                'school_name' => '[DUMMY] SMKN 1 Purwakarta',
                'graduation_year' => 2020,
                'has_incurable_infectious_disease' => false,
                'has_severe_disease' => false,
                'has_unhealed_fracture' => false,
                'has_color_blindness' => false,
                'health_notes' => null,
                'data_consent_at' => now(),
                'status' => 'passed_filter',
                'filter_reason' => null,
                'admin_notes' => '[DUMMY] Data contoh lolos penyaringan awal untuk pengujian cek status.',
            ],
        );

        // 2. Pendaftar DUMMY tidak memenuhi syarat (usia > 30 tahun)
        Applicant::updateOrCreate(
            ['registration_code' => 'HMP-2026-9002'],
            [
                'batch_id' => $batch->id,
                'program_id' => $magang->id,
                'full_name' => 'Dewi Lestari (DUMMY)',
                'nik' => '3214011003920002',
                'gender' => 'female',
                'birth_place' => 'Purwakarta',
                'birth_date' => '1992-03-10',
                'whatsapp_number' => '081200009002',
                'email' => 'dewi-dummy@hikari.test',
                'domicile' => 'Kabupaten Purwakarta',
                'address' => '[DUMMY] Jl. Contoh Pendaftar No. 2, Purwakarta',
                'education_level' => 'sma',
                'major' => 'IPS',
                'school_name' => '[DUMMY] SMAN 1 Purwakarta',
                'graduation_year' => 2010,
                'has_incurable_infectious_disease' => false,
                'has_severe_disease' => false,
                'has_unhealed_fracture' => false,
                'has_color_blindness' => false,
                'health_notes' => null,
                'data_consent_at' => now(),
                'status' => 'ineligible',
                'filter_reason' => 'Usia (34 tahun) melebihi batas maksimal 30 tahun.',
                'admin_notes' => '[DUMMY] Data contoh usia > 30 tahun untuk pengujian cek status.',
            ],
        );
    }
}
