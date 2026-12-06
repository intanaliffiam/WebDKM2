
@extends('layouts.pengunjung')

@section('title', 'Pengurus Masjid')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/pengurus-publik.css') }}">
@endpush

@section('content')

<section class="pengurus-publik-section">
    <div class="pengurus-publik-container">

        <div class="pengurus-publik-heading">
            <span class="pengurus-publik-label">PROFIL MASJID</span>

            <h1>Pengurus Masjid</h1>

            <p>
                Mengenal jajaran pengurus yang bertugas mengelola
                dan memakmurkan Masjid Al-Mujahiddin.
            </p>
        </div>

        @if($profil && $profil->nama_masjid)
            <div class="pengurus-nama-masjid">
                <i class="fas fa-mosque"></i>
                {{ $profil->nama_masjid }}
            </div>
        @endif

        @if($daftarPengurus->isNotEmpty())

            <div class="pengurus-publik-grid">

                @foreach($daftarPengurus as $pengurus)

                    <article class="pengurus-publik-card">

                        <div class="pengurus-publik-foto">

                            @if($pengurus->foto)
                                <img
                                    src="{{ asset('storage/' . $pengurus->foto) }}"
                                    alt="{{ $pengurus->nama }}"
                                >
                            @else
                                <div class="pengurus-foto-placeholder">
                                    <i class="fas fa-user"></i>
                                </div>
                            @endif

                        </div>

                        <div class="pengurus-publik-info">

                            <span class="pengurus-jabatan">
                                {{ $pengurus->jabatan }}
                            </span>

                            <h3>{{ $pengurus->nama }}</h3>

                            @if($pengurus->periode)
                                <p>
                                    Periode {{ $pengurus->periode }}
                                </p>
                            @endif

                        </div>

                    </article>

                @endforeach

            </div>

        @else

            <div class="pengurus-kosong">
                <i class="fas fa-users"></i>

                <h3>Data Pengurus Belum Tersedia</h3>

                <p>
                    Informasi susunan pengurus masjid akan ditampilkan
                    setelah data ditambahkan oleh Admin.
                </p>
            </div>

        @endif

        {{-- KEMBALI KE BERANDA --}}
        <div class="pengurus-kembali">

            <a href="{{ url('/#pusat-informasi') }}">
                <i class="fas fa-arrow-left"></i>
                Kembali ke Pusat Informasi
            </a>

        </div>

    </div>
</section>

@endsection
