<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UnitKerjaTurunan extends Model
{
    use HasFactory;

    protected $table = 'unit_kerja_turunans';

    protected $fillable = [
        'unit_kerja_id',
        'nama_turunan',
        'kode_barang',
    ];

    public function unitKerja()
    {
        return $this->belongsTo(UnitKerja::class, 'unit_kerja_id');
    }

    public function barangs()
    {
        return $this->hasMany(Barang::class, 'unit_kerja_turunan_id');
    }
}

