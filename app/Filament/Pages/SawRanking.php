<?php

namespace App\Filament\Pages;

use App\Exports\SawRankingExport;
use App\Filament\Resources\ApplicantResource;
use App\Models\Applicant;
use App\Models\Batch;
use App\Models\Criterion;
use App\Services\SawService;
use BackedEnum;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Collection;
use InvalidArgumentException;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use UnitEnum;

class SawRanking extends Page
{
    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-trophy';

    protected static string | UnitEnum | null $navigationGroup = 'Seleksi SAW';

    protected static ?string $navigationLabel = 'Ranking SAW';

    protected static ?string $title = 'Perankingan Seleksi (SAW)';

    protected static ?int $navigationSort = 3;

    protected string $view = 'filament.pages.saw-ranking';

    public ?int $selectedBatchId = null;

    /**
     * Daftar ID pendaftar yang dicentang untuk aksi ubah status massal.
     *
     * @var array<int, int|string>
     */
    public array $selectedApplicantIds = [];

    /**
     * Catatan admin per baris pendaftar: $notesByApplicant[$applicantId] = string.
     *
     * @var array<int, string>
     */
    public array $notesByApplicant = [];

    public string $bulkAdminNotes = '';

    public ?string $emptyResultMessage = null;

    /**
     * Admin dan HR sama-sama boleh mengakses halaman Ranking SAW.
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
        $this->loadNotesFromSnapshot();
    }

    public function updatedSelectedBatchId(): void
    {
        $this->selectedApplicantIds = [];
        $this->bulkAdminNotes = '';
        $this->emptyResultMessage = null;
        $this->loadNotesFromSnapshot();
    }

    /**
     * @return Collection<int, Batch>
     */
    public function getBatchesProperty(): Collection
    {
        return Batch::orderByDesc('registration_open_at')
            ->orderByDesc('id')
            ->get();
    }

    public function getSelectedBatchProperty(): ?Batch
    {
        if (! $this->selectedBatchId) {
            return null;
        }

        return Batch::find($this->selectedBatchId);
    }

    public function getTotalActiveWeightProperty(): float
    {
        return round((float) Criterion::where('is_active', true)->sum('weight'), 2);
    }

    public function getIsWeightValidProperty(): bool
    {
        return abs($this->totalActiveWeight - 100.0) < 0.01;
    }

    /**
     * Snapshot hasil ranking SAW tersimpan untuk angkatan yang dipilih.
     *
     * @return array<string, mixed>|null
     */
    public function getSawResultProperty(): ?array
    {
        $batch = $this->selectedBatch;

        if (! $batch) {
            return null;
        }

        return app(SawService::class)->getRankedSnapshot($batch);
    }

    /**
     * Menjalankan perhitungan SAW melalui SawService untuk angkatan terpilih.
     */
    public function calculateRanking(): void
    {
        $batch = $this->selectedBatch;

        if (! $batch) {
            Notification::make()
                ->title('Pilih angkatan terlebih dahulu.')
                ->danger()
                ->send();

            return;
        }

        if (! $this->isWeightValid) {
            Notification::make()
                ->title("Perhitungan ditolak: total bobot kriteria aktif saat ini {$this->totalActiveWeight}% (harus tepat 100%).")
                ->danger()
                ->send();

            return;
        }

        try {
            $result = app(SawService::class)->calculate($batch, persist: true);
        } catch (InvalidArgumentException $e) {
            Notification::make()
                ->title($e->getMessage())
                ->danger()
                ->send();

            return;
        }

        if (($result['status'] ?? '') === 'empty') {
            $this->emptyResultMessage = $result['message'];

            Notification::make()
                ->title($result['message'])
                ->warning()
                ->send();

            return;
        }

        $this->emptyResultMessage = null;
        $this->selectedApplicantIds = [];
        $this->loadNotesFromSnapshot();

        $incompleteNotice = ($result['incomplete_count'] ?? 0) > 0
            ? " ({$result['incomplete_count']} pendaftar belum lengkap nilainya tidak diikutkan.)"
            : '';

        Notification::make()
            ->title($result['message'] . $incompleteNotice)
            ->success()
            ->send();
    }

