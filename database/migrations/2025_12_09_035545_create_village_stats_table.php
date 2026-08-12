<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('village_stats', function (Blueprint $table) {
            $table->id();
            $table->integer('year')->nullable(); // Optional: to track year of stats
            $table->string('description')->nullable(); // Optional: e.g. "Data 2024"

            // Population & Households
            $table->unsignedInteger('population_total')->nullable();
            $table->unsignedInteger('male_total')->nullable();
            $table->unsignedInteger('female_total')->nullable();
            $table->unsignedInteger('households_total')->nullable();
            $table->float('avg_people_per_household')->nullable();

            // Area
            $table->unsignedInteger('area_total')->nullable();
            $table->unsignedInteger('area_sawah')->nullable();
            $table->unsignedInteger('area_lainnya')->nullable();

            // Admin Units
            $table->unsignedInteger('dusun_total')->nullable();
            $table->unsignedInteger('rw_total')->nullable();
            $table->unsignedInteger('rt_total')->nullable();

            // Age Groups
            $table->unsignedInteger('age_0_14')->nullable();
            $table->unsignedInteger('age_15_64')->nullable();
            $table->unsignedInteger('age_65_plus')->nullable();

            // Education
            $table->unsignedInteger('edu_sd')->nullable();
            $table->unsignedInteger('edu_smp')->nullable();
            $table->unsignedInteger('edu_sma')->nullable();
            $table->unsignedInteger('edu_d3')->nullable();
            $table->unsignedInteger('edu_s1')->nullable();
            $table->unsignedInteger('edu_s2_s3')->nullable();

            // Occupation
            $table->unsignedInteger('occ_petani')->nullable();
            $table->unsignedInteger('occ_wiraswasta')->nullable();
            $table->unsignedInteger('occ_pns')->nullable();
            $table->unsignedInteger('occ_buruh')->nullable();
            $table->unsignedInteger('occ_lainnya')->nullable();

            // Religion
            $table->unsignedInteger('religion_islam')->nullable();
            $table->unsignedInteger('religion_kristen')->nullable();
            $table->unsignedInteger('religion_katolik')->nullable();
            $table->unsignedInteger('religion_hindu')->nullable();
            $table->unsignedInteger('religion_buddha')->nullable();

            // Marital Status
            $table->unsignedInteger('status_belum_kawin')->nullable();
            $table->unsignedInteger('status_kawin')->nullable();
            $table->unsignedInteger('status_cerai_hidup')->nullable();
            $table->unsignedInteger('status_cerai_mati')->nullable();

            // Blood Type
            $table->unsignedInteger('blood_a')->nullable();
            $table->unsignedInteger('blood_b')->nullable();
            $table->unsignedInteger('blood_ab')->nullable();
            $table->unsignedInteger('blood_o')->nullable();
            $table->unsignedInteger('blood_unknown')->nullable();

            // Facilities
            $table->unsignedInteger('fac_school')->nullable();
            $table->unsignedInteger('fac_puskesmas')->nullable();
            $table->unsignedInteger('fac_masjid')->nullable();
            $table->unsignedInteger('fac_toko')->nullable();
            $table->unsignedInteger('fac_lapangan')->nullable();
            $table->unsignedInteger('fac_perpustakaan')->nullable();
            $table->unsignedInteger('fac_pasar')->nullable();
            $table->unsignedInteger('fac_balai_desa')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('village_stats');
    }
};
