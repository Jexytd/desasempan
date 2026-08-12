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
        Schema::create('publikasi_desa_cantiks', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('cover')->nullable();
            $table->date('jadwal_rilis')->nullable();
            $table->string('status_rilis')->default('Sudah Rilis'); // e.g., 'Sudah Rilis', 'Belum Rilis', 'Draft'
            $table->string('file_publikasi')->nullable();
            $table->text('deskripsi')->nullable();
            $table->integer('download_count')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('publikasi_desa_cantiks');
    }
};
