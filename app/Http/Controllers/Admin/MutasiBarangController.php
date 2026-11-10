<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\MutasiBarang;
use App\Models\UnitKerja;
use App\Models\UnitKerjaTurunan;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MutasiBarangController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $unitKerjaAsal = $request->input('unit_kerja_asal');
        $unitKerjaTujuan = $request->input('unit_kerja_tujuan');
        $bulan = $request->input('bulan');
        $tahun = $request->input('tahun');

        $query = MutasiBarang::with([
            'barang.jenisBarang',
            'barang.merkBarang',
            'unitKerjaAsal',
            'unitKerjaTurunanAsal',
            'unitKerjaTujuan',
            'unitKerjaTurunanTujuan',
            'user',
        ]);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nomor_mutasi', 'like', "%{$search}%")
                    ->orWhereHas('barang', function ($b) use ($search) {
                        $b->where('nama_barang', 'like', "%{$search}%")
                            ->orWhere('kode_barang', 'like', "%{$search}%")
                            ->orWhere('no_seri', 'like', "%{$search}%");
                    });
            });
        }

        if ($unitKerjaAsal) {
            $query->where('unit_kerja_asal_id', $unitKerjaAsal);
        }

        if ($unitKerjaTujuan) {
            $query->where('unit_kerja_tujuan_id', $unitKerjaTujuan);
        }

        if ($bulan) {
            $query->whereMonth('tanggal_mutasi', $bulan);
        }

        if ($tahun) {
            $query->whereYear('tanggal_mutasi', $tahun);
        }

        $mutasis = $query->orderBy('tanggal_mutasi', 'desc')
            ->orderBy('id', 'desc')
            ->paginate(10)
            ->appends($request->except('page'));

        $unitKerjas = UnitKerja::where('unit_kerja', '!=', 'Default Kategori')->orderBy('unit_kerja')->get();

        return view('dashboard.admin.mutasi.index', compact('mutasis', 'unitKerjas'));
    }

    public function create(Request $request, $barangId = null)
    {
        $selectedBarang = null;
        if ($barangId) {
            $selectedBarang = Barang::with(['unitKerja', 'unitKerjaTurunan', 'jenisBarang', 'merkBarang'])->findOrFail($barangId);
        }

        $barangs = Barang::whereHas('kondisiBarang', function ($q) {
            $q->whereNotIn('kondisi_barang', ['Rusak', 'Digantikan']);
        })
            ->with(['unitKerja', 'unitKerjaTurunan'])
            ->orderBy('nama_barang')
            ->get();

        $unitKerjas = UnitKerja::where('unit_kerja', '!=', 'Default Kategori')->orderBy('unit_kerja')->get();

        return view('dashboard.admin.mutasi.create', compact('selectedBarang', 'barangs', 'unitKerjas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'unit_kerja_tujuan_id' => 'required|exists:unit_kerjas,id',
            'unit_kerja_turunan_tujuan_id' => 'nullable|exists:unit_kerja_turunans,id',
            'tanggal_mutasi' => 'required|date',
            'alasan_mutasi' => 'required|string',
            'nama_penyerah' => 'nullable|string|max:150',
            'nama_penerima' => 'nullable|string|max:150',
            'keterangan' => 'nullable|string',
        ]);

        $barang = Barang::findOrFail($request->barang_id);

        // Validasi agar lokasi tujuan tidak sama persis dengan lokasi saat ini
        if (
            $barang->unit_kerja_id == $request->unit_kerja_tujuan_id &&
            $barang->unit_kerja_turunan_id == $request->unit_kerja_turunan_tujuan_id
        ) {
            return back()->withInput()->with('error', 'Lokasi unit kerja & kamar tujuan sama dengan lokasi saat ini!');
        }

        return DB::transaction(function () use ($request, $barang) {
            $tanggal = Carbon::parse($request->tanggal_mutasi);
            $yearMonth = $tanggal->format('Ym');

            // Generate nomor surat BAST mutasi unik: BAST/MUTASI/YYYYMM/XXXX
            $countThisMonth = MutasiBarang::whereYear('tanggal_mutasi', $tanggal->year)
                ->whereMonth('tanggal_mutasi', $tanggal->month)
                ->count();

            do {
                $countThisMonth++;
                $nomorMutasi = sprintf('BAST/MUTASI/%s/%04d', $yearMonth, $countThisMonth);
            } while (MutasiBarang::where('nomor_mutasi', $nomorMutasi)->exists());

            // 1. Simpan riwayat mutasi
            $mutasi = MutasiBarang::create([
                'nomor_mutasi' => $nomorMutasi,
                'barang_id' => $barang->id,
                'unit_kerja_asal_id' => $barang->unit_kerja_id,
                'unit_kerja_turunan_asal_id' => $barang->unit_kerja_turunan_id,
                'unit_kerja_tujuan_id' => $request->unit_kerja_tujuan_id,
                'unit_kerja_turunan_tujuan_id' => $request->unit_kerja_turunan_tujuan_id,
                'user_id' => auth()->id(),
                'tanggal_mutasi' => $request->tanggal_mutasi,
                'alasan_mutasi' => $request->alasan_mutasi,
                'nama_penyerah' => $request->nama_penyerah ?: auth()->user()->name,
                'nama_penerima' => $request->nama_penerima,
                'keterangan' => $request->keterangan,
            ]);

            // 2. Update lokasi aktif pada data Barang
            $barang->update([
                'unit_kerja_id' => $request->unit_kerja_tujuan_id,
                'unit_kerja_turunan_id' => $request->unit_kerja_turunan_tujuan_id,
            ]);

            return redirect()->route('mutasi.index')->with('success', "Mutasi barang berhasil diproses! Dokumen: {$nomorMutasi}");
        });
    }

    public function history($barangId)
    {
        $barang = Barang::with([
            'unitKerja',
            'unitKerjaTurunan',
            'jenisBarang',
            'merkBarang',
            'mutasi.unitKerjaAsal',
            'mutasi.unitKerjaTurunanAsal',
            'mutasi.unitKerjaTujuan',
            'mutasi.unitKerjaTurunanTujuan',
            'mutasi.user',
        ])->findOrFail($barangId);

        return view('dashboard.admin.mutasi.history', compact('barang'));
    }

    public function cetakBast($id)
    {
        $mutasi = MutasiBarang::with([
            'barang.jenisBarang',
            'barang.merkBarang',
            'barang.kondisiBarang',
            'unitKerjaAsal',
            'unitKerjaTurunanAsal',
            'unitKerjaTujuan',
            'unitKerjaTurunanTujuan',
            'user',
        ])->findOrFail($id);

        $pdf = Pdf::loadView('dashboard.admin.mutasi.bast_pdf', compact('mutasi'))
            ->setPaper('a4', 'portrait');

        $fileName = 'BAST-Mutasi-' . str_replace(['/', '\\'], '-', $mutasi->nomor_mutasi) . '.pdf';
        return $pdf->stream($fileName);
    }
}

