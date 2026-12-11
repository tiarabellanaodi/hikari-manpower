<x-layouts.public
    title="Cek Status Pendaftaran"
    description="Cek status pendaftaran peserta LPK Hikari Man Power Purwakarta menggunakan kode pendaftaran dan tanggal lahir."
>
    <x-ui.page-hero
        title="Cek Status Pendaftaran"
        subtitle="Masukkan kode pendaftaran dan tanggal lahir Anda untuk melihat perkembangan status seleksi."
        :settings="$settings"
    />

    <section class="bg-surface py-12 sm:py-16">
        <div class="mx-auto max-w-2xl space-y-6 px-4 sm:px-6">
            {{-- Form Pencarian Status --}}
            <form
                method="POST"
                action="{{ route('status.check') }}"
                class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8"
            >
                @csrf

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
                    <x-ui.button type="submit" variant="primary" class="w-full sm:w-auto">
                        Cek Status
                    </x-ui.button>
                </div>
            </form>

            @if ($notFound)
                <x-ui.alert variant="error" title="Data Pendaftaran Tidak Ditemukan">
                    Data pendaftaran tidak ditemukan. Pastikan kode pendaftaran dan tanggal lahir yang Anda masukkan sudah benar.
                </x-ui.alert>
            @endif

            @if ($result)
                @php
                    $status = $result['status'];
                    $isIneligible = $status === 'ineligible';
                    $isPassedFilter = in_array($status, ['passed_filter', 'accepted', 'rejected'], true);
                    $isAccepted = $status === 'accepted';
                    $isRejected = $status === 'rejected';
                    $isOver30 = (bool) ($result['is_over_30'] ?? false);
                @endphp

                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8">
                    <div class="flex flex-wrap items-start justify-between gap-4 border-b border-slate-200 pb-5">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-muted">Kode Pendaftaran</p>
                            <p class="mt-1 font-mono text-xl font-bold text-secondary">{{ $result['registration_code'] }}</p>
                            <p class="mt-2 text-base font-semibold text-ink">{{ $result['masked_name'] }}</p>
                            <p class="text-sm text-muted">{{ $result['program_name'] }} &bull; {{ $result['batch_name'] }}</p>
                        </div>

                        <div>
                            <x-ui.badge :status="$status" />
                        </div>
                    </div>

                    {{-- Timeline Status Sederhana --}}
                    <div class="mt-6">
                        <h2 class="text-lg font-bold text-secondary">Alur Status Pendaftaran</h2>

                        <ol class="mt-5 space-y-5 border-l-2 border-slate-200 pl-6">
                            {{-- Tahap 1: Terdaftar --}}
                            <li class="relative">
                                <span class="absolute -left-[33px] top-0.5 flex h-4 w-4 items-center justify-center rounded-full bg-status-success ring-4 ring-white" aria-hidden="true"></span>
                                <p class="text-base font-bold text-secondary">1. Terdaftar</p>
                                <p class="mt-1 text-sm text-ink">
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
                                        'bg-status-danger' => $isIneligible,
                                        'bg-status-warning' => ! $isPassedFilter && ! $isIneligible,
                                    ])
                                    aria-hidden="true"
                                ></span>

                                @if ($isPassedFilter)
                                    <p class="text-base font-bold text-secondary">2. Lolos Penyaringan Awal</p>
                                    <p class="mt-1 text-sm text-ink">
                                        Anda lolos penyaringan awal. Tim Admin / HR LPK akan menghubungi Anda melalui WhatsApp untuk informasi jadwal psikotes, wawancara, dan tahapan seleksi berikutnya.
                                    </p>
                                @elseif ($isIneligible)
                                    <p class="text-base font-bold text-status-danger">2. Belum Memenuhi Syarat Penyaringan Awal</p>
                                    <p class="mt-1 text-sm text-ink">
                                        Berdasarkan hasil penyaringan awal sistem, pendaftaran Anda saat ini belum memenuhi kriteria persyaratan dasar program. Hasil ini bersifat penyaringan awal administrasi dan pernyataan, bukan hasil pemeriksaan medis resmi.
                                    </p>
                                    @if ($isOver30 && $jobMatchingProgram)
                                        <p class="mt-2 text-sm text-ink">
                                            Untuk usia di atas 30 tahun yang telah memiliki sertifikasi bahasa dan bidang, silakan lihat
                                            <a href="{{ route('programs.show', $jobMatchingProgram) }}" class="font-semibold text-secondary underline">Informasi Job Matching</a>.
                                        </p>
                                    @endif
                                @else
                                    <p class="text-base font-bold text-secondary">2. Penyaringan Awal</p>
                                    <p class="mt-1 text-sm text-muted">Sedang dalam proses peninjauan awal.</p>
                                @endif
                            </li>

                            {{-- Tahap 3: Keputusan Seleksi Akhir (hanya relevan jika tidak gugur di awal) --}}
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
                                        <p class="mt-1 text-sm text-ink">
                                            Selamat! Anda dinyatakan diterima pada angkatan ini. Tim LPK Hikari Man Power akan menghubungi Anda melalui WhatsApp untuk persiapan daftar ulang dan pelatihan asrama.
                                        </p>
                                    @elseif ($isRejected)
                                        <p class="text-base font-bold text-status-danger">3. Belum Diterima</p>
                                        <p class="mt-1 text-sm text-ink">
                                            Terima kasih telah mengikuti proses seleksi di LPK Hikari Man Power. Anda belum dapat diterima pada angkatan ini. Anda tetap dapat mencoba kembali pada angkatan berikutnya.
                                        </p>
                                    @else
                                        <p class="text-base font-bold text-muted">3. Keputusan Seleksi Akhir</p>
                                        <p class="mt-1 text-sm text-muted">
                                            Menunggu pelaksanaan psikotes, wawancara, dan pengumuman hasil seleksi angkatan.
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
            @endif
        </div>
    </section>
</x-layouts.public>
