<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Membuat akun awal Admin dan HR untuk login ke panel /admin.
     * DATA DUMMY: ganti email dan password sebelum dipakai sungguhan.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@hikari.test'],
            [
                'name' => 'Admin (Dummy)',
                'password' => 'password', // di-hash otomatis oleh cast 'hashed' di model User
                'role' => User::ROLE_ADMIN,
                'email_verified_at' => now(),
            ],
        );

        User::updateOrCreate(
            ['email' => 'hr@hikari.test'],
            [
                'name' => 'HR LPK (Dummy)',
                'password' => 'password',
                'role' => User::ROLE_HR,
                'email_verified_at' => now(),
            ],
        );
    }
}
