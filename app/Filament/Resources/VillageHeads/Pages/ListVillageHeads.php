<?php

namespace App\Filament\Resources\VillageHeads\Pages;

use App\Filament\Resources\VillageHeads\VillageHeadResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListVillageHeads extends ListRecords
{
    protected static string $resource = VillageHeadResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
