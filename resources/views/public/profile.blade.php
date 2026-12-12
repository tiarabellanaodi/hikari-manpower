<x-layouts.public
    title="Profil LPK"
    description="Profil LPK Hikari Man Power Purwakarta: sejarah, status Sending Organization (SO), pelatihan satu pintu, dan daftar Tim Kami."
    :breadcrumbs="[
        ['name' => 'Beranda', 'url' => route('home')],
        ['name' => 'Profil LPK', 'url' => route('profile')],
    ]"
>
    <x-ui.page-hero
        title="Profil LPK Hikari Man Power"
        subtitle="Lembaga Pelatihan Kerja dan Sending Organization (SO) pemberangkatan ke Jepang satu pintu di Kabupaten Purwakarta, Jawa Barat."
        page-key="profil"
        :settings="$settings"
    >
        <x-slot:top>
            <x-ui.batch-status :open-batch="$openBatch" theme="dark" />
        </x-slot:top>
    </x-ui.page-hero>

    <section class="bg-white py-14">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            <div class="grid gap-10 lg:grid-cols-3">
                <div data-reveal class="lg:col-span-2">
                    <h2 class="text-2xl font-bold text-secondary">Sejarah, Status SO, &amp; Visi Lembaga</h2>
                    <div class="mt-4 space-y-4 text-base leading-relaxed text-ink">
                        {!! $settings['lpk_profile'] ?? '<p>Profil LPK belum diisi melalui panel admin.</p>' !!}
                    </div>
                </div>

                <aside data-reveal style="--reveal-delay: 90ms" class="card-hover rounded-2xl border border-slate-200 bg-surface p-6">
                    <h3 class="text-lg font-bold text-secondary">Fakta Singkat LPK</h3>
                    <dl class="mt-4 space-y-4 text-base">
                        <div class="border-b border-slate-200 pb-3">
                            <dt class="text-sm font-semibold text-muted">Tahun Berdiri</dt>
                            <dd class="mt-0.5 font-bold text-secondary">2019</dd>
                        </div>
                        <div class="border-b border-slate-200 pb-3">
                            <dt class="text-sm font-semibold text-muted">Status Legalitas</dt>
                            <dd class="mt-0.5 font-bold text-secondary">Sending Organization (SO) sejak 2020</dd>
                        </div>
                        <div class="border-b border-slate-200 pb-3">
                            <dt class="text-sm font-semibold text-muted">Layanan</dt>
                            <dd class="mt-0.5 font-bold text-secondary">Pelatihan &amp; Keberangkatan Satu Pintu</dd>
                        </div>
                        <div class="border-b border-slate-200 pb-3">
                            <dt class="text-sm font-semibold text-muted">Lama Pelatihan</dt>
                            <dd class="mt-0.5 font-bold text-secondary">6 bulan di asrama</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-semibold text-muted">Penerimaan Peserta</dt>
                            <dd class="mt-0.5 font-bold text-secondary">2 kali/tahun (&plusmn;20 orang/angkatan)</dd>
                        </div>
                    </dl>

                    <div class="mt-6 flex flex-col gap-3">
                        <x-ui.button :href="route('programs.index')" variant="secondary" class="w-full">
                            Lihat Program
                        </x-ui.button>
                        <x-ui.button :href="route('register.index')" variant="primary" class="w-full">
                            Daftar Sekarang
                        </x-ui.button>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    {{-- Tim Kami (Staf LPK dari database) --}}
    <section class="bg-surface py-14 sm:py-16">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            <div class="max-w-2xl">
                <h2 class="text-2xl font-bold text-secondary sm:text-3xl">Tim Kami</h2>
                <p class="mt-2 text-base text-muted">
                    Pengurus, staf seleksi, dan pengajar yang mendampingi peserta sejak pendaftaran hingga pemberangkatan ke Jepang.
                </p>
            </div>

            @if ($staffMembers->isEmpty())
                <div class="mt-8">
                    <x-ui.alert variant="info">Data staf belum diisi melalui panel admin.</x-ui.alert>
                </div>
            @else
                <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($staffMembers as $staff)
                        @php
                            $cleanName = trim(preg_replace('/^\[DUMMY\]\s*/', '', $staff->name));
                            $words = preg_split('/\s+/', $cleanName) ?: [];
                            $initials = strtoupper(substr($words[0] ?? 'S', 0, 1) . substr($words[1] ?? '', 0, 1));
                        @endphp
                        <article
                            data-reveal
                            style="--reveal-delay: {{ $loop->index * 90 }}ms"
                            class="card-hover flex h-full flex-col rounded-2xl border border-slate-200 bg-white p-6 text-center shadow-xs"
                        >
                            <div class="mx-auto">
                                @if ($staff->photo_path)
                                    <img
                                        src="{{ asset('storage/' . $staff->photo_path) }}"
                                        alt="Foto {{ $staff->name }}"
                                        class="h-24 w-24 rounded-full object-cover ring-4 ring-surface"
                                        loading="lazy"
                                        decoding="async"
                                    >
                                @else
                                    <div class="flex h-24 w-24 items-center justify-center rounded-full bg-secondary text-2xl font-bold text-white ring-4 ring-surface" aria-hidden="true">
                                        {{ $initials }}
                                    </div>
                                @endif
                            </div>

                            <h3 class="mt-4 text-lg font-bold text-secondary">{{ $staff->name }}</h3>
                            <p class="mt-1 text-sm font-semibold text-muted">{{ $staff->position }}</p>

                            @if ($staff->bio)
                                <p class="mt-3 text-sm leading-relaxed text-ink">{{ $staff->bio }}</p>
                            @endif
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
</x-layouts.public>
