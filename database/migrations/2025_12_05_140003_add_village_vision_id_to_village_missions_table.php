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
        Schema::table('village_missions', function (Blueprint $table) {
            $table->foreignId('village_vision_id')->nullable()->constrained()->cascadeOnDelete()->after('id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('village_missions', function (Blueprint $table) {
            $table->dropForeign(['village_vision_id']);
            $table->dropColumn('village_vision_id');
        });
    }
};
