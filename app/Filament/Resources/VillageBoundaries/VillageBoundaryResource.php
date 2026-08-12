<?php

namespace App\Filament\Resources\VillageBoundaries;

use App\Filament\Resources\VillageBoundaries\Pages\ManageVillageBoundaries;
use App\Models\VillageBoundary;
use BackedEnum;
use UnitEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class VillageBoundaryResource extends Resource
{
    protected static ?string $model = VillageBoundary::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-map';

    protected static string | UnitEnum | null $navigationGroup = 'Profil Desa';

    protected static ?string $navigationLabel = 'Batas Wilayah';

    protected static ?string $modelLabel = 'Batas Wilayah';

    protected static ?string $pluralModelLabel = 'Batas Wilayah';

    protected static ?int $navigationSort = 5;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                \Filament\Forms\Components\TextInput::make('north')
                    ->label('Sebelah Utara')
                    ->required(),
                \Filament\Forms\Components\TextInput::make('east')
                    ->label('Sebelah Timur')
                    ->required(),
                \Filament\Forms\Components\TextInput::make('south')
                    ->label('Sebelah Selatan')
                    ->required(),
                \Filament\Forms\Components\TextInput::make('west')
                    ->label('Sebelah Barat')
                    ->required(),
                \Filament\Forms\Components\Toggle::make('is_active')
                    ->label('Aktif')
                    ->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                \Filament\Tables\Columns\TextColumn::make('north')
                    ->label('Utara'),
                \Filament\Tables\Columns\TextColumn::make('east')
                    ->label('Timur'),
                \Filament\Tables\Columns\TextColumn::make('south')
                    ->label('Selatan'),
                \Filament\Tables\Columns\TextColumn::make('west')
                    ->label('Barat'),
                \Filament\Tables\Columns\ToggleColumn::make('is_active')
                    ->label('Aktif'),
                \Filament\Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageVillageBoundaries::route('/'),
        ];
    }
}
