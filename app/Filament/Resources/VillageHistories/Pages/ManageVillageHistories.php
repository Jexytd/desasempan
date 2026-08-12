<?php

namespace App\Filament\Resources\VillageHistories\Pages;

use App\Filament\Resources\VillageHistories\VillageHistoryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageVillageHistories extends ManageRecords
{
    protected static string $resource = VillageHistoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
