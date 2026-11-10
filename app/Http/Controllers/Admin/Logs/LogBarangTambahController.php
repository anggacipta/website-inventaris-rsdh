<?php

namespace App\Http\Controllers\Admin\Logs;

use App\Http\Controllers\Controller;
use App\Models\LogBarangTambah;
use Illuminate\Http\Request;

class LogBarangTambahController extends Controller
{
    public function index(Request $request)
    {
        $bulan = $request->input('bulan');
        $tahun = $request->input('tahun');
        $query = LogBarangTambah::query()->orderBy('created_at', 'desc');

        if ($bulan) {
            $query->whereMonth('created_at', $bulan);
        }

        if ($tahun) {
            $query->whereYear('created_at', $tahun);
        }

        $logs = $query->get();
        return view('dashboard.admin.logs.log_barang_tambah.index', compact('logs'));
    }
}
