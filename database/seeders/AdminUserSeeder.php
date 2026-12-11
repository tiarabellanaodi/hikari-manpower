<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Membuat akun Admin awal untuk login ke panel /admin.
     * DATA DUMMY: ganti email dan password sebelum dipakai sungguhan.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@hikari.test'],
            [
                'name' => 'Admin (Dummy)',
                'password' => 'password', // di-hash otomatis oleh cast 'hashed' di model User
                'email_verified_at' => now(),
            ],
        );
    }
}
