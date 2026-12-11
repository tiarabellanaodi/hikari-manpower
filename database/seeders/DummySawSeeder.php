<?php

namespace Database\Seeders;

use App\Models\Applicant;
use App\Models\Batch;
use App\Models\Criterion;
use App\Models\Program;
use App\Models\Score;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class DummySawSeeder extends Seeder
{
    /**
     * Membuat data uji SAW (seluruhnya berlabel DUMMY):
     * - 1 angkatan berstatus open (memakai yang sudah ada jika tersedia)
     * - 8 pendaftar passed_filter lengkap dengan nilai manual (Psikotes, Wawancara, MCU)
     * - 2 pendaftar ineligible (usia > 30 tahun & buta warna)
     * - 1 pendaftar passed_filter dengan nilai belum lengkap (tidak ikut diranking)
     * - 1 pendaftar berstatus rejected karena MCU "Tidak layak"
     *
     * Jalankan dengan: php artisan db:seed --class=DummySawSeeder
     */
    public function run(): void
    {
        $batch = Batch::where('status', 'open')->latest('id')->first();

        if (! $batch) {
            $batch = Batch::create([
                'name' => '[DUMMY] Angkatan 2026 Gelombang 1',
                'code' => 'ANG-2026-DUMMY',
                'quota' => 5,
                'registration_open_at' => now()->subDays(7)->toDateString(),
                'registration_close_at' => now()->addMonths(2)->toDateString(),
                'status' => 'open',
                'description' => '[DUMMY] Angkatan uji untuk pengujian perankingan SAW.',
            ]);
        }

        $programs = Program::where('is_active', true)
            ->where('is_registrable', true)
            ->orderBy('sort_order')
            ->get()
            ->values();

        if ($programs->isEmpty()) {
            $this->command?->warn('DummySawSeeder dilewati: belum ada program aktif yang bisa didaftar.');

            return;
        }

        $criteria = Criterion::where('is_active', true)->get()->keyBy('code');
        $c2 = $criteria->get('C2'); // Psikotes
        $c3 = $criteria->get('C3'); // Wawancara
        $c5 = $criteria->get('C5'); // MCU

        if (! $c2 || ! $c3 || ! $c5) {
            $this->command?->warn('DummySawSeeder dilewati: jalankan CriterionSeeder terlebih dahulu (C1-C5).');

            return;
        }

        $hrUserId = User::where('role', User::ROLE_HR)->value('id')
            ?? User::where('role', User::ROLE_ADMIN)->value('id');

        $baseTime = Carbon::create(2026, 12, 11, 9, 0, 0);

        // 8 pendaftar passed_filter lengkap dengan variasi pendidikan, usia, psikotes, wawancara, dan MCU
        $completeRecords = [
            [
                'code' => 'HMP-2026-8001',
                'nik' => '3214011005068001',
                'name' => '[DUMMY] Andi Saputra',
                'gender' => 'male',
                'birth_date' => '2006-05-10', // usia 20 tahun pada 2026-12-11
                'education_level' => 'smk', // C1 = 4
                'school_name' => '[DUMMY] SMKN 1 Purwakarta',
                'program_idx' => 0,
                'psikotes' => 85,
                'wawancara' => 80,
                'mcu' => 5,
            ],
            [
                'code' => 'HMP-2026-8002',
                'nik' => '3214011204048002',
                'name' => '[DUMMY] Budi Santoso',
                'gender' => 'male',
                'birth_date' => '2004-04-12', // usia 22 tahun
                'education_level' => 'sma', // C1 = 3
                'school_name' => '[DUMMY] SMAN 1 Purwakarta',
                'program_idx' => 0,
                'psikotes' => 90,
                'wawancara' => 85,
                'mcu' => 5,
            ],
            [
                'code' => 'HMP-2026-8003',
                'nik' => '3214011503018003',
                'name' => '[DUMMY] Citra Dewi',
                'gender' => 'female',
                'birth_date' => '2001-03-15', // usia 25 tahun
                'education_level' => 's1', // C1 = 5
                'school_name' => '[DUMMY] Universitas Contoh',
                'program_idx' => 2,
                'psikotes' => 80,
                'wawancara' => 90,
                'mcu' => 4,
            ],
            [
                'code' => 'HMP-2026-8004',
                'nik' => '3214012006078004',
                'name' => '[DUMMY] Dimas Pratama',
                'gender' => 'male',
                'birth_date' => '2007-06-20', // usia 19 tahun
                'education_level' => 'smk', // C1 = 4
                'school_name' => '[DUMMY] SMKN 2 Purwakarta',
                'program_idx' => 1,
                'psikotes' => 75,
                'wawancara' => 78,
                'mcu' => 4,
            ],
            [
                'code' => 'HMP-2026-8005',
                'nik' => '3214011802028005',
                'name' => '[DUMMY] Eka Putri',
                'gender' => 'female',
                'birth_date' => '2002-02-18', // usia 24 tahun
                'education_level' => 'd3', // C1 = 4
                'school_name' => '[DUMMY] Politeknik Contoh',
                'program_idx' => 1,
                'psikotes' => 88,
                'wawancara' => 82,
                'mcu' => 3,
            ],
            [
                'code' => 'HMP-2026-8006',
                'nik' => '3214011101998006',
                'name' => '[DUMMY] Fajar Nugroho',
                'gender' => 'male',
                'birth_date' => '1999-01-11', // usia 27 tahun
                'education_level' => 'paket_c', // C1 = 2
                'school_name' => '[DUMMY] PKBM Purwakarta',
                'program_idx' => 0,
                'psikotes' => 70,
                'wawancara' => 75,
                'mcu' => 5,
            ],
            [
                'code' => 'HMP-2026-8007',
                'nik' => '3214010807058007',
                'name' => '[DUMMY] Gita Maharani',
                'gender' => 'female',
                'birth_date' => '2005-07-08', // usia 21 tahun
                'education_level' => 'sma', // C1 = 3
                'school_name' => '[DUMMY] SMAN 2 Purwakarta',
                'program_idx' => 1,
                'psikotes' => 82,
                'wawancara' => 88,
                'mcu' => 4,
            ],
            [
                'code' => 'HMP-2026-8008',
                'nik' => '3214011408988008',
                'name' => '[DUMMY] Hendra Wijaya',
                'gender' => 'male',
                'birth_date' => '1998-08-14', // usia 28 tahun
                'education_level' => 'smk', // C1 = 4
                'school_name' => '[DUMMY] SMK Teknik Contoh',
                'program_idx' => 0,
                'psikotes' => 78,
                'wawancara' => 72,
                'mcu' => 3,
            ],
        ];

        foreach ($completeRecords as $index => $item) {
            $program = $programs[$item['program_idx'] % $programs->count()];
            $createdAt = $baseTime->copy()->addMinutes($index + 1);

            $applicant = Applicant::updateOrCreate(
                ['registration_code' => $item['code']],
                [
                    'batch_id' => $batch->id,
                    'program_id' => $program->id,
                    'full_name' => $item['name'],
                    'nik' => $item['nik'],
                    'gender' => $item['gender'],
                    'birth_place' => 'Purwakarta',
                    'birth_date' => $item['birth_date'],
                    'whatsapp_number' => '08120000' . str_pad((string) ($index + 1), 4, '0', STR_PAD_LEFT),
                    'email' => 'saw-dummy-' . ($index + 1) . '@hikari.test',
                    'domicile' => 'Kabupaten Purwakarta',
                    'address' => '[DUMMY] Alamat Uji SAW No. ' . ($index + 1) . ', Purwakarta',
                    'education_level' => $item['education_level'],
                    'major' => 'Umum / Teknik',
                    'school_name' => $item['school_name'],
                    'graduation_year' => 2023,
                    'has_incurable_infectious_disease' => false,
                    'has_severe_disease' => false,
                    'has_unhealed_fracture' => false,
                    'has_color_blindness' => false,
                    'data_consent_at' => $createdAt,
                    'status' => 'passed_filter',
                    'filter_reason' => null,
                    'admin_notes' => null,
                ],
            );

            // Tetapkan created_at deterministik untuk usia & tie-break
            $applicant->created_at = $createdAt;
            $applicant->save();

            Score::updateOrCreate(
                ['applicant_id' => $applicant->id, 'criterion_id' => $c2->id],
                ['value' => $item['psikotes'], 'scored_by' => $hrUserId],
            );
            Score::updateOrCreate(
                ['applicant_id' => $applicant->id, 'criterion_id' => $c3->id],
                ['value' => $item['wawancara'], 'scored_by' => $hrUserId],
            );
            Score::updateOrCreate(
                ['applicant_id' => $applicant->id, 'criterion_id' => $c5->id],
                ['value' => $item['mcu'], 'scored_by' => $hrUserId],
            );
        }

        // 2 pendaftar ineligible (tidak masuk input nilai maupun ranking)
        Applicant::updateOrCreate(
            ['registration_code' => 'HMP-2026-8009'],
            [
                'batch_id' => $batch->id,
                'program_id' => $programs[0]->id,
                'full_name' => '[DUMMY] Irfan Hakim (Ineligible Usia)',
                'nik' => '3214011004938009',
                'gender' => 'male',
                'birth_place' => 'Purwakarta',
                'birth_date' => '1993-04-10',
                'whatsapp_number' => '081200008009',
                'domicile' => 'Kabupaten Purwakarta',
                'address' => '[DUMMY] Alamat Uji SAW No. 9, Purwakarta',
                'education_level' => 'sma',
                'school_name' => '[DUMMY] SMAN 1 Purwakarta',
                'data_consent_at' => $baseTime->copy()->addMinutes(20),
                'status' => 'ineligible',
                'filter_reason' => 'Usia (33 tahun) melebihi batas maksimal 30 tahun.',
            ],
        );

        Applicant::updateOrCreate(
            ['registration_code' => 'HMP-2026-8010'],
            [
                'batch_id' => $batch->id,
                'program_id' => $programs[0]->id,
                'full_name' => '[DUMMY] Joko Susilo (Ineligible Kesehatan)',
                'nik' => '3214010505038010',
                'gender' => 'male',
                'birth_place' => 'Purwakarta',
                'birth_date' => '2003-05-05',
                'whatsapp_number' => '081200008010',
                'domicile' => 'Kabupaten Purwakarta',
                'address' => '[DUMMY] Alamat Uji SAW No. 10, Purwakarta',
                'education_level' => 'smk',
                'school_name' => '[DUMMY] SMKN 1 Purwakarta',
                'has_color_blindness' => true,
                'data_consent_at' => $baseTime->copy()->addMinutes(21),
                'status' => 'ineligible',
                'filter_reason' => 'Pernyataan kesehatan awal belum memenuhi persyaratan penyaringan awal program.',
            ],
        );

        // 1 pendaftar passed_filter yang nilainya BELUM lengkap (hanya Psikotes terisi -> tidak ikut diranking)
        $incompleteApplicant = Applicant::updateOrCreate(
            ['registration_code' => 'HMP-2026-8011'],
            [
                'batch_id' => $batch->id,
                'program_id' => $programs[0]->id,
                'full_name' => '[DUMMY] Kartika Sari (Belum Lengkap)',
                'nik' => '3214012208048011',
                'gender' => 'female',
                'birth_place' => 'Purwakarta',
                'birth_date' => '2004-08-22',
                'whatsapp_number' => '081200008011',
                'domicile' => 'Kabupaten Purwakarta',
                'address' => '[DUMMY] Alamat Uji SAW No. 11, Purwakarta',
                'education_level' => 'smk',
                'school_name' => '[DUMMY] SMKN 2 Purwakarta',
                'data_consent_at' => $baseTime->copy()->addMinutes(22),
                'status' => 'passed_filter',
                'filter_reason' => null,
            ],
        );
        Score::updateOrCreate(
            ['applicant_id' => $incompleteApplicant->id, 'criterion_id' => $c2->id],
            ['value' => 84, 'scored_by' => $hrUserId],
        );
        Score::where('applicant_id', $incompleteApplicant->id)
            ->whereIn('criterion_id', [$c3->id, $c5->id])
            ->delete();

        // 1 pendaftar dengan hasil MCU "Tidak layak" (status rejected, tidak ikut diranking)
        $unfitApplicant = Applicant::updateOrCreate(
            ['registration_code' => 'HMP-2026-8012'],
            [
                'batch_id' => $batch->id,
                'program_id' => $programs[0]->id,
                'full_name' => '[DUMMY] Lukman Hidayat (Tidak Layak MCU)',
                'nik' => '3214011909038012',
                'gender' => 'male',
                'birth_place' => 'Purwakarta',
                'birth_date' => '2003-09-19',
                'whatsapp_number' => '081200008012',
                'domicile' => 'Kabupaten Purwakarta',
                'address' => '[DUMMY] Alamat Uji SAW No. 12, Purwakarta',
                'education_level' => 'sma',
                'school_name' => '[DUMMY] SMAN 1 Purwakarta',
                'data_consent_at' => $baseTime->copy()->addMinutes(23),
                'status' => 'rejected',
                'admin_notes' => 'Tidak layak MCU',
                'saw_score' => null,
                'saw_rank' => null,
            ],
        );
        Score::updateOrCreate(
            ['applicant_id' => $unfitApplicant->id, 'criterion_id' => $c2->id],
            ['value' => 80, 'scored_by' => $hrUserId],
        );
        Score::updateOrCreate(
            ['applicant_id' => $unfitApplicant->id, 'criterion_id' => $c3->id],
            ['value' => 80, 'scored_by' => $hrUserId],
        );
    }
}
