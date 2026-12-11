# KONTEKS PROYEK
Website informasi dan sistem pendaftaran peserta untuk **LPK Hikari Man Power** (Purwakarta, Jawa Barat), dengan seleksi awal otomatis memakai metode **Simple Additive Weighting (SAW)**.
Judul skripsi: *Rancang Bangun Website Informasi dan Sistem Pendaftaran Peserta Berbasis Web dengan Metode Simple Additive Weighting (SAW) pada LPK Hikari Man Power*.
Ini proyek skripsi, jadi kode harus rapi, sederhana, mudah dibaca, dan mudah dijelaskan di sidang. Hindari over-engineering.

Tentang LPK: berdiri 2019, berstatus Sending Organization (SO) sejak 2020, satu-satunya LPK pemberangkatan ke Jepang berstatus SO di Purwakarta (pelatihan dan keberangkatan satu pintu). Pelatihan 6 bulan di asrama, penerimaan 2 kali setahun, kapasitas rata-rata 20 orang per angkatan.

Masalah yang diselesaikan:
- LPK belum punya website dan pendaftaran daring (selama ini lewat Facebook, Instagram, TikTok, door to door via BKK sekolah, dan WhatsApp).
- Calon peserta sering salah paham soal biaya dan proses.
- Banyak calon gugur setelah sosialisasi (dari 15-25 menjadi 8-10 orang), karena biaya atau kriteria kesehatan.
- LPK sulit ditemukan lewat pencarian Google.

# TEKNOLOGI (JANGAN DIGANTI)
- PHP 8.4, Laravel (versi stabil terbaru), Blade
- Filament untuk panel admin di `/admin` (berjalan di atas Livewire dan Alpine.js, ini wajar)
- MySQL (Laragon, Windows)
- Tailwind CSS + Vite
- Composer, npm, Git
- Package yang diizinkan: `spatie/laravel-sluggable`, `intervention/image`, `maatwebsite/excel`, `spatie/laravel-sitemap` (atau sitemap buatan sendiri)
- DILARANG: React, Vue, Astro, atau frontend framework terpisah. Package lain hanya boleh dipasang setelah bertanya kepada saya.
- Sebelum install, cek kompatibilitas versi PHP, Laravel, dan Filament, lalu laporkan nomor versi pastinya (untuk dicatat di skripsi).

# ATURAN BISNIS
Program yang bisa didaftar lewat website: **Magang, Tokutei Ginou (TG), Engineering**.
**Job matching hanya halaman informasi**, tidak ada form pendaftaran (syaratnya sudah memiliki sertifikasi bahasa dan bidang).

## Tahap 1: Filter otomatis saat mendaftar
- Usia **18-30 tahun** (dihitung dari tanggal lahir, berlaku untuk semua program). Jika di atas 30 tahun, tampilkan pesan sopan dan arahkan ke halaman info job matching.
- Pendidikan minimal setara SMA (SMA, SMK, paket C, D3, S1).
- Kesehatan: calon mengisi pernyataan. Gugur jika ada riwayat penyakit menular tak tersembuhkan (HIV, TBC, hepatitis), penyakit berat (jantung, kanker), patah tulang yang tidak dapat disembuhkan, atau buta warna (parsial maupun total).
- Pendaftar yang tidak lolos ditandai "tidak memenuhi syarat" beserta alasannya, dan tidak masuk perankingan.
- Catatan: hasil filter kesehatan hanyalah penyaringan awal berdasarkan pernyataan. MCU resmi tetap dilakukan LPK di luar sistem.

## Tahap 2: Perankingan SAW (untuk yang lolos filter, per angkatan)
- Normalisasi: benefit `r = x / max(x)`; cost `r = min(x) / x`.
- Skor akhir: `V = Σ (bobot × r)`.
- Kriteria, tipe (benefit/cost), skala nilai, dan bobot **BELUM final** (menunggu HR LPK). Simpan di tabel database yang dapat diubah dari panel admin, JANGAN hardcode. Validasi total bobot = 100%.
- Isi awal (seeder) hanya contoh, beri komentar `CONTOH, MENUNGGU KONFIRMASI HR` (5 kriteria aktif, total bobot 100%): `C1` Pendidikan (benefit, 10%, auto), `C2` Psikotes (benefit, 15%, manual), `C3` Wawancara (benefit, 15%, manual), `C4` Usia (cost, 25%, auto), dan `C5` MCU (benefit, 35%, manual; skala 3–5, hasil "Tidak layak" otomatis menggugurkan pendaftar dengan status `rejected` dan catatan `"Tidak layak MCU"`). Pelaksanaan MCU resmi tetap dilakukan LPK di luar sistem.
- Logika SAW ditulis dalam satu service class terpisah (`app/Services/SawService.php`), tanpa dicampur dengan controller.
- Hasil ranking harus menampilkan matriks keputusan, matriks normalisasi, dan skor akhir supaya bisa dibandingkan dengan hitungan manual.
- Ranking dihitung per angkatan, dengan penanda batas kuota.

