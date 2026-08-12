<?php

namespace App\Filament\Resources\PublicDocuments\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PublicDocumentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Judul Dokumen')
                    ->required()
                    ->maxLength(255),
                
                Select::make('category')
                    ->label('Kategori')
                    ->options([
                        'Peraturan Desa' => 'Peraturan Desa',
                        'Laporan Keuangan' => 'Laporan Keuangan',
                        'Perencanaan' => 'Perencanaan',
                        'Dokumen Lainnya' => 'Dokumen Lainnya',
                    ])
                    ->required(),

                Textarea::make('description')
                    ->label('Deskripsi')
                    ->rows(3)
                    ->columnSpanFull(),

                FileUpload::make('file_path')
                    ->label('File Dokumen')
                    ->directory('public-documents')
                    ->preserveFilenames()
                    ->required()
                    ->columnSpanFull(),

                DatePicker::make('published_date')
                    ->label('Tanggal Publikasi')
                    ->default(now())
                    ->required(),

                Toggle::make('is_active')
                    ->label('Aktif')
                    ->default(true),
            ]);
    }
}
