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

## Tahap Berikutnya (Belum Dikerjakan)
- Formulir pendaftaran multi-langkah (`/daftar`) + filter otomatis Tahap 1 + upload berkas privat + cek status (`/cek-status`).
- Input nilai HR, `app/Services/SawService.php`, perhitungan ranking SAW (matriks keputusan, normalisasi, skor akhir), dan ekspor Excel.
- SEO lanjutan (Open Graph, `sitemap.xml`, `robots.txt`).
