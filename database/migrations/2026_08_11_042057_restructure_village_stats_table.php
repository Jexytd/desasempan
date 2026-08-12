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
        Schema::dropIfExists('village_stats');

        Schema::create('village_stats', function (Blueprint $table) {
            $table->id();
            $table->string('category')->unique(); // e.g., 'pendidikan', 'agama', 'usia'
            $table->json('data')->nullable(); // Store dynamic fields here
            $table->string('file_path')->nullable(); // Optional file upload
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
