<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Converts unsigned integer columns in village_stats to signed integers
     * so that negative values (e.g. from calculation differences) don't cause
     * SQLSTATE[22003] "Numeric value out of range" errors.
     */
    public function up(): void
    {
        // Use raw ALTER TABLE for MySQL to change UNSIGNED INT to signed INT
        $columns = [
            'population_total', 'male_total', 'female_total', 'households_total',
            'area_total', 'area_sawah', 'area_lainnya',
            'dusun_total', 'rw_total', 'rt_total',
            'age_0_14', 'age_15_64', 'age_65_plus',
            'edu_sd', 'edu_smp', 'edu_sma', 'edu_d3', 'edu_s1', 'edu_s2_s3',
            'occ_petani', 'occ_wiraswasta', 'occ_pns', 'occ_buruh', 'occ_lainnya',
            'religion_islam', 'religion_kristen', 'religion_katolik', 'religion_hindu', 'religion_buddha',
            'status_belum_kawin', 'status_kawin', 'status_cerai_hidup', 'status_cerai_mati',
            'blood_a', 'blood_b', 'blood_ab', 'blood_o', 'blood_unknown',
            'fac_school', 'fac_puskesmas', 'fac_masjid', 'fac_toko',
            'fac_lapangan', 'fac_perpustakaan', 'fac_pasar', 'fac_balai_desa',
        ];

        $alterParts = array_map(fn($col) => "MODIFY COLUMN `{$col}` INT(11) NULL DEFAULT NULL", $columns);
        DB::statement('ALTER TABLE `village_stats` ' . implode(', ', $alterParts));
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $columns = [
            'population_total', 'male_total', 'female_total', 'households_total',
            'area_total', 'area_sawah', 'area_lainnya',
            'dusun_total', 'rw_total', 'rt_total',
            'age_0_14', 'age_15_64', 'age_65_plus',
            'edu_sd', 'edu_smp', 'edu_sma', 'edu_d3', 'edu_s1', 'edu_s2_s3',
            'occ_petani', 'occ_wiraswasta', 'occ_pns', 'occ_buruh', 'occ_lainnya',
            'religion_islam', 'religion_kristen', 'religion_katolik', 'religion_hindu', 'religion_buddha',
            'status_belum_kawin', 'status_kawin', 'status_cerai_hidup', 'status_cerai_mati',
            'blood_a', 'blood_b', 'blood_ab', 'blood_o', 'blood_unknown',
            'fac_school', 'fac_puskesmas', 'fac_masjid', 'fac_toko',
            'fac_lapangan', 'fac_perpustakaan', 'fac_pasar', 'fac_balai_desa',
        ];

        $alterParts = array_map(fn($col) => "MODIFY COLUMN `{$col}` INT(10) UNSIGNED NULL DEFAULT NULL", $columns);
        DB::statement('ALTER TABLE `village_stats` ' . implode(', ', $alterParts));
    }
};
