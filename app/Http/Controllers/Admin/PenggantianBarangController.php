<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\KondisiBarang;
use App\Models\Maintenance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenggantianBarangController extends Controller
{
    public function index()
    {
        $maintenances = Maintenance::query()
            ->whereHas('kondisiBarang', function ($query) {
                $query->where('kondisi_barang', 'like', 'Digantikan')
                    ->orWhere('kondisi_barang', 'like', 'digantikan');
            })
            ->with(['barang.unitKerja', 'kondisiBarang', 'penggantianBarang'])
            ->get();

        return view('dashboard.admin.penggantian_barang.index', compact('maintenances'));
    }

    public function edit($id)
    {
        $kondisiBarang = KondisiBarang::where('kondisi_barang', 'like', 'Digantikan')
            ->orWhere('kondisi_barang', 'like', 'digantikan')
            ->firstOrFail();

        $maintenance = Maintenance::with(['barang.unitKerja', 'barang.unitKerjaTurunan'])->findOrFail($id);

        // Hanya ambil barang pengganti yang kondisinya BUKAN Rusak, BUKAN Maintenance, BUKAN Digantikan,
        // serta BUKAN barang yang sedang digantikan itu sendiri.
        $barangs = Barang::query()
            ->where('id', '!=', $maintenance->barang_id)
            ->where(function ($query) use ($maintenance) {
                $query->whereHas('kondisiBarang', function ($q) {
                    $q->whereNotIn('kondisi_barang', [
                        'Rusak', 'rusak',
                        'Maintenance', 'maintenance',
                        'Maintenance Lanjutan', 'maintenance lanjutan',
                        'Digantikan', 'digantikan',
                    ]);
                });
                // Jika sebelumnya sudah pernah dipilih barang pengganti, tetap sertakan agar terseleksi
                if ($maintenance->penggantian_barang_id) {
                    $query->orWhere('id', $maintenance->penggantian_barang_id);
                }
            })
            ->with(['kondisiBarang', 'unitKerja'])
            ->orderBy('nama_barang')
            ->get();

        return view('dashboard.admin.penggantian_barang.edit', compact('maintenance', 'kondisiBarang', 'barangs'));
    }

    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'alasan_diganti' => 'required',
            'penggantian_barang_id' => 'required|exists:barangs,id',
            'kondisi_barang_id' => 'required|exists:kondisi_barangs,id',
            'barang_id' => 'required|exists:barangs,id',
        ]);

        return DB::transaction(function () use ($request, $id, $validatedData) {
            $maintenance = Maintenance::findOrFail($id);

            $maintenance->update([
                'alasan_diganti' => $validatedData['alasan_diganti'],
                'penggantian_barang_id' => $validatedData['penggantian_barang_id'],
                'kondisi_barang_id' => $validatedData['kondisi_barang_id'],
            ]);

            $barang = Barang::findOrFail($request->barang_id);
            $barang->update([
                'kondisi_barang_id' => $validatedData['kondisi_barang_id'],
            ]);

            return redirect()->route('penggantian.barang.index')->with('success', 'Barang berhasil digantikan');
        });
    }
}
