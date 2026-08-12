<?php

namespace App\Filament\Resources\PublikasiDesaCantiks\Pages;

use App\Filament\Resources\PublikasiDesaCantiks\PublikasiDesaCantikResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPublikasiDesaCantik extends EditRecord
{
    protected static string $resource = PublikasiDesaCantikResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
