<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Barang extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = [];

    public function jenisBarang()
    {
        return $this->belongsTo(JenisBarang::class, 'jenis_barang_id');
    }

    public function merkBarang()
    {
        return $this->belongsTo(MerkBarang::class, 'merk_barang_id');
    }

    public function kondisiBarang()
    {
        return $this->belongsTo(KondisiBarang::class, 'kondisi_barang_id');
    }

    public function sumberPengadaan()
    {
        return $this->belongsTo(SumberPengadaan::class, 'sumber_pengadaan_id');
    }

    public function unitKerja()
    {
        return $this->belongsTo(UnitKerja::class, 'unit_kerja_id');
    }

    public function unitKerjaTurunan()
    {
        return $this->belongsTo(UnitKerjaTurunan::class, 'unit_kerja_turunan_id');
    }

    public function distributors()
    {
        return $this->belongsTo(Distributor::class, 'distributor_id');
    }

    public function maintenance()
    {
        return $this->hasMany(Maintenance::class, 'barang_id');
    }

    public function penggantianBarangMaintenance()
    {
        return $this->hasMany(Maintenance::class, 'penggantian_barang_id');
    }

    public function mutasi()
    {
        return $this->hasMany(MutasiBarang::class, 'barang_id')->orderBy('tanggal_mutasi', 'desc');
    }
}
