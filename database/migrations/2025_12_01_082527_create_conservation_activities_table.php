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
        Schema::create('conservation_activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('destination_id')->constrained()->onDelete('cascade');
            $table->foreignId('stakeholder_id')->constrained('users')->onDelete('cascade');
            $table->string('title');
            $table->text('description');
            $table->enum('category', ['wildlife', 'marine', 'forest', 'coastal', 'other'])->default('other');
            $table->enum('status', ['planned', 'in_progress', 'completed'])->default('planned');
            $table->dateTime('start_date');
            $table->dateTime('end_date')->nullable();
            $table->integer('volunteers_count')->default(0);
            $table->text('results')->nullable();
            $table->string('image')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('conservation_activities');
    }
};
