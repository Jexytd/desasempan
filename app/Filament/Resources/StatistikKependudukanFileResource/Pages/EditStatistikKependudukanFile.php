<?php

namespace App\Filament\Resources\StatistikKependudukanFileResource\Pages;

use App\Filament\Resources\StatistikKependudukanFileResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditStatistikKependudukanFile extends EditRecord
{
    protected static string $resource = StatistikKependudukanFileResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
