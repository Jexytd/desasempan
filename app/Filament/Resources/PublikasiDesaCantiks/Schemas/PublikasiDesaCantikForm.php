<?php

namespace App\Filament\Resources\PublikasiDesaCantiks\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PublikasiDesaCantikForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('judul')
                    ->label('Judul Publikasi')
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull(),

                FileUpload::make('cover')
                    ->label('Cover Publikasi')
                    ->image()
                    ->directory('publikasi/covers')
                    ->imageEditor(),

                DatePicker::make('jadwal_rilis')
                    ->label('Jadwal Rilis')
                    ->default(now())
                    ->required(),

                Select::make('status_rilis')
                    ->label('Status Rilis')
                    ->options([
                        'Sudah Rilis' => 'Sudah Rilis',
                        'Belum Rilis' => 'Belum Rilis',
                        'Draft' => 'Draft',
                    ])
                    ->default('Sudah Rilis')
                    ->required(),

                FileUpload::make('file_publikasi')
                    ->label('File Publikasi (PDF / Dokumen)')
                    ->directory('publikasi/files')
                    ->preserveFilenames()
                    ->acceptedFileTypes(['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/vnd.ms-excel', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'])
                    ->columnSpanFull(),

                Textarea::make('deskripsi')
                    ->label('Deskripsi / Keterangan')
                    ->rows(3)
                    ->columnSpanFull(),

                Toggle::make('is_active')
                    ->label('Tampilkan di Publik')
                    ->default(true),
            ]);
    }
}
