@extends('dashboard.admin.layouts.main')

@section('content')
    @include('dashboard.admin.layouts.navbar')
    <div class="container-fluid">
        <div class="card">
            <div class="card-body">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
                    <h4 class="card-title fw-semibold mb-0">Data Maintenance Berhasil Diperbaiki</h4>
                    <form method="GET" action="{{ route('maintenance.diperbaiki.index') }}" class="d-flex gap-2">
                        <select name="bulan" class="form-select form-select-sm">
                            <option value="">-- Semua Bulan --</option>
                            @for ($i = 1; $i <= 12; $i++)
                                <option value="{{ $i }}" {{ request('bulan') == $i ? 'selected' : '' }}>
                                    {{ \Carbon\Carbon::create()->month($i)->translatedFormat('F') }}
                                </option>
                            @endfor
                        </select>
                        <select name="tahun" class="form-select form-select-sm">
                            <option value="">-- Semua Tahun --</option>
                            @for ($i = 2020; $i <= \Carbon\Carbon::now()->year; $i++)
                                <option value="{{ $i }}" {{ request('tahun') == $i ? 'selected' : '' }}>
                                    {{ $i }}
                                </option>
                            @endfor
                        </select>
                        <button type="submit" class="btn btn-primary btn-sm px-3">Filter</button>
                        @if(request('bulan') || request('tahun'))
                            <a href="{{ route('maintenance.diperbaiki.index') }}" class="btn btn-light btn-sm border">Reset</a>
                        @endif
                    </form>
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
                            <th>Biaya Maintenance</th>
                            <th>Catatan Perbaikan</th>
                            <th>Durasi Pengerjaan</th>
                            <th>Diperbaiki Oleh</th>
                            <th>Disetujui Oleh</th>
                            <th>Status</th>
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
                                <td>
                                    @php
                                        $created = \Carbon\Carbon::parse($maint->created_at)->timezone('Asia/Jakarta');
                                        $updated = \Carbon\Carbon::parse($maint->updated_at)->timezone('Asia/Jakarta');
                                        $diff = $created->diff($updated);
                                        $diffString = '';
                                        if ($diff->d > 0) {
                                            $diffString .= $diff->d . ' hari ';
                                        }
                                        if ($diff->h > 0) {
                                            $diffString .= $diff->h . ' jam ';
                                        }
                                        if ($diff->i > 0) {
                                            $diffString .= $diff->i . ' menit';
                                        }
                                        if ($diff->d == 0 && $diff->h == 0 && $diff->i == 0) {
                                            $diffString = 'kurang dari 1 menit';
                                        }
                                    @endphp
                                    <span class="badge bg-light text-dark border">{{ $diffString }}</span>
                                </td>
                                <td><span class="badge bg-info text-capitalize">{{ $maint->diperbaiki ?? '-' }}</span></td>
                                <td>{{ $maint->disetujui ?? '-' }}</td>
                                <td>
                                    <span class="badge bg-success">{{ $maint->kondisiBarang->kondisi_barang ?? 'Berhasil Diperbaiki' }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="text-center py-4 text-muted">
                                    <i class="ti ti-info-circle fs-6 d-block mb-2"></i>
                                    Tidak ada data barang yang berhasil diperbaiki.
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
