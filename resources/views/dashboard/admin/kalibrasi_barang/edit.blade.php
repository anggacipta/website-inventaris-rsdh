@extends('dashboard.admin.layouts.main')

@section('content')
    <!--  Header Start -->
    @include('dashboard.admin.layouts.navbar')
    <!--  Header End -->

    <div class="container-fluid">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <div>
                        <h4 class="card-title fw-semibold mb-1">Perbarui Data & Sertifikat Kalibrasi</h4>
                        <p class="text-muted small mb-0">Catat hasil kalibrasi berkala dan perbarui masa berlaku alat kesehatan.</p>
                    </div>
                    <a href="{{ route('kalibrasi.barang.index') }}" class="btn btn-outline-secondary btn-sm d-flex align-items-center gap-1">
                        <i class="ti ti-arrow-left"></i> Kembali
                    </a>
                </div>

                <!-- Info Barang Banner -->
                <div class="alert alert-light border mb-4">
                    <div class="row">
                        <div class="col-md-6 mb-2">
                            <strong>Nama Barang:</strong> {{ $barang->nama_barang }}
                        </div>
                        <div class="col-md-6 mb-2">
                            <strong>Kode Barang:</strong> <span class="badge bg-primary">{{ $barang->kode_barang }}</span>
                        </div>
                        <div class="col-md-6 mb-2">
                            <strong>Unit Kerja:</strong> {{ $barang->unitKerja->unit_kerja ?? '-' }}
                            @if ($barang->unitKerjaTurunan)
                                <span class="badge bg-light text-dark border ms-1"><i class="ti ti-corner-down-right"></i> {{ $barang->unitKerjaTurunan->nama_turunan }}</span>
                            @endif
                        </div>
                        <div class="col-md-6 mb-2">
                            <strong>No. Seri:</strong> {{ $barang->no_seri ?: '-' }}
                        </div>
                        <div class="col-md-6 mb-0">
                            <strong>Sertifikat Sebelumnya:</strong> <span class="badge bg-secondary font-monospace">{{ $barang->no_sertifikat ?: 'Belum ada' }}</span>
                        </div>
                        <div class="col-md-6 mb-0">
                            <strong>Tanggal Kalibrasi Sebelumnya:</strong> {{ $barang->tanggal_kalibrasi ? \Carbon\Carbon::parse($barang->tanggal_kalibrasi)->translatedFormat('d F Y') : 'Belum pernah' }}
                        </div>
                    </div>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Terdapat kesalahan:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="card border shadow-none">
                    <div class="card-body">
                        <form action="{{ route('kalibrasi.barang.update', $barang->id) }}" method="post">
                            @csrf
                            @method('PUT')

                            <input type="hidden" name="nama_barang" value="{{ $barang->nama_barang }}">
                            <input type="hidden" name="kode_barang" value="{{ $barang->kode_barang }}">
                            <input type="hidden" name="unit_kerja" value="{{ $barang->unitKerja->unit_kerja ?? '-' }}">

                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label for="no_sertifikat" class="form-label fw-semibold">Nomor Sertifikat Kalibrasi Baru <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="no_sertifikat" id="no_sertifikat"
                                           placeholder="Contoh: 1234/KAL/2026" required value="{{ old('no_sertifikat', $barang->no_sertifikat) }}">
                                    <small class="text-muted">Nomor sertifikat resmi dari Balai / Vendor.</small>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label for="tanggal_kalibrasi" class="form-label fw-semibold">Tanggal Pelaksanaan Kalibrasi <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" name="tanggal_kalibrasi" id="tanggal_kalibrasi"
                                           required value="{{ old('tanggal_kalibrasi', $barang->tanggal_kalibrasi?->format('Y-m-d')) }}">
                                    <small class="text-muted">Tanggal uji / kalibrasi dilakukan.</small>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label for="tgl_expired_kalibrasi" class="form-label fw-semibold">Tanggal Jatuh Tempo / Kedaluwarsa</label>
                                    <input type="date" class="form-control" name="tgl_expired_kalibrasi" id="tgl_expired_kalibrasi"
                                           value="{{ old('tgl_expired_kalibrasi', $barang->tgl_expired_kalibrasi?->format('Y-m-d') ?? ($barang->tanggal_kalibrasi ? \Carbon\Carbon::parse($barang->tanggal_kalibrasi)->addYear()->format('Y-m-d') : '')) }}">
                                    <small class="text-muted">Masa berlaku sertifikat (otomatis +1 tahun).</small>
                                </div>
                            </div>

                            <div class="d-flex align-items-center gap-2 mt-4">
                                <button type="submit" class="btn btn-success d-flex align-items-center gap-1">
                                    <i class="ti ti-check fs-4"></i> Simpan Data Kalibrasi
                                </button>
                                <a href="{{ route('kalibrasi.barang.index') }}" class="btn btn-secondary">Batal</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            @include('dashboard.admin.layouts.footer')
        </div>
    </div>
    <script>
        document.getElementById('tanggal_kalibrasi')?.addEventListener('change', function() {
            const val = this.value;
            if (val) {
                const date = new Date(val);
                date.setFullYear(date.getFullYear() + 1);
                const expiredInput = document.getElementById('tgl_expired_kalibrasi');
                if (expiredInput && !expiredInput.value) {
                    expiredInput.value = date.toISOString().split('T')[0];
                }
            }
        });
    </script>
@endsection
