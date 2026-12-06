
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard') | Ketua DKM Masjid Al-Mujahidin</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    {{-- CSS utama --}}
<link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">

{{-- CSS khusus Ketua DKM --}}
<link rel="stylesheet" href="{{ asset('assets/css/ketua.css') }}?v={{ filemtime(public_path('assets/css/ketua.css')) }}">

    @stack('styles')
</head>

<body class="ketua-panel">

<div class="app-wrapper">

    {{-- SIDEBAR KETUA --}}
    @include('partials.ketua-sidebar')

    {{-- OVERLAY MOBILE --}}
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    {{-- AREA UTAMA --}}
    <main class="main-content">

        {{-- TOPBAR KETUA --}}
        @include('partials.ketua-topbar')

        {{-- KONTEN --}}
        @yield('content')

        {{-- FOOTER --}}
        <footer class="dashboard-footer">
            <div>
                &copy; {{ date('Y') }}
                <span>Masjid Al-Mujahidin</span>
            </div>

            <div>
                Sistem Informasi Manajemen Masjid
            </div>
        </footer>

    </main>

</div>

{{-- TOAST --}}
<div class="toast-message" id="toastMessage">
    <i class="fa-solid fa-circle-info"></i>
    <span></span>
</div>

<script src="{{ asset('assets/js/admin.js') }}"></script>

@stack('scripts')

</body>
</html>
