<?php

namespace App\Filament\Resources\VillageHeads\Pages;

use App\Filament\Resources\VillageHeads\VillageHeadResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditVillageHead extends EditRecord
{
    protected static string $resource = VillageHeadResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
