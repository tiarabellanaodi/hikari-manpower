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

---

## Skenario Pengujian Langkah 6 (Input Nilai, Ranking SAW, Ekspor Excel, & Hak Akses HR)

### Persiapan Data Uji SAW
```bash
php artisan db:seed --class=DummySawSeeder
```
*(Opsional: ubah kuota angkatan dummy di `/admin/batches` menjadi `5` agar garis pemisah batas kuota terlihat jelas antara peringkat #5 dan #6.)*

10. **Input Nilai HR & Validasi Rentang (`/admin/score-input`)**
    - Login sebagai **Admin** atau **HR** → buka **Seleksi SAW → Input Nilai** → pilih angkatan dummy.
    - Pastikan hanya pendaftar berstatus `passed_filter` yang tampil (8 pendaftar lengkap berstatus **Lengkap**, 1 pendaftar `HMP-2026-8011` berstatus **Belum lengkap**; 2 pendaftar `ineligible` dan 1 pendaftar `rejected` MCU tidak tampil).
    - Coba isi nilai Psikotes di luar rentang (mis. `120`) lalu klik **Simpan** → ditolak dengan notifikasi error rentang nilai.
    - Ubah nilai salah satu pendaftar setelah ranking pernah dihitung → banner **"Ranking Perlu Dihitung Ulang"** muncul.
11. **MCU "Tidak Layak" Menggugurkan Pendaftar (`/admin/score-input`)**
    - Pilih **"Tidak layak (Gugur)"** pada kolom MCU untuk salah satu pendaftar lalu klik **Simpan**.
    - Harapan: muncul pop-up konfirmasi; setelah dikonfirmasi, pendaftar hilang dari daftar Input Nilai, status berubah menjadi **Ditolak** dengan `admin_notes = "Tidak layak MCU"` di `/admin/applicants`, dan tidak ikut perankingan SAW.
12. **Perankingan SAW & Validasi Total Bobot 100% (`/admin/saw-ranking`)**
    - Ubah salah satu bobot di `/admin/criteria` (login Admin) sehingga total ≠ 100% → buka `/admin/saw-ranking` → muncul peringatan merah dan tombol **Hitung Ranking** nonaktif / ditolak.
    - Kembalikan total bobot ke 100% → klik **Hitung Ranking** → tampil 4 tabel: **Hasil Peringkat** (dengan garis batas kuota), **Matriks Keputusan (X)**, **Matriks Normalisasi (R)**, dan **Bobot & Kriteria**, plus **waktu terakhir dihitung**.
    - Cocokkan skor `HMP-2026-8001` s.d. `HMP-2026-8005` dengan perhitungan manual di `docs/contoh-saw.md` (harus identik hingga 6 desimal).
    - Pastikan `HMP-2026-8011` (belum lengkap), `HMP-2026-8009`/`8010` (`ineligible`), dan `HMP-2026-8012` (`Tidak layak MCU`) tidak muncul di tabel ranking.
13. **Keputusan Akhir & Catatan Admin/HR (`/admin/saw-ranking`)**
    - Uji tombol **Terima** / **Tolak** pada satu baris serta isi catatan admin → status dan catatan tersimpan.
    - Uji tombol **Pilih Semua Dalam Kuota** → isi catatan massal → klik **Tandai Diterima** → seluruh peserta terpilih berubah status menjadi `accepted` (cek juga di `/cek-status` bahwa status pendaftar berubah menjadi **Diterima**).
14. **Ekspor Excel (Daftar Pendaftar & Hasil Ranking SAW)**
    - Di `/admin/applicants`, pasang filter (mis. angkatan / program / status) lalu klik **Ekspor Excel** → file `.xlsx` terunduh tanpa error 500, berisi sheet `Daftar Pendaftar`, kolom **NIK (Disamarkan)** hanya menampilkan 4 digit terakhir (format `************XXXX`), dan tidak ada kolom atau tautan berkas KTP/KK.
    - Di `/admin/saw-ranking`, klik **Ekspor Ranking Excel** → file `.xlsx` terunduh tanpa error 500, berisi 4 sheet terpisah: `Skor Akhir & Peringkat`, `Matriks Keputusan (X)`, `Matriks Normalisasi (R)`, dan `Bobot & Kriteria`; nilai usia berupa bilangan bulat tahun, NIK tersamarkan, tanpa data KTP/KK, dan skor akhir cocok dengan tabel di layar serta rumus Excel di `docs/contoh-saw.md`.
15. **Pembatasan Hak Akses Role HR**
    - Login sebagai **HR** (`hr@hikari.test` / `password`) → pastikan sidebar hanya menampilkan **Pendaftar**, **Input Nilai**, dan **Ranking SAW** (HR dapat melihat detail pendaftar, mengunduh berkas privat, mengisi nilai, menghitung ranking, mengubah keputusan, dan mengekspor Excel).
    - Coba akses langsung `/admin/criteria`, `/admin/site-settings`, `/admin/programs`, `/admin/batches`, `/admin/staff-members` sebagai HR → seluruhnya ditolak (`403 Forbidden`).
16. **Akses Cek Status dari Beranda & Tampilan Hasil `/cek-status`**
    - Buka `/` (Beranda) → pastikan di hero terdapat tombol **Daftar Sekarang** (merah) sejajar dengan **Cek Status Pendaftaran** (outline putih) dan di bagian bawah sebelum ajakan daftar terdapat kotak *"Sudah mendaftar? Cek status pendaftaran Anda"* dengan tombol menuju `/cek-status`; cek di layar HP agar tombol bertumpuk rapi.
    - Di `/cek-status`, tekan tombol **Cek Status** → tombol berubah menjadi spinner + *"Memeriksa..."* dan nonaktif sementara.
    - Saat hasil ditemukan → banner status besar (ikon + judul besar + teks penjelasan ≥ 16px) tampil di paling atas di atas form pencarian, halaman otomatis menggulir halus ke banner tanpa tertutup navbar, dan tombol form di bawahnya berbunyi **Cek Pendaftaran Lain**.
    - Uji warna/ikon banner pada beberapa status (mis. `passed_filter` biru navy, `ineligible` oranye dengan link Job Matching untuk usia > 30, `accepted` hijau, `rejected` merah gelap lembut).
    - Saat data tidak ditemukan → pesan error netral tampil jelas di atas form dan halaman otomatis menggulir ke pesan tersebut.

---

## Skenario Pengujian Langkah 7A (SEO Dasar)
17. **Meta Tag, Canonical, Open Graph, & Noindex (View Source)**
    - Buka `/` lalu tekan `Ctrl+U` (View Page Source): pastikan `<html lang="id">`, `<title>Beranda | LPK Hikari Man Power</title>`, `<meta name="description">`, `<link rel="canonical">`, `<meta name="robots" content="index, follow">`, tag `og:*` (`og:locale="id_ID"`, `og:image`), `twitter:card`, dan `<script type="application/ld+json">` bertipe `EducationalOrganization`.
    - Buka `/program/magang` lalu View Source: pastikan `description` berasal dari `short_description` program dan terdapat JSON-LD `BreadcrumbList`.
    - Buka `/cek-status`, `/daftar/hasil`, dan `/admin/login` lalu View Source: pastikan terdapat `<meta name="robots" content="noindex, nofollow">`.
18. **Sitemap & Robots.txt**
    - Jalankan `php artisan sitemap:generate`, lalu buka `/sitemap.xml` → pastikan seluruh halaman publik dan detail program aktif muncul, dan **tidak ada** `/admin`, `/daftar/hasil`, atau `/cek-status`.
    - Buka `/robots.txt` → pastikan memuat `Disallow: /admin`, `Disallow: /storage/private`, dan baris `Sitemap:`.

---

## Skenario Pengujian Animasi Ringan & Slider Alumni Beranda
19. **Scroll Reveal, Hero/Page-Hero Entrance, & `prefers-reduced-motion`**
    - Buka `/` serta seluruh halaman dalam (`/profil`, `/program`, `/program/magang`, `/alumni`, `/syarat`, `/alur`, `/biaya`, `/faq`, `/kontak`) → pastikan header (`page-hero` & hero beranda) menampilkan transisi halus gambar latar dan elemen teks muncul berurutan setiap kali halaman dibuka tanpa kedipan, lalu bagian konten di bawahnya muncul halus dengan `data-reveal` saat digulir.
    - Aktifkan simulasi `prefers-reduced-motion: reduce` di DevTools browser → muat ulang halaman → seluruh konten langsung tampil tanpa animasi.
    - Nonaktifkan JavaScript di DevTools → muat ulang halaman → seluruh konten tetap tampil penuh (tidak ada elemen tersembunyi).
    - Buka `/daftar`, `/daftar/hasil`, `/cek-status`, dan `/admin` → pastikan tidak ada animasi header maupun scroll-reveal yang mengganggu.
20. **Slider Alumni Beranda (`/`) vs Grid `/alumni`**
    - Buka `/` di ukuran HP (`~390px`) → kartu alumni dapat digeser dengan jari (`scroll-snap`), lebar ~85% sehingga kartu berikutnya sedikit terlihat, scrollbar tidak tampak, dan di ujung terdapat kartu **"Lihat Semua Alumni"** menuju `/alumni`.
    - Buka `/` di ukuran tablet (~768px: 2 kartu) dan laptop (~1280px: 3 kartu) → tombol panah kiri/kanan tampil (panah kiri nonaktif di awal, panah kanan nonaktif di ujung), titik posisi berpindah mengikuti slide aktif, dan tombol panah keyboard (`ArrowLeft`/`ArrowRight`) berfungsi saat slider difokuskan. Pastikan tidak ada autoplay.
    - Buka `/alumni` → pastikan tetap berbentuk grid biasa (bukan slider) dengan filter per program.
