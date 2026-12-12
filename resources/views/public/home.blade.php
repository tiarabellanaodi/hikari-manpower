@php
    $orgSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'EducationalOrganization',
        'name' => 'LPK Hikari Man Power',
        'url' => url('/'),
        'description' => 'Lembaga Pelatihan Kerja dan Sending Organization (SO) pemberangkatan kerja ke Jepang satu pintu di Purwakarta, Jawa Barat.',
    ];

    if (file_exists(public_path('images/logo.png'))) {
        $orgSchema['logo'] = asset('images/logo.png');
    }

    if (! empty($settings['phone_display'])) {
        $orgSchema['telephone'] = trim((string) $settings['phone_display']);
    }

    if (! empty($settings['email'])) {
        $orgSchema['email'] = trim((string) $settings['email']);
    }

    if (! empty($settings['address'])) {
        $orgSchema['address'] = [
            '@type' => 'PostalAddress',
            'streetAddress' => trim((string) $settings['address']),
            'addressLocality' => 'Purwakarta',
            'addressRegion' => 'Jawa Barat',
            'addressCountry' => 'ID',
        ];
    }

    $sameAs = array_values(array_filter([
        $settings['facebook_url'] ?? null,
        $settings['instagram_url'] ?? null,
        $settings['tiktok_url'] ?? null,
    ], fn ($url) => is_string($url) && trim($url) !== ''));

    if (count($sameAs) > 0) {
        $orgSchema['sameAs'] = $sameAs;
    }
@endphp

<x-layouts.public
    title="Beranda"
    description="LPK Hikari Man Power Purwakarta — Sending Organization (SO) resmi pelatihan 6 bulan di asrama dan pemberangkatan kerja ke Jepang satu pintu."
    :json-ld="$orgSchema"
