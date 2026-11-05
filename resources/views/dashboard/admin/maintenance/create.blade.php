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
                <h5 class="card-title fw-semibold mb-4">Pengajuan Maintenance Barang</h5>

                <!-- Info Barang yang akan dimaintenance -->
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
                            <strong>Merk / Jenis:</strong> {{ $barang->merkBarang->merk_barang ?? '-' }} / {{ $barang->jenisBarang->jenis_barang ?? '-' }}
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('maintenance.store') }}" method="post" id="maintenanceForm">
                            @csrf
                            <input type="hidden" id="barangId" name="barang_id" value="{{ $barang->id }}">

                            <div class="mb-3">
                                <label for="keterangan" class="form-label">Kenapa bisa rusak? <span class="text-danger">*</span></label>
                                <textarea class="form-control" name="alasan_rusak" id="keterangan" required rows="6" placeholder="Jelaskan kendala atau kerusakan yang terjadi...">{{ old('alasan_rusak') }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label for="kondisi_barang" class="form-label">Status Kondisi Selanjutnya</label>
                                <select name="kondisi_barang_id" class="form-select" id="kondisi_barang" readonly>
                                    <option value="{{ $kondisiBarang->id }}">{{ $kondisiBarang->kondisi_barang }}</option>
                                </select>
                            </div>

                            <div class="d-flex align-items-center gap-2">
                                <button type="submit" class="btn btn-primary" id="btnSubmit">Kirim Pengajuan</button>
                                <a href="{{ route('barang.index') }}" class="btn btn-secondary">Batal</a>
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
