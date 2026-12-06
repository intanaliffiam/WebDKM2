
@extends('layouts.pengunjung')

@section('title', 'Kontak Masjid')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/kontak-publik.css') }}">
@endpush

@section('content')

<section class="kontak-publik-section">
    <div class="kontak-publik-container">

        <div class="kontak-publik-heading">
            <span class="kontak-publik-label">HUBUNGI KAMI</span>

            <h1>Kontak Masjid</h1>

            <p>
                Silakan hubungi kami melalui informasi kontak berikut
                untuk mendapatkan informasi lebih lanjut mengenai
                Masjid Al-Mujahiddin.
            </p>
        </div>

        <div class="kontak-publik-intro">
            <div class="kontak-intro-icon">
                <i class="fas fa-mosque"></i>
            </div>

            <div>
                <h2>{{ $kontak->nama_masjid ?? 'Masjid Al-Mujahiddin' }}</h2>
                <p>
                    Kami siap menerima pertanyaan, saran, dan informasi
                    dari jamaah maupun masyarakat.
                </p>
            </div>
        </div>

        <div class="kontak-publik-grid">

            {{-- ALAMAT --}}
            <article class="kontak-publik-card">
                <div class="kontak-card-icon">
                    <i class="fas fa-map-marker-alt"></i>
                </div>

                <div class="kontak-card-content">
                    <span>LOKASI MASJID</span>
                    <h3>Alamat</h3>

                    <p>
                        {{ $kontak->alamat ?? 'Informasi alamat belum tersedia.' }}
                    </p>
                </div>
            </article>

            {{-- NOMOR TELEPON --}}
            <article class="kontak-publik-card">
                <div class="kontak-card-icon">
                    <i class="fas fa-phone-alt"></i>
                </div>

                <div class="kontak-card-content">
                    <span>HUBUNGI KAMI</span>
                    <h3>Nomor Telepon</h3>

                    @if($kontak && $kontak->nomor_telepon)
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $kontak->nomor_telepon) }}">
                            {{ $kontak->nomor_telepon }}
                        </a>
                    @else
                        <p>Nomor telepon belum tersedia.</p>
                    @endif
                </div>
            </article>

            {{-- EMAIL --}}
            <article class="kontak-publik-card">
                <div class="kontak-card-icon">
                    <i class="fas fa-envelope"></i>
                </div>

                <div class="kontak-card-content">
                    <span>EMAIL RESMI</span>
                    <h3>Email</h3>

                    @if($kontak && $kontak->email)
                        <a href="mailto:{{ $kontak->email }}">
                            {{ $kontak->email }}
                        </a>
                    @else
                        <p>Email belum tersedia.</p>
                    @endif
                </div>
            </article>

            {{-- FACEBOOK --}}
            <article class="kontak-publik-card">
                <div class="kontak-card-icon">
                    <i class="fab fa-facebook-f"></i>
                </div>

                <div class="kontak-card-content">
                    <span>MEDIA SOSIAL</span>
                    <h3>Facebook</h3>

                    @if($kontak && $kontak->facebook)
                        <a href="{{ $kontak->facebook }}"
                           target="_blank"
                           rel="noopener noreferrer">
                            Kunjungi Facebook
                            <i class="fas fa-external-link-alt"></i>
                        </a>
                    @else
                        <p>Halaman Facebook belum tersedia.</p>
                    @endif
                </div>
            </article>

        </div>

        {{-- KEMBALI KE PUSAT INFORMASI --}}
        <div class="kontak-publik-kembali">
            <a href="{{ url('/#pusat-informasi') }}">
                <i class="fas fa-arrow-left"></i>
                Kembali ke Pusat Informasi
            </a>
        </div>

    </div>
</section>

@endsection
