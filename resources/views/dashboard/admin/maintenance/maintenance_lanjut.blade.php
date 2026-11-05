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
                <h5 class="card-title fw-semibold mb-4">Pengajuan Maintenance Lanjutan (Vendor)</h5>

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

                <div class="card">
                    <div class="card-body">
                        <form id="maintenanceForm" action="{{ route('maintenance.lanjutan.update', $maintenance->id) }}" method="post">
                            @csrf
                            @method('PUT')
                            <input type="hidden" id="barangId" name="barang_id" value="{{ $maintenance->barang_id }}">

                            <div class="mb-3">
                                <label for="keterangan" class="form-label fw-semibold">Catatan Maintenance Lanjutan <span class="text-danger">*</span></label>
                                <textarea class="form-control" name="catatan" id="keterangan" rows="5" placeholder="Tuliskan kendala teknis atau perbaikan yang dibutuhkan oleh pihak vendor..." required>{{ old('catatan', $maintenance->catatan) }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label for="formatted_harga" class="form-label fw-semibold">Estimasi Biaya Maintenance / Vendor <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="text" id="formatted_harga" class="form-control" placeholder="Masukkan nominal biaya"
                                           value="{{ old('harga', $maintenance->harga) ? number_format(old('harga', $maintenance->harga), 0, '', ',') : '' }}" required>
                                    <input type="hidden" name="harga" id="harga" value="{{ old('harga', $maintenance->harga) }}">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="kondisi_barang" class="form-label fw-semibold">Kondisi Status Selanjutnya</label>
                                <select name="kondisi_barang_id" class="form-select" id="kondisi_barang" readonly>
                                    <option value="{{ $kondisiBarang->id }}">{{ $kondisiBarang->kondisi_barang }}</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="vendor" class="form-label fw-semibold">Pilih Rekanan Vendor <span class="text-danger">*</span></label>
                                <select class="form-select js-example-basic-single" name="vendor_id" id="vendor" required>
                                    <option value="">-- Pilih Vendor --</option>
                                    @foreach ($vendors as $vendor)
                                        <option value="{{ $vendor->id }}" {{ old('vendor_id', $maintenance->vendor_id) == $vendor->id ? 'selected' : '' }}>
                                            {{ $vendor->nama_vendor }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="d-flex align-items-center gap-2 mt-4">
                                <button type="submit" class="btn btn-primary" id="btnSubmit">Kirim Pengajuan Vendor</button>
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

        $(document).ready(function() {
            function formatNumberWithCommas(number) {
                return number.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            }

            $('#formatted_harga').on('input', function() {
                var rawValue = $(this).val().replace(/[^0-9]/g, '');
                $('#harga').val(rawValue);
                $(this).val(rawValue ? formatNumberWithCommas(rawValue) : '');
            });
        });
    </script>
@endsection
