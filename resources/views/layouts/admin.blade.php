
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard') | Admin Masjid Al-Mujahidin</title>

    {{-- GOOGLE FONTS --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    {{-- FONT AWESOME --}}
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    {{-- ADMIN CSS --}}
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">

    @stack('styles')
</head>

<body>

<div class="app-wrapper">

    {{-- SIDEBAR ADMIN --}}
    @include('partials.admin-sidebar')

    {{-- OVERLAY MOBILE --}}
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    {{-- AREA UTAMA --}}
    <main class="main-content">

        {{-- TOPBAR --}}
        @include('partials.admin-topbar')

        {{-- AREA KONTEN DAN FOOTER --}}
        <div class="main-content-body">

            {{-- KONTEN HALAMAN --}}
            <div class="page-content">
                @yield('content')
            </div>

            {{-- FOOTER --}}
            <footer class="dashboard-footer">

                <div class="footer-left">
                    <span class="footer-copyright">
                        © {{ date('Y') }}
                    </span>

                    <strong>Masjid Al-Mujahidin</strong>
                </div>

                <div class="footer-right">
                    <span>Sistem Informasi Manajemen Masjid</span>

                    <span class="footer-divider"></span>

                    <span>Admin Panel</span>
                </div>

            </footer>

        </div>

    </main>

</div>


{{-- TOAST NOTIFICATION --}}
<div class="toast-message" id="toastMessage">
    <i class="fa-solid fa-circle-info"></i>
    <span></span>
</div>


{{-- ADMIN JAVASCRIPT --}}
<script src="{{ asset('assets/js/admin.js') }}"></script>

@stack('scripts')

</body>
</html>
