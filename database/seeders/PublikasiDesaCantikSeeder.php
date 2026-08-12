<?php

namespace Database\Seeders;

use App\Models\PublikasiDesaCantik;
use Illuminate\Database\Seeder;

class PublikasiDesaCantikSeeder extends Seeder
{
    public function run(): void
    {
        PublikasiDesaCantik::firstOrCreate(
            ['judul' => 'Kecamatan Pemali Dalam Angka 2025'],
            [
                'cover' => null,
                'jadwal_rilis' => '2025-09-26',
                'status_rilis' => 'Sudah Rilis',
                'file_publikasi' => null,
                'deskripsi' => 'Publikasi memuat data dan informasi statistik sektoral Kecamatan Pemali dan Desa Sempan tahun 2025.',
                'download_count' => 0,
                'is_active' => true,
            ]
        );

        PublikasiDesaCantik::firstOrCreate(
            ['judul' => 'Statistik Kesejahteraan Rakyat Desa Sempan 2025'],
            [
                'cover' => null,
                'jadwal_rilis' => '2025-11-15',
                'status_rilis' => 'Sudah Rilis',
                'file_publikasi' => null,
                'deskripsi' => 'Profil indikator kesejahteraan sosial, ekonomi, dan demografi penduduk Desa Sempan.',
                'download_count' => 0,
                'is_active' => true,
            ]
        );
    }
}
