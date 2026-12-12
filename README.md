# LPK Hikari Man Power — Website Informasi & Sistem Pendaftaran Peserta (SAW)

**Judul Skripsi:** *Rancang Bangun Website Informasi dan Sistem Pendaftaran Peserta Berbasis Web dengan Metode Simple Additive Weighting (SAW) pada LPK Hikari Man Power*.

Aplikasi web untuk **LPK Hikari Man Power** (Purwakarta, Jawa Barat — berdiri 2019, berstatus *Sending Organization* sejak 2020) yang menyediakan informasi program pelatihan & pemberangkatan ke Jepang satu pintu, formulir pendaftaran daring dengan penyaringan awal otomatis (Tahap 1), penyimpanan berkas privat, pelacakan status pendaftaran, serta panel admin & HR untuk penilaian dan perankingan calon peserta menggunakan metode **Simple Additive Weighting (SAW)**.

---

## Fitur Utama

### Website Publik (Mobile-First, Bahasa Indonesia)
- **Beranda (`/`):** hero gambar dinamis, status pendaftaran angkatan (`Pendaftaran dibuka` / `Pendaftaran belum dibuka`), keunggulan LPK, daftar program, alur bergambar langkah, biaya ringkas, cerita alumni, FAQ ringkas, akses cepat cek status, dan footer kontak/medsos.
- **Informasi Lembaga & Program:** `/profil` (sejarah, status SO, visi, dan **Tim Kami** dari database), `/program` & `/program/{slug}` (**Magang**, **Tokutei Ginou**, **Engineering**, serta **Job Matching** khusus halaman informasi), `/alumni` (filter per program), `/syarat`, `/alur`, `/biaya`, `/faq`, dan `/kontak`.
- **Pendaftaran Daring 5 Langkah (`/daftar`):** indikator progres, validasi per langkah, indikator loading & overlay unggah berkas, filter otomatis Tahap 1 di server (usia 18–30 tahun, pendidikan minimal setara SMA, pernyataan kesehatan awal), pencegahan NIK ganda per angkatan, unggah 5 berkas (CV, KTP, KK, Ijazah, Transkrip) ke storage **privat**, honeypot, rate limit, dan halaman hasil (`/daftar/hasil`) dengan kode pendaftaran unik (`HMP-TAHUN-URUTAN`).
- **Cek Status Pendaftaran (`/cek-status`):** pencarian berdasarkan kode pendaftaran + tanggal lahir, rate limit, pesan error netral, nama disamarkan, banner status besar, dan timeline sederhana.
- **SEO Dasar:** meta tag unik per halaman, canonical URL, `noindex` untuk `/admin`/`/cek-status`/`/daftar/hasil`, Open Graph & Twitter Card, JSON-LD (`EducationalOrganization` & `BreadcrumbList`), `robots.txt`, dan `sitemap.xml` (`php artisan sitemap:generate`).

### Panel Admin & HR (`/admin`, Filament)
- **Role Admin (Akses Penuh):** kelola Program, Angkatan (`batches`), FAQ, Testimoni Alumni, Staf (`staff_members`), Pengaturan Situs (kontak, medsos, profil, biaya, gambar hero & gambar header halaman), Kriteria SAW (dengan pemantauan total bobot aktif 100%), Pendaftar, Input Nilai, Ranking SAW, dan Ekspor Excel.
- **Role HR (Akses Terbatas):** hanya dapat mengakses **Pendaftar** (termasuk lihat/unduh berkas privat), **Input Nilai** (termasuk opsi MCU *Tidak layak* yang menggugurkan pendaftar dengan konfirmasi pop-up), **Ranking SAW** (hitung ranking via `SawService`, matriks keputusan, matriks normalisasi, skor akhir, batas kuota, keputusan `accepted`/`rejected`), dan **Ekspor Excel** (NIK disamarkan, tanpa berkas KTP/KK).

---

## Teknologi & Nomor Versi Pasti

Seluruh nomor versi di bawah diambil langsung dari lingkungan lokal, `composer.lock`, dan `package-lock.json`:

| Komponen | Versi Pasti | Sumber |
| :--- | :--- | :--- |
| **PHP** | `8.4.28` | Laragon (Windows) |
| **Laravel Framework** | `v13.46.0` | `composer.lock` |
| **Filament** | `v5.12.5` | `composer.lock` |
| **Livewire** | `v4.4.12` | `composer.lock` |
| **maatwebsite/excel** | `4.0.7` (`phpoffice/phpspreadsheet` `5.12.0`) | `composer.lock` |
| **spatie/laravel-sitemap** | `8.2.0` | `composer.lock` |
| **Tailwind CSS** | `4.3.5` (`@tailwindcss/vite` `4.3.5`) | `package-lock.json` |
| **Vite** | `7.3.8` (`laravel-vite-plugin` `2.1.0`) | `package-lock.json` |
| **Database** | MySQL (Laragon) | — |

---

## Cara Instalasi Lokal (Laragon / Windows)

1. **Clone repository & masuk ke folder proyek:**
   ```bash
   git clone <url-repo> hikari-manpower
   cd hikari-manpower
   ```
