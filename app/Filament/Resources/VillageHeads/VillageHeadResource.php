<?php

namespace App\Filament\Resources\VillageHeads;

use App\Filament\Resources\VillageHeads\Pages\CreateVillageHead;
use App\Filament\Resources\VillageHeads\Pages\EditVillageHead;
use App\Filament\Resources\VillageHeads\Pages\ListVillageHeads;
use App\Filament\Resources\VillageHeads\Schemas\VillageHeadForm;
use App\Filament\Resources\VillageHeads\Tables\VillageHeadsTable;
use App\Models\VillageHead;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class VillageHeadResource extends Resource
{
    protected static ?string $model = VillageHead::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-users';
    
    protected static ?string $navigationLabel = 'Kepala Desa';
    
    protected static ?string $modelLabel = 'Kepala Desa';
    
    protected static ?string $pluralModelLabel = 'Kepala Desa';

    protected static string | UnitEnum | null $navigationGroup = 'Profil Desa';
    
    protected static ?int $navigationSort = 0;

    public static function form(Schema $schema): Schema
    {
        return VillageHeadForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return VillageHeadsTable::configure($table);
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
            'index' => ListVillageHeads::route('/'),
            'create' => CreateVillageHead::route('/create'),
            'edit' => EditVillageHead::route('/{record}/edit'),
        ];
    }
}
