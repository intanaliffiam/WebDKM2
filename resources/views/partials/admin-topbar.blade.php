
<header class="topbar">

    <div class="topbar-left">

        {{-- MOBILE MENU --}}
        <button type="button"
                class="menu-toggle"
                id="menuToggle">

            <i class="fa-solid fa-bars"></i>

        </button>

        {{-- BREADCRUMB --}}
        <div class="breadcrumb">

            <span>Admin</span>

            <i class="fa-solid fa-chevron-right"></i>

            <strong>@yield('page-title', 'Dashboard')</strong>

        </div>

    </div>

    <div class="topbar-right">

        {{-- TANGGAL --}}
        <div class="topbar-date" id="currentDate">
            <i class="fa-regular fa-calendar"></i>
            <span>{{ now()->translatedFormat('l, d F Y') }}</span>
        </div>

        {{-- NOTIFICATION --}}
        <button type="button"
                class="notification-button"
                id="notificationButton">

            <i class="fa-regular fa-bell"></i>
            <span class="notification-dot"></span>

        </button>

        {{-- PROFILE --}}
        <div class="topbar-profile">

            <div class="profile-avatar">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>

            <div class="profile-info">
                <strong>{{ auth()->user()->name }}</strong>
                <span>Administrator</span>
            </div>

        </div>

    </div>

</header>
