
@extends('layouts.pengunjung')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/kegiatan-galeri-beranda.css') }}">
@endpush

@section('title', 'Beranda | Masjid Al-Mujahiddin')

@section('content')

{{-- =====================================
     01. HERO / BERANDA
===================================== --}}

<section class="hero-section" id="beranda">
    <div class="public-container hero-content">
        <div class="hero-text">

            <span class="hero-eyebrow">
                RUMAH IBADAH · RUMAH UMAT
            </span>

            <h1>
                SELAMAT DATANG DI
                <strong>
                    Masjid<br>Al-Mujahiddin
                </strong>
            </h1>

            <p>
                Pusat ibadah, pendidikan, dan kebersamaan umat.
                Tumbuh bersama dalam iman, ilmu, serta kepedulian.
            </p>

            <div class="hero-buttons">
                <a href="#tentang" class="hero-button-primary">
                    Jelajahi Masjid
                    <i class="fa-solid fa-arrow-right"></i>
                </a>

                <a href="#tentang" class="hero-button-secondary">
                    Tentang Kami
                </a>
            </div>

        </div>
    </div>
</section>


{{-- =====================================
     02. JADWAL SALAT
===================================== --}}

<section class="prayer-dashboard" id="jadwal-salat">
    <div class="public-container prayer-dashboard-grid">

        <div class="prayer-countdown-card">
            <div class="countdown-card-top">
                <div>
                    <span>MENUJU WAKTU</span>
                    <h2 id="nextPrayerName">MEMUAT...</h2>
                </div>

                <span class="countdown-date">
                    {{ now('Asia/Jakarta')->translatedFormat('d F Y') }}
                </span>
            </div>

            <div class="countdown-main">
                <strong id="prayerCountdown">--:--:--</strong>
            </div>

            <div class="countdown-hijri">
                {{ $tanggalHijriah ? $tanggalHijriah . ' H' : 'Kalender Hijriah' }}
            </div>
        </div>


        <div class="prayer-today-card">
            <div class="prayer-today-header">
                <h3>
                    <i class="fa-solid fa-clock"></i>
                    JADWAL SALAT HARI INI
                </h3>

                <span class="prayer-setting-label">
                    <i class="fa-solid fa-layer-group"></i>
                </span>
            </div>

            @php
                $prayers = [
                    'subuh' => ['Subuh', 'fa-cloud-moon'],
                    'syuruq' => ['Syuruq', 'fa-sun'],
                    'zuhur' => ['Zuhur', 'fa-sun'],
                    'asar' => ['Asar', 'fa-cloud-sun'],
                    'magrib' => ['Magrib', 'fa-moon'],
                    'isya' => ['Isya', 'fa-star'],
                ];
            @endphp

            <div class="prayer-today-list">
                @foreach($prayers as $key => $prayer)
                    <div
                        class="prayer-today-item prayer-card"
                        data-prayer="{{ $key }}"
                    >
                        <span>{{ $prayer[0] }}</span>

                        <strong class="prayer-time">
                            {{ $jadwalSalat[$key] ?? '--:--' }}
                        </strong>

                        <small class="prayer-status"></small>
                    </div>
                @endforeach
            </div>

            <div class="prayer-current-time">
                Waktu saat ini
                <strong id="digitalClock">00:00:00</strong>
                WIB
            </div>
        </div>

    </div>
</section>



{{-- =====================================
     03. TENTANG KAMI
===================================== --}}

<section class="about-section" id="tentang">
    <div class="public-container">

        <div class="about-grid">

            {{-- FOTO MASJID --}}
            <div class="about-image-wrapper">
                <div class="about-image">

                    @if(!empty($profil?->foto_masjid))
                        <img
                            src="{{ asset('storage/' . $profil->foto_masjid) }}"
                            alt="Foto {{ $profil->nama_masjid ?? 'Masjid Al-Mujahiddin' }}"
                        >
                    @else
                        <div class="about-image-placeholder">
                            <i class="fa-solid fa-mosque"></i>
                            <span>Foto Masjid</span>
                        </div>
                    @endif

                </div>

                <div class="about-image-decoration"></div>

                <div class="about-image-caption">
                    <i class="fa-solid fa-mosque"></i>

                    <div>
                        <strong>
                            {{ $profil->nama_masjid ?? 'Masjid Al-Mujahiddin' }}
                        </strong>

                        <span>
                            Rumah Ibadah dan Kebersamaan Umat
                        </span>
                    </div>
                </div>
            </div>


            {{-- INFORMASI SINGKAT MASJID --}}
            <div class="about-content">

                <span class="section-eyebrow">
                    MENGENAL LEBIH DEKAT
                </span>

                <h2 class="section-title">
                    Tentang
                    <span>
                        {{ $profil->nama_masjid ?? 'Masjid Al-Mujahiddin' }}
                    </span>
                </h2>

                <p class="about-description">
                    {{ $profil->deskripsi ?? 'Masjid menjadi pusat ibadah, pendidikan, dan kebersamaan umat.' }}
                </p>


                {{-- RINGKASAN SEJARAH --}}
                <div class="about-history">

                    <h3>
                        <i class="fa-solid fa-book-open"></i>
                        Sejarah Masjid
                    </h3>

                    <p>
                        {{ \Illuminate\Support\Str::limit(
                            strip_tags($profil->sejarah ?? 'Informasi sejarah masjid belum tersedia.'),
                            250
                        ) }}
                    </p>

                </div>


                {{-- TOMBOL MENUJU HALAMAN DETAIL --}}
                <a href="{{ route('pengunjung.tentang-masjid') }}" class="about-button">
                    Selengkapnya tentang Sejarah
                    <i class="fa-solid fa-arrow-right"></i>
                </a>

            </div>

        </div>

    </div>
