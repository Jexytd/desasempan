<?php

namespace App\Filament\Resources\StatistikKependudukans\Pages;

use App\Filament\Resources\StatistikKependudukans\StatistikKependudukanResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditStatistikKependudukan extends EditRecord
{
    protected static string $resource = StatistikKependudukanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (empty($data['jumlah_total']) || $data['jumlah_total'] == 0) {
            $data['jumlah_total'] = ($data['jumlah_laki'] ?? 0) + ($data['jumlah_perempuan'] ?? 0);
        }
        return $data;
    }
}