2. **Pasang dependensi PHP dan JavaScript:**
   ```bash
   composer install
   npm install
   ```
3. **Salin file konfigurasi lingkungan dan buat APP_KEY:**
   ```bash
   copy .env.example .env
   php artisan key:generate
   ```
   Sesuaikan `.env` untuk lokal (`APP_ENV=local`, `APP_DEBUG=true`, `APP_URL=http://hikari-manpower.test`, serta `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` MySQL lokal Anda).
4. **Jalankan migrasi database & seeder data awal:**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```
   *(Opsional untuk pengujian lokal/UAT saja — **JANGAN** dijalankan di produksi)*:
   ```bash
   php artisan db:seed --class=DummyDataSeeder
   ```
5. **Buat symbolic link storage publik, kompilasi aset, dan buat sitemap:**
   ```bash
   php artisan storage:link
   npm run build
   php artisan sitemap:generate
   ```
6. **Jalankan aplikasi:** buka melalui Virtual Host Laragon (`http://hikari-manpower.test`) atau `php artisan serve`.

---

## Akun Demo (Hasil `UserSeeder`)

> **PERINGATAN KEAMANAN:** Akun di bawah hanya untuk pengujian lokal. **WAJIB** segera ganti email dan password akun Admin serta HR sebelum aplikasi dipakai di server produksi!

| Role | Email | Password | Akses |
| :--- | :--- | :--- | :--- |
| **Admin** | `admin@hikari.test` | `password` | Akses penuh seluruh menu `/admin` |
| **HR** | `hr@hikari.test` | `password` | Pendaftar, berkas privat, Input Nilai, Ranking SAW, Ekspor Excel |

---

## Pemisahan Seeder (Produksi vs Pengujian)
- **Boleh dijalankan di produksi (hanya saat instalasi pertama):**
  - `php artisan db:seed` (`DatabaseSeeder`) → menjalankan `UserSeeder`, `ProgramSeeder`, `CriterionSeeder`, dan `SiteSettingSeeder`. Setelah itu segera ubah password akun dan lengkapi data asli LPK melalui `/admin`.
- **HANYA untuk lokal / pengujian (JANGAN jalankan di produksi):**
  - `php artisan db:seed --class=DummyDataSeeder` → menjalankan `BatchSeeder`, `FaqSeeder`, `TestimonialSeeder`, `StaffMemberSeeder`, `DummyApplicantSeeder`, dan `DummySawSeeder`.

---

## Struktur Folder Penting

```text
app/
├── Console/Commands/GenerateSitemap.php   # Perintah artisan sitemap:generate
├── Exports/                               # Ekspor Excel (ApplicantsExport, SawRankingExport)
├── Filament/
│   ├── Concerns/AdminOnlyAccess.php       # Pembatasan akses khusus Admin
│   ├── Pages/                             # SiteSettings, ScoreInput, SawRanking
│   └── Resources/                         # Program, Batch, Faq, Testimonial, StaffMember, Criterion, Applicant
├── Http/
│   ├── Controllers/                       # PublicPageController, RegistrationController, StatusCheckController, Admin/ApplicantDocumentController
│   └── Requests/StoreApplicantRequest.php # Validasi 5 langkah, NIK unik, honeypot, berkas
├── Models/                                # 11 model Eloquent
└── Services/
    ├── ApplicantFilterService.php         # Filter Tahap 1, kode pendaftaran, penyamaran nama
    └── SawService.php                     # Perhitungan SAW murni (matriks X, R, skor V, ranking)
config/saw.php                             # Pemetaan kriteria otomatis & opsi MCU (CONTOH)
docs/                                      # Dokumentasi proyek, pengujian, SAW, SEO, deploy, backup
resources/
├── css/tokens.css                         # Token tema Tailwind v4 tunggal (publik & admin)
└── views/                                 # Komponen UI Blade, halaman publik, view Filament
storage/app/private/                       # Berkas privat pendaftar (KTP, KK, CV, Ijazah, Transkrip)
```

---

## Dokumentasi Tambahan (`docs/`)
- [docs/PROGRESS.md](docs/PROGRESS.md) — Ringkasan akhir progres seluruh tahap & daftar hal yang perlu dikonfirmasi ke LPK.
- [docs/contoh-saw.md](docs/contoh-saw.md) — Contoh perhitungan manual SAW langkah demi langkah + cara cek di Excel.
- [docs/MANUAL_TESTING.md](docs/MANUAL_TESTING.md) — Daftar skenario pengujian manual (black box testing).
- [docs/wireframes.md](docs/wireframes.md) — Wireframe teks halaman publik utama.
- [docs/SEO.md](docs/SEO.md) — Panduan Google Search Console, sitemap, dan checklist SEO.
- [docs/DEPLOYMENT.md](docs/DEPLOYMENT.md) — Panduan langkah demi langkah deploy ke hosting produksi.
- [docs/BACKUP.md](docs/BACKUP.md) — Panduan pencadangan database dan berkas privat pendaftar.
