@extends('dashboard.admin.layouts.main')
@section('content')
    <!--  Header Start -->
    @include('dashboard.admin.layouts.navbar')
    <!--  Header End -->
    <div class="container-fluid">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title fw-semibold mb-4">Edit Unit Kerja Turunan</h5>
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('unit-kerja-turunan.update', $turunan->id) }}" method="post">
                            @csrf
                            @method('PUT')
                            <div class="mb-3">
                                <label for="unit_kerja_id" class="form-label">Unit Kerja Induk <span class="text-danger">*</span></label>
                                <select name="unit_kerja_id" id="unit_kerja_id" class="form-select" required>
                                    @foreach ($unitKerjas as $unit)
                                        <option value="{{ $unit->id }}" {{ $turunan->unit_kerja_id == $unit->id ? 'selected' : '' }}>
                                            {{ $unit->unit_kerja }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="nama_turunan" class="form-label">Nama Unit Turunan / Kamar <span class="text-danger">*</span></label>
                                <input type="text" name="nama_turunan" class="form-control" id="nama_turunan" value="{{ $turunan->nama_turunan }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="kode_barang" class="form-label">Kode Singkatan (Opsional)</label>
                                <input type="text" name="kode_barang" class="form-control" id="kode_barang" value="{{ $turunan->kode_barang }}">
                                <small class="text-muted">Bisa dikosongkan jika mengikuti kode unit kerja induk.</small>
                            </div>
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                            <a href="{{ route('unit-kerja-turunan.index') }}" class="btn btn-secondary">Kembali</a>
                        </form>
                    </div>
                </div>
            </div>
            @include('dashboard.admin.layouts.footer')
        </div>
    </div>
@endsection

