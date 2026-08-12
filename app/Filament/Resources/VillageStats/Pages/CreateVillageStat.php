<?php

namespace App\Filament\Resources\VillageStats\Pages;

use App\Filament\Resources\VillageStats\VillageStatResource;
use App\Models\VillageStat;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateVillageStat extends CreateRecord
{
    protected static string $resource = VillageStatResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        return VillageStat::updateOrCreate(
            [
                'category' => $data['category'],
                'year'     => $data['year'],
            ],
            $data
        );
    }
}

