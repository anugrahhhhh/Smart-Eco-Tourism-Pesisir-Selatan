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
        Schema::table('conservation_activities', function (Blueprint $table) {
            $table->integer('max_volunteers')->nullable()->after('volunteers_count');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('conservation_activities', function (Blueprint $table) {
            $table->dropColumn('max_volunteers');
        });
    }
};
