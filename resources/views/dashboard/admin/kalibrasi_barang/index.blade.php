@extends('dashboard.admin.layouts.main')

@section('content')
    <!--  Header Start -->
    @include('dashboard.admin.layouts.navbar')
    <!--  Header End -->

    <div class="container-fluid">
        <div class="card">
            <div class="card-body">
                <!-- Page Header -->
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                    <div>
                        <h4 class="card-title fw-semibold mb-1">Jadwal & Data Kalibrasi Alat</h4>
                        <p class="text-muted mb-0 small">Monitoring masa berlaku sertifikat dan jadwal kalibrasi alat kesehatan / inventaris rumah sakit.</p>
                    </div>
                    <div>
                        <a href="{{ route('log.kalibrasi.barang') }}" class="btn btn-outline-primary btn-sm d-flex align-items-center gap-1">
                            <i class="ti ti-history fs-4"></i> Riwayat Log Kalibrasi
                        </a>
                    </div>
                </div>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="ti ti-check me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="ti ti-alert-circle me-2"></i> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <!-- KPI Alert Cards -->
                <div class="row g-3 mb-4">
                    <div class="col-md-3 col-sm-6">
                        <a href="{{ route('kalibrasi.barang.index') }}" class="text-decoration-none">
                            <div class="card border mb-0 shadow-none hover-shadow transition">
                                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                                    <div>
                                        <div class="text-muted small fw-semibold">Total Alat Terkalibrasi</div>
                                        <div class="fs-6 fw-bold text-dark">{{ $countTotal }} Unit</div>
                                    </div>
                                    <div class="p-2 rounded bg-primary-subtle text-primary">
                                        <i class="ti ti-certificate fs-5"></i>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <a href="{{ route('kalibrasi.barang.index', ['status' => 'expired']) }}" class="text-decoration-none">
                            <div class="card border border-danger-subtle bg-danger-subtle mb-0 shadow-none">
                                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                                    <div>
                                        <div class="text-danger small fw-semibold">Sertifikat Kedaluwarsa</div>
                                        <div class="fs-6 fw-bold text-danger">{{ $countExpired }} Unit</div>
                                    </div>
                                    <div class="p-2 rounded bg-danger text-white">
                                        <i class="ti ti-alert-circle fs-5"></i>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <a href="{{ route('kalibrasi.barang.index', ['status' => 'segera']) }}" class="text-decoration-none">
                            <div class="card border border-warning-subtle bg-warning-subtle mb-0 shadow-none">
                                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                                    <div>
                                        <div class="text-warning-emphasis small fw-semibold">Jatuh Tempo &le; 30 Hari</div>
                                        <div class="fs-6 fw-bold text-warning-emphasis">{{ $countSegera }} Unit</div>
                                    </div>
                                    <div class="p-2 rounded bg-warning text-dark">
                                        <i class="ti ti-clock fs-5"></i>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <a href="{{ route('kalibrasi.barang.index', ['status' => 'aman']) }}" class="text-decoration-none">
                            <div class="card border border-success-subtle bg-success-subtle mb-0 shadow-none">
                                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                                    <div>
                                        <div class="text-success small fw-semibold">Masa Berlaku Aman</div>
                                        <div class="fs-6 fw-bold text-success">{{ $countAman }} Unit</div>
                                    </div>
                                    <div class="p-2 rounded bg-success text-white">
                                        <i class="ti ti-check fs-5"></i>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Filter Card -->
                <div class="card bg-light-subtle border mb-4">
                    <div class="card-body py-3">
                        <form action="{{ route('kalibrasi.barang.index') }}" method="GET">
                            <div class="row g-2">
                                <div class="col-md-4">
                                    <label class="form-label small fw-semibold text-muted mb-1">Pencarian</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-white"><i class="ti ti-search"></i></span>
                                        <input type="text" name="search" placeholder="Cari nama, distributor, kode barang..." value="{{ request('search') }}" class="form-control">
                                    </div>
                                </div>

                                @if(auth()->user()->role->name == 'iprs' || auth()->user()->role->name == 'server')
                                    <div class="col-md-4">
                                        <label class="form-label small fw-semibold text-muted mb-1">Unit Kerja</label>
                                        <select name="unit_kerja" class="form-select js-example-basic-single">
                                            <option value="">Semua Unit Kerja</option>
                                            @foreach($unitKerjas as $unitKerja)
                                                <option value="{{ $unitKerja->unit_kerja }}" {{ request('unit_kerja') == $unitKerja->unit_kerja ? 'selected' : '' }}>
                                                    {{ $unitKerja->unit_kerja }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label small fw-semibold text-muted mb-1">Jenis Barang</label>
                                        <select name="jenis_barang" class="form-select js-example-basic-single">
                                            <option value="">Semua Jenis Barang</option>
                                            @foreach($jenisBarangs as $jenisBarang)
                                                <option value="{{ $jenisBarang->jenis_barang }}" {{ request('jenis_barang') == $jenisBarang->jenis_barang ? 'selected' : '' }}>
                                                    {{ $jenisBarang->jenis_barang }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                @endif

                                @php
                                    $namaBulan = [
                                        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                                        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                                        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                                    ];
                                @endphp

                                <div class="col-md-3">
                                    <label class="form-label small fw-semibold text-muted mb-1">Status Sertifikat</label>
                                    <select name="status" class="form-select">
                                        <option value="">Semua Status</option>
                                        <option value="expired" {{ request('status') == 'expired' ? 'selected' : '' }}>🔴 Kedaluwarsa (Expired)</option>
                                        <option value="segera" {{ request('status') == 'segera' ? 'selected' : '' }}>🟡 Jatuh Tempo (&le; 30 Hari)</option>
                                        <option value="aman" {{ request('status') == 'aman' ? 'selected' : '' }}>🟢 Masih Berlaku (Aman)</option>
                                    </select>
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label small fw-semibold text-muted mb-1">Bulan Pelaksanaan</label>
                                    <select name="bulan" class="form-select">
                                        <option value="">Semua Bulan</option>
                                        @foreach($namaBulan as $num => $nama)
                                            <option value="{{ $num }}" {{ request('bulan') == $num ? 'selected' : '' }}>{{ $nama }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-2">
                                    <label class="form-label small fw-semibold text-muted mb-1">Tahun Pelaksanaan</label>
                                    <select name="tahun" class="form-select">
                                        <option value="">Semua Tahun</option>
                                        @for($i = now()->year - 2; $i <= now()->year + 5; $i++)
                                            <option value="{{ $i }}" {{ request('tahun') == $i ? 'selected' : '' }}>{{ $i }}</option>
                                        @endfor
                                    </select>
                                </div>

                                <div class="col-md-4 d-flex align-items-end gap-2">
                                    <button type="submit" class="btn btn-primary d-flex align-items-center gap-1">
                                        <i class="ti ti-filter"></i> Terapkan Filter
                                    </button>
                                    @if(request()->hasAny(['search', 'unit_kerja', 'jenis_barang', 'bulan', 'tahun', 'status']))
                                        <a href="{{ route('kalibrasi.barang.index') }}" class="btn btn-outline-secondary d-flex align-items-center gap-1">
                                            <i class="ti ti-refresh"></i> Reset Filter
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Table Section -->
                <div class="table-responsive">
                    <table class="table table-hover table-bordered align-middle text-nowrap mb-3">
                        <thead class="table-light">
                        <tr>
                            <th class="text-center" style="width: 40px;">No</th>
                            <th class="text-center" style="width: 70px;">Foto</th>
                            <th>Nama Barang</th>
                            <th>Kode Barang</th>
                            <th>Unit Kerja & Lokasi</th>
                            <th>Merk / Jenis</th>
                            <th>No Seri</th>
                            <th>No. Sertifikat</th>
                            <th>Tgl Kalibrasi</th>
                            <th>Jatuh Tempo</th>
                            <th class="text-center">Status Kalibrasi</th>
                            <th class="text-center" style="width: 140px;">Aksi</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse ($barangs as $barang)
                            @php
                                $statusKalibrasi = $barang->status_kalibrasi;
                                $tglExpired = $barang->tgl_expired_kalibrasi 
                                    ? \Carbon\Carbon::parse($barang->tgl_expired_kalibrasi) 
                                    : ($barang->tanggal_kalibrasi ? \Carbon\Carbon::parse($barang->tanggal_kalibrasi)->addYear() : null);
                            @endphp
                            <tr>
                                <td class="text-center">{{ ($barangs->currentPage() - 1) * $barangs->perPage() + $loop->iteration }}</td>
                                <td class="text-center">
                                    @if($barang->photo == 'no_image.png' || empty($barang->photo))
                                        <img src="{{ asset('images/no_image/no_image.png') }}" class="rounded border object-fit-cover" width="55" height="55" alt="No image">
                                    @else
                                        <a href="{{ asset('images/' . $barang->photo) }}" target="_blank">
                                            <img src="{{ asset('images/' . $barang->photo) }}" class="rounded border object-fit-cover shadow-sm" width="55" height="55" alt="{{ $barang->nama_barang }}">
                                        </a>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $barang->nama_barang }}</div>
                                    <small class="text-muted">{{ $barang->distributors->nama_distributor ?? ($barang->distributor ?: '-') }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle">{{ $barang->kode_barang }}</span>
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $barang->unitKerja->unit_kerja ?? '-' }}</div>
                                    @if($barang->unitKerjaTurunan)
                                        <span class="badge bg-light text-dark border">
                                            <i class="ti ti-corner-down-right"></i> {{ $barang->unitKerjaTurunan->nama_turunan }}
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <div><strong>Merk:</strong> {{ $barang->merkBarang->merk_barang ?? '-' }}</div>
                                    <div class="text-muted small"><strong>Jenis:</strong> {{ $barang->jenisBarang->jenis_barang ?? '-' }}</div>
                                </td>
                                <td class="small">
                                    {{ $barang->no_seri ?: '-' }}
                                </td>
                                <td>
                                    @if($barang->no_sertifikat)
                                        <span class="badge bg-light text-dark border font-monospace">{{ $barang->no_sertifikat }}</span>
                                    @else
                                        <span class="text-muted small">Belum ada</span>
                                    @endif
                                </td>
                                <td>
                                    @if($barang->tanggal_kalibrasi)
                                        <div class="fw-semibold">{{ $barang->formatted_tanggal_kalibrasi }}</div>
                                    @else
                                        <span class="text-muted small">Belum dicatat</span>
                                    @endif
                                </td>
                                <td>
                                    @if($tglExpired)
                                        <div class="fw-semibold">{{ $tglExpired->translatedFormat('d F Y') }}</div>
                                        <small class="text-muted">({{ $tglExpired->diffForHumans() }})</small>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <span class="badge {{ $statusKalibrasi['badge'] }} py-1 px-2">
                                        @if($statusKalibrasi['status'] == 'expired')
                                            <i class="ti ti-alert-triangle me-1"></i>
                                        @elseif($statusKalibrasi['status'] == 'segera')
                                            <i class="ti ti-clock me-1"></i>
                                        @elseif($statusKalibrasi['status'] == 'aman')
                                            <i class="ti ti-check me-1"></i>
                                        @endif
                                        {{ $statusKalibrasi['label'] }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('kalibrasi.barang.edit', $barang->id) }}" class="btn btn-outline-primary btn-sm d-flex align-items-center justify-content-center gap-1" title="Perbarui Sertifikat & Tanggal Kalibrasi">
                                        <i class="ti ti-calendar-check"></i> Sudah Kalibrasi
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="text-center py-4 text-muted">
                                    <i class="ti ti-inbox fs-8 d-block mb-2"></i>
                                    Tidak ada data barang yang sesuai dengan filter kalibrasi.
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">
                    <div class="small text-muted">
                        Menampilkan {{ $barangs->firstItem() ?? 0 }} sampai {{ $barangs->lastItem() ?? 0 }} dari {{ $barangs->total() }} barang
                    </div>
                    <div>
                        {{ $barangs->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
            @include('dashboard.admin.layouts.footer')
        </div>
    </div>
@endsection
