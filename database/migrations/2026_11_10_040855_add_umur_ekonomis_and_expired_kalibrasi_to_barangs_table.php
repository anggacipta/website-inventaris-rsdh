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
        Schema::table('barangs', function (Blueprint $table) {
            $table->unsignedInteger('umur_ekonomis')->default(5)->after('harga')->comment('Masa pakai ekonomis dalam tahun');
            $table->date('tgl_expired_kalibrasi')->nullable()->after('tanggal_kalibrasi')->comment('Tanggal jatuh tempo sertifikat kalibrasi');
        });

        // Inisialisasi data eksisting jika tanggal_kalibrasi sudah ada
        DB::statement("UPDATE barangs SET tgl_expired_kalibrasi = DATE_ADD(tanggal_kalibrasi, INTERVAL 1 YEAR) WHERE tanggal_kalibrasi IS NOT NULL AND tgl_expired_kalibrasi IS NULL");
        DB::statement("UPDATE barangs SET umur_ekonomis = 5 WHERE umur_ekonomis IS NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('barangs', function (Blueprint $table) {
            $table->dropColumn(['umur_ekonomis', 'tgl_expired_kalibrasi']);
        });
    }
};
