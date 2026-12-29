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
                        <h4 class="card-title fw-semibold mb-1">Data Inventaris Barang</h4>
                        <p class="text-muted mb-0 small">Kelola data inventaris, status pemeliharaan, dan cetak label barcode/stiker.</p>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('print.sticker.all') }}" target="_blank" class="btn btn-outline-success btn-sm d-flex align-items-center gap-1">
                            <i class="ti ti-printer fs-4"></i> Cetak Semua Stiker
                        </a>
                        @can('create.barang')
                            <a href="{{ route('barang.create') }}" class="btn btn-primary btn-sm d-flex align-items-center gap-1">
                                <i class="ti ti-plus fs-4"></i> Tambah Barang
                            </a>
                        @endcan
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
                        <form action="{{ route('barang.index') }}" method="GET">
                            <div class="row g-2 align-items-end">
                                <div class="col-md-4">
                                    <label class="form-label small fw-semibold text-muted mb-1">Pencarian</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-white"><i class="ti ti-search"></i></span>
                                        <input type="text" name="search" placeholder="Cari nama, distributor, kode barang..." value="{{ request('search') }}" class="form-control">
                                    </div>
                                </div>

                                @if(auth()->user()->role->name == 'iprs' || auth()->user()->role->name == 'server')
                                    <div class="col-md-3">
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
                                    <div class="col-md-3">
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

                                <div class="col-md-2 d-flex gap-1">
                                    <button type="submit" class="btn btn-primary flex-fill">
                                        <i class="ti ti-filter"></i> Filter
                                    </button>
                                    @if(request()->hasAny(['search', 'unit_kerja', 'jenis_barang']))
                                        <a href="{{ route('barang.index') }}" class="btn btn-outline-secondary" title="Reset Filter">
                                            <i class="ti ti-refresh"></i>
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
                            <th>No Seri / AKD</th>
                            <th>Pengadaan</th>
                            <th>Harga</th>
                            <th>Distributor</th>
                            <th class="text-center">Kondisi</th>
                            <th>Keterangan</th>
                            <th class="text-center" style="width: 150px;">Aksi</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse ($barangs as $barang)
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
                                    <span class="fw-semibold text-dark">{{ $barang->nama_barang }}</span>
                                    @if($barang->tanggal_kalibrasi)
                                        @php $statusKalibrasi = $barang->status_kalibrasi; @endphp
                                        <div class="mt-1">
                                            <span class="badge {{ $statusKalibrasi['badge'] }}" style="font-size: 0.7rem;" title="Jatuh Tempo: {{ $barang->tgl_expired_kalibrasi?->format('d/m/Y') ?? '-' }}">
                                                <i class="ti ti-certificate"></i> {{ $statusKalibrasi['label'] }}
                                            </span>
                                        </div>
                                    @endif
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
                                    <div><strong>Seri:</strong> {{ $barang->no_seri ?: '-' }}</div>
                                    <div class="text-muted"><strong>AKD:</strong> {{ $barang->no_akl_akd ?: '-' }}</div>
                                </td>
                                <td class="small">
                                    <div><strong>Tgl:</strong> {{ $barang->tahun_pengadaan ? \Carbon\Carbon::parse($barang->tahun_pengadaan)->format('d/m/Y') : '-' }}</div>
                                    <div class="text-muted"><strong>Masa Pakai:</strong> {{ $barang->umur_ekonomis ?? 5 }} Thn</div>
                                    @php $statusUmur = $barang->status_umur_pakai; @endphp
                                    <div class="mt-1">
                                        <span class="badge {{ $statusUmur['badge'] }}" style="font-size: 0.7rem;" title="Habis Masa Pakai: {{ $barang->tgl_habis_pakai?->format('d/m/Y') ?? '-' }}">
                                            <i class="ti ti-hourglass"></i> {{ $statusUmur['label'] }}
                                        </span>
                                    </div>
                                </td>
                                <td class="fw-semibold text-dark">
                                    Rp {{ number_format($barang->harga, 0, ',', '.') }}
                                </td>
                                <td class="small text-muted">
                                    {{ $barang->distributors->nama_distributor ?? ($barang->distributor ?: '-') }}
                                </td>
                                <td class="text-center">
                                    @php
                                        $kondisi = $barang->kondisiBarang->kondisi_barang ?? '-';
                                    @endphp
                                    @if(in_array($kondisi, ['Maintenance', 'Maintenance Lanjutan']))
                                        <span class="badge bg-warning text-dark"><i class="ti ti-tool"></i> {{ $kondisi }}</span>
                                    @elseif($kondisi == 'Rusak')
                                        <span class="badge bg-danger"><i class="ti ti-alert-triangle"></i> Rusak</span>
                                    @elseif($kondisi == 'Digantikan')
                                        <span class="badge bg-secondary"><i class="ti ti-replace"></i> Digantikan</span>
                                    @else
                                        <span class="badge bg-success"><i class="ti ti-circle-check"></i> {{ $kondisi }}</span>
                                    @endif
                                </td>
                                <td class="small text-truncate" style="max-width: 160px;" title="{{ $barang->keterangan }}">
                                    {{ $barang->keterangan ?: '-' }}
                                </td>
                                <td>
                                    <div class="d-flex flex-wrap gap-1 justify-content-center">
                                        <!-- Cetak Stiker -->
                                        <a href="{{ route('print.sticker', $barang->id) }}" target="_blank" class="btn btn-outline-info btn-sm p-1 px-2" title="Cetak Stiker Label">
                                            <i class="ti ti-printer"></i>
                                        </a>

                                        <!-- Maintenance Action -->
                                        @if($barang->kondisiBarang->kondisi_barang == 'Maintenance' || $barang->kondisiBarang->kondisi_barang == 'Maintenance Lanjutan')
                                            <a href="{{ route('maintenance.index') }}" class="btn btn-warning btn-sm p-1 px-2" title="Sedang Maintenance">
                                                <i class="ti ti-tool"></i>
                                            </a>
                                        @elseif($barang->kondisiBarang->kondisi_barang == 'Rusak')
                                            <a href="{{ route('penggantian.barang.edit', $barang->id) }}" class="btn btn-danger btn-sm p-1 px-2" title="Ganti Barang Rusak">
                                                <i class="ti ti-refresh"></i>
                                            </a>
                                        @elseif($barang->kondisiBarang->kondisi_barang != 'Digantikan')
                                            <a href="{{ route('maintenance.create', $barang->id) }}" class="btn btn-outline-success btn-sm p-1 px-2" title="Ajukan Maintenance">
                                                <i class="ti ti-tool"></i>
                                            </a>
                                        @endif

                                        <!-- Edit -->
                                        @can('update.barang')
                                            <a href="{{ route('barang.edit', $barang->id) }}" class="btn btn-outline-primary btn-sm p-1 px-2" title="Edit Barang">
                                                <i class="ti ti-edit"></i>
                                            </a>
                                        @endcan

                                        <!-- Mutasi Barang & Jejak Aset -->
                                        @if($barang->kondisiBarang->kondisi_barang != 'Rusak' && $barang->kondisiBarang->kondisi_barang != 'Digantikan')
                                            <a href="{{ route('mutasi.create', $barang->id) }}" class="btn btn-outline-secondary btn-sm p-1 px-2" title="Mutasi / Pindah Ruangan">
                                                <i class="ti ti-arrows-left-right"></i>
                                            </a>
                                        @endif
                                        <a href="{{ route('mutasi.history', $barang->id) }}" class="btn btn-outline-secondary btn-sm p-1 px-2" title="Jejak Riwayat Mutasi">
                                            <i class="ti ti-history"></i>
                                        </a>

                                        <!-- Hapus -->
                                        @can('delete.barang')
                                            <a href="{{ route('create.log.barang', $barang->id) }}" class="btn btn-outline-danger btn-sm p-1 px-2" title="Hapus Barang">
                                                <i class="ti ti-trash"></i>
                                            </a>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="13" class="text-center py-4 text-muted">
                                    <i class="ti ti-inbox fs-8 d-block mb-2"></i>
                                    Tidak ada data barang yang ditemukan.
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

                <!-- Export Section for IPRS / Server -->
                @if(auth()->user()->role->name == 'iprs' || auth()->user()->role->name == 'server')
                    <div class="card border mt-4">
                        <div class="card-header bg-light py-2">
                            <span class="fw-semibold small"><i class="ti ti-download me-1"></i> Ekspor Laporan Data Barang</span>
                        </div>
                        <div class="card-body py-3">
                            <form action="{{ route('barang.pdf') }}" method="GET" id="export-form">
                                <div class="row g-2 align-items-center">
                                    <div class="col-md-2 col-sm-6">
                                        <select name="format_export" class="form-select form-select-sm">
                                            <option value="pdf">Format PDF</option>
                                            <option value="excel">Format Excel</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3 col-sm-6">
                                        <select name="jenis_barang" class="form-select form-select-sm js-example-basic-single">
                                            <option value="">Semua Jenis Barang</option>
                                            @foreach($jenisBarangs as $jenisBarang)
                                                <option value="{{ $jenisBarang->jenis_barang }}">{{ $jenisBarang->jenis_barang }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3 col-sm-6">
                                        <select name="unit_kerja" class="form-select form-select-sm js-example-basic-single">
                                            <option value="">Semua Unit Kerja</option>
                                            @foreach($unitKerjas as $unitKerja)
                                                <option value="{{ $unitKerja->unit_kerja }}">{{ $unitKerja->unit_kerja }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-2 col-sm-6">
                                        <select name="tahun" class="form-select form-select-sm js-example-basic-single">
                                            <option value="">Semua Tahun</option>
                                            @for($i = now()->year; $i >= now()->year - 10; $i--)
                                                <option value="{{ $i }}">{{ $i }}</option>
                                            @endfor
                                        </select>
                                    </div>
                                    <div class="col-md-2 col-sm-12">
                                        <button type="submit" class="btn btn-outline-success btn-sm w-100" id="export-btn">
                                            <i class="ti ti-file-export me-1"></i> Download Laporan
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                @endif
            </div>
            @include('dashboard.admin.layouts.footer')
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const exportForm = document.getElementById('export-form');
            if (!exportForm) return;

            const exportBtn = document.getElementById('export-btn');
            const originalBtnHtml = exportBtn ? exportBtn.innerHTML : '';

            exportForm.addEventListener('submit', async function (event) {
                event.preventDefault();

                if (exportBtn) {
                    exportBtn.disabled = true;
                    exportBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Menyiapkan file...';
                }

                Swal.fire({
                    title: 'Menyiapkan laporan...',
                    html: '<span class="text-muted small">File sedang dibuat, mohon tunggu.</span>',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    showConfirmButton: false,
                    didOpen: () => Swal.showLoading()
                });

                try {
                    const params = new URLSearchParams(new FormData(exportForm));
                    const response = await fetch(exportForm.action + '?' + params.toString(), {
                        headers: { 'X-Requested-With': 'XMLHttpRequest' },
                        credentials: 'same-origin'
                    });

                    if (!response.ok) {
                        throw new Error('Gagal membuat file (HTTP ' + response.status + ')');
                    }

                    const blob = await response.blob();
                    const isExcel = exportForm.querySelector('[name="format_export"]')?.value === 'excel';
                    let filename = isExcel ? 'laporan_barang.xlsx' : 'laporan_barang.pdf';
                    const disposition = response.headers.get('Content-Disposition') || '';
                    const match = disposition.match(/filename\*?=(?:UTF-8'')?"?([^";]+)"?/i);
                    if (match && match[1]) {
                        filename = decodeURIComponent(match[1]);
                    }

                    const objectUrl = URL.createObjectURL(blob);
                    const link = document.createElement('a');
                    link.href = objectUrl;
                    link.download = filename;
                    document.body.appendChild(link);
                    link.click();
                    link.remove();
                    URL.revokeObjectURL(objectUrl);

                    Swal.close();
                } catch (error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal mengunduh laporan',
                        text: error.message || 'Terjadi kesalahan saat membuat file.'
                    });
                } finally {
                    if (exportBtn) {
                        exportBtn.disabled = false;
                        exportBtn.innerHTML = originalBtnHtml;
                    }
                }
            });
        });
    </script>
@endsection
