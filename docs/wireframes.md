# Wireframe Teks — Website Publik LPK Hikari Man Power

Dokumen ini menjadi acuan tata letak sebelum membangun halaman publik final pada Langkah 4B. Seluruh halaman memakai layout dasar `x-layouts.public` (**Navbar Navy `#1E3A8A`** di atas dan **Footer Navy Dark `#0F2557`** di bawah), tipografi **Inter** (isi minimal `16px` di HP), serta aturan kontras **tidak menaruh teks merah di atas latar navy**.

---

## 1. Beranda (`/`)

1. **Navbar (Sticky, `bg-secondary`)**
   - Kiri: Logo `public/images/logo.png` + nama LPK Hikari Man Power.
   - Kanan (Desktop): Beranda | Program | Alur | Biaya | FAQ | Kontak | Tombol CTA `Daftar Sekarang` (`primary`).
   - Mobile: Tombol hamburger membuka menu vertikal + tombol `Daftar Sekarang` lebar penuh.
2. **Hero Section (`bg-navy-dark`, dekorasi 1 lingkaran merah halus)**
   - Badge status pendaftaran angkatan aktif (misal: *"Pendaftaran Angkatan 2026 Dibuka"* / *"Ditutup"*).
   - Judul utama (H1) + subjudul singkat tentang LPK berstatus Sending Organization (SO) satu pintu di Purwakarta.
   - 2 tombol aksi: `Daftar Sekarang` (`primary`) dan `Tanya via WhatsApp` (`outline-light`, link `wa.me` dari pengaturan situs).
3. **Keunggulan LPK (`bg-white`)**
   - 3–4 kartu ringkas: Berstatus SO sejak 2020, Pelatihan & Pemberangkatan Satu Pintu, Pelatihan 6 Bulan di Asrama, Penerimaan Terstruktur (±20 peserta/angkatan).
4. **Program Pelatihan (`bg-surface`)**
   - Grid 2x2 (1 kolom di HP) memakai `x-ui.program-card`: **Magang**, **Tokutei Ginou (TG)**, **Engineering** (dengan tombol Detail + Daftar), dan **Job Matching** (badge *Halaman Informasi*, tombol Detail saja).
5. **Alur Pendaftaran (`bg-white`)**
   - Daftar langkah bernomor 1–5 (Isi Form & Upload Berkas → Filter Otomatis Tahap 1 → Psikotes & Wawancara di LPK → Perankingan SAW & Pengumuman → Pelatihan Asrama 6 Bulan & Pemberangkatan).
6. **Informasi Biaya Ringkas (`bg-surface`)**
   - Ringkasan transparan dari pengaturan situs (`cost_info`) + tombol ke halaman/detail biaya lengkap atau konsultasi WhatsApp.
7. **Alumni & Testimoni (`bg-white`)**
   - Grid kartu testimoni (foto, nama alumni, program, angkatan, penempatan Jepang, kutipan) dari database admin.
8. **FAQ Ringkas (`bg-surface`)**
   - 4–5 pertanyaan paling sering memakai `x-ui.faq-accordion` + tautan ke halaman FAQ lengkap.
9. **Ajakan Daftar / CTA Penutup (`bg-navy-dark`)**
   - Kalimat ajakan singkat + tombol `Daftar Sekarang` (`primary`) dan `Cek Status Pendaftaran` (`outline-light`).
10. **Footer (`bg-navy-dark`)**
    - Identitas LPK, tautan cepat, alamat, kontak WA/email, jam operasional, dan tautan Facebook/Instagram/TikTok dari `SiteSetting`.

---

## 2. Halaman Program (`/program` & `/program/{slug}`)

### A. Daftar Program (`/program`)
1. **Header Halaman (`bg-navy-dark`)**: Judul *"Program Pelatihan & Penyaluran"*, ringkasan singkat, status angkatan saat ini.
2. **Grid Program (`bg-white`)**: 4 kartu `x-ui.program-card` (Magang, TG, Engineering, Job Matching).
3. **Ringkasan Syarat Umum (`bg-surface`)**: Usia 18–30 tahun, pendidikan minimal setara SMA, pernyataan kesehatan awal (+ catatan MCU resmi dilakukan LPK di luar sistem).

