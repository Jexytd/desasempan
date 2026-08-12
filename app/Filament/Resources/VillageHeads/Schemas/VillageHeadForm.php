<?php

namespace App\Filament\Resources\VillageHeads\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class VillageHeadForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama Lengkap')
                    ->required(),
                Hidden::make('position')
                    ->default('Kepala Desa'),
                Hidden::make('position_type')
                    ->default('head'),
                Textarea::make('description')
                    ->label('Sambutan Kepala Desa')
                    ->rows(5)
                    ->columnSpanFull(),
                FileUpload::make('photo')
                    ->label('Foto')
                    ->image()
                    ->directory('village-officials')
                    ->columnSpanFull(),
                Toggle::make('is_active')
                    ->label('Aktif')
                    ->default(true)
                    ->required(),
            ]);
    }
}