>
    {{-- 1. Hero Section (Gambar dari site_settings / public/images/hero.jpg / fallback latar navy + overlay navy) --}}
    @php
        $heroImagePath = $settings['hero_image'] ?? null;
        $heroImageUrl = null;

        if (! empty($heroImagePath) && \Illuminate\Support\Facades\Storage::disk('public')->exists($heroImagePath)) {
            $heroImageUrl = asset('storage/' . $heroImagePath);
        } elseif (file_exists(public_path('images/hero.jpg'))) {
            $heroImageUrl = asset('images/hero.jpg');
        }
    @endphp
    <section class="relative overflow-hidden bg-navy-dark py-16 text-white sm:py-20">
        @if ($heroImageUrl)
            <img
                src="{{ $heroImageUrl }}"
                alt="Pelatihan dan persiapan kerja ke Jepang di LPK Hikari Man Power Purwakarta"
                data-hero-bg
                class="absolute inset-0 h-full w-full object-cover object-center"
                loading="eager"
                fetchpriority="high"
                decoding="async"
            >
            <div class="absolute inset-0 bg-gradient-to-r from-navy-dark/90 via-navy-dark/80 to-navy-dark/65" aria-hidden="true"></div>
        @endif
        <div class="pointer-events-none absolute -top-20 -right-20 h-72 w-72 rounded-full bg-primary/20" aria-hidden="true"></div>
        <div class="relative z-10 mx-auto max-w-6xl px-4 sm:px-6">
            <div data-hero-reveal style="--hero-delay: 0ms">
                <x-ui.batch-status :open-batch="$openBatch" theme="dark" />
            </div>

            <h1 data-hero-reveal style="--hero-delay: 90ms" class="mt-6 max-w-3xl text-3xl font-extrabold leading-tight tracking-tight text-white sm:text-5xl">
                Pelatihan &amp; Pemberangkatan Kerja ke Jepang Satu Pintu di Purwakarta
            </h1>

            <p data-hero-reveal style="--hero-delay: 180ms" class="mt-4 max-w-2xl text-base leading-relaxed text-white/85 sm:text-lg">
                LPK Hikari Man Power berdiri sejak 2019 dan berstatus Sending Organization (SO) resmi sejak 2020. Pelatihan bahasa dan budaya Jepang selama 6 bulan di asrama dengan proses yang jelas dan transparan.
            </p>

            <div data-hero-reveal style="--hero-delay: 270ms" class="mt-8 flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-center sm:gap-4">
                <x-ui.button :href="route('register.index')" variant="primary" size="lg" class="w-full sm:w-auto">
                    Daftar Sekarang
                </x-ui.button>

                <x-ui.button :href="route('status.index')" variant="outline-light" size="lg" class="w-full sm:w-auto">
                    Cek Status Pendaftaran
                </x-ui.button>

                @if ($whatsappUrl)
                    <a
                        href="{{ $whatsappUrl }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex min-h-11 items-center justify-center rounded-lg px-3 py-2 text-base font-semibold text-white/90 underline underline-offset-4 transition-colors hover:text-white sm:ms-1"
                    >
                        Konsultasi via WhatsApp
                    </a>
                @endif
            </div>
        </div>
    </section>

    {{-- 2. Keunggulan LPK (Latar Putih) --}}
    <section class="bg-white py-14 sm:py-16">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            <div data-reveal class="max-w-2xl">
                <h2 class="text-2xl font-bold text-secondary sm:text-3xl">Mengapa Memilih LPK Hikari Man Power?</h2>
                <p class="mt-2 text-base text-muted">
                    Satu-satunya LPK pemberangkatan ke Jepang berstatus Sending Organization (SO) di Kabupaten Purwakarta.
                </p>
            </div>

            @php
                $advantages = [
                    [
                        'title' => 'Berstatus Sending Organization (SO)',
                        'desc' => 'Berdiri sejak 2019 dan berizin SO sejak 2020, sehingga proses pelatihan hingga pemberangkatan legal dan terjamin.',
                    ],
                    [
                        'title' => 'Pelatihan & Keberangkatan Satu Pintu',
                        'desc' => 'Seluruh tahapan dari belajar bahasa, wawancara user, pengurusan dokumen, sampai berangkat ditangani dalam satu lembaga.',
                    ],
                    [
                        'title' => 'Pelatihan 6 Bulan di Asrama',
                        'desc' => 'Pembinaan intensif bahasa Jepang, etos kerja, dan kedisiplinan di lingkungan asrama yang terarah.',
                    ],
                    [
                        'title' => 'Kelas Terfokus (20 Peserta/Angkatan)',
                        'desc' => 'Penerimaan dua kali setahun dengan kapasitas rata-rata 20 peserta per angkatan agar pendampingan maksimal.',
                    ],
                ];
            @endphp

            <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($advantages as $item)
                    <div
                        data-reveal
                        style="--reveal-delay: {{ $loop->index * 90 }}ms"
                        class="card-hover rounded-2xl border border-slate-200 bg-surface/60 p-6"
                    >
                        <div class="h-1.5 w-10 rounded-full bg-primary" aria-hidden="true"></div>
                        <h3 class="mt-4 text-lg font-bold text-secondary">{{ $item['title'] }}</h3>
                        <p class="mt-2 text-base leading-relaxed text-ink">{{ $item['desc'] }}</p>
                    </div>
                @endforeach
            </div>

            <div data-reveal class="mt-8">
                <x-ui.button :href="route('profile')" variant="outline">
                    Pelajari Profil LPK Selengkapnya
                </x-ui.button>
            </div>
        </div>
    </section>

    {{-- 3. Ringkasan Program (Latar Surface) --}}
    <section class="bg-surface py-14 sm:py-16">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            <div data-reveal class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div class="max-w-2xl">
                    <h2 class="text-2xl font-bold text-secondary sm:text-3xl">Program Pelatihan &amp; Penyaluran</h2>
                    <p class="mt-2 text-base text-muted">
                        Pilih program yang sesuai dengan latar belakang pendidikan dan tujuan karier Anda di Jepang.
                    </p>
                </div>
                <x-ui.button :href="route('programs.index')" variant="outline" size="sm">
                    Lihat Semua Program
                </x-ui.button>
            </div>

            <div class="mt-8 grid gap-6 md:grid-cols-2">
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

    {{-- 4. Alur Pendaftaran Bergambar Langkah (Latar Putih) --}}
    <section class="bg-white py-14 sm:py-16">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            <div data-reveal class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div class="max-w-2xl">
                    <h2 class="text-2xl font-bold text-secondary sm:text-3xl">Alur Pendaftaran &amp; Seleksi</h2>
                    <p class="mt-2 text-base text-muted">
                        Tahapan pendaftaran daring hingga pemberangkatan yang transparan dari awal.
                    </p>
                </div>
                <x-ui.button :href="route('flow')" variant="outline" size="sm">
                    Detail Alur &amp; Syarat
                </x-ui.button>
            </div>

            <div class="mt-8">
                @include('public.partials.registration-steps')
            </div>
        </div>
    </section>

    {{-- 5. Informasi Biaya Ringkas (Latar Surface) --}}
    <section class="bg-surface py-14 sm:py-16">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            <div data-reveal class="card-hover rounded-2xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8">
                <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                    <div class="max-w-3xl">
                        <x-ui.badge variant="info">Transparansi Biaya</x-ui.badge>
                        <h2 class="mt-3 text-2xl font-bold text-secondary sm:text-3xl">Informasi Biaya Pelatihan &amp; Pemberangkatan</h2>
                        <div class="mt-3 space-y-2 text-base leading-relaxed text-ink">
                            {!! $settings['cost_info'] ?? '<p>Informasi biaya belum diisi oleh admin LPK.</p>' !!}
                        </div>
                    </div>
                    <div class="flex shrink-0 flex-wrap gap-3">
                        <x-ui.button :href="route('cost')" variant="secondary">
                            Lihat Rincian Biaya
                        </x-ui.button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 6. Alumni & Testimoni — Slider Horizontal CSS Scroll-Snap (Latar Putih) --}}
    <section class="bg-white py-14 sm:py-16">
        <div class="mx-auto max-w-6xl px-4 sm:px-6" data-alumni-slider>
            <div data-reveal class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div class="max-w-2xl">
                    <h2 class="text-2xl font-bold text-secondary sm:text-3xl">Cerita Alumni LPK Hikari Man Power</h2>
                    <p class="mt-2 text-base text-muted">
                        Pengalaman peserta yang telah mengikuti pelatihan di asrama dan berangkat bekerja ke Jepang.
                    </p>
                </div>

                <div class="flex items-center gap-2">
                    @if ($testimonials->isNotEmpty())
                        <button
                            type="button"
                            data-slider-prev
                            aria-label="Geser cerita alumni ke kiri"
                            class="hidden h-11 w-11 cursor-pointer items-center justify-center rounded-lg border-2 border-secondary bg-white text-secondary transition-colors hover:bg-secondary hover:text-white focus:outline-none focus:ring-2 focus:ring-secondary focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-40 md:inline-flex"
                        >
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                            </svg>
                        </button>
                        <button
                            type="button"
                            data-slider-next
                            aria-label="Geser cerita alumni ke kanan"
                            class="hidden h-11 w-11 cursor-pointer items-center justify-center rounded-lg border-2 border-secondary bg-white text-secondary transition-colors hover:bg-secondary hover:text-white focus:outline-none focus:ring-2 focus:ring-secondary focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-40 md:inline-flex"
                        >
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                            </svg>
                        </button>
                    @endif

                    <x-ui.button :href="route('alumni')" variant="outline" size="sm">
                        Lihat semua alumni
                    </x-ui.button>
                </div>
            </div>

            @if ($testimonials->isEmpty())
                <div class="mt-8">
                    <x-ui.alert variant="info">Belum ada testimoni alumni yang ditampilkan.</x-ui.alert>
                </div>
            @else
                <div
                    data-reveal
                    data-slider-track
                    tabindex="0"
                    role="region"
                    aria-roledescription="carousel"
                    aria-label="Testimoni Alumni LPK Hikari Man Power"
                    class="scrollbar-none mt-8 flex snap-x snap-mandatory gap-5 overflow-x-auto pb-2 focus:outline-none focus:ring-2 focus:ring-secondary/40 focus:ring-offset-2 rounded-2xl"
                >
                    @foreach ($testimonials as $testimonial)
                        <article
                            data-slider-slide
                            class="card-hover flex w-[85%] shrink-0 snap-start flex-col justify-between rounded-2xl border border-slate-200 bg-surface/50 p-6 md:w-[calc(50%-0.625rem)] lg:w-[calc(33.333%-0.833rem)]"
                        >
                            <p class="text-base leading-relaxed text-ink">
                                &ldquo;{{ $testimonial->quote }}&rdquo;
                            </p>

                            <div class="mt-6 flex items-center gap-3 border-t border-slate-200 pt-4">
                                @if ($testimonial->photo_path)
                                    <img
                                        src="{{ asset('storage/' . $testimonial->photo_path) }}"
                                        alt="Foto {{ $testimonial->name }}"
                                        class="h-12 w-12 shrink-0 rounded-full object-cover"
                                        loading="lazy"
                                        decoding="async"
                                    >
                                @else
                                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-secondary font-bold text-white" aria-hidden="true">
                                        {{ strtoupper(substr(preg_replace('/^\[DUMMY\]\s*/', '', $testimonial->name), 0, 1)) }}
                                    </div>
                                @endif
                                <div>
                                    <p class="font-bold text-secondary">{{ $testimonial->name }}</p>
                                    <p class="text-sm text-muted">
                                        {{ $testimonial->program_name }}
                                        @if ($testimonial->batch_year)
                                            &bull; {{ $testimonial->batch_year }}
                                        @endif
                                    </p>
                                    @if ($testimonial->placement)
                                        <p class="text-xs text-muted">{{ $testimonial->placement }}</p>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach

                    {{-- Kartu Akhir: Tautan ke Semua Alumni --}}
                    <article
                        data-slider-slide
                        class="card-hover flex w-[85%] shrink-0 snap-start flex-col items-center justify-center rounded-2xl border border-secondary/20 bg-navy-dark p-6 text-center text-white md:w-[calc(50%-0.625rem)] lg:w-[calc(33.333%-0.833rem)]"
                    >
                        <p class="text-xl font-bold text-white">Lihat Semua Alumni</p>
                        <p class="mt-2 text-base leading-relaxed text-white/85">
                            Baca lebih banyak cerita alumni LPK Hikari Man Power berdasarkan program pelatihan.
                        </p>
                        <div class="mt-6">
                            <x-ui.button :href="route('alumni')" variant="primary" size="sm">
                                Buka Halaman Alumni
                            </x-ui.button>
                        </div>
                    </article>
                </div>

                {{-- Penunjuk Posisi (Titik-Titik) --}}
                <div class="mt-5 flex items-center justify-center gap-2" data-slider-dots aria-label="Navigasi posisi slider alumni"></div>
            @endif
        </div>
    </section>

    {{-- 7. FAQ Ringkas (Latar Surface) --}}
    <section class="bg-surface py-14 sm:py-16">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            <div data-reveal class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div class="max-w-2xl">
                    <h2 class="text-2xl font-bold text-secondary sm:text-3xl">Pertanyaan yang Sering Diajukan</h2>
                    <p class="mt-2 text-base text-muted">
                        Jawaban singkat seputar syarat, biaya, kesehatan, dan durasi pelatihan.
                    </p>
                </div>
                <x-ui.button :href="route('faq')" variant="outline" size="sm">
                    Lihat Semua FAQ
                </x-ui.button>
            </div>

            @if ($faqs->isNotEmpty())
                <div class="mt-8">
                    <x-ui.faq-accordion :items="$faqs->map(fn ($faq) => ['question' => $faq->question, 'answer' => $faq->answer])->all()" />
                </div>
            @endif
        </div>
    </section>

    {{-- 7B. Bagian Ringkas Cek Status Pendaftaran (Latar Putih) --}}
    <section class="bg-white py-12">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            <div data-reveal class="card-hover flex flex-col gap-5 rounded-2xl border border-secondary/20 bg-surface p-6 sm:flex-row sm:items-center sm:justify-between sm:p-8">
                <div class="max-w-2xl">
                    <h2 class="text-xl font-bold text-secondary sm:text-2xl">
                        Sudah mendaftar? Cek status pendaftaran Anda
                    </h2>
                    <p class="mt-2 text-base leading-relaxed text-ink">
                        Pantau perkembangan penyaringan awal dan hasil seleksi cukup dengan memasukkan kode pendaftaran dan tanggal lahir Anda.
                    </p>
                </div>
                <div class="shrink-0">
                    <x-ui.button :href="route('status.index')" variant="secondary" size="lg" class="w-full sm:w-auto">
                        Cek Status Pendaftaran
                    </x-ui.button>
                </div>
            </div>
        </div>
    </section>

    {{-- 8. Ajakan Daftar / CTA Penutup (Navy Dark) --}}
    <section class="bg-navy-dark py-14 text-white sm:py-16">
        <div class="mx-auto max-w-4xl px-4 text-center sm:px-6">
            <x-ui.batch-status :open-batch="$openBatch" theme="dark" />
            <h2 class="mt-5 text-2xl font-extrabold text-white sm:text-3xl">
                Siap Memulai Langkah Berkarier di Jepang?
            </h2>
            <p class="mx-auto mt-3 max-w-2xl text-base leading-relaxed text-white/85">
                Periksa persyaratan terlebih dahulu atau langsung ajukan pendaftaran online untuk angkatan yang sedang dibuka.
            </p>
            <div class="mt-8 flex flex-wrap items-center justify-center gap-4">
                <x-ui.button :href="route('register.index')" variant="primary" size="lg">
                    Daftar Sekarang
                </x-ui.button>
                <x-ui.button :href="route('requirements')" variant="outline-light" size="lg">
                    Baca Syarat Pendaftaran
                </x-ui.button>
            </div>
        </div>
    </section>
</x-layouts.public>
