<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\AdminOnlyAccess;
use App\Filament\Resources\CriterionResource\Pages;
use App\Models\Criterion;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Callout;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class CriterionResource extends Resource
{
    use AdminOnlyAccess;

    protected static ?string $model = Criterion::class;

    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-scale';

    protected static string | UnitEnum | null $navigationGroup = 'Seleksi SAW';

    protected static ?string $navigationLabel = 'Kriteria SAW';

    protected static ?string $modelLabel = 'Kriteria SAW';

    protected static ?string $pluralModelLabel = 'Kriteria SAW';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        $totalActiveWeight = (float) Criterion::where('is_active', true)->sum('weight');
        $isExact100 = abs($totalActiveWeight - 100.0) < 0.01;

        return $schema
            ->components([
                Callout::make($isExact100 ? 'Total Bobot Kriteria Aktif: 100%' : 'Peringatan: Total Bobot Kriteria Aktif Saat Ini ' . number_format($totalActiveWeight, 2) . '%')
                    ->description(
                        $isExact100
                            ? 'Total bobot kriteria aktif sudah tepat 100% dan siap digunakan untuk perhitungan ranking SAW.'
                            : 'Anda tetap dapat menyimpan perubahan kriteria ini. Namun, total bobot kriteria aktif harus tepat 100% sebelum menjalankan Hitung Ranking SAW.'
                    )
                    ->color($isExact100 ? 'success' : 'danger')
                    ->icon($isExact100 ? 'heroicon-o-check-circle' : 'heroicon-o-exclamation-triangle'),

                Section::make('Detail Kriteria SAW')
                    ->columns(2)
                    ->schema([
                        TextInput::make('code')
                            ->label('Kode Kriteria')
                            ->required()
                            ->maxLength(10)
                            ->unique(ignoreRecord: true)
                            ->placeholder('Contoh: C1'),
                        TextInput::make('name')
                            ->label('Nama Kriteria')
                            ->required()
                            ->maxLength(100),
                        Select::make('type')
                            ->label('Tipe Kriteria')
                            ->options([
                                'benefit' => 'Benefit (Semakin besar semakin baik)',
                                'cost' => 'Cost (Semakin kecil semakin baik)',
                            ])
                            ->required(),
                        Select::make('input_source')
                            ->label('Sumber Nilai')
                            ->options([
                                'auto' => 'Otomatis dari Data Pendaftar',
                                'manual' => 'Input Manual HR',
                            ])
                            ->default('manual')
                            ->required(),
                        TextInput::make('weight')
                            ->label('Bobot (%)')
                            ->numeric()
                            ->suffix('%')
                            ->minValue(0)
                            ->maxValue(100)
                            ->step(0.01)
                            ->required(),
                        TextInput::make('sort_order')
                            ->label('Urutan Tampil')
                            ->numeric()
                            ->default(0)
                            ->minValue(0)
                            ->required(),
                        TextInput::make('min_score')
                            ->label('Skor Minimum (Validasi Input)')
                            ->numeric()
                            ->default(1)
                            ->required(),
                        TextInput::make('max_score')
                            ->label('Skor Maksimum (Validasi Input)')
                            ->numeric()
                            ->default(5)
                            ->gte('min_score')
                            ->required(),
                        Textarea::make('scale_description')
                            ->label('Keterangan Skala Nilai')
                            ->rows(3)
                            ->columnSpanFull(),
                        Toggle::make('is_active')
                            ->label('Kriteria Aktif')
                            ->default(true),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->columns([
                TextColumn::make('sort_order')
                    ->label('Urutan')
                    ->sortable(),
                TextColumn::make('code')
                    ->label('Kode')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('name')
                    ->label('Nama Kriteria')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('type')
                    ->label('Tipe')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => $state === 'benefit' ? 'Benefit' : 'Cost')
                    ->color(fn (string $state): string => $state === 'benefit' ? 'success' : 'warning'),
                TextColumn::make('input_source')
                    ->label('Sumber')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => $state === 'auto' ? 'Otomatis' : 'Manual HR')
                    ->color(fn (string $state): string => $state === 'auto' ? 'info' : 'gray'),
                TextColumn::make('weight')
                    ->label('Bobot')
                    ->suffix('%')
                    ->sortable(),
                TextColumn::make('min_score')
                    ->label('Skala')
                    ->formatStateUsing(fn (Criterion $record): string => "{$record->min_score} - {$record->max_score}"),
                IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),
            ])
            ->recordActions([
                EditAction::make()->label('Ubah'),
                DeleteAction::make()->label('Hapus'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->label('Hapus Terpilih'),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCriteria::route('/'),
            'create' => Pages\CreateCriterion::route('/create'),
            'edit' => Pages\EditCriterion::route('/{record}/edit'),
        ];
    }
}
