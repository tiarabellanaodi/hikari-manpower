<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ApplicantResource\Pages;
use App\Models\Applicant;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ViewEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class ApplicantResource extends Resource
{
    protected static ?string $model = Applicant::class;

    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-users';

    protected static string | UnitEnum | null $navigationGroup = 'Pendaftaran';

    protected static ?string $navigationLabel = 'Pendaftar';

    protected static ?string $modelLabel = 'Pendaftar';

    protected static ?string $pluralModelLabel = 'Pendaftar';

    protected static ?int $navigationSort = 1;

    /**
     * Daftar label status seleksi pendaftar.
     *
     * @return array<string, string>
     */
    public static function statusOptions(): array
    {
        return [
            'registered' => 'Terdaftar',
            'passed_filter' => 'Lolos Filter',
            'ineligible' => 'Tidak Memenuhi Syarat',
            'accepted' => 'Diterima',
            'rejected' => 'Ditolak',
        ];
    }

    /**
     * Warna badge untuk tiap status seleksi.
     */
    public static function statusColor(string $status): string
    {
        return match ($status) {
            'registered' => 'info',
            'passed_filter' => 'warning',
            'ineligible' => 'danger',
            'accepted' => 'success',
            'rejected' => 'danger',
            default => 'gray',
        };
    }

    /**
     * Label jenjang pendidikan dalam Bahasa Indonesia.
     */
    public static function educationLabel(?string $level): string
    {
        return match ($level) {
            'smp_below' => 'SMP / Sederajat ke Bawah',
            'sma' => 'SMA',
            'smk' => 'SMK',
            'paket_c' => 'Paket C',
            'd3' => 'D3',
            's1' => 'S1',
            default => $level ?? '-',
        };
    }

    public static function canAccess(): bool
    {
        $user = auth()->user();

        return $user !== null && ($user->isAdmin() || $user->isHr());
    }

    public static function canViewAny(): bool
    {
        return static::canAccess();
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    public static function canDeleteAny(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Ringkasan Pendaftar')
                    ->columns(2)
                    ->schema([
                        TextInput::make('registration_code')
                            ->label('Kode Pendaftaran')
                            ->disabled(),
                        TextInput::make('full_name')
                            ->label('Nama Lengkap')
                            ->disabled(),
                    ]),

                Section::make('Status & Catatan Seleksi')
                    ->columns(1)
                    ->schema([
                        Select::make('status')
                            ->label('Status Seleksi')
                            ->options(static::statusOptions())
                            ->required(),
                        Textarea::make('filter_reason')
                            ->label('Alasan Tidak Lolos Filter Tahap 1')
                            ->rows(2)
                            ->helperText('Diisi otomatis oleh sistem saat filter awal atau dapat disesuaikan bila perlu.'),
                        Textarea::make('admin_notes')
                            ->label('Catatan Admin / HR')
                            ->rows(3),
                    ]),
            ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Status Pendaftaran & Seleksi')
                    ->columns(3)
                    ->schema([
                        TextEntry::make('registration_code')
                            ->label('Kode Pendaftaran')
                            ->copyable(),
                        TextEntry::make('batch.name')
                            ->label('Angkatan'),
                        TextEntry::make('program.name')
                            ->label('Program'),
                        TextEntry::make('status')
                            ->label('Status')
                            ->badge()
                            ->formatStateUsing(fn (string $state): string => static::statusOptions()[$state] ?? $state)
                            ->color(fn (string $state): string => static::statusColor($state)),
                        TextEntry::make('saw_score')
                            ->label('Skor SAW')
                            ->placeholder('Belum dihitung'),
                        TextEntry::make('saw_rank')
                            ->label('Peringkat SAW')
                            ->placeholder('Belum diranking'),
                        TextEntry::make('filter_reason')
                            ->label('Alasan Tidak Memenuhi Syarat (Filter Tahap 1)')
                            ->placeholder('-')
                            ->columnSpanFull(),
                        TextEntry::make('admin_notes')
                            ->label('Catatan Admin / HR')
                            ->placeholder('-')
                            ->columnSpanFull(),
                    ]),

                Section::make('Data Diri Pendaftar')
                    ->columns(3)
                    ->schema([
                        TextEntry::make('full_name')
                            ->label('Nama Lengkap'),
                        TextEntry::make('nik')
                            ->label('NIK'),
                        TextEntry::make('gender')
                            ->label('Jenis Kelamin')
                            ->formatStateUsing(fn (string $state): string => $state === 'male' ? 'Laki-laki' : 'Perempuan'),
                        TextEntry::make('birth_place')
                            ->label('Tempat Lahir'),
                        TextEntry::make('birth_date')
                            ->label('Tanggal Lahir')
                            ->date('d M Y'),
                        TextEntry::make('whatsapp_number')
                            ->label('Nomor WhatsApp'),
                        TextEntry::make('email')
                            ->label('Email')
                            ->placeholder('-'),
                        TextEntry::make('domicile')
                            ->label('Domisili (Kota/Kabupaten)'),
                        TextEntry::make('data_consent_at')
                            ->label('Persetujuan Data Pribadi')
                            ->dateTime('d M Y H:i')
                            ->placeholder('-'),
                        TextEntry::make('address')
                            ->label('Alamat Lengkap')
                            ->columnSpanFull(),
                    ]),

                Section::make('Pendidikan Terakhir')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('education_level')
                            ->label('Jenjang Pendidikan')
                            ->formatStateUsing(fn (?string $state): string => static::educationLabel($state)),
                        TextEntry::make('major')
                            ->label('Jurusan')
                            ->placeholder('-'),
                        TextEntry::make('school_name')
                            ->label('Nama Sekolah / Perguruan Tinggi'),
                        TextEntry::make('graduation_year')
                            ->label('Tahun Lulus')
                            ->placeholder('-'),
                    ]),

                Section::make('Pernyataan Kesehatan Awal')
                    ->description('Catatan: hasil ini merupakan penyaringan awal berdasarkan pernyataan pendaftar. MCU resmi tetap dilakukan LPK di luar sistem.')
                    ->columns(2)
                    ->schema([
                        IconEntry::make('has_incurable_infectious_disease')
                            ->label('Penyakit Menular Tak Tersembuhkan (HIV/TBC/Hepatitis)')
                            ->boolean()
                            ->trueColor('danger')
                            ->falseColor('success'),
                        IconEntry::make('has_severe_disease')
                            ->label('Penyakit Berat (Jantung/Kanker)')
                            ->boolean()
                            ->trueColor('danger')
                            ->falseColor('success'),
                        IconEntry::make('has_unhealed_fracture')
                            ->label('Patah Tulang Tidak Dapat Disembuhkan')
                            ->boolean()
                            ->trueColor('danger')
                            ->falseColor('success'),
                        IconEntry::make('has_color_blindness')
                            ->label('Buta Warna (Parsial / Total)')
                            ->boolean()
                            ->trueColor('danger')
                            ->falseColor('success'),
                        TextEntry::make('health_notes')
                            ->label('Keterangan Kesehatan Tambahan')
                            ->placeholder('-')
                            ->columnSpanFull(),
                    ]),

                Section::make('Berkas Persyaratan (Storage Privat)')
                    ->schema([
                        ViewEntry::make('documents_list')
                            ->hiddenLabel()
                            ->view('filament.resources.applicant-resource.documents'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('registration_code')
                    ->label('Kode')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('full_name')
                    ->label('Nama Lengkap')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('batch.name')
                    ->label('Angkatan')
                    ->sortable(),
                TextColumn::make('program.name')
                    ->label('Program')
                    ->sortable(),
                TextColumn::make('education_level')
                    ->label('Pendidikan')
                    ->formatStateUsing(fn (?string $state): string => static::educationLabel($state)),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => static::statusOptions()[$state] ?? $state)
                    ->color(fn (string $state): string => static::statusColor($state)),
                TextColumn::make('created_at')
                    ->label('Tanggal Daftar')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('batch_id')
                    ->label('Angkatan')
                    ->relationship('batch', 'name'),
                SelectFilter::make('program_id')
                    ->label('Program')
                    ->relationship('program', 'name'),
                SelectFilter::make('status')
                    ->label('Status')
                    ->options(static::statusOptions()),
            ])
            ->recordActions([
                ViewAction::make()->label('Detail'),
                EditAction::make()->label('Ubah Status'),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListApplicants::route('/'),
            'view' => Pages\ViewApplicant::route('/{record}'),
            'edit' => Pages\EditApplicant::route('/{record}/edit'),
        ];
    }
}
