<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LogKalibrasiBarang extends Model
{
    use HasFactory;

    protected $table = 'log_kalibrasi_barang';

    protected $fillable = [
        'nama_barang',
        'unit_kerja',
        'kode_barang',
        'tanggal_kalibrasi',
        'no_sertifikat',
    ];
}

