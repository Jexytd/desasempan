<?php

namespace App\Filament\Resources\VillageStats;

use App\Filament\Resources\VillageStats\Pages\CreateVillageStat;
use App\Filament\Resources\VillageStats\Pages\EditVillageStat;
use App\Filament\Resources\VillageStats\Pages\ListVillageStats;
use App\Filament\Resources\VillageStats\Schemas\VillageStatForm;
use App\Filament\Resources\VillageStats\Tables\VillageStatsTable;
use App\Models\VillageStat;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class VillageStatResource extends Resource
{
    protected static ?string $model = VillageStat::class;

    protected static string | UnitEnum | null $navigationGroup = 'Statistik Desa';
    protected static ?string $navigationLabel = 'Data Statistik';
    protected static ?string $modelLabel = 'Data Statistik';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-chart-bar';

    protected static ?string $recordTitleAttribute = 'year';

    public static function form(Schema $schema): Schema
    {
        return VillageStatForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return VillageStatsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListVillageStats::route('/'),
            'create' => CreateVillageStat::route('/create'),
            'edit' => EditVillageStat::route('/{record}/edit'),
        ];
    }
}
