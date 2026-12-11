<x-filament-panels::page>
    @php
        $batches = $this->batches;
        $selectedBatch = $this->selectedBatch;
        $manualCriteria = $this->manualCriteria;
        $applicants = $this->applicants;
        $mcuOptions = config('saw.mcu_options', []);
    @endphp

    <div class="space-y-6">
        {{-- Pemilih Angkatan --}}
        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-xs">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div class="w-full max-w-md">
                    <label for="batch-select" class="block text-sm font-semibold text-gray-800">
                        Pilih Angkatan
                    </label>
                    <select
                        id="batch-select"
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

                @if ($selectedBatch)
                    <div class="text-sm text-gray-600">
                        <span class="font-semibold text-gray-900">{{ $applicants->count() }}</span> pendaftar berstatus <strong>Lolos Filter</strong>
                    </div>
                @endif
            </div>
        </div>

        {{-- Peringatan Ranking Perlu Dihitung Ulang --}}
        @if ($selectedBatch && $selectedBatch->saw_needs_recalculation)
            <div class="rounded-xl border border-warning-300 bg-warning-50 p-4 text-sm text-warning-900">
                <p class="font-semibold">Ranking Perlu Dihitung Ulang</p>
                <p class="mt-1">
                    Nilai atau status MCU peserta pada angkatan ini telah diubah setelah perhitungan ranking terakhir. Jalankan kembali <strong>Hitung Ranking SAW</strong> pada halaman ranking nanti agar peringkat terbaru tersimpan.
                </p>
            </div>
        @endif

        {{-- Tabel Input Nilai --}}
        @if (! $selectedBatch)
            <div class="rounded-xl border border-gray-200 bg-white p-6 text-sm text-gray-600">
                Silakan buat angkatan terlebih dahulu sebelum mengisi nilai peserta.
            </div>
        @elseif ($manualCriteria->isEmpty())
            <div class="rounded-xl border border-gray-200 bg-white p-6 text-sm text-gray-600">
                Belum ada kriteria SAW bertipe manual yang aktif.
            </div>
        @elseif ($applicants->isEmpty())
            <div class="rounded-xl border border-gray-200 bg-white p-6 text-sm text-gray-600">
                Belum ada pendaftar berstatus <strong>Lolos Filter</strong> pada angkatan <strong>{{ $selectedBatch->name }}</strong>.
            </div>
        @else
            <div class="overflow-x-auto rounded-xl border border-gray-200 bg-white shadow-xs">
                <table class="w-full divide-y divide-gray-200 text-left text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 font-semibold text-gray-700">Pendaftar</th>
                            <th class="px-4 py-3 font-semibold text-gray-700">Kelengkapan</th>
                            @foreach ($manualCriteria as $criterion)
                                <th class="px-4 py-3 font-semibold text-gray-700">
                                    {{ $criterion->code }} — {{ $criterion->name }}
                                    <span class="block text-xs font-normal text-gray-500">
                                        @if ($this->isMcuCriterion($criterion))
                                            Pilihan hasil MCU
                                        @else
                                            Skala {{ (float) $criterion->min_score }} – {{ (float) $criterion->max_score }}
                                        @endif
                                    </span>
                                </th>
                            @endforeach
                            <th class="px-4 py-3 text-right font-semibold text-gray-700">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach ($applicants as $applicant)
                            @php
                                $complete = $this->isApplicantComplete($applicant);
                            @endphp
                            <tr wire:key="applicant-row-{{ $applicant->id }}" class="hover:bg-gray-50/70">
                                <td class="px-4 py-3 align-top">
                                    <p class="font-semibold text-gray-900">{{ $applicant->full_name }}</p>
                                    <p class="font-mono text-xs text-gray-500">{{ $applicant->registration_code }}</p>
                                    <p class="text-xs text-gray-500">{{ $applicant->program?->name ?? '-' }}</p>
                                </td>

                                <td class="px-4 py-3 align-top">
                                    @if ($complete)
                                        <span class="inline-flex items-center rounded-md bg-success-50 px-2.5 py-1 text-xs font-semibold text-success-700 ring-1 ring-success-600/20">
                                            Lengkap
                                        </span>
                                    @else
                                        <span class="inline-flex items-center rounded-md bg-warning-50 px-2.5 py-1 text-xs font-semibold text-warning-800 ring-1 ring-warning-600/20">
                                            Belum lengkap
                                        </span>
                                    @endif
                                </td>

                                @foreach ($manualCriteria as $criterion)
                                    <td class="px-4 py-3 align-top">
                                        @if ($this->isMcuCriterion($criterion))
                                            <select
                                                wire:model="scoreInputs.{{ $applicant->id }}.{{ $criterion->id }}"
                                                class="block w-52 rounded-lg border border-gray-300 bg-white px-2.5 py-1.5 text-sm text-gray-900 focus:border-primary-600 focus:outline-none focus:ring-2 focus:ring-primary-500/25"
                                            >
                                                <option value="">-- Pilih Hasil MCU --</option>
                                                @foreach ($mcuOptions as $optionValue => $optionLabel)
                                                    <option value="{{ $optionValue }}">{{ $optionLabel }}</option>
                                                @endforeach
                                            </select>
                                        @else
                                            <input
                                                type="number"
                                                step="0.01"
                                                min="{{ (float) $criterion->min_score }}"
                                                max="{{ (float) $criterion->max_score }}"
                                                wire:model="scoreInputs.{{ $applicant->id }}.{{ $criterion->id }}"
                                                placeholder="{{ (float) $criterion->min_score }} - {{ (float) $criterion->max_score }}"
                                                class="block w-28 rounded-lg border border-gray-300 bg-white px-2.5 py-1.5 text-sm text-gray-900 focus:border-primary-600 focus:outline-none focus:ring-2 focus:ring-primary-500/25"
                                            >
                                        @endif
                                    </td>
                                @endforeach

                                <td class="px-4 py-3 text-right align-top">
                                    <x-filament::button
                                        type="button"
                                        size="sm"
                                        wire:click="saveApplicantScores({{ $applicant->id }})"
                                        wire:loading.attr="disabled"
                                    >
                                        Simpan
                                    </x-filament::button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <p class="text-xs text-gray-500">
                Catatan: nilai kriteria otomatis (<strong>C1 Pendidikan</strong> dan <strong>C4 Usia</strong>) dihitung otomatis oleh sistem dari data pendaftar saat proses Hitung Ranking SAW dijalankan.
            </p>
        @endif
    </div>

    {{-- Pop-up Konfirmasi Penolakan MCU "Tidak layak" --}}
    @if ($confirmingUnfitApplicantId)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-gray-950/60 p-4">
            <div class="w-full max-w-md rounded-xl border border-gray-200 bg-white p-6 shadow-xl">
                <h3 class="text-base font-bold text-gray-900">
                    Konfirmasi Status Tidak Layak MCU
                </h3>
                <p class="mt-2 text-sm leading-relaxed text-gray-600">
                    Anda memilih <strong>Tidak layak</strong> pada kolom MCU untuk <strong>{{ $confirmingUnfitApplicantName }}</strong>.
                    Status pendaftar akan otomatis diubah menjadi <strong>Ditolak</strong> dengan catatan <em>"Tidak layak MCU"</em> dan pendaftar tidak akan diikutsertakan dalam perankingan SAW.
                </p>
                <div class="mt-6 flex justify-end gap-3">
                    <x-filament::button
                        type="button"
                        color="gray"
                        wire:click="cancelRejectUnfitMcu"
                    >
                        Batal
                    </x-filament::button>
                    <x-filament::button
                        type="button"
                        color="danger"
                        wire:click="confirmRejectUnfitMcu"
                    >
                        Ya, Tolak Pendaftar
                    </x-filament::button>
                </div>
            </div>
        </div>
    @endif
</x-filament-panels::page>
