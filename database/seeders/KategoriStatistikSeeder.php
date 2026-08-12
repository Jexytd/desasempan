<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KategoriStatistikSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['slug' => 'penduduk', 'nama' => 'Penduduk', 'order' => 1],
            ['slug' => 'wilayah', 'nama' => 'Wilayah (Dusun / RT)', 'order' => 2],
            ['slug' => 'usia', 'nama' => 'Kelompok Usia', 'order' => 3],
            ['slug' => 'pendidikan', 'nama' => 'Tingkat Pendidikan', 'order' => 4],
            ['slug' => 'pekerjaan', 'nama' => 'Pekerjaan', 'order' => 5],
            ['slug' => 'agama', 'nama' => 'Agama', 'order' => 6],
            ['slug' => 'kewarganegaraan', 'nama' => 'Kewarganegaraan', 'order' => 7],
            ['slug' => 'cacat', 'nama' => 'Cacat Mental & Fisik', 'order' => 8],
            ['slug' => 'tenaga_kerja', 'nama' => 'Tenaga Kerja', 'order' => 9],
            ['slug' => 'lembaga_ekonomi', 'nama' => 'Ekonomi / Lembaga Ekonomi', 'order' => 10],
            ['slug' => 'kesehatan', 'nama' => 'Kesehatan & Gizi (Balita, Stunting, Ibu Hamil)', 'order' => 11],
            ['slug' => 'kemiskinan', 'nama' => 'Kemiskinan & Kesejahteraan', 'order' => 12],
            ['slug' => 'perumahan', 'nama' => 'Perumahan (Jenis Atap, Dinding, Lantai)', 'order' => 13],
            ['slug' => 'pertanian', 'nama' => 'Pertanian & Perkebunan', 'order' => 14],
            ['slug' => 'peternakan', 'nama' => 'Peternakan & Perikanan', 'order' => 15],
            ['slug' => 'pariwisata', 'nama' => 'Pariwisata (Destinasi Wisata)', 'order' => 16],
            ['slug' => 'bencana_alam', 'nama' => 'Bencana Alam', 'order' => 17],
            ['slug' => 'keamanan', 'nama' => 'Keamanan & Ketertiban', 'order' => 18],
            ['slug' => 'keagamaan', 'nama' => 'Fasilitas Keagamaan', 'order' => 19],
            ['slug' => 'infrastruktur', 'nama' => 'Infrastruktur Jalan', 'order' => 20],
            ['slug' => 'sosial', 'nama' => 'Kesejahteraan Sosial (Panti, Disabilitas)', 'order' => 21],
            ['slug' => 'umkm', 'nama' => 'UMKM (Usaha Mikro Kecil dan Menengah)', 'order' => 22],
            ['slug' => 'fasilitas_pendidikan', 'nama' => 'Fasilitas Pendidikan', 'order' => 23],
            ['slug' => 'fasilitas_kesehatan', 'nama' => 'Fasilitas Kesehatan', 'order' => 24],
        ];

        foreach ($categories as $category) {
            DB::table('kategori_statistiks')->updateOrInsert(
                ['slug' => $category['slug']],
                $category
            );
        }
    }
}
