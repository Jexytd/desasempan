<?php

namespace App\Filament\Resources\StatistikKependudukans;

use App\Filament\Resources\StatistikKependudukans\Pages\CreateStatistikKependudukan;
use App\Filament\Resources\StatistikKependudukans\Pages\EditStatistikKependudukan;
use App\Filament\Resources\StatistikKependudukans\Pages\ListStatistikKependudukans;
use App\Filament\Resources\StatistikKependudukans\Schemas\StatistikKependudukanForm;
use App\Filament\Resources\StatistikKependudukans\Tables\StatistikKependudukansTable;
use App\Models\StatistikKependudukan;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class StatistikKependudukanResource extends Resource
{
    protected static ?string $model = StatistikKependudukan::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChartBar;

    protected static string | UnitEnum | null $navigationGroup = 'Statistik Desa';

    protected static ?string $navigationLabel = 'Data Statistik';

    protected static ?string $pluralModelLabel = 'Data Statistik';

    protected static ?string $recordTitleAttribute = 'label';

    public static function form(Schema $schema): Schema
    {
        return StatistikKependudukanForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return StatistikKependudukansTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListStatistikKependudukans::route('/'),
            'create' => CreateStatistikKependudukan::route('/create'),
            'edit' => EditStatistikKependudukan::route('/{record}/edit'),
        ];
    }
}
