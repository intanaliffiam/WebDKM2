
@extends('layouts.pengunjung')

@section('title', 'Kegiatan & Galeri | Masjid Al-Mujahiddin')

@push('styles')
<style>
.kg-page {
    padding: 65px 0 85px;
    background: #f8faf9;
    min-height: 70vh;
}

.kg-heading {
    text-align: center;
    margin-bottom: 35px;
}

.kg-heading .section-eyebrow {
    color: #b18b50;
    font-weight: 700;
    letter-spacing: 2px;
    font-size: 12px;
}

.kg-heading h1 {
    font-family: 'Playfair Display', serif;
    font-size: clamp(30px, 5vw, 43px);
    color: #173f35;
    margin: 12px 0;
}

.kg-heading h1 span {
    color: #b18b50;
}

.kg-heading p {
    color: #777;
    max-width: 650px;
    margin: auto;
    line-height: 1.8;
}

.kg-filter {
    background: white;
    padding: 22px;
    border-radius: 14px;
    box-shadow: 0 5px 25px rgba(0,0,0,.05);
    margin-bottom: 30px;
}

.kg-tabs {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 22px;
}

.kg-tabs a {
    text-decoration: none;
    padding: 11px 24px;
    border-radius: 30px;
    color: #45665a;
    background: #edf3ef;
    font-weight: 600;
    transition: .2s;
}

.kg-tabs a.active,
.kg-tabs a:hover {
    color: white;
    background: #174b3c;
}

.kg-search {
    display: grid;
    grid-template-columns: 1fr 220px auto;
    gap: 12px;
}

.kg-search input,
.kg-search select {
    width: 100%;
    padding: 13px 15px;
    border: 1px solid #e2e8e4;
    border-radius: 8px;
    outline: none;
    background: white;
    color: #444;
}

.kg-search input:focus,
.kg-search select:focus {
    border-color: #b18b50;
}

.kg-search button {
    padding: 12px 23px;
    border: none;
    border-radius: 8px;
    background: #174b3c;
    color: white;
    font-weight: 600;
    cursor: pointer;
}

.kg-section {
    margin-top: 42px;
}

.kg-section-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    margin-bottom: 22px;
}

.kg-section-heading h2 {
    font-family: 'Playfair Display', serif;
    font-size: 25px;
    color: #173f35;
    margin: 0;
}

.kg-section-heading span {
    color: #888;
    font-size: 13px;
}

.kg-activity-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 22px;
}

.kg-activity-card {
    background: white;
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 5px 22px rgba(0,0,0,.05);
    transition: .25s;
}

.kg-activity-card:hover,
.kg-photo-card:hover {
    transform: translateY(-5px);
}

.kg-cover {
    height: 220px;
    background: #e9efeb;
    overflow: hidden;
}

.kg-cover img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.kg-cover-placeholder {
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #9aaa9f;
    font-size: 45px;
}

.kg-activity-content {
    padding: 20px;
}

.kg-meta {
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 8px;
    color: #888;
    font-size: 12px;
    margin-bottom: 12px;
}

.kg-category {
    color: #a47b3d;
    font-weight: 700;
}

.kg-activity-content h3 {
    color: #173f35;
    font-size: 19px;
    margin: 0 0 10px;
}

.kg-activity-content p {
    color: #777;
    font-size: 14px;
    line-height: 1.7;
    margin-bottom: 17px;
}

.kg-detail-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: #174b3c;
    text-decoration: none;
    font-weight: 700;
    font-size: 13px;
}

.kg-photo-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 17px;
}

.kg-photo-card {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0,0,0,.05);
    transition: .25s;
}

.kg-photo-image {
    height: 190px;
    overflow: hidden;
    background: #e9efeb;
}

.kg-photo-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: .3s;
}

.kg-photo-card:hover img {
    transform: scale(1.05);
}

.kg-photo-info {
    padding: 14px;
}

.kg-photo-info h3 {
    color: #173f35;
    font-size: 14px;
    margin: 0 0 7px;
}

.kg-photo-info p {
    color: #888;
    font-size: 12px;
    margin: 0;
}

.kg-empty {
    text-align: center;
    background: white;
    border-radius: 14px;
    padding: 50px 20px;
    color: #888;
    grid-column: 1 / -1;
}

.kg-empty i {
    font-size: 38px;
    color: #b18b50;
    margin-bottom: 15px;
}

.kg-empty h3 {
    color: #173f35;
}

.kg-pagination {
    margin-top: 28px;
}

.kg-pagination nav {
    display: flex;
    justify-content: center;
}

.kg-pagination svg {
    width: 18px;
}

