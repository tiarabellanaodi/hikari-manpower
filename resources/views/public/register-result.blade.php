<x-layouts.public
    title="Hasil Pendaftaran"
    description="Ringkasan hasil pendaftaran dan penyaringan awal peserta LPK Hikari Man Power Purwakarta."
    :noindex="true"
>
    <x-ui.page-hero
        title="Hasil Pendaftaran"
        subtitle="Simpan kode pendaftaran Anda untuk mengecek perkembangan status seleksi kapan saja."
        :settings="$settings"
        :animate="false"
    />

    <section class="bg-surface py-12 sm:py-16">
        <div class="mx-auto max-w-2xl px-4 sm:px-6">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8">
                @php
                    $isPassed = ($result['status'] ?? '') === 'passed_filter';
                    $isOver30 = (bool) ($result['is_over_30'] ?? false);
                @endphp

                <div class="text-center">
                    <p class="text-sm font-semibold uppercase tracking-wider text-muted">Kode Pendaftaran Anda</p>
                    <p class="mt-2 inline-block rounded-xl border border-secondary/25 bg-surface px-5 py-3 font-mono text-2xl font-extrabold tracking-wider text-secondary">
                        {{ $result['registration_code'] }}
                    </p>
                    <div class="mt-4 flex justify-center">
                        <x-ui.badge :status="$result['status']" />
                    </div>
                </div>

                <dl class="mt-6 grid gap-3 rounded-xl border border-slate-200 bg-surface/60 p-4 text-sm sm:grid-cols-2">
                    <div>
                        <dt class="font-semibold text-muted">Angkatan</dt>
                        <dd class="mt-0.5 font-medium text-ink">{{ $result['batch_name'] }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-muted">Program Pilihan</dt>
                        <dd class="mt-0.5 font-medium text-ink">{{ $result['program_name'] }}</dd>
                    </div>
                </dl>

                <div class="mt-6 space-y-4">
                    @if ($isPassed)
                        <x-ui.alert variant="success" title="Lolos Penyaringan Awal">
                            Terima kasih telah mendaftar di <strong>LPK Hikari Man Power</strong>. Berdasarkan hasil penyaringan awal, data pendaftaran Anda memenuhi persyaratan dasar. Tim Admin / HR kami akan menghubungi Anda melalui <strong>WhatsApp</strong> untuk informasi jadwal tahap selanjutnya (psikotes, wawancara, dan MCU resmi).
                        </x-ui.alert>
                    @else
                        <x-ui.alert variant="warning" title="Belum Memenuhi Syarat Penyaringan Awal">
                            Terima kasih telah mendaftar di <strong>LPK Hikari Man Power</strong>. Berdasarkan hasil <strong>penyaringan awal sistem</strong>, pendaftaran Anda saat ini belum memenuhi kriteria persyaratan dasar program yang dipilih. Hasil ini merupakan penyaringan awal administrasi dan pernyataan, bukan hasil pemeriksaan medis resmi. Apabila memerlukan penjelasan lebih lanjut, tim admin kami dapat dihubungi melalui WhatsApp.
                        </x-ui.alert>

                        @if ($isOver30)
                            <x-ui.alert variant="info" title="Rekomendasi Jalur Job Matching">
                                Untuk calon peserta berusia di atas 30 tahun yang sudah memiliki sertifikasi bahasa Jepang dan sertifikasi bidang kerja, Anda dapat meninjau layanan informasi <strong>Job Matching</strong> LPK Hikari Man Power.
                                @if ($jobMatchingProgram)
                                    <div class="mt-3">
                                        <x-ui.button :href="route('programs.show', $jobMatchingProgram)" variant="secondary" size="sm">
                                            Lihat Informasi Job Matching
                                        </x-ui.button>
                                    </div>
                                @endif
                            </x-ui.alert>
                        @endif
                    @endif
                </div>

                <div class="mt-8 flex flex-wrap items-center justify-center gap-3 border-t border-slate-200 pt-6">
                    <x-ui.button :href="route('status.index')" variant="primary">
                        Cek Status Pendaftaran
                    </x-ui.button>
                    @if ($whatsappUrl)
                        <x-ui.button :href="$whatsappUrl" target="_blank" rel="noopener noreferrer" variant="outline">
                            Hubungi Admin via WhatsApp
                        </x-ui.button>
                    @endif
                    <x-ui.button :href="route('home')" variant="secondary">
                        Kembali ke Beranda
                    </x-ui.button>
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>
