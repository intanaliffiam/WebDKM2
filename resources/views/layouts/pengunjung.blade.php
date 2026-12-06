
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Website resmi Masjid Al-Mujahiddin">

    <title>@yield('title', 'Masjid Al-Mujahiddin')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <link rel="stylesheet" href="{{ asset('assets/css/pengunjung.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/pusat-informasi.css') }}">

    @stack('styles')
</head>

<body>

@php
    $kontak = $kontak ?? \App\Models\Kontak::first();
@endphp

{{-- TOPBAR --}}
<div class="public-topbar">
    <div class="public-container topbar-inner">

        <div class="topbar-contact">

            @if(!empty($kontak?->email))
                <span>
                    <i class="fa-regular fa-envelope"></i>
                    {{ $kontak->email }}
                </span>
            @endif

            @if(!empty($kontak?->alamat))
                <span>
                    <i class="fa-solid fa-location-dot"></i>
                    {{ $kontak->alamat }}
                </span>
            @endif

            @if(!empty($kontak?->nomor_telepon))
                <span>
                    <i class="fa-solid fa-phone"></i>
                    {{ $kontak->nomor_telepon }}
                </span>
            @endif

        </div>

        <div class="topbar-social">

            @if(!empty($kontak?->facebook))
                <a href="{{ $kontak->facebook }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
                    <i class="fa-brands fa-facebook-f"></i>
                </a>
            @endif

        </div>

    </div>
</div>


{{-- NAVBAR --}}
<header class="public-header">

    <div class="public-container navbar-inner">

        <a href="{{ url('/') }}" class="public-brand">

            <div class="brand-logo">
                <i class="fa-solid fa-moon"></i>
                <span class="brand-logo-line"></span>
            </div>

            <div class="brand-text">
                <strong>Masjid Al-Mujahiddin</strong>
                <small>SISTEM INFORMASI DKM</small>
            </div>

        </a>

        <button
            class="mobile-menu-button"
            id="mobileMenuButton"
            type="button"
            aria-label="Buka menu"
        >
            <i class="fa-solid fa-bars"></i>
        </button>

        <nav class="public-nav" id="publicNav">

            <a href="{{ url('/') }}" data-section="beranda">
                Beranda
            </a>

            <a href="{{ url('/#jadwal-salat') }}" data-section="jadwal-salat">
                Jadwal Salat
            </a>

            <a href="{{ url('/#tentang') }}" data-section="tentang">
                Tentang Kami
            </a>

            <a href="{{ url('/#kegiatan') }}" data-section="kegiatan">
                Kegiatan & Galeri
            </a>

            <a href="{{ url('/#artikel') }}" data-section="artikel">
                Artikel
            </a>

            <a
                href="{{ url('/#pusat-informasi') }}"
                data-section="pusat-informasi"
                class="{{ request()->is('pengurus', 'pusat-informasi', 'laporan-keuangan', 'donasi', 'kontak') ? 'active' : '' }}"
            >
                Pusat Informasi
            </a>

        </nav>

        <div class="navbar-action">
            <a href="{{ url('/#pusat-informasi') }}" class="btn-donasi">
                Donasi Sekarang
            </a>
        </div>

    </div>

</header>


{{-- KONTEN HALAMAN --}}
<main class="public-main">
    @yield('content')
</main>



