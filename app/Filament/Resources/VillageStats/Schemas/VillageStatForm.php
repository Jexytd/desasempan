<?php

namespace App\Filament\Resources\VillageStats\Schemas;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Repeater;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Utilities\Get;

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
                            ->placeholder('Contoh: 2025'),
                    ]),

                Section::make('Data Input')
                    ->description('Silakan isi data statistik di bawah ini sesuai dengan format kategori yang dipilih.')
                    ->schema([
                        // 1. Jumlah Rukun Tetangga Berdasarkan Dusun
                        Grid::make(1)
                            ->visible(fn (Get $get) => $get('category') === 'jumlah_rt_per_dusun')
                            ->schema([
                                Repeater::make('data')
                                    ->label('Jumlah Rukun Tetangga Berdasarkan Dusun')
                                    ->schema([
                                        TextInput::make('dusun')->label('Nama Dusun')->required(),
                                        TextInput::make('jumlah_rt')->label('Jumlah RT')->numeric()->required(),
                                    ])->columns(2)->defaultItems(0),
                            ]),

                        // 2. Nama Rukun Tetangga di Desa
                        Grid::make(1)
                            ->visible(fn (Get $get) => $get('category') === 'nama_rt_per_dusun')
                            ->schema([
                                Repeater::make('data')
                                    ->label('Nama Rukun Tetangga di Desa')
                                    ->schema([
                                        TextInput::make('dusun')->label('Nama Dusun')->required(),
                                        TextInput::make('rt')->label('Nama RT')->required(),
                                    ])->columns(2)->defaultItems(0),
                            ]),

                        // 3. Luas Wilayah Menurut Penggunaan
                        Grid::make(1)
                            ->visible(fn (Get $get) => $get('category') === 'penggunaan_lahan')
                            ->schema([
                                Repeater::make('data')
                                    ->label('Luas Wilayah Menurut Penggunaan')
                                    ->schema([
                                        TextInput::make('wilayah')->label('Jenis Penggunaan Lahan')->required(),
                                        TextInput::make('luas_ha')->label('Luas (Ha)')->numeric()->required(),
                                    ])->columns(2)->defaultItems(0),
                            ]),

                        // 4. Jumlah Penduduk Menurut Jenis Kelamin
                        Grid::make(1)
                            ->visible(fn (Get $get) => $get('category') === 'penduduk_jenis_kelamin')
                            ->schema([
                                Repeater::make('data')
                                    ->label('Jumlah Penduduk Menurut Jenis Kelamin')
                                    ->schema([
                                        TextInput::make('jenis_kelamin')->label('Jenis Kelamin')->required(),
                                        TextInput::make('2023')->label('Tahun 2023')->numeric(),
                                        TextInput::make('2024')->label('Tahun 2024')->numeric(),
                                        TextInput::make('2025')->label('Tahun 2025')->numeric(),
                                    ])->columns(4)->defaultItems(0),
                            ]),

                        // 5. Jumlah Penduduk Menurut Interval Umur
                        Grid::make(1)
                            ->visible(fn (Get $get) => $get('category') === 'penduduk_interval_umur')
                            ->schema([
                                Repeater::make('data')
                                    ->label('Jumlah Penduduk Menurut Interval Umur')
                                    ->schema([
                                        TextInput::make('interval_umur')->label('Interval Umur')->required(),
                                        TextInput::make('2023')->label('Tahun 2023')->numeric(),
                                        TextInput::make('2024')->label('Tahun 2024')->numeric(),
                                        TextInput::make('2025')->label('Tahun 2025')->numeric(),
                                    ])->columns(4)->defaultItems(0),
                            ]),

                        // 6. Jumlah Penduduk Menurut Agama
                        Grid::make(1)
                            ->visible(fn (Get $get) => $get('category') === 'penduduk_agama')
                            ->schema([
                                Repeater::make('data')
                                    ->label('Jumlah Penduduk Menurut Agama')
                                    ->schema([
                                        TextInput::make('agama')->label('Agama')->required(),
                                        TextInput::make('2023')->label('Tahun 2023')->numeric(),
                                        TextInput::make('2024')->label('Tahun 2024')->numeric(),
                                        TextInput::make('2025')->label('Tahun 2025')->numeric(),
                                    ])->columns(4)->defaultItems(0),
                            ]),

                        // 7. Jumlah Penduduk Angkatan Kerja
                        Grid::make(1)
                            ->visible(fn (Get $get) => $get('category') === 'angkatan_kerja')
                            ->schema([
                                Repeater::make('data')
                                    ->label('Jumlah Penduduk Angkatan Kerja')
                                    ->schema([
                                        TextInput::make('jenis_kelamin')->label('Jenis Kelamin')->required(),
                                        TextInput::make('jumlah')->label('Jumlah')->numeric(),
                                    ])->columns(2)->defaultItems(0),
                            ]),

                        // 8. Status Pekerjaan Penduduk Usia Kerja (per Dusun)
                        Grid::make(1)
                            ->visible(fn (Get $get) => $get('category') === 'status_pekerjaan_dusun')
                            ->schema([
                                Repeater::make('data')
                                    ->label('Status Pekerjaan Penduduk Usia Kerja (per Dusun)')
                                    ->schema([
                                        TextInput::make('dusun')->label('Dusun')->required(),
                                        TextInput::make('status')->label('Status Pekerjaan')->required(),
                                        TextInput::make('jumlah')->label('Jumlah')->numeric(),
                                    ])->columns(3)->defaultItems(0),
                            ]),

                        // 9. Status Perkawinan Penduduk (per Dusun)
                        Grid::make(1)
                            ->visible(fn (Get $get) => $get('category') === 'status_perkawinan_dusun')
                            ->schema([
                                Repeater::make('data')
                                    ->label('Status Perkawinan Penduduk (per Dusun)')
                                    ->schema([
                                        TextInput::make('dusun')->label('Dusun')->required(),
                                        TextInput::make('status')->label('Status Perkawinan')->required(),
                                        TextInput::make('jumlah')->label('Jumlah')->numeric(),
                                    ])->columns(3)->defaultItems(0),
                            ]),

                        // 10. Jumlah Kepala Keluarga Menurut Kesejahteraan Keluarga
                        Grid::make(1)
                            ->visible(fn (Get $get) => $get('category') === 'kesejahteraan_keluarga')
                            ->schema([
                                Repeater::make('data')
                                    ->label('Jumlah Kepala Keluarga Menurut Kesejahteraan Keluarga')
                                    ->schema([
                                        TextInput::make('kategori')->label('Kategori Kesejahteraan')->required(),
                                        TextInput::make('2023')->label('Tahun 2023')->numeric(),
                                        TextInput::make('2024')->label('Tahun 2024')->numeric(),
                                        TextInput::make('2025')->label('Tahun 2025')->numeric(),
                                    ])->columns(4)->defaultItems(0),
                            ]),

                        // 11. Jumlah Penduduk Menurut Tingkat Pendidikan
                        Grid::make(1)
                            ->visible(fn (Get $get) => $get('category') === 'tingkat_pendidikan')
                            ->schema([
                                Repeater::make('data')
                                    ->label('Jumlah Penduduk Menurut Tingkat Pendidikan')
                                    ->schema([
                                        TextInput::make('tingkat')->label('Tingkat Pendidikan')->required(),
                                        TextInput::make('2023_L')->label('2023 (Laki-laki)')->numeric(),
                                        TextInput::make('2023_P')->label('2023 (Perempuan)')->numeric(),
                                        TextInput::make('2024_L')->label('2024 (Laki-laki)')->numeric(),
                                        TextInput::make('2024_P')->label('2024 (Perempuan)')->numeric(),
                                        TextInput::make('2025_L')->label('2025 (Laki-laki)')->numeric(),
                                        TextInput::make('2025_P')->label('2025 (Perempuan)')->numeric(),
                                    ])->columns(3)->defaultItems(0),
                            ]),

                        // 12. Jumlah Sarana Prasarana Pendidikan
                        Grid::make(1)
                            ->visible(fn (Get $get) => $get('category') === 'sarana_pendidikan')
                            ->schema([
                                Repeater::make('data')
                                    ->label('Jumlah Sarana Prasarana Pendidikan')
                                    ->schema([
                                        TextInput::make('sarana')->label('Jenis Sarana')->required(),
                                        TextInput::make('jumlah')->label('Jumlah')->numeric(),
                                    ])->columns(2)->defaultItems(0),
                            ]),

                        // 13. Jumlah Prasarana dan Sarana Kesehatan
                        Grid::make(1)
                            ->visible(fn (Get $get) => $get('category') === 'prasarana_kesehatan')
                            ->schema([
                                Repeater::make('data')
                                    ->label('Jumlah Prasarana dan Sarana Kesehatan')
                                    ->schema([
                                        TextInput::make('sarana')->label('Jenis Sarana Kesehatan')->required(),
                                        TextInput::make('jumlah_unit')->label('Jumlah (unit)')->numeric(),
                                    ])->columns(2)->defaultItems(0),
                            ]),

                        // 14. Jumlah Penduduk Menurut Mata Pencaharian
                        Grid::make(1)
                            ->visible(fn (Get $get) => $get('category') === 'mata_pencaharian')
                            ->schema([
                                Repeater::make('data')
                                    ->label('Jumlah Penduduk Menurut Mata Pencaharian')
                                    ->schema([
                                        TextInput::make('pekerjaan')->label('Jenis Pekerjaan')->required(),
                                        TextInput::make('jumlah')->label('Jumlah')->numeric(),
                                    ])->columns(2)->defaultItems(0),
                            ]),

                        // 15. Jumlah Keluarga Menurut Sektor Usaha
                        Grid::make(1)
                            ->visible(fn (Get $get) => $get('category') === 'sektor_usaha')
                            ->schema([
                                Repeater::make('data')
                                    ->label('Jumlah Keluarga Menurut Sektor Usaha')
                                    ->schema([
                                        TextInput::make('sektor')->label('Sektor Usaha')->required(),
                                        TextInput::make('jumlah_keluarga')->label('Jumlah Keluarga')->numeric(),
                                    ])->columns(2)->defaultItems(0),
                            ]),

                        // 16. Luas dan Produktivitas Tanaman Pangan Menurut Komoditas
                        Grid::make(1)
                            ->visible(fn (Get $get) => $get('category') === 'komoditas_tanaman_pangan')
                            ->schema([
                                Repeater::make('data')
                                    ->label('Luas dan Produktivitas Tanaman Pangan Menurut Komoditas')
                                    ->schema([
                                        TextInput::make('komoditas')->label('Komoditas')->required(),
                                        TextInput::make('luas_ha')->label('Luas (Ha)')->numeric(),
                                        TextInput::make('produktivitas_ton_ha')->label('Produktivitas (Ton/Ha)')->numeric(),
                                    ])->columns(3)->defaultItems(0),
                            ]),

                        // 17. Jumlah Lembaga Kemasyarakatan
                        Grid::make(1)
                            ->visible(fn (Get $get) => $get('category') === 'lembaga_kemasyarakatan')
                            ->schema([
                                Repeater::make('data')
                                    ->label('Jumlah Lembaga Kemasyarakatan')
                                    ->schema([
                                        TextInput::make('lembaga')->label('Nama Lembaga')->required(),
                                        TextInput::make('jumlah')->label('Jumlah')->numeric(),
                                    ])->columns(2)->defaultItems(0),
                            ]),

                        // 18. Jumlah Prasarana Air Bersih dan Sanitasi
                        Grid::make(1)
                            ->visible(fn (Get $get) => $get('category') === 'prasarana_air_bersih_sanitasi')
                            ->schema([
                                Repeater::make('data')
                                    ->label('Jumlah Prasarana Air Bersih dan Sanitasi')
                                    ->schema([
                                        TextInput::make('prasarana')->label('Jenis Prasarana')->required(),
                                        TextInput::make('jumlah_unit')->label('Jumlah (unit)')->numeric(),
                                    ])->columns(2)->defaultItems(0),
                            ]),

                        // 19. Jumlah Prasarana Energi dan Penerangan
                        Grid::make(1)
                            ->visible(fn (Get $get) => $get('category') === 'prasarana_energi_penerangan')
                            ->schema([
                                Repeater::make('data')
                                    ->label('Jumlah Prasarana Energi dan Penerangan')
                                    ->schema([
                                        TextInput::make('prasarana')->label('Jenis Prasarana')->required(),
                                        TextInput::make('jumlah_unit')->label('Jumlah (unit)')->numeric(),
                                    ])->columns(2)->defaultItems(0),
                            ]),

                        // 20. Jumlah Keluarga Berdasarkan Akses Hunian Layak (per Dusun)
                        Grid::make(1)
                            ->visible(fn (Get $get) => $get('category') === 'status_hunian_dusun')
                            ->schema([
                                Repeater::make('data')
                                    ->label('Jumlah Keluarga Berdasarkan Akses Hunian Layak (per Dusun)')
                                    ->schema([
                                        TextInput::make('dusun')->label('Dusun')->required(),
                                        TextInput::make('status')->label('Status Hunian')->required(),
                                        TextInput::make('jumlah')->label('Jumlah')->numeric(),
                                        TextInput::make('catatan')->label('Catatan'),
                                    ])->columns(4)->defaultItems(0),
                            ]),

                        // 21. Jumlah Keluarga Berdasarkan Status Kepemilikan Rumah (per Dusun)
                        Grid::make(1)
                            ->visible(fn (Get $get) => $get('category') === 'status_kepemilikan_rumah_dusun')
                            ->schema([
                                Repeater::make('data')
                                    ->label('Jumlah Keluarga Berdasarkan Status Kepemilikan Rumah (per Dusun)')
                                    ->schema([
                                        TextInput::make('dusun')->label('Dusun')->required(),
                                        TextInput::make('status')->label('Status Kepemilikan Rumah')->required(),
                                        TextInput::make('jumlah')->label('Jumlah')->numeric(),
                                    ])->columns(3)->defaultItems(0),
                            ]),

                        // 22. Jumlah Keluarga Berdasarkan Bahan Atap Rumah (per Dusun)
                        Grid::make(1)
                            ->visible(fn (Get $get) => $get('category') === 'bahan_atap_rumah_dusun')
                            ->schema([
                                Repeater::make('data')
                                    ->label('Jumlah Keluarga Berdasarkan Bahan Atap Rumah (per Dusun)')
                                    ->schema([
                                        TextInput::make('dusun')->label('Dusun')->required(),
                                        TextInput::make('bahan')->label('Bahan Atap Rumah')->required(),
                                        TextInput::make('jumlah')->label('Jumlah')->numeric(),
                                    ])->columns(3)->defaultItems(0),
                            ]),

                        // 23. Jumlah Keluarga Berdasarkan Bahan Dinding Rumah (per Dusun)
                        Grid::make(1)
                            ->visible(fn (Get $get) => $get('category') === 'bahan_dinding_rumah_dusun')
                            ->schema([
                                Repeater::make('data')
                                    ->label('Jumlah Keluarga Berdasarkan Bahan Dinding Rumah (per Dusun)')
                                    ->schema([
                                        TextInput::make('dusun')->label('Dusun')->required(),
                                        TextInput::make('bahan')->label('Bahan Dinding Rumah')->required(),
                                        TextInput::make('jumlah')->label('Jumlah')->numeric(),
                                    ])->columns(3)->defaultItems(0),
                            ]),

                        // 24. Jumlah Keluarga Berdasarkan Bahan Lantai Rumah (per Dusun)
                        Grid::make(1)
                            ->visible(fn (Get $get) => $get('category') === 'bahan_lantai_rumah_dusun')
                            ->schema([
                                Repeater::make('data')
                                    ->label('Jumlah Keluarga Berdasarkan Bahan Lantai Rumah (per Dusun)')
                                    ->schema([
                                        TextInput::make('dusun')->label('Dusun')->required(),
                                        TextInput::make('bahan')->label('Bahan Lantai Rumah')->required(),
                                        TextInput::make('jumlah')->label('Jumlah')->numeric(),
                                    ])->columns(3)->defaultItems(0),
                            ]),

                        // 25. Jumlah Keluarga Berdasarkan Sumber Air Minum Utama (per Dusun)
                        Grid::make(1)
                            ->visible(fn (Get $get) => $get('category') === 'sumber_air_minum_dusun')
                            ->schema([
                                Repeater::make('data')
                                    ->label('Jumlah Keluarga Berdasarkan Sumber Air Minum Utama (per Dusun)')
                                    ->schema([
                                        TextInput::make('dusun')->label('Dusun')->required(),
                                        TextInput::make('sumber')->label('Sumber Air Minum Utama')->required(),
                                        TextInput::make('jumlah')->label('Jumlah')->numeric(),
                                    ])->columns(3)->defaultItems(0),
                            ]),

                        // 26. Jumlah Keluarga Berdasarkan Ketersediaan Jamban (per Dusun)
                        Grid::make(1)
                            ->visible(fn (Get $get) => $get('category') === 'ketersediaan_jamban_dusun')
                            ->schema([
                                Repeater::make('data')
                                    ->label('Jumlah Keluarga Berdasarkan Ketersediaan Jamban (per Dusun)')
                                    ->schema([
                                        TextInput::make('dusun')->label('Dusun')->required(),
                                        TextInput::make('status')->label('Ketersediaan Jamban')->required(),
                                        TextInput::make('jumlah')->label('Jumlah')->numeric(),
                                    ])->columns(3)->defaultItems(0),
                            ]),

                        // 27. Jumlah Keluarga Berdasarkan Fasilitas Toilet (per Dusun)
                        Grid::make(1)
                            ->visible(fn (Get $get) => $get('category') === 'fasilitas_toilet_dusun')
                            ->schema([
                                Repeater::make('data')
                                    ->label('Jumlah Keluarga Berdasarkan Fasilitas Toilet (per Dusun)')
                                    ->schema([
                                        TextInput::make('dusun')->label('Dusun')->required(),
                                        TextInput::make('fasilitas')->label('Fasilitas Toilet')->required(),
                                        TextInput::make('jumlah')->label('Jumlah')->numeric(),
                                    ])->columns(3)->defaultItems(0),
                            ]),

                        // 28. Jumlah Keluarga Berdasarkan Fasilitas Pembuangan Tinja (per Dusun)
                        Grid::make(1)
                            ->visible(fn (Get $get) => $get('category') === 'fasilitas_pembuangan_tinja_dusun')
                            ->schema([
                                Repeater::make('data')
                                    ->label('Jumlah Keluarga Berdasarkan Fasilitas Pembuangan Tinja (per Dusun)')
                                    ->schema([
                                        TextInput::make('dusun')->label('Dusun')->required(),
                                        TextInput::make('fasilitas')->label('Fasilitas Pembuangan Tinja')->required(),
                                        TextInput::make('jumlah')->label('Jumlah')->numeric(),
                                    ])->columns(3)->defaultItems(0),
                            ]),
                    ]),
            ]);
    }
}
