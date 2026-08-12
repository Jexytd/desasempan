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
        Schema::create('statistik_kependudukans', function (Blueprint $table) {
            $table->id();
            $table->integer('tahun')->default(2026);
            $table->string('kategori'); // penduduk, wilayah, usia, pendidikan, pekerjaan, agama, kewarganegaraan, lembaga_ekonomi
            $table->string('label'); // e.g. "Petani", "SD / Sederajat", "Dusun I", "0 - 14 Tahun"
            $table->string('sub_label')->nullable(); // e.g. RT info for Dusun ("RT 01, RT 02")
            $table->integer('jumlah_laki')->default(0);
            $table->integer('jumlah_perempuan')->default(0);
            $table->integer('jumlah_total')->default(0);
            $table->integer('order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('statistik_kependudukans');
    }
};
