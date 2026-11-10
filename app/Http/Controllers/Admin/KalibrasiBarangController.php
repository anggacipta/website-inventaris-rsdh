<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\JenisBarang;
use App\Models\LogKalibrasiBarang;
use App\Models\UnitKerja;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class KalibrasiBarangController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $unitKerjaId = $user->unit_kerja_id;
        $search = $request->input('search');
        $unitKerja = $request->input('unit_kerja');
        $jenisBarang = $request->input('jenis_barang');
        $bulan = $request->input('bulan');
        $tahun = $request->input('tahun');
        $status = $request->input('status');

        $query = Barang::query();

        // Filter status kalibrasi
        if ($status === 'expired') {
            $query->whereNotNull('tanggal_kalibrasi')
                ->where(function ($q) {
                    $q->whereDate('tgl_expired_kalibrasi', '<', now())
                      ->orWhere(function ($sub) {
                          $sub->whereNull('tgl_expired_kalibrasi')
                              ->whereRaw('DATE_ADD(tanggal_kalibrasi, INTERVAL 1 YEAR) < ?', [now()->toDateString()]);
                      });
                });
        } elseif ($status === 'segera') {
            $query->whereNotNull('tanggal_kalibrasi')
                ->where(function ($q) {
                    $q->whereDate('tgl_expired_kalibrasi', '>=', now())
                      ->whereDate('tgl_expired_kalibrasi', '<=', now()->addDays(30))
                      ->orWhere(function ($sub) {
                          $sub->whereNull('tgl_expired_kalibrasi')
                              ->whereRaw('DATE_ADD(tanggal_kalibrasi, INTERVAL 1 YEAR) BETWEEN ? AND ?', [now()->toDateString(), now()->addDays(30)->toDateString()]);
                      });
                });
        } elseif ($status === 'aman') {
            $query->whereNotNull('tanggal_kalibrasi')
                ->where(function ($q) {
                    $q->whereDate('tgl_expired_kalibrasi', '>', now()->addDays(30))
                      ->orWhere(function ($sub) {
                          $sub->whereNull('tgl_expired_kalibrasi')
                              ->whereRaw('DATE_ADD(tanggal_kalibrasi, INTERVAL 1 YEAR) > ?', [now()->addDays(30)->toDateString()]);
                      });
                });
        }

        // Filter Barang by search and select query
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_barang', 'like', '%' . $search . '%')
                    ->orWhere('kode_barang', 'like', '%' . $search . '%')
                    ->orWhere('distributor', 'like', '%' . $search . '%');
            });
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

        if ($bulan) {
            $query->whereMonth('tanggal_kalibrasi', $bulan);
        }

        if ($tahun) {
            $query->whereYear('tanggal_kalibrasi', $tahun);
        }
        // End

        $barangs = $query->with(['unitKerja', 'unitKerjaTurunan', 'jenisBarang', 'merkBarang', 'distributors'])
            ->whereHas('kondisiBarang', function ($q) {
                $q->where('kondisi_barang', '!=', 'Rusak')
                ->where('kondisi_barang', '!=', 'Digantikan');
            })
            ->orderBy('created_at', 'desc')->paginate(10)->appends($request->except('page'));
        $barangs->getCollection()->transform(function ($barang) {
            $barang->formatted_tanggal_kalibrasi = $barang->tanggal_kalibrasi
                ? Carbon::parse($barang->tanggal_kalibrasi)->translatedFormat('d F Y')
                : 'Tidak ada tanggal Kalibrasi';
            return $barang;
        });

        $unitKerjas = UnitKerja::query()->where('unit_kerja', '!=', 'Default Kategori')->get();
        $jenisBarangs = JenisBarang::query()->where('jenis_barang', '!=', 'Default Kategori')->get();

        $countExpired = Barang::whereNotNull('tanggal_kalibrasi')
            ->where(function ($q) {
                $q->whereDate('tgl_expired_kalibrasi', '<', now())
                  ->orWhere(function ($sub) {
                      $sub->whereNull('tgl_expired_kalibrasi')
                          ->whereRaw('DATE_ADD(tanggal_kalibrasi, INTERVAL 1 YEAR) < ?', [now()->toDateString()]);
                  });
            })->count();

        $countSegera = Barang::whereNotNull('tanggal_kalibrasi')
            ->where(function ($q) {
                $q->whereDate('tgl_expired_kalibrasi', '>=', now())
                  ->whereDate('tgl_expired_kalibrasi', '<=', now()->addDays(30))
                  ->orWhere(function ($sub) {
                      $sub->whereNull('tgl_expired_kalibrasi')
                          ->whereRaw('DATE_ADD(tanggal_kalibrasi, INTERVAL 1 YEAR) BETWEEN ? AND ?', [now()->toDateString(), now()->addDays(30)->toDateString()]);
                  });
            })->count();

        $countAman = Barang::whereNotNull('tanggal_kalibrasi')
            ->where(function ($q) {
                $q->whereDate('tgl_expired_kalibrasi', '>', now()->addDays(30))
                  ->orWhere(function ($sub) {
                      $sub->whereNull('tgl_expired_kalibrasi')
                          ->whereRaw('DATE_ADD(tanggal_kalibrasi, INTERVAL 1 YEAR) > ?', [now()->addDays(30)->toDateString()]);
                  });
            })->count();

        $countTotal = Barang::whereNotNull('tanggal_kalibrasi')->count();

        return view('dashboard.admin.kalibrasi_barang.index', compact(
            'barangs', 'unitKerjas', 'jenisBarangs',
            'countExpired', 'countSegera', 'countAman', 'countTotal'
        ));
    }

    public function editKalibrasi($id)
    {
        $barang = Barang::query()->with(['unitKerja', 'unitKerjaTurunan'])->findOrFail($id);

        return view('dashboard.admin.kalibrasi_barang.edit', compact('barang'));
    }

    public function updateKalibrasi(Request $request, $id)
    {
        $barangData = $request->validate([
           'tanggal_kalibrasi' => 'required|date',
           'tgl_expired_kalibrasi' => 'nullable|date',
           'no_sertifikat' => 'required|string',
        ]);

        if (empty($barangData['tgl_expired_kalibrasi'])) {
            $barangData['tgl_expired_kalibrasi'] = Carbon::parse($barangData['tanggal_kalibrasi'])->addYear()->format('Y-m-d');
        }

        return DB::transaction(function () use ($request, $id, $barangData) {
            $barang = Barang::with(['unitKerja', 'unitKerjaTurunan'])->findOrFail($id);

            // Menambahkan log kalibrasi barang sebelum update data barang
            LogKalibrasiBarang::create([
                'nama_barang' => $request->nama_barang,
                'unit_kerja' => $request->unit_kerja,
                'kode_barang' => $request->kode_barang,
                'tanggal_kalibrasi' => $barangData['tanggal_kalibrasi'],
                'no_sertifikat' => $barangData['no_sertifikat'],
            ]);

            // Update data barang
            $barang->update($barangData);

            return redirect()->route('kalibrasi.barang.index')->with('success', 'Data kalibrasi barang berhasil diperbarui');
        });
    }
}
