
@extends('layouts.admin')

@section('title', 'Artikel')
@section('page-title', 'Artikel')

@push('styles')
<style>
    .artikel-page {
        max-width: 1500px;
        padding: 30px 34px 25px;
        margin: auto;
    }

    /* HEADER */
    .artikel-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 25px;
    }

    .artikel-heading h1 {
        color: #18342b;
        font-family: 'Playfair Display', serif;
        font-size: 27px;
        margin: 7px 0;
    }

    .artikel-heading p {
        color: #84918a;
        font-size: 12px;
        line-height: 1.7;
    }

    .artikel-eyebrow {
        color: #b18c43;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.6px;
    }

    .btn-tambah-artikel {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        padding: 12px 18px;
        border-radius: 9px;
        background: #08785c;
        color: white;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        box-shadow: 0 5px 14px rgba(8,120,92,.15);
        transition: .2s ease;
        white-space: nowrap;
    }

    .btn-tambah-artikel:hover {
        background: #064b3d;
        color: white;
        transform: translateY(-2px);
    }

    /* STATISTIK */
    .artikel-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 15px;
        margin-bottom: 24px;
    }

    .artikel-stat-card {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 19px;
        background: white;
        border: 1px solid #e9eee9;
        border-radius: 12px;
        box-shadow: 0 5px 20px rgba(23,55,42,.035);
    }

    .artikel-stat-icon {
        width: 44px;
        height: 44px;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        border-radius: 11px;
        font-size: 17px;
    }

    .artikel-stat-icon.total {
        color: #08785c;
        background: #e8f4ed;
    }

    .artikel-stat-icon.terbit {
        color: #258052;
        background: #e9f6ed;
    }

    .artikel-stat-icon.draft {
        color: #b38b35;
        background: #fbf3df;
    }

    .artikel-stat-info span {
        display: block;
        color: #89958e;
        font-size: 10px;
        font-weight: 600;
    }

    .artikel-stat-info strong {
        display: block;
        margin-top: 5px;
        color: #18342b;
        font-size: 23px;
        font-weight: 800;
    }

    /* ALERT */
    .artikel-alert {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 14px 17px;
        margin-bottom: 20px;
        border: 1px solid #cce8d5;
        border-radius: 10px;
        background: #eff9f1;
        color: #267345;
        font-size: 12px;
    }

    /* PANEL */
    .artikel-panel {
        overflow: hidden;
        background: white;
        border: 1px solid #e9eee9;
        border-radius: 13px;
        box-shadow: 0 5px 20px rgba(23,55,42,.035);
    }

    .artikel-panel-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 22px 24px;
        border-bottom: 1px solid #edf0ed;
    }

    .artikel-panel-title {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .artikel-panel-icon {
        width: 39px;
        height: 39px;
        display: grid;
        place-items: center;
        border-radius: 10px;
        background: #eaf5ef;
        color: #08785c;
    }

    .artikel-panel-header h3 {
        color: #18342b;
        font-size: 14px;
        font-weight: 800;
    }

    .artikel-panel-header p {
        margin-top: 4px;
        color: #89958e;
        font-size: 10px;
    }

    .artikel-count {
        padding: 7px 12px;
        border-radius: 20px;
        background: #eaf5ef;
        color: #08785c;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    /* TABLE */
    .artikel-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .artikel-table {
        width: 100%;
        min-width: 850px;
        border-collapse: collapse;
    }

    .artikel-table th {
        padding: 14px 16px;
        background: #f8faf8;
        color: #829087;
        font-size: 9px;
        font-weight: 800;
        text-align: left;
        text-transform: uppercase;
        letter-spacing: .7px;
        white-space: nowrap;
    }

    .artikel-table td {
        padding: 14px 16px;
        border-bottom: 1px solid #f0f2ef;
        color: #53645a;
        font-size: 11px;
        vertical-align: middle;
    }

    .artikel-table tbody tr {
        transition: background .2s ease;
    }

    .artikel-table tbody tr:hover {
        background: #fbfdfb;
    }

    .artikel-table tbody tr:last-child td {
        border-bottom: none;
    }

    .artikel-number {
        color: #a0aaa4;
        font-weight: 700;
    }

    .artikel-image {
        width: 65px;
        height: 49px;
        overflow: hidden;
        border-radius: 8px;
        background: #edf4ef;
    }

    .artikel-image img {
        width: 100%;
        height: 100%;
        display: block;
        object-fit: cover;
    }

    .artikel-image-empty {
        width: 65px;
        height: 49px;
        display: grid;
        place-items: center;
        border-radius: 8px;
        background: #edf4ef;
        color: #8aa998;
        font-size: 17px;
    }

    .artikel-title {
        max-width: 250px;
        color: #243d31;
        font-size: 11px;
        font-weight: 800;
        line-height: 1.6;
    }

    .artikel-category {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        background: #f8f2e5;
        color: #94732f;
        font-size: 9px;
        font-weight: 800;
    }

    .artikel-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 9px;
        font-weight: 800;
        white-space: nowrap;
    }

    .artikel-status.terbit {
        background: #e8f6ed;
        color: #258052;
    }

    .artikel-status.draft {
        background: #fff4df;
        color: #a87820;
    }

    .artikel-status i {
        font-size: 7px;
    }

    .artikel-date {
        white-space: nowrap;
        color: #7b8980;
    }

    /* ACTION */
    .artikel-actions {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .artikel-action {
        width: 33px;
        height: 33px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 0;
        border-radius: 8px;
        cursor: pointer;
        font-size: 11px;
        text-decoration: none;
        transition: .2s ease;
    }

    .artikel-edit {
        background: #edf4ff;
        color: #3977bd;
    }

    .artikel-edit:hover {
        background: #3977bd;
        color: white;
    }

    .artikel-delete {
        background: #fff0ee;
        color: #d64d43;
    }

    .artikel-delete:hover {
        background: #d64d43;
        color: white;
    }

    /* EMPTY STATE */
    .artikel-empty {
        padding: 60px 20px;
        text-align: center;
    }

    .artikel-empty-icon {
        width: 65px;
        height: 65px;
        display: grid;
        place-items: center;
        margin: 0 auto 16px;
        border-radius: 50%;
        background: #edf5ef;
        color: #8aaa98;
        font-size: 25px;
    }

    .artikel-empty h3 {
        color: #30483b;
        font-size: 14px;
        margin-bottom: 7px;
    }

    .artikel-empty p {
        color: #8b9890;
        font-size: 11px;
        line-height: 1.7;
    }

    @media (max-width: 900px) {
        .artikel-page {
            padding: 25px 22px;
        }
    }

    @media (max-width: 650px) {
        .artikel-page {
            padding: 20px 15px;
        }

        .artikel-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .artikel-heading h1 {
            font-size: 23px;
        }

        .artikel-stats {
            grid-template-columns: 1fr;
            gap: 10px;
        }

        .artikel-stat-card {
            padding: 15px;
        }

        .artikel-panel-header {
            padding: 17px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .artikel-page *,
        .artikel-page *::before,
        .artikel-page *::after {
            transition-duration: 0.01ms !important;
        }
    }
</style>
@endpush

@section('content')
@php
    $totalArtikel = $artikels->count();
    $totalTerbit = $artikels->where('status', 'terbit')->count();
    $totalDraft = $artikels->where('status', 'draft')->count();
@endphp

<div class="artikel-page">

    {{-- HEADER HALAMAN --}}
    <div class="artikel-heading">
        <div>
            <span class="artikel-eyebrow">MANAJEMEN KONTEN</span>
            <h1>Artikel Masjid</h1>
            <p>Kelola berita, informasi, dan artikel Masjid Al-Mujahidin.</p>
        </div>

        <a href="{{ route('admin.artikel.create') }}" class="btn-tambah-artikel">
            <i class="fa-solid fa-plus"></i>
            Tambah Artikel
        </a>
    </div>

    {{-- PESAN SUKSES --}}
    @if(session('success'))
        <div class="artikel-alert">
            <i class="fa-solid fa-circle-check"></i>
            {{ session('success') }}
        </div>
    @endif

    {{-- STATISTIK --}}
    <div class="artikel-stats">

        <div class="artikel-stat-card">
            <div class="artikel-stat-icon total">
                <i class="fa-solid fa-newspaper"></i>
            </div>
            <div class="artikel-stat-info">
                <span>Total Artikel</span>
                <strong>{{ $totalArtikel }}</strong>
            </div>
        </div>

        <div class="artikel-stat-card">
            <div class="artikel-stat-icon terbit">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <div class="artikel-stat-info">
                <span>Artikel Terbit</span>
                <strong>{{ $totalTerbit }}</strong>
            </div>
        </div>

        <div class="artikel-stat-card">
            <div class="artikel-stat-icon draft">
                <i class="fa-solid fa-file-pen"></i>
            </div>
            <div class="artikel-stat-info">
                <span>Artikel Draft</span>
                <strong>{{ $totalDraft }}</strong>
            </div>
        </div>

    </div>

    {{-- DAFTAR ARTIKEL --}}
    <div class="artikel-panel">

        <div class="artikel-panel-header">
            <div class="artikel-panel-title">
                <div class="artikel-panel-icon">
                    <i class="fa-solid fa-list"></i>
                </div>
                <div>
                    <h3>Daftar Artikel</h3>
                    <p>Data artikel yang tersimpan di sistem.</p>
                </div>
            </div>

            <span class="artikel-count">
                {{ $totalArtikel }} Artikel
            </span>
        </div>

        <div class="artikel-table-wrapper">
            <table class="artikel-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Gambar</th>
                        <th>Judul Artikel</th>
                        <th>Kategori</th>
                        <th>Penulis</th>
                        <th>Status</th>
                        <th>Tanggal Terbit</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($artikels as $item)
                        <tr>
                            <td class="artikel-number">
                                {{ $loop->iteration }}
                            </td>

                            <td>
                                @if($item->gambar)
                                    <div class="artikel-image">
                                        <img
                                            src="{{ asset('storage/' . $item->gambar) }}"
                                            alt="{{ $item->judul }}"
                                        >
                                    </div>
                                @else
                                    <div class="artikel-image-empty">
                                        <i class="fa-regular fa-image"></i>
                                    </div>
                                @endif
                            </td>

                            <td>
                                <div class="artikel-title">
                                    {{ $item->judul }}
                                </div>
                            </td>

                            <td>
                                <span class="artikel-category">
                                    {{ $item->kategori ?: 'Umum' }}
                                </span>
                            </td>

                            <td>
                                {{ $item->penulis ?: '-' }}
                            </td>

                            <td>
                                <span class="artikel-status {{ $item->status }}">
                                    <i class="fa-solid fa-circle"></i>
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>

                            <td class="artikel-date">
                                {{ $item->tanggal_terbit
                                    ? $item->tanggal_terbit->format('d/m/Y')
                                    : '-' }}
                            </td>

                            <td>
                                <div class="artikel-actions">

                                    <a
                                        href="{{ route('admin.artikel.edit', $item->id) }}"
                                        class="artikel-action artikel-edit"
                                        title="Edit Artikel"
                                    >
                                        <i class="fa-solid fa-pen"></i>
                                    </a>

                                    <form
                                        action="{{ route('admin.artikel.destroy', $item->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus artikel ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="artikel-action artikel-delete"
                                            title="Hapus Artikel"
                                        >
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">
                                <div class="artikel-empty">
                                    <div class="artikel-empty-icon">
                                        <i class="fa-solid fa-newspaper"></i>
                                    </div>
                                    <h3>Belum Ada Artikel</h3>
                                    <p>
                                        Belum ada artikel yang tersimpan.
                                        <br>
                                        Silakan tambahkan artikel pertama melalui tombol Tambah Artikel.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</div>
@endsection
