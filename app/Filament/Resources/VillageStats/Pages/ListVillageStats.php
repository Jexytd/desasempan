<?php

namespace App\Filament\Resources\VillageStats\Pages;

use App\Filament\Resources\VillageStats\VillageStatResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListVillageStats extends ListRecords
{
    protected static string $resource = VillageStatResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