### B. Detail Program (`/program/{slug}`)
1. **Header Program (`bg-navy-dark`)**: Breadcrumb, badge (*Pendaftaran Online* atau *Halaman Informasi*), nama program, durasi pelatihan.
2. **Konten Utama 2 Kolom (1 kolom di HP, `bg-white`)**:
   - Kolom kiri (2/3): Deskripsi lengkap program & daftar persyaratan resmi.
   - Kolom kanan (1/3, kartu ringkasan `bg-surface`): Durasi, status pendaftaran angkatan, tombol `Daftar Program Ini` (`primary`, hanya tampil jika `is_registrable = true`; untuk **Job Matching**, tampilkan info syarat sertifikasi bahasa & bidang + tombol `Hubungi LPK via WhatsApp`).

---

## 3. Form Pendaftaran Multi-Langkah (`/daftar`)

1. **Header & Indikator Progres (`bg-navy-dark` + bar progres `bg-surface`)**
   - Menampilkan info angkatan yang sedang dibuka (atau `x-ui.alert` jika pendaftaran sedang ditutup).
   - Indikator progres 5 langkah yang jelas di HP & desktop:
     - **Langkah 1: Data Diri** (Program yang dipilih, Nama Lengkap, NIK 16 digit, Jenis Kelamin, Tempat & Tanggal Lahir, Nomor WhatsApp, Email opsional, Domisili, Alamat Lengkap).
     - **Langkah 2: Pendidikan** (Jenjang Pendidikan, Jurusan, Nama Sekolah/Kampus, Tahun Lulus).
     - **Langkah 3: Pernyataan Kesehatan Awal** (4 pertanyaan ya/tidak: penyakit menular tak tersembuhkan, penyakit berat, patah tulang tidak dapat disembuhkan, buta warna; catatan kesehatan opsional; kotak peringatan bahwa ini penyaringan awal dan MCU resmi tetap dilakukan LPK di luar sistem).
     - **Langkah 4: Upload Berkas** (CV, KTP, KK, Ijazah, Transkrip Nilai — dengan keterangan tipe file, batas ukuran, dan informasi bahwa berkas disimpan di storage privat).
     - **Langkah 5: Konfirmasi & Persetujuan** (Ringkasan isian, checkbox persetujuan penggunaan data pribadi, field honeypot tersembunyi, tombol `Kirim Pendaftaran`).
2. **Navigasi Langkah**: Tombol `Sebelumnya` (`outline`) dan `Lanjut` (`secondary`), lalu `Kirim Pendaftaran` (`primary`) pada langkah terakhir.
3. **Halaman Hasil Setelah Submit**:
   - Jika **Lolos Filter Tahap 1**: `x-ui.alert` sukses + **Kode Pendaftaran** yang mudah disalin + instruksi langkah berikutnya (psikotes & wawancara) + tombol `Cek Status Pendaftaran`.
   - Jika **Tidak Lolos Filter Tahap 1**: `x-ui.alert` error sopan + alasan spesifik (`filter_reason`); khusus bila usia > 30 tahun, tampilkan tautan ke halaman info **Job Matching**.

---

## 4. Cek Status Pendaftaran (`/cek-status`)

1. **Header Halaman (`bg-navy-dark`)**: Judul *"Cek Status Pendaftaran"* dan petunjuk singkat.
2. **Form Pencarian (`bg-white`, kartu terpusat max-w-xl)**:
   - Input `Kode Pendaftaran` + input `Tanggal Lahir` (`x-ui.input`), tombol `Cek Status` (`primary`).
   - Alert error Bahasa Indonesia jika kombinasi kode & tanggal lahir tidak ditemukan.
3. **Kartu Hasil & Timeline Sederhana (`bg-surface`)** (tampil setelah data ditemukan):
   - Ringkasan pendaftar: Nama, Kode Pendaftaran, Program, Angkatan, dan `x-ui.badge` status saat ini.
   - **Timeline vertikal sederhana**:
     1. *Pendaftaran Diterima* (selesai)
     2. *Filter Administrasi & Kesehatan Awal* (selesai / gugur beserta `filter_reason` jika `ineligible`)
     3. *Penilaian & Perankingan SAW* (menunggu / selesai)
     4. *Hasil Seleksi Akhir* (`Diterima` / `Ditolak` / `Menunggu Pengumuman`)
   - Catatan tambahan dari HR/Admin (`admin_notes`, jika ada) + tombol bantuan WhatsApp LPK.
