<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\JenisBarang;
use App\Models\KondisiBarang;
use App\Models\MerkBarang;
use App\Models\MutasiBarang;
use App\Models\Role;
use App\Models\SumberPengadaan;
use App\Models\UnitKerja;
use App\Models\UnitKerjaTurunan;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class MutasiBarangTest extends TestCase
{
    use DatabaseTransactions;

    protected $user;
    protected $unitAsal;
    protected $turunanAsal;
    protected $unitTujuan;
    protected $turunanTujuan;
    protected $barang;

    protected function setUp(): void
    {
        parent::setUp();

        // Siapkan permission
        Permission::findOrCreate('read.barang');

        $this->unitAsal = UnitKerja::firstOrCreate(['unit_kerja' => 'Poli Anak Test'], ['kode_barang' => 'PAN']);
        $this->turunanAsal = UnitKerjaTurunan::firstOrCreate(['nama_turunan' => 'Kamar 101 Test', 'unit_kerja_id' => $this->unitAsal->id]);

        $this->unitTujuan = UnitKerja::firstOrCreate(['unit_kerja' => 'IGD Test'], ['kode_barang' => 'IGD']);
        $this->turunanTujuan = UnitKerjaTurunan::firstOrCreate(['nama_turunan' => 'Ruang Tindakan Test', 'unit_kerja_id' => $this->unitTujuan->id]);

        $role = Role::firstOrCreate(['name' => 'admin']);

        $this->user = User::factory()->create([
            'unit_kerja_id' => $this->unitAsal->id,
            'role_id' => $role->id,
        ]);
        $this->user->givePermissionTo('read.barang');

        $jenis = JenisBarang::firstOrCreate(['jenis_barang' => 'Alat Medis Mutasi'], ['kode_barang' => 'MED']);
        $merk = MerkBarang::firstOrCreate(['merk_barang' => 'Merk Mutasi']);
        $kondisi = KondisiBarang::firstOrCreate(['kondisi_barang' => 'Normal']);
        $sumber = SumberPengadaan::firstOrCreate(['sumber_pengadaan' => 'APBD']);

        $this->barang = Barang::create([
            'nama_barang' => 'Infusion Pump Mutasi',
            'kode_barang' => 'MUT-MED-0001-' . date('Y'),
            'distributor' => 'PT Suplier',
            'no_akl_akd' => 'AKL-998877',
            'tahun_pengadaan' => now()->format('Y-m-d'),
            'tahun' => date('Y'),
            'harga' => 25000000,
            'keterangan' => 'Barang uji mutasi',
            'photo' => 'no_image.png',
            'no_seri' => 'SN-MUT-01',
            'jenis_barang_id' => $jenis->id,
            'merk_barang_id' => $merk->id,
            'kondisi_barang_id' => $kondisi->id,
            'sumber_pengadaan_id' => $sumber->id,
            'unit_kerja_id' => $this->unitAsal->id,
            'unit_kerja_turunan_id' => $this->turunanAsal->id,
        ]);
    }

    public function test_user_can_view_mutasi_index(): void
    {
        $response = $this->actingAs($this->user)->get(route('mutasi.index'));
        $response->assertStatus(200);
        $response->assertSee('Riwayat Mutasi');
    }

    public function test_user_can_mutate_barang_and_update_location(): void
    {
        $payload = [
            'barang_id' => $this->barang->id,
            'unit_kerja_tujuan_id' => $this->unitTujuan->id,
            'unit_kerja_turunan_tujuan_id' => $this->turunanTujuan->id,
            'tanggal_mutasi' => now()->format('Y-m-d'),
            'alasan_mutasi' => 'Pemenuhan kebutuhan mendesak IGD',
            'nama_penyerah' => 'Budi Penyerah',
            'nama_penerima' => 'Siti Penerima',
            'keterangan' => 'Lengkap dengan kabel power',
        ];

        $response = $this->actingAs($this->user)->post(route('mutasi.store'), $payload);

        $response->assertRedirect(route('mutasi.index'));
        $response->assertSessionHas('success');

        // Pastikan tabel mutasi mencatat data asal dan tujuan dengan benar
        $this->assertDatabaseHas('mutasi_barangs', [
            'barang_id' => $this->barang->id,
            'unit_kerja_asal_id' => $this->unitAsal->id,
            'unit_kerja_turunan_asal_id' => $this->turunanAsal->id,
            'unit_kerja_tujuan_id' => $this->unitTujuan->id,
            'unit_kerja_turunan_tujuan_id' => $this->turunanTujuan->id,
            'nama_penyerah' => 'Budi Penyerah',
            'nama_penerima' => 'Siti Penerima',
        ]);

        // Pastikan lokasi barang ter-update ke unit kerja & kamar tujuan
        $this->barang->refresh();
        $this->assertEquals($this->unitTujuan->id, $this->barang->unit_kerja_id);
        $this->assertEquals($this->turunanTujuan->id, $this->barang->unit_kerja_turunan_id);
    }

    public function test_mutation_fails_if_destination_is_identical(): void
    {
        $payload = [
            'barang_id' => $this->barang->id,
            'unit_kerja_tujuan_id' => $this->unitAsal->id,
            'unit_kerja_turunan_tujuan_id' => $this->turunanAsal->id,
            'tanggal_mutasi' => now()->format('Y-m-d'),
            'alasan_mutasi' => 'Tes tujuan sama',
        ];

        $response = $this->actingAs($this->user)->post(route('mutasi.store'), $payload);

        $response->assertSessionHas('error');

        // Pastikan barang tidak berubah
        $this->barang->refresh();
        $this->assertEquals($this->unitAsal->id, $this->barang->unit_kerja_id);
    }

    public function test_user_can_view_asset_history_timeline(): void
    {
        $response = $this->actingAs($this->user)->get(route('mutasi.history', $this->barang->id));
        $response->assertStatus(200);
        $response->assertSee('Riwayat Jejak Pergerakan Aset');
        $response->assertSee($this->barang->nama_barang);
    }

    public function test_user_can_stream_bast_pdf(): void
    {
        $mutasi = MutasiBarang::create([
            'nomor_mutasi' => 'BAST/MUTASI/' . date('Ym') . '/9999',
            'barang_id' => $this->barang->id,
            'unit_kerja_asal_id' => $this->unitAsal->id,
            'unit_kerja_turunan_asal_id' => $this->turunanAsal->id,
            'unit_kerja_tujuan_id' => $this->unitTujuan->id,
            'unit_kerja_turunan_tujuan_id' => $this->turunanTujuan->id,
            'user_id' => $this->user->id,
            'tanggal_mutasi' => now()->format('Y-m-d'),
            'alasan_mutasi' => 'Uji cetak BAST',
            'nama_penyerah' => 'Staf Pengirim',
            'nama_penerima' => 'Staf Penerima',
        ]);

        $response = $this->actingAs($this->user)->get(route('mutasi.bast', $mutasi->id));
        $response->assertStatus(200);
        $this->assertStringContainsString('application/pdf', $response->headers->get('Content-Type'));
    }
}

