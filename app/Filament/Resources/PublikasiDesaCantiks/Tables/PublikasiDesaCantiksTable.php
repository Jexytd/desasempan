<?php

namespace App\Filament\Resources\PublikasiDesaCantiks\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class PublikasiDesaCantiksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('cover')
                    ->label('Cover')
                    ->circular(false)
                    ->square(),

                TextColumn::make('judul')
                    ->label('Judul Publikasi')
                    ->searchable()
                    ->sortable()
                    ->wrap(),

                TextColumn::make('jadwal_rilis')
                    ->label('Jadwal Rilis')
                    ->date('d M Y')
                    ->sortable(),

                TextColumn::make('status_rilis')
                    ->label('Status Rilis')
                    ->badge()
                    ->colors([
                        'success' => 'Sudah Rilis',
                        'warning' => 'Belum Rilis',
                        'gray' => 'Draft',
                    ]),

                TextColumn::make('file_publikasi')
                    ->label('File Publikasi')
                    ->formatStateUsing(fn ($state) => $state ? '📄 File Ada' : '❌ Tidak Ada')
                    ->badge()
                    ->color(fn ($state) => $state ? 'success' : 'danger'),

                ToggleColumn::make('is_active')
                    ->label('Aktif'),

                TextColumn::make('download_count')
                    ->label('Unduhan')
                    ->numeric()
                    ->sortable(),

                TextColumn::make('created_at')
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
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
