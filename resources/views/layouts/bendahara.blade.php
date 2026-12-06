
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard Bendahara') | Masjid Al-Mujahidin</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/bendahara.css') }}">

    @stack('styles')
</head>
<body>

<div class="app-wrapper">

    @include('partials.bendahara-sidebar')

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <main class="main-content">

        @include('partials.bendahara-topbar')

        @yield('content')

        <footer class="dashboard-footer">
            <div>
                &copy; {{ date('Y') }}
                <span>Masjid Al-Mujahidin</span>
            </div>

            <div>Sistem Informasi Manajemen Masjid</div>
        </footer>

    </main>
</div>

<div class="toast-message" id="toastMessage">
    <i class="fa-solid fa-circle-info"></i>
    <span></span>
</div>

<script src="{{ asset('assets/js/admin.js') }}"></script>

@stack('scripts')

</body>
</html>
