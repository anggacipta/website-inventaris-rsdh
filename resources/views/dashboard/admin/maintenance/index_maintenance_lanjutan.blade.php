@extends('dashboard.admin.layouts.main')

@section('content')
    <!--  Header Start -->
    @include('dashboard.admin.layouts.navbar')
    <!--  Header End -->
    <div class="container-fluid">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="card-title fw-semibold mb-0">Data Maintenance Lanjutan</h4>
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
                            <th>Biaya Perbaikan</th>
                            <th>Catatan</th>
                            <th>Tanggal Pengajuan Vendor</th>
                            <th class="text-center">Staff Ahli</th>
                            <th class="text-center">Direktur</th>
                            <th class="text-center" style="width: 180px;">Aksi</th>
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
                                <td>{{ 'Rp' . number_format($maint->harga, 0, ',', '.') }}</td>
                                <td>{{ $maint->catatan ?? '-' }}</td>
                                <td>{{ \Carbon\Carbon::parse($maint->updated_at)->timezone('Asia/Jakarta')->format('d M Y H:i') }}</td>
                                <td class="text-center">
                                    @if ($maint->persetujuan_staff_ahli === null || $maint->persetujuan_staff_ahli === '')
                                        <span class="badge bg-warning text-dark">Menunggu</span>
                                    @elseif($maint->persetujuan_staff_ahli == 0)
                                        <span class="badge bg-danger">Ditolak</span>
                                    @else
                                        <span class="badge bg-success">Disetujui</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if ($maint->persetujuan_direktur === null || $maint->persetujuan_direktur === '' || $maint->persetujuan_staff_ahli === null || $maint->persetujuan_staff_ahli === '')
                                        <span class="badge bg-warning text-dark">Menunggu</span>
                                    @elseif($maint->persetujuan_staff_ahli == 0 || $maint->persetujuan_direktur == 0)
                                        <span class="badge bg-danger">Ditolak</span>
                                    @else
                                        <span class="badge bg-success">Disetujui</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="d-flex flex-wrap gap-1 justify-content-center">
                                        @if($maint->persetujuan_staff_ahli === null || $maint->persetujuan_staff_ahli === '')
                                            @can('staff.ahli.persetujuan')
                                                <a href="{{ route('setuju.staff', $maint->id) }}" class="btn btn-success btn-sm">Setujui</a>
                                                <a href="{{ route('tidak.setuju.staff', $maint->id) }}" class="btn btn-danger btn-sm">Tolak</a>
                                            @endcan
                                        @elseif(($maint->persetujuan_direktur === null || $maint->persetujuan_direktur === '') && $maint->persetujuan_staff_ahli == 1)
                                            @can('direktur.persetujuan')
                                                <a href="{{ route('setuju.direktur', $maint->id) }}" class="btn btn-success btn-sm">Setujui</a>
                                                <a href="{{ route('tidak.setuju.direktur', $maint->id) }}" class="btn btn-danger btn-sm">Tolak</a>
                                            @endcan
                                        @elseif($maint->persetujuan_direktur == 1 && $maint->persetujuan_staff_ahli == 1)
                                            @can('maintenance.diperbaiki')
                                                <a href="{{ route('maintenance.diperbaiki.lanjutan', $maint->id) }}" class="btn btn-info btn-sm">Diperbaiki</a>
                                            @endcan
                                            @can('maintenance.rusak')
                                                <a href="{{ route('maintenance.rusak.lanjutan', $maint->id) }}" class="btn btn-danger btn-sm">Rusak</a>
                                            @endcan
                                        @else
                                            <span class="text-muted small">Selesai/Ditolak</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="text-center py-4 text-muted">
                                    <i class="ti ti-info-circle fs-6 d-block mb-2"></i>
                                    Tidak ada data maintenance lanjutan.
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
