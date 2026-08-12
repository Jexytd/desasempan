<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke()
    {
        // Menggunakan data dummy untuk testing
        $totalBerita = 24;
        $totalDokumen = 156;
        $totalViews = 12543;
        $totalDraft = 5;

        // Dummy data untuk berita terbaru
        $recentBerita = collect([
            (object)[
                'judul' => 'Musyawarah Desa Membahas Program Pembangunan 2025',
                'status' => 'published',
                'created_at' => now()->subDays(1),
            ],
            (object)[
                'judul' => 'Kegiatan Posyandu Balita Bulan Desember',
                'status' => 'published',
                'created_at' => now()->subDays(2),
            ],
            (object)[
                'judul' => 'Penyaluran Bantuan Sosial untuk Warga Kurang Mampu',
                'status' => 'published',
                'created_at' => now()->subDays(3),
            ],
            (object)[
                'judul' => 'Gotong Royong Membersihkan Jalan Desa',
                'status' => 'draft',
                'created_at' => now()->subDays(4),
            ],
            (object)[
                'judul' => 'Pelatihan UMKM untuk Ibu-ibu PKK',
                'status' => 'published',
                'created_at' => now()->subDays(5),
            ],
        ]);

        // Dummy data untuk dokumen terbaru
        $recentDokumen = collect([
            (object)[
                'nama_dokumen' => 'Peraturan Desa Nomor 1 Tahun 2024',
                'file_size_formatted' => '2.5 MB',
                'created_at' => now()->subDays(1),
            ],
            (object)[
                'nama_dokumen' => 'Laporan Keuangan Desa Triwulan III 2024',
                'file_size_formatted' => '1.8 MB',
                'created_at' => now()->subDays(3),
            ],
            (object)[
                'nama_dokumen' => 'Rencana Kerja Pemerintah Desa 2025',
                'file_size_formatted' => '3.2 MB',
                'created_at' => now()->subDays(5),
            ],
            (object)[
                'nama_dokumen' => 'Surat Keputusan Kepala Desa tentang BPD',
                'file_size_formatted' => '856 KB',
                'created_at' => now()->subDays(7),
            ],
            (object)[
                'nama_dokumen' => 'Data Penduduk Desa Semester II 2024',
                'file_size_formatted' => '4.1 MB',
                'created_at' => now()->subDays(10),
            ],
        ]);

        return view('dashboard', compact(
            'totalBerita',
            'totalDokumen',
            'totalViews',
            'totalDraft',
            'recentBerita',
            'recentDokumen'
        ));
    }
}
