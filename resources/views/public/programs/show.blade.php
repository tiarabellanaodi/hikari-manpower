<x-layouts.public
    :title="$program->name"
    :description="$program->short_description ?: 'Informasi lengkap program ' . $program->name . ' di LPK Hikari Man Power Purwakarta.'"
    :breadcrumbs="[
        ['name' => 'Beranda', 'url' => route('home')],
        ['name' => 'Program', 'url' => route('programs.index')],
        ['name' => $program->name, 'url' => route('programs.show', $program)],
    ]"
>
    <x-ui.page-hero
        :title="$program->name"
        :subtitle="$program->short_description"
        page-key="program"
        :settings="$settings"
    >
        <x-slot:top>
            <nav aria-label="Breadcrumb" class="text-sm text-white/75">
                <a href="{{ route('home') }}" class="hover:text-white hover:underline">Beranda</a>
                <span class="mx-2">/</span>
                <a href="{{ route('programs.index') }}" class="hover:text-white hover:underline">Program</a>
                <span class="mx-2">/</span>
                <span class="text-white">{{ $program->name }}</span>
            </nav>

            <div class="mt-4 flex flex-wrap items-center gap-3">
                @if ($program->is_registrable)
                    <span class="rounded-md bg-white/15 px-3.5 py-1 text-sm font-medium text-white">Pendaftaran Online</span>
                @else
                    <span class="rounded-md bg-white/15 px-3.5 py-1 text-sm font-medium text-white">Halaman Informasi</span>
                @endif

                @if ($program->duration)
                    <span class="text-sm text-white/80">Durasi: {{ $program->duration }}</span>
                @endif
            </div>
        </x-slot:top>
    </x-ui.page-hero>

    <section class="bg-white py-14">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            <div class="grid gap-10 lg:grid-cols-3">
                {{-- Deskripsi & Persyaratan --}}
                <div data-reveal class="space-y-8 lg:col-span-2">
                    <div>
                        <h2 class="text-2xl font-bold text-secondary">Deskripsi Program</h2>
                        <div class="mt-4 space-y-3 text-base leading-relaxed text-ink">
                            {!! $program->description ?? '<p>Deskripsi program belum diisi.</p>' !!}
                        </div>
                    </div>

                    <div class="border-t border-slate-200 pt-8">
                        <h2 class="text-2xl font-bold text-secondary">Persyaratan Program</h2>
                        <div class="mt-4 space-y-3 text-base leading-relaxed text-ink">
                            {!! $program->requirements ?? '<p>Persyaratan program belum diisi.</p>' !!}
                        </div>
                    </div>

                    @if (! $program->is_registrable)
                        <x-ui.alert variant="info" title="Informasi Khusus Jalur Job Matching">
                            Jalur ini hanya tersedia sebagai halaman informasi (tanpa form pendaftaran online) dan dikhususkan bagi kandidat yang <strong>sudah memiliki sertifikasi bahasa Jepang dan sertifikasi bidang kerja</strong>, termasuk kandidat berusia <strong>di atas 30 tahun</strong> yang tidak masuk batas usia program pelatihan reguler (18–30 tahun).
                        </x-ui.alert>
                    @else
                        <x-ui.alert variant="warning" title="Catatan Batas Usia &amp; Kesehatan">
                            Program ini terbuka untuk usia <strong>18–30 tahun</strong>. Jika usia Anda di atas 30 tahun dan sudah memiliki sertifikasi bahasa serta bidang, silakan lihat informasi jalur
                            @if ($jobMatchingProgram)
                                <a href="{{ route('programs.show', $jobMatchingProgram) }}" class="font-semibold underline">Job Matching</a>.
                            @else
                                Job Matching.
                            @endif
                            Penyaringan kesehatan pada formulir hanya tahap awal; MCU resmi tetap dilakukan LPK di luar sistem.
                        </x-ui.alert>
                    @endif
                </div>

                {{-- Kartu Ringkasan & Aksi --}}
                <aside data-reveal style="--reveal-delay: 90ms" class="card-hover h-fit rounded-2xl border border-slate-200 bg-surface p-6">
                    <h3 class="text-lg font-bold text-secondary">Ringkasan Program</h3>

                    <dl class="mt-4 space-y-3 text-base">
                        <div>
                            <dt class="text-sm font-semibold text-muted">Durasi</dt>
                            <dd class="font-medium text-ink">{{ $program->duration ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-semibold text-muted">Jenis Layanan</dt>
                            <dd class="font-medium text-ink">
                                {{ $program->is_registrable ? 'Pelatihan & Pemberangkatan (Daftar Online)' : 'Informasi Penyaluran (Tanpa Form Online)' }}
                            </dd>
                        </div>
                    </dl>

                    @if ($program->is_registrable)
                        <div class="mt-5">
                            <x-ui.batch-status :open-batch="$openBatch" theme="light" />
                        </div>

                        <div class="mt-6 flex flex-col gap-3">
                            <x-ui.button :href="route('register.index', ['program' => $program->slug])" variant="primary" class="w-full">
                                Daftar Sekarang
                            </x-ui.button>
                            @if ($whatsappUrl)
                                <x-ui.button :href="$whatsappUrl" target="_blank" rel="noopener noreferrer" variant="outline" class="w-full">
                                    Tanya via WhatsApp
                                </x-ui.button>
                            @endif
                        </div>
                    @else
                        <div class="mt-6 flex flex-col gap-3">
                            @if ($whatsappUrl)
                                <x-ui.button :href="$whatsappUrl" target="_blank" rel="noopener noreferrer" variant="secondary" class="w-full">
                                    Hubungi LPK via WhatsApp
                                </x-ui.button>
                            @endif
                            <x-ui.button :href="route('contact')" variant="outline" class="w-full">
                                Lihat Kontak LPK
                            </x-ui.button>
                        </div>
                    @endif
                </aside>
            </div>
        </div>
    </section>

    @if ($otherPrograms->isNotEmpty())
        <section class="bg-surface py-14">
            <div class="mx-auto max-w-6xl px-4 sm:px-6">
                <h2 data-reveal class="text-2xl font-bold text-secondary">Program Lainnya</h2>
                <div class="mt-6 grid gap-6 md:grid-cols-3">
                    @foreach ($otherPrograms as $other)
                        <x-ui.program-card
                            data-reveal
                            style="--reveal-delay: {{ $loop->index * 90 }}ms"
                            :name="$other->name"
                            :short-description="$other->short_description ?? \Illuminate\Support\Str::limit(strip_tags((string) $other->description), 120)"
                            :duration="$other->duration"
                            :is-registrable="$other->is_registrable"
                            :detail-url="route('programs.show', $other)"
                            :register-url="$other->is_registrable ? route('register.index', ['program' => $other->slug]) : null"
                        />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-layouts.public>
