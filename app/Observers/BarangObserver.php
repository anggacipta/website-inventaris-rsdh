<?php

namespace App\Observers;

use App\Models\Barang;
use App\Models\LogBarangTambah;

class BarangObserver
{
    /**
     * Handle the Barang "created" event.
     */
    public function created(Barang $barang): void
    {
        LogBarangTambah::create([
            'nama_barang' => $barang->nama_barang,
            'kode_barang' => $barang->kode_barang,
            'no_akl_akd' => $barang->no_akl_akd,
            'tahun_pengadaan' => $barang->tahun ?? ($barang->tahun_pengadaan ? date('Y', strtotime($barang->tahun_pengadaan)) : date('Y')),
            'harga' => $barang->harga,
            'keterangan' => $barang->keterangan,
            'no_seri' => $barang->no_seri,
        ]);
    }
}

