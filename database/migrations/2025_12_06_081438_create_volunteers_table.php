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
        Schema::create('volunteers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('conservation_activity_id')->constrained('conservation_activities')->cascadeOnDelete();
            $table->string('status')->default('pending');
            $table->text('motivation')->nullable();
            $table->integer('hours_contributed')->default(0);
            $table->timestamps();
            
            $table->unique(['user_id', 'conservation_activity_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('volunteers');
    }
};
