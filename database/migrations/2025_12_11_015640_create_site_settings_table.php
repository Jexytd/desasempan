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
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('site_name')->default('Desa Sempan');
            $table->string('site_logo')->nullable();
            $table->text('site_description')->nullable();
            
            // Social Media
            $table->string('facebook_url')->nullable();
            $table->string('instagram_url')->nullable();
            $table->string('twitter_url')->nullable();
            $table->string('youtube_url')->nullable();
            
            // Contact
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->text('address')->nullable();
            
            // Working Hours
            $table->string('working_hours_monday_thursday')->default('08:00 - 15:00 WIB');
            $table->string('working_hours_friday')->default('08:00 - 11:00 WIB');
            $table->string('working_hours_saturday_sunday')->default('Tutup');
            
            // Footer
            $table->string('copyright_year')->default('2024');
            $table->string('copyright_text')->default('Desa Sempan. All Rights Reserved.');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
