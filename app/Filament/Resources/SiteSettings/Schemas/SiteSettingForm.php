<?php

namespace App\Filament\Resources\SiteSettings\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SiteSettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identitas Website')
                    ->schema([
                        TextInput::make('site_name')
                            ->label('Nama Website/Desa')
                            ->required()
                            ->default('Desa Sempan'),
                        FileUpload::make('site_logo')
                            ->label('Logo Website')
                            ->image()
                            ->directory('site-settings')
                            ->preserveFilenames(),
                        Textarea::make('site_description')
                            ->label('Deskripsi Singkat (Footer)')
                            ->rows(3)
                            ->columnSpanFull(),
                    ])->columns(2),

                Section::make('Kontak & Alamat')
                    ->schema([
                        TextInput::make('email')
                            ->label('Email')
                            ->email(),
                        TextInput::make('phone')
                            ->label('Nomor Telepon')
                            ->tel(),
                        Textarea::make('address')
                            ->label('Alamat Lengkap')
                            ->rows(2)
                            ->columnSpanFull(),
                    ])->columns(2),

                Section::make('Media Sosial & Kontak Chat')
                    ->schema([
                        TextInput::make('facebook_url')
                            ->label('Facebook URL')
                            ->url()
                            ->placeholder('https://facebook.com/namapage'),
                        TextInput::make('instagram_url')
                            ->label('Instagram URL')
                            ->url()
                            ->placeholder('https://instagram.com/namakun'),
                        TextInput::make('whatsapp_url')
                            ->label('WhatsApp (URL / wa.me)')
                            ->placeholder('https://wa.me/6281234567890'),
                        TextInput::make('youtube_url')
                            ->label('YouTube URL')
                            ->url()
                            ->placeholder('https://youtube.com/@channel'),
                    ])->columns(2),

                Section::make('Jam Pelayanan')
                    ->schema([
                        TextInput::make('working_hours_monday_thursday')
                            ->label('Senin - Kamis')
                            ->default('08:00 - 15:00 WIB'),
                        TextInput::make('working_hours_friday')
                            ->label('Jumat')
                            ->default('08:00 - 11:00 WIB'),
                        TextInput::make('working_hours_saturday_sunday')
                            ->label('Sabtu - Minggu')
                            ->default('Tutup'),
                    ])->columns(3),

                Section::make('Footer')
                    ->schema([
                        TextInput::make('copyright_year')
                            ->label('Tahun Copyright')
                            ->default(date('Y')),
                        TextInput::make('copyright_text')
                            ->label('Teks Copyright')
                            ->default('Desa Sempan. All Rights Reserved.')
                            ->columnSpan(2),
                    ])->columns(3),
            ]);
    }
}
