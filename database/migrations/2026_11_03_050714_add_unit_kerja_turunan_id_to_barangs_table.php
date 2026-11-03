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
        Schema::table('barangs', function (Blueprint $table) {
            $table->foreignId('unit_kerja_turunan_id')
                  ->nullable()
                  ->after('unit_kerja_id')
                  ->constrained('unit_kerja_turunans')
                  ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('barangs', function (Blueprint $table) {
            $table->dropForeign(['unit_kerja_turunan_id']);
            $table->dropColumn('unit_kerja_turunan_id');
        });
    }
};
