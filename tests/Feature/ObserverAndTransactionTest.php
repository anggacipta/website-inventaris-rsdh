<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\JenisBarang;
use App\Models\KondisiBarang;
use App\Models\LogBarangTambah;
use App\Models\MerkBarang;
use App\Models\SumberPengadaan;
use App\Models\UnitKerja;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ObserverAndTransactionTest extends TestCase
{
    use DatabaseTransactions;

    public function test_barang_observer_automatically_creates_log_barang_tambah(): void
    {
        $unitKerja = UnitKerja::firstOrCreate(['unit_kerja' => 'Testing Unit Kerja'], ['kode_barang' => 'TST']);
        $jenis = JenisBarang::firstOrCreate(['jenis_barang' => 'Testing Jenis'], ['kode_barang' => 'TJS']);
        $merk = MerkBarang::firstOrCreate(['merk_barang' => 'Testing Merk']);
        $kondisi = KondisiBarang::firstOrCreate(['kondisi_barang' => 'Normal']);
        $sumber = SumberPengadaan::firstOrCreate(['sumber_pengadaan' => 'APBD']);

        $uniqueCode = 'TST-TJS-999999-' . date('Y');

        $barang = Barang::create([
            'nama_barang' => 'Alat Medis Uji Coba',
            'kode_barang' => $uniqueCode,
            'distributor' => 'PT Testing Medika',
            'no_akl_akd' => 'AKL-123456',
            'tahun_pengadaan' => now()->format('Y-m-d'),
            'tahun' => date('Y'),
            'harga' => 15000000,
            'keterangan' => 'Unit uji coba observer',
            'photo' => 'no_image.png',
            'no_seri' => 'SN-998877',
            'jenis_barang_id' => $jenis->id,
            'merk_barang_id' => $merk->id,
            'kondisi_barang_id' => $kondisi->id,
            'sumber_pengadaan_id' => $sumber->id,
            'unit_kerja_id' => $unitKerja->id,
        ]);

        $this->assertDatabaseHas('log_barang_tambah', [
            'kode_barang' => $uniqueCode,
            'nama_barang' => 'Alat Medis Uji Coba',
            'no_seri' => 'SN-998877',
        ]);
    }

    public function test_db_transaction_rolls_back_on_failure(): void
    {
        $uniqueCode = 'ERR-ROLLBACK-' . time();

        try {
            DB::transaction(function () use ($uniqueCode) {
                LogBarangTambah::create([
                    'nama_barang' => 'Barang Gagal',
                    'kode_barang' => $uniqueCode,
                    'tahun_pengadaan' => date('Y'),
                    'harga' => 10000,
                ]);

                // Simulasi kegagalan / error di tengah transaksi
                throw new \Exception('Simulated transaction failure');
            });
        } catch (\Exception $e) {
            // Expected
        }

        $this->assertDatabaseMissing('log_barang_tambah', [
            'kode_barang' => $uniqueCode,
        ]);
    }
}

