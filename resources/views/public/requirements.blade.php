<x-layouts.public
    title="Syarat Pendaftaran"
    description="Syarat pendaftaran LPK Hikari Man Power Purwakarta: usia 18–30 tahun, minimal setara SMA, pernyataan kesehatan awal, dan berkas persyaratan."
    :breadcrumbs="[
        ['name' => 'Beranda', 'url' => route('home')],
        ['name' => 'Syarat Pendaftaran', 'url' => route('requirements')],
    ]"
>
    <x-ui.page-hero
        title="Syarat Pendaftaran Peserta"
        subtitle="Pelajari ketentuan penyaringan awal dan berkas yang perlu disiapkan sebelum mengisi formulir pendaftaran daring."
        page-key="syarat"
        :settings="$settings"
    >
        <x-slot:top>
            <x-ui.batch-status :open-batch="$openBatch" theme="dark" />
        </x-slot:top>
    </x-ui.page-hero>

    <section class="bg-white py-14">
        <div class="mx-auto max-w-6xl space-y-8 px-4 sm:px-6">
            <div class="grid gap-6 md:grid-cols-3">
                <div data-reveal style="--reveal-delay: 0ms" class="card-hover rounded-2xl border border-slate-200 bg-surface/60 p-6">
                    <x-ui.badge variant="info">Tahap 1 &bull; Usia</x-ui.badge>
                    <h2 class="mt-3 text-xl font-bold text-secondary">Usia 18–30 Tahun</h2>
                    <p class="mt-2 text-base leading-relaxed text-ink">
                        Berlaku untuk seluruh program pendaftaran daring (Magang, Tokutei Ginou, dan Engineering), dihitung otomatis dari tanggal lahir saat mendaftar.
                    </p>
                </div>

                <div data-reveal style="--reveal-delay: 90ms" class="card-hover rounded-2xl border border-slate-200 bg-surface/60 p-6">
                    <x-ui.badge variant="info">Tahap 1 &bull; Pendidikan</x-ui.badge>
                    <h2 class="mt-3 text-xl font-bold text-secondary">Minimal Setara SMA</h2>
                    <p class="mt-2 text-base leading-relaxed text-ink">
                        Lulusan SMA, SMK, Paket C, D3, atau S1. Program Engineering dapat memiliki ketentuan bidang teknik tambahan sesuai kebutuhan perusahaan di Jepang.
                    </p>
                </div>

                <div data-reveal style="--reveal-delay: 180ms" class="card-hover rounded-2xl border border-slate-200 bg-surface/60 p-6">
                    <x-ui.badge variant="warning">Tahap 1 &bull; Kesehatan</x-ui.badge>
                    <h2 class="mt-3 text-xl font-bold text-secondary">Pernyataan Kesehatan Awal</h2>
                    <p class="mt-2 text-base leading-relaxed text-ink">
                        Tidak memiliki riwayat penyakit menular tak tersembuhkan (HIV, TBC, hepatitis), penyakit berat (jantung, kanker), patah tulang tak dapat disembuhkan, atau buta warna (parsial maupun total).
                    </p>
                </div>
            </div>

            <div data-reveal class="space-y-4">
                <x-ui.alert variant="warning" title="Penting Mengenai Pemeriksaan Kesehatan (MCU)">
                    Penyaringan kesehatan pada formulir pendaftaran daring hanyalah penyaringan awal berdasarkan pernyataan calon peserta. Pemeriksaan kesehatan resmi (<strong>Medical Check-Up / MCU</strong>) tetap dilaksanakan oleh LPK di luar sistem.
                </x-ui.alert>

                <x-ui.alert variant="info" title="Berusia di Atas 30 Tahun?">
                    Jika usia Anda di atas 30 tahun dan sudah memiliki sertifikasi bahasa Jepang serta sertifikasi bidang kerja, Anda dapat meninjau layanan
                    @if ($jobMatchingProgram)
                        <a href="{{ route('programs.show', $jobMatchingProgram) }}" class="font-semibold underline">Informasi Job Matching</a>.
                    @else
                        Informasi Job Matching.
                    @endif
                </x-ui.alert>
            </div>
        </div>
    </section>

    <section class="bg-surface py-14">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            <div data-reveal>
                <h2 class="text-2xl font-bold text-secondary">Berkas yang Perlu Disiapkan</h2>
                <p class="mt-2 text-base text-muted">
                    Seluruh berkas diunggah melalui formulir pendaftaran daring dan disimpan secara aman di penyimpanan privat LPK.
                </p>
            </div>

            <ul class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
                @foreach (['CV / Daftar Riwayat Hidup', 'Kartu Tanda Penduduk (KTP)', 'Kartu Keluarga (KK)', 'Ijazah Terakhir', 'Transkrip Nilai'] as $doc)
                    <li
                        data-reveal
                        style="--reveal-delay: {{ $loop->index * 80 }}ms"
                        class="card-hover rounded-xl border border-slate-200 bg-white p-4 font-semibold text-secondary"
                    >
                        {{ $doc }}
                    </li>
                @endforeach
            </ul>

            <div class="mt-8 flex flex-wrap gap-3">
                <x-ui.button :href="route('register.index')" variant="primary">
                    Daftar Sekarang
                </x-ui.button>
                <x-ui.button :href="route('flow')" variant="outline">
                    Lihat Alur Pendaftaran
                </x-ui.button>
            </div>
        </div>
    </section>
</x-layouts.public>
