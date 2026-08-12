<?php

namespace App\Filament\Resources\Infographics;

use App\Filament\Resources\Infographics\Pages\CreateInfographic;
use App\Filament\Resources\Infographics\Pages\EditInfographic;
use App\Filament\Resources\Infographics\Pages\ListInfographics;
use App\Models\Infographic;
use BackedEnum;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class InfographicResource extends Resource
{
    protected static ?string $model = Infographic::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-chart-bar';

    protected static string | UnitEnum | null $navigationGroup = 'Statistik Desa';

    protected static ?string $navigationLabel = 'Infografis';

    protected static ?string $modelLabel = 'Infografis';

    protected static ?string $pluralModelLabel = 'Infografis';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Hero Section')
                    ->description('Pengaturan tampilan bagian atas halaman')
                    ->collapsible()
                    ->schema([
                        TextInput::make('hero_title')
                            ->label('Judul Utama')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('hero_subtitle')
                            ->label('Sub Judul')
                            ->required()
                            ->maxLength(255),
                        FileUpload::make('hero_image_url')
                            ->label('Gambar Background')
                            ->image()
                            ->directory('infographics')
                            ->columnSpanFull(),
                    ]),

                Section::make('Statistik Utama')
                    ->description('Data kependudukan dan wilayah dasar')
                    ->collapsible()
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextInput::make('population_total')
                                    ->label('Total Penduduk')
                                    ->numeric()
                                    ->required(),
                                TextInput::make('male_total')
                                    ->label('Laki-laki')
                                    ->numeric()
                                    ->required(),
                                TextInput::make('female_total')
                                    ->label('Perempuan')
                                    ->numeric()
                                    ->required(),
                            ]),
                        Grid::make(3)
                            ->schema([
                                TextInput::make('households_total')
                                    ->label('Total KK')
                                    ->numeric()
                                    ->required(),
                                TextInput::make('avg_people_per_household')
                                    ->label('Rata-rata Jiwa/KK')
                                    ->numeric()
                                    ->step(0.1)
                                    ->required(),
                            ]),
                        Grid::make(3)
                            ->schema([
                                TextInput::make('area_total')
                                    ->label('Luas Wilayah (Ha)')
                                    ->numeric()
                                    ->required(),
                                TextInput::make('area_sawah')
                                    ->label('Luas Sawah (Ha)')
                                    ->numeric()
                                    ->required(),
                                TextInput::make('area_lainnya')
                                    ->label('Luas Lainnya (Ha)')
                                    ->numeric()
                                    ->required(),
                            ]),
                        Grid::make(3)
                            ->schema([
                                TextInput::make('dusun_total')
                                    ->label('Jumlah Dusun')
                                    ->numeric()
                                    ->required(),
                                TextInput::make('rw_total')
                                    ->label('Jumlah RW')
                                    ->numeric()
                                    ->required(),
                                TextInput::make('rt_total')
                                    ->label('Jumlah RT')
                                    ->numeric()
                                    ->required(),
                            ]),
                    ]),

                Section::make('Kelompok Usia')
                    ->collapsible()
                    ->schema([
                        Grid::make(4)
                            ->schema([
                                TextInput::make('age_under_7')
                                    ->label('Usia < 7 Tahun')
                                    ->numeric(),
                                TextInput::make('age_7_18')
                                    ->label('Usia 7-18 Tahun')
                                    ->numeric(),
                                TextInput::make('age_19_55')
                                    ->label('Usia 19-55 Tahun')
                                    ->numeric(),
                                TextInput::make('age_56_plus')
                                    ->label('Usia ≥56 Tahun')
                                    ->numeric(),
                            ]),
                    ]),

                Section::make('Pendidikan')
                    ->collapsible()
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextInput::make('edu_sd')
                                    ->label('SD/Sederajat')
                                    ->numeric(),
                                TextInput::make('edu_smp')
                                    ->label('SMP/Sederajat')
                                    ->numeric(),
                                TextInput::make('edu_sma')
                                    ->label('SMA/Sederajat')
                                    ->numeric(),
                                TextInput::make('edu_d3')
                                    ->label('D3')
                                    ->numeric(),
                                TextInput::make('edu_s1')
                                    ->label('S1')
                                    ->numeric(),
                                TextInput::make('edu_s2_s3')
                                    ->label('S2/S3')
                                    ->numeric(),
                            ]),
                    ]),

                Section::make('Pekerjaan')
                    ->collapsible()
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextInput::make('occ_petani')
                                    ->label('Petani')
                                    ->numeric(),
                                TextInput::make('occ_wiraswasta')
                                    ->label('Wiraswasta')
                                    ->numeric(),
                                TextInput::make('occ_pns')
                                    ->label('PNS/TNI/Polri')
                                    ->numeric(),
                                TextInput::make('occ_buruh')
                                    ->label('Buruh')
                                    ->numeric(),
                                TextInput::make('occ_lainnya')
                                    ->label('Lainnya')
                                    ->numeric(),
                            ]),
                    ]),

                Section::make('Agama')
                    ->collapsible()
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextInput::make('religion_islam')
                                    ->label('Islam')
                                    ->numeric(),
                                TextInput::make('religion_kristen')
                                    ->label('Kristen')
                                    ->numeric(),
                                TextInput::make('religion_katolik')
                                    ->label('Katolik')
                                    ->numeric(),
                                TextInput::make('religion_hindu')
                                    ->label('Hindu')
                                    ->numeric(),
                                TextInput::make('religion_buddha')
                                    ->label('Buddha')
                                    ->numeric(),
                            ]),
                    ]),

                Section::make('Status Perkawinan')
                    ->collapsible()
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('status_belum_kawin')
                                    ->label('Belum Kawin')
                                    ->numeric(),
                                TextInput::make('status_kawin')
                                    ->label('Kawin')
                                    ->numeric(),
                                TextInput::make('status_cerai_hidup')
                                    ->label('Cerai Hidup')
                                    ->numeric(),
                                TextInput::make('status_cerai_mati')
                                    ->label('Cerai Mati')
                                    ->numeric(),
                            ]),
                    ]),

                Section::make('Golongan Darah')
                    ->collapsible()
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextInput::make('blood_a')
                                    ->label('Golongan A')
                                    ->numeric(),
                                TextInput::make('blood_b')
                                    ->label('Golongan B')
                                    ->numeric(),
                                TextInput::make('blood_ab')
                                    ->label('Golongan AB')
                                    ->numeric(),
                                TextInput::make('blood_o')
                                    ->label('Golongan O')
                                    ->numeric(),
                                TextInput::make('blood_unknown')
                                    ->label('Tidak Tahu')
                                    ->numeric(),
                            ]),
                    ]),

                Section::make('Fasilitas Desa')
                    ->collapsible()
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextInput::make('fac_school')
                                    ->label('Sekolah')
                                    ->numeric(),
                                TextInput::make('fac_puskesmas')
                                    ->label('Puskesmas/Pustu')
                                    ->numeric(),
                                TextInput::make('fac_masjid')
                                    ->label('Masjid/Musholla')
                                    ->numeric(),
                                TextInput::make('fac_toko')
                                    ->label('Toko/Warung')
                                    ->numeric(),
                                TextInput::make('fac_lapangan')
                                    ->label('Lapangan Olahraga')
                                    ->numeric(),
                                TextInput::make('fac_perpustakaan')
                                    ->label('Perpustakaan')
                                    ->numeric(),
                                TextInput::make('fac_pasar')
                                    ->label('Pasar')
                                    ->numeric(),
                                TextInput::make('fac_balai_desa')
                                    ->label('Balai Desa')
                                    ->numeric(),
                            ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                \Filament\Tables\Columns\ImageColumn::make('hero_image_url')
                    ->label('Gambar'),
                TextColumn::make('hero_title')
                    ->label('Judul')
                    ->searchable(),
                TextColumn::make('population_total')
                    ->label('Penduduk')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('households_total')
                    ->label('KK')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('area_total')
                    ->label('Luas (Ha)')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('dusun_total')
                    ->label('Dusun')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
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
            'index' => ListInfographics::route('/'),
            'create' => CreateInfographic::route('/create'),
            'edit' => EditInfographic::route('/{record}/edit'),
        ];
    }
}
