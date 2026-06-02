@extends('app')
@section('content')
    <div class="container-fluid">
        <!-- Page Heading -->
        @include('pages.home_components.page_heading')
        <!-- Content Row -->
        <div class="row">
            @auth
                @if (Auth::user()->role == 'Admin' && 'Petugas')
                    @include('pages.home_components.card_example')
                @endif
            @endauth
            @auth
                @if (Auth::user()->role == 'Admin')
                    <div class="row">
                        @include('pages.home_components.areachart')
                    </div>
                    <!-- Content Row -->
                    <div class="row">
                        <!-- Content Column -->
                        <div class="col-lg-6 mb-4">
                            @include('pages.home_components.project_card')
                            <!-- Color System -->
                        </div>
                        <div class="col-lg-6 mb-4">
                            <!-- Illustrations -->
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Riwayat</h6>
                                </div>
                                <div class="card-body">
                                    <div class="text-center">
                                        <img class="img-fluid px-3 px-sm-4 mt-3 mb-4" style="width: 25rem;"
                                            src="img/undraw_posting_photo.svg" alt="...">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @elseif (Auth::user()->role == 'Petugas')
                    <div class="container-fluid">
                        <div class="card shadow mb-4">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">Daftar Permintaan</h6>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead class="thead-dark">
                                            <tr>
                                                <th>No</th>
                                                <th>Nama</th>
                                                <th>Barang</th>
                                                <th>Pesan</th>
                                                <th>Durasi Peminjaman</th>
                                                <th>Jumlah</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($data as $data)
                                                <tr>
                                                    <td>
                                                        {{ $loop->iteration }}
                                                    </td>
                                                    <td>
                                                        {{ $data->nama_peminjam }}
                                                    </td>
                                                    <td>
                                                        {{ $data->nama_alat }}
                                                    </td>
                                                    <td>
                                                        {{ $data->keterangan }}
                                                    </td>
                                                    <td>
                                                        <span>{{ $data->tanggal_pinjam->format('d/m/Y') }}</span> -
                                                        <span>{{ $data->tanggal_kembalikan->format('d/m/Y') }}</span>
                                                    </td>
                                                    <td>
                                                        {{ $data->jumlah }}
                                                    </td>
                                                    <td>
                                                        <!-- Setujui -->
                                                        {{-- <form action="/permintaan/setujui/{{ $p->id }}" method="POST" class="d-inline"> --}}
                                                        @csrf
                                                        <a class="btn btn-success btn-sm"
                                                            href="proses_peminjaman/{{ $data->id }}">
                                                            <i class="fas fa-check"></i> Setujui
                                                        </a>
                                                        </form>
                                                        <!-- Tolak -->
                                                        {{-- <form action="/permintaan/tolak/{{ $p->id }}" method="POST" class="d-inline"> --}}
                                                        @csrf
                                                        <a class="btn btn-danger btn-sm"
                                                            href="proses_tolak_peminjaman/{{ $data->id }}">
                                                            <i class="fas fa-times"></i> Tolak
                                                        </a>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            @endauth
        </div>
        @auth
            @if (auth()->user()->role == 'User')
                <div class="card shadow mb-4">

                    <!-- Header -->
                    <div class="card-header py-3 d-flex justify-content-between align-items-center">
                        <h6 class="m-0 fw-bold text-primary">Data Alat</h6>
                    </div>

                    <!-- Body -->
                    <div class="card-body">
                        <div class="table-responsive">

                            <table class="table table-bordered table-hover align-middle" id="dataTable">

                                <!-- Head -->
                                <thead class="table-dark text-center">
                                    <tr>
                                        <th style="width: 60px;">No</th>
                                        <th>Nama Alat</th>
                                        <th style="width: 120px;">Jumlah</th>
                                        <th style="width: 200px;">Aksi</th>
                                    </tr>
                                </thead>

                                <!-- Body -->
                                <tbody>
                                    @foreach ($alat as $a)
                                        <tr>
                                            <td class="text-center">{{ $loop->iteration }}</td>
                                            <td>{{ $a->nama_alat }}</td>
                                            <td class="text-center">{{ $a->jumlah }}</td>

                                            <td class="text-center">
                                                <div class="d-flex justify-content-center gap-2">
                                                    <a class="btn btn-success btn-sm" data-bs-toggle="modal"
                                                        data-bs-target="#pinjamModal{{ $a->id }}" type="submit">
                                                        <i class="fas fa-hand-holding"></i> Ajukan Peminjaman
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>

                            </table>
                            <div class="mt-3 d-flex justify-content-end me-3">
                                {{ $alat->links() }}
                            </div>

                        </div>
                    </div>

                </div>
                @foreach ($alat as $a)
                    <div class="modal fade" id="pinjamModal{{ $a->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">

                                <!-- Header -->
                                <div class="modal-header">
                                    <h5 class="modal-title">Ajukan Peminjaman</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>

                                <!-- Body -->
                                <div class="modal-body">
                                    <form action="/proses_permintaan" method="POST">
                                        @csrf
                                        <!-- Nama Alat -->
                                        <div class="mb-3">
                                            <label class="form-label">Nama Alat</label>
                                            <input type="text" name="nama_alat" class="form-control" readonly
                                                value="{{ $a->nama_alat }}">
                                            <input type="hidden" name="id_alat" value="{{ $a->id }}">
                                        </div>

                                        <!-- Jumlah -->
                                        <div class="mb-3">
                                            <label class="form-label">Jumlah Pinjam</label>
                                            <input type="number" name="jumlah" class="form-control" required
                                                placeholder="cnth.1">
                                        </div>

                                        <!-- Tanggal -->
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Durasi Peminjaman</label>

                                            <div class="row">

                                                <!-- Tanggal Pinjam -->
                                                <div class="col-md-6">
                                                    <label class="form-label">Tanggal Pinjam</label>
                                                    <input type="date" name="tanggal_pinjam" class="form-control" required
                                                        id="tanggal_pinjam" readonly>
                                                </div>

                                                <!-- Tanggal Kembali -->
                                                <div class="col-md-6">
                                                    <label class="form-label">Tanggal Kembali</label>
                                                    <input type="date" name="tanggal_kembalikan" class="form-control"
                                                        required id="tanggal_kembalikan">
                                                </div>

                                            </div>
                                        </div>

                                        <!-- Keterangan -->
                                        <div class="mb-3">
                                            <label class="form-label">Pesan</label>
                                            <textarea name="keterangan" class="form-control"></textarea>
                                        </div>

                                </div>

                                <!-- Footer -->
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>

                                    <button type="submit" class="btn btn-success">
                                        <i class="fas fa-paper-plane"></i> Ajukan
                                    </button>
                                </div>

                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endif
        @endauth
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        @if (session('success'))
            <script>
                Swal.fire({
                    title: '{{ session('success') }}',
                    text: 'selamat datang {{ Auth::user()->name }}',
                    icon: 'success',
                    timer: 1800,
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
        <script>
            document.addEventListener("DOMContentLoaded", function() {

                let today = new Date();

                // format YYYY-MM-DD
                let format = (date) => {
                    let d = new Date(date);
                    let month = '' + (d.getMonth() + 1);
                    let day = '' + d.getDate();
                    let year = d.getFullYear();

                    if (month.length < 2) month = '0' + month;
                    if (day.length < 2) day = '0' + day;

                    return [year, month, day].join('-');
                };

                // tanggal pinjam = hari ini
                document.getElementById('tanggal_pinjam').value = format(today);

                // tanggal kembali = +7 hari
                let kembali = new Date();
                kembali.setDate(today.getDate() + 7);

                document.getElementById('tanggal_kembalikan').value = format(kembali);
            });
        </script>
    @endsection
