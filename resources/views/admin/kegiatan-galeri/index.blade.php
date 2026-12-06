
@extends('layouts.admin')

@section('title', 'Kegiatan & Galeri')
@section('page-title', 'Kegiatan & Galeri')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/admin-kegiatan-galeri.css') }}">
@endpush

@section('content')
<div class="kg-wrapper">

    {{-- HEADER --}}
    <div class="kg-heading">
        <div class="kg-heading-info">
            <span class="kg-eyebrow">MANAJEMEN DOKUMENTASI</span>
            <h2>Kegiatan & Galeri Masjid</h2>
            <p>Kelola kegiatan dan dokumentasi foto Masjid Al-Mujahidin.</p>
        </div>

        <a href="{{ route('admin.kegiatan-galeri.create') }}"
           class="kg-btn kg-btn-primary">
            <i class="fa-solid fa-plus"></i>
            Tambah Kegiatan
        </a>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="kg-alert kg-alert-success">
            <i class="fa-solid fa-circle-check"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="kg-alert kg-alert-danger">
            <i class="fa-solid fa-circle-exclamation"></i>
            <div>
                <strong>Terjadi kesalahan:</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    {{-- STATISTIK --}}
    <section class="kg-stats">

        <div class="kg-stat">
            <div class="kg-stat-icon green">
                <i class="fa-solid fa-calendar-days"></i>
            </div>
            <div class="kg-stat-info">
                <small>Total Kegiatan</small>
                <strong>{{ $totalKegiatan }}</strong>
            </div>
        </div>

        <div class="kg-stat">
            <div class="kg-stat-icon gold">
                <i class="fa-solid fa-images"></i>
            </div>
            <div class="kg-stat-info">
                <small>Total Dokumentasi Foto</small>
                <strong>{{ $totalFoto }}</strong>
            </div>
        </div>

    </section>

    {{-- DAFTAR KEGIATAN --}}
    <section class="kg-section">

        <div class="kg-section-header">
            <div>
                <h3>Daftar Kegiatan</h3>
                <p>Seluruh kegiatan beserta dokumentasi fotonya.</p>
            </div>

            <span class="kg-count">
                {{ $kegiatans->count() }} Kegiatan
            </span>
        </div>

        <div class="kg-grid">

            @forelse($kegiatans as $kegiatan)

                <article class="kg-card">

                    {{-- FOTO --}}
                    <div class="kg-cover">

                        @if($kegiatan->galleries->first())
                            <img
                                src="{{ asset('storage/' . $kegiatan->galleries->first()->gambar) }}"
                                alt="{{ $kegiatan->judul }}"
                                loading="lazy"
                            >
                        @else
                            <div class="kg-no-image">
                                <i class="fa-regular fa-image"></i>
                                <span>Belum ada dokumentasi</span>
                            </div>
                        @endif

                        <span class="kg-photo-count">
                            <i class="fa-regular fa-images"></i>
                            {{ $kegiatan->galleries->count() }} Foto
                        </span>

                    </div>

                    {{-- INFORMASI --}}
                    <div class="kg-card-body">

                        <span class="kg-category">
                            {{ $kegiatan->kategori ?: 'Tanpa Kategori' }}
                        </span>

                        <h4>{{ $kegiatan->judul }}</h4>

                        <p class="kg-description">
                            {{ $kegiatan->deskripsi ?: 'Belum ada deskripsi kegiatan.' }}
                        </p>

                        <div class="kg-date">
                            <i class="fa-regular fa-calendar"></i>
                            {{ $kegiatan->tanggal?->format('d F Y') ?? '-' }}
                        </div>

                        {{-- TOMBOL AKSI --}}
                        <div class="kg-card-actions">

                            <a href="{{ route('admin.kegiatan-galeri.edit', $kegiatan->id) }}"
                               class="kg-action kg-edit">
                                <i class="fa-solid fa-pen"></i>
                                Edit
                            </a>

                            <form
                                action="{{ route('admin.kegiatan-galeri.destroy', $kegiatan->id) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus kegiatan beserta seluruh foto dokumentasinya?')"
                            >
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="kg-action kg-delete">
                                    <i class="fa-solid fa-trash"></i>
                                    Hapus
                                </button>
                            </form>

                        </div>

                    </div>
                </article>

            @empty

                <div class="kg-empty">
                    <div class="kg-empty-icon">
                        <i class="fa-regular fa-images"></i>
                    </div>

                    <h4>Belum Ada Kegiatan</h4>
                    <p>
                        Belum ada kegiatan yang ditambahkan.
                        Silakan tambahkan kegiatan dan dokumentasi foto masjid.
                    </p>

                    <a href="{{ route('admin.kegiatan-galeri.create') }}"
                       class="kg-btn kg-btn-primary">
                        <i class="fa-solid fa-plus"></i>
                        Tambah Kegiatan Pertama
                    </a>
                </div>

            @endforelse

        </div>
    </section>

</div>
@endsection
