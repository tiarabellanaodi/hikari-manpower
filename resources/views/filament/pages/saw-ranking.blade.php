<x-filament-panels::page>
    @php
        $batches = $this->batches;
        $selectedBatch = $this->selectedBatch;
        $totalActiveWeight = $this->totalActiveWeight;
        $isWeightValid = $this->isWeightValid;
        $sawResult = $this->sawResult;
        $statusOptions = \App\Filament\Resources\ApplicantResource::statusOptions();
    @endphp

    <div class="space-y-6">
        {{-- Panel Kontrol: Pilih Angkatan + Tombol Hitung Ranking & Ekspor --}}
        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-xs">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                <div class="w-full max-w-md">
                    <label for="ranking-batch-select" class="block text-sm font-semibold text-gray-800">
                        Pilih Angkatan
                    </label>
                    <select
                        id="ranking-batch-select"
                        wire:model.live="selectedBatchId"
                        class="mt-1.5 block w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-xs focus:border-primary-600 focus:outline-none focus:ring-2 focus:ring-primary-500/25"
                    >
                        @forelse ($batches as $batch)
                            <option value="{{ $batch->id }}">
                                {{ $batch->name }} ({{ $batch->code }}) — Kuota {{ $batch->quota }}
                            </option>
                        @empty
                            <option value="">Belum ada data angkatan</option>
                        @endforelse
                    </select>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <x-filament::button
                        type="button"
                        wire:click="calculateRanking"
                        wire:loading.attr="disabled"
                        icon="heroicon-o-calculator"
                        :disabled="! $selectedBatch || ! $isWeightValid"
                    >
                        Hitung Ranking
                    </x-filament::button>

                    @if ($sawResult)
                        <x-filament::button
                            type="button"
                            color="success"
                            wire:click="exportExcel"
                            icon="heroicon-o-arrow-down-tray"
                        >
                            Ekspor Ranking Excel
                        </x-filament::button>
                    @endif
                </div>
            </div>

            @if ($selectedBatch)
                <div class="mt-4 flex flex-wrap items-center gap-x-6 gap-y-2 border-t border-gray-100 pt-3 text-xs text-gray-600">
                    <span>
                        Kuota Angkatan: <strong class="text-gray-900">{{ $selectedBatch->quota }} peserta</strong>
                    </span>
                    <span>
                        Waktu Terakhir Dihitung:
                        <strong class="text-gray-900">
                            {{ $selectedBatch->saw_calculated_at ? $selectedBatch->saw_calculated_at->translatedFormat('d M Y, H:i:s') . ' WIB' : 'Belum pernah dihitung' }}
                        </strong>
                    </span>
                </div>
            @endif
        </div>

        {{-- Status Total Bobot Kriteria Aktif --}}
        @if ($isWeightValid)
            <div class="rounded-xl border border-success-300 bg-success-50 p-4 text-sm text-success-800">
                <p class="font-semibold">Total Bobot Kriteria Aktif: {{ number_format($totalActiveWeight, 2) }}%</p>
                <p class="mt-1">Total bobot sudah tepat 100% dan siap digunakan untuk menghitung ranking SAW.</p>
            </div>
        @else
            <div class="rounded-xl border border-danger-300 bg-danger-50 p-4 text-sm text-danger-800">
                <p class="font-semibold">Peringatan — Total Bobot Kriteria Aktif Saat Ini: {{ number_format($totalActiveWeight, 2) }}%</p>
                <p class="mt-1">Tombol <strong>Hitung Ranking</strong> tidak dapat dijalankan sebelum total bobot kriteria aktif tepat 100%. Sesuaikan bobot di menu Kriteria SAW (khusus Admin).</p>
            </div>
        @endif

        {{-- Peringatan Ranking Perlu Dihitung Ulang --}}
        @if ($selectedBatch && $selectedBatch->saw_needs_recalculation)
            <div class="rounded-xl border border-warning-300 bg-warning-50 p-4 text-sm text-warning-900">
                <p class="font-semibold">Ranking Perlu Dihitung Ulang</p>
                <p class="mt-1">Ada perubahan nilai peserta sejak perhitungan terakhir. Klik <strong>Hitung Ranking</strong> untuk memperbarui skor dan peringkat.</p>
            </div>
        @endif

        @if ($emptyResultMessage)
            <div class="rounded-xl border border-warning-300 bg-warning-50 p-4 text-sm text-warning-900">
                {{ $emptyResultMessage }}
            </div>
        @endif

        @if ($sawResult)
            @php
                $criteria = $sawResult['criteria'];
                $decisionMatrix = $sawResult['decision_matrix'];
                $normalizedMatrix = $sawResult['normalized_matrix'];
                $extrema = $sawResult['extrema'];
                $rankings = $sawResult['rankings'];
                $quota = $selectedBatch?->quota ?? 0;
            @endphp

            {{-- (a) Tabel Peringkat & Aksi Keputusan --}}
            <div class="rounded-xl border border-gray-200 bg-white shadow-xs">
                <div class="border-b border-gray-200 p-5">
                    <h2 class="text-base font-bold text-gray-900">1. Hasil Peringkat &amp; Keputusan Seleksi</h2>
                    <p class="mt-1 text-xs text-gray-600">
                        Sistem hanya memberikan rekomendasi berdasarkan batas kuota ({{ $quota }} peserta). Keputusan akhir (<strong>Diterima / Ditolak</strong>) tetap ditentukan oleh Admin / HR.
                    </p>

                    {{-- Aksi Massal --}}
                    <div class="mt-4 flex flex-col gap-3 rounded-lg border border-gray-200 bg-gray-50 p-3 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex flex-wrap items-center gap-2">
                            <x-filament::button type="button" size="xs" color="gray" wire:click="selectWithinQuota">
                                Pilih Semua Dalam Kuota
                            </x-filament::button>
                            <span class="text-xs text-gray-600">
                                Terpilih: <strong>{{ count($selectedApplicantIds) }}</strong>
                            </span>
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            <input
                                type="text"
                                wire:model="bulkAdminNotes"
                                placeholder="Catatan massal (opsional)"
                                class="w-48 rounded-lg border border-gray-300 bg-white px-2.5 py-1.5 text-xs text-gray-900 focus:border-primary-600 focus:outline-none"
                            >
                            <x-filament::button type="button" size="xs" color="success" wire:click="applyBulkDecision('accepted')">
                                Tandai Diterima
                            </x-filament::button>
                            <x-filament::button type="button" size="xs" color="danger" wire:click="applyBulkDecision('rejected')">
                                Tandai Ditolak
                            </x-filament::button>
                        </div>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full divide-y divide-gray-200 text-left text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-3 py-3 text-center font-semibold text-gray-700">Pilih</th>
                                <th class="px-3 py-3 font-semibold text-gray-700">Peringkat</th>
                                <th class="px-3 py-3 font-semibold text-gray-700">Kode &amp; Nama</th>
                                <th class="px-3 py-3 font-semibold text-gray-700">Program</th>
                                <th class="px-3 py-3 font-semibold text-gray-700">Skor Akhir (V)</th>
                                <th class="px-3 py-3 font-semibold text-gray-700">Status</th>
                                <th class="px-3 py-3 font-semibold text-gray-700">Catatan Admin / HR</th>
                                <th class="px-3 py-3 text-right font-semibold text-gray-700">Keputusan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @php $quotaDividerShown = false; @endphp
                            @foreach ($rankings as $entry)
                                @php
                                    $applicant = $entry['applicant'];
                                    $withinQuota = (bool) $entry['within_quota'];
                                @endphp

                                @if (! $withinQuota && ! $quotaDividerShown)
                                    @php $quotaDividerShown = true; @endphp
                                    <tr class="bg-danger-50">
                                        <td colspan="8" class="px-4 py-2 text-center text-xs font-bold uppercase tracking-wider text-danger-700">
                                            — Batas Kuota Angkatan ({{ $quota }} Peserta) — Peserta di Bawah Garis Ini Berada di Luar Kuota —
                                        </td>
                                    </tr>
                                @endif

                                <tr wire:key="rank-row-{{ $applicant->id }}" class="{{ $withinQuota ? 'bg-success-50/30' : '' }} hover:bg-gray-50">
                                    <td class="px-3 py-3 text-center align-top">
                                        <input
                                            type="checkbox"
                                            value="{{ $applicant->id }}"
                                            wire:model.live="selectedApplicantIds"
                                            class="h-4 w-4 rounded border-gray-300 text-primary-600"
                                        >
                                    </td>
                                    <td class="px-3 py-3 align-top">
                                        <span class="inline-flex h-7 w-7 items-center justify-center rounded-md {{ $withinQuota ? 'bg-success-600 text-white' : 'bg-gray-200 text-gray-700' }} text-xs font-bold">
                                            #{{ $entry['rank'] }}
                                        </span>
                                        <span class="mt-1 block text-[11px] font-medium {{ $withinQuota ? 'text-success-700' : 'text-gray-500' }}">
                                            {{ $withinQuota ? 'Dalam Kuota' : 'Cadangan' }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-3 align-top">
                                        <p class="font-semibold text-gray-900">{{ $applicant->full_name }}</p>
                                        <p class="font-mono text-xs text-gray-500">{{ $applicant->registration_code }}</p>
                                    </td>
                                    <td class="px-3 py-3 align-top text-xs text-gray-700">
                                        {{ $applicant->program?->name ?? '-' }}
                                    </td>
                                    <td class="px-3 py-3 align-top font-mono font-bold text-gray-900">
                                        {{ number_format((float) $entry['saw_score'], 6, '.', '') }}
                                    </td>
                                    <td class="px-3 py-3 align-top">
                                        @php
                                            $badgeClass = match ($applicant->status) {
                                                'accepted' => 'bg-success-50 text-success-700 ring-success-600/20',
                                                'rejected' => 'bg-danger-50 text-danger-700 ring-danger-600/20',
                                                default => 'bg-warning-50 text-warning-800 ring-warning-600/20',
                                            };
                                        @endphp
                                        <span class="inline-flex rounded-md px-2 py-1 text-xs font-semibold ring-1 {{ $badgeClass }}">
                                            {{ $statusOptions[$applicant->status] ?? $applicant->status }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-3 align-top">
                                        <div class="flex items-center gap-1.5">
                                            <input
                                                type="text"
                                                wire:model="notesByApplicant.{{ $applicant->id }}"
                                                placeholder="Catatan..."
                                                class="w-40 rounded-md border border-gray-300 bg-white px-2 py-1 text-xs text-gray-900 focus:border-primary-600 focus:outline-none"
                                            >
                                            <button
                                                type="button"
                                                wire:click="saveApplicantNote({{ $applicant->id }})"
                                                class="rounded-md border border-gray-300 bg-white px-2 py-1 text-xs font-medium text-gray-700 hover:bg-gray-50"
                                            >
                                                Simpan
                                            </button>
                                        </div>
                                    </td>
                                    <td class="px-3 py-3 text-right align-top">
                                        <div class="inline-flex gap-1.5">
                                            <x-filament::button
                                                type="button"
                                                size="xs"
                                                color="success"
                                                wire:click="updateApplicantDecision({{ $applicant->id }}, 'accepted')"
                                            >
                                                Terima
                                            </x-filament::button>
                                            <x-filament::button
                                                type="button"
                                                size="xs"
                                                color="danger"
                                                wire:click="updateApplicantDecision({{ $applicant->id }}, 'rejected')"
                                            >
                                                Tolak
                                            </x-filament::button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- (b) Matriks Keputusan (X) --}}
            <div class="rounded-xl border border-gray-200 bg-white shadow-xs">
                <div class="border-b border-gray-200 p-5">
                    <h2 class="text-base font-bold text-gray-900">2. Matriks Keputusan (X)</h2>
                    <p class="mt-1 text-xs text-gray-600">Nilai mentah masing-masing pendaftar pada setiap kriteria aktif (otomatis &amp; manual HR).</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full divide-y divide-gray-200 text-left text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 font-semibold text-gray-700">Peringkat</th>
                                <th class="px-4 py-3 font-semibold text-gray-700">Pendaftar</th>
                                @foreach ($criteria as $criterion)
                                    <th class="px-4 py-3 font-semibold text-gray-700">
                                        {{ $criterion->code }} — {{ $criterion->name }}
                                        <span class="block text-[11px] font-normal text-gray-500">{{ strtoupper($criterion->type) }}</span>
                                    </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach ($rankings as $entry)
                                @php $applicant = $entry['applicant']; @endphp
                                <tr>
                                    <td class="px-4 py-2.5 font-semibold text-gray-700">#{{ $entry['rank'] }}</td>
                                    <td class="px-4 py-2.5">
                                        <span class="font-medium text-gray-900">{{ $applicant->full_name }}</span>
                                        <span class="block font-mono text-xs text-gray-500">{{ $applicant->registration_code }}</span>
                                    </td>
                                    @foreach ($criteria as $criterion)
                                        <td class="px-4 py-2.5 font-mono text-gray-800">
                                            {{ $decisionMatrix[$applicant->id][$criterion->id] ?? 0 }}
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- (c) Matriks Normalisasi (R) --}}
            <div class="rounded-xl border border-gray-200 bg-white shadow-xs">
                <div class="border-b border-gray-200 p-5">
                    <h2 class="text-base font-bold text-gray-900">3. Matriks Normalisasi (R)</h2>
                    <p class="mt-1 text-xs text-gray-600">Benefit: <code>r = x / max(x)</code> &bull; Cost: <code>r = min(x) / x</code> (6 angka di belakang koma).</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full divide-y divide-gray-200 text-left text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 font-semibold text-gray-700">Peringkat</th>
                                <th class="px-4 py-3 font-semibold text-gray-700">Pendaftar</th>
                                @foreach ($criteria as $criterion)
                                    <th class="px-4 py-3 font-semibold text-gray-700">
                                        {{ $criterion->code }} ({{ number_format((float) $criterion->weight, 0) }}%)
                                    </th>
                                @endforeach
                                <th class="px-4 py-3 font-semibold text-gray-700">Skor Akhir (V)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach ($rankings as $entry)
                                @php $applicant = $entry['applicant']; @endphp
                                <tr>
                                    <td class="px-4 py-2.5 font-semibold text-gray-700">#{{ $entry['rank'] }}</td>
                                    <td class="px-4 py-2.5">
                                        <span class="font-medium text-gray-900">{{ $applicant->full_name }}</span>
                                        <span class="block font-mono text-xs text-gray-500">{{ $applicant->registration_code }}</span>
                                    </td>
                                    @foreach ($criteria as $criterion)
                                        <td class="px-4 py-2.5 font-mono text-gray-800">
                                            {{ number_format((float) ($normalizedMatrix[$applicant->id][$criterion->id] ?? 0), 6, '.', '') }}
                                        </td>
                                    @endforeach
                                    <td class="px-4 py-2.5 font-mono font-bold text-gray-900">
                                        {{ number_format((float) $entry['saw_score'], 6, '.', '') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- (d) Tabel Bobot & Tipe Kriteria --}}
            <div class="rounded-xl border border-gray-200 bg-white shadow-xs">
                <div class="border-b border-gray-200 p-5">
                    <h2 class="text-base font-bold text-gray-900">4. Bobot &amp; Tipe Kriteria Aktif</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full divide-y divide-gray-200 text-left text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 font-semibold text-gray-700">Kode</th>
                                <th class="px-4 py-3 font-semibold text-gray-700">Nama Kriteria</th>
                                <th class="px-4 py-3 font-semibold text-gray-700">Tipe</th>
                                <th class="px-4 py-3 font-semibold text-gray-700">Sumber</th>
                                <th class="px-4 py-3 font-semibold text-gray-700">Bobot (%)</th>
                                <th class="px-4 py-3 font-semibold text-gray-700">Min Aktual</th>
                                <th class="px-4 py-3 font-semibold text-gray-700">Max Aktual</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach ($criteria as $criterion)
                                <tr>
                                    <td class="px-4 py-2.5 font-mono font-semibold text-gray-900">{{ $criterion->code }}</td>
                                    <td class="px-4 py-2.5 text-gray-800">{{ $criterion->name }}</td>
                                    <td class="px-4 py-2.5 uppercase text-xs font-semibold text-gray-700">{{ $criterion->type }}</td>
                                    <td class="px-4 py-2.5 text-xs text-gray-600">{{ $criterion->input_source === 'auto' ? 'Otomatis' : 'Manual HR' }}</td>
                                    <td class="px-4 py-2.5 font-mono text-gray-900">{{ number_format((float) $criterion->weight, 2) }}%</td>
                                    <td class="px-4 py-2.5 font-mono text-gray-700">{{ $extrema[$criterion->id]['min'] ?? '-' }}</td>
                                    <td class="px-4 py-2.5 font-mono text-gray-700">{{ $extrema[$criterion->id]['max'] ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @else
            <div class="rounded-xl border border-gray-200 bg-white p-6 text-sm text-gray-600">
                Belum ada hasil ranking SAW tersimpan untuk angkatan ini. Pastikan nilai peserta sudah lengkap di menu <strong>Input Nilai</strong>, lalu klik tombol <strong>Hitung Ranking</strong> di atas.
            </div>
        @endif
    </div>
</x-filament-panels::page>
