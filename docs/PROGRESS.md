# Progres Pengembangan — LPK Hikari Man Power

## Langkah 1 — Setup Awal (Selesai)
- Laravel 13, PHP 8.4, Filament 5 (`/admin`), MySQL (Laragon), Tailwind CSS v4 + Vite.
- Seeder akun awal Admin & HR (`UserSeeder`).

## Langkah 2 — Database & Model (Selesai)
- 10 tabel inti: `users` (dengan kolom `role`), `programs`, `batches`, `applicants`, `applicant_documents`, `criteria`, `scores`, `faqs`, `testimonials`, `site_settings`.
- Tambahan pada Langkah 4B: tabel ke-11 `staff_members` (`name`, `position`, `photo_path`, `bio`, `is_active`, `sort_order`, `timestamps`) beserta model `StaffMember` dan `StaffMemberSeeder` (4 staf dummy).

## Langkah 3 — Panel Admin Filament `/admin` (Selesai)
- Resource Admin-only (`AdminOnlyAccess`): `ProgramResource`, `BatchResource`, `FaqResource`, `TestimonialResource`, `StaffMemberResource` (Staf), `CriterionResource` (dengan banner total bobot aktif & peringatan merah jika ≠ 100%), serta halaman `SiteSettings`.
- Resource Admin & HR: `ApplicantResource` (filter angkatan/program/status, detail lengkap + pernyataan kesehatan + `filter_reason` + `admin_notes`, lihat/unduh berkas dari storage privat via `ApplicantDocumentController`).
- Penyelarasan tema panel admin dengan token `resources/css/tokens.css` (primary merah, topbar & sidebar navy, latar terang, logo LPK).

## Langkah 4A — Panduan Desain & Wireframe (Selesai)
- Token warna Tailwind v4 terpusat di `resources/css/tokens.css`, font **Inter** (isi minimal 16px di HP).
- Komponen Blade: `x-ui.button`, `x-ui.program-card`, `x-ui.input`, `x-ui.badge`, `x-ui.alert`, `x-ui.faq-accordion`, `x-ui.batch-status`, `x-layout.navbar`, `x-layout.footer`, `x-layouts.public`.
- Halaman `/style-guide` dan dokumen wireframe `docs/wireframes.md`.

## Langkah 4B — Halaman Publik (Selesai)
- Seluruh halaman publik dinamis dari database:
  - `/` (Beranda, termasuk bagian alumni dengan tautan "Lihat semua alumni")
  - `/profil` (Profil LPK dari `site_settings` + bagian "Tim Kami" dari `staff_members`)
  - `/program` & `/program/{slug}` (Magang, Tokutei Ginou, Engineering, dan info Job Matching)
  - `/alumni` (daftar alumni & testimoni aktif dengan filter per program)
  - `/syarat`, `/alur`, `/biaya`, `/faq`, `/kontak`, serta placeholder `/daftar`
- Navbar dengan dropdown "Informasi" (Syarat, Alur Pendaftaran, Biaya, FAQ) di desktop dan menu hamburger di HP.
- Komponen `x-ui.page-hero` dengan latar gambar & overlay navy diterapkan di seluruh halaman publik non-beranda (Profil, Program daftar & detail, Alumni, Syarat, Alur, Biaya, FAQ, Kontak), dengan pengaturan upload gambar header (`page_hero_default` dan per halaman) di tab **Gambar Header** pada Pengaturan Situs serta `hero_image` pada tab **Profil LPK**.
- Seeder data dummy (`BatchSeeder`, `FaqSeeder`, `TestimonialSeeder`, `StaffMemberSeeder`, plus kunci gambar header di `SiteSettingSeeder`).

## Langkah 5 — Form Pendaftaran, Filter Tahap 1, Upload Berkas, & Cek Status (Selesai)
- Service `app/Services/ApplicantFilterService.php`: filter otomatis Tahap 1 di server (usia 18–30 tahun per tanggal daftar, pendidikan minimal setara SMA, 4 pernyataan kesehatan awal), generator kode pendaftaran unik `HMP-TAHUN-URUTAN`, serta penyamaran nama untuk cek status.
- Form pendaftaran multi-langkah (`/daftar`, `RegistrationController`, `StoreApplicantRequest`): 5 langkah dengan indikator progres, tombol navigasi dinamis per langkah (Langkah 1 hanya "Lanjut"; Langkah 2–4 "Sebelumnya" & "Lanjut"; Langkah 5 "Sebelumnya" & "Kirim Pendaftaran", tanpa tombol tidak terpakai di DOM & blokir Enter sebelum Langkah 5), indikator loading pada tombol "Lanjut" dan overlay layar penuh saat kirim pendaftaran, validasi per langkah berbahasa Indonesia, angkatan otomatis mengambil angkatan `open` terbaru (menampilkan *"Pendaftaran belum dibuka"* bila tidak ada), pencegahan NIK ganda per angkatan, honeypot, rate limit (`throttle:5,1`), upload 5 berkas ke disk privat (`local`) dengan nama file acak dalam satu `DB::transaction`, serta halaman hasil (`/daftar/hasil`) dengan pesan netral dan arahan ke Job Matching bila usia > 30 tahun.
- Halaman `/cek-status` (`StatusCheckController`, `throttle:10,1`): pencarian berdasarkan kode pendaftaran + tanggal lahir, menampilkan banner status besar (ikon, warna per status, teks nyaman dibaca ≥ 16px) di paling atas halaman di atas form, auto-scroll halus tanpa tertutup sticky navbar, indikator loading *"Memeriksa..."* pada tombol, nama samar, program, dan timeline status sederhana tanpa membocorkan field yang salah.
- Tombol "Daftar Sekarang" diarahkan ke `/daftar`, tombol "Cek Status Pendaftaran" ditambahkan pada hero dan bagian ringkas beranda, serta tautan "Cek Status" ditambahkan di navbar (dropdown Informasi & mobile) serta footer.
- Seeder pengujian manual `DummyApplicantSeeder` dan panduan `docs/MANUAL_TESTING.md`.

