<?php

namespace App\Http\Controllers\Admin;

use App\Exports\BarangExport;
use App\Exports\MaintenanceExport;
use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\LogBarang;
use App\Models\LogBarangTambah;
use App\Models\LogKalibrasiBarang;
use App\Models\LogPersetujuanMaintenance;
use App\Models\Maintenance;
use App\Service\ExportService;
use App\Services\ChunkedPdfService;
use Barryvdh\DomPDF\Facade\Pdf;
use Dompdf\Options;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;

class ExportLaporanController extends Controller
{
    protected $format;
    protected $exportService;
    protected $chunkedPdf;

    public function __construct(ExportService $exportService, ChunkedPdfService $chunkedPdf)
    {
        $this->middleware('auth');
        $this->exportService = $exportService;
        $this->chunkedPdf = $chunkedPdf;
    }

    public function export(Request $request)
    {
        $this->format = $request->format_export;
        $unitKerja = $request->unit_kerja;
        $tahun = $request->tahun;
        $jenisBarang = $request->jenis_barang;

        $query = Barang::with('jenisBarang', 'merkBarang', 'kondisiBarang', 'sumberPengadaan', 'unitKerja', 'distributors');

        if ($unitKerja) {
            $query->whereHas('unitKerja', function ($q) use ($unitKerja) {
                $q->where('unit_kerja', $unitKerja);
            });
        }

        if ($jenisBarang) {
            $query->whereHas('jenisBarang', function ($q) use ($jenisBarang) {
                $q->where('jenis_barang', $jenisBarang);
            });
        }

        if ($tahun) {
            $query->where('tahun', $tahun);
        }

        if ($this->format === 'pdf') {
            $pdfContent = $this->chunkedPdf->generate(
                $query->withoutTrashed()->orderBy('created_at', 'desc')->orderBy('id', 'desc'),
                'dashboard.admin.barang.pdf'
            );

            return response($pdfContent, 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="laporan_barang.pdf"',
            ]);
        } elseif ($this->format === 'excel') {
            $barangs = $query->withoutTrashed()->orderBy('created_at', 'desc')->orderBy('id', 'desc')->get();
            return Excel::download(new BarangExport($barangs), 'laporan_barang.xlsx');
        }

        return redirect()->back()->with('error', 'Format tidak valid');
    }

    public function exportOnlyTrashed(Request $request)
    {
        $this->format = $request->format_export;
        $unitKerja = $request->unit_kerja;
        $jenisBarang = $request->jenis_barang;
        $tahun = $request->tahun;

        $query = Barang::with('jenisBarang', 'merkBarang', 'kondisiBarang', 'sumberPengadaan', 'unitKerja', 'distributors');

        if ($unitKerja) {
            $query->whereHas('unitKerja', function ($q) use ($unitKerja) {
                $q->where('unit_kerja', $unitKerja);
            });
        }

        if ($jenisBarang) {
            $query->whereHas('jenisBarang', function ($q) use ($jenisBarang) {
                $q->where('jenis_barang', $jenisBarang);
            });
        }

        if ($tahun) {
            $query->where('tahun', $tahun);
        }

        if ($this->format === 'pdf') {
            $pdfContent = $this->chunkedPdf->generate(
                $query->onlyTrashed()->orderBy('created_at', 'desc')->orderBy('id', 'desc'),
                'dashboard.admin.barang.pdf_barang_hapus'
            );

            return response($pdfContent, 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="laporan_barang_dihapus.pdf"',
            ]);
        } elseif ($this->format === 'excel') {
            $barangs = $query->onlyTrashed()->orderBy('created_at', 'desc')->orderBy('id', 'desc')->get();
            return Excel::download(new BarangExport($barangs), 'laporan_barang.xlsx');
        }

        return redirect()->back()->with('error', 'Format tidak valid');
    }

    public function exportLogMaintenance(Request $request)
    {
        $bulan = $request->bulan;
        $tahun = $request->tahun;
        $unitKerja = $request->unit_kerja;
        $format = $request->format_export;

        $query = Maintenance::orderBy('created_at', 'desc');

        if ($unitKerja) {
            $query->whereHas('barang.unitKerja', function ($q) use ($unitKerja) {
                $q->where('unit_kerja', $unitKerja);
            });
        }

        if ($bulan) {
            $query->whereMonth('created_at', $bulan);
        }

        if ($tahun) {
            $query->whereYear('created_at', $tahun);
        }

        $maintenances = $query->get();

        if ($format === 'pdf') {
            $options = new Options();
            $options->set('isRemoteEnabled', true);
            $pdf = Pdf::loadView('dashboard.admin.logs.log_maintenance.pdf', compact('maintenances'))->setPaper('a4', 'landscape');
            return $pdf->download('log_maintenance.pdf');
        } elseif ($format === 'excel') {
            return Excel::download(new MaintenanceExport($maintenances), 'log_maintenance.xlsx');
        }

        return redirect()->back()->with('error', 'Format tidak valid');
    }

    public function exportLogBarangTambah(Request $request)
    {
        $bulan = $request->bulan;
        $tahun = $request->tahun;
        $format = $request->format_export;

        $query = LogBarangTambah::query()->orderBy('created_at', 'desc');

        if ($bulan) {
            $query->whereMonth('created_at', $bulan);
        }

        if ($tahun) {
            $query->whereYear('created_at', $tahun);
        }

        return $this->exportService->generateExport($query, 'dashboard.admin.logs.log_barang_tambah.pdf', 'LogBarangTambah', $format);
    }

    public function exportLogBarangDihapus(Request $request)
    {
        $bulan = $request->bulan;
        $tahun = $request->tahun;
        $format = $request->format_export;

        $query = LogBarang::orderBy('created_at', 'desc');

        if ($bulan) {
            $query->whereMonth('created_at', $bulan);
        }

        if ($tahun) {
            $query->whereYear('created_at', $tahun);
        }

        return $this->exportService->generateExport($query, 'dashboard.admin.logs.log_barang_hapus.pdf', 'LogBarangDihapus', $format);
    }

    public function exportLogPersetujuanMaintenance(Request $request)
    {
        $bulan = $request->bulan;
        $tahun = $request->tahun;
        $format = $request->format_export;

        $query = LogPersetujuanMaintenance::orderBy('created_at', 'desc');

        if ($bulan) {
            $query->whereMonth('created_at', $bulan);
        }

        if ($tahun) {
            $query->whereYear('created_at', $tahun);
        }

        return $this->exportService->generateExport($query, 'dashboard.admin.logs.log_persetujuan_maintenance.pdf', 'LogPersetujuanMaintenance', $format);
    }

    public function exportLogKalibrasiBarang(Request $request)
    {
        $bulan = $request->bulan;
        $tahun = $request->tahun;
        $format = $request->format_export;

        $query = LogKalibrasiBarang::query()->orderBy('created_at', 'desc');

        if ($bulan) {
            $query->whereMonth('created_at', $bulan);
        }

        if ($tahun) {
            $query->whereYear('created_at', $tahun);
        }

        return $this->exportService->generateExport($query, 'dashboard.admin.logs.log_kalibrasi_barang.pdf', 'LogKalibrasiBarang', $format);
    }
}
