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
        Schema::table('statistik_kependudukans', function (Blueprint $table) {
            $table->decimal('jumlah_laki', 12, 2)->default(0)->change();
            $table->decimal('jumlah_perempuan', 12, 2)->default(0)->change();
            $table->decimal('jumlah_total', 12, 2)->default(0)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('statistik_kependudukans', function (Blueprint $table) {
            $table->integer('jumlah_laki')->default(0)->change();
            $table->integer('jumlah_perempuan')->default(0)->change();
            $table->integer('jumlah_total')->default(0)->change();
        });
    }
};
