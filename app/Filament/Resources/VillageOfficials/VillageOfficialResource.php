<?php

namespace App\Filament\Resources\VillageOfficials;

use App\Filament\Resources\VillageOfficials\Pages\CreateVillageOfficial;
use App\Filament\Resources\VillageOfficials\Pages\EditVillageOfficial;
use App\Filament\Resources\VillageOfficials\Pages\ListVillageOfficials;
use App\Filament\Resources\VillageOfficials\Schemas\VillageOfficialForm;
use App\Filament\Resources\VillageOfficials\Tables\VillageOfficialsTable;
use App\Models\VillageOfficial;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class VillageOfficialResource extends Resource
{
    protected static ?string $model = VillageOfficial::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-users';

    protected static string | UnitEnum | null $navigationGroup = 'Profil Desa';

    protected static ?string $navigationLabel = 'Perangkat Desa';

    protected static ?string $modelLabel = 'Perangkat Desa';

    protected static ?string $pluralModelLabel = 'Perangkat Desa';

    protected static ?int $navigationSort = 6;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                \Filament\Forms\Components\TextInput::make('name')
                    ->label('Nama Lengkap')
                    ->required(),
                \Filament\Forms\Components\TextInput::make('position')
                    ->label('Jabatan')
                    ->required(),
                \Filament\Forms\Components\Select::make('position_type')
                    ->label('Tipe Jabatan')
                    ->options([
                        'head' => 'Kepala Desa',
                        'secretary' => 'Sekretaris Desa',
                        'staff' => 'Perangkat Desa',
                    ])
                    ->required(),
                \Filament\Forms\Components\Textarea::make('description')
                    ->label('Deskripsi')
                    ->columnSpanFull(),
                \Filament\Forms\Components\FileUpload::make('photo')
                    ->label('Foto')
                    ->image()
                    ->directory('village-officials')
                    ->columnSpanFull(),
                \Filament\Forms\Components\TextInput::make('order')
                    ->label('Urutan')
                    ->numeric()
                    ->default(0),
                \Filament\Forms\Components\Toggle::make('is_active')
                    ->label('Aktif')
                    ->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                \Filament\Tables\Columns\ImageColumn::make('photo')
                    ->label('Foto')
                    ->circular(),
                \Filament\Tables\Columns\TextColumn::make('name')
                    ->label('Nama')
                    ->searchable(),
                \Filament\Tables\Columns\TextColumn::make('position')
                    ->label('Jabatan')
                    ->searchable(),
                \Filament\Tables\Columns\TextColumn::make('position_type')
                    ->label('Tipe')
                    ->badge()
                    ->colors([
                        'primary' => 'head',
                        'success' => 'secretary',
                        'gray' => 'staff',
                    ]),
                \Filament\Tables\Columns\TextColumn::make('order')
                    ->label('Urutan')
                    ->sortable(),
                \Filament\Tables\Columns\ToggleColumn::make('is_active')
                    ->label('Aktif'),
                \Filament\Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                \Filament\Tables\Filters\SelectFilter::make('position_type')
                    ->options([
                        'head' => 'Kepala Desa',
                        'secretary' => 'Sekretaris Desa',
                        'staff' => 'Perangkat Desa',
                    ]),
            ])
            ->actions([
                \Filament\Actions\EditAction::make(),
                \Filament\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                \Filament\Actions\BulkActionGroup::make([
                    \Filament\Actions\DeleteBulkAction::make(),
                ]),
            ]);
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
            'index' => ListVillageOfficials::route('/'),
            'create' => CreateVillageOfficial::route('/create'),
            'edit' => EditVillageOfficial::route('/{record}/edit'),
        ];
    }
}
