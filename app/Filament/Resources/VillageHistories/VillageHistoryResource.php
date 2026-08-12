<?php

namespace App\Filament\Resources\VillageHistories;

use App\Filament\Resources\VillageHistories\Pages\ManageVillageHistories;
use App\Models\VillageHistory;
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

class VillageHistoryResource extends Resource
{
    protected static ?string $model = VillageHistory::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-clock';

    protected static string | UnitEnum | null $navigationGroup = 'Profil Desa';

    protected static ?string $navigationLabel = 'Sejarah Desa';

    protected static ?string $modelLabel = 'Sejarah Desa';

    protected static ?string $pluralModelLabel = 'Sejarah Desa';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                \Filament\Forms\Components\RichEditor::make('content')
                    ->label('Konten Sejarah')
                    ->required()
                    ->columnSpanFull(),
                \Filament\Forms\Components\Textarea::make('quote')
                    ->label('Kutipan (Opsional)')
                    ->columnSpanFull(),
                \Filament\Forms\Components\Toggle::make('is_active')
                    ->label('Aktif')
                    ->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                \Filament\Tables\Columns\TextColumn::make('content')
                    ->label('Konten')
                    ->limit(50)
                    ->html(),
                \Filament\Tables\Columns\TextColumn::make('quote')
                    ->label('Kutipan')
                    ->limit(30),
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
            'index' => ManageVillageHistories::route('/'),
        ];
    }
}
