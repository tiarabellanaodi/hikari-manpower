# Panduan SEO Dasar & Deployment — LPK Hikari Man Power

Dokumen ini menjelaskan langkah praktis agar website **LPK Hikari Man Power** mudah ditemukan di pencarian Google setelah website online dengan domain resmi.

---

## 1. Apa yang Sudah Disiapkan di Aplikasi
- **Meta Tag Unik per Halaman:** `<title>` berformat `Judul Halaman | LPK Hikari Man Power`, `<meta name="description">` (maksimal ~160 karakter), `<link rel="canonical">`, dan `<meta name="robots">`.
- **Noindex Otomatis:** halaman `/daftar/hasil`, `/cek-status`, `/style-guide`, dan seluruh panel `/admin` sudah diberi `noindex, nofollow`.
- **Open Graph & Twitter Card:** `og:title`, `og:description`, `og:type`, `og:url`, `og:image`, `og:locale` (`id_ID`), dan Twitter Card agar tampilan rapi saat tautan dibagikan ke WhatsApp, Facebook, atau media sosial lain.
- **Structured Data (JSON-LD):**
  - `EducationalOrganization` di Beranda (mengambil nama, alamat, kontak, dan tautan media sosial dari `site_settings`).
  - `BreadcrumbList` pada seluruh halaman dalam.
- **Sitemap & Robots:**
  - Perintah `php artisan sitemap:generate` menghasilkan `public/sitemap.xml` berisi halaman publik dan detail program aktif (tanpa `/admin`, `/daftar/hasil`, dan `/cek-status`).
  - `public/robots.txt` mengizinkan halaman publik, melarang `/admin`, `/storage/private`, `/daftar/hasil`, `/cek-status`, serta menunjuk ke `sitemap.xml`.
- **Performa & Aksesibilitas Gambar:** `lang="id"`, seluruh gambar memiliki `alt`, dan gambar non-hero memakai `loading="lazy"`.

---

## 2. Cara Mendaftarkan Website ke Google Search Console
1. Pastikan website sudah online di domain produksi dengan **HTTPS** (mis. `https://lpkhikarimanpower.id`) dan `APP_URL` di `.env` sudah diisi domain produksi tersebut.
2. Buka [Google Search Console](https://search.google.com/search-console) dan login memakai akun Google resmi LPK.
3. Pilih **Tambahkan Properti (Add Property)**:
   - Disarankan memilih **Domain** (memverifikasi lewat DNS TXT record di penyedia domain/hosting) atau **URL Prefix** (memverifikasi lewat file HTML di folder `public/` atau tag meta).
4. Klik **Verifikasi** hingga status properti aktif.

---

## 3. Cara Mengirim Sitemap (`sitemap.xml`)
1. Setelah `APP_URL` di server produksi diisi domain asli, jalankan perintah berikut di server agar URL di dalam `sitemap.xml` memakai domain produksi:
   ```bash
   php artisan sitemap:generate
   ```
2. Pastikan `https://domain-anda.com/sitemap.xml` bisa dibuka di browser dan menampilkan daftar URL yang benar.
3. Perbarui baris `Sitemap:` di `public/robots.txt` agar memakai URL domain produksi (`https://domain-anda.com/sitemap.xml`).
4. Di Google Search Console, buka menu **Peta Situs (Sitemaps)** → ketik `sitemap.xml` → klik **Kirim (Submit)**.
5. Jalankan ulang `php artisan sitemap:generate` setiap kali ada program baru yang ditambahkan atau slug program berubah (atau jadwalkan harian lewat cron/scheduler Laravel).

---

## 4. Checklist SEO Setelah Deploy
- [ ] `APP_URL` di `.env` produksi sudah memakai `https://` dan domain asli (bukan `localhost` atau `.test`).
- [ ] `APP_ENV=production` dan `APP_DEBUG=false`.
- [ ] Jalankan `php artisan sitemap:generate` di server produksi dan cek `/sitemap.xml`.
- [ ] Perbarui URL `Sitemap:` pada `public/robots.txt` sesuai domain produksi, lalu cek `/robots.txt`.
- [ ] Ganti seluruh data `[DUMMY]` di `/admin/site-settings` (kontak, alamat, medsos, profil, biaya, gambar hero) agar informasi di Google & JSON-LD sesuai data resmi LPK.
- [ ] Uji rich snippets & JSON-LD di [Google Rich Results Test](https://search.google.com/test/rich-results).
- [ ] Uji pratinjau link (Open Graph) dengan membagikan URL beranda ke WhatsApp atau Facebook Sharing Debugger.
- [ ] Minta pengindeksan awal halaman utama (`/`) melalui menu **Inspeksi URL** di Google Search Console.
