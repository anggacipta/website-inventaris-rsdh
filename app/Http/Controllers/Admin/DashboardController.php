<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Maintenance;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Get the current and previous month
        $currentMonth = now()->month;
        $previousMonth = now()->subMonth()->month;

        // Retrieve barang data all
        $totalBarang = Barang::query()->count();

        // Retrieve maintenance data for the current month
        $maintenances = Maintenance::whereMonth('created_at', $currentMonth)->get();
        $total = $maintenances->count();

        $serverCount = $maintenances->where('diperbaiki', 'server')->count();
        $iprsCount = $maintenances->where('diperbaiki', 'ipsrs')->count();
        $vendorCount = $maintenances->where('diperbaiki', 'vendor')->count();

        $serverPercentage = $total ? round(($serverCount / $total) * 100, 1) : 0;
        $iprsPercentage = $total ? round(($iprsCount / $total) * 100, 1) : 0;
        $vendorPercentage = $total ? round(($vendorCount / $total) * 100, 1) : 0;

        // Calculate monthly additions
        $barangByJenis = Barang::selectRaw('jenis_barang_id, COUNT(*) as count')
            ->groupBy('jenis_barang_id')
            ->orderBy('jenis_barang_id')
            ->get()
            ->mapWithKeys(function ($item) {
                return [($item->jenisBarang?->jenis_barang ?? 'Lainnya') => $item->count];
            })
            ->toArray();

        $monthlyAdditionsMaintenance = Maintenance::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->groupBy('month')
            ->orderBy('month')
            ->whereHas('kondisiBarang', function ($query) {
                $query->where('kondisi_barang', '=', 'Maintenance')
                    ->orWhere('kondisi_barang', '=', 'Maintenance Lanjutan');
            })
            ->get()
            ->pluck('count', 'month')
            ->toArray();

        // Fill in missing months with 0
        $monthlyAdditionsMaintenance = array_replace(array_fill(1, 12, 0), $monthlyAdditionsMaintenance);

        // Calculate current and previous month additions
        $currentMonthMaintenancesDiperbaiki = Maintenance::whereMonth('created_at', $currentMonth)->whereHas('kondisiBarang', function ($query) {
            $query->where('kondisi_barang', '=', 'Berhasil Diperbaiki');
        })->count();

        $currentMonthMaintenances = Maintenance::whereMonth('created_at', $currentMonth)
            ->whereHas('kondisiBarang', function ($query) {
                $query->where('kondisi_barang', '=', 'Maintenance')
                    ->orWhere('kondisi_barang', '=', 'Maintenance Lanjutan');
            })->count();

        $currentMonthAdditionsMaintenance = $monthlyAdditionsMaintenance[$currentMonth] ?? 0;
        $previousMonthAdditionsMaintenance = $monthlyAdditionsMaintenance[$previousMonth] ?? 0;

        // Calculate percentage change
        $percentageChangeMaintenance = $previousMonthAdditionsMaintenance ? (($currentMonthAdditionsMaintenance - $previousMonthAdditionsMaintenance) / $previousMonthAdditionsMaintenance) * 100 : 0;

        // Extra KPI statistics
        $totalNormal = Barang::whereHas('kondisiBarang', function ($q) {
            $q->where('kondisi_barang', 'Normal');
        })->count();

        $totalMaintenanceAktif = Barang::whereHas('kondisiBarang', function ($q) {
            $q->whereIn('kondisi_barang', ['Maintenance', 'Maintenance Lanjutan']);
        })->count();

        $totalRusak = Barang::whereHas('kondisiBarang', function ($q) {
            $q->where('kondisi_barang', 'Rusak');
        })->count();

        // Kalibrasi Alerts
        $totalKalibrasiExpired = Barang::whereNotNull('tanggal_kalibrasi')
            ->where(function ($q) {
                $q->whereDate('tgl_expired_kalibrasi', '<', now())
                  ->orWhere(function ($sub) {
                      $sub->whereNull('tgl_expired_kalibrasi')
                          ->whereRaw('DATE_ADD(tanggal_kalibrasi, INTERVAL 1 YEAR) < ?', [now()->toDateString()]);
                  });
            })->count();

        $totalKalibrasiSegera = Barang::whereNotNull('tanggal_kalibrasi')
            ->where(function ($q) {
                $q->whereDate('tgl_expired_kalibrasi', '>=', now())
                  ->whereDate('tgl_expired_kalibrasi', '<=', now()->addDays(30))
                  ->orWhere(function ($sub) {
                      $sub->whereNull('tgl_expired_kalibrasi')
                          ->whereRaw('DATE_ADD(tanggal_kalibrasi, INTERVAL 1 YEAR) BETWEEN ? AND ?', [now()->toDateString(), now()->addDays(30)->toDateString()]);
                  });
            })->count();

        $totalPerluKalibrasi = $totalKalibrasiExpired + $totalKalibrasiSegera;

        // Umur Pakai Alerts
        $totalUmurPakaiHabis = Barang::umurPakaiHabis()->count();
        $totalUmurPakaiSegera = Barang::whereNotNull('tahun_pengadaan')
            ->whereRaw('DATE_ADD(tahun_pengadaan, INTERVAL COALESCE(umur_ekonomis, 5) YEAR) BETWEEN ? AND ?', [now()->toDateString(), now()->addDays(180)->toDateString()])
            ->count();

        // List Barang Perlu Perhatian Mendesak
        $urgentKalibrasiBarangs = Barang::with(['unitKerja', 'jenisBarang'])
            ->whereNotNull('tanggal_kalibrasi')
            ->where(function ($q) {
                $q->whereDate('tgl_expired_kalibrasi', '<=', now()->addDays(30))
                  ->orWhere(function ($sub) {
                      $sub->whereNull('tgl_expired_kalibrasi')
                          ->whereRaw('DATE_ADD(tanggal_kalibrasi, INTERVAL 1 YEAR) <= ?', [now()->addDays(30)->toDateString()]);
                  });
            })
            ->take(5)
            ->get();

        $latestMaintenances = Maintenance::with(['barang.unitKerja', 'kondisiBarang'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('dashboard.admin.index', compact(
            'serverPercentage', 'iprsPercentage', 'vendorPercentage',
            'serverCount', 'iprsCount', 'vendorCount',
            'currentMonthMaintenancesDiperbaiki', 'currentMonthMaintenances', 'percentageChangeMaintenance',
            'monthlyAdditionsMaintenance', 'barangByJenis', 'totalBarang',
            'totalNormal', 'totalMaintenanceAktif', 'totalRusak', 'totalPerluKalibrasi',
            'totalKalibrasiExpired', 'totalKalibrasiSegera', 'totalUmurPakaiHabis', 'totalUmurPakaiSegera',
            'urgentKalibrasiBarangs', 'latestMaintenances'
        ));
    }
}
