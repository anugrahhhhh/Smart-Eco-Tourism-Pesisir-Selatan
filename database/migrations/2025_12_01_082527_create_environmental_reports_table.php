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
        Schema::create('environmental_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('destination_id')->constrained()->onDelete('cascade');
            $table->foreignId('stakeholder_id')->constrained('users')->onDelete('cascade');
            $table->enum('report_type', ['damage', 'trash', 'pollution', 'wildlife', 'visitor_hotspot', 'other'])->default('other');
            $table->text('description');
            $table->text('impact')->nullable();
            $table->enum('severity', ['low', 'medium', 'high', 'critical'])->default('medium');
            $table->enum('status', ['reported', 'investigating', 'resolved'])->default('reported');
            $table->string('image')->nullable();
            $table->dateTime('reported_at')->useCurrent();
            $table->dateTime('resolved_at')->nullable();
            $table->text('action_taken')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('environmental_reports');
    }
};
