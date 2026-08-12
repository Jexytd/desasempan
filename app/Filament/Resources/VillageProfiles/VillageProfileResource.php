<?php

namespace App\Filament\Resources\VillageProfiles;

use App\Filament\Resources\VillageProfiles\Pages\ManageVillageProfiles;
use App\Models\VillageProfile;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class VillageProfileResource extends Resource
{
    protected static ?string $model = VillageProfile::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-building-office-2';

    protected static string | UnitEnum | null $navigationGroup = 'Profil Desa';

    protected static ?string $navigationLabel = 'Data Desa';

    protected static ?string $modelLabel = 'Data Desa';

    protected static ?string $pluralModelLabel = 'Data Desa';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('village_name')
                    ->required(),
                TextInput::make('district')
                    ->required(),
                TextInput::make('regency')
                    ->required(),
                TextInput::make('province')
                    ->required(),
                TextInput::make('postal_code')
                    ->required(),
                TextInput::make('area_size')
                    ->required(),
                TextInput::make('num_hamlets')
                    ->required()
                    ->numeric(),
                TextInput::make('num_rw')
                    ->required()
                    ->numeric(),
                TextInput::make('num_rt')
                    ->required()
                    ->numeric(),
                TextInput::make('altitude')
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('village_name')
                    ->searchable(),
                TextColumn::make('district')
                    ->searchable(),
                TextColumn::make('regency')
                    ->searchable(),
                TextColumn::make('province')
                    ->searchable(),
                TextColumn::make('postal_code')
                    ->searchable(),
                TextColumn::make('area_size')
                    ->searchable(),
                TextColumn::make('num_hamlets')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('num_rw')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('num_rt')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('altitude')
                    ->searchable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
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
            'index' => ManageVillageProfiles::route('/'),
        ];
    }
}