<footer class="public-footer">
    <div class="public-container footer-grid">

        {{-- IDENTITAS MASJID --}}
        <div class="footer-brand">
            <a href="{{ url('/') }}" class="public-brand footer-brand-logo">
                <div class="brand-logo">
                    <i class="fa-solid fa-moon"></i>
                    <span class="brand-logo-line"></span>
                </div>

                <div class="brand-text">
                    <strong>Masjid Al-Mujahiddin</strong>
                    <small>SISTEM INFORMASI DKM</small>
                </div>
            </a>

            <p>
                Pusat ibadah, pendidikan, dan kebersamaan umat
                yang amanah, ramah, serta terbuka untuk semua.
            </p>

            <div class="footer-social">
                @if(!empty($kontak?->facebook))
                    <a href="{{ $kontak->facebook }}" target="_blank"
                       rel="noopener noreferrer" aria-label="Facebook">
                        <i class="fa-brands fa-facebook-f"></i>
                    </a>
                @endif

                @if(!empty($kontak?->instagram))
                    <a href="{{ $kontak->instagram }}" target="_blank"
                       rel="noopener noreferrer" aria-label="Instagram">
                        <i class="fa-brands fa-instagram"></i>
                    </a>
                @endif

                @if(!empty($kontak?->youtube))
                    <a href="{{ $kontak->youtube }}" target="_blank"
                       rel="noopener noreferrer" aria-label="YouTube">
                        <i class="fa-brands fa-youtube"></i>
                    </a>
                @endif
            </div>
        </div>

        {{-- MENU CEPAT --}}
        <div class="footer-navigation">
            <h4>Menu Cepat</h4>
            <a href="{{ url('/') }}">Beranda</a>
            <a href="{{ url('/#tentang') }}">Tentang Kami</a>
            <a href="{{ url('/#jadwal-salat') }}">Jadwal Salat</a>
            <a href="{{ url('/#kegiatan') }}">Kegiatan & Galeri</a>
            <a href="{{ url('/#artikel') }}">Artikel Islami</a>
        </div>

        {{-- INFORMASI --}}
        <div class="footer-navigation">
            <h4>Informasi</h4>
            <a href="{{ url('/pengurus') }}">Pengurus Masjid</a>
            <a href="{{ url('/#pusat-informasi') }}">Pusat Informasi</a>
            <a href="{{ url('/donasi') }}">Informasi Donasi</a>
            <a href="{{ url('/kontak') }}">Hubungi Kami</a>
        </div>

        {{-- HUBUNGI KAMI --}}
        <div class="footer-contact">
            <h4>Kontak</h4>

            @if(!empty($kontak?->alamat))
                <p>
                    <i class="fa-solid fa-location-dot"></i>
                    <span>{{ $kontak->alamat }}</span>
                </p>
            @endif

            @if(!empty($kontak?->nomor_telepon))
                <a class="footer-contact-link"
                   href="tel:{{ preg_replace('/[^0-9+]/', '', $kontak->nomor_telepon) }}">
                    <i class="fa-solid fa-phone"></i>
                    <span>{{ $kontak->nomor_telepon }}</span>
                </a>
            @endif

            @if(!empty($kontak?->email))
                <a class="footer-contact-link"
                   href="mailto:{{ $kontak->email }}">
                    <i class="fa-regular fa-envelope"></i>
                    <span>{{ $kontak->email }}</span>
                </a>
            @endif

            @if(!empty($kontak?->facebook))
                <a class="footer-contact-link"
                   href="{{ $kontak->facebook }}"
                   target="_blank" rel="noopener noreferrer">
                    <i class="fa-brands fa-facebook-f"></i>
                    <span>Facebook Masjid</span>
                </a>
            @endif
        </div>

        {{-- LOKASI PETA --}}
        <div class="footer-map">
            <h4>Lokasi Peta</h4>

            @if(!empty($kontak?->google_maps))
                <div class="footer-map-frame">
                    <iframe
                        src="{{ $kontak->google_maps }}"
                        title="Lokasi Masjid Al-Mujahiddin"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        allowfullscreen>
                    </iframe>
                </div>

                <a href="{{ $kontak->google_maps }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="footer-map-link">
                    <i class="fa-solid fa-map-location-dot"></i>
                    Lihat Lokasi
                </a>
            @else
                <div class="footer-map-empty">
                    <i class="fa-solid fa-map-location-dot"></i>
                    <p>Lokasi peta belum tersedia.</p>
                </div>
            @endif
        </div>

    </div>

    <div class="footer-bottom">
        <div class="public-container">
            © {{ date('Y') }} Masjid Al-Mujahiddin.
            Seluruh hak cipta dilindungi.
        </div>
    </div>
</footer>


{{-- JAVASCRIPT --}}
<script src="{{ asset('assets/js/pengunjung.js') }}"></script>

@stack('scripts')

</body>
</html>
