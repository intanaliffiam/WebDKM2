
<aside class="sidebar" id="sidebar">

    {{-- BRAND --}}
    <div class="brand">
        <div class="brand-logo">
            <i class="fa-solid fa-mosque"></i>
        </div>

        <div class="brand-text">
            <h2>AL-MUJAHIDIN</h2>
            <span>ADMIN PANEL</span>
        </div>

        <button type="button" class="sidebar-close" id="sidebarClose">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>

    {{-- NAVIGATION --}}
    <nav class="sidebar-nav">

        <div class="sidebar-label">MENU UTAMA</div>

        {{-- DASHBOARD --}}
        <a href="{{ route('admin.dashboard') }}"
           class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="fa-solid fa-house"></i>
            <span>Dashboard</span>
        </a>

        {{-- PROFIL --}}
        <a href="{{ route('admin.profil.index') }}"
           class="nav-link {{ request()->routeIs('admin.profil.*') ? 'active' : '' }}">
            <i class="fa-solid fa-mosque"></i>
            <span>Profil Masjid</span>
        </a>

        {{-- PUSAT INFORMASI --}}
        @php
            $pusatInformasiAktif = request()->routeIs(
                'admin.jadwal-salat.*',
                'admin.informasi-donasi.*',
                'admin.pengurus.*'
            );
        @endphp

        <div class="nav-group">

            <button type="button"
                    class="nav-link nav-toggle {{ $pusatInformasiAktif ? '' : 'collapsed' }}"
                    id="infoToggle"
                    aria-expanded="{{ $pusatInformasiAktif ? 'true' : 'false' }}">

                <span class="nav-link-left">
                    <i class="fa-solid fa-circle-info"></i>
                    <span>Pusat Informasi</span>
                </span>

                <i class="fa-solid fa-chevron-down chevron"></i>
            </button>

            <div class="submenu {{ $pusatInformasiAktif ? '' : 'closed' }}"
                 id="infoSubmenu">

                {{-- JADWAL SALAT --}}
                <a href="{{ route('admin.jadwal-salat.index') }}"
                   class="submenu-link {{ request()->routeIs('admin.jadwal-salat.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-clock"></i>
                    <span>Jadwal Salat</span>
                </a>

                {{-- INFORMASI DONASI --}}
                <a href="{{ route('admin.informasi-donasi.index') }}"
                   class="submenu-link {{ request()->routeIs('admin.informasi-donasi.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-hand-holding-heart"></i>
                    <span>Informasi Donasi</span>
                </a>

                {{-- PENGURUS --}}
                <a href="{{ route('admin.pengurus.index') }}"
                   class="submenu-link {{ request()->routeIs('admin.pengurus.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-users"></i>
                    <span>Pengurus</span>
                </a>

            </div>
        </div>

        {{-- MANAJEMEN KONTEN --}}
        <div class="sidebar-label">MANAJEMEN KONTEN</div>

        {{-- ARTIKEL --}}
        <a href="{{ route('admin.artikel.index') }}"
           class="nav-link {{ request()->routeIs('admin.artikel.*') ? 'active' : '' }}">
            <i class="fa-solid fa-newspaper"></i>
            <span>Artikel</span>
        </a>

        {{-- KEGIATAN & GALERI --}}
        <a href="{{ route('admin.kegiatan-galeri.index') }}"
           class="nav-link {{ request()->routeIs('admin.kegiatan-galeri.*') ? 'active' : '' }}">
            <i class="fa-solid fa-calendar-days"></i>
            <span>Kegiatan & Galeri</span>
        </a>

        {{-- KONTAK --}}
        <a href="{{ route('admin.kontak.index') }}"
           class="nav-link {{ request()->routeIs('admin.kontak.*') ? 'active' : '' }}">
            <i class="fa-solid fa-address-book"></i>
            <span>Kontak</span>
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
                <p>Kelola informasi masjid dengan mudah melalui panel admin.</p>
            </div>
        </div>

        {{-- USER --}}
        <div class="sidebar-user">
            <div class="user-avatar">
                <i class="fa-solid fa-user"></i>
            </div>

            <div class="user-info">
                <strong>{{ auth()->user()->name }}</strong>
                <span>Administrator</span>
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
