<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\JenisBarang;
use App\Models\KondisiBarang;
use App\Models\MerkBarang;
use App\Models\Role;
use App\Models\SumberPengadaan;
use App\Models\UnitKerja;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class UmurPakaiAndKalibrasiAlertTest extends TestCase
{
    use DatabaseTransactions;

    protected $user;
    protected $unitKerja;
    protected $jenis;
    protected $merk;
    protected $kondisi;
    protected $sumber;

    protected function setUp(): void
    {
        parent::setUp();

        Permission::findOrCreate('read.barang');
        Permission::findOrCreate('update.barang');
        Permission::findOrCreate('dashboard');

        $this->unitKerja = UnitKerja::firstOrCreate(['unit_kerja' => 'Poli Radiologi Test'], ['kode_barang' => 'RAD']);
        $this->jenis = JenisBarang::firstOrCreate(['jenis_barang' => 'Alat Medis Radiologi'], ['kode_barang' => 'AMR']);
        $this->merk = MerkBarang::firstOrCreate(['merk_barang' => 'Siemens Test']);
        $this->kondisi = KondisiBarang::firstOrCreate(['kondisi_barang' => 'Normal']);
        $this->sumber = SumberPengadaan::firstOrCreate(['sumber_pengadaan' => 'APBD Test']);

        $role = Role::firstOrCreate(['name' => 'admin']);
        $this->user = User::factory()->create([
            'unit_kerja_id' => $this->unitKerja->id,
            'role_id' => $role->id,
        ]);
        $this->user->givePermissionTo(['read.barang', 'update.barang', 'dashboard']);
    }

    public function test_barang_accessors_calculate_umur_pakai_and_status_correctly(): void
    {
        // Barang dibeli 6 tahun lalu dengan umur ekonomis 5 tahun -> harus 'habis'
        $barangExpired = Barang::create([
            'nama_barang' => 'USG Lawas',
            'kode_barang' => 'RAD-AMR-000001-' . (date('Y') - 6),
            'distributor' => 'PT Test',
            'tahun_pengadaan' => Carbon::now()->subYears(6)->format('Y-m-d'),
            'tahun' => (string) (date('Y') - 6),
            'umur_ekonomis' => 5,
            'harga' => 50000000,
            'photo' => 'no_image.png',
            'jenis_barang_id' => $this->jenis->id,
            'merk_barang_id' => $this->merk->id,
            'kondisi_barang_id' => $this->kondisi->id,
            'sumber_pengadaan_id' => $this->sumber->id,
            'unit_kerja_id' => $this->unitKerja->id,
        ]);

        $this->assertEquals('habis', $barangExpired->status_umur_pakai['status']);
        $this->assertLessThan(0, $barangExpired->sisa_umur_hari);

        // Barang baru dibeli 1 tahun lalu dengan umur 5 tahun -> status 'aman'
        $barangBaru = Barang::create([
            'nama_barang' => 'USG Anyar',
            'kode_barang' => 'RAD-AMR-000002-' . date('Y'),
            'distributor' => 'PT Test',
            'tahun_pengadaan' => Carbon::now()->subYear()->format('Y-m-d'),
            'tahun' => date('Y'),
            'umur_ekonomis' => 5,
            'harga' => 120000000,
            'photo' => 'no_image.png',
            'jenis_barang_id' => $this->jenis->id,
            'merk_barang_id' => $this->merk->id,
            'kondisi_barang_id' => $this->kondisi->id,
            'sumber_pengadaan_id' => $this->sumber->id,
            'unit_kerja_id' => $this->unitKerja->id,
        ]);

        $this->assertEquals('aman', $barangBaru->status_umur_pakai['status']);
        $this->assertGreaterThan(0, $barangBaru->sisa_umur_hari);
    }

    public function test_barang_calibration_status_and_due_date_detection(): void
    {
        // Barang kalibrasi expired (14 bulan lalu)
        $barangKalibrasiExpired = Barang::create([
            'nama_barang' => 'X-Ray Machine',
            'kode_barang' => 'RAD-AMR-000003-' . date('Y'),
            'distributor' => 'PT Test',
            'tahun_pengadaan' => Carbon::now()->subYears(2)->format('Y-m-d'),
            'tahun' => date('Y'),
            'umur_ekonomis' => 5,
            'tanggal_kalibrasi' => Carbon::now()->subMonths(14)->format('Y-m-d'),
            'tgl_expired_kalibrasi' => Carbon::now()->subMonths(2)->format('Y-m-d'),
            'harga' => 300000000,
            'photo' => 'no_image.png',
            'jenis_barang_id' => $this->jenis->id,
            'merk_barang_id' => $this->merk->id,
            'kondisi_barang_id' => $this->kondisi->id,
            'sumber_pengadaan_id' => $this->sumber->id,
            'unit_kerja_id' => $this->unitKerja->id,
        ]);

        $this->assertEquals('expired', $barangKalibrasiExpired->status_kalibrasi['status']);

        // Barang kalibrasi jatuh tempo dalam 15 hari
        $barangKalibrasiSegera = Barang::create([
            'nama_barang' => 'CT Scan',
            'kode_barang' => 'RAD-AMR-000004-' . date('Y'),
            'distributor' => 'PT Test',
            'tahun_pengadaan' => Carbon::now()->subYear()->format('Y-m-d'),
            'tahun' => date('Y'),
            'umur_ekonomis' => 8,
            'tanggal_kalibrasi' => Carbon::now()->subMonths(11)->subDays(15)->format('Y-m-d'),
            'tgl_expired_kalibrasi' => Carbon::now()->addDays(15)->format('Y-m-d'),
            'harga' => 800000000,
            'photo' => 'no_image.png',
            'jenis_barang_id' => $this->jenis->id,
            'merk_barang_id' => $this->merk->id,
            'kondisi_barang_id' => $this->kondisi->id,
            'sumber_pengadaan_id' => $this->sumber->id,
            'unit_kerja_id' => $this->unitKerja->id,
        ]);

        $this->assertEquals('segera', $barangKalibrasiSegera->status_kalibrasi['status']);
    }

    public function test_kalibrasi_index_filters_and_counters(): void
    {
        $response = $this->actingAs($this->user)->get(route('kalibrasi.barang.index'));
        $response->assertStatus(200);
        $response->assertViewHas('countExpired');
        $response->assertViewHas('countSegera');
        $response->assertViewHas('countAman');

        // Test filter status=expired
        $responseExpired = $this->actingAs($this->user)->get(route('kalibrasi.barang.index', ['status' => 'expired']));
        $responseExpired->assertStatus(200);
    }

    public function test_dashboard_renders_with_alert_indicators(): void
    {
        $response = $this->actingAs($this->user)->get(route('dashboard.index'));
        $response->assertStatus(200);
        $response->assertViewHas('totalKalibrasiExpired');
        $response->assertViewHas('totalKalibrasiSegera');
        $response->assertViewHas('totalUmurPakaiHabis');
    }
}
