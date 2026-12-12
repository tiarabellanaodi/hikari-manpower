@php
    $steps = [
        [
            'number' => '01',
            'title' => 'Daftar Online & Upload Berkas',
            'description' => 'Isi formulir pendaftaran sesuai program pilihan dan unggah berkas persyaratan (CV, KTP, KK, ijazah, transkrip nilai).',
            'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
        ],
        [
            'number' => '02',
            'title' => 'Penyaringan Awal Otomatis',
            'description' => 'Sistem memeriksa usia (18–30 tahun), pendidikan minimal setara SMA, dan pernyataan kesehatan awal secara transparan.',
            'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
        ],
        [
            'number' => '03',
            'title' => 'Psikotes, Wawancara & MCU',
            'description' => 'Peserta yang lolos penyaringan awal mengikuti psikotes dan wawancara bersama HR LPK serta MCU resmi di luar sistem.',
            'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z',
        ],
        [
            'number' => '04',
            'title' => 'Perankingan SAW & Pengumuman',
            'description' => 'Calon peserta dinilai secara objektif menggunakan metode Simple Additive Weighting (SAW) sesuai kuota angkatan.',
            'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z',
        ],
        [
            'number' => '05',
            'title' => 'Pelatihan 6 Bulan & Pemberangkatan',
            'description' => 'Peserta terpilih mengikuti pelatihan bahasa dan budaya Jepang selama 6 bulan di asrama hingga pemberangkatan satu pintu.',
            'icon' => 'M12 19l9 2-9-18-9 18 9-2zm0 0v-8',
        ],
    ];
@endphp

<div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-5">
    @foreach ($steps as $step)
        <div
            data-reveal
            style="--reveal-delay: {{ $loop->index * 90 }}ms"
            class="card-hover relative flex flex-col rounded-2xl border border-slate-200 bg-white p-5 shadow-xs"
        >
            <div class="flex items-center justify-between">
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-secondary text-white">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $step['icon'] }}" />
                    </svg>
                </span>
                <span class="text-sm font-extrabold tracking-wider text-secondary/50">{{ $step['number'] }}</span>
            </div>
            <h3 class="mt-4 text-lg font-bold text-secondary">{{ $step['title'] }}</h3>
            <p class="mt-2 text-sm leading-relaxed text-ink">{{ $step['description'] }}</p>
        </div>
    @endforeach
</div>
