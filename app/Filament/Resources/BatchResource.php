<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\AdminOnlyAccess;
use App\Filament\Resources\BatchResource\Pages;
use App\Models\Batch;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

class BatchResource extends Resource
{
    use AdminOnlyAccess;

    protected static ?string $model = Batch::class;

    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-calendar-days';

    protected static string | UnitEnum | null $navigationGroup = 'Pendaftaran';

    protected static ?string $navigationLabel = 'Angkatan';

    protected static ?string $modelLabel = 'Angkatan';

    protected static ?string $pluralModelLabel = 'Angkatan';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Data Angkatan Pendaftaran')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Angkatan')
                            ->required()
                            ->maxLength(100)
                            ->placeholder('Contoh: Angkatan 2026 Gelombang 1'),
                        TextInput::make('code')
                            ->label('Kode Angkatan')
                            ->required()
                            ->maxLength(20)
                            ->unique(ignoreRecord: true)
                            ->placeholder('Contoh: ANG-2026-01'),
                        TextInput::make('quota')
                            ->label('Kuota Peserta')
                            ->numeric()
                            ->default(20)
                            ->minValue(1)
                            ->required(),
                        Select::make('status')
                            ->label('Status Pendaftaran')
                            ->options([
                                'draft' => 'Draf',
                                'open' => 'Dibuka',
                                'closed' => 'Ditutup',
                            ])
                            ->default('draft')
                            ->required(),
                        DatePicker::make('registration_open_at')
                            ->label('Tanggal Buka')
                            ->required(),
                        DatePicker::make('registration_close_at')
                            ->label('Tanggal Tutup')
                            ->required()
                            ->afterOrEqual('registration_open_at'),
                        Textarea::make('description')
                            ->label('Keterangan')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('registration_open_at', 'desc')
            ->columns([
                TextColumn::make('code')
                    ->label('Kode')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('name')
                    ->label('Nama Angkatan')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('quota')
                    ->label('Kuota')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('applicants_count')
                    ->label('Pendaftar')
                    ->counts('applicants')
                    ->sortable(),
                TextColumn::make('registration_open_at')
                    ->label('Buka')
                    ->date('d M Y')
                    ->sortable(),
                TextColumn::make('registration_close_at')
                    ->label('Tutup')
                    ->date('d M Y')
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'draft' => 'Draf',
                        'open' => 'Dibuka',
                        'closed' => 'Ditutup',
                        default => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'draft' => 'gray',
                        'open' => 'success',
                        'closed' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'draft' => 'Draf',
                        'open' => 'Dibuka',
                        'closed' => 'Ditutup',
                    ]),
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
            'index' => Pages\ListBatches::route('/'),
            'create' => Pages\CreateBatch::route('/create'),
            'edit' => Pages\EditBatch::route('/{record}/edit'),
        ];
    }
}
