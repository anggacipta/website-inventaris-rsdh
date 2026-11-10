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
                        <h4 class="card-title fw-semibold mb-1">Riwayat Mutasi & Pemindahan Barang</h4>
                        <p class="text-muted mb-0 small">Pencatatan riwayat perpindahan lokasi aset antar unit kerja dan ruangan di RS Dian Husada.</p>
                    </div>
                    <div>
                        <a href="{{ route('mutasi.create') }}" class="btn btn-primary btn-sm d-flex align-items-center gap-1">
                            <i class="ti ti-arrows-left-right fs-4"></i> Proses Mutasi Baru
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

                <!-- Filter Card -->
                <div class="card bg-light-subtle border mb-4">
                    <div class="card-body py-3">
                        <form action="{{ route('mutasi.index') }}" method="GET">
                            <div class="row g-2">
                                <div class="col-md-3">
                                    <label class="form-label small fw-semibold text-muted mb-1">Pencarian</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-white"><i class="ti ti-search"></i></span>
                                        <input type="text" name="search" placeholder="Nomor BAST, nama, kode..." value="{{ request('search') }}" class="form-control">
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label small fw-semibold text-muted mb-1">Unit Asal</label>
                                    <select name="unit_kerja_asal" class="form-select js-example-basic-single">
                                        <option value="">Semua Unit Asal</option>
                                        @foreach($unitKerjas as $uk)
                                            <option value="{{ $uk->id }}" {{ request('unit_kerja_asal') == $uk->id ? 'selected' : '' }}>
                                                {{ $uk->unit_kerja }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label small fw-semibold text-muted mb-1">Unit Tujuan</label>
                                    <select name="unit_kerja_tujuan" class="form-select js-example-basic-single">
                                        <option value="">Semua Unit Tujuan</option>
                                        @foreach($unitKerjas as $uk)
                                            <option value="{{ $uk->id }}" {{ request('unit_kerja_tujuan') == $uk->id ? 'selected' : '' }}>
                                                {{ $uk->unit_kerja }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                @php
                                    $namaBulan = [
                                        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                                        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                                        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                                    ];
                                @endphp

                                <div class="col-md-3">
                                    <label class="form-label small fw-semibold text-muted mb-1">Periode Bulan & Tahun</label>
                                    <div class="d-flex gap-1">
                                        <select name="bulan" class="form-select">
                                            <option value="">Bulan</option>
                                            @foreach($namaBulan as $num => $nama)
                                                <option value="{{ $num }}" {{ request('bulan') == $num ? 'selected' : '' }}>{{ $nama }}</option>
                                            @endforeach
                                        </select>
                                        <select name="tahun" class="form-select">
                                            <option value="">Tahun</option>
                                            @for($i = now()->year; $i >= now()->year - 5; $i--)
                                                <option value="{{ $i }}" {{ request('tahun') == $i ? 'selected' : '' }}>{{ $i }}</option>
                                            @endfor
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12 d-flex justify-content-end gap-2 mt-2">
                                    <button type="submit" class="btn btn-primary btn-sm d-flex align-items-center gap-1">
                                        <i class="ti ti-filter"></i> Terapkan Filter
                                    </button>
                                    @if(request()->hasAny(['search', 'unit_kerja_asal', 'unit_kerja_tujuan', 'bulan', 'tahun']))
                                        <a href="{{ route('mutasi.index') }}" class="btn btn-outline-secondary btn-sm d-flex align-items-center gap-1">
                                            <i class="ti ti-refresh"></i> Reset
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
                            <th>No. BAST Mutasi</th>
                            <th>Tanggal Mutasi</th>
                            <th>Barang</th>
                            <th>Lokasi Asal</th>
                            <th class="text-center" style="width: 30px;"><i class="ti ti-arrow-right"></i></th>
                            <th>Lokasi Baru (Tujuan)</th>
                            <th>Alasan Pemindahan</th>
                            <th>Pihak Terkait</th>
                            <th class="text-center" style="width: 140px;">Aksi</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse ($mutasis as $mutasi)
                            <tr>
                                <td class="text-center">{{ ($mutasis->currentPage() - 1) * $mutasis->perPage() + $loop->iteration }}</td>
                                <td>
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle font-monospace">
                                        {{ $mutasi->nomor_mutasi }}
                                    </span>
                                </td>
                                <td>{{ $mutasi->tanggal_mutasi ? $mutasi->tanggal_mutasi->format('d/m/Y') : '-' }}</td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $mutasi->barang->nama_barang ?? '-' }}</div>
                                    <small class="text-muted">
                                        Kode: {{ $mutasi->barang->kode_barang ?? '-' }}
                                        @if($mutasi->barang && $mutasi->barang->no_seri)
                                            | SN: {{ $mutasi->barang->no_seri }}
                                        @endif
                                    </small>
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $mutasi->unitKerjaAsal->unit_kerja ?? '-' }}</div>
                                    @if($mutasi->unitKerjaTurunanAsal)
                                        <span class="badge bg-light text-dark border">
                                            <i class="ti ti-corner-down-right"></i> {{ $mutasi->unitKerjaTurunanAsal->nama_turunan }}
                                        </span>
                                    @endif
                                </td>
                                <td class="text-center text-primary">
                                    <i class="ti ti-arrow-right fs-5"></i>
                                </td>
                                <td>
                                    <div class="fw-semibold text-success">{{ $mutasi->unitKerjaTujuan->unit_kerja ?? '-' }}</div>
                                    @if($mutasi->unitKerjaTurunanTujuan)
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">
                                            <i class="ti ti-corner-down-right"></i> {{ $mutasi->unitKerjaTurunanTujuan->nama_turunan }}
                                        </span>
                                    @endif
                                </td>
                                <td class="small text-truncate" style="max-width: 200px;" title="{{ $mutasi->alasan_mutasi }}">
                                    {{ $mutasi->alasan_mutasi }}
                                </td>
                                <td class="small">
                                    <div><strong>Penyerah:</strong> {{ $mutasi->nama_penyerah ?: ($mutasi->user->name ?? '-') }}</div>
                                    <div class="text-muted"><strong>Penerima:</strong> {{ $mutasi->nama_penerima ?: '-' }}</div>
                                </td>
                                <td>
                                    <div class="d-flex gap-1 justify-content-center">
                                        <!-- Cetak Dokumen BAST PDF -->
                                        <a href="{{ route('mutasi.bast', $mutasi->id) }}" target="_blank" class="btn btn-outline-danger btn-sm p-1 px-2" title="Cetak Surat BAST (PDF)">
                                            <i class="ti ti-file-text"></i> Cetak BAST
                                        </a>
                                        <!-- Jejak Riwayat Aset -->
                                        @if($mutasi->barang_id)
                                            <a href="{{ route('mutasi.history', $mutasi->barang_id) }}" class="btn btn-outline-info btn-sm p-1 px-2" title="Lihat Jejak Riwayat Aset">
                                                <i class="ti ti-history"></i>
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center py-4 text-muted">
                                    <i class="ti ti-inbox fs-8 d-block mb-2"></i>
                                    Belum ada data riwayat mutasi barang tercatat.
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">
                    <div class="small text-muted">
                        Menampilkan {{ $mutasis->firstItem() ?? 0 }} sampai {{ $mutasis->lastItem() ?? 0 }} dari {{ $mutasis->total() }} data mutasi
                    </div>
                    <div>
                        {{ $mutasis->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
            @include('dashboard.admin.layouts.footer')
        </div>
    </div>
@endsection

