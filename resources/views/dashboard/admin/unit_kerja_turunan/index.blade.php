@extends('dashboard.admin.layouts.main')
@section('content')
    <!--  Header Start -->
    @include('dashboard.admin.layouts.navbar')
    <!--  Header End -->
    <div class="container-fluid">
        <div class="card-body">
            <div>
                <!-- Button Trigger Modal -->
                <button class="btn me-1 mb-4 bg-primary text-white px-4 fs-4" style="float: right" data-bs-toggle="modal" data-bs-target="#modal-tambah-turunan">
                    Tambah Unit Kerja Turunan
                </button>

                <!-- Modal Tambah Data -->
                <div id="modal-tambah-turunan" class="modal fade" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true" style="display: none;">
                    <div class="modal-dialog modal-dialog-scrollable modal-lg">
                        <div class="modal-content">
                            <div class="modal-header d-flex align-items-center">
                                <h4 class="modal-title" id="modalTambahLabel">
                                    Tambah Unit Kerja Turunan
                                </h4>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form action="{{ route('unit-kerja-turunan.store') }}" method="post">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="unit_kerja_id" class="form-label">Unit Kerja Induk <span class="text-danger">*</span></label>
                                        <select name="unit_kerja_id" id="unit_kerja_id" class="form-select" required>
                                            <option value="">-- Pilih Unit Kerja Induk --</option>
                                            @foreach ($unitKerjas as $unit)
                                                <option value="{{ $unit->id }}">{{ $unit->unit_kerja }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="nama_turunan" class="form-label">Nama Unit Turunan / Kamar <span class="text-danger">*</span></label>
                                        <input type="text" name="nama_turunan" class="form-control" id="nama_turunan" placeholder="Contoh: Lavender 14" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="kode_barang" class="form-label">Kode Singkatan (Opsional)</label>
                                        <input type="text" name="kode_barang" class="form-control" id="kode_barang" placeholder="Contoh: LVN14">
                                        <small class="text-muted">Bisa dikosongkan jika mengikuti kode unit kerja induk.</small>
                                    </div>
                                    <button type="submit" class="btn btn-primary">Simpan</button>
                                </form>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn bg-danger-subtle text-danger waves-effect" data-bs-dismiss="modal">
                                    Batal
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="clearfix"></div>

            <table id="example1" class="table table-bordered table-striped">
                <thead>
                <tr>
                    <th>No</th>
                    <th>Unit Kerja Induk</th>
                    <th>Nama Unit Turunan / Kamar</th>
                    <th>Kode Barang</th>
                    <th>Aksi</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($turunans as $turunan)
                    <tr>
                        <th scope="row">{{ $loop->iteration }}</th>
                        <td>{{ $turunan->unitKerja->unit_kerja ?? '-' }}</td>
                        <td>{{ $turunan->nama_turunan }}</td>
                        <td>{{ $turunan->kode_barang ?? '-' }}</td>
                        <td>
                            <a href="{{ route('unit-kerja-turunan.edit', $turunan->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('unit-kerja-turunan.destroy', $turunan->id) }}" method="post" class="d-inline delete-form">
                                @csrf
                                @method('delete')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        @include('dashboard.admin.layouts.footer')
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const deleteForms = document.querySelectorAll('.delete-form');
            deleteForms.forEach(form => {
                form.addEventListener('submit', function (event) {
                    event.preventDefault();
                    Swal.fire({
                        title: 'Apakah kamu yakin?',
                        text: "Data unit kerja turunan ini akan dihapus!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Ya, hapus!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });
        });
    </script>
@endsection

