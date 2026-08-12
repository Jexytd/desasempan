<?php

namespace App\Filament\Resources\VillageStats\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class VillageStatsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('category')
                    ->label('Kategori Data')
                    ->formatStateUsing(function (string $state): string {
                        $kategori = \App\Models\KategoriStatistik::where('slug', $state)->first();
                        return $kategori ? $kategori->nama : ucfirst(str_replace('_', ' ', $state));
                    })
                    ->sortable()
                    ->searchable(),
                TextColumn::make('year')
                    ->label('Tahun')
                    ->sortable()
                    ->searchable(),
                \Filament\Tables\Columns\IconColumn::make('file_path')
                    ->label('File Excel')
                    ->boolean()
                    ->getStateUsing(fn ($record) => !empty($record->file_path)),
                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                \Filament\Tables\Filters\SelectFilter::make('year')
                    ->label('Tahun')
                    ->options(function () {
                        return \App\Models\VillageStat::distinct()->orderBy('year', 'desc')->pluck('year', 'year')->toArray();
                    }),
            ])
            ->recordActions([
                EditAction::make(),
                \Filament\Actions\Action::make('download')
                    ->label('Download Excel')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('success')
                    ->visible(fn ($record) => !empty($record->file_path))
                    ->url(fn ($record) => \Illuminate\Support\Facades\Storage::url($record->file_path), true),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
