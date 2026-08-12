<?php

namespace Database\Seeders;

use App\Models\Gallery;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $galleries = [
            [
                'title' => 'Kegiatan Gotong Royong Bersih Desa',
                'category' => 'Kegiatan',
                'image_url' => 'https://images.unsplash.com/photo-1558522195-e12012097dc8?w=800&q=80',
                'description' => 'Warga desa bergotong royong membersihkan lingkungan sekitar balai desa.',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Musyawarah Perencanaan Pembangunan Desa',
                'category' => 'Pemerintahan',
                'image_url' => 'https://images.unsplash.com/photo-1577962917302-cd874c4e31d2?w=800&q=80',
                'description' => 'Rapat musrenbangdes membahas rencana pembangunan tahun depan.',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'Panen Raya Padi',
                'category' => 'Pemberdayaan',
                'image_url' => 'https://images.unsplash.com/photo-1625246333195-78d9c38ad449?w=800&q=80',
                'description' => 'Hasil panen padi melimpah tahun ini berkat irigasi yang baik.',
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'title' => 'Posyandu Balita dan Lansia',
                'category' => 'Kesehatan',
                'image_url' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?w=800&q=80',
                'description' => 'Pemeriksaan kesehatan rutin untuk balita dan lansia di desa.',
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'title' => 'Pelatihan UMKM Desa',
                'category' => 'Pemberdayaan',
                'image_url' => 'https://images.unsplash.com/photo-1542744173-8e7e53415bb0?w=800&q=80',
                'description' => 'Pelatihan pemasaran digital untuk pelaku UMKM di desa.',
                'is_active' => true,
                'sort_order' => 5,
            ],
            [
                'title' => 'Penyaluran Bantuan Sosial',
                'category' => 'Sosial',
                'image_url' => 'https://images.unsplash.com/photo-1532629345422-7515f3d16bb6?w=800&q=80',
                'description' => 'Penyaluran bantuan sosial kepada warga yang membutuhkan.',
                'is_active' => true,
                'sort_order' => 6,
            ],
            [
                'title' => 'Festival Budaya Desa',
                'category' => 'Budaya',
                'image_url' => 'https://images.unsplash.com/photo-1533900298318-6b8da08a523e?w=800&q=80',
                'description' => 'Pagelaran seni dan budaya tahunan desa.',
                'is_active' => true,
                'sort_order' => 7,
            ],
            [
                'title' => 'Pembangunan Jalan Desa',
                'category' => 'Pembangunan',
                'image_url' => 'https://images.unsplash.com/photo-1541888946425-d81bb19240f5?w=800&q=80',
                'description' => 'Proses pengaspalan jalan utama desa untuk memperlancar akses.',
                'is_active' => true,
                'sort_order' => 8,
            ],
        ];

        foreach ($galleries as $gallery) {
            Gallery::create($gallery);
        }
    }
}
