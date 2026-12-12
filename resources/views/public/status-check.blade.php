<x-layouts.public
    title="Cek Status Pendaftaran"
    description="Cek status pendaftaran peserta LPK Hikari Man Power Purwakarta menggunakan kode pendaftaran dan tanggal lahir."
    :noindex="true"
>
    <x-ui.page-hero
        title="Cek Status Pendaftaran"
        subtitle="Masukkan kode pendaftaran dan tanggal lahir Anda untuk melihat perkembangan status seleksi."
        :settings="$settings"
        :animate="false"
    />

    <section class="bg-surface py-12 sm:py-16">
        <div class="mx-auto max-w-3xl space-y-6 px-4 sm:px-6">
            {{-- Pesan Tidak Ditemukan (di paling atas, di atas form, dengan scroll-mt-24 agar tidak tertutup navbar) --}}
            @if ($notFound)
                <div id="status-not-found-alert" class="scroll-mt-24">
                    <x-ui.alert variant="error" title="Data Pendaftaran Tidak Ditemukan">
                        Data pendaftaran tidak ditemukan. Pastikan kode pendaftaran dan tanggal lahir yang Anda masukkan sudah benar.
                    </x-ui.alert>
                </div>
            @endif

            {{-- HASIL PENCARIAN: TAMPIL DI PALING ATAS HALAMAN (DI ATAS FORM) --}}
            @if ($result)
                @php
                    $status = $result['status'];
                    $isIneligible = $status === 'ineligible';
                    $isPassedFilter = in_array($status, ['passed_filter', 'accepted', 'rejected'], true);
                    $isAccepted = $status === 'accepted';
                    $isRejected = $status === 'rejected';
                    $isOver30 = (bool) ($result['is_over_30'] ?? false);

                    // Konfigurasi tampilan banner besar sesuai status (warna + ikon + judul + penjelasan sopan)
                    $banner = match ($status) {
                        'accepted' => [
                            'wrapper' => 'border-status-success/40 bg-status-success/10 text-green-950',
                            'iconBg' => 'bg-status-success text-white',
                            'title' => 'Selamat, Anda Diterima!',
                            'titleClass' => 'text-status-success',
                            'message' => 'Anda dinyatakan diterima pada angkatan ini. Tim Admin / HR LPK Hikari Man Power akan menghubungi Anda melalui WhatsApp untuk jadwal daftar ulang dan persiapan pelatihan di asrama.',
                            'iconPath' => 'M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
                        ],
                        'passed_filter' => [
                            'wrapper' => 'border-secondary/35 bg-secondary/10 text-navy-dark',
                            'iconBg' => 'bg-secondary text-white',
                            'title' => 'Lolos Penyaringan Awal',
                            'titleClass' => 'text-secondary',
                            'message' => 'Data pendaftaran Anda telah lolos penyaringan awal sistem. Tim Admin / HR LPK Hikari Man Power akan menghubungi Anda melalui WhatsApp untuk informasi jadwal psikotes, wawancara, dan tahapan seleksi berikutnya.',
                            'iconPath' => 'M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z',
                        ],
                        'registered' => [
                            'wrapper' => 'border-status-warning/40 bg-status-warning/10 text-amber-950',
                            'iconBg' => 'bg-status-warning text-white',
                            'title' => 'Terdaftar',
                            'titleClass' => 'text-amber-900',
                            'message' => 'Pendaftaran Anda sudah tercatat di sistem dan sedang dalam tahap peninjauan awal oleh tim LPK Hikari Man Power. Pantau halaman ini secara berkala atau tunggu informasi melalui WhatsApp.',
                            'iconPath' => 'M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z',
                        ],
                        'ineligible' => [
                            'wrapper' => 'border-amber-400/70 bg-amber-50 text-amber-950',
                            'iconBg' => 'bg-amber-600 text-white',
                            'title' => 'Belum Memenuhi Syarat',
                            'titleClass' => 'text-amber-900',
                            'message' => 'Terima kasih telah mendaftar di LPK Hikari Man Power. Berdasarkan hasil penyaringan awal sistem, pendaftaran Anda saat ini belum memenuhi kriteria persyaratan dasar program. Hasil ini merupakan penyaringan awal administrasi dan pernyataan, bukan hasil pemeriksaan medis resmi.',
                            'iconPath' => 'M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z',
                        ],
                        'rejected' => [
                            'wrapper' => 'border-status-danger/30 bg-status-danger/10 text-status-danger',
                            'iconBg' => 'bg-status-danger text-white',
                            'title' => 'Belum Dapat Diterima',
                            'titleClass' => 'text-status-danger',
                            'message' => 'Terima kasih telah mengikuti proses seleksi di LPK Hikari Man Power. Mohon maaf, pada angkatan ini Anda belum dapat diterima. Anda tetap berkesempatan mengikuti pendaftaran pada angkatan berikutnya.',
                            'iconPath' => 'M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
                        ],
                        default => [
                            'wrapper' => 'border-slate-300 bg-white text-ink',
                            'iconBg' => 'bg-secondary text-white',
                            'title' => 'Status Pendaftaran',
                            'titleClass' => 'text-secondary',
                            'message' => 'Pendaftaran Anda tercatat pada sistem LPK Hikari Man Power.',
                            'iconPath' => 'M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
                        ],
                    };
                @endphp

                <div id="status-result-banner" class="scroll-mt-24 space-y-6">
                    {{-- Banner Besar Status --}}
                    <div class="rounded-2xl border-2 p-6 shadow-sm sm:p-8 {{ $banner['wrapper'] }}">
                        <div class="flex flex-col gap-5 sm:flex-row sm:items-start">
                            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl shadow-xs {{ $banner['iconBg'] }}" aria-hidden="true">
                                <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $banner['iconPath'] }}" />
                                </svg>
                            </div>

                            <div class="flex-1">
                                <p class="text-sm font-semibold uppercase tracking-wider opacity-80">
                                    Status Pendaftaran Saat Ini
                                </p>
                                <h2 class="mt-1 text-2xl font-extrabold tracking-tight sm:text-3xl {{ $banner['titleClass'] }}">
                                    {{ $banner['title'] }}
                                </h2>
                                <p class="mt-3 text-lg leading-relaxed text-ink">
                                    {{ $banner['message'] }}
                                </p>

                                @if ($isIneligible && $isOver30 && $jobMatchingProgram)
                                    <div class="mt-4 rounded-xl border border-amber-300 bg-white/80 p-4 text-base text-ink">
                                        Untuk calon peserta berusia di atas 30 tahun yang sudah memiliki sertifikasi bahasa Jepang dan sertifikasi bidang, Anda dapat meninjau layanan <strong>Job Matching</strong>.
                                        <div class="mt-3">
                                            <x-ui.button :href="route('programs.show', $jobMatchingProgram)" variant="secondary" size="sm">
                                                Lihat Informasi Job Matching
                                            </x-ui.button>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Detail Ringkas & Timeline Status --}}
                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8">
                        <div class="flex flex-wrap items-start justify-between gap-4 border-b border-slate-200 pb-5">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-muted">Kode Pendaftaran</p>
                                <p class="mt-1 font-mono text-xl font-bold text-secondary">{{ $result['registration_code'] }}</p>
                                <p class="mt-2 text-lg font-semibold text-ink">{{ $result['masked_name'] }}</p>
                                <p class="text-base text-muted">{{ $result['program_name'] }} &bull; {{ $result['batch_name'] }}</p>
                            </div>

                            <div>
                                <x-ui.badge :status="$status" />
                            </div>
                        </div>

                        {{-- Timeline Status Sederhana --}}
                        <div class="mt-6">
                            <h3 class="text-lg font-bold text-secondary">Tahapan Status Pendaftaran</h3>

                            <ol class="mt-5 space-y-5 border-l-2 border-slate-200 pl-6">
                                {{-- Tahap 1: Terdaftar --}}
                                <li class="relative">
                                    <span class="absolute -left-[33px] top-0.5 flex h-4 w-4 items-center justify-center rounded-full bg-status-success ring-4 ring-white" aria-hidden="true"></span>
                                    <p class="text-base font-bold text-secondary">1. Terdaftar</p>
                                    <p class="mt-1 text-base text-ink">
                                        Data pendaftaran dan berkas Anda telah diterima oleh sistem
                                        @if ($result['registered_at'])
                                            pada {{ $result['registered_at'] }} WIB.
                                        @endif
                                    </p>
                                </li>

                                {{-- Tahap 2: Penyaringan Awal --}}
                                <li class="relative">
                                    <span
                                        @class([
                                            'absolute -left-[33px] top-0.5 flex h-4 w-4 items-center justify-center rounded-full ring-4 ring-white',
                                            'bg-status-success' => $isPassedFilter,
                                            'bg-amber-600' => $isIneligible,
                                            'bg-status-warning' => ! $isPassedFilter && ! $isIneligible,
                                        ])
                                        aria-hidden="true"
                                    ></span>

                                    @if ($isPassedFilter)
                                        <p class="text-base font-bold text-secondary">2. Lolos Penyaringan Awal</p>
                                        <p class="mt-1 text-base text-ink">
                                            Anda lolos penyaringan awal. Admin / HR LPK akan menghubungi Anda lewat WhatsApp untuk jadwal psikotes, wawancara, dan tahapan selanjutnya.
                                        </p>
                                    @elseif ($isIneligible)
                                        <p class="text-base font-bold text-amber-900">2. Belum Memenuhi Syarat Penyaringan Awal</p>
                                        <p class="mt-1 text-base text-ink">
                                            Pendaftaran Anda belum memenuhi kriteria penyaringan awal program yang dipilih.
                                        </p>
                                    @else
                                        <p class="text-base font-bold text-secondary">2. Penyaringan Awal</p>
                                        <p class="mt-1 text-base text-muted">Sedang dalam proses peninjauan awal.</p>
                                    @endif
                                </li>

                                {{-- Tahap 3: Keputusan Seleksi Akhir --}}
                                @if (! $isIneligible)
                                    <li class="relative">
                                        <span
                                            @class([
                                                'absolute -left-[33px] top-0.5 flex h-4 w-4 items-center justify-center rounded-full ring-4 ring-white',
                                                'bg-status-success' => $isAccepted,
                                                'bg-status-danger' => $isRejected,
                                                'bg-slate-300' => ! $isAccepted && ! $isRejected,
                                            ])
                                            aria-hidden="true"
                                        ></span>

                                        @if ($isAccepted)
                                            <p class="text-base font-bold text-status-success">3. Diterima</p>
                                            <p class="mt-1 text-base text-ink">
                                                Selamat! Anda dinyatakan diterima. Admin LPK akan menghubungi Anda via WhatsApp untuk informasi daftar ulang dan pelatihan asrama.
                                            </p>
                                        @elseif ($isRejected)
                                            <p class="text-base font-bold text-status-danger">3. Belum Diterima</p>
                                            <p class="mt-1 text-base text-ink">
                                                Anda belum dapat diterima pada angkatan ini. Terima kasih atas partisipasi Anda.
                                            </p>
                                        @else
                                            <p class="text-base font-bold text-muted">3. Keputusan Seleksi Akhir</p>
                                            <p class="mt-1 text-base text-muted">
                                                Menunggu pelaksanaan psikotes, wawancara, MCU resmi, dan pengumuman hasil seleksi angkatan.
                                            </p>
                                        @endif
                                    </li>
                                @endif
                            </ol>
                        </div>

                        @if ($whatsappUrl)
                            <div class="mt-8 border-t border-slate-200 pt-5">
                                <x-ui.button :href="$whatsappUrl" target="_blank" rel="noopener noreferrer" variant="outline" size="sm">
                                    Butuh Bantuan? Hubungi Admin via WhatsApp
                                </x-ui.button>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            {{-- FORM PENCARIAN STATUS (di bawah hasil jika sudah ada hasil; di atas jika belum ada hasil) --}}
            <form
                id="status-check-form"
                method="POST"
                action="{{ route('status.check') }}"
                class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8"
            >
                @csrf

                @if ($result)
                    <h2 class="mb-4 text-lg font-bold text-secondary">Cek Pendaftaran Lain</h2>
                @endif

                <div class="grid gap-5 sm:grid-cols-2">
                    <x-ui.input
                        name="registration_code"
                        label="Kode Pendaftaran"
                        placeholder="Contoh: HMP-2026-0001"
                        :value="old('registration_code', request('registration_code'))"
                        :required="true"
                    />

                    <x-ui.input
                        name="birth_date"
                        label="Tanggal Lahir"
                        type="date"
                        :value="old('birth_date', request('birth_date'))"
                        :required="true"
                    />
                </div>

                <div class="mt-6">
                    <x-ui.button
                        id="status-check-submit-btn"
                        type="submit"
                        variant="primary"
                        class="w-full sm:w-auto"
                    >
                        {{ $result ? 'Cek Pendaftaran Lain' : 'Cek Status' }}
                    </x-ui.button>
                </div>
            </form>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Gulir halus ke banner hasil atau pesan tidak ditemukan tanpa tertutup sticky navbar
            const target = document.getElementById('status-result-banner') || document.getElementById('status-not-found-alert');
            if (target) {
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }

            // Loading pada tombol saat memeriksa status untuk mencegah klik berulang
            const form = document.getElementById('status-check-form');
            const submitBtn = document.getElementById('status-check-submit-btn');
            if (!form || !submitBtn) return;

            const originalHtml = submitBtn.innerHTML;
            let isChecking = false;

            form.addEventListener('submit', (event) => {
                if (isChecking) {
                    event.preventDefault();
                    return;
                }

                if (!form.checkValidity()) {
                    return;
                }

                isChecking = true;
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<svg class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle><path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path></svg><span>Memeriksa...</span>';
            });

            window.addEventListener('pageshow', () => {
                isChecking = false;
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalHtml;
            });
        });
    </script>
</x-layouts.public>
