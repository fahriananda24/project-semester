@extends('app')
@section('content')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <div class="container-fluid">
        <h1 class="h3 mb-4 text-gray-800">Riwayat Aktivitas</h1>
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between">
                <button class="btn-danger btn fw-bold">Hapus Semua Riwayat</button>
                <button class="btn btn-success" onclick="downloadPNG()">
                    Download Laporan PNG
                </button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <div id="laporan">
                        <table class="table table-bordered">
                            <thead class="thead-dark">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Peminjam</th>
                                    <th>Nama Alat</th>
                                    <th>Jumlah</th>
                                    <th>Status</th>
                                    <th>Aktivitas</th>
                                    <th>Tanggal Pengajuan</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($activity as $r)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $r->nama_user }}</td>
                                        <td>{{ $r->nama_barang }}</td>
                                        <td>{{ $r->jumlah }}</td>
                                        <td>{{ $r->status }}</td>
                                        <td>{{ $r->activity }}</td>
                                        <td>{{ $r->created_at }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <script>
            function downloadPNG() {
                html2canvas(document.getElementById('laporan'), {
                    scale: 2
                }).then(function(canvas) {

                    const link = document.createElement('a');
                    link.download = 'laporan-peminjaman.png';
                    link.href = canvas.toDataURL('image/png');
                    link.click();

                });
            }
        </script>
    </div>
@endsection
