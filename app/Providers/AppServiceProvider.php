<?php

namespace App\Providers;

use App\Models\Barang;
use App\Observers\BarangObserver;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Barang::observe(BarangObserver::class);

        // View Composer untuk Navbar: Early Warning & Alert Notifikasi Kalibrasi & Umur Pakai
        View::composer('dashboard.admin.layouts.navbar', function ($view) {
            try {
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

                $countHabisUmur = Barang::umurPakaiHabis()->count();

                $expiredKalibrasi = Barang::whereNotNull('tanggal_kalibrasi')
                    ->where(function ($q) {
                        $q->whereDate('tgl_expired_kalibrasi', '<', now())
                          ->orWhere(function ($sub) {
                              $sub->whereNull('tgl_expired_kalibrasi')
                                  ->whereRaw('DATE_ADD(tanggal_kalibrasi, INTERVAL 1 YEAR) < ?', [now()->toDateString()]);
                          });
                    })
                    ->with('unitKerja')
                    ->take(4)
                    ->get();

                $segeraKalibrasi = Barang::whereNotNull('tanggal_kalibrasi')
                    ->where(function ($q) {
                        $q->whereDate('tgl_expired_kalibrasi', '>=', now())
                          ->whereDate('tgl_expired_kalibrasi', '<=', now()->addDays(30))
                          ->orWhere(function ($sub) {
                              $sub->whereNull('tgl_expired_kalibrasi')
                                  ->whereRaw('DATE_ADD(tanggal_kalibrasi, INTERVAL 1 YEAR) BETWEEN ? AND ?', [now()->toDateString(), now()->addDays(30)->toDateString()]);
                          });
                    })
                    ->with('unitKerja')
                    ->take(4)
                    ->get();

                $habisUmur = Barang::umurPakaiHabis()->with('unitKerja')->take(4)->get();

                $totalAlerts = $countExpired + $countSegera + $countHabisUmur;

                $view->with([
                    'totalAlerts' => $totalAlerts,
                    'countExpiredKalibrasi' => $countExpired,
                    'countSegeraKalibrasi' => $countSegera,
                    'countHabisUmur' => $countHabisUmur,
                    'expiredKalibrasiList' => $expiredKalibrasi,
                    'segeraKalibrasiList' => $segeraKalibrasi,
                    'habisUmurList' => $habisUmur,
                ]);
            } catch (\Exception $e) {
                $view->with([
                    'totalAlerts' => 0,
                    'countExpiredKalibrasi' => 0,
                    'countSegeraKalibrasi' => 0,
                    'countHabisUmur' => 0,
                    'expiredKalibrasiList' => collect(),
                    'segeraKalibrasiList' => collect(),
                    'habisUmurList' => collect(),
                ]);
            }
        });
    }
}
