@extends('dashboard.admin.layouts.main')

@section('content')
    @include('dashboard.admin.layouts.navbar')
    <div class="container-fluid">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="card-title fw-semibold mb-0">Data Pengajuan Maintenance</h4>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle">
                        <thead class="table-light">
                        <tr>
                            <th class="text-center" style="width: 50px;">No</th>
                            <th>Kode Barang</th>
                            <th>Nama Barang</th>
                            <th>Unit Kerja</th>
                            <th>Alasan Rusak</th>
                            <th>Kondisi Barang</th>
                            <th>Tanggal Pengajuan</th>
                            <th class="text-center" style="width: 220px;">Aksi</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse ($maintenances as $maint)
                            <tr>
                                <td class="text-center">{{ $loop->iteration + ($maintenances->currentPage() - 1) * $maintenances->perPage() }}</td>
                                <td><span class="badge bg-primary">{{ $maint->barang->kode_barang ?? '-' }}</span></td>
                                <td class="fw-semibold">{{ $maint->barang->nama_barang ?? '-' }}</td>
                                <td>
                                    {{ $maint->barang->unitKerja->unit_kerja ?? '-' }}
                                    @if($maint->barang && $maint->barang->unitKerjaTurunan)
                                        <br><span class="badge bg-light text-dark border"><i class="ti ti-corner-down-right"></i> {{ $maint->barang->unitKerjaTurunan->nama_turunan }}</span>
                                    @endif
                                </td>
                                <td>{{ $maint->alasan_rusak }}</td>
                                <td>
                                    <span class="badge bg-warning text-dark">{{ $maint->kondisiBarang->kondisi_barang ?? 'Maintenance' }}</span>
                                </td>
                                <td>{{ \Carbon\Carbon::parse($maint->created_at)->timezone('Asia/Jakarta')->format('d M Y H:i') }}</td>
                                <td class="text-center">
                                    <div class="d-flex flex-wrap gap-1 justify-content-center">
                                        @can('maintenance.lanjut')
                                            <a href="{{ route('maintenance.lanjutan', $maint->id) }}" class="btn btn-warning btn-sm" title="Ajukan Maintenance Lanjutan">
                                                Lanjutan
                                            </a>
                                        @endcan
                                        @can('maintenance.diperbaiki')
                                            <a href="{{ route('maintenance.diperbaiki', $maint->id) }}" class="btn btn-info btn-sm" title="Tandai Berhasil Diperbaiki">
                                                Diperbaiki
                                            </a>
                                        @endcan
                                        @can('maintenance.rusak')
                                            <a href="{{ route('maintenance.rusak', $maint->id) }}" class="btn btn-danger btn-sm" title="Tandai Barang Rusak Total">
                                                Rusak
                                            </a>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">
                                    <i class="ti ti-info-circle fs-6 d-block mb-2"></i>
                                    Tidak ada data barang yang sedang dalam proses maintenance.
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-center mt-3">
                    {{ $maintenances->links('pagination::bootstrap-4') }}
                </div>
            </div>
            @include('dashboard.admin.layouts.footer')
        </div>
    </div>
@endsection
