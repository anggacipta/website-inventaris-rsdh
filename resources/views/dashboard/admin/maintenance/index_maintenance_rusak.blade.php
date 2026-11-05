@extends('dashboard.admin.layouts.main')

@section('content')
    <!--  Header Start -->
    @include('dashboard.admin.layouts.navbar')
    <!--  Header End -->
    <div class="container-fluid">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="card-title fw-semibold mb-0">Data Barang Rusak</h4>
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
                            <th>Biaya Terakhir</th>
                            <th>Catatan</th>
                            <th>Kondisi Barang</th>
                            <th class="text-center" style="width: 170px;">Aksi</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse ($maintenances as $maint)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td><span class="badge bg-danger">{{ $maint->barang->kode_barang ?? '-' }}</span></td>
                                <td class="fw-semibold">{{ $maint->barang->nama_barang ?? '-' }}</td>
                                <td>
                                    {{ $maint->barang->unitKerja->unit_kerja ?? '-' }}
                                    @if($maint->barang && $maint->barang->unitKerjaTurunan)
                                        <br><span class="badge bg-light text-dark border"><i class="ti ti-corner-down-right"></i> {{ $maint->barang->unitKerjaTurunan->nama_turunan }}</span>
                                    @endif
                                </td>
                                <td>{{ $maint->alasan_rusak }}</td>
                                <td>{{ $maint->harga ? 'Rp' . number_format($maint->harga, 0, ',', '.') : '-' }}</td>
                                <td>{{ $maint->catatan ?? '-' }}</td>
                                <td>
                                    <span class="badge bg-danger">{{ $maint->kondisiBarang->kondisi_barang ?? 'Rusak' }}</span>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('penggantian.barang.edit', $maint->id) }}" class="btn btn-primary btn-sm">
                                        <i class="ti ti-arrows-exchange"></i> Penggantian
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-4 text-muted">
                                    <i class="ti ti-info-circle fs-6 d-block mb-2"></i>
                                    Tidak ada data barang yang berstatus rusak.
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @include('dashboard.admin.layouts.footer')
        </div>
    </div>
@endsection
