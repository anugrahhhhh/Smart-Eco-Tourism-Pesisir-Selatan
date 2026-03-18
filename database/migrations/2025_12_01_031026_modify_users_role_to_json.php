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
        \DB::statement("
            ALTER TABLE users 
            ADD COLUMN roles JSON AFTER email
        ");

        \DB::table('users')->get()->each(function ($user) {
            \DB::table('users')
                ->where('id', $user->id)
                ->update(['roles' => json_encode([$user->role ?? 'tourist'])]);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('roles');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'tourist', 'stakeholder'])->default('tourist')->after('email');
        });
    }
};
