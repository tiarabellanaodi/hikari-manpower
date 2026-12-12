<x-layouts.public title="Panduan Desain (Style Guide)" description="Panduan warna, tipografi, dan komponen UI LPK Hikari Man Power." :noindex="true">
    {{-- Header Style Guide (Navy Dark + 1 dekorasi lingkaran merah ala matahari Jepang) --}}
    <section class="relative overflow-hidden bg-navy-dark py-14 text-white">
        <div class="pointer-events-none absolute -top-16 -right-16 h-56 w-56 rounded-full bg-primary/20" aria-hidden="true"></div>
        <div class="relative mx-auto max-w-6xl px-4 sm:px-6">
            <span class="inline-flex items-center gap-2 rounded-lg bg-white/10 px-3.5 py-1 text-sm font-medium text-white">
                <span class="h-2.5 w-2.5 rounded-full bg-primary" aria-hidden="true"></span>
                Langkah 4A &bull; Panduan Desain UI
            </span>
            <h1 class="mt-4 text-3xl font-extrabold tracking-tight text-white sm:text-4xl">
                Style Guide LPK Hikari Man Power
            </h1>
            <p class="mt-3 max-w-2xl text-base leading-relaxed text-white/85">
                Halaman ini menampilkan token tema Tailwind CSS v4, tipografi Inter (minimal 16px di HP), serta seluruh komponen Blade yang dipakai ulang di website publik.
            </p>
        </div>
    </section>

    {{-- 1. Palet Warna --}}
    <section class="bg-white py-12">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            <h2 class="text-2xl font-bold text-secondary">1. Palet Warna (Token Tailwind v4)</h2>
            <p class="mt-2 text-base text-muted">
                Seluruh warna didefinisikan terpusat di <code class="rounded bg-surface px-1.5 py-0.5 text-sm text-secondary">resources/css/app.css</code>. Aturan kontras: <strong>jangan menaruh teks merah di atas latar navy</strong>.
            </p>

            @php
                $swatches = [
                    ['name' => 'Primary (Merah)', 'token' => 'bg-primary', 'hex' => '#C8102E', 'usage' => 'Tombol CTA & aksen penting saja'],
                    ['name' => 'Secondary (Navy)', 'token' => 'bg-secondary', 'hex' => '#1E3A8A', 'usage' => 'Navbar, judul section, aksen kartu'],
                    ['name' => 'Navy Dark', 'token' => 'bg-navy-dark', 'hex' => '#0F2557', 'usage' => 'Hero & footer'],
                    ['name' => 'Surface', 'token' => 'bg-surface', 'hex' => '#F1F5F9', 'usage' => 'Latar section selang-seling'],
                    ['name' => 'Teks Isi (Ink)', 'token' => 'bg-ink', 'hex' => '#1F2937', 'usage' => 'Teks paragraf utama'],
                    ['name' => 'Status Sukses', 'token' => 'bg-status-success', 'hex' => '#16A34A', 'usage' => 'Diterima / berhasil'],
                    ['name' => 'Status Menunggu', 'token' => 'bg-status-warning', 'hex' => '#F59E0B', 'usage' => 'Lolos filter / proses'],
                    ['name' => 'Status Ditolak', 'token' => 'bg-status-danger', 'hex' => '#991B1B', 'usage' => 'Tidak memenuhi syarat / ditolak'],
                ];
            @endphp

            <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($swatches as $swatch)
                    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white">
                        <div class="h-20 {{ $swatch['token'] }}"></div>
                        <div class="p-4">
                            <p class="font-bold text-secondary">{{ $swatch['name'] }}</p>
                            <p class="mt-0.5 font-mono text-xs text-muted">{{ $swatch['hex'] }} &bull; {{ $swatch['token'] }}</p>
                            <p class="mt-2 text-sm text-ink">{{ $swatch['usage'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 2. Tipografi --}}
    <section class="bg-surface py-12">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            <h2 class="text-2xl font-bold text-secondary">2. Tipografi (Inter)</h2>
            <div class="mt-6 space-y-4 rounded-2xl border border-slate-200 bg-white p-6">
                <div>
                    <span class="text-xs font-semibold uppercase tracking-wider text-muted">Heading 1 (Hero)</span>
                    <p class="mt-1 text-3xl font-extrabold text-secondary sm:text-4xl">Pelatihan &amp; Pemberangkatan ke Jepang Satu Pintu</p>
                </div>
                <div class="border-t border-slate-100 pt-4">
                    <span class="text-xs font-semibold uppercase tracking-wider text-muted">Heading 2 (Judul Section)</span>
                    <p class="mt-1 text-2xl font-bold text-secondary">Program Pelatihan LPK Hikari Man Power</p>
                </div>
                <div class="border-t border-slate-100 pt-4">
                    <span class="text-xs font-semibold uppercase tracking-wider text-muted">Heading 3 (Judul Kartu)</span>
                    <p class="mt-1 text-xl font-bold text-secondary">Program Magang (Ginou Jisshuu)</p>
                </div>
                <div class="border-t border-slate-100 pt-4">
                    <span class="text-xs font-semibold uppercase tracking-wider text-muted">Teks Isi (Minimal 16px di HP)</span>
                    <p class="mt-1 text-base leading-relaxed text-ink">
                        LPK Hikari Man Power berdiri sejak 2019 di Kabupaten Purwakarta dan berstatus Sending Organization (SO) sejak 2020. Pelatihan berlangsung 6 bulan di asrama dengan kapasitas rata-rata 20 peserta per angkatan.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. Tombol --}}
    <section class="bg-white py-12">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            <h2 class="text-2xl font-bold text-secondary">3. Tombol (<code class="text-lg">x-ui.button</code>)</h2>
            <div class="mt-6 grid gap-6 md:grid-cols-2">
                <div class="rounded-2xl border border-slate-200 bg-white p-6">
                    <p class="text-sm font-semibold text-muted">Pada latar terang (putih / surface)</p>
                    <div class="mt-4 flex flex-wrap items-center gap-3">
                        <x-ui.button variant="primary">Daftar Sekarang (Primary)</x-ui.button>
                        <x-ui.button variant="secondary">Cek Status (Secondary)</x-ui.button>
                        <x-ui.button variant="outline">Lihat Program (Outline)</x-ui.button>
                    </div>
                </div>

                <div class="rounded-2xl bg-navy-dark p-6 text-white">
                    <p class="text-sm font-semibold text-white/80">Pada latar navy-dark (Hero / Ajakan Daftar)</p>
                    <div class="mt-4 flex flex-wrap items-center gap-3">
                        <x-ui.button variant="primary">Daftar Sekarang</x-ui.button>
                        <x-ui.button variant="outline-light">Tanya via WhatsApp</x-ui.button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 4. Kartu Program --}}
    <section class="bg-surface py-12">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            <h2 class="text-2xl font-bold text-secondary">4. Kartu Program (<code class="text-lg">x-ui.program-card</code>)</h2>
            <div class="mt-6 grid gap-6 md:grid-cols-2">
                <x-ui.program-card
                    name="Magang (Ginou Jisshuu)"
                    short-description="[DUMMY] Program pemagangan resmi ke Jepang dengan pelatihan bahasa dan budaya 6 bulan di asrama secara satu pintu."
                    duration="6 bulan asrama"
                    :is-registrable="true"
                    detail-url="#program"
                    register-url="#daftar"
                />
                <x-ui.program-card
                    name="Job Matching"
                    short-description="[DUMMY] Layanan informasi penyaluran kerja bagi kandidat yang sudah memiliki sertifikasi bahasa Jepang dan sertifikasi bidang."
                    duration="Sesuai jadwal user"
                    :is-registrable="false"
                    detail-url="#program"
                />
            </div>
        </div>
    </section>

    {{-- 5. Input Form --}}
    <section class="bg-white py-12">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            <h2 class="text-2xl font-bold text-secondary">5. Input Form (<code class="text-lg">x-ui.input</code>)</h2>
            <div class="mt-6 grid gap-6 rounded-2xl border border-slate-200 bg-white p-6 md:grid-cols-2">
                <x-ui.input
                    name="contoh_nama"
                    label="Nama Lengkap"
                    placeholder="Contoh: Budi Santoso"
                    helper="Sesuaikan dengan nama pada KTP dan ijazah terakhir."
                    :required="true"
                />
                <x-ui.input
                    name="contoh_nik"
                    label="Nomor Induk Kependudukan (NIK)"
                    value="321401"
                    error="NIK wajib terdiri dari 16 digit angka."
                    :required="true"
                />
                <x-ui.input
                    name="contoh_wa"
                    label="Nomor WhatsApp Aktif"
                    type="tel"
                    placeholder="0812xxxxxxxx"
                    :required="true"
                />
                <x-ui.input
                    name="contoh_tanggal"
                    label="Tanggal Lahir"
                    type="date"
                    helper="Usia pendaftar harus antara 18 sampai 30 tahun."
                    :required="true"
                />
                <div class="md:col-span-2">
                    <x-ui.input
                        name="contoh_alamat"
                        label="Alamat Lengkap"
                        type="textarea"
                        placeholder="Tuliskan nama jalan, RT/RW, desa/kelurahan, kecamatan, dan kabupaten/kota."
                    />
                </div>
            </div>
        </div>
    </section>

    {{-- 6. Badge Status & 7. Alert --}}
    <section class="bg-surface py-12">
        <div class="mx-auto max-w-6xl space-y-10 px-4 sm:px-6">
            <div>
                <h2 class="text-2xl font-bold text-secondary">6. Badge Status (<code class="text-lg">x-ui.badge</code>)</h2>
                <div class="mt-4 flex flex-wrap gap-3 rounded-2xl border border-slate-200 bg-white p-6">
                    <x-ui.badge status="registered" />
                    <x-ui.badge status="passed_filter" />
                    <x-ui.badge status="ineligible" />
                    <x-ui.badge status="accepted" />
                    <x-ui.badge status="rejected" />
                    <x-ui.badge variant="navy">Sending Organization</x-ui.badge>
                </div>
            </div>

            <div>
                <h2 class="text-2xl font-bold text-secondary">7. Alert (<code class="text-lg">x-ui.alert</code>)</h2>
                <div class="mt-4 grid gap-4 md:grid-cols-2">
                    <x-ui.alert variant="success" title="Pendaftaran Berhasil Dikirim">
                        Kode pendaftaran Anda adalah <strong>HMP-2026-0001</strong>. Simpan kode ini untuk mengecek status seleksi.
                    </x-ui.alert>
                    <x-ui.alert variant="error" title="Tidak Memenuhi Syarat Awal">
                        Mohon maaf, usia pendaftar melebihi batas maksimal 30 tahun. Anda dapat melihat informasi layanan Job Matching.
                    </x-ui.alert>
                    <x-ui.alert variant="warning" title="Perhatian Penyaringan Kesehatan">
                        Pernyataan kesehatan pada formulir adalah penyaringan awal. MCU resmi tetap dilakukan oleh LPK di luar sistem.
                    </x-ui.alert>
                    <x-ui.alert variant="info" title="Jadwal Pendaftaran Angkatan">
                        Pendaftaran Angkatan 2026 Gelombang 1 dibuka hingga 30 Juni 2026 dengan kuota 20 peserta.
                    </x-ui.alert>
                </div>
            </div>
        </div>
    </section>

    {{-- 8. Accordion FAQ --}}
    <section class="bg-white py-12">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            <h2 class="text-2xl font-bold text-secondary">8. Accordion FAQ (<code class="text-lg">x-ui.faq-accordion</code>)</h2>
            @php
                $sampleFaqs = [
                    [
                        'question' => '[DUMMY] Apa perbedaan LPK berstatus Sending Organization (SO) dengan LPK biasa?',
                        'answer' => '[DUMMY] LPK berstatus SO memiliki izin resmi untuk melatih sekaligus memberangkatkan peserta ke Jepang secara satu pintu tanpa melalui perantara pihak ketiga.',
                    ],
                    [
                        'question' => '[DUMMY] Berapa lama masa pelatihan di asrama LPK Hikari Man Power?',
                        'answer' => '[DUMMY] Pelatihan bahasa Jepang, budaya kerja, dan pembinaan fisik dilaksanakan selama 6 bulan di asrama.',
                    ],
                    [
                        'question' => '[DUMMY] Apakah usia di atas 30 tahun bisa mendaftar program Magang?',
                        'answer' => '[DUMMY] Batas usia pendaftaran program Magang, TG, dan Engineering adalah 18–30 tahun. Bagi kandidat di atas 30 tahun yang sudah memiliki sertifikat bahasa dan bidang, silakan lihat halaman informasi Job Matching.',
                    ],
                ];
            @endphp
            <div class="mt-6">
                <x-ui.faq-accordion :items="$sampleFaqs" />
            </div>
        </div>
    </section>
</x-layouts.public>
