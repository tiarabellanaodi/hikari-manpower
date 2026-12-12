# Panduan Backup & Pemulihan — LPK Hikari Man Power

Ada dua aset utama yang wajib dicadangkan secara berkala karena tidak tersimpan di Git:
1. **Database MySQL** (data pendaftar, nilai, ranking, konten website, pengaturan).
2. **Folder berkas pendaftar & media upload:**
   - `storage/app/private/` (berkas sensitif pendaftar: CV, KTP, KK, Ijazah, Transkrip)
   - `storage/app/public/` (foto alumni, foto staf, gambar hero & header halaman)

---

## 1. Backup Database MySQL

### Melalui Command Line / SSH (Disarankan — Bisa Dijadwalkan via Cron)
```bash
mysqldump -u NAMA_USER_DB -p NAMA_DATABASE | gzip > backup-db-$(date +%Y%m%d-%H%M).sql.gz
```
### Melalui phpMyAdmin (Shared Hosting / cPanel)
1. Buka **phpMyAdmin** → pilih database `hikari_manpower`.
2. Klik tab **Export** → pilih metode **Quick** dan format **SQL** → klik **Go / Ekspor**.
3. Simpan file `.sql` di tempat aman (terenkripsi / penyimpanan cloud terpisah).

---

## 2. Backup Berkas Privat & Upload (`storage/app/`)

### Melalui SSH / Terminal Linux
```bash
tar -czf backup-storage-$(date +%Y%m%d-%H%M).tar.gz storage/app/private storage/app/public
```
### Melalui File Manager cPanel / FTP
- Kompres folder `storage/app/private` dan `storage/app/public` menjadi arsip `.zip`, unduh, lalu **hapus file arsip `.zip` dari server** agar tidak tertinggal di folder yang bisa diakses publik.

---

## 3. Jadwal & Keamanan Penyimpanan Backup
- **Frekuensi disarankan:**
  - **Harian** selama masa pendaftaran angkatan sedang dibuka (`status = open`).
  - **Mingguan** di luar masa pendaftaran.
  - **Wajib sebelum** menjalankan update kode atau `php artisan migrate`.
- **Keamanan data pribadi:** karena `storage/app/private` berisi salinan KTP dan KK pendaftar, simpan file backup di lokasi terpisah yang dilindungi password / akses terbatas (hanya Admin LPK), dan **jangan pernah** menyimpan file backup di dalam folder `public/` atau mengunggahnya ke repository Git.

---

## 4. Pemulihan (Restore) Singkat
- **Database:**
  ```bash
  gunzip < backup-db-YYYYMMDD-HHMM.sql.gz | mysql -u NAMA_USER_DB -p NAMA_DATABASE
  ```
- **Berkas storage:**
  ```bash
  tar -xzf backup-storage-YYYYMMDD-HHMM.tar.gz -C /path/ke/proyek
  php artisan storage:link
  ```
