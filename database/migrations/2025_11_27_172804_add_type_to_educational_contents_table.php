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
        Schema::table('educational_contents', function (Blueprint $table) {
            $table->foreignId('destination_id')->nullable()->constrained()->onDelete('set null');
            $table->enum('type', ['article', 'video'])->default('article');
            $table->dropColumn('category');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('educational_contents', function (Blueprint $table) {
            $table->dropForeignKeyIfExists(['destination_id']);
            $table->dropColumn('destination_id');
            $table->dropColumn('type');
            $table->enum('category', ['marine_conservation', 'local_culture', 'ecotourism', 'sustainability']);
        });
    }
};
