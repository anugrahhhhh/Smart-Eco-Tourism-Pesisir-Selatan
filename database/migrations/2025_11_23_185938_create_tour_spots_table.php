<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tour_spots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('virtual_tour_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->integer('order')->default(0);
            $table->text('description');
            $table->string('panorama_image');
            $table->decimal('position_x', 10, 2)->nullable();
            $table->decimal('position_y', 10, 2)->nullable();
            $table->decimal('position_z', 10, 2)->nullable();
            $table->json('hotspots')->nullable();
            $table->text('audio_guide')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tour_spots');
    }
};