
@extends('layouts.pengunjung')

@section('title', $kegiatan->judul . ' | Kegiatan Masjid')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/detail-kegiatan.css') }}">
@endpush

@section('content')

<section class="detail-kegiatan-section">
    <div class="detail-container">

        <a href="{{ route('pengunjung.kegiatan-galeri', ['tab' => 'kegiatan']) }}"
           class="detail-back">
            <i class="fa-solid fa-arrow-left"></i>
            Kembali ke Kegiatan & Galeri
        </a>

        <div class="detail-header">

            <span class="detail-category">
                {{ $kegiatan->kategori ?: 'Kegiatan Masjid' }}
            </span>

            <h1>{{ $kegiatan->judul }}</h1>

            <div class="detail-date">
                <i class="fa-regular fa-calendar"></i>
                {{ $kegiatan->tanggal?->translatedFormat('d F Y') ?? '-' }}
            </div>

        </div>

        <div class="detail-description">
            {{ $kegiatan->deskripsi }}
        </div>

        <h2 class="detail-gallery-title">
            Dokumentasi Kegiatan
        </h2>

        @if($kegiatan->galleries->isNotEmpty())

            <div class="detail-gallery-grid">

                @foreach($kegiatan->galleries as $foto)

                    <div class="detail-gallery-item">

                        <img
                            src="{{ asset('storage/' . $foto->gambar) }}"
                            alt="{{ $foto->judul ?: $kegiatan->judul }}"
                            loading="lazy"
                        >

                        <div class="detail-gallery-caption">
                            {{ $foto->judul ?: $kegiatan->judul }}
                        </div>

                    </div>

                @endforeach

            </div>

        @else

            <div class="detail-empty">
                <i class="fa-regular fa-images fa-2x"></i>
                <p>Belum ada dokumentasi foto untuk kegiatan ini.</p>
            </div>

        @endif

    </div>
</section>

@endsection
