<?php

namespace App\Filament\Pages;

use App\Models\Applicant;
use App\Models\Batch;
use App\Models\Criterion;
use App\Models\Score;
use BackedEnum;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use UnitEnum;

class ScoreInput extends Page
{
    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-pencil-square';

    protected static string | UnitEnum | null $navigationGroup = 'Seleksi SAW';

    protected static ?string $navigationLabel = 'Input Nilai';

    protected static ?string $title = 'Input Nilai Seleksi (HR)';

    protected static ?int $navigationSort = 2;

    protected string $view = 'filament.pages.score-input';

    public ?int $selectedBatchId = null;

    /**
     * Nilai input per pendaftar: $scoreInputs[$applicantId][$criterionId] = nilai string/angka/'unfit'
     *
     * @var array<int, array<int, mixed>>
     */
    public array $scoreInputs = [];

    /**
     * ID pendaftar yang sedang menunggu konfirmasi pop-up penolakan "Tidak layak MCU".
     */
    public ?int $confirmingUnfitApplicantId = null;

    public ?string $confirmingUnfitApplicantName = null;

    /**
     * Admin dan HR sama-sama boleh mengakses halaman Input Nilai.
     */
    public static function canAccess(): bool
    {
        $user = auth()->user();

        return $user !== null && ($user->isAdmin() || $user->isHr());
    }

    public function mount(): void
    {
        $defaultBatch = Batch::where('status', 'open')->latest('id')->first()
            ?? Batch::latest('id')->first();

        $this->selectedBatchId = $defaultBatch?->id;
        $this->loadScoreInputs();
    }

    public function updatedSelectedBatchId(): void
    {
        $this->confirmingUnfitApplicantId = null;
        $this->confirmingUnfitApplicantName = null;
        $this->loadScoreInputs();
    }

    /**
     * Daftar seluruh angkatan untuk dropdown pemilih angkatan.
     *
     * @return Collection<int, Batch>
     */
    public function getBatchesProperty(): Collection
    {
        return Batch::orderByDesc('registration_open_at')
            ->orderByDesc('id')
            ->get();
    }

    /**
     * Angkatan yang sedang dipilih.
     */
    public function getSelectedBatchProperty(): ?Batch
    {
        if (! $this->selectedBatchId) {
            return null;
        }

        return Batch::find($this->selectedBatchId);
    }

    /**
     * Kriteria manual aktif (mis. Psikotes, Wawancara, MCU).
     *
     * @return Collection<int, Criterion>
     */
    public function getManualCriteriaProperty(): Collection
    {
        return Criterion::where('is_active', true)
            ->where('input_source', 'manual')
            ->orderBy('sort_order')
            ->get();
    }

    /**
     * Daftar pendaftar berstatus passed_filter pada angkatan yang dipilih.
     *
     * @return Collection<int, Applicant>
     */
    public function getApplicantsProperty(): Collection
    {
        if (! $this->selectedBatchId) {
            return collect();
        }

        return Applicant::with(['program', 'scores'])
            ->where('batch_id', $this->selectedBatchId)
            ->where('status', 'passed_filter')
            ->orderBy('created_at')
            ->orderBy('id')
            ->get();
    }

    /**
     * Mengecek apakah kriteria ini adalah kriteria MCU.
     */
    public function isMcuCriterion(Criterion $criterion): bool
    {
        return strtoupper($criterion->code) === 'C5'
            || str_contains(mb_strtolower($criterion->name), 'mcu');
    }

