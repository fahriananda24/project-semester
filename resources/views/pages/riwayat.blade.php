@extends('app')
@section('content')
    <div class="container-fluid">
        <h1 class="h3 mb-4 text-gray-800">Riwayat </h1>
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <button class="btn-danger btn fw-bold">Hapus Semua Riwayat</button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" width="100%">
                        @if (Auth::user()->role == 'User')
                            <thead class="thead-dark">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Alat</th>
                                    <th>Jumlah</th>
                                    <th>Status</th>
                                    <th>Feedback</th>
                                    <th>Waktu Pengajuan</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($permintaan as $r)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $r->nama_alat }}</td>
                                        <td>{{ $r->jumlah }}</td>
                                        <td>{{ $r->status }}</td>
                                        <td>{{ $r->feedback }}</td>
                                        <td>
                                            {{ $r->created_at }}

                                            <button class="btn btn-danger btn-sm ms-3">
                                                Hapus
                                            </button>
                                            @auth
                                                @if (isset($r) && !empty($r->barcode))
                                                <a class="btn btn-warning btn-sm ms-2" data-bs-toggle="modal"
                                                    data-bs-target="#edit{{ $r->id }}">
                                                    Unduh Barcode
                                                </a>
                                                @endif
                                            @endauth
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        @elseif(Auth::user()->role == 'Petugas')
                            <thead class="thead-dark">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Peminjam</th>
                                    <th>Nama Alat</th>
                                    <th>Jumlah</th>
                                    <th>Status</th>
                                    <th>Tanggal Pengajuan</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($datum as $r)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $r->nama_peminjam }}</td>
                                        <td>{{ $r->nama_alat }}</td>
                                        <td>{{ $r->jumlah }}</td>
                                        <td>{{ $r->status }}</td>
                                        <td>{{ $r->created_at }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        @endif
                    </table>
                </div>
            </div>
        </div>
    </div>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>Scan Barcode Modal</title>

        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>

    <body class="">
        <!-- Input hidden untuk scanner -->
        <input type="text" id="barcodeInput" style="position:absolute; left:-9999px;">

        <div class="modal fade" id="barcodeModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg">

                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title">
                            <i class="fas fa-barcode me-2"></i>
                            Hasil Scan Barcode
                        </h5>

                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal">
                        </button>
                    </div>
                    <form action="/proses_konfirmasi" method="POST">

                        <div class="modal-body">

                            <div class="text-center mb-4">

                                <div class="bg-light rounded p-3">
                                    <h3 id="hasilBarcode" class="fw-bold text-primary mb-0">
                                    </h3>
                                </div>

                            </div>

                            <div class="card border-0 bg-light">
                                @csrf
                                <div class="card-body">

                                    <div class="row mb-3">
                                        <div class="col-5 fw-bold">
                                            Nama Peminjam
                                        </div>
                                        <input type="text" class="col-7" id="nama_peminjam" value="#nama_peminjam"
                                            name="nama_peminjam">
                                        -
                                        </input>
                                        <input type="hidden" name="id" id="id">
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-5 fw-bold">
                                            Nama Barang
                                        </div>
                                        <input type="text"class="col-7" id="nama_barang" name="nama_barang">
                                        -
                                        </input>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-5 fw-bold">
                                            Jumlah
                                        </div>
                                        <input type="text" class="col-7" id="jumlah" name="jumlah">
                                        -
                                        </input>
                                    </div>

                                    <div class="row">
                                        <div class="col-5 fw-bold">
                                            Status
                                        </div>
                                        <div class="col-7">
                                            <span id="status" class="badge bg-success">
                                                Ditemukan
                                            </span>
                                        </div>
                                    </div>

                                </div>

                            </div>

                        </div>

                        <div class="modal-footer">

                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                Tutup
                            </button>

                            <button type="submit" class="btn btn-success" id="btnKembalikan">
                                <i class="fas fa-check me-1"></i>
                                Konfirmasi
                            </button>

                        </div>

                    </form>
                </div>
            </div>
        </div>


        <!-- Bootstrap JS -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

        <script>
            const input = document.getElementById("barcodeInput");
            const hasil = document.getElementById("hasilBarcode");

            const modalElement = document.getElementById("barcodeModal");
            const modal = new bootstrap.Modal(modalElement);

            function fokusInput() {
                input.focus();
            }

            window.onload = fokusInput;

            input.addEventListener("blur", () => {
                setTimeout(fokusInput, 100);
            });

            input.addEventListener("keypress", async function(e) {

                if (e.key !== "Enter") return;

                e.preventDefault();

                const barcode = input.value.trim();

                if (!barcode) return;

                try {

                    const response = await fetch('/scan-barcode', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document
                                .querySelector('meta[name="csrf-token"]')
                                .content
                        },
                        body: JSON.stringify({
                            barcode: barcode
                        })
                    });

                    const data = await response.json();

                    if (data.success) {

                        document.getElementById('hasilBarcode').innerText =
                            data.data.barcode;

                        document.getElementById('id').value =
                            data.data.id;

                        document.getElementById('nama_peminjam').value =
                            data.data.nama_peminjam;

                        document.getElementById('nama_barang').value =
                            data.data.nama_alat;

                        document.getElementById('jumlah').value =
                            data.data.jumlah;
                        document.getElementById('status').innerHTML =
                            '<span class="badge bg-success">Ditemukan</span>';

                    } else {

                        document.getElementById('hasilBarcode').innerText = barcode;

                        document.getElementById('nama_peminjam').innerText =
                            data.message;

                        document.getElementById('nama_barang').innerText = '-';
                        document.getElementById('jumlah').innerText = '-';

                        document.getElementById('status').innerHTML =
                            '<span class="badge bg-danger">Tidak Ditemukan</span>';
                    }

                    modal.show();

                } catch (error) {

                    console.error(error);

                    document.getElementById('hasilBarcode').innerText = barcode;
                    document.getElementById('nama_peminjam').innerText =
                        'Terjadi kesalahan';

                    modal.show();
                }

                input.value = "";
            });

            modalElement.addEventListener('hidden.bs.modal', () => {
                fokusInput();
            });
        </script>

    </body>

    </html>
    @foreach ($permintaan as $r)
        <div class="modal fade" id="edit{{ $r->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content border-0 shadow">

                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title">
                            <i class="fas fa-barcode"></i> Detail Barcode
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">

                        <div class="card shadow-sm border-0">

                            <!-- Header Biru -->
                            <div class="card-header bg-primary text-white text-center py-3">
                                E-PINJAM
                            </div>

                            <div class="card-body text-center">
                                @auth
                                    @if (isset($r) && !empty($r->barcode))
                                        <img src="data:image/png;base64,{{ DNS1D::getBarcodePNG($r->barcode, 'C128') }}"
                                            style="width:400px;height:100px;" alt="Barcode">

                                        <p class="mt-2">
                                            {{ $r->barcode }}
                                        </p>
                                    @else
                                        <p class="text-muted">Barcode belum tersedia</p>
                                    @endif
                                @endauth
                                <!-- Barcode -->

                                <!-- Detail -->
                                <div class="text-start px-3">

                                    <p class="mb-3">
                                        <span>Nama Peminjam</span>
                                        : {{ $r->nama_peminjam }}
                                    </p>

                                    <p class="mb-3">
                                        <span>Alat Dipinjam</span>
                                        : {{ $r->nama_alat }}
                                    </p>

                                    <p class="mb-0">
                                        <span>Jumlah Alat</span>
                                        : {{ $r->jumlah }}
                                    </p>

                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-secondary" data-bs-dismiss="modal">
                            Tutup
                        </button>
                        <a href="{{ route('barcode.download', $r->id) }}" class="btn btn-success">
                            Unduh
                        </a>
                    </div>

                </div>
            </div>
        </div>
    @endforeach
@endsection
