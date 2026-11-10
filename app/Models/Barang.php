<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Barang extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = [];

    protected $casts = [
        'tanggal_kalibrasi' => 'date',
        'tgl_expired_kalibrasi' => 'date',
        'umur_ekonomis' => 'integer',
    ];

    /**
     * Hitung tanggal perkiraan habis masa pakai aset berdasarkan tahun pengadaan + umur ekonomis
     */
    public function getTglHabisPakaiAttribute()
    {
        if (empty($this->tahun_pengadaan)) {
            return null;
        }

        try {
            $tahunBeli = Carbon::parse($this->tahun_pengadaan);
            $umur = $this->umur_ekonomis ?? 5;
            return $tahunBeli->copy()->addYears($umur);
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Sisa masa pakai dalam hari (bisa minus jika sudah lewat waktu)
     */
    public function getSisaUmurHariAttribute()
    {
        $habisPakai = $this->tgl_habis_pakai;
        if (!$habisPakai) {
            return null;
        }
        return (int) now()->startOfDay()->diffInDays($habisPakai->startOfDay(), false);
    }

    /**
     * Status masa pakai aset
     */
    public function getStatusUmurPakaiAttribute(): array
    {
        $sisaHari = $this->sisa_umur_hari;

        if ($sisaHari === null) {
            return [
                'status' => 'unknown',
                'label' => 'Belum Ditentukan',
                'badge' => 'bg-secondary',
                'text_color' => 'text-secondary',
            ];
        }

        if ($sisaHari < 0) {
            return [
                'status' => 'habis',
                'label' => 'Habis Masa Pakai (' . abs($sisaHari) . ' hari lalu)',
                'badge' => 'bg-danger',
                'text_color' => 'text-danger',
            ];
        }

        if ($sisaHari <= 180) { // Kurang dari 6 bulan
            return [
                'status' => 'segera',
                'label' => 'Mendekati Akhir (' . $sisaHari . ' hari lagi)',
                'badge' => 'bg-warning text-dark',
                'text_color' => 'text-warning',
            ];
        }

        return [
            'status' => 'aman',
            'label' => 'Aktif (' . round($sisaHari / 365, 1) . ' tahun lagi)',
            'badge' => 'bg-success',
            'text_color' => 'text-success',
        ];
    }

    /**
     * Status sertifikasi kalibrasi alat
     */
    public function getStatusKalibrasiAttribute(): array
    {
        if (!$this->tanggal_kalibrasi && !$this->tgl_expired_kalibrasi) {
            return [
                'status' => 'belum',
                'label' => 'Belum Dikalibrasi',
                'badge' => 'bg-secondary',
                'text_color' => 'text-secondary',
                'days_left' => null,
            ];
        }

        // Tentukan tanggal kedaluwarsa (fallback ke tanggal_kalibrasi + 1 tahun jika kolom tgl_expired belum ada)
        $tglExpired = $this->tgl_expired_kalibrasi 
            ? Carbon::parse($this->tgl_expired_kalibrasi) 
            : Carbon::parse($this->tanggal_kalibrasi)->addYear();

        $days = (int) now()->startOfDay()->diffInDays($tglExpired->startOfDay(), false);

        if ($days < 0) {
            return [
                'status' => 'expired',
                'label' => 'Kedaluwarsa (' . abs($days) . ' hari lalu)',
                'badge' => 'bg-danger',
                'text_color' => 'text-danger',
                'days_left' => $days,
            ];
        }

        if ($days <= 30) {
            return [
                'status' => 'segera',
                'label' => 'Jatuh Tempo (' . $days . ' hari lagi)',
                'badge' => 'bg-warning text-dark',
                'text_color' => 'text-warning',
                'days_left' => $days,
            ];
        }

        return [
            'status' => 'aman',
            'label' => 'Terkalibrasi (' . $days . ' hari)',
            'badge' => 'bg-success',
            'text_color' => 'text-success',
            'days_left' => $days,
        ];
    }

    /**
     * Scope untuk barang yang kalibrasinya kedaluwarsa atau segera jatuh tempo (<= 30 hari)
     */
    public function scopePerluKalibrasi($query)
    {
        return $query->whereNotNull('tanggal_kalibrasi')
            ->where(function ($q) {
                $q->whereDate('tgl_expired_kalibrasi', '<=', now()->addDays(30))
                    ->orWhere(function ($sub) {
                        $sub->whereNull('tgl_expired_kalibrasi')
                            ->whereRaw('DATE_ADD(tanggal_kalibrasi, INTERVAL 1 YEAR) <= ?', [now()->addDays(30)->toDateString()]);
                    });
            });
    }

    /**
     * Scope untuk barang yang masa pakainya habis
     */
    public function scopeUmurPakaiHabis($query)
    {
        return $query->whereNotNull('tahun_pengadaan')
            ->whereRaw('DATE_ADD(tahun_pengadaan, INTERVAL COALESCE(umur_ekonomis, 5) YEAR) <= ?', [now()->toDateString()]);
    }

    public function jenisBarang()
    {
        return $this->belongsTo(JenisBarang::class, 'jenis_barang_id');
    }

    public function merkBarang()
    {
        return $this->belongsTo(MerkBarang::class, 'merk_barang_id');
    }

    public function kondisiBarang()
    {
        return $this->belongsTo(KondisiBarang::class, 'kondisi_barang_id');
    }

    public function sumberPengadaan()
    {
        return $this->belongsTo(SumberPengadaan::class, 'sumber_pengadaan_id');
    }

    public function unitKerja()
    {
        return $this->belongsTo(UnitKerja::class, 'unit_kerja_id');
    }

    public function unitKerjaTurunan()
    {
        return $this->belongsTo(UnitKerjaTurunan::class, 'unit_kerja_turunan_id');
    }

    public function distributors()
    {
        return $this->belongsTo(Distributor::class, 'distributor_id');
    }

    public function maintenance()
    {
        return $this->hasMany(Maintenance::class, 'barang_id');
    }

    public function penggantianBarangMaintenance()
    {
        return $this->hasMany(Maintenance::class, 'penggantian_barang_id');
    }

    public function mutasi()
    {
        return $this->hasMany(MutasiBarang::class, 'barang_id')->orderBy('tanggal_mutasi', 'desc');
    }
}
