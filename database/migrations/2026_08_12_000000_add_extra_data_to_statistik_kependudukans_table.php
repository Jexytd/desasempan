<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Menambahkan kolom extra_data (JSON) untuk menyimpan data tambahan seperti rw_list, dll.
     */
    public function up(): void
    {
        Schema::table('statistik_kependudukans', function (Blueprint $table) {
            $table->json('extra_data')->nullable()->after('sub_label');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('statistik_kependudukans', function (Blueprint $table) {
            $table->dropColumn('extra_data');
        });
    }
};
