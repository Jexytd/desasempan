<?php

namespace App\Filament\Resources\Beritas\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class BeritaInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('judul'),
                TextEntry::make('slug'),
                TextEntry::make('konten')
                    ->columnSpanFull(),
                TextEntry::make('kategori'),
                ImageEntry::make('gambar')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('penulis'),
                TextEntry::make('tanggal_publikasi')
                    ->date(),
                TextEntry::make('status')
                    ->badge(),
                TextEntry::make('views_count')
                    ->numeric(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
