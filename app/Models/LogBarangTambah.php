<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LogBarangTambah extends Model
{
    use HasFactory;

    protected $table = 'log_barang_tambah';

    protected $fillable = [
        'nama_barang',
        'no_akl_akd',
        'tahun_pengadaan',
        'harga',
        'keterangan',
        'kode_barang',
        'no_seri',
    ];
}

