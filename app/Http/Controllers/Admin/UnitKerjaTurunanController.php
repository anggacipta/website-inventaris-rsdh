<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\UnitKerja;
use App\Models\UnitKerjaTurunan;
use Illuminate\Http\Request;

class UnitKerjaTurunanController extends Controller
{
    public function index()
    {
        $unitKerjas = UnitKerja::where('unit_kerja', '!=', 'Default Kategori')->orderBy('unit_kerja')->get();
        $turunans = UnitKerjaTurunan::with('unitKerja')->latest()->get();

        return view('dashboard.admin.unit_kerja_turunan.index', compact('unitKerjas', 'turunans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'unit_kerja_id' => 'required|exists:unit_kerjas,id',
            'nama_turunan' => 'required|string|max:255',
            'kode_barang' => 'nullable|string|max:50',
        ]);

        $data = $request->only(['unit_kerja_id', 'nama_turunan', 'kode_barang']);
        if (!empty($data['kode_barang'])) {
            $data['kode_barang'] = strtoupper($data['kode_barang']);
        }

        UnitKerjaTurunan::create($data);

        return redirect()->route('unit-kerja-turunan.index')
            ->with('success', 'Unit Kerja Turunan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $turunan = UnitKerjaTurunan::findOrFail($id);
        $unitKerjas = UnitKerja::where('unit_kerja', '!=', 'Default Kategori')->orderBy('unit_kerja')->get();

        return view('dashboard.admin.unit_kerja_turunan.edit', compact('turunan', 'unitKerjas'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'unit_kerja_id' => 'required|exists:unit_kerjas,id',
            'nama_turunan' => 'required|string|max:255',
            'kode_barang' => 'nullable|string|max:50',
        ]);

        $turunan = UnitKerjaTurunan::findOrFail($id);

        $data = $request->only(['unit_kerja_id', 'nama_turunan', 'kode_barang']);
        if (!empty($data['kode_barang'])) {
            $data['kode_barang'] = strtoupper($data['kode_barang']);
        }

        $turunan->update($data);

        return redirect()->route('unit-kerja-turunan.index')
            ->with('success', 'Unit Kerja Turunan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $turunan = UnitKerjaTurunan::findOrFail($id);

        // Reset foreign key on barangs table if referenced
        Barang::where('unit_kerja_turunan_id', $id)->update(['unit_kerja_turunan_id' => null]);

        $turunan->delete();

        return redirect()->route('unit-kerja-turunan.index')
            ->with('success', 'Unit Kerja Turunan berhasil dihapus.');
    }

    /**
     * Endpoint API JSON untuk AJAX Chained Dropdown
     */
    public function getByUnitKerja($unitKerjaId)
    {
        $turunans = UnitKerjaTurunan::where('unit_kerja_id', $unitKerjaId)
            ->orderBy('nama_turunan')
            ->get(['id', 'nama_turunan', 'kode_barang']);

        return response()->json($turunans);
    }
}

