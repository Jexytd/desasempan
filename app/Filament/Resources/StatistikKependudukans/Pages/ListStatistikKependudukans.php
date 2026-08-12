<?php

namespace App\Filament\Resources\StatistikKependudukans\Pages;

use App\Filament\Resources\StatistikKependudukans\StatistikKependudukanResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListStatistikKependudukans extends ListRecords
{
    protected static string $resource = StatistikKependudukanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            \Filament\Actions\Action::make('kelolaDokumen')
                ->label('Kelola Dokumen Publik')
                ->icon('heroicon-o-document-arrow-up')
                ->color('success')
                ->url(fn (): string => \App\Filament\Resources\StatistikKependudukanFileResource::getUrl('index')),
            CreateAction::make(),
        ];
    }
}
