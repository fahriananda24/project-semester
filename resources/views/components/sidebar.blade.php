<!-- Sidebar -->
<ul class="navbar-nav bg-gradient-success sidebar sidebar-dark accordion" id="accordionSidebar">
    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="/">
        <div class="sidebar-brand-icon">
            <img src="{{ asset('assets/img/logo2.png') }}" alt="Logo E-Pinjam"
                style="width: 40px; height: 40px; object-fit: contain;">
        </div>
        <div class="sidebar-brand-text mx-2">E- Pinjam
            <sup>
                @if (Auth::check() && in_array(Auth::user()->role, ['Admin', 'Petugas']))
                    Plus
                @endif
            </sup>
        </div>

    </a>
    <!-- Divider -->
    <hr class="sidebar-divider my-0">
    {{-- <!-- Divider -->
            <hr class="sidebar-divider"> --}}
    <!-- Heading -->
    <div class="sidebar-heading">
        Main menu
    </div>
    <li class="nav-item {{ request()->is('/') ? 'active' : '' }}">
        <a class="nav-link " href="/">
            <i class="fas fa-fw fa-home"></i>
            <span>Home</span></a>
    </li>
    @auth
        @if (Auth::user()->role == 'Admin')
            <li
                class="nav-item {{ request()->is('data_user') || request()->is('data_alat') || request()->is('data_peminjaman') ? 'active' : '' }}">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo"
                    aria-expanded="true" aria-controls="collapseTwo">
                    <i class="fas fa-fw fa-folder"></i>
                    <span>Data</span>
                </a>
                <div id="collapseTwo"
                    class="collapse {{ request()->is('data_user') || request()->is('data_alat') || request()->is('data_peminjaman') ? 'show' : '' }}"
                    aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">All DATA</h6>
                        <a class="collapse-item {{ request()->is('/data_user') ? 'active' : '' }}" href="/data_user">
                            <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                            <span>Data User</span>
                        </a>
                        <a class="collapse-item" href="/data_alat">
                            <i class="fas fa-fw fa-wrench mr-2 text-gray-400"></i>
                            <span>Data Alat</span>
                        </a>
                        <a class="collapse-item" href="/data_peminjaman">
                            <i class="fas fa-hand-holding mr-2 fa-fw text-gray-400"></i>
                            <span>Data Peminjaman</span>
                        </a>
                    </div>
                </div>
            </li>
        @endif
    @endauth
    <!-- Nav Item - Utilities Collapse Menu -->
    <li class="nav-item {{ request()->is('pengaturan*') ? 'active' : '' }}">
        <a class="nav-link" href="/pengaturan">
            <i class="fas fa-fw fa-wrench"></i>
            <span>Pengaturan Akun</span>
        </a>
    </li>
    {{-- <!-- Divider -->
    <hr class="sidebar-divider"> --}}
    @auth
    @if (auth()->user()->role == 'Admin')
    <li class="nav-item {{ request()->is('riwayat*') ? 'active' : '' }}">
        <a class="nav-link" href="/riwayat_activity">
            <i class="fas fa-fw fa-history"></i>
            <span>Riwayat Aktivitas</span>
        </a>
    </li>

    @elseif (Auth::user()->role == 'Petugas')
    <li class="nav-item {{ request()->is('informasi_peminjaman*') ? 'active' : '' }}">
        <a class="nav-link" href="/informasi_peminjaman">
            <i class="fas fa-fw fa-inbox"></i>
            <span>Peminjaman</span>
        </a>
    </li>
    <li class="nav-item {{ request()->is('riwayat*') ? 'active' : '' }}">
        <a class="nav-link" href="/riwayat">
          <i class="fas fa-fw fa-clipboard-list"></i>
            <span>Riwayat Pengajuan</span>
        </a>
    </li>
    @endif
    @if (Auth::user()->role == 'User')
    <li class="nav-item {{ request()->is('informasi_peminjaman*') ? 'active' : '' }}">
        <a class="nav-link" href="/informasi_peminjaman">
            <i class="fas fa-fw fa-inbox"></i>
            <span>Daftar Peminjaman</span>
        </a>
    </li>
    <li class="nav-item {{ request()->is('riwayat*') ? 'active' : '' }}">
        <a class="nav-link" href="/riwayat">
          <i class="fas fa-fw fa-clipboard-list"></i>
            <span>Riwayat Pengajuan</span>
        </a>
    </li>
    @endif
    @endauth

    <!-- Nav Item - Charts -->
    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">
    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>
</ul>
<!-- End of Sidebar -->
