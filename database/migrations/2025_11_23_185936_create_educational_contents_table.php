<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('educational_contents', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->enum('category', ['marine_conservation', 'local_culture', 'ecotourism', 'sustainability']);
            $table->text('content');
            $table->string('thumbnail')->nullable();
            $table->json('media')->nullable();
            $table->enum('status', ['published', 'draft'])->default('draft');
            $table->integer('view_count')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('educational_contents');
    }
};