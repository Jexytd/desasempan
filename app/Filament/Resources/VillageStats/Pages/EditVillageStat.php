<?php

namespace App\Filament\Resources\VillageStats\Pages;

use App\Filament\Resources\VillageStats\VillageStatResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditVillageStat extends EditRecord
{
    protected static string $resource = VillageStatResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
