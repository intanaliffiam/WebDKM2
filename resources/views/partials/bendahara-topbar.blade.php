
<header class="topbar">

    <div class="topbar-left">

        <button type="button" class="menu-toggle" id="menuToggle">
            <i class="fa-solid fa-bars"></i>
        </button>

        <div class="breadcrumb">
            <span>Bendahara</span>
            <i class="fa-solid fa-chevron-right"></i>
            <strong>@yield('page-title', 'Dashboard')</strong>
        </div>

    </div>

    <div class="topbar-right">

        <div class="topbar-date" id="currentDate">
            <i class="fa-regular fa-calendar"></i>
            <span>{{ now()->translatedFormat('l, d F Y') }}</span>
        </div>

        <button type="button"
                class="notification-button"
                id="notificationButton"
                title="Notifikasi">
            <i class="fa-regular fa-bell"></i>
            @if(isset($donasiMenunggu) && $donasiMenunggu > 0)
                <span class="notification-dot"></span>
            @endif
        </button>

        <div class="topbar-profile">

            <div class="profile-avatar">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>

            <div class="profile-info">
                <strong>{{ auth()->user()->name }}</strong>
                <span>Bendahara</span>
            </div>

        </div>

    </div>

</header>
