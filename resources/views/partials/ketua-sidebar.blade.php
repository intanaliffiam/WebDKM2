
<aside class="sidebar" id="sidebar">

    {{-- BRAND --}}
    <div class="brand">
        <div class="brand-logo">
            <i class="fa-solid fa-mosque"></i>
        </div>

        <div class="brand-text">
            <h2>AL-MUJAHIDIN</h2>
            <span>KETUA DKM PANEL</span>
        </div>

        <button type="button" class="sidebar-close" id="sidebarClose">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>

    {{-- NAVIGATION --}}
    <nav class="sidebar-nav">

        <div class="sidebar-label">MENU UTAMA</div>

        {{-- DASHBOARD --}}
        <a href="{{ route('ketua.dashboard') }}"
           class="nav-link {{ request()->routeIs('ketua.dashboard') ? 'active' : '' }}">
            <i class="fa-solid fa-house"></i>
            <span>Dashboard</span>
        </a>

        {{-- PERSETUJUAN PEMINJAMAN --}}
        <a href="{{ route('ketua.peminjaman.index') }}"
           class="nav-link {{ request()->routeIs('ketua.peminjaman.*') ? 'active' : '' }}">
            <i class="fa-solid fa-file-circle-check"></i>
            <span>Persetujuan Peminjaman</span>
        </a>

        <div class="sidebar-label">PEMANTAUAN</div>

        {{-- AKTIVITAS PENGGUNA --}}
        <a href="{{ route('ketua.aktivitas-pengguna.index') }}"
           class="nav-link {{ request()->routeIs('ketua.aktivitas-pengguna.*') ? 'active' : '' }}">
            <i class="fa-solid fa-users-gear"></i>
            <span>Aktivitas Pengguna</span>
        </a>

        {{-- SELURUH DATA --}}
        <a href="{{ route('ketua.seluruh-data.index') }}"
           class="nav-link {{ request()->routeIs('ketua.seluruh-data.*') ? 'active' : '' }}">
            <i class="fa-solid fa-database"></i>
            <span>Seluruh Data</span>
        </a>

        {{-- LAPORAN KEUANGAN --}}
       <a href="{{ route('ketua.laporan-keuangan.index') }}"
   class="nav-link {{ request()->routeIs('ketua.laporan-keuangan.*') ? 'active' : '' }}">
    <i class="fa-solid fa-chart-line"></i>
    <span>Laporan Keuangan</span>
</a>

        {{-- LAPORAN DONASI --}}
        
<a href="{{ route('ketua.laporan-donasi.index') }}"
   class="nav-link {{ request()->routeIs('ketua.laporan-donasi.*') ? 'active' : '' }}">
    <i class="fa-solid fa-hand-holding-heart"></i>
    <span>Laporan Donasi</span>
</a>


        {{-- LAPORAN PEMINJAMAN --}}
        
<a href="{{ route('ketua.laporan-peminjaman.index') }}"
   class="nav-link {{ request()->routeIs('ketua.laporan-peminjaman.*') ? 'active' : '' }}">
    <i class="fa-solid fa-money-bill-transfer"></i>
    <span>Laporan Peminjaman</span>
</a>


    </nav>

    {{-- SIDEBAR BOTTOM --}}
    <div class="sidebar-bottom">

        <div class="sidebar-help">
            <div class="help-icon">
                <i class="fa-solid fa-circle-question"></i>
            </div>

            <div>
                <strong>Pusat Bantuan</strong>
                <p>Pantau pengelolaan dan perkembangan kegiatan masjid melalui panel Ketua DKM.</p>
            </div>
        </div>

        {{-- USER --}}
        <div class="sidebar-user">
            <div class="user-avatar">
                <i class="fa-solid fa-user"></i>
            </div>

            <div class="user-info">
                <strong>{{ auth()->user()->name }}</strong>
                <span>Ketua DKM</span>
            </div>
        </div>

        {{-- LOGOUT --}}
        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit" class="logout-button">
                <i class="fa-solid fa-right-from-bracket"></i>
                Keluar
            </button>
        </form>

    </div>

</aside>
