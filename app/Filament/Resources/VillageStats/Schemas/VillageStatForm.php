<?php

namespace App\Filament\Resources\VillageStats\Schemas;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Placeholder;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;

class VillageStatForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Kategori Statistik')
                    ->schema([
                        Select::make('category')
                            ->label('Kategori Data')
                            ->options(function () {
                                return \App\Models\KategoriStatistik::orderBy('order')->pluck('nama', 'slug')->toArray();
                            })
                            ->required()
                            ->live()
                            ->disabledOn('edit'),
                        TextInput::make('year')
                            ->label('Tahun Data')
                            ->numeric()
                            ->required()
                            ->default(date('Y'))
                            ->placeholder('Contoh: 2024'),
                    ]),

                Section::make('Data Input')
                    ->description('Silakan isi data statistik di bawah ini (1 baris per input)')
                    ->schema([
                        Grid::make(1)
                            ->visible(fn (Get $get) => in_array($get('category'), ['informasi_umum']))
                            ->schema([
                                TextInput::make('data.description')
                                    ->label('Keterangan')
                                    ->placeholder('Contoh: Data Awal Tahun'),
                                FileUpload::make('file_path')
                                    ->label('Upload File Excel / CSV Statistik')
                                    ->acceptedFileTypes(['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/vnd.ms-excel', 'text/csv'])
                                    ->disk('public')
                                    ->directory('village-stats-excel')
                                    ->visibility('public')
                                    ->deletable(true)
                                    ->downloadable()
                                    ->openable(),
                            ]),

                        Grid::make(1)
                            ->visible(fn (Get $get) => $get('category') === 'wilayah')
                            ->schema([
                                \Filament\Forms\Components\Repeater::make('data.wilayah_items')
                                    ->label('Daftar Wilayah (Dusun / RT)')
                                    ->schema([
                                        TextInput::make('dusun_name')
                                            ->label('Nama Dusun')
                                            ->placeholder('Contoh: Dusun Sinar Raya')
                                            ->required(),
                                        TextInput::make('rt_list')
                                            ->label('Daftar RT')
                                            ->placeholder('Contoh: 001, 002'),
                                        TextInput::make('rw_list')
                                            ->label('Daftar RW')
                                            ->placeholder('Contoh: 001'),
                                    ])
                                    ->columns(3)
                                    ->defaultItems(1)
                                    ->reorderable(true)
                                    ->collapsible()
                                    ->itemLabel(fn (array $state): ?string => $state['dusun_name'] ?? 'Dusun Baru'),
                                FileUpload::make('file_path')
                                    ->label('Upload File Excel / CSV Statistik')
                                    ->acceptedFileTypes(['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/vnd.ms-excel', 'text/csv'])
                                    ->disk('public')
                                    ->directory('village-stats-excel')
                                    ->visibility('public')
                                    ->deletable(true)
                                    ->downloadable()
                                    ->openable(),
                            ]),

                        Grid::make(1)
                            ->visible(fn (Get $get) => $get('category') === 'penduduk')
                            ->schema([
                                TextInput::make('data.population_total')
                                    ->label('Total Penduduk')
                                    ->numeric()
                                    ->placeholder('Otomatis (L + P)')
                                    ->hint('Auto-sum dari Laki-laki + Perempuan')
                                    ->disabled()
                                    ->dehydrated(),
                                TextInput::make('data.households_total')->label('Total KK')->numeric(),
                                TextInput::make('data.male_total')
                                    ->label('Laki-laki')
                                    ->numeric()
                                    ->minValue(0)
                                    ->live(debounce: 500)
                                    ->afterStateUpdated(function (Get $get, Set $set) {
                                        $male   = (int) ($get('data.male_total') ?? 0);
                                        $female = (int) ($get('data.female_total') ?? 0);
                                        $set('data.population_total', ($male + $female) ?: null);
                                    }),
                                TextInput::make('data.female_total')
                                    ->label('Perempuan')
                                    ->numeric()
                                    ->minValue(0)
                                    ->live(debounce: 500)
                                    ->afterStateUpdated(function (Get $get, Set $set) {
                                        $male   = (int) ($get('data.male_total') ?? 0);
                                        $female = (int) ($get('data.female_total') ?? 0);
                                        $set('data.population_total', ($male + $female) ?: null);
                                    }),
                                FileUpload::make('file_path')
                                    ->label('Upload File Excel / CSV Statistik')
                                    ->acceptedFileTypes(['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/vnd.ms-excel', 'text/csv'])
                                    ->disk('public')
                                    ->directory('village-stats-excel')
                                    ->visibility('public')
                                    ->deletable(true)
                                    ->downloadable()
                                    ->openable(),
                            ]),

                        Grid::make(1)
                            ->visible(fn (Get $get) => $get('category') === 'usia')
                            ->schema([
                                TextInput::make('data.age_0_14')->label('0-14 Tahun')->numeric(),
                                TextInput::make('data.age_15_64')->label('15-64 Tahun')->numeric(),
                                TextInput::make('data.age_65_plus')->label('65+ Tahun')->numeric(),
                                FileUpload::make('file_path')
                                    ->label('Upload File Excel / CSV Statistik')
                                    ->acceptedFileTypes(['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/vnd.ms-excel', 'text/csv'])
                                    ->disk('public')
                                    ->directory('village-stats-excel')
                                    ->visibility('public')
                                    ->deletable(true)
                                    ->downloadable()
                                    ->openable(),
                            ]),

                        Grid::make(1)
                            ->visible(fn (Get $get) => $get('category') === 'pendidikan')
                            ->schema([
                                TextInput::make('data.edu_sd')->label('SD')->numeric(),
                                TextInput::make('data.edu_smp')->label('SMP')->numeric(),
                                TextInput::make('data.edu_sma')->label('SMA')->numeric(),
                                TextInput::make('data.edu_d3')->label('D3')->numeric(),
                                TextInput::make('data.edu_s1')->label('S1')->numeric(),
                                TextInput::make('data.edu_s2_s3')->label('S2/S3')->numeric(),
                                FileUpload::make('file_path')
                                    ->label('Upload File Excel / CSV Statistik')
                                    ->acceptedFileTypes(['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/vnd.ms-excel', 'text/csv'])
                                    ->disk('public')
                                    ->directory('village-stats-excel')
                                    ->visibility('public')
                                    ->deletable(true)
                                    ->downloadable()
                                    ->openable(),
                            ]),

                        Grid::make(1)
                            ->visible(fn (Get $get) => $get('category') === 'pekerjaan')
                            ->schema([
                                TextInput::make('data.occ_petani')->label('Petani')->numeric()->minValue(0),
                                TextInput::make('data.occ_wiraswasta')->label('Wiraswasta')->numeric()->minValue(0),
                                TextInput::make('data.occ_pns')->label('PNS')->numeric()->minValue(0),
                                TextInput::make('data.occ_buruh')->label('Buruh')->numeric()->minValue(0),
                                TextInput::make('data.occ_lainnya')->label('Lainnya')->numeric()->minValue(0),
                                FileUpload::make('file_path')
                                    ->label('Upload File Excel / CSV Statistik')
                                    ->acceptedFileTypes(['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/vnd.ms-excel', 'text/csv'])
                                    ->disk('public')
                                    ->directory('village-stats-excel')
                                    ->visibility('public')
                                    ->deletable(true)
                                    ->downloadable()
                                    ->openable(),
                            ]),

                        Grid::make(1)
                            ->visible(fn (Get $get) => $get('category') === 'agama')
                            ->schema([
                                TextInput::make('data.religion_islam')->label('Islam'),
                                TextInput::make('data.religion_kristen')->label('Kristen'),
                                TextInput::make('data.religion_katolik')->label('Katolik'),
                                TextInput::make('data.religion_hindu')->label('Hindu'),
                                TextInput::make('data.religion_buddha')->label('Buddha'),
                                FileUpload::make('file_path')
                                    ->label('Upload File Excel / CSV Statistik')
                                    ->acceptedFileTypes(['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/vnd.ms-excel', 'text/csv'])
                                    ->disk('public')
                                    ->directory('village-stats-excel')
                                    ->visibility('public')
                                    ->deletable(true)
                                    ->downloadable()
                                    ->openable(),
                            ]),
                            
                        // DEFAULT FALLBACK FOR ANY CATEGORY THAT DOESN'T HAVE A SPECIFIC FORM
                        Grid::make(1)
                            ->visible(fn (Get $get) => !in_array($get('category'), ['informasi_umum', 'wilayah', 'penduduk', 'usia', 'pendidikan', 'pekerjaan', 'agama', null]))
                            ->schema([
                                FileUpload::make('file_path')
                                    ->label('Upload File Excel / CSV Statistik')
                                    ->acceptedFileTypes(['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/vnd.ms-excel', 'text/csv'])
                                    ->directory('village-stats-excel')
                                    ->deletable(true)
                                    ->downloadable()
                                    ->openable(),
                            ]),
                    ]),
            ]);
    }
}
