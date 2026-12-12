<x-layouts.public
    title="Alur Pendaftaran"
    description="Alur pendaftaran dan seleksi peserta LPK Hikari Man Power Purwakarta dari daftar daring, filter awal, psikotes, wawancara, hingga perankingan SAW."
    :breadcrumbs="[
        ['name' => 'Beranda', 'url' => route('home')],
        ['name' => 'Alur Pendaftaran', 'url' => route('flow')],
    ]"
>
    <x-ui.page-hero
        title="Alur Pendaftaran & Seleksi"
        subtitle="Lima langkah jelas mulai dari pengisian formulir online hingga pelatihan 6 bulan di asrama dan pemberangkatan satu pintu ke Jepang."
        page-key="alur"
        :settings="$settings"
    >
        <x-slot:top>
            <x-ui.batch-status :open-batch="$openBatch" theme="dark" />
        </x-slot:top>
    </x-ui.page-hero>

    <section class="bg-white py-14">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            @include('public.partials.registration-steps')

            <div data-reveal class="card-hover mt-10 rounded-2xl border border-slate-200 bg-surface p-6 sm:p-8">
                <h2 class="text-xl font-bold text-secondary">Penilaian Seleksi Berbasis Metode SAW</h2>
                <p class="mt-2 text-base leading-relaxed text-ink">
                    Peserta yang lolos penyaringan awal (Tahap 1) akan dinilai oleh tim HR LPK berdasarkan kriteria yang telah ditetapkan (seperti pendidikan, hasil psikotes, wawancara, kesiapan biaya, domisili, dan usia), kemudian diranking per angkatan menggunakan metode <strong>Simple Additive Weighting (SAW)</strong> sesuai kapasitas kuota angkatan.
                </p>
                <div class="mt-6 flex flex-wrap gap-3">
                    <x-ui.button :href="route('register.index')" variant="primary">
                        Daftar Sekarang
                    </x-ui.button>
                    <x-ui.button :href="route('requirements')" variant="outline">
                        Periksa Syarat Pendaftaran
                    </x-ui.button>
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>
