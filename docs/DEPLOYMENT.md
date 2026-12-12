# Panduan Deployment Produksi — LPK Hikari Man Power

Dokumen ini memandu pemasangan aplikasi **LPK Hikari Man Power** di server hosting (VPS atau shared hosting dengan akses SSH/terminal).

---

## 1. Persyaratan Server
- **PHP:** `8.4` (minimal `8.3+`)
- **Ekstensi PHP wajib:** `bcmath`, `ctype`, `curl`, `dom`, `fileinfo`, `gd`, `intl`, `mbstring`, `openssl`, `pdo_mysql`, `tokenizer`, `xml`, `zip` *(diperlukan oleh Filament dan `maatwebsite/excel` / PhpSpreadsheet)*.
- **Database:** MySQL 8.0+ atau MariaDB 10.6+
- **Web Server:** Nginx atau Apache dengan **Document Root mengarah langsung ke folder `public/`** (BUKAN ke root proyek!).
- **SSL/HTTPS:** aktif (Let's Encrypt atau SSL dari penyedia hosting).
- **Composer 2** dan **Node.js 20+ / npm** (atau build aset di lokal lalu unggah folder `public/build/`).

---

## 2. Langkah Pemasangan di Server

1. **Unggah kode proyek** ke server (melalui `git clone` atau arsip ZIP — jangan mengunggah folder `vendor/`, `node_modules/`, `.env`, atau `storage/app/private/` lokal).
2. **Buat database MySQL dan user database khusus** (jangan memakai `root` tanpa password).
3. **Siapkan file `.env` produksi:**
   ```bash
   cp .env.example .env
   ```
   Pastikan nilai kunci berikut benar:
   - `APP_ENV=production`
   - `APP_DEBUG=false`
   - `APP_URL=https://domain-resmi-lpk.id`
   - `APP_TIMEZONE=Asia/Jakarta`
   - `APP_LOCALE=id`
   - `SESSION_ENCRYPT=true`
   - `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` sesuai database produksi.
4. **Pasang dependensi produksi (tanpa dev packages):**
   ```bash
   composer install --no-dev --optimize-autoloader
   ```
5. **Buat `APP_KEY` dan jalankan migrasi database:**
   ```bash
   php artisan key:generate --force
   php artisan migrate --force
   ```
6. **Jalankan seeder data awal produksi saja:**
   ```bash
   php artisan db:seed --force
   ```
   > **PERINGATAN:** JANGAN menjalankan `DummyDataSeeder`, `DummyApplicantSeeder`, atau `DummySawSeeder` di server produksi!
7. **Hubungkan storage publik, kompilasi aset (jika belum di-build), buat sitemap, dan optimasi cache:**
   ```bash
   php artisan storage:link
   npm ci && npm run build
   php artisan sitemap:generate
   php artisan optimize
   ```
8. **Atur izin folder (`storage/` dan `bootstrap/cache/`):**
   ```bash
   chmod -R 775 storage bootstrap/cache
   ```
   *(Sesuaikan pemilik folder dengan user web server, mis. `www-data:www-data` pada VPS Linux.)*

---

## 3. Memastikan Berkas Privat (`storage/app/private`) Tidak Bisa Diakses Web
- Pastikan **Document Root** web server hanya menunjuk ke folder `public/`. Folder `storage/app/private` berada di luar `public/` sehingga tidak memiliki URL publik.
- Pastikan `public/storage` hanya merupakan symlink ke `storage/app/public` (untuk foto alumni, staf, dan gambar hero), BUKAN ke `storage/app/private`.
- Uji dari browser tanpa login:
  - Akses `https://domain-anda.com/admin/documents/1/preview` → **harus redirect ke `/admin/login`** (status 302), bukan menampilkan file.
  - Akses `https://domain-anda.com/storage/applicants/...` → **harus 404 Not Found**.
  - Akses `https://domain-anda.com/.env` → **harus 403/404** (tidak boleh tampil!).

---

## 4. Checklist Setelah Deploy
- [ ] Ganti email & password akun awal **Admin** dan **HR** (mis. lewat `php artisan tinker` atau langsung di database dengan hash `bcrypt`) — jangan biarkan password `password`!
- [ ] Login ke `/admin` → buka **Pengaturan Situs** → ganti seluruh data `[DUMMY]` (nomor WhatsApp, telepon, email, alamat, jam operasional, medsos, profil LPK, informasi biaya, gambar hero, dan gambar header).
- [ ] Perbarui deskripsi & syarat pada menu **Program**, tambahkan **FAQ**, **Testimoni Alumni**, dan **Staf** resmi LPK.
- [ ] Konfirmasi bobot & skala kriteria SAW bersama HR LPK lalu sesuaikan di `/admin/criteria` (total aktif tepat 100%).
- [ ] Buat **Angkatan** resmi pertama di `/admin/batches`.
- [ ] Perbarui baris `Sitemap:` pada `public/robots.txt` sesuai domain produksi, jalankan ulang `php artisan sitemap:generate`, lalu daftarkan ke Google Search Console (lihat `docs/SEO.md`).
- [ ] Pastikan `/style-guide` mengembalikan **404** di produksi (karena hanya aktif saat `APP_ENV=local`).
- [ ] Jadwalkan backup rutin database dan `storage/app/private/` (lihat `docs/BACKUP.md`).
