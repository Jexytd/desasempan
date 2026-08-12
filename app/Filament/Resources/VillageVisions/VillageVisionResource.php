<?php

namespace App\Filament\Resources\VillageVisions;

use App\Filament\Resources\VillageVisions\Pages\ManageVillageVisions;
use App\Models\VillageVision;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class VillageVisionResource extends Resource
{
    protected static ?string $model = VillageVision::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-eye';

    protected static string | UnitEnum | null $navigationGroup = 'Profil Desa';

    protected static ?string $navigationLabel = 'Visi & Misi';

    protected static ?string $modelLabel = 'Visi & Misi';

    protected static ?string $pluralModelLabel = 'Visi & Misi';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                \Filament\Schemas\Components\Section::make('Visi Desa')
                    ->schema([
                        \Filament\Forms\Components\Textarea::make('vision')
                            ->label('Visi')
                            ->required()
                            ->columnSpanFull(),
                        \Filament\Forms\Components\Toggle::make('is_active')
                            ->label('Aktif')
                            ->default(true),
                    ]),

                \Filament\Schemas\Components\Section::make('Misi Desa')
                    ->schema([
                        \Filament\Forms\Components\Repeater::make('missions')
                            ->relationship()
                            ->schema([
                                \Filament\Forms\Components\Textarea::make('mission')
                                    ->label('Misi')
                                    ->required()
                                    ->columnSpanFull(),
                                \Filament\Forms\Components\TextInput::make('order')
                                    ->label('Urutan')
                                    ->numeric()
                                    ->default(0),
                                \Filament\Forms\Components\Toggle::make('is_active')
                                    ->label('Aktif')
                                    ->default(true),
                            ])
                            ->orderColumn('order')
                            ->defaultItems(1)
                            ->addActionLabel('Tambah Misi'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                \Filament\Tables\Columns\TextColumn::make('vision')
                    ->label('Visi')
                    ->limit(50),
                \Filament\Tables\Columns\TextColumn::make('missions_count')
                    ->counts('missions')
                    ->label('Jumlah Misi'),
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
            'index' => ManageVillageVisions::route('/'),
        ];
    }
}
