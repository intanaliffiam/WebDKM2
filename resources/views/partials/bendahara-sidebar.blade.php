
<aside class="sidebar">
    <div class="brand">
        <div class="brand-logo">
            <i class="fa-solid fa-mosque"></i>
        </div>
        <div class="brand-text">
            <strong>MASJID</strong>
            <span>AL-MUJAHIDIN</span>
        </div>
    </div>

    <div class="sidebar-menu-label">MENU UTAMA</div>

    <nav class="sidebar-nav">

        {{-- DASHBOARD --}}
        <a href="{{ route('bendahara.dashboard') }}"
           class="nav-link {{ request()->routeIs('bendahara.dashboard') ? 'active' : '' }}">
            <i class="fa-solid fa-house"></i>
            <span>Dashboard</span>
        </a>

        {{-- KEUANGAN --}}
        <div class="sidebar-menu-label">KEUANGAN</div>

        <a href="{{ route('bendahara.kas-dalam.index') }}"
           class="nav-link {{ request()->routeIs('bendahara.kas-dalam.*') ? 'active' : '' }}">
            <i class="fa-solid fa-wallet"></i>
            <span>Kas Dalam</span>
        </a>

        <a href="{{ route('bendahara.kas-luar.index') }}"
   class="nav-link {{ request()->routeIs('bendahara.kas-luar.*') ? 'active' : '' }}">
    <i class="fa-solid fa-hand-holding-dollar"></i>
    <span>Kas Luar</span>
</a>

        <a href="{{ route('bendahara.utang-masjid.index') }}"
   class="nav-link {{ request()->routeIs('bendahara.utang-masjid.*') ? 'active' : '' }}">
    <i class="fa-solid fa-file-invoice-dollar"></i>
    <span>Utang Masjid</span>
</a>

        <a href="{{ route('bendahara.transaksi-keuangan.index') }}"
   class="nav-link {{ request()->routeIs('bendahara.transaksi-keuangan.*') ? 'active' : '' }}">
    <i class="fa-solid fa-money-bill-transfer"></i>
    <span>Transaksi Keuangan</span>
</a>

        {{-- PENGELOLAAN --}}
        <div class="sidebar-menu-label">PENGELOLAAN</div>

        <a href="{{ route('bendahara.validasi-donasi.index') }}"
   class="nav-link {{ request()->routeIs('bendahara.validasi-donasi.*') ? 'active' : '' }}">
    <i class="fa-solid fa-hand-holding-heart"></i>
    <span>Validasi Donasi</span>
</a>

        <a href="{{ route('bendahara.peminjaman.index') }}"
   class="nav-link {{ request()->routeIs('bendahara.peminjaman.*') ? 'active' : '' }}">
    <i class="fas fa-hand-holding-usd"></i>
    <span>Peminjaman</span>
</a>

        <a href="{{ route('bendahara.laporan-keuangan.index') }}"
   class="nav-link {{ request()->routeIs('bendahara.laporan-keuangan.*') ? 'active' : '' }}">
    <i class="fa-solid fa-file-invoice-dollar"></i>
    <span>Laporan Keuangan</span>
</a>

    </nav>

    {{-- INFORMASI PENGGUNA --}}
    <div class="sidebar-bottom">
        <div class="sidebar-user">
            <div class="user-avatar">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>

            <div class="user-info">
                <strong>{{ auth()->user()->name }}</strong>
                <span>Bendahara</span>
            </div>
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-button">
                <i class="fa-solid fa-right-from-bracket"></i>
                <span>Keluar</span>
            </button>
        </form>
    </div>
</aside>
