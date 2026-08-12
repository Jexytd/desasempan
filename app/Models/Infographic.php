<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Infographic extends Model
{
    protected static function booted(): void
    {
        static::saving(function (Infographic $infographic) {
            if ($infographic->male_total && $infographic->female_total) {
                $infographic->population_total = $infographic->male_total + $infographic->female_total;
            }
            if ($infographic->households_total && $infographic->population_total) {
                $infographic->avg_people_per_household = round($infographic->population_total / $infographic->households_total, 1);
            }
        });
    }

    public function getPopulationTotalAttribute($value)
    {
        if ($this->male_total && $this->female_total) {
            return $this->male_total + $this->female_total;
        }
        return $value;
    }

    protected $fillable = [
        'hero_title',
        'hero_subtitle',
        'hero_image_url',
        'population_total',
        'male_total',
        'female_total',
        'households_total',
        'avg_people_per_household',
        'area_total',
        'area_sawah',
        'area_lainnya',
        'dusun_total',
        'rw_total',
        'rt_total',
        'age_0_14',
        'age_15_64',
        'age_65_plus',
        'edu_sd',
        'edu_smp',
        'edu_sma',
        'edu_d3',
        'edu_s1',
        'edu_s2_s3',
        'occ_petani',
        'occ_wiraswasta',
        'occ_pns',
        'occ_buruh',
        'occ_lainnya',
        'religion_islam',
        'religion_kristen',
        'religion_katolik',
        'religion_hindu',
        'religion_buddha',
        'status_belum_kawin',
        'status_kawin',
        'status_cerai_hidup',
        'status_cerai_mati',
        'blood_a',
        'blood_b',
        'blood_ab',
        'blood_o',
        'blood_unknown',
        'fac_school',
        'fac_puskesmas',
        'fac_masjid',
        'fac_toko',
        'fac_lapangan',
        'fac_perpustakaan',
        'fac_pasar',
        'fac_balai_desa',
    ];

    protected $casts = [
        'avg_people_per_household' => 'float',
        'population_total' => 'integer',
        'male_total' => 'integer',
        'female_total' => 'integer',
        'households_total' => 'integer',
        'area_total' => 'integer',
        'area_sawah' => 'integer',
        'area_lainnya' => 'integer',
        'dusun_total' => 'integer',
        'rw_total' => 'integer',
        'rt_total' => 'integer',
        'age_0_14' => 'integer',
        'age_15_64' => 'integer',
        'age_65_plus' => 'integer',
        'edu_sd' => 'integer',
        'edu_smp' => 'integer',
        'edu_sma' => 'integer',
        'edu_d3' => 'integer',
        'edu_s1' => 'integer',
        'edu_s2_s3' => 'integer',
        'occ_petani' => 'integer',
        'occ_wiraswasta' => 'integer',
        'occ_pns' => 'integer',
        'occ_buruh' => 'integer',
        'occ_lainnya' => 'integer',
        'religion_islam' => 'integer',
        'religion_kristen' => 'integer',
        'religion_katolik' => 'integer',
        'religion_hindu' => 'integer',
        'religion_buddha' => 'integer',
        'status_belum_kawin' => 'integer',
        'status_kawin' => 'integer',
        'status_cerai_hidup' => 'integer',
        'status_cerai_mati' => 'integer',
        'blood_a' => 'integer',
        'blood_b' => 'integer',
        'blood_ab' => 'integer',
        'blood_o' => 'integer',
        'blood_unknown' => 'integer',
        'fac_school' => 'integer',
        'fac_puskesmas' => 'integer',
        'fac_masjid' => 'integer',
        'fac_toko' => 'integer',
        'fac_lapangan' => 'integer',
        'fac_perpustakaan' => 'integer',
        'fac_pasar' => 'integer',
        'fac_balai_desa' => 'integer',
    ];
}

