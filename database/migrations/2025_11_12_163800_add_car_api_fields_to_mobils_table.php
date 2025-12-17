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
        Schema::table('mobils', function (Blueprint $table) {
            $table->string('year')->nullable()->after('merk');
            $table->string('model')->nullable()->after('year');
            $table->string('trim')->nullable()->after('model');
            $table->string('body_type')->nullable()->after('jenis');
            $table->string('engine')->nullable()->after('body_type');
            $table->string('transmission')->nullable()->after('engine');
            $table->string('fuel_type')->nullable()->after('transmission');
            $table->integer('api_trim_id')->nullable()->after('fuel_type');
            $table->json('api_data')->nullable()->after('api_trim_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mobils', function (Blueprint $table) {
            $table->dropColumn([
                'year',
                'model',
                'trim',
                'body_type',
                'engine',
                'transmission',
                'fuel_type',
                'api_trim_id',
                'api_data'
            ]);
        });
    }
};
