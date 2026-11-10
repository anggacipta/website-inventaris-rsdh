<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Distributor;
use App\Models\JenisBarang;
use App\Models\KondisiBarang;
use App\Models\MerkBarang;
use App\Models\SumberPengadaan;
use App\Models\UnitKerja;
use App\Models\UnitKerjaTurunan;
use Barryvdh\DomPDF\Facade\Pdf;
use Dompdf\Options;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $unitKerjaId = $user->unit_kerja_id;
        $search = $request->input('search');
        $unitKerja = $request->input('unit_kerja');
        $jenisBarang = $request->input('jenis_barang');

        $query = Barang::query();

        // Filter Barang by search and select query
        if ($search) {
            if (in_array($unitKerjaId, [UnitKerja::where('unit_kerja', 'Logistik')->first()->id, UnitKerja::where('unit_kerja', 'IPSRS')->first()->id])) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_barang', 'like', '%' . $search . '%')
                        ->orWhere('kode_barang', 'like', '%' . $search . '%')
                        ->orWhere('distributor', 'like', '%' . $search . '%');
                });
            } else {
                $query->where('unit_kerja_id', $unitKerjaId)
                    ->where(function ($q) use ($search) {
                        $q->where('nama_barang', 'like', '%' . $search . '%')
                            ->orWhere('kode_barang', 'like', '%' . $search . '%')
                            ->orWhere('distributor', 'like', '%' . $search . '%');
                    });
            }
        }

        if ($unitKerja) {
            $query->whereHas('unitKerja', function ($q) use ($request) {
                $q->where('unit_kerja', $request->unit_kerja);
            });
        }

        if ($jenisBarang) {
            $query->whereHas('jenisBarang', function ($q) use ($request) {
                $q->where('jenis_barang', $request->jenis_barang);
            });
        }
        // End

        // Get all Barang if the user is from Logistik or IPSRS
        if (in_array($unitKerjaId, [UnitKerja::where('unit_kerja', 'Logistik')->first()->id, UnitKerja::where('unit_kerja', 'IPSRS')->first()->id])) {
            $query->withoutTrashed()->with('jenisBarang', 'merkBarang', 'kondisiBarang', 'sumberPengadaan', 'unitKerja', 'unitKerjaTurunan', 'distributors')->orderBy('created_at', 'desc');
        } else {
            // Get Barang by unit kerja if the user is not from Logistik or IPSRS
            $query->where('unit_kerja_id', $unitKerjaId)
                ->whereHas('kondisiBarang', function ($query) {
                    $query->where('kondisi_barang', '!=', 'Rusak');
                })
                ->withoutTrashed()->with('jenisBarang', 'merkBarang', 'kondisiBarang', 'sumberPengadaan', 'unitKerja', 'unitKerjaTurunan', 'distributors')->orderBy('created_at', 'desc');
        }

        $barangs = $query->paginate(10)->appends($request->except('page'));
        $unitKerjas = UnitKerja::query()->where('unit_kerja', '!=', 'Default Kategori')->get();
        $jenisBarangs = JenisBarang::query()->where('jenis_barang', '!=', 'Default Kategori')->get();

        return view('dashboard.admin.barang.index', compact('barangs', 'unitKerjas', 'jenisBarangs'));
    }

    public function trash()
    {
        $unitKerjas = UnitKerja::query()->where('unit_kerja', '!=', 'Default Kategori')->get();
        $jenisBarangs = JenisBarang::query()->where('jenis_barang', '!=', 'Default Kategori')->get();
        $barangs = Barang::onlyTrashed()->with('jenisBarang', 'merkBarang', 'kondisiBarang', 'sumberPengadaan', 'unitKerja', 'unitKerjaTurunan', 'distributors')->paginate(10);
        return view('dashboard.admin.barang.index_barang_dihapus', compact('barangs', 'unitKerjas', 'jenisBarangs'));
    }

    public function restore($id)
    {
        $barang = Barang::withTrashed()->find($id);

        if ($barang) {
            $barang->restore();
            return redirect()->route('barang.index')->with('success', 'Barang berhasil dipulihkan');
        }

        return redirect()->route('barang.index')->with('error', 'Barang tidak ditemukan');
    }

    public function create()
    {
        $unit_kerjas = UnitKerja::query()->where('unit_kerja', '!=', 'Default Kategori')->get();
        $merk_barangs = MerkBarang::query()->where('merk_barang', '!=', 'Default Kategori')->get();
        $jenis_barangs = JenisBarang::query()->where('jenis_barang', '!=', 'Default Kategori')->get();
        $kondisi_barangs = KondisiBarang::query()->where('kondisi_barang', '!=', 'Default Kategori')->get();
        $sumber_pengadaans = SumberPengadaan::query()->where('sumber_pengadaan', '!=', 'Default Kategori')->get();
        $distributors = Distributor::query()->where('nama_distributor', '!=', 'Default Kategori')->get();
        return view('dashboard.admin.barang.create', compact('unit_kerjas', 'merk_barangs',
            'jenis_barangs', 'kondisi_barangs', 'sumber_pengadaans', 'distributors'));
    }

    public function store(Request $request)
    {
        $barangData = $request->validate([
            'nama_barang' => 'required',
            'kode_barang' => 'required',
            'unit_kerja_id' => 'required',
            'unit_kerja_turunan_id' => 'nullable|exists:unit_kerja_turunans,id',
            'kondisi_barang_id' => 'required',
            'jenis_barang_id' => 'required',
            'merk_barang_id' => 'required',
            'sumber_pengadaan_id' => 'required',
            'distributor_id' => 'nullable',
            'tahun_pengadaan' => 'required|date_format:m/d/Y',
            'harga' => 'required',
            'umur_ekonomis' => 'nullable|integer|min:1',
            'no_seri' => 'nullable',
            'no_akl_akd' => 'nullable',
            'tahun' => 'required',
            'keterangan' => 'nullable',
            'tanggal_kalibrasi' => 'nullable|date',
            'tgl_expired_kalibrasi' => 'nullable|date',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:4096',
        ]);

        // Convert 'tahun_pengadaan' to 'YYYY-MM-DD' format
        $barangData['tahun_pengadaan'] = Carbon::createFromFormat('m/d/Y', $request->tahun_pengadaan)->format('Y-m-d');

        // Otomatisasi tanggal expired kalibrasi jika kosong & tanggal kalibrasi diisi
        if (!empty($barangData['tanggal_kalibrasi']) && empty($barangData['tgl_expired_kalibrasi'])) {
            $barangData['tgl_expired_kalibrasi'] = Carbon::parse($barangData['tanggal_kalibrasi'])->addYear()->format('Y-m-d');
        }
        $barangData['umur_ekonomis'] = $barangData['umur_ekonomis'] ?? 5;

        if ($request->hasFile('photo')) {
            $imageName = time().'.'.$request->photo->extension(); // Menambahkan timestamp ke nama file
            $request->photo->move(public_path('images'), $imageName);
            $barangData['photo'] = $imageName;
        } else {
            $barangData['photo'] = 'no_image.png';
        }

        // Sync legacy distributor string
        if (!empty($barangData['distributor_id'])) {
            $barangData['distributor'] = Distributor::find($barangData['distributor_id'])?->nama_distributor ?? '-';
        } else {
            $barangData['distributor'] = '-';
        }

        // Create Barang instance within transaction (LogBarangTambah is automatically created by BarangObserver)
        return DB::transaction(function () use ($barangData) {
            Barang::create($barangData);
            return redirect()->back()->with('success', 'Barang berhasil ditambahkan');
        });
    }

    public function edit($id)
    {
        $barang = Barang::with(['unitKerja', 'unitKerjaTurunan'])->findOrFail($id);
        $unit_kerjas = UnitKerja::query()->where('unit_kerja', '!=', 'Default Kategori')->get();
        $unit_kerja_turunans = ($barang && $barang->unit_kerja_id)
            ? UnitKerjaTurunan::where('unit_kerja_id', $barang->unit_kerja_id)->get()
            : collect();
        $distributors = Distributor::query()->where('nama_distributor', '!=', 'Default Kategori')->get();
        $merk_barangs = MerkBarang::query()->where('merk_barang', '!=', 'Default Kategori')->get();
        $jenis_barangs = JenisBarang::query()->where('jenis_barang', '!=', 'Default Kategori')->get();
        $kondisi_barangs = KondisiBarang::query()->where('kondisi_barang', '!=', 'Default Kategori')->get();
        $sumber_pengadaans = SumberPengadaan::query()->where('sumber_pengadaan', '!=', 'Default Kategori')->get();
        return view('dashboard.admin.barang.edit', compact(
            'barang', 'unit_kerjas', 'unit_kerja_turunans', 'distributors', 'merk_barangs',
            'jenis_barangs', 'kondisi_barangs', 'sumber_pengadaans'
        ));
    }

    public function update(Request $request, $id)
    {
        $barangData = $request->validate([
            'nama_barang' => 'required',
            'kode_barang' => 'required',
            'unit_kerja_id' => 'required',
            'unit_kerja_turunan_id' => 'nullable|exists:unit_kerja_turunans,id',
            'distributor_id' => 'nullable',
            'no_akl_akd' => 'nullable',
            'jenis_barang_id' => 'required',
            'merk_barang_id' => 'required',
            'sumber_pengadaan_id' => 'required',
            'kondisi_barang_id' => 'required',
            'tahun_pengadaan' => 'required|date_format:m/d/Y',
            'tahun' => 'required',
            'harga' => 'required',
            'umur_ekonomis' => 'nullable|integer|min:1',
            'no_seri' => 'nullable',
            'keterangan' => 'nullable',
            'tanggal_kalibrasi' => 'nullable|date',
            'tgl_expired_kalibrasi' => 'nullable|date',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:4096',
        ]);

        $barang = Barang::with(['unitKerja', 'unitKerjaTurunan'])->findOrFail($id);

        // Convert 'tahun_pengadaan' to 'YYYY-MM-DD' format
        $barangData['tahun_pengadaan'] = Carbon::createFromFormat('m/d/Y', $request->tahun_pengadaan)->format('Y-m-d');

        // Otomatisasi tanggal expired kalibrasi jika kosong & tanggal kalibrasi diisi
        if (!empty($barangData['tanggal_kalibrasi']) && empty($barangData['tgl_expired_kalibrasi'])) {
            $barangData['tgl_expired_kalibrasi'] = Carbon::parse($barangData['tanggal_kalibrasi'])->addYear()->format('Y-m-d');
        }
        $barangData['umur_ekonomis'] = $barangData['umur_ekonomis'] ?? ($barang->umur_ekonomis ?? 5);

        // Sync legacy distributor string if distributor_id is set
        if (!empty($barangData['distributor_id'])) {
            $barangData['distributor'] = Distributor::find($barangData['distributor_id'])?->nama_distributor ?? '-';
        }

        if ($request->hasFile('photo')) {
            // Delete the old photo if it exists and not default
            if ($barang->photo && $barang->photo !== 'no_image.png') {
                $oldPhotoPath = public_path('images/' . $barang->photo);
                if (file_exists($oldPhotoPath)) {
                    unlink($oldPhotoPath);
                }
            }

            // Save the new photo
            $imageName = time().'.'.$request->photo->extension();
            $request->photo->move(public_path('images'), $imageName);
            $barangData['photo'] = $imageName;
        }

        $barang->update($barangData);

        return redirect()->route('barang.index')->with('success', 'Barang berhasil diubah');
    }

    public function destroy($id)
    {
        $barang = Barang::find($id);

        if ($barang) {
            // Delete the Barang instance
            $barang->delete();

            return redirect()->route('barang.index')->with('error', 'Barang berhasil dihapus');
        }

        return redirect()->route('barang.index')->with('error', 'Barang tidak ditemukan');
    }

    public function destroyPermanent($id)
    {
        $barang = Barang::withTrashed()->find($id);

        if ($barang) {
            // Delete the file if it exists
            $filePath = public_path('images/' . $barang->photo);
            if (file_exists($filePath)) {
                unlink($filePath);
            }

            // Delete the Barang instance
            $barang->forceDelete();

            return redirect()->route('barang.trash')->with('error', 'Barang berhasil dihapus secara permanen');
        }

        return redirect()->route('barang.index')->with('error', 'Barang tidak ditemukan');
    }

    public function countByUnitKerja($unitKerjaId)
    {
        $count = Barang::where('unit_kerja_id', $unitKerjaId)->count();
        return response()->json(['count' => $count]);
    }

    public function getKodeBarang($unitKerjaId, $jenisBarangId, $tahunPengadaan, $id = null)
    {
        $unitKerja = UnitKerja::find($unitKerjaId);
        $jenisBarang = JenisBarang::find($jenisBarangId);

        if ($unitKerja && $jenisBarang) {
            if ($id) {
                $barang = Barang::find($id);
                if ($barang) {
                    $unitKerjaChanged = $barang->unit_kerja_id != $unitKerjaId;
                    $jenisBarangChanged = $barang->jenis_barang_id != $jenisBarangId;
                    $tahunPengadaanChanged = $barang->tahun_pengadaan != $tahunPengadaan;

                    if (!$unitKerjaChanged && !$jenisBarangChanged && !$tahunPengadaanChanged) {
                        return response()->json(['kode_barang' => $barang->kode_barang]);
                    }

                    $totalBarangByUnitKerja = $unitKerjaChanged ? Barang::where('unit_kerja_id', $unitKerjaId)->count() + 1 : Barang::where('unit_kerja_id', $unitKerjaId)->count();
                    $totalBarangByJenisBarang = $jenisBarangChanged ? Barang::where('jenis_barang_id', $jenisBarangId)->count() + 1 : Barang::where('jenis_barang_id', $jenisBarangId)->count();
                }
            } else {
                $totalBarangByUnitKerja = Barang::where('unit_kerja_id', $unitKerjaId)->count() + 1;
                $totalBarangByJenisBarang = Barang::where('jenis_barang_id', $jenisBarangId)->count() + 1;
            }

            $kodeBarang = sprintf('%s-%s-%03d%03d-%s', $unitKerja->kode_barang, $jenisBarang->kode_barang, $totalBarangByUnitKerja, $totalBarangByJenisBarang, $tahunPengadaan);
            return response()->json(['kode_barang' => $kodeBarang]);
        } else {
            return response()->json(['error' => 'Unit Kerja or Jenis Barang not found'], 404);
        }
    }

    public function printSticker($id)
    {
        $barang = Barang::with(['unitKerja', 'unitKerjaTurunan'])->findOrFail($id);
//        $pdf = Pdf::loadView('dashboard.admin.barang.print_sticker', compact('barang'));
//        return $pdf->stream('sticker.pdf');
        return view('dashboard.admin.barang.print_sticker', compact('barang'));
    }

    public function printStickerAll()
    {
        $user = auth()->user();
        $unitKerjaId = $user->unit_kerja_id;

        $query = Barang::query();

        if (in_array($unitKerjaId, [UnitKerja::where('unit_kerja', 'Logistik')->first()->id, UnitKerja::where('unit_kerja', 'IPSRS')->first()->id])) {
            $query->withoutTrashed()->with('jenisBarang', 'merkBarang', 'kondisiBarang', 'sumberPengadaan', 'unitKerja', 'unitKerjaTurunan')->orderBy('created_at', 'desc')->limit(200);
        } else {
            // Get Barang by unit kerja if the user is not from Logistik or IPSRS
            $query->where('unit_kerja_id', $unitKerjaId)
                ->whereHas('kondisiBarang', function ($query) {
                    $query->where('kondisi_barang', '!=', 'Rusak');
                })
                ->withoutTrashed()->with('jenisBarang', 'merkBarang', 'kondisiBarang', 'sumberPengadaan', 'unitKerja', 'unitKerjaTurunan')->orderBy('created_at', 'desc')->limit(200);
        }

        $barangs = $query->get();
        return view('dashboard.admin.barang.print_sticker_all', compact('barangs'));
    }

    public function generatePDF()
    {
        $options = new Options();
        $options->set('isRemoteEnabled', true);

        $barangs = Barang::with('jenisBarang', 'merkBarang', 'kondisiBarang', 'sumberPengadaan', 'unitKerja', 'unitKerjaTurunan', 'distributors')->get();
        $pdf = Pdf::loadView('dashboard.admin.barang.pdf', compact('barangs'))->setPaper('a4', 'landscape');
        return $pdf->download('laporan_barang.pdf');
    }
}
