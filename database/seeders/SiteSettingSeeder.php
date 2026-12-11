<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    /**
     * Membuat data awal pengaturan situs.
     * DATA DUMMY: seluruh nomor kontak, alamat, tautan medsos, dan informasi biaya
     * masih berupa placeholder sementara. Ganti melalui panel admin sebelum rilis.
     */
    public function run(): void
    {
        $settings = [
            // Grup: Kontak & Alamat
            [
                'key' => 'whatsapp_number',
                'label' => 'Nomor WhatsApp (Format 628xxx)',
                'group' => 'contact',
                'type' => 'text',
                'value' => '6281200000000', // DUMMY
            ],
            [
                'key' => 'phone_display',
                'label' => 'Nomor Telepon / WA (Tampilan)',
                'group' => 'contact',
                'type' => 'text',
                'value' => '[DUMMY] 0812-0000-0000',
            ],
            [
                'key' => 'email',
                'label' => 'Email Resmi LPK',
                'group' => 'contact',
                'type' => 'text',
                'value' => 'info-dummy@hikarimanpower.test',
            ],
            [
                'key' => 'address',
                'label' => 'Alamat Lengkap LPK',
                'group' => 'contact',
                'type' => 'textarea',
                'value' => '[DUMMY] Jl. Contoh Alamat No. 123, Kabupaten Purwakarta, Jawa Barat',
            ],
            [
                'key' => 'office_hours',
                'label' => 'Jam Operasional',
                'group' => 'contact',
                'type' => 'text',
                'value' => '[DUMMY] Senin - Jumat, 08.00 - 16.00 WIB',
            ],

            // Grup: Media Sosial
            [
                'key' => 'facebook_url',
                'label' => 'Tautan Facebook',
                'group' => 'social',
                'type' => 'url',
                'value' => 'https://facebook.com/hikarimanpower-dummy',
            ],
            [
                'key' => 'instagram_url',
                'label' => 'Tautan Instagram',
                'group' => 'social',
                'type' => 'url',
                'value' => 'https://instagram.com/hikarimanpower-dummy',
            ],
            [
                'key' => 'tiktok_url',
                'label' => 'Tautan TikTok',
                'group' => 'social',
                'type' => 'url',
                'value' => 'https://tiktok.com/@hikarimanpower-dummy',
            ],

            // Grup: Profil LPK
            [
                'key' => 'lpk_profile',
                'label' => 'Profil Singkat LPK',
                'group' => 'profile',
                'type' => 'richtext',
                'value' => '[DUMMY] LPK Hikari Man Power berdiri sejak 2019 di Purwakarta dan berstatus Sending Organization (SO) sejak 2020. Pelatihan dan pemberangkatan ke Jepang dilakukan satu pintu dengan masa pelatihan 6 bulan di asrama.',
            ],
            [
                'key' => 'hero_image',
                'label' => 'Gambar Latar Hero Beranda',
                'group' => 'profile',
                'type' => 'text',
                'value' => null,
            ],

            // Grup: Informasi Biaya
            [
                'key' => 'cost_info',
                'label' => 'Informasi Biaya Pelatihan & Pemberangkatan',
                'group' => 'cost',
                'type' => 'richtext',
                'value' => '[DUMMY] Rincian estimasi biaya pelatihan, asrama, dokumen, dan skema pembayaran akan diisi oleh Admin LPK sesuai ketentuan resmi terbaru.',
            ],

            // Grup: Gambar Header Halaman Publik
            [
                'key' => 'page_hero_default',
                'label' => 'Gambar Header Default (Semua Halaman)',
                'group' => 'header_images',
                'type' => 'text',
                'value' => null,
            ],
            [
                'key' => 'page_hero_profil',
                'label' => 'Header Halaman Profil',
                'group' => 'header_images',
                'type' => 'text',
                'value' => null,
            ],
            [
                'key' => 'page_hero_program',
                'label' => 'Header Halaman Program (Daftar & Detail)',
                'group' => 'header_images',
                'type' => 'text',
                'value' => null,
            ],
            [
                'key' => 'page_hero_alumni',
                'label' => 'Header Halaman Alumni',
                'group' => 'header_images',
                'type' => 'text',
                'value' => null,
            ],
            [
                'key' => 'page_hero_syarat',
                'label' => 'Header Halaman Syarat',
                'group' => 'header_images',
                'type' => 'text',
                'value' => null,
            ],
            [
                'key' => 'page_hero_alur',
                'label' => 'Header Halaman Alur Pendaftaran',
                'group' => 'header_images',
                'type' => 'text',
                'value' => null,
            ],
            [
                'key' => 'page_hero_biaya',
                'label' => 'Header Halaman Biaya',
                'group' => 'header_images',
                'type' => 'text',
                'value' => null,
            ],
            [
                'key' => 'page_hero_faq',
                'label' => 'Header Halaman FAQ',
                'group' => 'header_images',
                'type' => 'text',
                'value' => null,
            ],
            [
                'key' => 'page_hero_kontak',
                'label' => 'Header Halaman Kontak',
                'group' => 'header_images',
                'type' => 'text',
                'value' => null,
            ],
        ];

        foreach ($settings as $item) {
            SiteSetting::firstOrCreate(
                ['key' => $item['key']],
                $item,
            );
        }
    }
}
