<x-layouts.public
    title="Alumni & Testimoni"
    description="Daftar alumni dan testimoni peserta LPK Hikari Man Power Purwakarta yang telah berangkat dan bekerja di Jepang."
    :breadcrumbs="[
        ['name' => 'Beranda', 'url' => route('home')],
        ['name' => 'Alumni & Testimoni', 'url' => route('alumni')],
    ]"
>
    <x-ui.page-hero
        title="Alumni & Testimoni"
        subtitle="Cerita dan pengalaman alumni LPK Hikari Man Power yang telah menyelesaikan pelatihan asrama dan berangkat bekerja ke Jepang."
        page-key="alumni"
        :settings="$settings"
    />

    <section class="bg-white py-14">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            {{-- Filter Per Program --}}
            @if ($programFilters->isNotEmpty())
                <div data-reveal class="flex flex-wrap items-center gap-2.5" role="navigation" aria-label="Filter testimoni berdasarkan program">
                    <a
                        href="{{ route('alumni') }}"
                        @class([
                            'inline-flex min-h-10 items-center rounded-lg border px-4 py-1.5 text-sm font-semibold transition-colors',
                            'border-secondary bg-secondary text-white' => $selectedProgram === '',
                            'border-slate-300 bg-white text-secondary hover:bg-surface' => $selectedProgram !== '',
                        ])
                    >
                        Semua Program
                    </a>

                    @foreach ($programFilters as $programName)
                        <a
                            href="{{ route('alumni', ['program' => $programName]) }}"
                            @class([
                                'inline-flex min-h-10 items-center rounded-lg border px-4 py-1.5 text-sm font-semibold transition-colors',
                                'border-secondary bg-secondary text-white' => $selectedProgram === $programName,
                                'border-slate-300 bg-white text-secondary hover:bg-surface' => $selectedProgram !== $programName,
                            ])
                        >
                            {{ $programName }}
                        </a>
                    @endforeach
                </div>
            @endif

            @if ($testimonials->isEmpty())
                <div class="mt-8">
                    <x-ui.alert variant="info">
                        Belum ada data alumni atau testimoni untuk filter yang dipilih.
                    </x-ui.alert>
                </div>
            @else
                <div class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($testimonials as $testimonial)
                        @php
                            $cleanName = trim(preg_replace('/^\[DUMMY\]\s*/', '', $testimonial->name));
                            $words = preg_split('/\s+/', $cleanName) ?: [];
                            $initials = strtoupper(substr($words[0] ?? 'A', 0, 1) . substr($words[1] ?? '', 0, 1));
                        @endphp
                        <article
                            data-reveal
                            style="--reveal-delay: {{ ($loop->index % 6) * 80 }}ms"
                            class="card-hover flex h-full flex-col justify-between rounded-2xl border border-slate-200 bg-surface/50 p-6 shadow-xs"
                        >
                            <div>
                                <div class="flex items-center gap-4">
                                    @if ($testimonial->photo_path)
                                        <img
                                            src="{{ asset('storage/' . $testimonial->photo_path) }}"
                                            alt="Foto {{ $testimonial->name }}"
                                            class="h-14 w-14 shrink-0 rounded-full object-cover ring-2 ring-white"
                                            loading="lazy"
                                            decoding="async"
                                        >
                                    @else
                                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-secondary text-base font-bold text-white" aria-hidden="true">
                                            {{ $initials }}
                                        </div>
                                    @endif

                                    <div>
                                        <h2 class="text-lg font-bold text-secondary">{{ $testimonial->name }}</h2>
                                        @if ($testimonial->program_name)
                                            <p class="text-sm font-medium text-muted">
                                                {{ $testimonial->program_name }}
                                                @if ($testimonial->batch_year)
                                                    &bull; Angkatan {{ $testimonial->batch_year }}
                                                @endif
                                            </p>
                                        @endif
                                    </div>
                                </div>

                                @if ($testimonial->placement)
                                    <div class="mt-4">
                                        <x-ui.badge variant="info">{{ $testimonial->placement }}</x-ui.badge>
                                    </div>
                                @endif

                                <p class="mt-4 text-base leading-relaxed text-ink">
                                    &ldquo;{{ $testimonial->quote }}&rdquo;
                                </p>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <section class="bg-navy-dark py-14 text-white">
        <div class="mx-auto max-w-4xl px-4 text-center sm:px-6">
            <x-ui.batch-status :open-batch="$openBatch" theme="dark" />
            <h2 class="mt-4 text-2xl font-extrabold text-white sm:text-3xl">Ingin Menjadi Bagian dari Alumni Berikutnya?</h2>
            <p class="mx-auto mt-2 max-w-2xl text-base text-white/85">
                Pelajari program pelatihan yang tersedia atau langsung ajukan pendaftaran online.
            </p>
            <div class="mt-6 flex flex-wrap items-center justify-center gap-4">
                <x-ui.button :href="route('register.index')" variant="primary" size="lg">
                    Daftar Sekarang
                </x-ui.button>
                <x-ui.button :href="route('programs.index')" variant="outline-light" size="lg">
                    Lihat Program
                </x-ui.button>
            </div>
        </div>
    </section>
</x-layouts.public>