</section>


{{-- =====================================
     04. KEGIATAN & GALERI
===================================== --}}

<section class="activity-section" id="kegiatan">

    <div class="public-container">

        {{-- HEADER --}}
        <div class="activity-header">
            <div class="activity-header-text">
                <span class="activity-eyebrow">AKTIVITAS MASJID</span>

                <h2>Kegiatan & Galeri</h2>

                <p>
                    Dokumentasi kegiatan, aktivitas, dan kebersamaan
                    jamaah Masjid Al-Mujahiddin.
                </p>
            </div>
        </div>

        {{-- TOMBOL LIHAT SEMUA --}}
        <div class="activity-navigation">
            <a href="{{ route('pengunjung.kegiatan-galeri') }}"
               class="activity-all-link">
                Lihat Semua Kegiatan & Galeri
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

        {{-- DAFTAR KEGIATAN --}}
        <div class="activity-media-grid" id="daftar-kegiatan">

            @forelse($kegiatans->take(3) as $kegiatan)

                <article class="activity-media-card">

                    <a href="{{ route('pengunjung.kegiatan-galeri', ['tab' => 'kegiatan']) }}"
                       class="activity-media-image">

                        @if($kegiatan->galleries->isNotEmpty())
                            <img
                                src="{{ asset('storage/' . $kegiatan->galleries->first()->gambar) }}"
                                alt="{{ $kegiatan->judul }}"
                                loading="lazy"
                            >
                        @else
                            <div class="activity-media-placeholder">
                                <i class="fa-solid fa-mosque"></i>
                            </div>
                        @endif

                        <span class="activity-media-overlay"></span>

                        <span class="activity-media-category">
                            {{ $kegiatan->kategori ?: 'Kegiatan Masjid' }}
                        </span>

                        <span class="activity-photo-count">
                            <i class="fa-regular fa-images"></i>
                            {{ $kegiatan->galleries->count() }} Foto
                        </span>

                    </a>

                    <div class="activity-media-content">

                        <span class="activity-media-date">
                            <i class="fa-regular fa-calendar"></i>
                            {{ $kegiatan->tanggal?->translatedFormat('d F Y') ?? '-' }}
                        </span>

                        <h3>
                            <a href="{{ route('pengunjung.kegiatan-galeri', ['tab' => 'kegiatan']) }}">
                                {{ $kegiatan->judul }}
                            </a>
                        </h3>

                        <p>
                            {{ \Illuminate\Support\Str::limit(
                                strip_tags($kegiatan->deskripsi),
                                105
                            ) }}
                        </p>

                    </div>

                </article>

            @empty

                <div class="activity-media-empty">
                    <i class="fa-regular fa-calendar-xmark"></i>
                    <h3>Belum Ada Kegiatan</h3>
                    <p>Informasi kegiatan masjid akan ditampilkan di sini.</p>
                </div>

            @endforelse

        </div>

    </div>

</section>


{{-- =====================================
     05. ARTIKEL TERBARU
===================================== --}}

