
<header class="topbar">

    {{-- BAGIAN KIRI --}}
    <div class="topbar-left">

        <button type="button" class="sidebar-toggle" id="sidebarToggle">
            <i class="fa-solid fa-bars"></i>
        </button>

        <div class="breadcrumb">
            <span>Ketua DKM</span>
            <i class="fa-solid fa-chevron-right"></i>
            <strong>
                @if(request()->routeIs('ketua.dashboard'))
                    Dashboard
                @elseif(request()->routeIs('ketua.peminjaman.*'))
                    Persetujuan Peminjaman
                @else
                    Panel Ketua DKM
                @endif
            </strong>
        </div>

    </div>


    {{-- BAGIAN KANAN --}}
    <div class="topbar-right">

        {{-- TANGGAL --}}
        <div class="topbar-date">
            <i class="fa-regular fa-calendar"></i>
            <span>{{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</span>
        </div>

        {{-- NOTIFIKASI --}}
        <button type="button" class="topbar-icon" title="Notifikasi">
            <i class="fa-regular fa-bell"></i>
        </button>

        {{-- PROFIL --}}
        <div class="topbar-profile">

            <div class="topbar-avatar">
                <i class="fa-solid fa-user"></i>
            </div>

            <div class="topbar-user-info">
                <strong>{{ auth()->user()->name }}</strong>
                <span>Ketua DKM</span>
            </div>

        </div>

    </div>

</header>
