<?php

namespace App\Filament\Resources\Beritas\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class BeritaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('judul')
                    ->label('Judul Berita')
                    ->required()
                    ->maxLength(255)
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state ?? ''))),

                TextInput::make('slug')
                    ->label('Slug URL')
                    ->required()
                    ->maxLength(255)
                    ->helperText('Otomatis terisi dari judul berita, dapat disesuaikan manual'),

                Textarea::make('konten')
                    ->label('Isi Konten Berita')
                    ->rows(6)
                    ->required()
                    ->columnSpanFull(),

                TextInput::make('kategori')
                    ->label('Kategori')
                    ->required()
                    ->default('Umum'),

                FileUpload::make('gambar')
                    ->label('Gambar Utama Berita')
                    ->image()
                    ->directory('berita')
                    ->columnSpanFull(),

                TextInput::make('penulis')
                    ->label('Penulis')
                    ->required()
                    ->default('Admin Desa'),

                DatePicker::make('tanggal_publikasi')
                    ->label('Tanggal Publikasi')
                    ->default(now())
                    ->required(),

                Select::make('status')
                    ->label('Status')
                    ->options(['draft' => 'Draft', 'published' => 'Published'])
                    ->default('published')
                    ->required(),

                TextInput::make('views_count')
                    ->label('Jumlah Pembaca')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}
