# Panduan Pengujian Manual (Black Box) — Langkah 5

## Persiapan Data Dummy (Opsional)
Jalankan perintah berikut untuk menambahkan 2 pendaftar dummy siap pakai di `/cek-status` dan `/admin/applicants`:
```bash
php artisan db:seed --class=DummyApplicantSeeder
```
- **Lolos Filter:** Kode `HMP-2026-9001`, Tanggal Lahir `2002-05-15`
- **Usia > 30 Tahun (Tidak Memenuhi Syarat):** Kode `HMP-2026-9002`, Tanggal Lahir `1992-03-10`

## Skenario Pengujian
1. **Pendaftaran Lolos Filter (`/daftar`)**
   - Isi usia antara 18–30 tahun, pendidikan minimal SMA/SMK, semua pernyataan kesehatan **Tidak**, unggah 5 berkas PDF/JPG/PNG (≤ 2 MB), centang persetujuan data pribadi, lalu kirim.
   - Harapan: muncul kode pendaftaran `HMP-TAHUN-XXXX`, status **Lolos Filter**, dan pesan bahwa admin akan menghubungi lewat WhatsApp.
2. **Pendaftaran Gugur Filter (Usia > 30 Tahun / Pendidikan `smp_below` / Kesehatan `Ya`)**
   - Uji mendaftar dengan tanggal lahir usia > 30 tahun → status tersimpan `ineligible`, pesan di layar sopan & netral, dan muncul rekomendasi ke halaman info **Job Matching**.
   - Uji salah satu pernyataan kesehatan bernilai **Ya** → status tersimpan `ineligible`, pesan di layar netral tanpa menyebut detail penyakit, dan alasan tercatat di `/admin/applicants`.
3. **Pendaftaran Ganda (NIK Sama di Angkatan yang Sama)**
   - Daftar ulang memakai NIK yang sama pada angkatan `open` yang sama → ditolak dengan pesan error spesifik berbahasa Indonesia.
4. **Berkas Privat & Akses Admin/HR**
   - Buka `/admin/applicants` sebagai Admin atau HR → lihat detail pendaftar → klik **Lihat** dan **Unduh** pada berkas (berkas tersimpan di `storage/app/private/applicants/...`, tidak dapat diakses dari URL publik `/storage/...`).
5. **Angkatan Ditutup**
   - Ubah status angkatan di `/admin/batches` menjadi **Ditutup** → buka `/daftar` → tampil pesan **"Pendaftaran belum dibuka"** tanpa form.
6. **Cek Status (`/cek-status`)**
   - Masukkan kode `HMP-2026-9001` + tanggal lahir `2002-05-15` → tampil nama samar (`Rizky P***`), program, dan timeline status.
   - Masukkan kode salah atau tanggal lahir salah → pesan error netral yang tidak membocorkan field mana yang salah.
7. **Rate Limit**
   - Kirim form `/cek-status` lebih dari 10 kali dalam 1 menit (atau `/daftar` lebih dari 5 kali dalam 1 menit) → sistem merespons `429 Too Many Requests`.
8. **Navigasi Tombol Per Langkah & Proteksi Enter (`/daftar`)**
   - Langkah 1: hanya tampil tombol **Lanjut**; tekan **Enter** di kolom input → form tidak terkirim.
   - Langkah 2, 3, dan 4: hanya tampil **Sebelumnya** dan **Lanjut**; klik **Sebelumnya** lalu **Lanjut** → seluruh data yang sudah diisi tetap utuh.
   - Langkah 5: hanya tampil **Sebelumnya** dan **Kirim Pendaftaran** (tidak ada tombol **Lanjut**).
9. **Indikator Loading & Cegah Submit Ganda (`/daftar`)**
   - Klik **Lanjut** → tombol menampilkan spinner + *"Memproses..."* dan nonaktif sementara hingga validasi/perpindahan langkah selesai.
   - Pada Langkah 5, centang persetujuan lalu klik **Kirim Pendaftaran** → muncul overlay layar penuh semi-transparan dengan spinner, pesan *"Mengirim data pendaftaran, mohon tunggu dan jangan tutup halaman ini..."*, serta penekanan waktu unggah berkas di jaringan HP; seluruh tombol dinonaktifkan agar tidak bisa diklik ganda.
   - Jika terjadi error validasi server (mis. NIK ganda) → halaman memuat ulang tanpa overlay, tombol kembali aktif, dan langsung diarahkan ke langkah yang bermasalah.
