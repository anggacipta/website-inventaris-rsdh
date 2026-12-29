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
                        <h4 class="card-title fw-semibold mb-1 text-danger">Data Barang Dihapus (Sampah)</h4>
                        <p class="text-muted mb-0 small">Daftar inventaris barang yang telah dihapus sementara. Anda dapat memulihkan atau menghapus data secara permanen.</p>
                    </div>
                    <div>
                        <a href="{{ route('barang.index') }}" class="btn btn-outline-secondary btn-sm d-flex align-items-center gap-1">
                            <i class="ti ti-arrow-left fs-4"></i> Kembali ke Inventaris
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
                            <th>Pengadaan</th>
                            <th>Harga</th>
                            <th class="text-center">Kondisi Terakhir</th>
                            <th>Keterangan</th>
                            <th class="text-center" style="width: 180px;">Aksi</th>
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
                                        <img src="{{ asset('images/' . $barang->photo) }}" class="rounded border object-fit-cover shadow-sm" width="55" height="55" alt="{{ $barang->nama_barang }}">
                                    @endif
                                </td>
                                <td>
                                    <span class="fw-semibold text-dark">{{ $barang->nama_barang }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-secondary-subtle text-secondary border">{{ $barang->kode_barang }}</span>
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
                                    <div><strong>Tgl:</strong> {{ $barang->tahun_pengadaan ? \Carbon\Carbon::parse($barang->tahun_pengadaan)->format('d/m/Y') : '-' }}</div>
                                    <div class="text-muted"><strong>Distributor:</strong> {{ $barang->distributors->nama_distributor ?? ($barang->distributor ?: '-') }}</div>
                                </td>
                                <td class="fw-semibold text-dark">
                                    Rp {{ number_format($barang->harga, 0, ',', '.') }}
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-secondary">{{ $barang->kondisiBarang->kondisi_barang ?? '-' }}</span>
                                </td>
                                <td class="small text-truncate" style="max-width: 160px;" title="{{ $barang->keterangan }}">
                                    {{ $barang->keterangan ?: '-' }}
                                </td>
                                <td>
                                    <div class="d-flex flex-wrap gap-1 justify-content-center">
                                        <form action="{{ route('barang.restore', $barang->id) }}" method="post" class="d-inline restore-form">
                                            @csrf
                                            @method('patch')
                                            <button type="submit" class="btn btn-success btn-sm d-flex align-items-center gap-1" title="Pulihkan Data">
                                                <i class="ti ti-rotate-clockwise"></i> Pulihkan
                                            </button>
                                        </form>
                                        <form action="{{ route('barang.forceDelete', $barang->id) }}" method="post" class="d-inline force-delete-form">
                                            @csrf
                                            @method('delete')
                                            <button type="submit" class="btn btn-outline-danger btn-sm d-flex align-items-center gap-1" title="Hapus Permanen">
                                                <i class="ti ti-trash"></i> Hapus Permanen
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="text-center py-4 text-muted">
                                    <i class="ti ti-inbox fs-8 d-block mb-2"></i>
                                    Tidak ada data barang yang terhapus.
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">
                    <div class="small text-muted">
                        Menampilkan {{ $barangs->firstItem() ?? 0 }} sampai {{ $barangs->lastItem() ?? 0 }} dari {{ $barangs->total() }} barang terhapus
                    </div>
                    <div>
                        {{ $barangs->links('pagination::bootstrap-5') }}
                    </div>
                </div>

                <!-- Export Section for IPRS / Server -->
                @if(auth()->user()->role->name == 'iprs' || auth()->user()->role->name == 'server')
                    <div class="card border mt-4">
                        <div class="card-header bg-light py-2">
                            <span class="fw-semibold small"><i class="ti ti-download me-1"></i> Ekspor Laporan Data Barang Dihapus</span>
                        </div>
                        <div class="card-body py-3">
                            <form action="{{ route('barang.dihapus.pdf') }}" method="GET" id="export-form">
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

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // SweetAlert Restore
            const restoreForms = document.querySelectorAll('.restore-form');
            restoreForms.forEach(form => {
                form.addEventListener('submit', function (event) {
                    event.preventDefault();
                    Swal.fire({
                        title: 'Pulihkan Barang?',
                        text: "Data barang akan dikembalikan ke daftar inventaris aktif.",
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#198754',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Ya, Pulihkan!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });

            // SweetAlert Force Delete
            const forceDeleteForms = document.querySelectorAll('.force-delete-form');
            forceDeleteForms.forEach(form => {
                form.addEventListener('submit', function (event) {
                    event.preventDefault();
                    Swal.fire({
                        title: 'Hapus Permanen?',
                        text: "PERINGATAN: Data ini akan dihapus secara permanen dan tidak dapat dipulihkan kembali!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#dc3545',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Ya, Hapus Permanen!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });
        });
    </script>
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
                    let filename = isExcel ? 'laporan_barang_dihapus.xlsx' : 'laporan_barang_dihapus.pdf';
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
