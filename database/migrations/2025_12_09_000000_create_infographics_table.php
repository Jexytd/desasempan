<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('infographics', function (Blueprint $table) {
            $table->id();
            $table->string('hero_title')->nullable();
            $table->string('hero_subtitle')->nullable();
            $table->string('hero_image_url')->nullable();
            $table->unsignedInteger('population_total')->default(0);
            $table->unsignedInteger('male_total')->default(0);
            $table->unsignedInteger('female_total')->default(0);
            $table->unsignedInteger('households_total')->default(0);
            $table->float('avg_people_per_household')->default(0);
            $table->unsignedInteger('area_total')->default(0);
            $table->unsignedInteger('area_sawah')->default(0);
            $table->unsignedInteger('area_lainnya')->default(0);
            $table->unsignedInteger('dusun_total')->default(0);
            $table->unsignedInteger('rw_total')->default(0);
            $table->unsignedInteger('rt_total')->default(0);
            $table->unsignedInteger('age_0_14')->default(0);
            $table->unsignedInteger('age_15_64')->default(0);
            $table->unsignedInteger('age_65_plus')->default(0);
            $table->unsignedInteger('edu_sd')->default(0);
            $table->unsignedInteger('edu_smp')->default(0);
            $table->unsignedInteger('edu_sma')->default(0);
            $table->unsignedInteger('edu_d3')->default(0);
            $table->unsignedInteger('edu_s1')->default(0);
            $table->unsignedInteger('edu_s2_s3')->default(0);
            $table->unsignedInteger('occ_petani')->default(0);
            $table->unsignedInteger('occ_wiraswasta')->default(0);
            $table->unsignedInteger('occ_pns')->default(0);
            $table->unsignedInteger('occ_buruh')->default(0);
            $table->unsignedInteger('occ_lainnya')->default(0);
            $table->unsignedInteger('religion_islam')->default(0);
            $table->unsignedInteger('religion_kristen')->default(0);
            $table->unsignedInteger('religion_katolik')->default(0);
            $table->unsignedInteger('religion_hindu')->default(0);
            $table->unsignedInteger('religion_buddha')->default(0);
            $table->unsignedInteger('status_belum_kawin')->default(0);
            $table->unsignedInteger('status_kawin')->default(0);
            $table->unsignedInteger('status_cerai_hidup')->default(0);
            $table->unsignedInteger('status_cerai_mati')->default(0);
            $table->unsignedInteger('blood_a')->default(0);
            $table->unsignedInteger('blood_b')->default(0);
            $table->unsignedInteger('blood_ab')->default(0);
            $table->unsignedInteger('blood_o')->default(0);
            $table->unsignedInteger('blood_unknown')->default(0);
            $table->unsignedInteger('fac_school')->default(0);
            $table->unsignedInteger('fac_puskesmas')->default(0);
            $table->unsignedInteger('fac_masjid')->default(0);
            $table->unsignedInteger('fac_toko')->default(0);
            $table->unsignedInteger('fac_lapangan')->default(0);
            $table->unsignedInteger('fac_perpustakaan')->default(0);
            $table->unsignedInteger('fac_pasar')->default(0);
            $table->unsignedInteger('fac_balai_desa')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('infographics');
    }
};

