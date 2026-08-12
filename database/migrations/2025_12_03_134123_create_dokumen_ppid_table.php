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
        Schema::create('dokumen_ppid', function (Blueprint $table) {
            $table->id();
            $table->string('nama_dokumen');
            $table->text('deskripsi')->nullable();
            $table->enum('kategori', ['peraturan', 'keuangan', 'perencanaan', 'lainnya'])->default('lainnya');
            $table->string('file_path');
            $table->string('file_type', 10);
            $table->integer('file_size'); // in bytes
            $table->integer('downloads_count')->default(0);
            $table->date('tanggal_upload');
            $table->timestamps();
            
            $table->index('kategori');
            $table->index('tanggal_upload');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dokumen_ppid');
    }
};
