
@extends('layouts.pengunjung')

@section('title', 'Pusat Informasi | Masjid Al-Mujahiddin')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/pusat-informasi.css') }}">
@endpush

@section('content')

<section class="pusat-info-section">
    <div class="pusat-info-container">

        <div class="pusat-info-heading">
            <span class="pusat-info-label">INFORMASI MASJID</span>

            <h1>Pusat Informasi</h1>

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


            {{-- INFORMASI DONASI --}}
            <a href="{{ route('pengunjung.donasi') }}"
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