    /**
     * Mengecek apakah seluruh nilai manual aktif untuk seorang pendaftar sudah tersimpan di database.
     */
    public function isApplicantComplete(Applicant $applicant): bool
    {
        $manualCriteria = $this->manualCriteria;

        if ($manualCriteria->isEmpty()) {
            return false;
        }

        $savedCriterionIds = $applicant->scores->pluck('criterion_id')->all();

        foreach ($manualCriteria as $criterion) {
            if (! in_array($criterion->id, $savedCriterionIds, true)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Memuat nilai tersimpan ke state form livewire.
     */
    public function loadScoreInputs(): void
    {
        $this->scoreInputs = [];

        $manualCriteria = $this->manualCriteria;
        foreach ($this->applicants as $applicant) {
            $scoresByCriterion = $applicant->scores->keyBy('criterion_id');

            foreach ($manualCriteria as $criterion) {
                $existing = $scoresByCriterion->get($criterion->id);
                if ($existing !== null) {
                    $value = (float) $existing->value;
                    $this->scoreInputs[$applicant->id][$criterion->id] = $this->isMcuCriterion($criterion)
                        ? (string) (int) round($value)
                        : (string) (fmod($value, 1.0) === 0.0 ? (int) $value : $value);
                } else {
                    $this->scoreInputs[$applicant->id][$criterion->id] = '';
                }
            }
        }
    }

    /**
     * Menyimpan nilai satu baris pendaftar.
     * Jika pilihan MCU adalah 'unfit' (Tidak layak), buka modal konfirmasi terlebih dahulu.
     */
    public function saveApplicantScores(int $applicantId): void
    {
        $applicant = Applicant::where('id', $applicantId)
            ->where('batch_id', $this->selectedBatchId)
            ->where('status', 'passed_filter')
            ->first();

        if (! $applicant) {
            Notification::make()
                ->title('Pendaftar tidak ditemukan atau sudah tidak berstatus Lolos Filter.')
                ->danger()
                ->send();

            return;
        }

        $manualCriteria = $this->manualCriteria;
        $rowValues = $this->scoreInputs[$applicantId] ?? [];

        // Cek apakah hasil MCU dipilih "Tidak layak"
        foreach ($manualCriteria as $criterion) {
            if ($this->isMcuCriterion($criterion) && ($rowValues[$criterion->id] ?? '') === 'unfit') {
                $this->confirmingUnfitApplicantId = $applicant->id;
                $this->confirmingUnfitApplicantName = $applicant->full_name;

                return;
            }
        }

        // Validasi rentang nilai min_score sampai max_score untuk setiap kriteria yang diisi
        $validatedScores = [];
        foreach ($manualCriteria as $criterion) {
            $raw = trim((string) ($rowValues[$criterion->id] ?? ''));

            if ($raw === '') {
                $validatedScores[$criterion->id] = null;

                continue;
            }

            if (! is_numeric($raw)) {
                Notification::make()
                    ->title("Nilai {$criterion->name} untuk {$applicant->full_name} harus berupa angka.")
                    ->danger()
                    ->send();

                return;
            }

            $numericValue = (float) $raw;
            $min = (float) $criterion->min_score;
            $max = (float) $criterion->max_score;

            if ($numericValue < $min || $numericValue > $max) {
                Notification::make()
                    ->title("Nilai {$criterion->name} harus berada di antara {$min} sampai {$max}.")
                    ->danger()
                    ->send();

                return;
            }

            $validatedScores[$criterion->id] = $numericValue;
        }

        $batch = $this->selectedBatch;

        DB::transaction(function () use ($applicant, $validatedScores, $batch): void {
            foreach ($validatedScores as $criterionId => $value) {
                if ($value === null) {
                    Score::where('applicant_id', $applicant->id)
                        ->where('criterion_id', $criterionId)
                        ->delete();
                } else {
                    Score::updateOrCreate(
                        [
                            'applicant_id' => $applicant->id,
                            'criterion_id' => $criterionId,
                        ],
                        [
                            'value' => $value,
                            'scored_by' => auth()->id(),
                        ],
                    );
                }
            }

            $this->markBatchForRecalculationIfNeeded($batch);
        });

        $this->loadScoreInputs();

        Notification::make()
            ->title("Nilai {$applicant->full_name} berhasil disimpan.")
            ->success()
            ->send();
    }

    /**
     * Membatalkan modal konfirmasi penolakan MCU tidak layak.
     */
    public function cancelRejectUnfitMcu(): void
    {
        $this->confirmingUnfitApplicantId = null;
        $this->confirmingUnfitApplicantName = null;
    }

    /**
     * Menjalankan penolakan pendaftar akibat hasil MCU "Tidak layak" setelah konfirmasi pop-up.
     */
    public function confirmRejectUnfitMcu(): void
    {
        if (! $this->confirmingUnfitApplicantId) {
            return;
        }

        $applicant = Applicant::where('id', $this->confirmingUnfitApplicantId)
            ->where('batch_id', $this->selectedBatchId)
            ->where('status', 'passed_filter')
            ->first();

        $batch = $this->selectedBatch;

        if ($applicant) {
            DB::transaction(function () use ($applicant, $batch): void {
                $applicant->update([
                    'status' => 'rejected',
                    'admin_notes' => 'Tidak layak MCU',
                    'saw_score' => null,
                    'saw_rank' => null,
                ]);

                $this->markBatchForRecalculationIfNeeded($batch);
            });

            Notification::make()
                ->title("{$applicant->full_name} diubah menjadi Ditolak (Tidak layak MCU) dan dikeluarkan dari perankingan.")
                ->warning()
                ->send();
        }

        $this->confirmingUnfitApplicantId = null;
        $this->confirmingUnfitApplicantName = null;
        $this->loadScoreInputs();
    }

    /**
     * Menandai angkatan "perlu dihitung ulang" jika ranking pernah dihitung sebelumnya.
     */
    private function markBatchForRecalculationIfNeeded(?Batch $batch): void
    {
        if (! $batch) {
            return;
        }

        $hasCalculatedBefore = $batch->saw_calculated_at !== null
            || Applicant::where('batch_id', $batch->id)->whereNotNull('saw_rank')->exists();

        if ($hasCalculatedBefore && ! $batch->saw_needs_recalculation) {
            $batch->update(['saw_needs_recalculation' => true]);
        }
    }
}
