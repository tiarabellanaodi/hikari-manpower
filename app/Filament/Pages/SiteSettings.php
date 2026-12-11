<?php

namespace App\Filament\Pages;

use App\Filament\Concerns\AdminOnlyAccess;
use App\Models\SiteSetting;
use BackedEnum;
use Filament\Forms\Components\FileUpload;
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
                                FileUpload::make('hero_image')
                                    ->label('Gambar Latar Hero Beranda')
                                    ->disk('public')
                                    ->directory('site')
                                    ->image()
                                    ->maxSize(2048)
                                    ->helperText('Format JPG/PNG/WebP, maksimal 2 MB. Jika kosong, memakai public/images/hero.jpg atau latar navy.'),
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
                        Tab::make('Gambar Header')
                            ->icon('heroicon-o-photo')
                            ->columns(2)
                            ->schema(static::headerImageFields()),
                    ]),
            ])
            ->statePath('data');
    }

    /**
     * Daftar field upload gambar header untuk halaman publik selain beranda.
     *
     * @return array<int, FileUpload>
     */
    protected static function headerImageFields(): array
    {
        $items = static::headerImageDefinitions();
        $fields = [];

        foreach ($items as $key => $meta) {
            $field = FileUpload::make($key)
                ->label($meta['label'])
                ->disk('public')
                ->directory('site/headers')
                ->image()
                ->maxSize(2048)
                ->helperText($meta['helper']);

            if ($key === 'page_hero_default') {
                $field->columnSpanFull();
            }

            $fields[] = $field;
        }

        return $fields;
    }

    /**
     * Definisi kunci dan keterangan gambar header halaman publik.
     *
     * @return array<string, array{label: string, helper: string}>
     */
    protected static function headerImageDefinitions(): array
    {
        $sizeHint = 'Format JPG/PNG/WebP, maks 2 MB. Disarankan rasio lebar 16:5 (mis. 1600×500 px).';

        return [
            'page_hero_default' => [
                'label' => 'Gambar Header Default (Semua Halaman)',
                'helper' => $sizeHint . ' Dipakai jika gambar khusus halaman tidak diisi. Jika ini juga kosong, memakai public/images/page-hero.jpg atau latar navy.',
            ],
            'page_hero_profil' => [
                'label' => 'Header Halaman Profil',
                'helper' => $sizeHint . ' Kosongkan untuk memakai Gambar Header Default.',
            ],
            'page_hero_program' => [
                'label' => 'Header Halaman Program (Daftar & Detail)',
                'helper' => $sizeHint . ' Kosongkan untuk memakai Gambar Header Default.',
            ],
            'page_hero_alumni' => [
                'label' => 'Header Halaman Alumni',
                'helper' => $sizeHint . ' Kosongkan untuk memakai Gambar Header Default.',
            ],
            'page_hero_syarat' => [
                'label' => 'Header Halaman Syarat',
                'helper' => $sizeHint . ' Kosongkan untuk memakai Gambar Header Default.',
            ],
            'page_hero_alur' => [
                'label' => 'Header Halaman Alur Pendaftaran',
                'helper' => $sizeHint . ' Kosongkan untuk memakai Gambar Header Default.',
            ],
            'page_hero_biaya' => [
                'label' => 'Header Halaman Biaya',
                'helper' => $sizeHint . ' Kosongkan untuk memakai Gambar Header Default.',
            ],
            'page_hero_faq' => [
                'label' => 'Header Halaman FAQ',
                'helper' => $sizeHint . ' Kosongkan untuk memakai Gambar Header Default.',
            ],
            'page_hero_kontak' => [
                'label' => 'Header Halaman Kontak',
                'helper' => $sizeHint . ' Kosongkan untuk memakai Gambar Header Default.',
            ],
        ];
    }

    public function save(): void
    {
        $state = $this->form->getState();
        $headerDefinitions = static::headerImageDefinitions();

        foreach ($state as $key => $value) {
            $setting = SiteSetting::firstOrNew(['key' => $key]);

            if (! $setting->exists) {
                if (isset($headerDefinitions[$key])) {
                    $setting->label = $headerDefinitions[$key]['label'];
                    $setting->group = 'header_images';
                } elseif ($key === 'hero_image') {
                    $setting->label = 'Gambar Latar Hero Beranda';
                    $setting->group = 'profile';
                } else {
                    $setting->label = $key;
                    $setting->group = 'general';
                }

                $setting->type = 'text';
            }

            $setting->value = $value;
            $setting->save();
        }

        Notification::make()
            ->title('Pengaturan situs berhasil disimpan.')
            ->success()
            ->send();
    }
}
