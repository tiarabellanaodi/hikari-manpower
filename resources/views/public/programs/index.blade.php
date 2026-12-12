<x-layouts.public
    title="Program Pelatihan"
    description="Daftar program kerja ke Jepang di LPK Hikari Man Power: Magang, Tokutei Ginou (TG), Engineering, dan informasi Job Matching."
    :breadcrumbs="[
        ['name' => 'Beranda', 'url' => route('home')],
        ['name' => 'Program Pelatihan', 'url' => route('programs.index')],
    ]"
>
    <x-ui.page-hero
        title="Program Pelatihan & Penyaluran"
        subtitle="Tiga program pendaftaran daring (Magang, Tokutei Ginou, Engineering) serta layanan informasi Job Matching bagi kandidat bersertifikat."
        page-key="program"
        :settings="$settings"
    >
        <x-slot:top>
            <x-ui.batch-status :open-batch="$openBatch" theme="dark" />
        </x-slot:top>
    </x-ui.page-hero>

    <section class="bg-white py-14">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            <div class="grid gap-6 md:grid-cols-2">
                @foreach ($programs as $program)
                    <x-ui.program-card
                        data-reveal
                        style="--reveal-delay: {{ $loop->index * 90 }}ms"
                        :name="$program->name"
                        :short-description="$program->short_description ?? \Illuminate\Support\Str::limit(strip_tags((string) $program->description), 160)"
                        :duration="$program->duration"
                        :is-registrable="$program->is_registrable"
                        :detail-url="route('programs.show', $program)"
                        :register-url="$program->is_registrable ? route('register.index', ['program' => $program->slug]) : null"
                    />
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-surface py-14">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            <div data-reveal class="card-hover rounded-2xl border border-slate-200 bg-white p-6 sm:p-8">
                <h2 class="text-2xl font-bold text-secondary">Catatan Usia &amp; Jalur Job Matching</h2>
                <p class="mt-3 text-base leading-relaxed text-ink">
                    Program <strong>Magang</strong>, <strong>Tokutei Ginou (TG)</strong>, dan <strong>Engineering</strong> diperuntukkan bagi calon peserta berusia <strong>18–30 tahun</strong> dengan pendidikan minimal setara SMA/SMK.
                </p>
                <p class="mt-3 text-base leading-relaxed text-ink">
                    Bagi pengunjung yang berusia <strong>di atas 30 tahun</strong> dan sudah memiliki sertifikasi bahasa Jepang serta sertifikasi keterampilan bidang, silakan meninjau halaman informasi <strong>Job Matching</strong> atau berkonsultasi langsung dengan tim LPK melalui WhatsApp.
                </p>
                <div class="mt-6 flex flex-wrap gap-3">
                    <x-ui.button :href="route('requirements')" variant="outline">
                        Lihat Syarat Lengkap
                    </x-ui.button>
                    @if ($jobMatchingProgram)
                        <x-ui.button :href="route('programs.show', $jobMatchingProgram)" variant="secondary">
                            Info Job Matching
                        </x-ui.button>
                    @endif
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>
