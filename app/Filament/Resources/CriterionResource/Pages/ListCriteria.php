<?php

namespace App\Filament\Resources\CriterionResource\Pages;

use App\Filament\Resources\CriterionResource;
use App\Models\Criterion;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Contracts\View\View;

class ListCriteria extends ListRecords
{
    protected static string $resource = CriterionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Tambah Kriteria'),
        ];
    }

    public function getHeader(): ?View
    {
        $totalActiveWeight = (float) Criterion::where('is_active', true)->sum('weight');

        return view('filament.resources.criterion-resource.weight-summary', [
            'header' => parent::getHeader(),
            'totalActiveWeight' => $totalActiveWeight,
            'isExact100' => abs($totalActiveWeight - 100.0) < 0.01,
        ]);
    }
}
