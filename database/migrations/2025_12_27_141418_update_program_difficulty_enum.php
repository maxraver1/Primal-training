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
        // 1. Expand the ENUM to include both legacy and tactical values
        DB::statement("ALTER TABLE programs MODIFY COLUMN difficulty ENUM('beginner', 'intermediate', 'advanced', 'RECRUIT', 'OPERATIVE', 'ELITE') NOT NULL");

        // 2. Promote legacy data to tactical counterparts
        DB::table('programs')->where('difficulty', 'beginner')->update(['difficulty' => 'RECRUIT']);
        DB::table('programs')->where('difficulty', 'intermediate')->update(['difficulty' => 'OPERATIVE']);
        DB::table('programs')->where('difficulty', 'advanced')->update(['difficulty' => 'ELITE']);

        // 3. Purge legacy options and lock in the and tactical schema
        DB::statement("ALTER TABLE programs MODIFY COLUMN difficulty ENUM('RECRUIT', 'OPERATIVE', 'ELITE') NOT NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // 1. Re-expand to allow rollback data
        DB::statement("ALTER TABLE programs MODIFY COLUMN difficulty ENUM('beginner', 'intermediate', 'advanced', 'RECRUIT', 'OPERATIVE', 'ELITE') NOT NULL");

        // 2. Revert data
        DB::table('programs')->where('difficulty', 'RECRUIT')->update(['difficulty' => 'beginner']);
        DB::table('programs')->where('difficulty', 'OPERATIVE')->update(['difficulty' => 'intermediate']);
        DB::table('programs')->where('difficulty', 'ELITE')->update(['difficulty' => 'advanced']);

        // 3. Lock back to legacy schema
        DB::statement("ALTER TABLE programs MODIFY COLUMN difficulty ENUM('beginner', 'intermediate', 'advanced') NOT NULL");
    }
};
