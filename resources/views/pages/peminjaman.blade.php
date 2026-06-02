@extends('app')
@section('content')
    <div class="container-fluid">
        @if (Auth::user()->role == 'Petugas')
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Daftar Peminjaman</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead class="thead-dark">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Peminjam</th>
                                    <th>Barang</th>
                                    <th>Tanggal Pinjam</th>
                                    <th>Tanggal Kembali</th>
                                    <th>Jumlah</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($peminjaman as $data)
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
                                            <span>{{ $data->tanggal_pinjam->format('d/m/Y') }}</span>
                                        </td>
                                        <td>
                                            <span>{{ $data->tanggal_kembalikan->format('d/m/Y') }}</span>
                                        </td>
                                        <td>
                                            {{ $data->jumlah }}
                                        </td>
                                        <td>
                                            <!-- Setujui -->
                                            {{-- <form action="/permintaan/setujui/{{ $p->id }}" method="POST" class="d-inline"> --}}
                                            <form action="{{ url('proses_kembalikan_barang/' . $data->id) }}" method="POST">
                                                @csrf

                                                <button type="submit" class="btn btn-danger">
                                                    <i class="fas fa-check"></i> Kembalikan
                                                </button>
                                            </form>
                                            </form>
                                            <!-- Tolak -->
                                            {{-- <form action="/permintaan/tolak/{{ $p->id }}" method="POST" class="d-inline"> --}}
                                            @csrf
                                            <a class="btn btn-danger btn-sm"
                                                href="hapus_data_peminjaman/{{ $data->id }}">
                                                <i class="fas fa-times"></i> Hapus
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
        @elseif (Auth::user()->role == 'User')
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Daftar Peminjaman</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead class="thead-dark">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Alat</th>
                                    <th>Waktu Peminjaman</th>
                                    <th>Waktu Kembalikan</th>
                                    <th>
                                        Jumlah
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($peminjaman_user as $datum)
                                    <tr>
                                        <td>
                                            {{ $loop->iteration }}
                                        </td>
                                        <td>
                                            {{ $datum->nama_alat }}
                                        </td>
                                        <td>
                                            {{ $datum->tanggal_pinjam }}
                                        </td>
                                        <td>
                                            {{ $datum->tanggal_kembalikan }}
                                        </td>
                                        <td>
                                            {{ $datum->jumlah }}
                                        </td>
                                    </tr>
                                @endforeach

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif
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
                            Hasil Scan Barcode Pengembalian
                        </h5>

                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal">
                        </button>
                    </div>
                    <form action="/proses_pengembalian" method="POST">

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
                                        </input>
                                        <input type="hidden" name="id" id="id">
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-5 fw-bold">
                                            Nama Barang
                                        </div>
                                        <input type="text"class="col-7" id="nama_barang" name="nama_barang">
                                        </input>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-5 fw-bold">
                                            Jumlah
                                        </div>
                                        <input type="text" class="col-7" id="jumlah" name="jumlah">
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

                                <!-- Barcode -->
                                <img src="data:image/png;base64,{{ DNS1D::getBarcodePNG($r->barcode, 'C128') }}"
                                    style="width:400px;height:100px;" alt="Barcode">

                                <!-- Kode -->
                                <p class=" mt-2">
                                    {{ $r->barcode }}
                                </p>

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
