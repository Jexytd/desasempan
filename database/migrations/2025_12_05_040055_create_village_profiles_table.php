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
        Schema::create('village_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('village_name');
            $table->string('district');
            $table->string('regency');
            $table->string('province');
            $table->string('postal_code', 10);
            $table->string('area_size', 50);
            $table->integer('num_hamlets');
            $table->integer('num_rw');
            $table->integer('num_rt');
            $table->string('altitude', 50);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('village_profiles');
    }
};
