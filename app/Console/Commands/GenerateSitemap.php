<?php

namespace App\Console\Commands;

use App\Models\Program;
use Illuminate\Console\Command;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

class GenerateSitemap extends Command
{
    /**
     * Nama dan signature perintah artisan.
     */
    protected $signature = 'sitemap:generate';

    /**
     * Deskripsi perintah artisan.
     */
    protected $description = 'Membuat ulang file public/sitemap.xml untuk halaman publik dan detail program aktif';

    /**
     * Menjalankan pembuatan sitemap.xml (hanya halaman publik terindeks;
     * tidak memuat /admin, /daftar/hasil, /cek-status, maupun /style-guide).
     */
    public function handle(): int
    {
        $sitemap = Sitemap::create();

        $staticPages = [
            ['url' => route('home'), 'priority' => 1.0, 'freq' => Url::CHANGE_FREQUENCY_WEEKLY],
            ['url' => route('profile'), 'priority' => 0.8, 'freq' => Url::CHANGE_FREQUENCY_MONTHLY],
            ['url' => route('programs.index'), 'priority' => 0.9, 'freq' => Url::CHANGE_FREQUENCY_WEEKLY],
            ['url' => route('alumni'), 'priority' => 0.8, 'freq' => Url::CHANGE_FREQUENCY_WEEKLY],
            ['url' => route('requirements'), 'priority' => 0.8, 'freq' => Url::CHANGE_FREQUENCY_MONTHLY],
            ['url' => route('flow'), 'priority' => 0.8, 'freq' => Url::CHANGE_FREQUENCY_MONTHLY],
            ['url' => route('cost'), 'priority' => 0.8, 'freq' => Url::CHANGE_FREQUENCY_MONTHLY],
            ['url' => route('faq'), 'priority' => 0.8, 'freq' => Url::CHANGE_FREQUENCY_MONTHLY],
            ['url' => route('contact'), 'priority' => 0.7, 'freq' => Url::CHANGE_FREQUENCY_MONTHLY],
            ['url' => route('register.index'), 'priority' => 0.9, 'freq' => Url::CHANGE_FREQUENCY_WEEKLY],
        ];

        foreach ($staticPages as $page) {
            $sitemap->add(
                Url::create($page['url'])
                    ->setChangeFrequency($page['freq'])
                    ->setPriority($page['priority'])
            );
        }

        // Tambahkan seluruh halaman detail program aktif
        $programs = Program::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        foreach ($programs as $program) {
            $url = Url::create(route('programs.show', $program))
                ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY)
                ->setPriority(0.85);

            if ($program->updated_at) {
                $url->setLastModificationDate($program->updated_at);
            }

            $sitemap->add($url);
        }

        $outputPath = public_path('sitemap.xml');
        $sitemap->writeToFile($outputPath);

        $this->info('Sitemap berhasil dibuat di: ' . $outputPath);

        return self::SUCCESS;
    }
}
