<?php

namespace App\Filament\Resources\Beritas;

use App\Filament\Resources\Beritas\Pages\CreateBerita;
use App\Filament\Resources\Beritas\Pages\EditBerita;
use App\Filament\Resources\Beritas\Pages\ListBeritas;
use App\Filament\Resources\Beritas\Pages\ViewBerita;
use App\Filament\Resources\Beritas\Schemas\BeritaForm;
use App\Filament\Resources\Beritas\Schemas\BeritaInfolist;
use App\Filament\Resources\Beritas\Tables\BeritasTable;
use Filament\Facades\Filament;
use Filament\Navigation\NavigationGroup;
use App\Models\Berita;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use UnitEnum;



class BeritaResource extends Resource
{
    protected static ?string $model = Berita::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-newspaper';   

    protected static string | UnitEnum | null $navigationGroup = 'Publikasi';  
    
    protected static ?string $navigationLabel = 'Berita Desa';
    
    protected static ?string $modelLabel = 'Berita';
    
    protected static ?string $pluralModelLabel = 'Berita';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'judul';
    

    public static function form(Schema $schema): Schema
    {
        return BeritaForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return BeritaInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BeritasTable::configure($table);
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
            'index' => ListBeritas::route('/'),
            'create' => CreateBerita::route('/create'),
            'view' => ViewBerita::route('/{record}'),
            'edit' => EditBerita::route('/{record}/edit'),
        ];
    }
}
