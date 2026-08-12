<?php

namespace Database\Seeders;

use App\Models\StatistikKependudukan;
use Illuminate\Database\Seeder;

class StatistikKependudukanSeeder extends Seeder
{
    public function run(): void
    {
        // Sample Pendidikan
        $pendidikan = [
            ['label' => 'Tidak / Belum Sekolah', 'laki' => 85, 'perempuan' => 90, 'order' => 1],
            ['label' => 'Belum Tamat SD / Sederajat', 'laki' => 110, 'perempuan' => 105, 'order' => 2],
            ['label' => 'TAMAT SD / Sederajat', 'laki' => 250, 'perempuan' => 240, 'order' => 3],
            ['label' => 'SLTP / Sederajat', 'laki' => 310, 'perempuan' => 295, 'order' => 4],
            ['label' => 'SLTA / Sederajat', 'laki' => 420, 'perempuan' => 390, 'order' => 5],
            ['label' => 'Diploma I / II', 'laki' => 15, 'perempuan' => 20, 'order' => 6],
            ['label' => 'Akademi / Diploma III / S. Muda', 'laki' => 35, 'perempuan' => 45, 'order' => 7],
            ['label' => 'Diploma IV / Strata I', 'laki' => 95, 'perempuan' => 110, 'order' => 8],
            ['label' => 'Strata II / Strata III', 'laki' => 8, 'perempuan' => 6, 'order' => 9],
        ];

        foreach ($pendidikan as $p) {
            StatistikKependudukan::firstOrCreate(
                ['tahun' => 2026, 'kategori' => 'pendidikan', 'label' => $p['label']],
                [
                    'jumlah_laki' => $p['laki'],
                    'jumlah_perempuan' => $p['perempuan'],
                    'jumlah_total' => $p['laki'] + $p['perempuan'],
                    'order' => $p['order'],
                ]
            );
        }

        // Sample Pekerjaan
        $pekerjaan = [
            ['label' => 'Petani / Pekebun', 'laki' => 320, 'perempuan' => 120, 'order' => 1],
            ['label' => 'Wiraswasta / Pedagang', 'laki' => 180, 'perempuan' => 140, 'order' => 2],
            ['label' => 'Pegawai Negeri Sipil (PNS)', 'laki' => 45, 'perempuan' => 50, 'order' => 3],
            ['label' => 'Karyawan Swasta', 'laki' => 210, 'perempuan' => 160, 'order' => 4],
            ['label' => 'Buruh Harian Lepas', 'laki' => 190, 'perempuan' => 30, 'order' => 5],
            ['label' => 'Mengurus Rumah Tangga', 'laki' => 5, 'perempuan' => 480, 'order' => 6],
            ['label' => 'Pelajar / Mahasiswa', 'laki' => 350, 'perempuan' => 340, 'order' => 7],
        ];

        foreach ($pekerjaan as $pk) {
            StatistikKependudukan::firstOrCreate(
                ['tahun' => 2026, 'kategori' => 'pekerjaan', 'label' => $pk['label']],
                [
                    'jumlah_laki' => $pk['laki'],
                    'jumlah_perempuan' => $pk['perempuan'],
                    'jumlah_total' => $pk['laki'] + $pk['perempuan'],
                    'order' => $pk['order'],
                ]
            );
        }

        // Sample Wilayah
        $wilayah = [
            ['label' => 'Dusun I', 'sub_label' => 'RT 01, RT 02, RT 03', 'order' => 1],
            ['label' => 'Dusun II', 'sub_label' => 'RT 04, RT 05, RT 06', 'order' => 2],
            ['label' => 'Dusun III', 'sub_label' => 'RT 07, RT 08', 'order' => 3],
        ];

        foreach ($wilayah as $w) {
            StatistikKependudukan::firstOrCreate(
                ['tahun' => 2026, 'kategori' => 'wilayah', 'label' => $w['label']],
                [
                    'sub_label' => $w['sub_label'],
                    'jumlah_total' => 3,
                    'order' => $w['order'],
                ]
            );
        }

        // Sample Kelompok Usia
        $usia = [
            ['label' => '0 - 4 Tahun', 'laki' => 90, 'perempuan' => 85, 'order' => 1],
            ['label' => '5 - 14 Tahun', 'laki' => 210, 'perempuan' => 200, 'order' => 2],
            ['label' => '15 - 64 Tahun (Usia Produktif)', 'laki' => 950, 'perempuan' => 910, 'order' => 3],
            ['label' => '65+ Tahun (Lanjut Usia)', 'laki' => 80, 'perempuan' => 95, 'order' => 4],
        ];

        foreach ($usia as $u) {
            StatistikKependudukan::firstOrCreate(
                ['tahun' => 2026, 'kategori' => 'usia', 'label' => $u['label']],
                [
                    'jumlah_laki' => $u['laki'],
                    'jumlah_perempuan' => $u['perempuan'],
                    'jumlah_total' => $u['laki'] + $u['perempuan'],
                    'order' => $u['order'],
                ]
            );
        }

        // Sample Agama
        $agama = [
            ['label' => 'Islam', 'laki' => 1250, 'perempuan' => 1210, 'order' => 1],
            ['label' => 'Kristen Protestan', 'laki' => 30, 'perempuan' => 25, 'order' => 2],
            ['label' => 'Katolik', 'laki' => 15, 'perempuan' => 12, 'order' => 3],
            ['label' => 'Hindu', 'laki' => 2, 'perempuan' => 1, 'order' => 4],
            ['label' => 'Buddha', 'laki' => 25, 'perempuan' => 20, 'order' => 5],
            ['label' => 'Konghucu', 'laki' => 8, 'perempuan' => 5, 'order' => 6],
        ];

        foreach ($agama as $a) {
            StatistikKependudukan::firstOrCreate(
                ['tahun' => 2026, 'kategori' => 'agama', 'label' => $a['label']],
                [
                    'jumlah_laki' => $a['laki'],
                    'jumlah_perempuan' => $a['perempuan'],
                    'jumlah_total' => $a['laki'] + $a['perempuan'],
                    'order' => $a['order'],
                ]
            );
        }

        // Sample Kewarganegaraan
        $kewarganegaraan = [
            ['label' => 'Warga Negara Indonesia (WNI)', 'laki' => 1330, 'perempuan' => 1273, 'order' => 1],
            ['label' => 'Warga Negara Asing (WNA)', 'laki' => 0, 'perempuan' => 0, 'order' => 2],
        ];

        foreach ($kewarganegaraan as $kw) {
            StatistikKependudukan::firstOrCreate(
                ['tahun' => 2026, 'kategori' => 'kewarganegaraan', 'label' => $kw['label']],
                [
                    'jumlah_laki' => $kw['laki'],
                    'jumlah_perempuan' => $kw['perempuan'],
                    'jumlah_total' => $kw['laki'] + $kw['perempuan'],
                    'order' => $kw['order'],
                ]
            );
        }

        // Sample Cacat Mental & Fisik
        $cacat = [
            ['label' => 'Cacat Fisik', 'laki' => 5, 'perempuan' => 3, 'order' => 1],
            ['label' => 'Cacat Netra / Buta', 'laki' => 2, 'perempuan' => 1, 'order' => 2],
            ['label' => 'Cacat Rungu / Wicara', 'laki' => 3, 'perempuan' => 2, 'order' => 3],
            ['label' => 'Cacat Mental / Jiwa', 'laki' => 4, 'perempuan' => 2, 'order' => 4],
            ['label' => 'Cacat Fisik & Mental', 'laki' => 1, 'perempuan' => 1, 'order' => 5],
        ];

        foreach ($cacat as $c) {
            StatistikKependudukan::firstOrCreate(
                ['tahun' => 2026, 'kategori' => 'cacat', 'label' => $c['label']],
                [
                    'jumlah_laki' => $c['laki'],
                    'jumlah_perempuan' => $c['perempuan'],
                    'jumlah_total' => $c['laki'] + $c['perempuan'],
                    'order' => $c['order'],
                ]
            );
        }

        // Sample Tenaga Kerja
        $tenagaKerja = [
            ['label' => 'Angkatan Kerja', 'laki' => 820, 'perempuan' => 510, 'order' => 1],
            ['label' => 'Bukan Angkatan Kerja', 'laki' => 360, 'perempuan' => 640, 'order' => 2],
            ['label' => 'Bekerja', 'laki' => 780, 'perempuan' => 460, 'order' => 3],
            ['label' => 'Mencari Kerja / Pengangguran', 'laki' => 40, 'perempuan' => 50, 'order' => 4],
        ];

        foreach ($tenagaKerja as $tk) {
            StatistikKependudukan::firstOrCreate(
                ['tahun' => 2026, 'kategori' => 'tenaga_kerja', 'label' => $tk['label']],
                [
                    'jumlah_laki' => $tk['laki'],
                    'jumlah_perempuan' => $tk['perempuan'],
                    'jumlah_total' => $tk['laki'] + $tk['perempuan'],
                    'order' => $tk['order'],
                ]
            );
        }

        // Sample Lembaga Ekonomi
        $lembagaEkonomi = [
            ['label' => 'Koperasi', 'jumlah_total' => 2, 'order' => 1],
            ['label' => 'Industri Pengolahan / Hasil Tani', 'jumlah_total' => 8, 'order' => 2],
            ['label' => 'Perdagangan / Toko / Kelontong', 'jumlah_total' => 45, 'order' => 3],
            ['label' => 'Restoran / Rumah Makan / Warung', 'jumlah_total' => 18, 'order' => 4],
            ['label' => 'Jasa Koperasi / Simpan Pinjam', 'jumlah_total' => 3, 'order' => 5],
        ];

        foreach ($lembagaEkonomi as $le) {
            StatistikKependudukan::firstOrCreate(
                ['tahun' => 2026, 'kategori' => 'lembaga_ekonomi', 'label' => $le['label']],
                [
                    'jumlah_total' => $le['jumlah_total'],
                    'order' => $le['order'],
                ]
            );
        }
    }
}
