<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\AdminOnlyAccess;
use App\Filament\Resources\TestimonialResource\Pages;
use App\Models\Testimonial;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class TestimonialResource extends Resource
{
    use AdminOnlyAccess;

    protected static ?string $model = Testimonial::class;

    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-chat-bubble-left-right';

    protected static string | UnitEnum | null $navigationGroup = 'Konten Website';

    protected static ?string $navigationLabel = 'Testimoni Alumni';

    protected static ?string $modelLabel = 'Testimoni Alumni';

    protected static ?string $pluralModelLabel = 'Testimoni Alumni';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Data Testimoni Alumni')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Alumni')
                            ->required()
                            ->maxLength(100),
                        TextInput::make('program_name')
                            ->label('Program')
                            ->maxLength(100)
                            ->placeholder('Contoh: Magang / Tokutei Ginou'),
                        TextInput::make('batch_year')
                            ->label('Tahun Angkatan')
                            ->maxLength(20)
                            ->placeholder('Contoh: 2024'),
                        TextInput::make('placement')
                            ->label('Penempatan di Jepang')
                            ->maxLength(150)
                            ->placeholder('Contoh: Aichi, Bidang Manufaktur'),
                        Textarea::make('quote')
                            ->label('Testimoni / Kesan')
                            ->required()
                            ->rows(4)
                            ->columnSpanFull(),
                        FileUpload::make('photo_path')
                            ->label('Foto Alumni')
                            ->disk('public')
                            ->directory('testimonials')
                            ->image()
                            ->maxSize(2048)
                            ->helperText('Format JPG/PNG/WebP, maksimal 2 MB.')
                            ->columnSpanFull(),
                        TextInput::make('sort_order')
                            ->label('Urutan Tampil')
                            ->numeric()
                            ->default(0)
                            ->minValue(0)
                            ->required(),
                        Toggle::make('is_active')
                            ->label('Aktif Ditampilkan')
                            ->default(true),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->columns([
                ImageColumn::make('photo_path')
                    ->label('Foto')
                    ->disk('public')
                    ->circular(),
                TextColumn::make('name')
                    ->label('Nama Alumni')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('program_name')
                    ->label('Program')
                    ->placeholder('-'),
                TextColumn::make('batch_year')
                    ->label('Angkatan')
                    ->placeholder('-'),
                TextColumn::make('placement')
                    ->label('Penempatan')
                    ->placeholder('-')
                    ->limit(30),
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
            'index' => Pages\ListTestimonials::route('/'),
            'create' => Pages\CreateTestimonial::route('/create'),
            'edit' => Pages\EditTestimonial::route('/{record}/edit'),
        ];
    }
}
