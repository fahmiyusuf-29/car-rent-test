<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Change enum to allow BATAL status
        DB::statement("ALTER TABLE transaksis MODIFY COLUMN status ENUM('WAIT', 'PROSES', 'SELESAI', 'BATAL')");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert back to original enum values
        DB::statement("ALTER TABLE transaksis MODIFY COLUMN status ENUM('WAIT', 'PROSES', 'SELESAI')");
    }
};