## Langkah 6A — Kriteria SAW Baru, Input Nilai HR, & SawService (Selesai)
- Pembaruan 5 kriteria SAW (`CriterionSeeder`, tanpa `migrate:fresh`): `C1` Pendidikan (benefit, 10%, auto), `C2` Psikotes (benefit, 15%, manual), `C3` Wawancara (benefit, 15%, manual), `C4` Usia (cost, 25%, auto), dan `C5` MCU (benefit, 35%, manual; total bobot aktif 100%).
- Konfigurasi `config/saw.php` (CONTOH, MENUNGGU KONFIRMASI HR) untuk pemetaan nilai otomatis Pendidikan (`paket_c=2`, `sma=3`, `smk=4`, `d3=4`, `s1=5`) dan opsi hasil MCU (`5`, `4`, `3`, `unfit`).
- `app/Services/SawService.php`: layanan perhitungan SAW murni (matriks keputusan X + simpan nilai otomatis dengan `scored_by = null`, normalisasi benefit/cost aman pembagi 0, skor preferensi `V`, urutan menurun + tie-break pendaftar lebih awal, simpan `saw_score` 6 desimal & `saw_rank`, dan penanda `saw_calculated_at` / `saw_needs_recalculation` pada `batches`).
- Halaman Filament **Input Nilai** (`/admin/score-input`, grup `Seleksi SAW`) untuk Admin dan HR: pemilih angkatan, tabel pendaftar `passed_filter`, input nilai kriteria manual aktif dengan validasi rentang `min_score–max_score`, indikator `Lengkap / Belum lengkap`, pilihan MCU `"Tidak layak"` dengan pop-up konfirmasi yang otomatis mengubah status pendaftar menjadi `rejected` (`admin_notes = "Tidak layak MCU"`), serta peringatan `"Ranking Perlu Dihitung Ulang"` bila nilai diubah setelah ranking pernah dihitung.

## Langkah 6B — Halaman Ranking SAW, Ekspor Excel, & Data Uji (Selesai)
- Pemasangan `maatwebsite/excel` `v4.0.7` (kompatibel dengan PHP 8.4.28, Laravel 13.46.0, Filament v5.12.5).
- Halaman Filament **Ranking SAW** (`/admin/saw-ranking`, grup `Seleksi SAW`) untuk Admin dan HR: pemilih angkatan, status total bobot aktif + peringatan merah jika ≠ 100%, tombol **Hitung Ranking** (`SawService`), waktu terakhir dihitung, tabel peringkat dengan penanda & garis batas kuota, Matriks Keputusan (X), Matriks Normalisasi (R), tabel Bobot & Kriteria, serta aksi keputusan akhir (`accepted`/`rejected`) satuan maupun massal beserta `admin_notes`.
- Dua ekspor Excel (`app/Exports/ApplicantsExport.php` dan `app/Exports/SawRankingExport.php` 4 sheet terpisah) dengan NIK disamarkan (hanya 4 digit terakhir) dan tanpa berkas KTP/KK; tombol ekspor tersedia di `/admin/applicants` dan `/admin/saw-ranking`.
- Seeder uji `DummySawSeeder` (8 lengkap, 2 `ineligible`, 1 belum lengkap, 1 `Tidak layak MCU`), contoh perhitungan manual `docs/contoh-saw.md`, dan pembaruan skenario pengujian di `docs/MANUAL_TESTING.md`.

## Langkah 7A — SEO Dasar (Selesai)
- Pemasangan `spatie/laravel-sitemap` `v8.2.0` (kompatibel dengan PHP 8.4.28, Laravel 13.46.0, Filament v5.12.5).
- Meta tag lengkap di `x-layouts.public`: title unik (`Judul Halaman | LPK Hikari Man Power`), meta description (≤ 160 karakter, halaman program memakai `short_description`), canonical URL, meta robots (`noindex, nofollow` pada `/daftar/hasil`, `/cek-status`, `/style-guide`, dan seluruh `/admin` via `PanelsRenderHook::HEAD_START`).
- Open Graph (`og:title`, `og:description`, `og:type`, `og:url`, `og:image`, `og:locale=id_ID`) dan Twitter Card.
- Structured data JSON-LD: `EducationalOrganization` di Beranda (dari `site_settings`, melewati field kosong) dan `BreadcrumbList` di seluruh halaman dalam.
- Perintah artisan `php artisan sitemap:generate` (`app/Console/Commands/GenerateSitemap.php`) yang menghasilkan `public/sitemap.xml` (hanya halaman publik & detail program aktif), pembaruan `public/robots.txt`, serta `loading="lazy"` pada gambar non-hero.
- Panduan deployment & Google Search Console di `docs/SEO.md`.

## Tahap Berikutnya (Belum Dikerjakan)
- Finalisasi & pengujian menyeluruh pra-deploy.
