@extends('dashboard.admin.layouts.main')

@section('content')
    <!--  Header Start -->
    @include('dashboard.admin.layouts.navbar')
    <!--  Header End -->

    <div class="container-fluid">
        <div class="card">
            <div class="card-body">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                    <div>
                        <h4 class="card-title fw-semibold mb-1">Riwayat Jejak Pergerakan Aset (Audit Trail)</h4>
                        <p class="text-muted small mb-0">Linimasa histori penempatan dan pemindahan barang inventaris sejak terdaftar.</p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('mutasi.create', $barang->id) }}" class="btn btn-primary btn-sm d-flex align-items-center gap-1">
                            <i class="ti ti-arrows-left-right"></i> Mutasikan Barang Ini
                        </a>
                        <a href="{{ route('barang.index') }}" class="btn btn-outline-secondary btn-sm d-flex align-items-center gap-1">
                            <i class="ti ti-arrow-left"></i> Kembali ke Inventaris
                        </a>
                    </div>
                </div>

                <!-- Info Aset Banner -->
                <div class="alert alert-light border mb-4">
                    <div class="row align-items-center">
                        <div class="col-md-2 text-center mb-3 mb-md-0">
                            @if($barang->photo && $barang->photo !== 'no_image.png')
                                <img src="{{ asset('images/' . $barang->photo) }}" class="rounded border shadow-sm object-fit-cover" width="80" height="80" alt="{{ $barang->nama_barang }}">
                            @else
                                <img src="{{ asset('images/no_image/no_image.png') }}" class="rounded border object-fit-cover" width="80" height="80" alt="No image">
                            @endif
                        </div>
                        <div class="col-md-10">
                            <div class="row">
                                <div class="col-md-6 mb-2">
                                    <strong>Nama Barang:</strong> <span class="fs-4 fw-semibold text-dark">{{ $barang->nama_barang }}</span>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <strong>Kode Barang:</strong> <span class="badge bg-primary fs-3">{{ $barang->kode_barang }}</span>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <strong>Lokasi Aktif Saat Ini:</strong>
                                    <span class="fw-semibold text-success">{{ $barang->unitKerja->unit_kerja ?? '-' }}</span>
                                    @if ($barang->unitKerjaTurunan)
                                        <span class="badge bg-light text-dark border ms-1"><i class="ti ti-corner-down-right"></i> {{ $barang->unitKerjaTurunan->nama_turunan }}</span>
                                    @endif
                                </div>
                                <div class="col-md-6 mb-2">
                                    <strong>Merk / Jenis:</strong> {{ $barang->merkBarang->merk_barang ?? '-' }} ({{ $barang->jenisBarang->jenis_barang ?? '-' }})
                                </div>
                                <div class="col-md-6 mb-0">
                                    <strong>Nomor Seri:</strong> {{ $barang->no_seri ?: '-' }}
                                </div>
                                <div class="col-md-6 mb-0">
                                    <strong>Total Perpindahan:</strong> <span class="badge bg-info text-white">{{ $barang->mutasi->count() }} Kali Dimutasi</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Timeline Perjalanan Aset -->
                <h5 class="fw-semibold mb-3"><i class="ti ti-timeline me-1"></i> Linimasa Pemindahan</h5>

                <div class="position-relative ps-4 ms-2">
                    <!-- Garis Vertikal Linimasa -->
                    <div style="position: absolute; top: 10px; bottom: 10px; left: 14px; width: 3px; background-color: #e9ecef;"></div>

                    @forelse($barang->mutasi as $mutasi)
                        <div class="position-relative mb-4 pb-2">
                            <!-- Bullet Icon -->
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center shadow-sm"
                                 style="position: absolute; left: -26px; top: 0; width: 28px; height: 28px;">
                                <i class="ti ti-arrows-left-right fs-4"></i>
                            </div>

                            <!-- Card Content -->
                            <div class="card border mb-0 shadow-none">
                                <div class="card-body p-3">
                                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle font-monospace">
                                                {{ $mutasi->nomor_mutasi }}
                                            </span>
                                            <span class="text-muted small">
                                                <i class="ti ti-calendar me-1"></i> {{ $mutasi->tanggal_mutasi ? $mutasi->tanggal_mutasi->translatedFormat('d F Y') : '-' }}
                                            </span>
                                        </div>
                                        <a href="{{ route('mutasi.bast', $mutasi->id) }}" target="_blank" class="btn btn-outline-danger btn-sm p-1 px-2">
                                            <i class="ti ti-file-text me-1"></i> Cetak BAST
                                        </a>
                                    </div>

                                    <div class="row align-items-center g-2 my-2 bg-light p-2 rounded">
                                        <div class="col-md-5">
                                            <div class="small text-muted">Lokasi Asal:</div>
                                            <div class="fw-semibold text-danger">{{ $mutasi->unitKerjaAsal->unit_kerja ?? '-' }}</div>
                                            @if($mutasi->unitKerjaTurunanAsal)
                                                <span class="badge bg-white text-dark border"><i class="ti ti-corner-down-right"></i> {{ $mutasi->unitKerjaTurunanAsal->nama_turunan }}</span>
                                            @endif
                                        </div>
                                        <div class="col-md-2 text-center text-primary fs-4">
                                            <i class="ti ti-arrow-right"></i>
                                        </div>
                                        <div class="col-md-5">
                                            <div class="small text-muted">Lokasi Baru (Tujuan):</div>
                                            <div class="fw-semibold text-success">{{ $mutasi->unitKerjaTujuan->unit_kerja ?? '-' }}</div>
                                            @if($mutasi->unitKerjaTurunanTujuan)
                                                <span class="badge bg-success-subtle text-success border border-success-subtle"><i class="ti ti-corner-down-right"></i> {{ $mutasi->unitKerjaTurunanTujuan->nama_turunan }}</span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="mt-2 small">
                                        <strong>Alasan:</strong> {{ $mutasi->alasan_mutasi }}
                                    </div>

                                    @if($mutasi->keterangan)
                                        <div class="mt-1 small text-muted">
                                            <strong>Catatan:</strong> {{ $mutasi->keterangan }}
                                        </div>
                                    @endif

                                    <div class="mt-2 pt-2 border-top d-flex justify-content-between text-muted small">
                                        <span><strong>Penyerah:</strong> {{ $mutasi->nama_penyerah ?: ($mutasi->user->name ?? '-') }}</span>
                                        <span><strong>Penerima:</strong> {{ $mutasi->nama_penerima ?: '-' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="alert alert-light border">
                            <i class="ti ti-info-circle me-1"></i>
                            Barang ini belum pernah mengalami pemindahan/mutasi antar ruangan sejak didaftarkan.
                        </div>
                    @endforelse

                    <!-- Titik Awal Pengadaan -->
                    <div class="position-relative mb-2">
                        <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center shadow-sm"
                             style="position: absolute; left: -26px; top: 0; width: 28px; height: 28px;">
                            <i class="ti ti-box fs-4"></i>
                        </div>
                        <div class="card border bg-light-subtle shadow-none mb-0">
                            <div class="card-body p-3">
                                <div class="fw-semibold text-dark"><i class="ti ti-check me-1"></i> Registrasi Awal Inventaris</div>
                                <div class="small text-muted mt-1">
                                    Barang pertama kali didaftarkan pada tanggal: <strong>{{ $barang->tahun_pengadaan ? \Carbon\Carbon::parse($barang->tahun_pengadaan)->translatedFormat('d F Y') : '-' }}</strong>
                                    melalui sumber pengadaan: <strong>{{ $barang->sumberPengadaan->sumber_pengadaan ?? '-' }}</strong>.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            @include('dashboard.admin.layouts.footer')
        </div>
    </div>
@endsection

