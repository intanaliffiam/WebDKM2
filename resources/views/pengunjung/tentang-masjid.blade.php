
@extends('layouts.pengunjung')

@section('title', 'Tentang Masjid | Masjid Al-Mujahiddin')

@section('content')

{{-- HERO HALAMAN --}}
<section class="about-detail-hero">
    <div class="public-container">
        <span class="about-detail-eyebrow">
            <i class="fa-solid fa-mosque"></i>
            MENGENAL LEBIH DEKAT
        </span>

        <h1>Tentang {{ $profil->nama_masjid ?? 'Masjid Al-Mujahiddin' }}</h1>

        <p>
            Mengenal sejarah, visi, dan misi masjid sebagai pusat
            ibadah, pendidikan, serta kebersamaan umat.
        </p>

        <a href="{{ url('/') }}" class="about-detail-back">
            <i class="fa-solid fa-arrow-left"></i>
            Kembali ke Beranda
        </a>
    </div>
</section>


{{-- SEJARAH MASJID --}}
<section class="about-detail-section">
    <div class="public-container">

        <div class="about-detail-history">

            <div class="about-detail-image">
                @if(!empty($profil?->foto_masjid))
                    <img
                        src="{{ asset('storage/' . $profil->foto_masjid) }}"
                        alt="Foto {{ $profil->nama_masjid ?? 'Masjid Al-Mujahiddin' }}"
                    >
                @else
                    <div class="about-detail-image-placeholder">
                        <i class="fa-solid fa-mosque"></i>
                        <span>Foto Masjid</span>
                    </div>
                @endif
            </div>

            <div class="about-detail-text">
                <span class="about-detail-label">
                    PERJALANAN DAN SEJARAH
                </span>

                <h2>Sejarah Masjid</h2>

                <div class="about-detail-description">
                    @if(!empty($profil?->sejarah))
                        {!! nl2br(e($profil->sejarah)) !!}
                    @else
                        <p>Informasi sejarah masjid belum tersedia.</p>
                    @endif
                </div>
            </div>

        </div>

    </div>
</section>


{{-- VISI DAN MISI --}}
<section class="about-detail-vision-section">
    <div class="public-container">

        <div class="about-detail-heading">
            <span class="about-detail-label">ARAH DAN TUJUAN</span>
            <h2>Visi dan Misi Masjid</h2>
            <p>
                Landasan dan langkah yang menjadi pedoman
                dalam memakmurkan masjid.
            </p>
        </div>

        <div class="about-detail-vision-grid">

            <article class="about-detail-vision-card">
                <div class="about-detail-icon">
                    <i class="fa-solid fa-eye"></i>
                </div>

                <span>ARAH DAN CITA-CITA</span>
                <h3>Visi Masjid</h3>

                <div class="about-detail-description">
                    @if(!empty($profil?->visi))
                        {!! nl2br(e($profil->visi)) !!}
                    @else
                        Visi masjid belum ditambahkan.
                    @endif
                </div>
            </article>


            <article class="about-detail-vision-card">
                <div class="about-detail-icon">
                    <i class="fa-solid fa-bullseye"></i>
                </div>

                <span>LANGKAH DAN PELAKSANAAN</span>
                <h3>Misi Masjid</h3>

                <div class="about-detail-description">
                    @if(!empty($profil?->misi))
                        {!! nl2br(e($profil->misi)) !!}
                    @else
                        Misi masjid belum ditambahkan.
                    @endif
                </div>
            </article>

        </div>

    </div>
</section>

@endsection
