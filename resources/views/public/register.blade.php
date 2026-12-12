<x-layouts.public
    title="Pendaftaran Peserta"
    description="Formulir pendaftaran peserta daring LPK Hikari Man Power Purwakarta untuk program Magang, Tokutei Ginou, dan Engineering."
    :breadcrumbs="[
        ['name' => 'Beranda', 'url' => route('home')],
        ['name' => 'Pendaftaran Peserta', 'url' => route('register.index')],
    ]"
>
    <x-ui.page-hero
        title="Formulir Pendaftaran Peserta"
        subtitle="Isi data diri, pendidikan, pernyataan kesehatan awal, dan unggah berkas persyaratan dalam 5 langkah mudah."
        :settings="$settings"
        :animate="false"
    >
        <x-slot:top>
            <x-ui.batch-status :open-batch="$openBatch" theme="dark" />
        </x-slot:top>
    </x-ui.page-hero>

    <section class="bg-surface py-12 sm:py-14">
        <div class="mx-auto max-w-3xl px-4 sm:px-6">
            @if (! $openBatch)
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8">
                    <x-ui.alert variant="warning" title="Pendaftaran belum dibuka">
                        Saat ini belum ada angkatan pendaftaran yang dibuka oleh LPK Hikari Man Power. Silakan pantau informasi angkatan terbaru melalui halaman utama, media sosial resmi, atau hubungi admin via WhatsApp.
                    </x-ui.alert>

                    <div class="mt-6 flex flex-wrap gap-3">
                        <x-ui.button :href="route('home')" variant="secondary">
                            Kembali ke Beranda
                        </x-ui.button>
                        <x-ui.button :href="route('status.index')" variant="outline">
                            Cek Status Pendaftaran
                        </x-ui.button>
                        @if ($whatsappUrl)
                            <x-ui.button :href="$whatsappUrl" target="_blank" rel="noopener noreferrer" variant="primary">
                                Tanya via WhatsApp
                            </x-ui.button>
                        @endif
                    </div>
                </div>
            @else
                @php
                    // Tentukan langkah awal jika ada error validasi dari server
                    $stepFields = [
                        1 => ['full_name', 'nik', 'gender', 'birth_place', 'birth_date', 'whatsapp_number', 'email', 'domicile', 'address'],
                        2 => ['education_level', 'major', 'school_name', 'graduation_year', 'program_id'],
                        3 => ['has_incurable_infectious_disease', 'has_severe_disease', 'has_unhealed_fracture', 'has_color_blindness', 'health_notes'],
                        4 => ['cv', 'ktp', 'kk', 'diploma', 'transcript'],
                        5 => ['data_consent', 'website_url'],
                    ];

                    $initialStep = 1;
                    if ($errors->any()) {
                        foreach ($stepFields as $stepNum => $fields) {
                            if ($errors->hasAny($fields)) {
                                $initialStep = $stepNum;
                                break;
                            }
                        }
                    }

                    $stepLabels = [
                        1 => 'Data Diri',
                        2 => 'Pendidikan & Program',
                        3 => 'Kesehatan',
                        4 => 'Upload Berkas',
                        5 => 'Konfirmasi',
                    ];
                @endphp

                @if (session('error'))
                    <div class="mb-6">
                        <x-ui.alert variant="error" title="Gagal Mengirim Pendaftaran">
                            {{ session('error') }}
                        </x-ui.alert>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6">
                        <x-ui.alert variant="error" title="Periksa Kembali Isian Anda">
                            Terdapat data yang belum lengkap atau belum sesuai format. Data pada langkah lain tetap tersimpan.
                            @if ($errors->hasAny(['cv', 'ktp', 'kk', 'diploma', 'transcript']))
                                <p class="mt-1 text-sm">Catatan: demi keamanan browser, berkas pada Langkah 4 perlu dipilih ulang jika terjadi kesalahan validasi.</p>
                            @endif
                        </x-ui.alert>
                    </div>
                @endif

                {{-- Indikator Progres 5 Langkah --}}
                <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-4 shadow-xs sm:p-5">
                    <div class="flex items-center justify-between text-sm font-semibold text-secondary">
                        <span id="step-counter-label">Langkah {{ $initialStep }} dari 5</span>
                        <span id="step-name-label">{{ $stepLabels[$initialStep] }}</span>
                    </div>
                    <div class="mt-3 h-2 w-full overflow-hidden rounded-lg bg-surface">
                        <div id="step-progress-bar" class="h-full rounded-lg bg-secondary transition-all duration-200" style="width: {{ ($initialStep / 5) * 100 }}%"></div>
                    </div>
                    <ol class="mt-4 grid grid-cols-5 gap-2 text-center text-xs">
                        @foreach ($stepLabels as $num => $label)
                            <li
                                data-step-indicator="{{ $num }}"
                                class="rounded-lg border px-1.5 py-2 font-medium transition-colors"
                            >
                                <span class="block font-bold">{{ $num }}</span>
                                <span class="hidden sm:block">{{ $label }}</span>
                            </li>
                        @endforeach
                    </ol>
                </div>

                {{-- Alert Validasi Client per Langkah --}}
                <div id="client-step-error" class="mb-6 hidden">
                    <x-ui.alert variant="error" title="Lengkapi Langkah Ini Terlebih Dahulu">
                        <p id="client-step-error-text"></p>
                    </x-ui.alert>
                </div>

                <form
                    id="registration-form"
                    method="POST"
                    action="{{ route('register.store') }}"
                    enctype="multipart/form-data"
                    novalidate
                    class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8"
                >
                    @csrf

                    {{-- Field Honeypot Antispam --}}
                    <div class="sr-only" aria-hidden="true">
                        <label for="website_url">Jangan isi kolom ini</label>
                        <input type="text" id="website_url" name="website_url" value="{{ old('website_url') }}" tabindex="-1" autocomplete="off">
                    </div>

                    {{-- LANGKAH 1: DATA DIRI --}}
                    <div data-step-panel="1" class="space-y-5">
                        <div>
                            <h2 class="text-xl font-bold text-secondary">Langkah 1: Data Diri</h2>
                            <p class="mt-1 text-sm text-muted">Isi data sesuai KTP dan nomor WhatsApp aktif yang dapat dihubungi tim LPK.</p>
                        </div>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div class="sm:col-span-2">
                                <x-ui.input
                                    name="full_name"
                                    label="Nama Lengkap"
                                    placeholder="Sesuai KTP dan ijazah terakhir"
                                    :required="true"
                                />
                            </div>

                            <x-ui.input
                                name="nik"
                                label="NIK (16 Digit)"
                                inputmode="numeric"
                                maxlength="16"
                                placeholder="3214xxxxxxxxxxxx"
                                helper="Satu NIK hanya dapat mendaftar satu kali pada angkatan ini."
                                :required="true"
                            />

                            <div>
                                <label for="gender" class="block text-sm font-semibold text-secondary">
                                    Jenis Kelamin <span class="text-primary" aria-hidden="true">*</span>
                                </label>
                                <select
                                    id="gender"
                                    name="gender"
                                    required
                                    class="mt-1.5 block min-h-11 w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-base text-ink focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary/25"
                                >
                                    <option value="">-- Pilih Jenis Kelamin --</option>
                                    <option value="male" @selected(old('gender') === 'male')>Laki-laki</option>
                                    <option value="female" @selected(old('gender') === 'female')>Perempuan</option>
                                </select>
                                @error('gender')
                                    <p class="mt-1.5 text-sm font-medium text-status-danger">{{ $message }}</p>
                                @enderror
                            </div>

                            <x-ui.input
                                name="birth_place"
                                label="Tempat Lahir"
                                placeholder="Contoh: Purwakarta"
                                :required="true"
                            />

                            <x-ui.input
                                name="birth_date"
                                label="Tanggal Lahir"
                                type="date"
                                helper="Batas usia program pelatihan adalah 18–30 tahun."
                                :required="true"
                            />

                            <x-ui.input
                                name="whatsapp_number"
                                label="Nomor WhatsApp Aktif"
                                type="tel"
                                placeholder="Contoh: 081234567890"
                                :required="true"
                            />

                            <x-ui.input
                                name="email"
                                label="Email (Opsional)"
                                type="email"
                                placeholder="nama@email.com"
                            />

                            <div class="sm:col-span-2">
                                <x-ui.input
                                    name="domicile"
                                    label="Domisili (Kota / Kabupaten)"
                                    placeholder="Contoh: Kabupaten Purwakarta"
                                    :required="true"
                                />
                            </div>

                            <div class="sm:col-span-2">
                                <x-ui.input
                                    name="address"
                                    label="Alamat Lengkap"
                                    type="textarea"
                                    placeholder="Nama jalan, RT/RW, desa/kelurahan, kecamatan, kabupaten/kota"
                                    :required="true"
                                />
                            </div>
                        </div>
                    </div>

                    {{-- LANGKAH 2: PENDIDIKAN & PROGRAM --}}
                    <div data-step-panel="2" class="hidden space-y-5">
                        <div>
                            <h2 class="text-xl font-bold text-secondary">Langkah 2: Pendidikan &amp; Program</h2>
                            <p class="mt-1 text-sm text-muted">Pilih jenjang pendidikan terakhir dan program pelatihan yang diminati.</p>
                        </div>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label for="education_level" class="block text-sm font-semibold text-secondary">
                                    Pendidikan Terakhir <span class="text-primary" aria-hidden="true">*</span>
                                </label>
                                <select
                                    id="education_level"
                                    name="education_level"
                                    required
                                    class="mt-1.5 block min-h-11 w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-base text-ink focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary/25"
                                >
                                    <option value="">-- Pilih Pendidikan Terakhir --</option>
                                    <option value="smp_below" @selected(old('education_level') === 'smp_below')>SMP / Sederajat ke Bawah</option>
                                    <option value="sma" @selected(old('education_level') === 'sma')>SMA</option>
                                    <option value="smk" @selected(old('education_level') === 'smk')>SMK</option>
                                    <option value="paket_c" @selected(old('education_level') === 'paket_c')>Paket C</option>
                                    <option value="d3" @selected(old('education_level') === 'd3')>D3</option>
                                    <option value="s1" @selected(old('education_level') === 's1')>S1</option>
                                </select>
                                @error('education_level')
                                    <p class="mt-1.5 text-sm font-medium text-status-danger">{{ $message }}</p>
                                @enderror
                            </div>

                            <x-ui.input
                                name="major"
                                label="Jurusan (Opsional)"
                                placeholder="Contoh: Teknik Mesin / IPA"
                            />

                            <x-ui.input
                                name="school_name"
                                label="Asal Sekolah / Perguruan Tinggi"
                                placeholder="Contoh: SMKN 1 Purwakarta"
                                :required="true"
                            />

                            <x-ui.input
                                name="graduation_year"
                                label="Tahun Lulus (Opsional)"
                                type="number"
                                min="1990"
                                max="{{ now()->format('Y') }}"
                                placeholder="Contoh: 2024"
                            />

                            <div class="sm:col-span-2">
                                <label for="program_id" class="block text-sm font-semibold text-secondary">
                                    Pilihan Program <span class="text-primary" aria-hidden="true">*</span>
                                </label>
                                <select
                                    id="program_id"
                                    name="program_id"
                                    required
                                    class="mt-1.5 block min-h-11 w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-base text-ink focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary/25"
                                >
                                    <option value="">-- Pilih Program Pelatihan --</option>
                                    @foreach ($programs as $program)
                                        <option value="{{ $program->id }}" @selected((string) $selectedProgramId === (string) $program->id)>
                                            {{ $program->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <p class="mt-1.5 text-sm text-muted">
                                    Hanya program pelatihan dengan pendaftaran daring yang ditampilkan. Untuk layanan Job Matching (khusus kandidat bersertifikat), silakan lihat halaman informasi Program.
                                </p>
                                @error('program_id')
                                    <p class="mt-1.5 text-sm font-medium text-status-danger">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- LANGKAH 3: PERNYATAAN KESEHATAN AWAL --}}
                    <div data-step-panel="3" class="hidden space-y-5">
                        <div>
                            <h2 class="text-xl font-bold text-secondary">Langkah 3: Pernyataan Kesehatan Awal</h2>
                            <p class="mt-1 text-sm text-muted">Jawab keempat pertanyaan berikut dengan jujur sesuai kondisi Anda saat ini.</p>
                        </div>

                        <x-ui.alert variant="warning" title="Penyaringan Awal — Bukan MCU Resmi">
                            Pernyataan ini hanya digunakan sebagai penyaringan awal pendaftaran. Pemeriksaan kesehatan resmi (<strong>Medical Check-Up / MCU</strong>) tetap dilakukan oleh LPK Hikari Man Power di luar sistem.
                        </x-ui.alert>

                        @php
                            $healthQuestions = [
                                'has_incurable_infectious_disease' => 'Apakah Anda memiliki riwayat penyakit menular yang tidak dapat disembuhkan (seperti HIV, TBC, atau hepatitis)?',
                                'has_severe_disease' => 'Apakah Anda memiliki riwayat penyakit berat (seperti penyakit jantung atau kanker)?',
                                'has_unhealed_fracture' => 'Apakah Anda memiliki riwayat patah tulang yang tidak dapat disembuhkan?',
                                'has_color_blindness' => 'Apakah Anda mengalami buta warna (baik parsial maupun total)?',
                            ];
                        @endphp

                        <div class="space-y-4">
                            @foreach ($healthQuestions as $field => $questionText)
                                <fieldset class="rounded-xl border border-slate-200 bg-surface/50 p-4">
                                    <legend class="text-base font-semibold text-secondary">
                                        {{ $questionText }} <span class="text-primary" aria-hidden="true">*</span>
                                    </legend>
                                    <div class="mt-3 flex flex-wrap gap-6">
                                        <label class="inline-flex min-h-10 cursor-pointer items-center gap-2 text-base text-ink">
                                            <input
                                                type="radio"
                                                name="{{ $field }}"
                                                value="0"
                                                @checked((string) old($field) === '0')
                                                class="h-4 w-4 accent-secondary"
                                                required
                                            >
                                            <span>Tidak</span>
                                        </label>
                                        <label class="inline-flex min-h-10 cursor-pointer items-center gap-2 text-base text-ink">
                                            <input
                                                type="radio"
                                                name="{{ $field }}"
                                                value="1"
                                                @checked((string) old($field) === '1')
                                                class="h-4 w-4 accent-secondary"
                                                required
                                            >
                                            <span>Ya</span>
                                        </label>
                                    </div>
                                    @error($field)
                                        <p class="mt-2 text-sm font-medium text-status-danger">{{ $message }}</p>
                                    @enderror
                                </fieldset>
                            @endforeach
                        </div>

                        <x-ui.input
                            name="health_notes"
                            label="Catatan Kesehatan Tambahan (Opsional)"
                            type="textarea"
                            placeholder="Tuliskan informasi tambahan terkait riwayat kesehatan bila ada"
                        />
                    </div>

                    {{-- LANGKAH 4: UPLOAD BERKAS --}}
                    <div data-step-panel="4" class="hidden space-y-5">
                        <div>
                            <h2 class="text-xl font-bold text-secondary">Langkah 4: Upload Berkas Persyaratan</h2>
                            <p class="mt-1 text-sm text-muted">
                                Format yang diterima: <strong>PDF, JPG, atau PNG</strong> dengan ukuran maksimal <strong>2 MB</strong> per berkas. Seluruh berkas disimpan secara aman di penyimpanan privat LPK dan hanya dapat diakses oleh Admin/HR.
                            </p>
                        </div>

                        @php
                            $docFields = [
                                'cv' => 'CV / Daftar Riwayat Hidup',
                                'ktp' => 'Kartu Tanda Penduduk (KTP)',
                                'kk' => 'Kartu Keluarga (KK)',
                                'diploma' => 'Ijazah Terakhir',
                                'transcript' => 'Transkrip Nilai',
                            ];
                        @endphp

                        <div class="space-y-4">
                            @foreach ($docFields as $docKey => $docLabel)
                                <div class="rounded-xl border border-slate-200 bg-surface/40 p-4">
                                    <label for="{{ $docKey }}" class="block text-sm font-semibold text-secondary">
                                        {{ $docLabel }} <span class="text-primary" aria-hidden="true">*</span>
                                    </label>
                                    <input
                                        id="{{ $docKey }}"
                                        name="{{ $docKey }}"
                                        type="file"
                                        accept=".pdf,.jpg,.jpeg,.png"
                                        required
                                        class="mt-2 block w-full text-sm text-ink file:mr-4 file:rounded-lg file:border-0 file:bg-secondary file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-navy-dark"
                                    >
                                    @error($docKey)
                                        <p class="mt-1.5 text-sm font-medium text-status-danger">{{ $message }}</p>
                                    @enderror
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- LANGKAH 5: KONFIRMASI & PERSETUJUAN --}}
                    <div data-step-panel="5" class="hidden space-y-5">
                        <div>
                            <h2 class="text-xl font-bold text-secondary">Langkah 5: Konfirmasi &amp; Kirim Pendaftaran</h2>
                            <p class="mt-1 text-sm text-muted">Periksa kembali ringkasan data Anda sebelum mengirim formulir pendaftaran.</p>
                        </div>

                        <div class="rounded-xl border border-slate-200 bg-surface/60 p-5">
                            <h3 class="text-base font-bold text-secondary">Ringkasan Pendaftaran</h3>
                            <dl id="confirmation-summary" class="mt-4 grid gap-3 text-sm sm:grid-cols-2"></dl>
                        </div>

                        <div class="rounded-xl border border-slate-200 bg-white p-4">
                            <label class="flex cursor-pointer items-start gap-3 text-sm leading-relaxed text-ink">
                                <input
                                    id="data_consent"
                                    name="data_consent"
                                    type="checkbox"
                                    value="1"
                                    @checked(old('data_consent'))
                                    required
                                    class="mt-1 h-4 w-4 shrink-0 accent-secondary"
                                >
                                <span>
                                    Saya menyatakan bahwa seluruh data dan berkas yang diisi adalah benar, serta menyetujui penggunaan data pribadi saya oleh <strong>LPK Hikari Man Power</strong> untuk keperluan proses pendaftaran dan seleksi peserta. <span class="text-primary" aria-hidden="true">*</span>
                                </span>
                            </label>
                            @error('data_consent')
                                <p class="mt-2 text-sm font-medium text-status-danger">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Navigasi Antar Langkah (tombol dirender dinamis sesuai langkah aktif) --}}
                    <div id="step-navigation-bar" class="mt-8 flex flex-wrap items-center justify-between gap-3 border-t border-slate-200 pt-6"></div>
                </form>

                {{-- Template tombol navigasi (tidak berada di DOM aktif kecuali untuk langkah yang sesuai) --}}
                <template id="tpl-prev-btn">
                    <x-ui.button type="button" data-action="prev" variant="outline">
                        &larr; Sebelumnya
                    </x-ui.button>
                </template>
                <template id="tpl-next-btn">
                    <x-ui.button type="button" data-action="next" variant="secondary" class="ms-auto">
                        Lanjut &rarr;
                    </x-ui.button>
                </template>
                <template id="tpl-submit-btn">
                    <x-ui.button type="submit" data-action="submit" variant="primary" class="ms-auto">
                        Kirim Pendaftaran
                    </x-ui.button>
                </template>

                {{-- Overlay Loading Layar Penuh Saat Mengirim Pendaftaran --}}
                <div
                    id="submit-loading-overlay"
                    role="status"
                    aria-live="assertive"
                    class="fixed inset-0 z-50 hidden items-center justify-center bg-navy-dark/75 p-4 backdrop-blur-xs"
                >
                    <div class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-6 text-center shadow-xl sm:p-8">
                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-surface">
                            <svg class="h-8 w-8 animate-spin text-primary" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                                <path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                            </svg>
                        </div>
                        <p class="mt-5 text-base font-bold leading-snug text-secondary sm:text-lg">
                            Mengirim data pendaftaran, mohon tunggu dan jangan tutup halaman ini...
                        </p>
                        <p class="mt-2 text-sm leading-relaxed text-muted">
                            Proses unggah 5 berkas dapat memakan waktu beberapa detik, terutama pada jaringan HP.
                        </p>
                    </div>
                </div>

                <script>
                    document.addEventListener('DOMContentLoaded', () => {
                        const form = document.getElementById('registration-form');
                        if (!form) return;

                        const stepLabels = {
                            1: 'Data Diri',
                            2: 'Pendidikan & Program',
                            3: 'Kesehatan',
                            4: 'Upload Berkas',
                            5: 'Konfirmasi',
                        };

                        let currentStep = {{ $initialStep }};
                        const totalSteps = 5;
                        let isTransitioning = false;
                        let isSubmitting = false;

                        const panels = document.querySelectorAll('[data-step-panel]');
                        const indicators = document.querySelectorAll('[data-step-indicator]');
                        const progressBar = document.getElementById('step-progress-bar');
                        const counterLabel = document.getElementById('step-counter-label');
                        const nameLabel = document.getElementById('step-name-label');
                        const navBar = document.getElementById('step-navigation-bar');
                        const tplPrev = document.getElementById('tpl-prev-btn');
                        const tplNext = document.getElementById('tpl-next-btn');
                        const tplSubmit = document.getElementById('tpl-submit-btn');
                        const loadingOverlay = document.getElementById('submit-loading-overlay');
                        const errorBox = document.getElementById('client-step-error');
                        const errorText = document.getElementById('client-step-error-text');
                        const summaryContainer = document.getElementById('confirmation-summary');

                        const spinnerIconHtml = '<svg class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle><path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path></svg>';

                        function showError(message) {
                            errorText.textContent = message;
                            errorBox.classList.remove('hidden');
                            errorBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        }

                        function clearError() {
                            errorBox.classList.add('hidden');
                            errorText.textContent = '';
                        }

                        function setNavigationDisabled(disabled) {
                            navBar.querySelectorAll('button').forEach((btn) => {
                                btn.disabled = disabled;
                            });
                        }

                        function showSubmitOverlay() {
                            loadingOverlay.classList.remove('hidden');
                            loadingOverlay.classList.add('flex');
                        }

                        function hideSubmitOverlay() {
                            loadingOverlay.classList.add('hidden');
                            loadingOverlay.classList.remove('flex');
                        }

                        function validateStep(step) {
                            clearError();

                            if (step === 1) {
                                const fullName = form.querySelector('[name="full_name"]').value.trim();
                                const nik = form.querySelector('[name="nik"]').value.trim();
                                const gender = form.querySelector('[name="gender"]').value;
                                const birthPlace = form.querySelector('[name="birth_place"]').value.trim();
                                const birthDate = form.querySelector('[name="birth_date"]').value;
                                const wa = form.querySelector('[name="whatsapp_number"]').value.trim();
                                const domicile = form.querySelector('[name="domicile"]').value.trim();
                                const address = form.querySelector('[name="address"]').value.trim();

                                if (!fullName) return showError('Nama lengkap wajib diisi.'), false;
                                if (!/^\d{16}$/.test(nik)) return showError('NIK harus terdiri dari tepat 16 digit angka.'), false;
                                if (!gender) return showError('Jenis kelamin wajib dipilih.'), false;
                                if (!birthPlace) return showError('Tempat lahir wajib diisi.'), false;
                                if (!birthDate) return showError('Tanggal lahir wajib diisi.'), false;
                                if (wa.length < 10) return showError('Nomor WhatsApp aktif wajib diisi minimal 10 karakter.'), false;
                                if (!domicile) return showError('Domisili (kota/kabupaten) wajib diisi.'), false;
                                if (!address) return showError('Alamat lengkap wajib diisi.'), false;
                            }

                            if (step === 2) {
                                const edu = form.querySelector('[name="education_level"]').value;
                                const school = form.querySelector('[name="school_name"]').value.trim();
                                const program = form.querySelector('[name="program_id"]').value;

                                if (!edu) return showError('Pendidikan terakhir wajib dipilih.'), false;
                                if (!school) return showError('Asal sekolah atau perguruan tinggi wajib diisi.'), false;
                                if (!program) return showError('Pilihan program pelatihan wajib dipilih.'), false;
                            }

                            if (step === 3) {
                                const healthFields = [
                                    'has_incurable_infectious_disease',
                                    'has_severe_disease',
                                    'has_unhealed_fracture',
                                    'has_color_blindness',
                                ];

                                for (const name of healthFields) {
                                    if (!form.querySelector(`input[name="${name}"]:checked`)) {
                                        return showError('Keempat pertanyaan pernyataan kesehatan wajib dijawab (Ya atau Tidak).'), false;
                                    }
                                }
                            }

                            if (step === 4) {
                                const fileFields = [
                                    ['cv', 'CV / Daftar Riwayat Hidup'],
                                    ['ktp', 'KTP'],
                                    ['kk', 'Kartu Keluarga (KK)'],
                                    ['diploma', 'Ijazah Terakhir'],
                                    ['transcript', 'Transkrip Nilai'],
                                ];
                                const allowedExtensions = ['pdf', 'jpg', 'jpeg', 'png'];
                                const maxBytes = 2 * 1024 * 1024;

                                for (const [name, label] of fileFields) {
                                    const input = form.querySelector(`input[name="${name}"]`);
                                    if (!input.files || input.files.length === 0) {
                                        return showError(`Berkas ${label} wajib diunggah.`), false;
                                    }
                                    const file = input.files[0];
                                    const ext = file.name.split('.').pop().toLowerCase();
                                    if (!allowedExtensions.includes(ext)) {
                                        return showError(`Format berkas ${label} harus PDF, JPG, atau PNG.`), false;
                                    }
                                    if (file.size > maxBytes) {
                                        return showError(`Ukuran berkas ${label} melebihi batas maksimal 2 MB.`), false;
                                    }
                                }
                            }

                            if (step === 5) {
                                const consent = form.querySelector('[name="data_consent"]');
                                if (!consent.checked) {
                                    return showError('Anda wajib mencentang persetujuan penggunaan data pribadi sebelum mengirim pendaftaran.'), false;
                                }
                            }

                            return true;
                        }

                        function buildSummary() {
                            const programSelect = form.querySelector('[name="program_id"]');
                            const eduSelect = form.querySelector('[name="education_level"]');
                            const genderSelect = form.querySelector('[name="gender"]');

                            const rows = [
                                ['Angkatan', @json($openBatch->name)],
                                ['Program', programSelect.options[programSelect.selectedIndex]?.text || '-'],
                                ['Nama Lengkap', form.querySelector('[name="full_name"]').value || '-'],
                                ['NIK', form.querySelector('[name="nik"]').value || '-'],
                                ['Jenis Kelamin', genderSelect.options[genderSelect.selectedIndex]?.text || '-'],
                                ['Tempat, Tgl Lahir', `${form.querySelector('[name="birth_place"]').value || '-'}, ${form.querySelector('[name="birth_date"]').value || '-'}`],
                                ['WhatsApp', form.querySelector('[name="whatsapp_number"]').value || '-'],
                                ['Domisili', form.querySelector('[name="domicile"]').value || '-'],
                                ['Pendidikan', eduSelect.options[eduSelect.selectedIndex]?.text || '-'],
                                ['Asal Sekolah', form.querySelector('[name="school_name"]').value || '-'],
                            ];

                            summaryContainer.innerHTML = '';
                            rows.forEach(([label, value]) => {
                                const wrapper = document.createElement('div');
                                const dt = document.createElement('dt');
                                dt.className = 'font-semibold text-muted';
                                dt.textContent = label;
                                const dd = document.createElement('dd');
                                dd.className = 'mt-0.5 font-medium text-ink';
                                dd.textContent = value;
                                wrapper.appendChild(dt);
                                wrapper.appendChild(dd);
                                summaryContainer.appendChild(wrapper);
                            });
                        }

                        function renderNavigationButtons() {
                            navBar.replaceChildren();

                            // Langkah 2–5: tampilkan tombol "Sebelumnya"
                            if (currentStep > 1) {
                                const prevBtn = tplPrev.content.firstElementChild.cloneNode(true);
                                prevBtn.addEventListener('click', () => {
                                    if (isTransitioning || isSubmitting) return;
                                    clearError();
                                    currentStep -= 1;
                                    renderStep();
                                    window.scrollTo({ top: 0, behavior: 'smooth' });
                                });
                                navBar.appendChild(prevBtn);
                            }

                            // Langkah 1–4: tampilkan tombol "Lanjut" (tanpa tombol kirim)
                            if (currentStep < totalSteps) {
                                const nextBtn = tplNext.content.firstElementChild.cloneNode(true);
                                const originalHtml = nextBtn.innerHTML;

                                nextBtn.addEventListener('click', () => {
                                    if (isTransitioning || isSubmitting) return;
                                    isTransitioning = true;
                                    setNavigationDisabled(true);
                                    nextBtn.innerHTML = `${spinnerIconHtml}<span>Memproses...</span>`;

                                    window.setTimeout(() => {
                                        const isValid = validateStep(currentStep);

                                        if (!isValid) {
                                            nextBtn.innerHTML = originalHtml;
                                            setNavigationDisabled(false);
                                            isTransitioning = false;
                                            return;
                                        }

                                        currentStep += 1;
                                        isTransitioning = false;
                                        renderStep();
                                        window.scrollTo({ top: 0, behavior: 'smooth' });
                                    }, 160);
                                });

                                navBar.appendChild(nextBtn);
                            } else {
                                // Langkah 5: hanya tampilkan "Sebelumnya" dan "Kirim Pendaftaran"
                                const submitBtn = tplSubmit.content.firstElementChild.cloneNode(true);
                                navBar.appendChild(submitBtn);
                            }
                        }

                        function renderStep() {
                            panels.forEach((panel) => {
                                const step = Number(panel.dataset.stepPanel);
                                panel.classList.toggle('hidden', step !== currentStep);
                            });

                            indicators.forEach((item) => {
                                const step = Number(item.dataset.stepIndicator);
                                item.className = 'rounded-lg border px-1.5 py-2 font-medium transition-colors';
                                if (step === currentStep) {
                                    item.classList.add('border-secondary', 'bg-secondary', 'text-white');
                                } else if (step < currentStep) {
                                    item.classList.add('border-status-success/40', 'bg-status-success/10', 'text-status-success');
                                } else {
                                    item.classList.add('border-slate-200', 'bg-surface/60', 'text-muted');
                                }
                            });

                            counterLabel.textContent = `Langkah ${currentStep} dari ${totalSteps}`;
                            nameLabel.textContent = stepLabels[currentStep];
                            progressBar.style.width = `${(currentStep / totalSteps) * 100}%`;

                            renderNavigationButtons();

                            if (currentStep === 5) {
                                buildSummary();
                            }
                        }

                        // Cegah tombol Enter mengirim form sebelum mencapai Langkah 5
                        form.addEventListener('keydown', (event) => {
                            if (event.key === 'Enter' && event.target.tagName !== 'TEXTAREA' && currentStep < totalSteps) {
                                event.preventDefault();
                            }
                        });

                        form.addEventListener('submit', (event) => {
                            if (currentStep < totalSteps || isSubmitting) {
                                event.preventDefault();
                                return;
                            }

                            if (!validateStep(5)) {
                                event.preventDefault();
                                return;
                            }

                            isSubmitting = true;
                            setNavigationDisabled(true);
                            showSubmitOverlay();
                        });

                        // Pastikan loading tertutup bila pengguna kembali dari cache browser
                        window.addEventListener('pageshow', () => {
                            isSubmitting = false;
                            isTransitioning = false;
                            hideSubmitOverlay();
                            setNavigationDisabled(false);
                        });

                        renderStep();
                    });
                </script>
            @endif
        </div>
    </section>
</x-layouts.public>
