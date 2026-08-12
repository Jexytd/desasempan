<?php

namespace App\Filament\Resources\PublikasiDesaCantiks\Pages;

use App\Filament\Resources\PublikasiDesaCantiks\PublikasiDesaCantikResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPublikasiDesaCantiks extends ListRecords
{
    protected static string $resource = PublikasiDesaCantikResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
