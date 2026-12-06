
@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard')

@section('content')

<div class="dashboard-container">

    {{-- WELCOME SECTION --}}
    <section class="welcome-section">
        <div class="welcome-content">

            <span class="welcome-label">
                <i class="fa-solid fa-sun"></i>
                PANEL PENGELOLA WEBSITE
            </span>

            <h1>
                Selamat Datang, {{ Auth::user()->name }}!
            </h1>

            <p>
                Kelola informasi dan konten digital Masjid Al-Mujahidin
                dengan mudah melalui halaman administrator.
            </p>

        </div>

        <div class="welcome-decoration">
            <i class="fa-solid fa-mosque"></i>
            <span>Masjid Al-Mujahidin</span>
        </div>
    </section>


    {{-- SECTION HEADING --}}
    <section class="section-heading">
        <div>
            <h2>Ringkasan Website</h2>
            <p>Gambaran umum pengelolaan konten masjid.</p>
        </div>

        <span class="status-badge">
            <span class="status-dot"></span>
            Sistem aktif
        </span>
    </section>


    {{-- STATISTICS --}}
    <section class="stats-grid">

        {{-- TOTAL ARTIKEL --}}
        <article class="stat-card">
            <div class="stat-top">
                <div class="stat-icon green">
                    <i class="fa-solid fa-newspaper"></i>
                </div>
                <span class="stat-caption">Konten</span>
            </div>

            <h3>{{ number_format($totalArtikel, 0, ',', '.') }}</h3>
            <p>Total Artikel</p>
            <span class="stat-note">Artikel tersimpan dalam database</span>
        </article>


        {{-- TOTAL KEGIATAN --}}
        <article class="stat-card">
            <div class="stat-top">
                <div class="stat-icon gold">
                    <i class="fa-solid fa-calendar-check"></i>
                </div>
                <span class="stat-caption">Agenda</span>
            </div>

            <h3>{{ number_format($totalKegiatan, 0, ',', '.') }}</h3>
            <p>Total Kegiatan</p>
            <span class="stat-note">Kegiatan masjid terdaftar</span>
        </article>


        {{-- TOTAL FOTO GALERI --}}
        <article class="stat-card">
            <div class="stat-top">
                <div class="stat-icon blue">
                    <i class="fa-regular fa-images"></i>
                </div>
                <span class="stat-caption">Media</span>
            </div>

            <h3>{{ number_format($totalFotoGaleri, 0, ',', '.') }}</h3>
            <p>Total Foto Galeri</p>
            <span class="stat-note">Dokumentasi kegiatan masjid</span>
        </article>


        {{-- INFORMASI DONASI --}}
        <article class="stat-card">
            <div class="stat-top">
                <div class="stat-icon purple">
                    <i class="fa-solid fa-hand-holding-heart"></i>
                </div>
                <span class="stat-caption">Informasi</span>
            </div>

            <h3 class="stat-text-value">
                {{ $informasiDonasi ? 'Aktif' : 'Belum Diatur' }}
            </h3>

            <p>Informasi Donasi</p>
            <span class="stat-note">
                Status informasi donasi masjid
            </span>
        </article>

    </section>


    {{-- CONTENT GRID --}}
    <section class="content-grid">

        {{-- AKTIVITAS TERBARU --}}
        <div class="panel activity-panel">

            <div class="panel-heading">
                <div>
                    <h2>Aktivitas Terbaru</h2>
                    <p>Informasi aktivitas pengelolaan website.</p>
                </div>

                <span class="panel-icon">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </span>
            </div>


            @forelse($aktivitasTerbaru as $aktivitas)

                <div class="activity-item">

                    <div class="activity-icon">
                        @if($aktivitas->method === 'POST')
                            <i class="fa-solid fa-plus"></i>
                        @elseif($aktivitas->method === 'DELETE')
                            <i class="fa-solid fa-trash"></i>
                        @else
                            <i class="fa-solid fa-pen"></i>
                        @endif
                    </div>

                    <div class="activity-info">

                        <strong>
                            {{ $aktivitas->nama_pengguna ?? $aktivitas->user?->name ?? 'Pengguna' }}
                        </strong>

                        <p>
                            {{ $aktivitas->aktivitas }}
                            pada modul
                            {{ str_replace('-', ' ', ucfirst($aktivitas->modul ?? 'lainnya')) }}
                        </p>

                        <span>
                            {{ $aktivitas->created_at?->format('d M Y, H:i') }}
                            WIB
                        </span>

                    </div>

                    <span class="activity-role">
                        {{ ucfirst(str_replace('_', ' ', $aktivitas->role ?? '')) }}
                    </span>

                </div>

            @empty

                <div class="empty-state">

                    <div class="empty-icon">
                        <i class="fa-regular fa-clipboard"></i>
                    </div>

                    <h3>Belum Ada Aktivitas</h3>

                    <p>
                        Aktivitas pengelolaan akan ditampilkan di sini
                        setelah pengguna melakukan perubahan data.
                    </p>

                </div>

            @endforelse

        </div>


        {{-- AKSES CEPAT --}}
        <div class="panel quick-panel">

            <div class="panel-heading">
                <div>
                    <h2>Akses Cepat</h2>
                    <p>Pilih bagian yang ingin dikelola.</p>
                </div>

                <span class="panel-icon">
                    <i class="fa-solid fa-bolt"></i>
                </span>
            </div>


            <div class="quick-links">

                {{-- PROFIL MASJID --}}
                <a href="{{ route('admin.profil.index') }}" class="quick-link">

                    <span class="quick-icon green">
                        <i class="fa-solid fa-mosque"></i>
                    </span>

                    <span>
                        <strong>Profil Masjid</strong>
                        <small>Informasi identitas masjid</small>
                    </span>

                    <i class="fa-solid fa-chevron-right"></i>
                </a>


                {{-- ARTIKEL --}}
                <a href="{{ route('admin.artikel.index') }}" class="quick-link">

                    <span class="quick-icon gold">
                        <i class="fa-solid fa-newspaper"></i>
                    </span>

                    <span>
                        <strong>Kelola Artikel</strong>
                        <small>Berita dan informasi masjid</small>
                    </span>

                    <i class="fa-solid fa-chevron-right"></i>
                </a>


                {{-- KEGIATAN DAN GALERI --}}
                <a href="{{ route('admin.kegiatan-galeri.index') }}" class="quick-link">

                    <span class="quick-icon blue">
                        <i class="fa-solid fa-calendar-days"></i>
                    </span>

                    <span>
                        <strong>Kelola Kegiatan</strong>
                        <small>Agenda dan galeri masjid</small>
                    </span>

                    <i class="fa-solid fa-chevron-right"></i>
                </a>


                {{-- PENGURUS --}}
                <a href="{{ route('admin.pengurus.index') }}" class="quick-link">

                    <span class="quick-icon purple">
                        <i class="fa-solid fa-users"></i>
                    </span>

                    <span>
                        <strong>Data Pengurus</strong>
                        <small>Struktur organisasi masjid</small>
                    </span>

                    <i class="fa-solid fa-chevron-right"></i>
                </a>


                {{-- INFORMASI DONASI --}}
                <a href="{{ route('admin.informasi-donasi.index') }}" class="quick-link">

                    <span class="quick-icon green">
                        <i class="fa-solid fa-hand-holding-heart"></i>
                    </span>

                    <span>
                        <strong>Informasi Donasi</strong>
                        <small>Kelola informasi dan rekening donasi</small>
                    </span>

                    <i class="fa-solid fa-chevron-right"></i>
                </a>


                {{-- KONTAK --}}
                <a href="{{ route('admin.kontak.index') }}" class="quick-link">

                    <span class="quick-icon gold">
                        <i class="fa-solid fa-address-book"></i>
                    </span>

                    <span>
                        <strong>Kontak Masjid</strong>
                        <small>Alamat dan informasi kontak</small>
                    </span>

                    <i class="fa-solid fa-chevron-right"></i>
                </a>

            </div>

        </div>

    </section>

</div>

@endsection
