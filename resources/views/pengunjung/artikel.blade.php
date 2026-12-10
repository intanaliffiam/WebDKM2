
@extends('layouts.pengunjung')

@section('title', 'Artikel Islami | Masjid Al-Mujahidin')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/artikel.css') }}">
@endpush

@section('content')

<main class="artikel-page">

    {{-- =====================================
         HERO ARTIKEL
    ====================================== --}}
    <section class="artikel-hero">

        <div class="artikel-hero-overlay"></div>

        <div class="artikel-hero-content">

            <span class="artikel-eyebrow">
                <i class="fa-solid fa-book-open"></i>
                WAWASAN DAN INSPIRASI ISLAMI
            </span>

            <h1>
                Menebarkan Ilmu,<br>
                <span>Menguatkan Iman.</span>
            </h1>

            <p>
                Temukan informasi, wawasan keislaman, dan berbagai
                kabar kegiatan Masjid Al-Mujahidin dalam satu halaman.
            </p>

            <a href="#daftar-artikel" class="artikel-hero-button">
                Jelajahi Artikel
                <i class="fa-solid fa-arrow-down"></i>
            </a>

        </div>

        <div class="artikel-hero-decoration">
            <i class="fa-solid fa-mosque"></i>
        </div>

    </section>


    {{-- =====================================
         KONTEN ARTIKEL
    ====================================== --}}
    <section class="artikel-container" id="daftar-artikel">

        {{-- HEADING --}}
        <div class="artikel-heading">

            <div>
                <span class="artikel-section-label">
                    INFORMASI DAN PENGETAHUAN
                </span>

                <h2>Artikel Islami</h2>

                <p>
                    Bacaan pilihan untuk menambah pengetahuan
                    dan mempererat ukhuwah Islamiyah.
                </p>
            </div>

        </div>


        {{-- =====================================
             ARTIKEL UNGGULAN
        ====================================== --}}
        @if($artikelUnggulan)

            <section class="artikel-featured">

                <div class="featured-image">

                    @if($artikelUnggulan->gambar)

                        <img
                            src="{{ asset('storage/' . $artikelUnggulan->gambar) }}"
                            alt="{{ $artikelUnggulan->judul }}"
                        >

                    @else

                        <div class="artikel-image-placeholder">
                            <i class="fa-solid fa-book-open"></i>
                        </div>

                    @endif

                    <span class="featured-badge">
                        <i class="fa-solid fa-star"></i>
                        ARTIKEL UNGGULAN
                    </span>

                </div>


                <div class="featured-content">

                    <span class="artikel-category">
                        {{ $artikelUnggulan->kategori ?: 'Artikel Islami' }}
                    </span>

                    <h2>
                        {{ $artikelUnggulan->judul }}
                    </h2>

                    <div class="artikel-meta">

                        <span>
                            <i class="fa-regular fa-user"></i>
                            {{ $artikelUnggulan->penulis ?: 'Admin Masjid' }}
                        </span>

                        <span>
                            <i class="fa-regular fa-calendar"></i>
                            {{ \Carbon\Carbon::parse($artikelUnggulan->tanggal_terbit)->translatedFormat('d F Y') }}
                        </span>

                    </div>

                    <p>
                        {{ \Illuminate\Support\Str::limit(strip_tags($artikelUnggulan->isi), 190) }}
                    </p>

                    <a
                        href="{{ route('pengunjung.artikel.detail', $artikelUnggulan->id) }}"
                        class="featured-link"
                    >
                        Baca Selengkapnya
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>

                </div>

            </section>

        @endif


        {{-- =====================================
             MAIN CONTENT DAN SIDEBAR
        ====================================== --}}
        <div class="artikel-layout">


            {{-- =====================================
                 DAFTAR ARTIKEL
            ====================================== --}}
            <div class="artikel-main">

                <div class="artikel-list-heading" id="artikel-terbaru">

                    <div>

                        <span class="artikel-section-label">
                            UPDATE INFORMASI
                        </span>

                        <h2>Artikel Terbaru</h2>

                    </div>

                    <span class="artikel-count">
                        {{ $artikels->total() }} Artikel
                    </span>

                </div>


                {{-- PENCARIAN MOBILE --}}
                <form
                    action="{{ route('pengunjung.artikel') }}"
                    method="GET"
                    class="artikel-search-mobile"
                >

                    <input
                        type="text"
                        name="cari"
                        value="{{ request('cari') }}"
                        placeholder="Cari artikel..."
                    >

                    @if(request('kategori'))

                        <input
                            type="hidden"
                            name="kategori"
                            value="{{ request('kategori') }}"
                        >

                    @endif

                    <button type="submit" aria-label="Cari artikel">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </button>

                </form>


                {{-- =====================================
                     CARD ARTIKEL
                ====================================== --}}
                <div class="artikel-grid">

                    @forelse($artikels as $item)

                        <article class="artikel-card">

                            {{-- GAMBAR --}}
                            <a
                                href="{{ route('pengunjung.artikel.detail', $item->id) }}"
                                class="artikel-card-image"
                            >

                                @if($item->gambar)

                                    <img
                                        src="{{ asset('storage/' . $item->gambar) }}"
                                        alt="{{ $item->judul }}"
                                        loading="lazy"
                                    >

                                @else

                                    <div class="artikel-image-placeholder">
                                        <i class="fa-regular fa-image"></i>
                                    </div>

                                @endif

                                <span class="artikel-card-category">
                                    {{ $item->kategori ?: 'Umum' }}
                                </span>

                            </a>


                            {{-- INFORMASI ARTIKEL --}}
                            <div class="artikel-card-content">

                                <div class="artikel-card-date">

                                    <i class="fa-regular fa-calendar"></i>

                                    {{ \Carbon\Carbon::parse($item->tanggal_terbit)->translatedFormat('d F Y') }}

                                </div>


                                {{-- JUDUL --}}
                                <h3>

                                    <a href="{{ route('pengunjung.artikel.detail', $item->id) }}">
                                        {{ $item->judul }}
                                    </a>

                                </h3>


                                {{-- RINGKASAN --}}
                                <p>
                                    {{ \Illuminate\Support\Str::limit(strip_tags($item->isi), 125) }}
                                </p>


                                {{-- FOOTER CARD --}}
                                <div class="artikel-card-footer">

                                    <span>
                                        <i class="fa-regular fa-user"></i>
                                        {{ $item->penulis ?: 'Admin Masjid' }}
                                    </span>

                                    <a
                                        href="{{ route('pengunjung.artikel.detail', $item->id) }}"
                                        class="artikel-read-more"
                                    >
                                        Baca Selengkapnya
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </a>

                                </div>

                            </div>

                        </article>


                    @empty

                        {{-- KETIKA ARTIKEL KOSONG --}}
                        <div class="artikel-empty">

                            <i class="fa-regular fa-newspaper"></i>

                            <h3>Artikel Belum Tersedia</h3>

                            <p>

                                @if(request('cari') || request('kategori'))

                                    Tidak ditemukan artikel yang sesuai dengan pencarian.

                                @else

                                    Belum ada artikel yang diterbitkan oleh pengelola masjid.

                                @endif

                            </p>

                            @if(request('cari') || request('kategori'))

                                <a href="{{ route('pengunjung.artikel') }}">
                                    Lihat Semua Artikel
                                </a>

                            @endif

                        </div>

                    @endforelse

                </div>


                {{-- =====================================
                     PAGINATION
                ====================================== --}}
                @if($artikels->hasPages())

                    <div class="artikel-pagination">
                        {{ $artikels->links() }}
                    </div>

                @endif

            </div>



            {{-- =====================================
                 SIDEBAR
            ====================================== --}}
            <aside class="artikel-sidebar">


                {{-- PENCARIAN --}}
                <div class="sidebar-box">

                    <h3>
                        <i class="fa-solid fa-magnifying-glass"></i>
                        Cari Artikel
                    </h3>

                    <form
                        action="{{ route('pengunjung.artikel') }}"
                        method="GET"
                        class="sidebar-search"
                    >

                        <input
                            type="text"
                            name="cari"
                            value="{{ request('cari') }}"
                            placeholder="Masukkan kata kunci..."
                        >

                        @if(request('kategori'))

                            <input
                                type="hidden"
                                name="kategori"
                                value="{{ request('kategori') }}"
                            >

                        @endif

                        <button type="submit" aria-label="Cari">
                            <i class="fa-solid fa-arrow-right"></i>
                        </button>

                    </form>

                </div>



                {{-- KATEGORI --}}
                <div class="sidebar-box">

                    <h3>
                        <i class="fa-solid fa-layer-group"></i>
                        Kategori Artikel
                    </h3>

                    <ul class="kategori-list">

                        <li>

                            <a
                                href="{{ route('pengunjung.artikel') }}"
                                class="{{ !request('kategori') ? 'active' : '' }}"
                            >

                                <span>Semua Artikel</span>

                                <i class="fa-solid fa-chevron-right"></i>

                            </a>

                        </li>


                        @foreach($kategoris as $kategori)

                            <li>

                                <a
                                    href="{{ route('pengunjung.artikel', [
                                        'kategori' => $kategori,
                                        'cari' => request('cari')
                                    ]) }}"
                                    class="{{ request('kategori') == $kategori ? 'active' : '' }}"
                                >

                                    <span>{{ $kategori }}</span>

                                    <i class="fa-solid fa-chevron-right"></i>

                                </a>

                            </li>

                        @endforeach

                    </ul>

                </div>



                {{-- ARTIKEL PILIHAN --}}
                <div class="sidebar-box">

                    <h3>
                        <i class="fa-solid fa-bookmark"></i>
                        Artikel Pilihan
                    </h3>

                    <div class="sidebar-article-list">

                        @forelse($artikelPilihan as $pilihan)

                            <a
                                href="{{ route('pengunjung.artikel.detail', $pilihan->id) }}"
                                class="sidebar-article"
                            >

                                @if($pilihan->gambar)

                                    <img
                                        src="{{ asset('storage/' . $pilihan->gambar) }}"
                                        alt="{{ $pilihan->judul }}"
                                        loading="lazy"
                                    >

                                @else

                                    <div class="sidebar-no-image">
                                        <i class="fa-solid fa-book-open"></i>
                                    </div>

                                @endif


                                <div>

                                    <span>
                                        {{ \Carbon\Carbon::parse($pilihan->tanggal_terbit)->translatedFormat('d M Y') }}
                                    </span>

                                    <h4>
                                        {{ $pilihan->judul }}
                                    </h4>

                                </div>

                            </a>

                        @empty

                            <p class="sidebar-empty">
                                Belum ada artikel lainnya.
                            </p>

                        @endforelse

                    </div>

                </div>



                {{-- INFORMASI MASJID --}}
                <div class="artikel-sidebar-cta">

                    <i class="fa-solid fa-mosque"></i>

                    <h3>Masjid Al-Mujahidin</h3>

                    <p>
                        Bersama membangun masjid yang makmur,
                        nyaman, dan bermanfaat bagi umat.
                    </p>

                    <a href="{{ url('/') }}#tentang">

                        Tentang Masjid

                        <i class="fa-solid fa-arrow-right"></i>

                    </a>

                </div>


            </aside>

        </div>

    </section>

</main>

@endsection
