@extends('dashboard.admin.layouts.main')

@section('content')
    <!--  Header Start -->
    @include('dashboard.admin.layouts.navbar')
    <!--  Header End -->

    <div class="container-fluid">
        <!-- Welcome Hero Banner -->
        <div class="card bg-primary-subtle border-0 shadow-none position-relative overflow-hidden mb-4">
            <div class="card-body px-4 py-3">
                <div class="row align-items-center">
                    <div class="col-md-9 col-12">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="badge bg-primary text-white text-uppercase px-2 py-1 small">
                                {{ auth()->user()->role->name ?? 'Admin' }}
                            </span>
                            <span class="text-muted small">
                                <i class="ti ti-calendar me-1"></i> {{ now()->translatedFormat('l, d F Y') }}
                            </span>
                        </div>
                        <h3 class="fw-bold mb-1 text-primary">Selamat Datang, {{ auth()->user()->name }}!</h3>
                        <p class="text-muted mb-0">Sistem Informasi Inventaris & Manajemen Pemeliharaan Aset Rumah Sakit Dian Husada.</p>
                    </div>
                    <div class="col-md-3 d-none d-md-block text-end">
                        <img src="{{ asset('assets/images/backgrounds/rocket.png') }}" alt="Dashboard Hero" class="img-fluid" style="max-height: 100px;">
                    </div>
                </div>
            </div>
        </div>

        <!-- 4 Key Stat Cards -->
        <div class="row g-3 mb-4">
            <!-- Total Barang -->
            <div class="col-xl-3 col-sm-6">
                <div class="card border shadow-none h-100 mb-0">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="text-muted small fw-semibold text-uppercase">Total Barang</span>
                            <div class="p-2 rounded bg-primary-subtle text-primary">
                                <i class="ti ti-box fs-5"></i>
                            </div>
                        </div>
                        <h3 class="fw-bold mb-1">{{ number_format($totalBarang) }}</h3>
                        <div class="d-flex align-items-center justify-content-between text-muted small">
                            <span><i class="ti ti-circle-check text-success me-1"></i>{{ $totalNormal }} Normal</span>
                            <a href="{{ route('barang.index') }}" class="text-primary text-decoration-none fw-semibold">Kelola &rarr;</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sedang Maintenance -->
            <div class="col-xl-3 col-sm-6">
                <div class="card border shadow-none h-100 mb-0">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="text-muted small fw-semibold text-uppercase">Sedang Maintenance</span>
                            <div class="p-2 rounded bg-warning-subtle text-warning">
                                <i class="ti ti-tool fs-5"></i>
                            </div>
                        </div>
                        <h3 class="fw-bold mb-1 text-warning">{{ number_format($totalMaintenanceAktif) }}</h3>
                        <div class="d-flex align-items-center justify-content-between text-muted small">
                            <span>{{ $currentMonthMaintenances }} masuk bulan ini</span>
                            <a href="{{ route('maintenance.index') }}" class="text-warning text-decoration-none fw-semibold">Detail &rarr;</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Selesai Diperbaiki -->
            <div class="col-xl-3 col-sm-6">
                <div class="card border shadow-none h-100 mb-0">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="text-muted small fw-semibold text-uppercase">Selesai Bulan Ini</span>
                            <div class="p-2 rounded bg-success-subtle text-success">
                                <i class="ti ti-circle-check fs-5"></i>
                            </div>
                        </div>
                        <h3 class="fw-bold mb-1 text-success">{{ number_format($currentMonthMaintenancesDiperbaiki) }}</h3>
                        <div class="d-flex align-items-center justify-content-between small">
                            <span class="{{ $percentageChangeMaintenance >= 0 ? 'text-success' : 'text-danger' }}">
                                <i class="ti {{ $percentageChangeMaintenance >= 0 ? 'ti-trending-up' : 'ti-trending-down' }} me-1"></i>
                                {{ $percentageChangeMaintenance > 0 ? '+' : '' }}{{ number_format($percentageChangeMaintenance, 1) }}% vs bln lalu
                            </span>
                            <a href="{{ route('maintenance.diperbaiki.index') }}" class="text-success text-decoration-none fw-semibold">Riwayat &rarr;</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Barang Rusak, Kalibrasi & Umur Pakai -->
            <div class="col-xl-3 col-sm-6">
                <div class="card border shadow-none h-100 mb-0">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="text-muted small fw-semibold text-uppercase">Peringatan Aset</span>
                            <div class="p-2 rounded bg-danger-subtle text-danger">
                                <i class="ti ti-alert-triangle fs-5"></i>
                            </div>
                        </div>
                        <h3 class="fw-bold mb-1 text-danger">{{ number_format($totalPerluKalibrasi) }} <span class="fs-6 fw-normal text-muted">perlu kalibrasi</span></h3>
                        <div class="d-flex align-items-center justify-content-between text-muted small">
                            <span><i class="ti ti-hourglass text-purple me-1" style="color: #7e22ce;"></i>{{ $totalUmurPakaiHabis }} habis masa pakai</span>
                            <a href="{{ route('kalibrasi.barang.index') }}" class="text-danger text-decoration-none fw-semibold">Detail &rarr;</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Early Warning System Banner -->
        @if($totalKalibrasiExpired > 0 || $totalKalibrasiSegera > 0 || $totalUmurPakaiHabis > 0)
            <div class="card border border-warning-subtle bg-warning-subtle shadow-none mb-4">
                <div class="card-body p-3">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="p-2 bg-warning rounded-circle text-dark d-flex align-items-center justify-content-center" style="width: 42px; height: 42px;">
                                <i class="ti ti-bell-ringing fs-6"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1 text-dark">Peringatan Dini Aset & Kalibrasi Membutuhkan Tindakan</h6>
                                <div class="d-flex flex-wrap gap-2 align-items-center small">
                                    @if($totalKalibrasiExpired > 0)
                                        <span class="badge bg-danger text-white">
                                            <i class="ti ti-alert-circle me-1"></i> {{ $totalKalibrasiExpired }} Sertifikat Kalibrasi Kedaluwarsa
                                        </span>
                                    @endif
                                    @if($totalKalibrasiSegera > 0)
                                        <span class="badge bg-warning text-dark">
                                            <i class="ti ti-clock me-1"></i> {{ $totalKalibrasiSegera }} Kalibrasi Jatuh Tempo &le; 30 Hari
                                        </span>
                                    @endif
                                    @if($totalUmurPakaiHabis > 0)
                                        <span class="badge text-white" style="background-color: #7e22ce;">
                                            <i class="ti ti-hourglass me-1"></i> {{ $totalUmurPakaiHabis }} Aset Habis Masa Manfaat
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('kalibrasi.barang.index', ['status' => 'expired']) }}" class="btn btn-sm btn-danger d-flex align-items-center gap-1">
                                <i class="ti ti-certificate"></i> Tindak Lanjut Kalibrasi
                            </a>
                            <a href="{{ route('barang.index') }}" class="btn btn-sm btn-outline-dark d-flex align-items-center gap-1">
                                <i class="ti ti-box"></i> Periksa Inventaris
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Charts Row -->
        <div class="row g-4 mb-4">
            <!-- Monthly Trend Line Chart (Col 8) -->
            <div class="col-lg-8">
                <div class="card border shadow-none h-100 mb-0">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div>
                                <h5 class="card-title fw-semibold mb-1">Tren Pengajuan Maintenance (Tahun {{ now()->year }})</h5>
                                <p class="text-muted small mb-0">Grafik frekuensi perbaikan barang inventaris per bulan.</p>
                            </div>
                            <span class="badge bg-light text-dark border">Bulanan</span>
                        </div>
                        <div id="monthly-broken-maintenance" style="min-height: 310px;"></div>
                    </div>
                </div>
            </div>

            <!-- Donut Chart: Komposisi Perbaikan (Col 4) -->
            <div class="col-lg-4">
                <div class="card border shadow-none h-100 mb-0">
                    <div class="card-body">
                        <div class="mb-3">
                            <h5 class="card-title fw-semibold mb-1">Pelaksana Perbaikan</h5>
                            <p class="text-muted small mb-0">Komposisi perbaikan barang bulan ini.</p>
                        </div>

                        <div id="get-perbaiki" class="d-flex justify-content-center" style="min-height: 230px;"></div>

                        <div class="mt-3 pt-3 border-top">
                            <div class="d-flex align-items-center justify-content-between mb-2 small">
                                <span><i class="ti ti-circle-filled text-primary me-2"></i>Server (IT)</span>
                                <div>
                                    <strong class="me-2">{{ $serverCount }}</strong>
                                    <span class="badge bg-light text-dark border">{{ $serverPercentage }}%</span>
                                </div>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mb-2 small">
                                <span><i class="ti ti-circle-filled text-success me-2"></i>IPSRS (Medis/Non-Medis)</span>
                                <div>
                                    <strong class="me-2">{{ $iprsCount }}</strong>
                                    <span class="badge bg-light text-dark border">{{ $iprsPercentage }}%</span>
                                </div>
                            </div>
                            <div class="d-flex align-items-center justify-content-between small">
                                <span><i class="ti ti-circle-filled text-warning me-2"></i>Vendor Eksternal</span>
                                <div>
                                    <strong class="me-2">{{ $vendorCount }}</strong>
                                    <span class="badge bg-light text-dark border">{{ $vendorPercentage }}%</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Row 2: Barang by Category & Quick Actions -->
        <div class="row g-4 mb-4">
            <!-- Bar Chart: Barang by Jenis (Col 8) -->
            <div class="col-lg-8">
                <div class="card border shadow-none h-100 mb-0">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div>
                                <h5 class="card-title fw-semibold mb-1">Sebaran Barang Berdasarkan Jenis</h5>
                                <p class="text-muted small mb-0">Total inventaris aktif dikelompokkan menurut jenis barang.</p>
                            </div>
                            <span class="badge bg-light text-dark border">{{ count($barangByJenis) }} Kategori</span>
                        </div>
                        <div id="barang-by-jenis" style="min-height: 300px;"></div>
                    </div>
                </div>
            </div>

            <!-- Quick Action Shortcuts (Col 4) -->
            <div class="col-lg-4">
                <div class="card border shadow-none h-100 mb-0">
                    <div class="card-body">
                        <div class="mb-3">
                            <h5 class="card-title fw-semibold mb-1">Pintasan Cepat</h5>
                            <p class="text-muted small mb-0">Akses cepat menu operasional inventaris.</p>
                        </div>

                        <div class="d-grid gap-2">
                            <a href="{{ route('barang.create') }}" class="btn btn-outline-primary d-flex align-items-center justify-content-between p-3 text-start">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="p-2 bg-primary text-white rounded">
                                        <i class="ti ti-plus fs-5"></i>
                                    </div>
                                    <div>
                                        <div class="fw-semibold text-dark">Tambah Barang Baru</div>
                                        <small class="text-muted">Daftarkan inventaris baru</small>
                                    </div>
                                </div>
                                <i class="ti ti-chevron-right text-muted"></i>
                            </a>

                            <a href="{{ route('maintenance.index') }}" class="btn btn-outline-warning d-flex align-items-center justify-content-between p-3 text-start">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="p-2 bg-warning text-white rounded">
                                        <i class="ti ti-tool fs-5"></i>
                                    </div>
                                    <div>
                                        <div class="fw-semibold text-dark">Kelola Maintenance</div>
                                        <small class="text-muted">Proses perbaikan alat</small>
                                    </div>
                                </div>
                                <i class="ti ti-chevron-right text-muted"></i>
                            </a>

                            <a href="{{ route('kalibrasi.barang.index') }}" class="btn btn-outline-info d-flex align-items-center justify-content-between p-3 text-start">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="p-2 bg-info text-white rounded">
                                        <i class="ti ti-calendar-check fs-5"></i>
                                    </div>
                                    <div>
                                        <div class="fw-semibold text-dark">Jadwal Kalibrasi Alat</div>
                                        <small class="text-muted">Cek masa berlaku sertifikat</small>
                                    </div>
                                </div>
                                <i class="ti ti-chevron-right text-muted"></i>
                            </a>

                            <a href="{{ route('print.sticker.all') }}" target="_blank" class="btn btn-outline-success d-flex align-items-center justify-content-between p-3 text-start">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="p-2 bg-success text-white rounded">
                                        <i class="ti ti-printer fs-5"></i>
                                    </div>
                                    <div>
                                        <div class="fw-semibold text-dark">Cetak Stiker Label</div>
                                        <small class="text-muted">Cetak barcode/label inventaris</small>
                                    </div>
                                </div>
                                <i class="ti ti-chevron-right text-muted"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Row 3: Aktivitas Maintenance Terkini -->
        <div class="card border shadow-none mb-4">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div>
                        <h5 class="card-title fw-semibold mb-1">Aktivitas Maintenance Terkini</h5>
                        <p class="text-muted small mb-0">5 data pemeliharaan barang inventaris terbaru.</p>
                    </div>
                    <a href="{{ route('maintenance.index') }}" class="btn btn-outline-primary btn-sm">
                        Lihat Semua Data <i class="ti ti-arrow-right ms-1"></i>
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 text-nowrap">
                        <thead class="table-light">
                        <tr>
                            <th>Tanggal</th>
                            <th>Nama Barang</th>
                            <th>Kode Barang</th>
                            <th>Unit Kerja</th>
                            <th>Alasan Kerusakan</th>
                            <th class="text-center">Status Kondisi</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($latestMaintenances as $item)
                            <tr>
                                <td class="small text-muted">{{ $item->created_at ? $item->created_at->format('d/m/Y H:i') : '-' }}</td>
                                <td class="fw-semibold text-dark">{{ $item->barang->nama_barang ?? '-' }}</td>
                                <td>
                                    <span class="badge bg-light text-dark border">{{ $item->barang->kode_barang ?? '-' }}</span>
                                </td>
                                <td>{{ $item->barang->unitKerja->unit_kerja ?? '-' }}</td>
                                <td class="small text-truncate" style="max-width: 250px;">{{ $item->alasan_rusak ?? '-' }}</td>
                                <td class="text-center">
                                    @php
                                        $kondisi = $item->kondisiBarang->kondisi_barang ?? '-';
                                    @endphp
                                    @if(in_array($kondisi, ['Maintenance', 'Maintenance Lanjutan']))
                                        <span class="badge bg-warning text-dark">{{ $kondisi }}</span>
                                    @elseif($kondisi == 'Berhasil Diperbaiki')
                                        <span class="badge bg-success">Berhasil Diperbaiki</span>
                                    @elseif($kondisi == 'Rusak')
                                        <span class="badge bg-danger">Rusak</span>
                                    @else
                                        <span class="badge bg-secondary">{{ $kondisi }}</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    <i class="ti ti-inbox fs-8 d-block mb-1"></i>
                                    Belum ada aktivitas maintenance tercatat.
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        @include('dashboard.admin.layouts.footer')
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Chart 1: Donut Pelaksana Perbaikan
            var serverP = {{ $serverPercentage }};
            var iprsP = {{ $iprsPercentage }};
            var vendorP = {{ $vendorPercentage }};
            var totalP = serverP + iprsP + vendorP;

            var seriesDonut = totalP > 0 ? [serverP, iprsP, vendorP] : [0, 0, 0];

            var options1 = {
                chart: {
                    type: 'donut',
                    height: 250,
                    fontFamily: 'inherit'
                },
                series: seriesDonut,
                labels: ['Server (IT)', 'IPSRS', 'Vendor'],
                colors: ['#5d87ff', '#13deb9', '#ffae1f'],
                legend: {
                    show: false
                },
                dataLabels: {
                    enabled: totalP > 0
                },
                plotOptions: {
                    pie: {
                        donut: {
                            size: '70%',
                            labels: {
                                show: true,
                                total: {
                                    show: true,
                                    label: 'Total Selesai',
                                    formatter: function () {
                                        return '{{ $currentMonthMaintenancesDiperbaiki }}';
                                    }
                                }
                            }
                        }
                    }
                },
                tooltip: {
                    y: {
                        formatter: function (val) {
                            return val + "%";
                        }
                    }
                }
            };
            var chart1 = new ApexCharts(document.querySelector("#get-perbaiki"), options1);
            chart1.render();

            // Chart 2: Bar Chart Distribusi Barang Berdasarkan Jenis
            var jenisKeys = @json(array_keys($barangByJenis));
            var jenisValues = @json(array_values($barangByJenis));

            var options2 = {
                chart: {
                    type: 'bar',
                    height: 310,
                    fontFamily: 'inherit',
                    toolbar: {
                        show: false
                    }
                },
                series: [{
                    name: 'Jumlah Barang',
                    data: jenisValues
                }],
                colors: ['#5d87ff'],
                plotOptions: {
                    bar: {
                        borderRadius: 4,
                        columnWidth: '40%',
                        distributed: true
                    }
                },
                dataLabels: {
                    enabled: false
                },
                legend: {
                    show: false
                },
                xaxis: {
                    categories: jenisKeys,
                    labels: {
                        style: {
                            fontSize: '12px'
                        }
                    }
                },
                yaxis: {
                    labels: {
                        formatter: function(val) {
                            return Math.floor(val);
                        }
                    }
                },
                grid: {
                    borderColor: '#f1f1f1',
                    strokeDashArray: 4
                }
            };
            var chart2 = new ApexCharts(document.querySelector("#barang-by-jenis"), options2);
            chart2.render();

            // Chart 3: Area/Line Chart Tren Maintenance Bulanan
            var options3 = {
                chart: {
                    type: 'area',
                    height: 310,
                    fontFamily: 'inherit',
                    toolbar: {
                        show: false
                    }
                },
                series: [{
                    name: 'Maintenance Masuk',
                    data: @json(array_values($monthlyAdditionsMaintenance))
                }],
                colors: ['#5d87ff'],
                fill: {
                    type: 'gradient',
                    gradient: {
                        shadeIntensity: 1,
                        opacityFrom: 0.45,
                        opacityTo: 0.05,
                        stops: [0, 90, 100]
                    }
                },
                stroke: {
                    curve: 'smooth',
                    width: 2.5
                },
                markers: {
                    size: 4,
                    colors: ['#5d87ff'],
                    strokeColors: '#fff',
                    strokeWidth: 2,
                    hover: {
                        size: 7
                    }
                },
                xaxis: {
                    categories: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                    labels: {
                        style: {
                            fontSize: '12px'
                        }
                    }
                },
                yaxis: {
                    labels: {
                        formatter: function(val) {
                            return Math.floor(val);
                        }
                    }
                },
                grid: {
                    borderColor: '#f1f1f1',
                    strokeDashArray: 4
                }
            };
            var chart3 = new ApexCharts(document.querySelector("#monthly-broken-maintenance"), options3);
            chart3.render();
        });
    </script>
@endsection