<section class="article-section" id="artikel">

    <div class="public-container">

        {{-- HEADING ARTIKEL --}}
        <div class="article-heading">

            <div class="article-heading-text">

                <span class="section-eyebrow">
                    WAWASAN & INFORMASI
                </span>

                <h2 class="section-title">
                    Artikel <span>Terbaru</span>
                </h2>

                <p>
                    Temukan informasi, pengetahuan, dan berbagai tulisan
                    islami dari Masjid Al-Mujahiddin.
                </p>

            </div>

            {{-- TOMBOL LIHAT SELURUH ARTIKEL --}}
            <a href="{{ route('pengunjung.artikel') }}"
               class="article-view-all">

                Lihat Seluruh Artikel

                <i class="fa-solid fa-arrow-right"></i>

            </a>

        </div>


        {{-- DAFTAR ARTIKEL --}}
        <div class="article-grid">

            @forelse($artikels as $artikel)

                <article class="article-card">

                    {{-- GAMBAR ARTIKEL --}}
                    <div class="article-image">

                        @if($artikel->gambar)

                            <img
                                src="{{ asset('storage/' . $artikel->gambar) }}"
                                alt="{{ $artikel->judul }}"
                                loading="lazy"
                            >

                        @else

                            <div class="article-placeholder">
                                <i class="fa-solid fa-book-open"></i>
                                <span>Artikel Masjid</span>
                            </div>

                        @endif

                        <span class="article-category">
                            {{ $artikel->kategori ?: 'Informasi Masjid' }}
                        </span>

                    </div>


                    {{-- KONTEN ARTIKEL --}}
                    <div class="article-content">

                        <div class="article-meta">

                            <span>
                                <i class="fa-regular fa-calendar"></i>

                                {{ $artikel->tanggal_terbit?->translatedFormat('d F Y') ?? '-' }}
                            </span>

                            <span>
                                <i class="fa-regular fa-user"></i>

                                {{ $artikel->penulis ?: 'Admin Masjid' }}
                            </span>

                        </div>

                        <h3>
                            {{ $artikel->judul }}
                        </h3>

                        <p>
                            {{ \Illuminate\Support\Str::limit(
                                strip_tags($artikel->isi),
                                130
                            ) }}
                        </p>

                    </div>

                </article>

            @empty

                <div class="article-empty">

                    <i class="fa-solid fa-newspaper"></i>

                    <h3>Belum Ada Artikel</h3>

                    <p>
                        Artikel dan informasi masjid akan ditampilkan
                        di sini.
                    </p>

                </div>

            @endforelse

        </div>

    </div>

</section>


{{-- =====================================
     06. PUSAT INFORMASI
===================================== --}}

<section class="information-section" id="pusat-informasi">
    <div class="public-container">

        <div class="information-heading">
            <span class="section-eyebrow">INFORMASI MASJID</span>

            <h2 class="section-title">
                Pusat <span>Informasi</span>
            </h2>

            <p>
                Temukan berbagai informasi mengenai Masjid Al-Mujahiddin
                melalui layanan informasi berikut.
            </p>
        </div>


        <div class="pusat-info-grid">

            {{-- PENGURUS --}}
            <a href="{{ route('pengunjung.pengurus') }}"
               class="pusat-info-card">

                <div class="pusat-info-icon">
                    <i class="fas fa-users"></i>
                </div>

                <div class="pusat-info-content">
                    <h3>Pengurus Masjid</h3>

                    <p>
                        Kenali susunan pengurus dan jajaran pengelola
                        Masjid Al-Mujahiddin.
                    </p>
                </div>

                <span class="pusat-info-arrow">
                    <i class="fas fa-arrow-right"></i>
                </span>

            </a>


            {{-- LAPORAN KEUANGAN --}}
            <a href="{{ url('/laporan-keuangan') }}"
               class="pusat-info-card">

                <div class="pusat-info-icon">
                    <i class="fas fa-file-invoice-dollar"></i>
                </div>

                <div class="pusat-info-content">
                    <h3>Laporan Keuangan</h3>

                    <p>
                        Lihat ringkasan informasi keuangan masjid
                        sebagai bentuk transparansi kepada jamaah.
                    </p>
                </div>

                <span class="pusat-info-arrow">
                    <i class="fas fa-arrow-right"></i>
                </span>

            </a>


            {{-- DONASI --}}
            <a href="{{ url('/donasi') }}"
               class="pusat-info-card">

                <div class="pusat-info-icon">
                    <i class="fas fa-hand-holding-heart"></i>
                </div>

                <div class="pusat-info-content">
                    <h3>Informasi Donasi</h3>

                    <p>
                        Dapatkan informasi rekening dan cara berdonasi
                        untuk mendukung kegiatan masjid.
                    </p>
                </div>

                <span class="pusat-info-arrow">
                    <i class="fas fa-arrow-right"></i>
                </span>

            </a>


            {{-- KONTAK --}}
            <a href="{{ url('/kontak') }}"
               class="pusat-info-card">

                <div class="pusat-info-icon">
                    <i class="fas fa-address-book"></i>
                </div>

                <div class="pusat-info-content">
                    <h3>Kontak Masjid</h3>

                    <p>
                        Temukan alamat dan informasi kontak
                        untuk menghubungi pengurus masjid.
                    </p>
                </div>

                <span class="pusat-info-arrow">
                    <i class="fas fa-arrow-right"></i>
                </span>

            </a>

        </div>

    </div>
</section>


@endsection
