@extends('app')
@section('content')
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <div>
                <h6 class="m-0 font-weight-bold text-primary">Data Alat</h6>
                @if (!empty($search))
                    <small class="text-muted">Hasil pencarian: "<strong>{{ $search }}</strong>" ({{ count($alat) }} hasil)</small>
                @endif
            </div>

            <!-- Tombol tambah -->
            <button class="btn btn-success btn-sm" data-toggle="modal" data-target="#TambahModal">
                <i class="fas fa-plus"></i> Tambah alat
            </button>
        </div>
        <form action="/scan" method="POST">
            @csrf

            <input type="text" name="barcode" id="barcode" autofocus class="form-control">
        </form>
        <script>
            document.getElementById('barcode').addEventListener('keydown', function(e) {

                if (e.key === 'Enter') {
                    e.preventDefault();
                    this.form.submit();
                }

            });
        </script>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead class="thead-dark">
                        <tr>
                            <th>No</th>
                            <th>Nama Alat</th>
                            <th>Kategori</th>
                            <th>Status</th>
                            <th>Stok</th>
                            <th>Update</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @if (count($alat) > 0)
                            @foreach ($alat as $a)
                                <tr>
                                    <td>{{ $a->id }}</td>
                                    <td>{{ $a->nama_alat }}</td>
                                    <td>{{ $a->kategori }}</td>
                                    <td>
                                        @if ($a->jumlah >= 1)
                                            Ready
                                        @else
                                            Empty
                                        @endif
                                    </td>
                                    <td>{{ $a->jumlah }}</td>
                                    <td>{{ $a->updated_at }}</td>
                                    <td>
                                        <div class="d-flex">

                                            <!-- HAPUS -->
                                            <a href="/proses_hapus_barang/{{ $a->id }}" class="btn btn-danger mx-2">
                                                Hapus
                                            </a>

                                            <!-- EDIT -->
                                            <button class="btn btn-warning" data-toggle="modal"
                                                data-target="#edit{{ $a->id }}">
                                                Edit
                                            </button>

                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    @if (!empty($search))
                                        <i class="fas fa-search"></i> Tidak ada hasil untuk pencarian "<strong>{{ $search }}</strong>"
                                    @else
                                        <i class="fas fa-inbox"></i> Tidak ada data alat
                                    @endif
                                </td>
                            </tr>
                        @endif
                    </tbody>

                </table>
            </div>
        </div>
    </div>


    <!-- ================= MODAL EDIT ================= -->
    @foreach ($alat as $a)
        <div class="modal fade" id="edit{{ $a->id }}">
            <div class="modal-dialog">
                <div class="modal-content">

                    <form action="/proses_edit/{{ $a->id }}" method="POST">
                        @csrf

                        <!-- HEADER -->
                        <div class="modal-header">
                            <h5 class="modal-title">Edit Alat</h5>
                            <button type="button" class="close" data-dismiss="modal">
                                <span>&times;</span>
                            </button>
                        </div>

                        <!-- BODY -->
                        <div class="modal-body">

                            <div class="form-group">
                                <label>Nama Alat</label>
                                <input type="text" name="nama_alat" value="{{ $a->nama_alat }}" class="form-control"
                                    required>
                            </div>

                            <div class="form-group">
                                <label>Kategori</label>
                                <input type="text" name="kategori" value="{{ $a->kategori }}" class="form-control"
                                    required>
                            </div>

                            <div class="form-group">
                                <label>Jumlah</label>
                                <input type="number" name="jumlah" value="{{ $a->jumlah }}" class="form-control"
                                    required>
                            </div>

                        </div>

                        <!-- FOOTER -->
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                Batal
                            </button>
                            <button type="submit" class="btn btn-primary">
                                Simpan
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    @endforeach
    <!-- ================= MODAL TAMBAH ================= -->
    <div class="modal fade" id="TambahModal">
        <div class="modal-dialog">
            <div class="modal-content">

                <form action="/proses_tambah_alat" method="POST">
                    @csrf

                    <!-- HEADER -->
                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Alat</h5>
                        <button type="button" class="close" data-dismiss="modal">
                            <span>&times;</span>
                        </button>
                    </div>

                    <!-- BODY -->
                    <div class="modal-body">

                        <div class="form-group">
                            <label>Nama Alat</label>
                            <input type="text" name="nama_alat" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label>Kategori</label>
                            <input type="text" name="kategori" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label>Jumlah</label>
                            <input type="number" name="jumlah" class="form-control" required>
                        </div>

                    </div>

                    <!-- FOOTER -->
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">
                            Batal
                        </button>
                        <button type="submit" class="btn btn-success">
                            Simpan
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>

    <!-- ================= SWEETALERT ================= -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @if (session('berhasil_ditambahkan'))
        <script>
            Swal.fire({
                title: 'Berhasil Ditambahkan!',
                text: '{{ session('berhasil_ditambahkan') }}',
                icon: 'success',
                timer: 1500,
                showConfirmButton: false
            });
        </script>
    @endif

    @if (session('berhasil_edit_alat'))
        <script>
            Swal.fire({
                title: 'Edit berhasil!',
                text: '{{ session('berhasil_edit_alat') }}',
                icon: 'success',
                timer: 1500,
                showConfirmButton: false
            });
        </script>
    @endif

    @if (session('error'))
        <script>
            Swal.fire({
                title: 'Gagal!',
                text: '{{ session('error') }}',
                icon: 'error'
            });
        </script>
    @endif
@endsection
