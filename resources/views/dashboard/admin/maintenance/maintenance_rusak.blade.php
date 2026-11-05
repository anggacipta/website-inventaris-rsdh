@extends('dashboard.admin.layouts.main')

@section('content')
    <style>
        .spinner {
            border: 4px solid rgba(0, 0, 0, 0.1);
            width: 24px;
            height: 24px;
            border-left-color: #7983ff;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            display: none;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }
    </style>

    <!--  Header Start -->
    @include('dashboard.admin.layouts.navbar')
    <!--  Header End -->
    <div class="container-fluid">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <h5 class="card-title fw-semibold mb-0 text-danger">Konfirmasi Barang Dinyatakan Rusak</h5>
                    <a href="{{ route('maintenance.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="ti ti-arrow-left"></i> Kembali
                    </a>
                </div>

                <div class="alert alert-warning mb-4">
                    <i class="ti ti-alert-triangle me-1"></i>
                    Tindakan ini akan menandai barang sebagai <strong>Rusak</strong> (tidak dapat diperbaiki). Barang nantinya dapat diproses untuk penggantian atau penghapusan aset.
                </div>

                <!-- Info Barang -->
                <div class="alert alert-light border mb-4">
                    <div class="row">
                        <div class="col-md-6 mb-2">
                            <strong>Nama Barang:</strong> {{ $maintenance->barang->nama_barang ?? '-' }}
                        </div>
                        <div class="col-md-6 mb-2">
                            <strong>Kode Barang:</strong> <span class="badge bg-primary">{{ $maintenance->barang->kode_barang ?? '-' }}</span>
                        </div>
                        <div class="col-md-6 mb-2">
                            <strong>Unit Kerja:</strong> {{ $maintenance->barang->unitKerja->unit_kerja ?? '-' }}
                            @if ($maintenance->barang && $maintenance->barang->unitKerjaTurunan)
                                <span class="badge bg-light text-dark border ms-1"><i class="ti ti-corner-down-right"></i> {{ $maintenance->barang->unitKerjaTurunan->nama_turunan }}</span>
                            @endif
                        </div>
                        <div class="col-md-6 mb-2">
                            <strong>Alasan Kerusakan Awal:</strong> {{ $maintenance->alasan_rusak ?? '-' }}
                        </div>
                    </div>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="card shadow-none border">
                    <div class="card-body">
                        <form id="maintenanceForm" action="{{ route('maintenance.rusak.update', $maintenance->id) }}" method="post">
                            @csrf
                            @method('PUT')
                            <input type="hidden" id="barangId" name="barang_id" value="{{ $maintenance->barang_id }}">

                            <div class="mb-3">
                                <label for="keterangan" class="form-label fw-semibold">Alasan / Catatan Barang Tidak Dapat Diperbaiki <span class="text-danger">*</span></label>
                                <textarea class="form-control" name="catatan" id="keterangan" rows="5" placeholder="Jelaskan mengapa barang ini dinyatakan rusak total / tidak dapat diperbaiki lagi..." required>{{ old('catatan', $maintenance->catatan) }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label for="kondisi_barang" class="form-label fw-semibold">Kondisi Status Baru</label>
                                <select name="kondisi_barang_id" class="form-select" id="kondisi_barang" readonly>
                                    <option value="{{ $kondisiBarang->id }}">{{ $kondisiBarang->kondisi_barang }}</option>
                                </select>
                                <small class="text-muted">Kondisi barang otomatis dialihkan menjadi Rusak.</small>
                            </div>

                            <div class="d-flex align-items-center gap-2 mt-4">
                                <button type="submit" class="btn btn-danger" id="btnSubmit">
                                    <i class="ti ti-x"></i> Nyatakan Sebagai Rusak
                                </button>
                                <a href="{{ route('maintenance.index') }}" class="btn btn-secondary">Batal</a>
                                <div class="spinner ms-2" id="spinner"></div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            @include('dashboard.admin.layouts.footer')
        </div>
    </div>

    <script>
        document.getElementById('maintenanceForm').addEventListener('submit', function() {
            document.getElementById('spinner').style.display = 'inline-block';
            document.getElementById('btnSubmit').disabled = true;
        });
    </script>
@endsection
