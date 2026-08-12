<?php

namespace Database\Seeders;

use App\Models\Infographic;
use Illuminate\Database\Seeder;

class InfographicSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure we only have one main infographic record
        if (Infographic::count() > 0) {
            return;
        }

        Infographic::create([
            'hero_title' => 'Statistik Desa Sempan',
            'hero_subtitle' => 'Data Kependudukan dan Potensi Wilayah Terkini',
            'hero_image_url' => null, // Placeholder or allow null

            // Kependudukan Dasar
            'population_total' => 5420,
            'male_total' => 2750,
            'female_total' => 2670,
            'households_total' => 1250,
            'avg_people_per_household' => 4.3,

            // Wilayah
            'area_total' => 850, // Ha
            'area_sawah' => 320,
            'area_lainnya' => 530,
            'dusun_total' => 6,
            'rw_total' => 12,
            'rt_total' => 24,

            // Usia
            'age_0_14' => 1200,
            'age_15_64' => 3800,
            'age_65_plus' => 420,

            // Pendidikan
            'edu_sd' => 1500,
            'edu_smp' => 1200,
            'edu_sma' => 900,
            'edu_d3' => 150,
            'edu_s1' => 250,
            'edu_s2_s3' => 20,

            // Pekerjaan
            'occ_petani' => 1800,
            'occ_wiraswasta' => 500,
            'occ_pns' => 120,
            'occ_buruh' => 600,
            'occ_lainnya' => 400,

            // Agama
            'religion_islam' => 5000,
            'religion_kristen' => 300,
            'religion_katolik' => 100,
            'religion_hindu' => 10,
            'religion_buddha' => 10,

            // Status Perkawinan
            'status_belum_kawin' => 2000,
            'status_kawin' => 3000,
            'status_cerai_hidup' => 100,
            'status_cerai_mati' => 320,

            // Golongan Darah
            'blood_a' => 1000,
            'blood_b' => 1100,
            'blood_ab' => 400,
            'blood_o' => 1500,
            'blood_unknown' => 1420,

            // Fasilitas
            'fac_school' => 5,
            'fac_puskesmas' => 1,
            'fac_masjid' => 7,
            'fac_toko' => 45,
            'fac_lapangan' => 2,
            'fac_perpustakaan' => 1,
            'fac_pasar' => 1,
            'fac_balai_desa' => 1,
        ]);
    }
}
