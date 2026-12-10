
@extends('layouts.pengunjung')

@section('title', $artikel->judul . ' | Masjid Al-Mujahidin')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/detail-artikel.css') }}">
@endpush

@section('content')

<section class="detail-hero">
    <div class="detail-hero-overlay"></div>

    <div class="detail-hero-content">
        <span class="detail-breadcrumb">
            <a href="{{ url('/') }}">Beranda</a>
            <i class="fa-solid fa-chevron-right"></i>
            <a href="{{ route('pengunjung.artikel') }}">Artikel</a>
            <i class="fa-solid fa-chevron-right"></i>
            Detail
        </span>

        <span class="detail-category">
            {{ $artikel->kategori ?: 'Artikel Islami' }}
        </span>

        <h1>{{ $artikel->judul }}</h1>

        <div class="detail-meta">
            <span>
                <i class="fa-regular fa-user"></i>
                {{ $artikel->penulis ?: 'Admin Masjid' }}
            </span>

            <span>
                <i class="fa-regular fa-calendar"></i>
                {{ \Carbon\Carbon::parse($artikel->tanggal_terbit)->translatedFormat('d F Y') }}
            </span>
        </div>
    </div>
</section>


<section class="detail-container">

    <div class="detail-layout">

        {{-- ISI ARTIKEL --}}
        <article class="detail-main">

            <a href="{{ route('pengunjung.artikel') }}"
               class="detail-back">
                <i class="fa-solid fa-arrow-left"></i>
                Kembali ke Artikel
            </a>

            @if($artikel->gambar)
                <div class="detail-main-image">
                    <img
                        src="{{ asset('storage/' . $artikel->gambar) }}"
                        alt="{{ $artikel->judul }}"
                    >
                </div>
            @endif

            <div class="detail-article-info">
                <span>
                    <i class="fa-solid fa-folder-open"></i>
                    {{ $artikel->kategori ?: 'Artikel Islami' }}
                </span>

                <span>
                    <i class="fa-regular fa-calendar"></i>
                    {{ \Carbon\Carbon::parse($artikel->tanggal_terbit)->translatedFormat('d F Y') }}
                </span>
            </div>

            <h2 class="detail-title">
                {{ $artikel->judul }}
            </h2>

            <div class="detail-author">
                <div class="detail-author-icon">
                    <i class="fa-solid fa-user"></i>
                </div>

                <div>
                    <strong>
                        {{ $artikel->penulis ?: 'Admin Masjid' }}
                    </strong>
                    <small>Penulis Artikel</small>
                </div>
            </div>

            <div class="detail-content">
                {!! nl2br(e($artikel->isi)) !!}
            </div>


            {{-- BAGIKAN ARTIKEL --}}
            <div class="detail-share">
                <strong>Bagikan Artikel:</strong>

                <a
                    href="https://wa.me/?text={{ urlencode($artikel->judul . ' - ' . url()->current()) }}"
                    target="_blank"
                    rel="noopener"
                    aria-label="Bagikan ke WhatsApp"
                >
                    <i class="fa-brands fa-whatsapp"></i>
                </a>

                <button
                    type="button"
                    onclick="salinLinkArtikel()"
                    aria-label="Salin tautan artikel"
                >
                    <i class="fa-solid fa-link"></i>
                </button>
            </div>

        </article>


        {{-- SIDEBAR --}}
        <aside class="detail-sidebar">

            <div class="detail-sidebar-box">

                <h3>
                    <span></span>
                    Artikel Terkait
                </h3>

                @forelse($artikelTerkait as $item)

                    <a
                        href="{{ route('pengunjung.artikel.detail', $item->id) }}"
                        class="detail-related"
                    >

                        @if($item->gambar)
                            <img
                                src="{{ asset('storage/' . $item->gambar) }}"
                                alt="{{ $item->judul }}"
                            >
                        @else
                            <div class="detail-related-placeholder">
                                <i class="fa-solid fa-book-open"></i>
                            </div>
                        @endif

                        <div>
                            <small>
                                {{ \Carbon\Carbon::parse($item->tanggal_terbit)->translatedFormat('d M Y') }}
                            </small>

                            <h4>{{ $item->judul }}</h4>
                        </div>

                    </a>

                @empty

                    <p class="detail-no-related">
                        Belum ada artikel terkait.
                    </p>

                @endforelse

            </div>


            <div class="detail-sidebar-cta">
                <i class="fa-solid fa-mosque"></i>

                <h3>Masjid Al-Mujahidin</h3>

                <p>
                    Mari bersama memakmurkan masjid dan
                    menyebarkan kebaikan kepada sesama.
                </p>

                <a href="{{ route('pengunjung.artikel') }}">
                    Artikel Lainnya
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>

        </aside>

    </div>

</section>


{{-- SCRIPT SALIN LINK --}}
@push('scripts')
<script>
function salinLinkArtikel() {
    navigator.clipboard.writeText(window.location.href)
        .then(() => alert('Link artikel berhasil disalin!'))
        .catch(() => alert('Tidak dapat menyalin link.'));
}
</script>
@endpush

@endsection