# FITUR
**Publik:** beranda, profil LPK beserta daftar staf/Tim Kami (`/profil`), halaman program (Magang, TG, Engineering, serta Job Matching sebagai info), halaman alumni/testimoni (`/alumni`, dengan filter per program, konten dari admin), syarat, alur pendaftaran, informasi biaya (diisi dari admin), FAQ, form pendaftaran, upload berkas (CV, KTP, KK, ijazah, transkrip nilai), cek status pendaftaran (kode pendaftaran + tanggal lahir), tombol WhatsApp (link `wa.me`), tautan Facebook/Instagram/TikTok, dan status buka/tutup pendaftaran per angkatan.

**Admin (`/admin`, Filament):** kelola konten (profil, program, FAQ, biaya, alumni, staf/`staff_members`, gambar hero beranda & gambar header halaman publik di Pengaturan Situs), kelola angkatan (kuota, tanggal, status buka/tutup), kelola pendaftar dan berkas, input nilai, kelola kriteria dan bobot SAW, tombol hitung ranking, ekspor pendaftar dan ranking ke Excel.

**Role:** Admin (akses penuh) dan HR (pendaftar, nilai, ranking, ekspor; tanpa pengaturan sistem dan pengguna).

# KEAMANAN DAN NON-FUNGSIONAL
- Berkas KTP/KK disimpan di storage **privat** (bukan public), hanya bisa diunduh admin/HR yang login.
- Validasi tipe dan ukuran file, checkbox persetujuan data pribadi, honeypot dan rate limit antispam.
- Mobile-first, tampilan responsif.
- SEO dasar: meta tag, Open Graph, `sitemap.xml`, `robots.txt`, slug rapi (`spatie/laravel-sluggable`).
- Teks antarmuka dalam Bahasa Indonesia. Nama class, variabel, dan tabel dalam Bahasa Inggris. Komentar singkat dalam Bahasa Indonesia.
- Nomor kontak, alamat, dan link media sosial diambil dari pengaturan situs di database, jangan hardcode.

# DESAIN UI (IKUTI KONSISTEN DI SEMUA HALAMAN)
Karakter: profesional, terpercaya, hangat, dengan nuansa Jepang yang halus (bersih, banyak ruang putih). Target pengguna: lulusan SMK/SMA berusia 18-30 tahun yang mengakses dari HP, jadi teks harus jelas dan mudah dipahami.

Identitas visual mengikuti Instagram LPK: merah, biru navy, putih, dengan motif lingkaran merah ala matahari Jepang (gunakan satu atau dua kali saja sebagai dekorasi, jangan berlebihan).

Warna (simpan sebagai tema Tailwind / CSS variables di satu tempat, jangan hardcode di halaman). Nilai hex adalah perkiraan dan akan diganti setelah saya ambil dari logo asli:
- primary (merah): `#C8102E`, hanya untuk tombol CTA dan aksen penting
- secondary (navy): `#1E3A8A`, untuk navbar, judul, kartu
- navy-dark: `#0F2557`, untuk footer dan hero
- surface: `#F1F5F9`, latar section selang-seling
- teks isi: `#1F2937`
- status: sukses `#16A34A`, menunggu `#F59E0B`, ditolak memakai merah gelap
- Jangan menaruh teks merah di atas latar navy.

Tipografi: satu font sans-serif bersih (Inter atau Poppins), hierarki jelas, ukuran isi minimal 16px di HP.

Struktur halaman:
- Navbar: logo, Beranda, Profil, Program, Alumni, dropdown Informasi (Syarat, Alur Pendaftaran, Biaya, FAQ), Kontak, tombol "Daftar Sekarang" (hamburger di HP).
- Beranda berurutan: hero (judul, kalimat singkat, tombol Daftar dan WhatsApp), keunggulan (status SO, satu pintu), program, alur pendaftaran per langkah, biaya ringkas, alumni/testimoni, FAQ ringkas, ajakan daftar, footer (alamat, kontak, medsos).
- Form pendaftaran multi-langkah (data diri, pendidikan, kesehatan, upload berkas, konfirmasi) dengan indikator progres.
- Halaman status pendaftaran berbentuk timeline sederhana.

Komponen konsisten, dibuat sebagai Blade component yang dipakai ulang: tombol, kartu program, accordion FAQ, badge status, alert sukses/error.
Aksesibilitas dasar: label form jelas, pesan error spesifik berbahasa Indonesia, tombol cukup besar untuk disentuh, gambar punya teks alt.
Aset: logo dan foto resmi LPK akan saya sediakan. Jika belum ada, pakai placeholder yang jelas dan jangan memakai gambar berhak cipta dari internet.

# PENGUJIAN
Hanya **black box testing dan UAT** (dilakukan manual oleh saya). Jangan menulis automated test kecuali saya minta. Sediakan seeder data dummy yang dilabeli dummy untuk keperluan pengujian.

# CARA KERJA
1. Kerjakan HANYA tahap yang saya minta. Jangan melompat atau menambah fitur di luar daftar ini.
2. Kalau ada yang ambigu, tanya dulu (maksimal 3 pertanyaan).
3. Jelaskan singkat apa yang diubah dan cara menjalankannya (perintah artisan/npm).
4. Jangan mengarang data nyata (harga, kontak, nama). Gunakan data dummy yang jelas dilabeli dummy.
5. Di akhir tiap tahap, sebutkan file yang dibuat/diubah dan saran pesan commit Git.
6. Jika saya meminta sesuatu yang bertentangan dengan file ini, ingatkan saya terlebih dahulu.
