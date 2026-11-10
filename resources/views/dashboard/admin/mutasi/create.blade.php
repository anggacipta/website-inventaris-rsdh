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
                        <h4 class="card-title fw-semibold mb-1">Form Mutasi & Pemindahan Barang</h4>
                        <p class="text-muted small mb-0">Pindahkan lokasi operasional aset rumah sakit dan otomatis catat Berita Acara Serah Terima (BAST).</p>
                    </div>
                    <a href="{{ route('mutasi.index') }}" class="btn btn-outline-secondary btn-sm d-flex align-items-center gap-1">
                        <i class="ti ti-arrow-left"></i> Kembali ke Daftar Mutasi
                    </a>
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

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="ti ti-alert-circle me-2"></i> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form id="mutasiForm" action="{{ route('mutasi.store') }}" method="POST">
                    @csrf

                    <!-- 1. Informasi Barang & Lokasi Asal -->
                    <div class="card border mb-4 shadow-none">
                        <div class="card-header bg-light py-2">
                            <h6 class="mb-0 fw-semibold text-primary"><i class="ti ti-box me-1"></i> 1. Barang & Lokasi Asal</h6>
                        </div>
                        <div class="card-body">
                            @if($selectedBarang)
                                <input type="hidden" name="barang_id" value="{{ $selectedBarang->id }}">
                                <div class="alert alert-light border mb-0">
                                    <div class="row">
                                        <div class="col-md-6 mb-2">
                                            <strong>Nama Barang:</strong> {{ $selectedBarang->nama_barang }}
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <strong>Kode Barang:</strong> <span class="badge bg-primary">{{ $selectedBarang->kode_barang }}</span>
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <strong>Unit Kerja Saat Ini:</strong> {{ $selectedBarang->unitKerja->unit_kerja ?? '-' }}
                                            @if ($selectedBarang->unitKerjaTurunan)
                                                <span class="badge bg-light text-dark border ms-1"><i class="ti ti-corner-down-right"></i> {{ $selectedBarang->unitKerjaTurunan->nama_turunan }}</span>
                                            @endif
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <strong>No. Seri / Merk:</strong> {{ $selectedBarang->no_seri ?: '-' }} ({{ $selectedBarang->merkBarang->merk_barang ?? '-' }})
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div class="mb-3">
                                    <label for="barang_id" class="form-label fw-semibold">Pilih Barang yang Akan Dimutasi <span class="text-danger">*</span></label>
                                    <select name="barang_id" id="barang_id" class="form-select js-example-basic-single" required>
                                        <option value="">-- Cari Nama / Kode Barang --</option>
                                        @foreach($barangs as $b)
                                            <option value="{{ $b->id }}"
                                                    data-unit="{{ $b->unitKerja->unit_kerja ?? '-' }}"
                                                    data-turunan="{{ $b->unitKerjaTurunan->nama_turunan ?? '' }}"
                                                    data-kode="{{ $b->kode_barang }}"
                                                {{ old('barang_id') == $b->id ? 'selected' : '' }}>
                                                {{ $b->nama_barang }} ({{ $b->kode_barang }}) - Saat ini di: {{ $b->unitKerja->unit_kerja ?? '-' }}{{ $b->unitKerjaTurunan ? ' / ' . $b->unitKerjaTurunan->nama_turunan : '' }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div id="barang-preview" class="alert alert-light border mt-3" style="display: none;">
                                    <strong>Lokasi Terkini:</strong> <span id="preview-lokasi">-</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- 2. Lokasi Tujuan Baru -->
                    <div class="card border mb-4 shadow-none">
                        <div class="card-header bg-light py-2">
                            <h6 class="mb-0 fw-semibold text-primary"><i class="ti ti-map-pin me-1"></i> 2. Lokasi Tujuan Pemindahan</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="unit_kerja_tujuan_id" class="form-label fw-semibold">Unit Kerja Tujuan <span class="text-danger">*</span></label>
                                    <select class="form-select js-example-basic-single" name="unit_kerja_tujuan_id" id="unit_kerja_tujuan_id" required>
                                        <option value="">-- Pilih Unit Kerja Tujuan --</option>
                                        @foreach ($unitKerjas as $unitKerja)
                                            <option value="{{ $unitKerja->id }}" {{ old('unit_kerja_tujuan_id') == $unitKerja->id ? 'selected' : '' }}>
                                                {{ $unitKerja->unit_kerja }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="unit_kerja_turunan_tujuan_id" class="form-label fw-semibold">Unit Kerja Turunan / Kamar Tujuan <small class="text-muted">(Opsional)</small></label>
                                    <select class="form-select" name="unit_kerja_turunan_tujuan_id" id="unit_kerja_turunan_tujuan_id">
                                        <option value="">-- Pilih Unit Kerja Tujuan Terlebih Dahulu --</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 3. Rincian Serah Terima & Alasan Mutasi -->
                    <div class="card border mb-4 shadow-none">
                        <div class="card-header bg-light py-2">
                            <h6 class="mb-0 fw-semibold text-primary"><i class="ti ti-file-text me-1"></i> 3. Berita Acara & Rincian Serah Terima</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label for="tanggal_mutasi" class="form-label fw-semibold">Tanggal Pemindahan <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" name="tanggal_mutasi" id="tanggal_mutasi"
                                           value="{{ old('tanggal_mutasi', date('Y-m-d')) }}" required>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label for="nama_penyerah" class="form-label fw-semibold">Pihak Yang Menyerahkan <small class="text-muted">(Unit Asal / Petugas)</small></label>
                                    <input type="text" class="form-control" name="nama_penyerah" id="nama_penyerah"
                                           value="{{ old('nama_penyerah', auth()->user()->name) }}" placeholder="Nama petugas penyerah">
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label for="nama_penerima" class="form-label fw-semibold">Pihak Yang Menerima <small class="text-muted">(Kepala Ruangan/Staf Tujuan)</small></label>
                                    <input type="text" class="form-control" name="nama_penerima" id="nama_penerima"
                                           value="{{ old('nama_penerima') }}" placeholder="Contoh: Ns. Siti Aminah, S.Kep">
                                </div>

                                <div class="col-12 mb-3">
                                    <label for="alasan_mutasi" class="form-label fw-semibold">Alasan Pemindahan / Mutasi <span class="text-danger">*</span></label>
                                    <textarea class="form-control" name="alasan_mutasi" id="alasan_mutasi" rows="3"
                                              placeholder="Tuliskan alasan pemindahan, misal: Pemenuhan kebutuhan kamar VIP, rotasi bed IGD, dll." required>{{ old('alasan_mutasi') }}</textarea>
                                </div>

                                <div class="col-12 mb-2">
                                    <label for="keterangan" class="form-label fw-semibold">Catatan Tambahan / Kondisi Fisik <small class="text-muted">(Opsional)</small></label>
                                    <textarea class="form-control" name="keterangan" id="keterangan" rows="2"
                                              placeholder="Catatan kondisi saat serah terima, kelengkapan kabel, aksesoris...">{{ old('keterangan') }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-2 mt-4">
                        <button type="submit" class="btn btn-primary d-flex align-items-center gap-1" id="btnSubmit">
                            <i class="ti ti-check fs-4"></i> Simpan & Proses Mutasi
                        </button>
                        <a href="{{ route('mutasi.index') }}" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
            @include('dashboard.admin.layouts.footer')
        </div>
    </div>

    <script>
        $(document).ready(function() {
            // Chained dropdown Unit Kerja Tujuan -> Unit Kerja Turunan Tujuan
            $("select[name='unit_kerja_tujuan_id']").on('change', function() {
                var unitKerjaId = $(this).val();
                var $turunanSelect = $("select[name='unit_kerja_turunan_tujuan_id']");
                $turunanSelect.empty().append('<option value="">-- Memuat data kamar tujuan... --</option>');

                if (unitKerjaId) {
                    $.ajax({
                        url: "{{ url('/unit-kerja') }}/" + unitKerjaId + "/turunan",
                        type: "GET",
                        dataType: "json",
                        success: function(data) {
                            $turunanSelect.empty();
                            if (data && data.length > 0) {
                                $turunanSelect.append('<option value="">-- Pilih Kamar / Turunan (Opsional) --</option>');
                                $.each(data, function(key, val) {
                                    $turunanSelect.append('<option value="' + val.id + '">' + val.nama_turunan + '</option>');
                                });
                            } else {
                                $turunanSelect.append('<option value="">-- Tidak ada turunan/kamar di unit ini --</option>');
                            }
                        },
                        error: function() {
                            $turunanSelect.empty().append('<option value="">-- Gagal memuat data --</option>');
                        }
                    });
                } else {
                    $turunanSelect.empty().append('<option value="">-- Pilih Unit Kerja Tujuan Terlebih Dahulu --</option>');
                }
            });

            // Preview lokasi jika memilih dari dropdown barang
            $('#barang_id').on('change', function() {
                var selected = $(this).find('option:selected');
                var unit = selected.data('unit');
                var turunan = selected.data('turunan');
                if (unit) {
                    var lokasiStr = unit + (turunan ? ' (Kamar: ' + turunan + ')' : '');
                    $('#preview-lokasi').text(lokasiStr);
                    $('#barang-preview').slideDown();
                } else {
                    $('#barang-preview').slideUp();
                }
            });
        });
    </script>
@endsection

