<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Selamat Datang di Dasboard</h1>
    @auth
        @if (Auth::user()->role == 'Petugas')
        <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
         class="fas fa-download fa-sm text-white-50"></i>Cetak Laporan</a>
        @endif
    @endauth
</div>
