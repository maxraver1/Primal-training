<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Expand standard ENUM to include tactical designations
        DB::statement("ALTER TABLE user_profiles MODIFY COLUMN experience ENUM('beginner', 'intermediate', 'advanced', 'RECRUIT', 'OPERATIVE', 'ELITE') NOT NULL DEFAULT 'RECRUIT'");

        // 2. Synchronize legacy data to the new tactical hierarchy
        DB::table('user_profiles')->where('experience', 'beginner')->update(['experience' => 'RECRUIT']);
        DB::table('user_profiles')->where('experience', 'intermediate')->update(['experience' => 'OPERATIVE']);
        DB::table('user_profiles')->where('experience', 'advanced')->update(['experience' => 'ELITE']);

        // 3. Decommission legacy terms and finalize and tactical schema
        DB::statement("ALTER TABLE user_profiles MODIFY COLUMN experience ENUM('RECRUIT', 'OPERATIVE', 'ELITE') NOT NULL DEFAULT 'RECRUIT'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Re-enable legacy terms for rollback
        DB::statement("ALTER TABLE user_profiles MODIFY COLUMN experience ENUM('beginner', 'intermediate', 'advanced', 'RECRUIT', 'OPERATIVE', 'ELITE') NOT NULL DEFAULT 'beginner'");

        // Restore legacy data
        DB::table('user_profiles')->where('experience', 'RECRUIT')->update(['experience' => 'beginner']);
        DB::table('user_profiles')->where('experience', 'OPERATIVE')->update(['experience' => 'intermediate']);
        DB::table('user_profiles')->where('experience', 'ELITE')->update(['experience' => 'advanced']);

        // Finalize legacy schema
        DB::statement("ALTER TABLE user_profiles MODIFY COLUMN experience ENUM('beginner', 'intermediate', 'advanced') NOT NULL DEFAULT 'beginner'");
    }
};
