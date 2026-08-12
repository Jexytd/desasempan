<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\StatistikKependudukan;

class VillageDataJsonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jsonPath = base_path('desa_sempan_data.json');
        if (!file_exists($jsonPath)) {
            $jsonPath = 'C:\Users\Gouang\Downloads\desa_sempan_data (1).json';
        }

        if (!file_exists($jsonPath)) {
            $this->command->error("File JSON tidak ditemukan: {$jsonPath}");
            return;
        }

        $jsonData = json_decode(file_get_contents($jsonPath), true);
        if (!$jsonData || !isset($jsonData['kategori'])) {
            $this->command->error("JSON data tidak valid.");
            return;
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('kategori_statistiks')->truncate();
        DB::table('village_stats')->truncate();
        DB::table('statistik_kependudukans')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $sumberProfil = 'Profil Desa Sempan Tahun 2025';
        $sumberPerumahan = 'Pendataan Lengkap Perumahan Desa Sempan Tahun 2026';
        $perumahanSlugs = [
            'status_pekerjaan_dusun',
            'status_perkawinan_dusun',
            'prasarana_air_bersih_sanitasi',
            'prasarana_energi_penerangan',
            'status_hunian_dusun',
            'status_kepemilikan_rumah_dusun',
            'bahan_atap_rumah_dusun',
            'bahan_dinding_rumah_dusun',
            'bahan_lantai_rumah_dusun',
            'sumber_air_minum_dusun',
            'ketersediaan_jamban_dusun',
            'fasilitas_toilet_dusun',
            'fasilitas_pembuangan_tinja_dusun',
        ];

        $order = 1;
        foreach ($jsonData['kategori'] as $key => $cat) {
            $slug = $cat['id'];
            $nama = $cat['nama'];
            $data = $cat['data'] ?? [];
            $sumber = in_array($slug, $perumahanSlugs) ? $sumberPerumahan : $sumberProfil;
            $jsonData['kategori'][$key]['sumber'] = $sumber;

            // 1. Kategori Statistik
            DB::table('kategori_statistiks')->insert([
                'id' => $order,
                'slug' => $slug,
                'nama' => $nama,
                'sumber' => $sumber,
                'order' => $order,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // 2. Village Stats
            DB::table('village_stats')->insert([
                'id' => $order,
                'category' => $slug,
                'year' => 2025,
                'data' => json_encode($data, JSON_UNESCAPED_UNICODE),
                'file_path' => null,
                'created_at' => '2026-08-12 00:00:00',
                'updated_at' => '2026-08-12 00:00:00',
            ]);

            // 3. Populate StatistikKependudukan for frontend consumption
            $itemOrder = 1;
            foreach ($data as $item) {
                $label = '';
                $subLabel = null;
                $jumlahLaki = 0;
                $jumlahPerempuan = 0;
                $jumlahTotal = 0;
                $extraData = array_merge($item, ['sumber' => $sumber]);

                if (isset($item['dusun'])) {
                    if (isset($item['jumlah_rt'])) {
                        $label = $item['dusun'];
                        $jumlahTotal = (int)$item['jumlah_rt'];
                    } elseif (isset($item['rt'])) {
                        $label = $item['dusun'];
                        $subLabel = $item['rt'];
                        $jumlahTotal = 1;
                    } elseif (isset($item['status'])) {
                        $label = $item['status'] . ' (' . $item['dusun'] . ')';
                        $jumlahTotal = (int)($item['jumlah'] ?? 0);
                        if (isset($item['catatan'])) {
                            $subLabel = $item['catatan'];
                        }
                    } elseif (isset($item['bahan'])) {
                        $label = $item['bahan'] . ' (' . $item['dusun'] . ')';
                        $jumlahTotal = (int)($item['jumlah'] ?? 0);
                    } elseif (isset($item['sumber'])) {
                        $label = $item['sumber'] . ' (' . $item['dusun'] . ')';
                        $jumlahTotal = (int)($item['jumlah'] ?? 0);
                    } elseif (isset($item['fasilitas'])) {
                        $label = $item['fasilitas'] . ' (' . $item['dusun'] . ')';
                        $jumlahTotal = (int)($item['jumlah'] ?? 0);
                    }
                } elseif (isset($item['wilayah'])) {
                    $label = $item['wilayah'];
                    $jumlahTotal = (float)($item['luas_ha'] ?? 0);
                } elseif (isset($item['jenis_kelamin'])) {
                    $label = $item['jenis_kelamin'];
                    if (isset($item['jumlah'])) {
                        $jumlahTotal = (int)$item['jumlah'];
                    } else {
                        $jumlahTotal = (int)($item['2025'] ?? 0);
                    }
                } elseif (isset($item['interval_umur'])) {
                    $label = $item['interval_umur'];
                    $jumlahTotal = (int)($item['2025'] ?? 0);
                } elseif (isset($item['agama'])) {
                    $label = $item['agama'];
                    $jumlahTotal = (int)($item['2025'] ?? 0);
                } elseif (isset($item['kategori'])) {
                    $label = $item['kategori'];
                    $jumlahTotal = (int)($item['2025'] ?? 0);
                } elseif (isset($item['tingkat'])) {
                    $label = $item['tingkat'];
                    $jumlahLaki = (int)($item['2025_L'] ?? 0);
                    $jumlahPerempuan = (int)($item['2025_P'] ?? 0);
                    $jumlahTotal = $jumlahLaki + $jumlahPerempuan;
                } elseif (isset($item['sarana'])) {
                    $label = $item['sarana'];
                    $jumlahTotal = (int)($item['jumlah_unit'] ?? $item['jumlah'] ?? 0);
                } elseif (isset($item['pekerjaan'])) {
                    $label = $item['pekerjaan'];
                    $jumlahTotal = (int)($item['jumlah'] ?? 0);
                } elseif (isset($item['sektor'])) {
                    $label = $item['sektor'];
                    $jumlahTotal = (int)($item['jumlah_keluarga'] ?? 0);
                } elseif (isset($item['komoditas'])) {
                    $label = $item['komoditas'];
                    $subLabel = "Luas: {$item['luas_ha']} Ha, Prod: {$item['produktivitas_ton_ha']} Ton/Ha";
                    $jumlahTotal = (float)($item['luas_ha'] ?? 0);
                } elseif (isset($item['lembaga'])) {
                    $label = $item['lembaga'];
                    $jumlahTotal = (int)($item['jumlah'] ?? 0);
                } elseif (isset($item['prasarana'])) {
                    $label = $item['prasarana'];
                    $jumlahTotal = (int)($item['jumlah_unit'] ?? 0);
                }

                if ($label !== '') {
                    StatistikKependudukan::create([
                        'tahun' => 2025,
                        'kategori' => $slug,
                        'label' => $label,
                        'sub_label' => $subLabel,
                        'extra_data' => $extraData,
                        'jumlah_laki' => $jumlahLaki,
                        'jumlah_perempuan' => $jumlahPerempuan,
                        'jumlah_total' => $jumlahTotal,
                        'order' => $itemOrder++,
                    ]);
                }
            }

            $order++;
        }

        // Save back updated JSON to files
        $formattedJson = json_encode($jsonData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        file_put_contents(base_path('desa_sempan_data.json'), $formattedJson);
        if (file_exists('C:\Users\Gouang\Downloads\desa_sempan_data (1).json')) {
            file_put_contents('C:\Users\Gouang\Downloads\desa_sempan_data (1).json', $formattedJson);
        }

        // Trigger sync to Infographic
        StatistikKependudukan::syncToInfographic();
    }
}
