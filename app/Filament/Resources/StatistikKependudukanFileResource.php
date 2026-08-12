<?php

namespace App\Filament\Resources;

use App\Filament\Resources\StatistikKependudukanFileResource\Pages;
use App\Models\StatistikKependudukanFile;
use App\Models\KategoriStatistik;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use UnitEnum;
use BackedEnum;

class StatistikKependudukanFileResource extends Resource
{
    protected static ?string $model = StatistikKependudukanFile::class;

    protected static bool $shouldRegisterNavigation = false;
    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-document-arrow-up';
    protected static string | UnitEnum | null $navigationGroup = 'Halaman Data & Statistik';
    protected static ?string $navigationLabel = 'File Excel Statistik';
    protected static ?string $modelLabel = 'File Excel Statistik';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('tahun')
                    ->label('Tahun')
                    ->options([
                        2026 => '2026',
                        2025 => '2025',
                        2024 => '2024',
                        2023 => '2023',
                    ])
                    ->default(2026)
                    ->required(),
                Select::make('kategori_slug')
                    ->label('Kategori')
                    ->options(function () {
                        return KategoriStatistik::orderBy('order')->pluck('nama', 'slug')->toArray();
                    })
                    ->required(),
                FileUpload::make('file_path')
                    ->label('Upload File Excel')
                    ->acceptedFileTypes(['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/vnd.ms-excel', 'text/csv'])
                    ->directory('statistik-excel')
                    ->required()
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('tahun')
                    ->label('Tahun')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('kategori_slug')
                    ->label('Kategori')
                    ->formatStateUsing(function ($state) {
                        return KategoriStatistik::where('slug', $state)->value('nama') ?? $state;
                    })
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Diupload Pada')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListStatistikKependudukanFiles::route('/'),
            'create' => Pages\CreateStatistikKependudukanFile::route('/create'),
            'edit' => Pages\EditStatistikKependudukanFile::route('/{record}/edit'),
        ];
    }
}
