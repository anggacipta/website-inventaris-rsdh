<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MutasiBarang extends Model
{
    use HasFactory;

    protected $table = 'mutasi_barangs';

    protected $fillable = [
        'nomor_mutasi',
        'barang_id',
        'unit_kerja_asal_id',
        'unit_kerja_turunan_asal_id',
        'unit_kerja_tujuan_id',
        'unit_kerja_turunan_tujuan_id',
        'user_id',
        'tanggal_mutasi',
        'alasan_mutasi',
        'nama_penyerah',
        'nama_penerima',
        'keterangan',
    ];

    protected $casts = [
        'tanggal_mutasi' => 'date',
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'barang_id')->withTrashed();
    }

    public function unitKerjaAsal()
    {
        return $this->belongsTo(UnitKerja::class, 'unit_kerja_asal_id');
    }

    public function unitKerjaTurunanAsal()
    {
        return $this->belongsTo(UnitKerjaTurunan::class, 'unit_kerja_turunan_asal_id');
    }

    public function unitKerjaTujuan()
    {
        return $this->belongsTo(UnitKerja::class, 'unit_kerja_tujuan_id');
    }

    public function unitKerjaTurunanTujuan()
    {
        return $this->belongsTo(UnitKerjaTurunan::class, 'unit_kerja_turunan_tujuan_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}

