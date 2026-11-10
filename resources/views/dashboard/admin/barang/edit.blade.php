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
                        <h4 class="card-title fw-semibold mb-1">Edit Data Barang</h4>
                        <p class="text-muted small mb-0">Perbarui informasi inventaris barang: <span class="fw-semibold text-primary">{{ $barang->nama_barang }}</span> ({{ $barang->kode_barang }})</p>
                    </div>
                    <a href="{{ route('barang.index') }}" class="btn btn-outline-secondary btn-sm d-flex align-items-center gap-1">
                        <i class="ti ti-arrow-left"></i> Kembali
                    </a>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Terdapat kesalahan pengisian data:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form id="barangForm" action="{{ route('barang.update', $barang->id) }}" method="post" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- Bagian 1: Identitas & Klasifikasi Barang -->
                    <div class="card border mb-4 shadow-none">
                        <div class="card-header bg-light py-2">
                            <h6 class="mb-0 fw-semibold text-primary"><i class="ti ti-box me-1"></i> 1. Identitas & Klasifikasi Barang</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="nama_barang" class="form-label fw-semibold">Nama Barang <span class="text-danger">*</span></label>
                                    <input type="text" name="nama_barang" class="form-control" id="nama_barang"
                                           value="{{ old('nama_barang', $barang->nama_barang) }}" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="kode_barang" class="form-label fw-semibold">Kode Barang (Sistem)</label>
                                    <input type="text" name="kode_barang" class="form-control bg-light" id="kode_barang"
                                           value="{{ old('kode_barang', $barang->kode_barang) }}" readonly>
                                    <small class="text-muted">Kode barang diperbarui otomatis jika unit kerja, jenis, atau tahun diganti.</small>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="jenis_barang" class="form-label fw-semibold">Jenis Barang <span class="text-danger">*</span></label>
                                    <select class="form-select js-example-basic-single" name="jenis_barang_id" id="jenis_barang" required>
                                        <option value="">-- Pilih Jenis Barang --</option>
                                        @foreach ($jenis_barangs as $jenisBarang)
                                            <option value="{{ $jenisBarang->id }}" {{ old('jenis_barang_id', $barang->jenis_barang_id) == $jenisBarang->id ? 'selected' : '' }}>
                                                {{ $jenisBarang->jenis_barang }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="merk_barang" class="form-label fw-semibold">Merk Barang <span class="text-danger">*</span></label>
                                    <select class="form-select js-example-basic-single" name="merk_barang_id" id="merk_barang" required>
                                        <option value="">-- Pilih Merk Barang --</option>
                                        @foreach ($merk_barangs as $merkBarang)
                                            <option value="{{ $merkBarang->id }}" {{ old('merk_barang_id', $barang->merk_barang_id) == $merkBarang->id ? 'selected' : '' }}>
                                                {{ $merkBarang->merk_barang }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label for="no_seri" class="form-label fw-semibold">Nomor Seri <small class="text-muted">(Opsional)</small></label>
                                    <input type="text" name="no_seri" class="form-control" id="no_seri"
                                           value="{{ old('no_seri', $barang->no_seri) }}">
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label for="no_akl_akd" class="form-label fw-semibold">No AKL / AKD <small class="text-muted">(Opsional)</small></label>
                                    <input type="text" name="no_akl_akd" class="form-control" id="no_akl_akd"
                                           value="{{ old('no_akl_akd', $barang->no_akl_akd) }}">
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label for="photo" class="form-label fw-semibold">Foto Barang <small class="text-muted">(Opsional)</small></label>
                                    @if ($barang->photo && $barang->photo !== 'no_image.png')
                                        <div class="mb-2 d-flex align-items-center gap-2">
                                            <img src="{{ asset('images/' . $barang->photo) }}" alt="Foto Barang" class="rounded border object-fit-cover shadow-sm" style="width: 50px; height: 50px;">
                                            <small class="text-muted">Foto saat ini</small>
                                        </div>
                                    @endif
                                    <input type="file" name="photo" class="form-control" id="photo" accept="image/*">
                                    <small class="text-muted">Pilih file baru jika ingin mengubah foto.</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Bagian 2: Lokasi & Penempatan -->
                    <div class="card border mb-4 shadow-none">
                        <div class="card-header bg-light py-2">
                            <h6 class="mb-0 fw-semibold text-primary"><i class="ti ti-map-pin me-1"></i> 2. Lokasi Penempatan Unit Kerja</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="unit_kerja" class="form-label fw-semibold">Unit Kerja Utama <span class="text-danger">*</span></label>
                                    <select class="form-select js-example-basic-single" name="unit_kerja_id" id="unit_kerja" required>
                                        <option value="">-- Pilih Unit Kerja --</option>
                                        @foreach ($unit_kerjas as $unitKerja)
                                            <option value="{{ $unitKerja->id }}" {{ old('unit_kerja_id', $barang->unit_kerja_id) == $unitKerja->id ? 'selected' : '' }}>
                                                {{ $unitKerja->unit_kerja }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="unit_kerja_turunan" class="form-label fw-semibold">Unit Kerja Turunan / Kamar <small class="text-muted">(Opsional)</small></label>
                                    <select class="form-select" name="unit_kerja_turunan_id" id="unit_kerja_turunan">
                                        <option value="">-- Pilih Unit Kerja Turunan / Kamar (Opsional) --</option>
                                        @foreach ($unit_kerja_turunans as $turunan)
                                            <option value="{{ $turunan->id }}" {{ old('unit_kerja_turunan_id', $barang->unit_kerja_turunan_id) == $turunan->id ? 'selected' : '' }}>
                                                {{ $turunan->nama_turunan }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Bagian 3: Pengadaan & Finansial -->
                    <div class="card border mb-4 shadow-none">
                        <div class="card-header bg-light py-2">
                            <h6 class="mb-0 fw-semibold text-primary"><i class="ti ti-receipt me-1"></i> 3. Data Pengadaan, Biaya & Kondisi</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="sumber_pengadaan" class="form-label fw-semibold">Sumber Pengadaan <span class="text-danger">*</span></label>
                                    <select class="form-select js-example-basic-single" name="sumber_pengadaan_id" id="sumber_pengadaan" required>
                                        <option value="">-- Pilih Sumber Pengadaan --</option>
                                        @foreach ($sumber_pengadaans as $sumberPengadaan)
                                            <option value="{{ $sumberPengadaan->id }}" {{ old('sumber_pengadaan_id', $barang->sumber_pengadaan_id) == $sumberPengadaan->id ? 'selected' : '' }}>
                                                {{ $sumberPengadaan->sumber_pengadaan }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="distributor" class="form-label fw-semibold">Distributor <small class="text-muted">(Opsional)</small></label>
                                    <select class="form-select js-example-basic-single" name="distributor_id" id="distributor">
                                        <option value="">-- Pilih Distributor Rekanan --</option>
                                        @foreach ($distributors as $dist)
                                            <option value="{{ $dist->id }}" {{ old('distributor_id', $barang->distributor_id) == $dist->id ? 'selected' : '' }}>
                                                {{ $dist->nama_distributor }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label for="tahun_pengadaan" class="form-label fw-semibold">Tanggal Pengadaan <span class="text-danger">*</span></label>
                                    <input type="text" name="tahun_pengadaan" class="form-control" id="tahun_pengadaan"
                                           value="{{ old('tahun_pengadaan', $barang->tahun_pengadaan ? date('m/d/Y', strtotime($barang->tahun_pengadaan)) : '') }}"
                                           placeholder="MM/DD/YYYY" required>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label for="tahun" class="form-label fw-semibold">Tahun Pengadaan <span class="text-danger">*</span></label>
                                    <select name="tahun" class="form-select" id="tahun" required>
                                        @php
                                            $selectedTahun = old('tahun', $barang->tahun ?? ($barang->tahun_pengadaan ? date('Y', strtotime($barang->tahun_pengadaan)) : date('Y')));
                                        @endphp
                                        @for ($year = date('Y'); $year >= 2000; $year--)
                                            <option value="{{ $year }}" {{ $selectedTahun == $year ? 'selected' : '' }}>{{ $year }}</option>
                                        @endfor
                                    </select>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label for="formatted_harga" class="form-label fw-semibold">Harga Barang <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text">Rp</span>
                                        <input type="text" id="formatted_harga" class="form-control"
                                               value="{{ old('harga', $barang->harga) ? number_format(old('harga', $barang->harga), 0, '', ',') : '' }}"
                                               placeholder="0" required>
                                        <input type="hidden" name="harga" id="harga" value="{{ old('harga', $barang->harga) }}">
                                    </div>
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label for="kondisi_barang" class="form-label fw-semibold">Kondisi Barang <span class="text-danger">*</span></label>
                                    <select class="form-select js-example-basic-single" name="kondisi_barang_id" id="kondisi_barang" required>
                                        <option value="">-- Pilih Kondisi Barang --</option>
                                        @foreach ($kondisi_barangs as $kondisiBarang)
                                            <option value="{{ $kondisiBarang->id }}" {{ old('kondisi_barang_id', $barang->kondisi_barang_id) == $kondisiBarang->id ? 'selected' : '' }}>
                                                {{ $kondisiBarang->kondisi_barang }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label for="umur_ekonomis" class="form-label fw-semibold">Umur Ekonomis (Tahun) <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" name="umur_ekonomis" id="umur_ekonomis"
                                           value="{{ old('umur_ekonomis', $barang->umur_ekonomis ?? 5) }}" min="1" max="50" required>
                                    <small class="text-muted">Masa pakai aset (tahun).</small>
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label for="tanggal_kalibrasi" class="form-label fw-semibold">Tanggal Kalibrasi <small class="text-muted">(Alkes)</small></label>
                                    <input type="date" class="form-control" name="tanggal_kalibrasi" id="tanggal_kalibrasi"
                                           value="{{ old('tanggal_kalibrasi', $barang->tanggal_kalibrasi?->format('Y-m-d') ?? $barang->tanggal_kalibrasi) }}">
                                    <small class="text-muted">Tanggal uji kalibrasi.</small>
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label for="tgl_expired_kalibrasi" class="form-label fw-semibold">Jatuh Tempo Kalibrasi</label>
                                    <input type="date" class="form-control" name="tgl_expired_kalibrasi" id="tgl_expired_kalibrasi"
                                           value="{{ old('tgl_expired_kalibrasi', $barang->tgl_expired_kalibrasi?->format('Y-m-d') ?? ($barang->tanggal_kalibrasi ? \Carbon\Carbon::parse($barang->tanggal_kalibrasi)->addYear()->format('Y-m-d') : '')) }}">
                                    <small class="text-muted">Masa berlaku sertifikat.</small>
                                </div>

                                <div class="col-12 mb-2">
                                    <label for="keterangan" class="form-label fw-semibold">Keterangan / Catatan Tambahan <small class="text-muted">(Opsional)</small></label>
                                    <textarea class="form-control" name="keterangan" id="keterangan" rows="3"
                                              placeholder="Tuliskan catatan kondisi, kelengkapan aksesoris, atau informasi lainnya...">{{ old('keterangan', $barang->keterangan) }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-2 mt-4">
                        <button type="submit" class="btn btn-primary d-flex align-items-center gap-1">
                            <i class="ti ti-device-floppy fs-4"></i> Simpan Perubahan
                        </button>
                        <a href="{{ route('barang.index') }}" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
            @include('dashboard.admin.layouts.footer')
        </div>
    </div>

    <script>
        $(document).ready(function() {
            // Chained dropdown Unit Kerja -> Unit Kerja Turunan
            $("select[name='unit_kerja_id']").on('change', function() {
                var unitKerjaId = $(this).val();
                var $turunanSelect = $("select[name='unit_kerja_turunan_id']");
                $turunanSelect.empty().append('<option value="">-- Memuat data kamar... --</option>');

                if (unitKerjaId && unitKerjaId !== 'Pilih unit kerja') {
                    $.ajax({
                        url: "{{ url('/unit-kerja') }}/" + unitKerjaId + "/turunan",
                        type: "GET",
                        dataType: "json",
                        success: function(data) {
                            $turunanSelect.empty();
                            if (data && data.length > 0) {
                                $turunanSelect.append('<option value="">-- Pilih Unit Kerja Turunan / Kamar (Opsional) --</option>');
                                $.each(data, function(key, val) {
                                    $turunanSelect.append('<option value="' + val.id + '">' + val.nama_turunan + '</option>');
                                });
                            } else {
                                $turunanSelect.append('<option value="">-- Tidak ada turunan/kamar --</option>');
                            }
                        },
                        error: function() {
                            $turunanSelect.empty().append('<option value="">-- Gagal memuat data --</option>');
                        }
                    });
                } else {
                    $turunanSelect.empty().append('<option value="">-- Pilih Unit Kerja Terlebih Dahulu --</option>');
                }
            });

            // Format Harga
            function formatNumberWithCommas(number) {
                return number.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            }

            $('#formatted_harga').on('input', function() {
                var rawValue = $(this).val().replace(/[^0-9]/g, '');
                $('#harga').val(rawValue);
                $(this).val(rawValue ? formatNumberWithCommas(rawValue) : '');
            });

            // Fetch Kode Barang saat unit kerja / jenis / tahun diubah
            function fetchKodeBarang() {
                var unitKerjaId = $("select[name='unit_kerja_id']").val();
                var jenisBarangId = $("select[name='jenis_barang_id']").val();
                var tahunPengadaanKode = $("select[name='tahun']").val();
                var barangId = "{{ $barang->id }}";

                if (unitKerjaId && jenisBarangId && tahunPengadaanKode) {
                    $.ajax({
                        url: "{{ url('/barang/kode-barang/') }}/" + unitKerjaId + "/" + jenisBarangId + "/" + tahunPengadaanKode + "/" + barangId,
                        type: "GET",
                        dataType: "json",
                        success: function(data) {
                            if (data && data.kode_barang !== undefined) {
                                $("input[name='kode_barang']").val(data.kode_barang);
                            }
                        }
                    });
                }
            }

            $("select[name='unit_kerja_id'], select[name='jenis_barang_id'], select[name='tahun']").on('change', fetchKodeBarang);
        });
    </script>
@endsection
