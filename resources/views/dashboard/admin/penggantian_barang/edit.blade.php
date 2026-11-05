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
                <h5 class="card-title fw-semibold mb-4">Penggantian Barang Rusak</h5>

                <!-- Informasi Barang yang Rusak -->
                <div class="alert alert-light border mb-4">
                    <h6 class="fw-bold mb-3 text-danger"><i class="ti ti-alert-triangle"></i> Data Barang yang Rusak:</h6>
                    <div class="row">
                        <div class="col-md-6 mb-2">
                            <strong>Nama Barang:</strong> {{ $maintenance->barang->nama_barang ?? '-' }}
                        </div>
                        <div class="col-md-6 mb-2">
                            <strong>Kode Barang:</strong> <span class="badge bg-danger">{{ $maintenance->barang->kode_barang ?? '-' }}</span>
                        </div>
                        <div class="col-md-6 mb-2">
                            <strong>Unit Kerja:</strong> {{ $maintenance->barang->unitKerja->unit_kerja ?? '-' }}
                            @if ($maintenance->barang && $maintenance->barang->unitKerjaTurunan)
                                <span class="badge bg-light text-dark border ms-1"><i class="ti ti-corner-down-right"></i> {{ $maintenance->barang->unitKerjaTurunan->nama_turunan }}</span>
                            @endif
                        </div>
                        <div class="col-md-6 mb-2">
                            <strong>Alasan Kerusakan:</strong> {{ $maintenance->alasan_rusak ?? '-' }}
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

                <div class="card">
                    <div class="card-body">
                        <form id="maintenanceForm" action="{{ route('penggantian.barang.update', $maintenance->id) }}" method="post">
                            @csrf
                            @method('PUT')
                            <input type="hidden" id="barangId" name="barang_id" value="{{ $maintenance->barang_id }}">

                            <div class="mb-3">
                                <label for="penggantian_barang_id" class="form-label fw-semibold">Pilih Barang Pengganti (Hanya Barang Kondisi Baik/Layak Pakai): <span class="text-danger">*</span></label>
                                <select name="penggantian_barang_id" class="form-select js-example-basic-single" id="penggantian_barang_id" required>
                                    <option value="">-- Pilih Barang Pengganti --</option>
                                    @foreach ($barangs as $barang)
                                        <option value="{{ $barang->id }}" {{ old('penggantian_barang_id', $maintenance->penggantian_barang_id) == $barang->id ? 'selected' : '' }}>
                                            {{ $barang->nama_barang }} ({{ $barang->kode_barang }}) - Unit: {{ $barang->unitKerja->unit_kerja ?? '-' }} [{{ $barang->kondisiBarang->kondisi_barang ?? 'Normal' }}]
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-muted">Barang dengan status Rusak, Sedang Maintenance, atau Sudah Digantikan tidak dimunculkan pada daftar ini.</small>
                            </div>

                            <div class="mb-3">
                                <label for="kondisi_barang" class="form-label fw-semibold">Status Kondisi Barang yang Diganti</label>
                                <select name="kondisi_barang_id" class="form-select" id="kondisi_barang" readonly>
                                    <option value="{{ $kondisiBarang->id }}">{{ $kondisiBarang->kondisi_barang }}</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="keterangan" class="form-label fw-semibold">Alasan Diganti? <span class="text-danger">*</span></label>
                                <textarea class="form-control" name="alasan_diganti" id="keterangan" rows="5" placeholder="Tuliskan alasan penggantian barang ini..." required>{{ old('alasan_diganti', $maintenance->alasan_diganti) }}</textarea>
                            </div>

                            <div class="d-flex align-items-center gap-2">
                                <button type="submit" class="btn btn-primary" id="btnSubmit">Simpan Penggantian</button>
                                <a href="{{ route('penggantian.barang.index') }}" class="btn btn-secondary">Batal</a>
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
