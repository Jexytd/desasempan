<?php

namespace App\Filament\Resources\PublikasiDesaCantiks;

use App\Filament\Resources\PublikasiDesaCantiks\Pages\CreatePublikasiDesaCantik;
use App\Filament\Resources\PublikasiDesaCantiks\Pages\EditPublikasiDesaCantik;
use App\Filament\Resources\PublikasiDesaCantiks\Pages\ListPublikasiDesaCantiks;
use App\Filament\Resources\PublikasiDesaCantiks\Schemas\PublikasiDesaCantikForm;
use App\Filament\Resources\PublikasiDesaCantiks\Tables\PublikasiDesaCantiksTable;
use App\Models\PublikasiDesaCantik;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class PublikasiDesaCantikResource extends Resource
{
    protected static ?string $model = PublikasiDesaCantik::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBookOpen;

    protected static string | UnitEnum | null $navigationGroup = 'Halaman Data & Statistik';

    protected static ?string $navigationLabel = 'Publikasi Desa Cantik';

    protected static ?string $pluralModelLabel = 'Publikasi Desa Cantik';

    protected static ?string $recordTitleAttribute = 'judul';

    public static function form(Schema $schema): Schema
    {
        return PublikasiDesaCantikForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PublikasiDesaCantiksTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPublikasiDesaCantiks::route('/'),
            'create' => CreatePublikasiDesaCantik::route('/create'),
            'edit' => EditPublikasiDesaCantik::route('/{record}/edit'),
        ];
    }
}
