<?php

namespace App\Filament\Pages;

use App\Filament\Concerns\AdminOnlyAccess;
use App\Models\SiteSetting;
use BackedEnum;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use UnitEnum;

class SiteSettings extends Page
{
    use AdminOnlyAccess;

    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static string | UnitEnum | null $navigationGroup = 'Pengaturan';

    protected static ?string $navigationLabel = 'Pengaturan Situs';

    protected static ?string $title = 'Pengaturan Situs';

    protected static ?int $navigationSort = 1;

    protected string $view = 'filament.pages.site-settings';

    /**
     * @var array<string, mixed> | null
     */
    public ?array $data = [];

    public function mount(): void
    {
        $settings = SiteSetting::query()->pluck('value', 'key')->toArray();

        $this->form->fill($settings);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Pengaturan')
                    ->tabs([
                        Tab::make('Kontak & Alamat')
                            ->icon('heroicon-o-phone')
                            ->columns(2)
                            ->schema([
                                TextInput::make('whatsapp_number')
                                    ->label('Nomor WhatsApp (Format 628xxx)')
                                    ->helperText('Dipakai untuk tautan tombol WhatsApp (wa.me/628xxx).')
                                    ->maxLength(30)
                                    ->required(),
                                TextInput::make('phone_display')
                                    ->label('Nomor Telepon / WA (Tampilan)')
                                    ->maxLength(50)
                                    ->required(),
                                TextInput::make('email')
                                    ->label('Email Resmi LPK')
                                    ->email()
                                    ->maxLength(150)
                                    ->required(),
                                TextInput::make('office_hours')
                                    ->label('Jam Operasional')
                                    ->maxLength(150)
                                    ->required(),
                                Textarea::make('address')
                                    ->label('Alamat Lengkap LPK')
                                    ->rows(3)
                                    ->required()
                                    ->columnSpanFull(),
                            ]),
                        Tab::make('Media Sosial')
                            ->icon('heroicon-o-share')
                            ->columns(1)
                            ->schema([
                                TextInput::make('facebook_url')
                                    ->label('Tautan Facebook')
                                    ->url()
                                    ->maxLength(255),
                                TextInput::make('instagram_url')
                                    ->label('Tautan Instagram')
                                    ->url()
                                    ->maxLength(255),
                                TextInput::make('tiktok_url')
                                    ->label('Tautan TikTok')
                                    ->url()
                                    ->maxLength(255),
                            ]),
                        Tab::make('Profil LPK')
                            ->icon('heroicon-o-building-office-2')
                            ->schema([
                                RichEditor::make('lpk_profile')
                                    ->label('Profil Singkat LPK')
                                    ->required(),
                            ]),
                        Tab::make('Informasi Biaya')
                            ->icon('heroicon-o-banknotes')
                            ->schema([
                                RichEditor::make('cost_info')
                                    ->label('Informasi Biaya Pelatihan & Pemberangkatan')
                                    ->required(),
                            ]),
                    ]),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $state = $this->form->getState();

        foreach ($state as $key => $value) {
            SiteSetting::where('key', $key)->update([
                'value' => $value,
            ]);
        }

        Notification::make()
            ->title('Pengaturan situs berhasil disimpan.')
            ->success()
            ->send();
    }
}
