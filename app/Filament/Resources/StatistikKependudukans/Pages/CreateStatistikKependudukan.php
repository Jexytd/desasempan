<?php

namespace App\Filament\Resources\StatistikKependudukans\Pages;

use App\Filament\Resources\StatistikKependudukans\StatistikKependudukanResource;
use Filament\Resources\Pages\CreateRecord;

class CreateStatistikKependudukan extends CreateRecord
{
    protected static string $resource = StatistikKependudukanResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (empty($data['jumlah_total']) || $data['jumlah_total'] == 0) {
            $data['jumlah_total'] = ($data['jumlah_laki'] ?? 0) + ($data['jumlah_perempuan'] ?? 0);
        }
        return $data;
    }
}
