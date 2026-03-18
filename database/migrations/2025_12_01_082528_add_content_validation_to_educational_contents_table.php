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
            $table->foreignId('submitted_by_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('validated_by_id')->nullable()->constrained('users')->onDelete('set null');
            $table->enum('validation_status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('validation_notes')->nullable();
            $table->dateTime('validated_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('educational_contents', function (Blueprint $table) {
            $table->dropForeignIdFor('users', 'submitted_by_id');
            $table->dropForeignIdFor('users', 'validated_by_id');
            $table->dropColumn(['submitted_by_id', 'validated_by_id', 'validation_status', 'validation_notes', 'validated_at']);
        });
    }
};
