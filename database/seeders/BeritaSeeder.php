<?php

namespace Database\Seeders;

use App\Models\Berita;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Carbon\Carbon;

class BeritaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Truncate the table to prevent duplicate data
        Berita::truncate();

        $beritaData = [
            [
                'judul' => 'Penyaluran Bantuan Langsung Tunai (BLT) Dana Desa Bulan Desember 2024',
                'konten' => 'Pemerintah Desa Sempan telah menyalurkan Bantuan Langsung Tunai (BLT) Dana Desa untuk bulan Desember 2024. Penyaluran ini dilaksanakan di Balai Desa Sempan dan dihadiri oleh Kepala Desa, Perangkat Desa, BPD, dan masyarakat penerima manfaat. 

                Kepala Desa Sempan dalam sambutannya menyampaikan bahwa BLT Dana Desa ini diharapkan dapat membantu meringankan beban ekonomi masyarakat yang kurang mampu. "Kami berharap bantuan ini dapat dimanfaatkan sebaik-baiknya untuk kebutuhan sehari-hari," ujarnya.

                Proses penyaluran berjalan dengan lancar dan tertib. Setiap Keluarga Penerima Manfaat (KPM) menerima bantuan tunai sesuai dengan ketentuan yang berlaku. Pemerintah Desa berkomitmen untuk terus transparan dan akuntabel dalam pengelolaan Dana Desa demi kesejahteraan masyarakat.',
                'kategori' => 'Pemerintahan',
                'gambar' => null, // You can update this later with real image paths if needed
                'penulis' => 'Admin Desa',
                'tanggal_publikasi' => Carbon::now()->subDays(2),
                'status' => 'published',
                'views_count' => 125,
            ],
            [
                'judul' => 'Gotong Royong Membersihkan Saluran Irigasi Menjelang Musim Tanam',
                'konten' => 'Warga Desa Sempan bersama-sama melaksanakan kegiatan gotong royong membersihkan saluran irigasi utama desa pada hari Minggu kemarin. Kegiatan ini dilakukan sebagai persiapan menyambut musim tanam padi yang akan segera tiba.

                Gotong royong dimulai sejak pukul 07.00 WIB, dengan fokus membersihkan sampah dan endapan lumpur yang menghambat aliran air. Antusiasme warga sangat tinggi, terlihat dari banyaknya partisipasi dari berbagai kalangan, mulai dari pemuda hingga orang tua.

                "Irigasi yang lancar sangat penting untuk keberhasilan panen kita. Dengan gotong royong ini, kita memastikan air dapat mengalir merata ke seluruh sawah warga," kata Ketua Kelompok Tani Desa Sempan. Kegiatan diakhiri dengan makan bersama sebagai wujud kebersamaan warga.',
                'kategori' => 'Kegiatan',
                'gambar' => null,
                'penulis' => 'Humas Desa',
                'tanggal_publikasi' => Carbon::now()->subDays(5),
                'status' => 'published',
                'views_count' => 89,
            ],
            [
                'judul' => 'Pelatihan Kewirausahaan untuk Ibu-Ibu PKK Desa Sempan',
                'konten' => 'Tim Penggerak PKK Desa Sempan mengadakan pelatihan kewirausahaan pembuatan kerajinan tangan dari bahan daur ulang. Pelatihan ini bertujuan untuk meningkatkan keterampilan dan kemandirian ekonomi ibu-ibu rumah tangga di desa.

                Pelatihan menghadirkan narasumber dari Dinas Koperasi dan UMKM Kabupaten. Para peserta diajarkan cara mengolah limbah plastik menjadi tas belanja yang bernilai ekonomis. Selain itu, juga diberikan materi tentang pemasaran produk secara online.

                "Kami ingin ibu-ibu di Desa Sempan tidak hanya kreatif, tetapi juga bisa menghasilkan pendapatan tambahan untuk keluarga," ujar Ketua TP PKK Desa Sempan. Hasil karya peserta pelatihan rencananya akan dipamerkan dalam bazar desa mendatang.',
                'kategori' => 'Pemberdayaan',
                'gambar' => null,
                'penulis' => 'Sekretariat PKK',
                'tanggal_publikasi' => Carbon::now()->subWeek(),
                'status' => 'published',
                'views_count' => 64,
            ],
            [
                'judul' => 'Jadwal Pelayanan Posyandu Balita dan Lansia Bulan Januari 2025',
                'konten' => 'Diberitahukan kepada seluruh warga Desa Sempan, bahwa kegiatan Posyandu Balita dan Lansia untuk bulan Januari 2025 akan dilaksanakan pada tanggal 10 Januari 2025 bertempat di Polindes Desa Sempan.

                Kegiatan akan dimulai pukul 08.00 WIB sampai selesai. Adapun layanan yang diberikan meliputi penimbangan berat badan, pengukuran tinggi badan, pemberian vitamin, imunisasi dasar lengkap, dan pemeriksaan kesehatan lansia.

                Diharapkan para orang tua yang memiliki balita dan warga lansia dapat hadir tepat waktu. Mari kita jaga kesehatan keluarga demi mewujudkan Desa Sempan yang sehat dan sejahtera.',
                'kategori' => 'Kesehatan',
                'gambar' => null,
                'penulis' => 'Bidan Desa',
                'tanggal_publikasi' => Carbon::now()->addDays(1), // Scheduled for future
                'status' => 'published',
                'views_count' => 12,
            ],
             [
                'judul' => 'Musyawarah Perencanaan Pembangunan Desa (Musrenbangdes) Tahun Anggaran 2025',
                'konten' => 'Pemerintah Desa Sempan menggelar Musyawarah Perencanaan Pembangunan Desa (Musrenbangdes) untuk menyusun Rencana Kerja Pemerintah Desa (RKPDes) Tahun Anggaran 2025. Acara ini dihadiri oleh Camat, Pendamping Desa, BPD, LPMD, Tokoh Masyarakat, dan perwakilan perempuan.

                Dalam musyawarah ini, dibahas berbagai usulan prioritas pembangunan, mulai dari infrastruktur jalan, pemberdayaan ekonomi, hingga peningkatan kualitas kesehatan dan pendidikan. Setiap usulan didiskusikan secara mendalam untuk menentukan skala prioritas yang paling mendesak bagi kemajuan desa.

                Hasil kesepakatan Musrenbangdes ini akan menjadi dasar penyusunan APBDes Tahun 2025. "Partisipasi aktif masyarakat dalam perencanaan pembangunan sangat penting agar program yang dijalankan benar-benar sesuai dengan kebutuhan warga," tegas Kepala Desa Sempan.',
                'kategori' => 'Pemerintahan',
                'gambar' => null,
                'penulis' => 'Admin Desa',
                'tanggal_publikasi' => Carbon::now()->subWeeks(2),
                'status' => 'published',
                'views_count' => 150,
            ],
        ];

        foreach ($beritaData as $data) {
            Berita::create([
                'judul' => $data['judul'],
                'slug' => Str::slug($data['judul']),
                'konten' => $data['konten'],
                'kategori' => $data['kategori'],
                'gambar' => $data['gambar'],
                'penulis' => $data['penulis'],
                'tanggal_publikasi' => $data['tanggal_publikasi'],
                'status' => $data['status'],
                'views_count' => $data['views_count'],
            ]);
        }
    }
}
