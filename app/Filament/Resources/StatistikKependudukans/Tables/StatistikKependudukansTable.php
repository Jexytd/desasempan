<?php

namespace App\Filament\Resources\StatistikKependudukans\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class StatistikKependudukansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('tahun')
                    ->label('Tahun')
                    ->sortable(),

                TextColumn::make('kategori')
                    ->label('Kategori')
                    ->badge()
                    ->formatStateUsing(fn ($state) => match($state) {
                        'penduduk' => 'Penduduk',
                        'wilayah' => 'Wilayah',
                        'usia' => 'Usia',
                        'pendidikan' => 'Pendidikan',
                        'pekerjaan' => 'Pekerjaan',
                        'agama' => 'Agama',
                        'kewarganegaraan' => 'Kewarganegaraan',
                        'cacat' => 'Cacat Mental & Fisik',
                        'tenaga_kerja' => 'Tenaga Kerja',
                        'lembaga_ekonomi' => 'Ekonomi',
                        default => $state,
                    })
                    ->colors([
                        'primary' => 'penduduk',
                        'success' => 'pendidikan',
                        'info' => 'pekerjaan',
                        'warning' => 'wilayah',
                        'danger' => 'lembaga_ekonomi',
                        'gray' => 'usia',
                    ])
                    ->sortable(),

                TextColumn::make('label')
                    ->label('Nama Item / Label')
                    ->formatStateUsing(fn ($record, $state) => match($record->kategori) {
                        'wilayah' => "🏘️ {$state}",
                        'pendidikan' => "🎓 {$state}",
                        'pekerjaan' => "💼 {$state}",
                        'agama' => "🕌 {$state}",
                        'usia' => "👶 {$state}",
                        'kewarganegaraan' => "🌍 {$state}",
                        'cacat' => "♿ {$state}",
                        'tenaga_kerja' => "👷 {$state}",
                        'lembaga_ekonomi' => "🏢 {$state}",
                        default => $state,
                    })
                    ->searchable()
                    ->sortable(),

                TextColumn::make('jumlah_laki')
                    ->label('Laki-laki')
                    ->numeric()
                    ->sortable()
                    ->toggleable()
                    ->placeholder('-'),

                TextColumn::make('jumlah_perempuan')
                    ->label('Perempuan')
                    ->numeric()
                    ->sortable()
                    ->toggleable()
                    ->placeholder('-'),

                TextColumn::make('jumlah_total')
                    ->label('Jumlah')
                    ->formatStateUsing(function ($record, $state) {
                        $suffix = match($record->kategori) {
                            'lembaga_ekonomi' => ' unit',
                            'wilayah' => ' RT',
                            default => ' orang',
                        };
                        return number_format($state) . $suffix;
                    })
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('tahun')
                    ->options([
                        2026 => '2026',
                        2025 => '2025',
                        2024 => '2024',
                    ]),
                SelectFilter::make('kategori')
                    ->options([
                        'penduduk' => 'Penduduk',
                        'wilayah' => 'Wilayah',
                        'usia' => 'Kelompok Usia',
                        'pendidikan' => 'Tingkat Pendidikan',
                        'pekerjaan' => 'Pekerjaan',
                        'agama' => 'Agama',
                        'kewarganegaraan' => 'Kewarganegaraan',
                        'lembaga_ekonomi' => 'Lembaga Ekonomi',
                    ]),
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