@media(max-width: 900px) {
    .kg-activity-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .kg-photo-grid {
        grid-template-columns: repeat(3, 1fr);
    }
}

@media(max-width: 600px) {
    .kg-page {
        padding: 45px 0 60px;
    }

    .kg-search {
        grid-template-columns: 1fr;
    }

    .kg-activity-grid {
        grid-template-columns: 1fr;
    }

    .kg-photo-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
    }

    .kg-cover {
        height: 210px;
    }

    .kg-photo-image {
        height: 145px;
    }

    .kg-filter {
        padding: 15px;
    }
}
</style>
@endpush

@section('content')

<section class="kg-page">
    <div class="public-container">

        {{-- JUDUL HALAMAN --}}
        <div class="kg-heading">
            <span class="section-eyebrow">DOKUMENTASI MASJID</span>

            <h1>Kegiatan <span>& Galeri</span></h1>

            <p>
                Temukan berbagai kegiatan, aktivitas, dan dokumentasi
                Masjid Al-Mujahiddin sebagai bagian dari kebersamaan umat.
            </p>
        </div>

        {{-- FILTER DAN PENCARIAN --}}
        <div class="kg-filter">

            <div class="kg-tabs">
                <a href="{{ route('pengunjung.kegiatan-galeri', ['tab' => 'semua']) }}"
                   class="{{ $tab === 'semua' ? 'active' : '' }}">
                    Semua
                </a>

                <a href="{{ route('pengunjung.kegiatan-galeri', ['tab' => 'kegiatan']) }}"
                   class="{{ $tab === 'kegiatan' ? 'active' : '' }}">
                    Kegiatan
                </a>

                <a href="{{ route('pengunjung.kegiatan-galeri', ['tab' => 'galeri']) }}"
                   class="{{ $tab === 'galeri' ? 'active' : '' }}">
                    Galeri
                </a>
            </div>

            <form action="{{ route('pengunjung.kegiatan-galeri') }}"
                  method="GET"
                  class="kg-search">

                <input type="hidden" name="tab" value="{{ $tab }}">

                <input
                    type="text"
                    name="cari"
                    placeholder="Cari kegiatan atau foto..."
                    value="{{ $cari }}"
                >

                <select name="kategori">
                    <option value="">Semua Kategori</option>

                    @foreach($kategoris as $item)
                        <option value="{{ $item }}"
                            {{ $kategori === $item ? 'selected' : '' }}>
                            {{ $item }}
                        </option>
                    @endforeach
                </select>

                <button type="submit">
                    <i class="fa-solid fa-search"></i>
                    Cari
                </button>
            </form>
        </div>

        {{-- TAB SEMUA --}}
        @if($tab === 'semua')

            {{-- DAFTAR KEGIATAN --}}
            <div class="kg-section">

                <div class="kg-section-heading">
                    <h2>Kegiatan Terbaru</h2>
                    <span>Aktivitas Masjid</span>
                </div>

                <div class="kg-activity-grid">

                    @forelse($kegiatans as $kegiatan)

                        <article class="kg-activity-card">

                            <div class="kg-cover">

                                @if($kegiatan->galleries->first())
                                    <img
                                        src="{{ asset('storage/' . $kegiatan->galleries->first()->gambar) }}"
                                        alt="{{ $kegiatan->judul }}"
                                        loading="lazy"
                                    >
                                @else
                                    <div class="kg-cover-placeholder">
                                        <i class="fa-solid fa-mosque"></i>
                                    </div>
                                @endif

                            </div>

                            <div class="kg-activity-content">

                                <div class="kg-meta">
                                    <span class="kg-category">
                                        {{ $kegiatan->kategori }}
                                    </span>

                                    <span>
                                        <i class="fa-regular fa-calendar"></i>
                                        {{ $kegiatan->tanggal?->translatedFormat('d M Y') ?? '-' }}
                                    </span>
                                </div>

                                <h3>{{ $kegiatan->judul }}</h3>

                                <p>
                                    {{ \Illuminate\Support\Str::limit(strip_tags($kegiatan->deskripsi), 115) }}
                                </p>

                                <a href="{{ route('pengunjung.kegiatan-galeri.detail', $kegiatan->id) }}"
                                   class="kg-detail-link">
                                    Lihat Detail
                                    <i class="fa-solid fa-arrow-right"></i>
                                </a>

                            </div>
                        </article>

                    @empty

                        <div class="kg-empty">
                            <i class="fa-solid fa-calendar-xmark"></i>
                            <h3>Belum Ada Kegiatan</h3>
                            <p>Informasi kegiatan akan ditampilkan di sini.</p>
                        </div>

                    @endforelse

                </div>

                <div class="kg-pagination">
                    {{ $kegiatans->appends(request()->except('page'))->links() }}
                </div>
            </div>

            {{-- GALERI FOTO --}}
            <div class="kg-section">

                <div class="kg-section-heading">
                    <h2>Dokumentasi Galeri</h2>
                    <span>Foto Aktivitas Masjid</span>
                </div>

                <div class="kg-photo-grid">

                    @forelse($galeris as $foto)

                        <article class="kg-photo-card">

                            <div class="kg-photo-image">
                                <img
                                    src="{{ asset('storage/' . $foto->gambar) }}"
                                    alt="{{ $foto->judul }}"
                                    loading="lazy"
                                >
                            </div>

                            <div class="kg-photo-info">
                                <h3>{{ $foto->judul }}</h3>

                                <p>
                                    {{ $foto->kegiatan->judul ?? 'Dokumentasi Masjid' }}
                                </p>
                            </div>

                        </article>

                    @empty

                        <div class="kg-empty">
                            <i class="fa-regular fa-images"></i>
                            <h3>Belum Ada Foto Galeri</h3>
                            <p>Dokumentasi foto akan ditampilkan di sini.</p>
                        </div>

                    @endforelse

                </div>

                <div class="kg-pagination">
                    {{ $galeris->appends(request()->except('galeri_page'))->links() }}
                </div>

            </div>

        @elseif($tab === 'kegiatan')

            {{-- TAB KEGIATAN --}}
            <div class="kg-section">

                <div class="kg-section-heading">
                    <h2>Seluruh Kegiatan</h2>
                    <span>Dokumentasi Aktivitas Masjid</span>
                </div>

                <div class="kg-activity-grid">

                    @forelse($kegiatans as $kegiatan)

                        <article class="kg-activity-card">

                            <div class="kg-cover">

                                @if($kegiatan->galleries->first())
                                    <img
                                        src="{{ asset('storage/' . $kegiatan->galleries->first()->gambar) }}"
                                        alt="{{ $kegiatan->judul }}"
                                        loading="lazy"
                                    >
                                @else
                                    <div class="kg-cover-placeholder">
                                        <i class="fa-solid fa-mosque"></i>
                                    </div>
                                @endif

                            </div>

                            <div class="kg-activity-content">

                                <div class="kg-meta">
                                    <span class="kg-category">
                                        {{ $kegiatan->kategori }}
                                    </span>

                                    <span>
                                        {{ $kegiatan->tanggal?->translatedFormat('d M Y') ?? '-' }}
                                    </span>
                                </div>

                                <h3>{{ $kegiatan->judul }}</h3>

                                <p>
                                    {{ \Illuminate\Support\Str::limit(strip_tags($kegiatan->deskripsi), 115) }}
                                </p>

                                <a href="{{ route('pengunjung.kegiatan-galeri.detail', $kegiatan->id) }}"
                                   class="kg-detail-link">
                                    Lihat Detail
                                    <i class="fa-solid fa-arrow-right"></i>
                                </a>

                            </div>
                        </article>

                    @empty

                        <div class="kg-empty">
                            <i class="fa-solid fa-calendar-xmark"></i>
                            <h3>Belum Ada Kegiatan</h3>
                            <p>Belum ada kegiatan yang tersedia.</p>
                        </div>

                    @endforelse

                </div>

                <div class="kg-pagination">
                    {{ $kegiatans->appends(request()->except('page'))->links() }}
                </div>

            </div>

        @elseif($tab === 'galeri')

            {{-- TAB GALERI --}}
            <div class="kg-section">

                <div class="kg-section-heading">
                    <h2>Seluruh Dokumentasi</h2>
                    <span>Foto Kegiatan Masjid</span>
                </div>

                <div class="kg-photo-grid">

                    @forelse($galeris as $foto)

                        <article class="kg-photo-card">

                            <div class="kg-photo-image">
                                <img
                                    src="{{ asset('storage/' . $foto->gambar) }}"
                                    alt="{{ $foto->judul }}"
                                    loading="lazy"
                                >
                            </div>

                            <div class="kg-photo-info">
                                <h3>{{ $foto->judul }}</h3>

                                <p>
                                    {{ $foto->kegiatan->judul ?? 'Dokumentasi Masjid' }}
                                </p>
                            </div>

                        </article>

                    @empty

                        <div class="kg-empty">
                            <i class="fa-regular fa-images"></i>
                            <h3>Belum Ada Dokumentasi</h3>
                            <p>Foto galeri akan ditampilkan di sini.</p>
                        </div>

                    @endforelse

                </div>

                <div class="kg-pagination">
                    {{ $galeris->appends(request()->except('galeri_page'))->links() }}
                </div>

            </div>

        @endif

    </div>
</section>

@endsection
