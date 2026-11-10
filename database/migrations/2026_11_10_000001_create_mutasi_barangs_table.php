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
        Schema::create('mutasi_barangs', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_mutasi')->unique();
            $table->foreignId('barang_id')->constrained('barangs')->onDelete('cascade');
            $table->foreignId('unit_kerja_asal_id')->constrained('unit_kerjas');
            $table->foreignId('unit_kerja_turunan_asal_id')->nullable()->constrained('unit_kerja_turunans')->nullOnDelete();
            $table->foreignId('unit_kerja_tujuan_id')->constrained('unit_kerjas');
            $table->foreignId('unit_kerja_turunan_tujuan_id')->nullable()->constrained('unit_kerja_turunans')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('tanggal_mutasi');
            $table->text('alasan_mutasi');
            $table->string('nama_penyerah')->nullable();
            $table->string('nama_penerima')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mutasi_barangs');
    }
};

