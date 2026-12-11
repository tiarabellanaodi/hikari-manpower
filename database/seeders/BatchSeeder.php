<?php

namespace Database\Seeders;

use App\Models\Batch;
use Illuminate\Database\Seeder;

class BatchSeeder extends Seeder
{
    /**
     * Membuat 1 data angkatan dummy berstatus open untuk pengujian halaman publik.
     * DATA DUMMY: ubah atau hapus melalui panel admin sebelum rilis.
     */
    public function run(): void
    {
        Batch::updateOrCreate(
            ['code' => 'ANG-2026-DUMMY'],
            [
                'name' => '[DUMMY] Angkatan 2026 Gelombang 1',
                'quota' => 20,
                'registration_open_at' => now()->subDays(7)->toDateString(),
                'registration_close_at' => now()->addMonths(2)->toDateString(),
                'status' => 'open',
                'description' => '[DUMMY] Penerimaan peserta pelatihan bahasa dan budaya Jepang selama 6 bulan di asrama LPK Hikari Man Power.',
            ],
        );
    }
}
