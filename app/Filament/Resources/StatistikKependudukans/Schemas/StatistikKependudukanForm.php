<?php

namespace App\Filament\Resources\StatistikKependudukans\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class StatistikKependudukanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Input Data Statistik')
                    ->columns(1)
                    ->schema([
                        Select::make('tahun')
                            ->label('Tahun Statistik')
                            ->options([
                                2026 => '2026',
                                2025 => '2025',
                                2024 => '2024',
                                2023 => '2023',
                            ])
                            ->default(2026)
                            ->required()
                            ->columnSpanFull(),

                        Select::make('kategori')
                            ->label('Kategori Data')
                            ->options(function () {
                                return \App\Models\KategoriStatistik::orderBy('order')->pluck('nama', 'slug')->toArray();
                            })
                            ->live()
                            ->required()
                            ->columnSpanFull(),

                        TextInput::make('label')
                            ->label(fn ($get) => match($get('kategori')) {
                                'wilayah' => 'Nama Dusun',
                                'pendidikan' => 'Tingkat Pendidikan',
                                'pekerjaan' => 'Jenis Pekerjaan',
                                'usia' => 'Kelompok Usia',
                                'agama' => 'Agama',
                                'kewarganegaraan' => 'Kewarganegaraan',
                                'cacat' => 'Jenis Cacat',
                                'tenaga_kerja' => 'Kategori Tenaga Kerja',
                                'lembaga_ekonomi' => 'Jenis Lembaga / Industri / Usaha',
                                default => 'Nama Item / Label',
                            })
                            ->placeholder(fn ($get) => match($get('kategori')) {
                                'wilayah' => 'cth: Dusun I, Dusun II',
                                'pendidikan' => 'cth: SD / Sederajat, SLTA / Sederajat',
                                'pekerjaan' => 'cth: Petani, Wiraswasta, PNS',
                                'usia' => 'cth: < 7 Tahun, 7-18 Tahun, 19-55 Tahun, ≥56 Tahun',
                                'agama' => 'cth: Islam, Kristen, Katolik',
                                'kewarganegaraan' => 'cth: WNI, WNA',
                                'cacat' => 'cth: Cacat Fisik, Cacat Netra',
                                'tenaga_kerja' => 'cth: Angkatan Kerja, Bekerja',
                                'lembaga_ekonomi' => 'cth: Koperasi, Toko / Kelontong',
                                default => 'cth: Nama Item Data',
                            })
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        TextInput::make('sub_label')
                            ->label('Daftar RT / Detail RT')
                            ->placeholder('cth: RT 01, RT 02, RT 03')
                            ->visible(fn ($get) => $get('kategori') === 'wilayah')
                            ->maxLength(255)
                            ->columnSpanFull(),

                        TextInput::make('jumlah_laki')
                            ->label('Jumlah Laki-laki')
                            ->numeric()
                            ->default(0)
                            ->hidden(fn ($get) => in_array($get('kategori'), [
                                'wilayah', 'lembaga_ekonomi', 'perumahan', 'pertanian', 'peternakan', 'pariwisata', 
                                'bencana_alam', 'keamanan', 'keagamaan', 'infrastruktur', 'umkm', 'fasilitas_pendidikan', 'fasilitas_kesehatan'
                            ]))
                            ->columnSpanFull(),

                        TextInput::make('jumlah_perempuan')
                            ->label('Jumlah Perempuan')
                            ->numeric()
                            ->default(0)
                            ->hidden(fn ($get) => in_array($get('kategori'), [
                                'wilayah', 'lembaga_ekonomi', 'perumahan', 'pertanian', 'peternakan', 'pariwisata', 
                                'bencana_alam', 'keamanan', 'keagamaan', 'infrastruktur', 'umkm', 'fasilitas_pendidikan', 'fasilitas_kesehatan'
                            ]))
                            ->columnSpanFull(),

                        TextInput::make('jumlah_total')
                            ->label(fn ($get) => match($get('kategori')) {
                                'lembaga_ekonomi', 'umkm' => 'Jumlah Unit',
                                'wilayah' => 'Jumlah RT',
                                'infrastruktur' => 'Jumlah (Meter/Unit)',
                                default => 'Jumlah Total',
                            })
                            ->numeric()
                            ->default(0)
                            ->helperText(fn ($get) => in_array($get('kategori'), [
                                'wilayah', 'lembaga_ekonomi', 'perumahan', 'pertanian', 'peternakan', 'pariwisata', 
                                'bencana_alam', 'keamanan', 'keagamaan', 'infrastruktur', 'umkm', 'fasilitas_pendidikan', 'fasilitas_kesehatan'
                            ]) 
                                ? null 
                                : 'Jika diisi 0, otomatis dihitung dari Laki-laki + Perempuan')
                            ->columnSpanFull(),

                        TextInput::make('order')
                            ->label('Urutan Tampilan')
                            ->numeric()
                            ->default(0)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}

