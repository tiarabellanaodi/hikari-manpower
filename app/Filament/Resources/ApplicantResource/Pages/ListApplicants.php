<?php

namespace App\Filament\Resources\ApplicantResource\Pages;

use App\Exports\ApplicantsExport;
use App\Filament\Resources\ApplicantResource;
use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ListApplicants extends ListRecords
{
    protected static string $resource = ApplicantResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('export_excel')
                ->label('Ekspor Excel')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('success')
                ->action(function (): BinaryFileResponse {
                    $filters = $this->tableFilters ?? [];

                    $batchId = filled($filters['batch_id']['value'] ?? null)
                        ? (int) $filters['batch_id']['value']
                        : null;
                    $programId = filled($filters['program_id']['value'] ?? null)
                        ? (int) $filters['program_id']['value']
                        : null;
                    $status = filled($filters['status']['value'] ?? null)
                        ? (string) $filters['status']['value']
                        : null;

                    $fileName = 'daftar-pendaftar-' . now()->format('Ymd-His') . '.xlsx';

                    return Excel::download(
                        new ApplicantsExport($batchId, $programId, $status),
                        $fileName,
                    );
                }),
        ];
    }
}
