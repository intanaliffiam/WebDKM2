
@extends('layouts.admin')

@section('title', 'Data Pengurus')
@section('page-title', 'Data Pengurus')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/pengurus.css') }}">
@endpush

@section('content')

<div class="dashboard-container">

    {{-- HERO --}}
    <section class="pengurus-hero">

        <div>
            <span class="pengurus-hero-label">
                <i class="fa-solid fa-users"></i>
                MANAJEMEN ORGANISASI MASJID
            </span>

            <h1>Data Pengurus</h1>

            <p>
                Kelola data dan struktur kepengurusan
                Masjid Al-Mujahidin secara terorganisir.
            </p>
        </div>

        <div class="pengurus-hero-icon">
            <i class="fa-solid fa-people-group"></i>
            <span>Struktur Kepengurusan</span>
        </div>

    </section>


    {{-- JUDUL DAN TOMBOL TAMBAH --}}
    <section class="pengurus-heading">

        <div>
            <h2>Daftar Pengurus Masjid</h2>
            <p>Informasi lengkap anggota kepengurusan masjid.</p>
        </div>

        <a href="{{ route('admin.pengurus.create') }}" class="add-pengurus-button">
            <i class="fa-solid fa-plus"></i>
            Tambah Pengurus
        </a>

    </section>


    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="pengurus-alert success">
            <i class="fa-solid fa-circle-check"></i>
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="pengurus-alert error">
            <i class="fa-solid fa-circle-exclamation"></i>
            Terjadi kesalahan. Silakan periksa kembali data.
        </div>
    @endif


    {{-- TABEL PENGURUS --}}
    <section class="pengurus-panel">

        <div class="pengurus-panel-heading">

            <div>
                <h3>Data Anggota Pengurus</h3>
                <p>Daftar seluruh pengurus Masjid Al-Mujahidin.</p>
            </div>

            <div class="pengurus-total">
                <i class="fa-solid fa-users"></i>
                {{ $pengurus->count() }} Pengurus
            </div>

        </div>


        <div class="pengurus-table-wrapper">

            <table class="pengurus-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Foto</th>
                        <th>Nama Pengurus</th>
                        <th>Jabatan</th>
                        <th>Periode</th>
                        <th>Urutan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($pengurus as $index => $item)

                        <tr>

                            <td>{{ $index + 1 }}</td>

                            {{-- FOTO --}}
                            <td>
                                <div class="pengurus-photo">

                                    @if($item->foto)
                                        <img
                                            src="{{ asset('storage/' . $item->foto) }}"
                                            alt="{{ $item->nama }}"
                                        >
                                    @else
                                        <i class="fa-solid fa-user"></i>
                                    @endif

                                </div>
                            </td>

                            {{-- NAMA --}}
                            <td>
                                <strong class="pengurus-name">
                                    {{ $item->nama }}
                                </strong>
                            </td>

                            {{-- JABATAN --}}
                            <td>
                                <span class="jabatan-badge">
                                    {{ $item->jabatan }}
                                </span>
                            </td>

                            {{-- PERIODE --}}
                            <td>{{ $item->periode ?: '-' }}</td>

                            {{-- URUTAN --}}
                            <td>{{ $item->urutan }}</td>

                            {{-- AKSI --}}
                            <td>
                                <div class="pengurus-actions">

                                    <a
                                        href="{{ route('admin.pengurus.edit', $item->id) }}"
                                        class="action-edit"
                                        title="Edit"
                                    >
                                        <i class="fa-solid fa-pen"></i>
                                    </a>

                                    <form
                                        action="{{ route('admin.pengurus.destroy', $item->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus data pengurus ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="action-delete"
                                            title="Hapus"
                                        >
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7">

                                <div class="pengurus-empty">

                                    <div>
                                        <i class="fa-solid fa-users"></i>
                                    </div>

                                    <h3>Belum Ada Data Pengurus</h3>

                                    <p>
                                        Silakan tambahkan data pengurus
                                        untuk mulai mengelola struktur organisasi masjid.
                                    </p>

                                    <a href="{{ route('admin.pengurus.create') }}">
                                        <i class="fa-solid fa-plus"></i>
                                        Tambah Pengurus
                                    </a>

                                </div>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </section>

</div>

@endsection
