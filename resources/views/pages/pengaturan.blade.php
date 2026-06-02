@extends('app')
@section('content')
    <div class="container-fluid">
        <h1 class="h3 mb-4 text-gray-800">Pengaturan Akun</h1>
        <div class="row">
            <!-- FORM AKUN -->
            <div class="col-lg-8">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Update Akun</h6>
                    </div>
                    <div class="card-body">
                        <form action="/update_info" method="POST">
                            @csrf
                            <!-- Nama -->
                            <div class="form-group">
                                <label>Nama</label>
                                {{-- <input type="text" name="nama" class="form-control" value="{{ $user->nama }}"> --}}
                                <input type="text" class="form-control" value="{{ Auth::user()->name }}" name="name">
                            </div>
                            <!-- Email -->
                            <div class="form-group">
                                <label>Email</label>
                                {{-- <input type="email" name="email" class="form-control" value="{{ $user->email }}"> --}}
                                <input type="email" class="form-control" value="{{ Auth::user()->email }}" name="email">
                            </div>
                            <!-- Password -->
                            <div class="form-group">
                                <label>Password (Kosongkan jika tidak ingin ganti)</label>
                                <input type="password" name="password" class="form-control" name="pasword">
                            </div>
                            <!-- Button -->
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Akun
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <!-- INFO AKUN -->
            <div class="col-lg-4">
                <div class="card shadow mb-4">

                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-success">Info Akun</h6>
                    </div>

                    <div class="card-body text-center">
                        <i class="fas fa-user-circle fa-5x text-gray-300 mb-3"></i>

                        {{-- <h5>{{ $user->nama }}</h5>
                    <p class="text-muted">{{ $user->email }}</p>
                    <span class="badge badge-info">{{ $user->role }}</span> --}}
                    <h5>@auth{{ Auth::user()->name }}@endauth </h5>
                            <p class="text-muted">@auth{{ Auth::user()->email }} @endauth
                            </p>
                        <span class="badge badge-info">@auth{{ Auth::user()->role }}@endauth</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
