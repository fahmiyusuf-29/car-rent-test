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
        // Change jenis from ENUM to VARCHAR to support more car types
        DB::statement("ALTER TABLE mobils MODIFY jenis VARCHAR(50) NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert back to original ENUM (only if needed)
        DB::statement("ALTER TABLE mobils MODIFY jenis ENUM('sedan', 'MPV', 'SUV') NULL");
    }
};
