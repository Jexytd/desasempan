<?php

namespace App\Filament\Resources\StatistikKependudukanFileResource\Pages;

use App\Filament\Resources\StatistikKependudukanFileResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListStatistikKependudukanFiles extends ListRecords
{
    protected static string $resource = StatistikKependudukanFileResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