    /**
     * Mengubah status keputusan satu pendaftar (accepted / rejected) beserta catatan admin.
     */
    public function updateApplicantDecision(int $applicantId, string $decision): void
    {
        if (! in_array($decision, ['accepted', 'rejected'], true)) {
            return;
        }

        $applicant = Applicant::where('id', $applicantId)
            ->where('batch_id', $this->selectedBatchId)
            ->first();

        if (! $applicant) {
            return;
        }

        $note = trim((string) ($this->notesByApplicant[$applicantId] ?? ''));

        $applicant->update([
            'status' => $decision,
            'admin_notes' => $note !== '' ? $note : $applicant->admin_notes,
        ]);

        $label = ApplicantResource::statusOptions()[$decision] ?? $decision;

        Notification::make()
            ->title("Status {$applicant->full_name} diperbarui menjadi {$label}.")
            ->success()
            ->send();
    }

    /**
     * Menyimpan catatan admin untuk satu pendaftar tanpa mengubah statusnya.
     */
    public function saveApplicantNote(int $applicantId): void
    {
        $applicant = Applicant::where('id', $applicantId)
            ->where('batch_id', $this->selectedBatchId)
            ->first();

        if (! $applicant) {
            return;
        }

        $note = trim((string) ($this->notesByApplicant[$applicantId] ?? ''));
        $applicant->update([
            'admin_notes' => $note !== '' ? $note : null,
        ]);

        Notification::make()
            ->title("Catatan untuk {$applicant->full_name} berhasil disimpan.")
            ->success()
            ->send();
    }

    /**
     * Memilih semua pendaftar yang berada di dalam batas kuota angkatan.
     */
    public function selectWithinQuota(): void
    {
        $result = $this->sawResult;
        if (! $result) {
            return;
        }

        $this->selectedApplicantIds = collect($result['rankings'])
            ->filter(fn (array $row): bool => (bool) $row['within_quota'])
            ->pluck('applicant_id')
            ->map(fn ($id) => (string) $id)
            ->values()
            ->all();
    }

    /**
     * Mengubah status keputusan beberapa pendaftar sekaligus (accepted / rejected).
     */
    public function applyBulkDecision(string $decision): void
    {
        if (! in_array($decision, ['accepted', 'rejected'], true)) {
            return;
        }

        $ids = array_map('intval', $this->selectedApplicantIds);

        if (count($ids) === 0) {
            Notification::make()
                ->title('Pilih minimal satu pendaftar terlebih dahulu.')
                ->warning()
                ->send();

            return;
        }

        $updateData = ['status' => $decision];
        $bulkNote = trim($this->bulkAdminNotes);
        if ($bulkNote !== '') {
            $updateData['admin_notes'] = $bulkNote;
        }

        $updatedCount = Applicant::where('batch_id', $this->selectedBatchId)
            ->whereIn('id', $ids)
            ->update($updateData);

        $this->selectedApplicantIds = [];
        $this->bulkAdminNotes = '';
        $this->loadNotesFromSnapshot();

        $label = ApplicantResource::statusOptions()[$decision] ?? $decision;

        Notification::make()
            ->title("{$updatedCount} pendaftar diperbarui menjadi {$label}.")
            ->success()
            ->send();
    }

    /**
     * Mengekspor hasil ranking SAW (4 sheet terpisah) ke file Excel.
     */
    public function exportExcel(): ?BinaryFileResponse
    {
        $batch = $this->selectedBatch;
        $result = $this->sawResult;

        if (! $batch || ! $result) {
            Notification::make()
                ->title('Belum ada hasil ranking untuk diekspor pada angkatan ini.')
                ->warning()
                ->send();

            return null;
        }

        $fileName = 'ranking-saw-' . strtolower($batch->code) . '-' . now()->format('Ymd-His') . '.xlsx';

        return Excel::download(new SawRankingExport($result), $fileName);
    }

    /**
     * Memuat catatan admin dari pendaftar yang sudah diranking ke state form.
     */
    private function loadNotesFromSnapshot(): void
    {
        $this->notesByApplicant = [];
        $result = $this->sawResult;

        if (! $result) {
            return;
        }

        foreach ($result['rankings'] as $entry) {
            $applicant = $entry['applicant'];
            $this->notesByApplicant[$applicant->id] = (string) ($applicant->admin_notes ?? '');
        }
    }
}
