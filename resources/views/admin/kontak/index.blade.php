
@extends('layouts.admin')

@section('title', 'Kontak Masjid')
@section('page-title', 'Kontak Masjid')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/admin-kontak.css') }}">
@endpush

@section('content')
<div class="kontak-page">

    {{-- HEADER HALAMAN --}}
    <div class="kontak-heading">
        <div class="kontak-heading-text">
            <span class="kontak-eyebrow">PENGELOLAAN INFORMASI</span>
            <h2>Informasi Kontak Masjid</h2>
            <p>Kelola identitas, alamat, dan media komunikasi resmi Masjid Al-Mujahidin.</p>
        </div>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="kontak-alert success">
            <i class="fa-solid fa-circle-check"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="kontak-alert error">
            <i class="fa-solid fa-circle-exclamation"></i>
            <div>
                <strong>Data belum dapat disimpan.</strong>
                <p>Periksa kembali isian berikut:</p>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <form action="{{ route('admin.kontak.update') }}" method="POST">
        @csrf
        @method('PUT')

        {{-- IDENTITAS MASJID --}}
        <section class="kontak-card">
            <div class="kontak-card-header">
                <div class="kontak-icon">
                    <i class="fa-solid fa-mosque"></i>
                </div>
                <div class="kontak-card-title">
                    <h3>Identitas Masjid</h3>
                    <p>Informasi dasar identitas masjid.</p>
                </div>
            </div>

            <div class="kontak-form-grid">
                <div class="kontak-field full">
                    <label for="nama_masjid">Nama Masjid</label>
                    <input
                        type="text"
                        id="nama_masjid"
                        name="nama_masjid"
                        value="{{ old('nama_masjid', $kontak->nama_masjid) }}"
                        placeholder="Masukkan nama masjid"
                    >
                    @error('nama_masjid')
                        <small>{{ $message }}</small>
                    @enderror
                </div>
            </div>
        </section>

        {{-- INFORMASI KOMUNIKASI --}}
        <section class="kontak-card">
            <div class="kontak-card-header">
                <div class="kontak-icon">
                    <i class="fa-solid fa-address-card"></i>
                </div>
                <div class="kontak-card-title">
                    <h3>Informasi Komunikasi</h3>
                    <p>Nomor telepon, email, dan alamat masjid yang dapat dihubungi.</p>
                </div>
            </div>

            <div class="kontak-form-grid">
                <div class="kontak-field">
                    <label for="nomor_whatsapp">Nomor WhatsApp</label>
                    <input
                        type="text"
                        id="nomor_whatsapp"
                        name="nomor_whatsapp"
                        value="{{ old('nomor_whatsapp', $kontak->nomor_whatsapp) }}"
                        placeholder="Contoh: 081234567890"
                    >
                    @error('nomor_whatsapp')
                        <small>{{ $message }}</small>
                    @enderror
                </div>

                <div class="kontak-field">
                    <label for="nomor_telepon">Nomor Telepon</label>
                    <input
                        type="text"
                        id="nomor_telepon"
                        name="nomor_telepon"
                        value="{{ old('nomor_telepon', $kontak->nomor_telepon) }}"
                        placeholder="Masukkan nomor telepon"
                    >
                    @error('nomor_telepon')
                        <small>{{ $message }}</small>
                    @enderror
                </div>

                <div class="kontak-field full">
                    <label for="email">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', $kontak->email) }}"
                        placeholder="contoh@email.com"
                    >
                    @error('email')
                        <small>{{ $message }}</small>
                    @enderror
                </div>

                <div class="kontak-field full">
                    <label for="alamat">Alamat Masjid</label>
                    <textarea
                        id="alamat"
                        name="alamat"
                        rows="4"
                        placeholder="Masukkan alamat lengkap masjid"
                    >{{ old('alamat', $kontak->alamat) }}</textarea>
                    @error('alamat')
                        <small>{{ $message }}</small>
                    @enderror
                </div>

                <div class="kontak-field full">
                    <label for="google_maps">Link Google Maps</label>
                    <textarea
                        id="google_maps"
                        name="google_maps"
                        rows="3"
                        placeholder="Tempelkan link Google Maps atau embed URL"
                    >{{ old('google_maps', $kontak->google_maps) }}</textarea>
                    <span class="kontak-help">
                        <i class="fa-solid fa-circle-info"></i>
                        Masukkan tautan Google Maps yang digunakan untuk menampilkan lokasi masjid.
                    </span>
                    @error('google_maps')
                        <small>{{ $message }}</small>
                    @enderror
                </div>
            </div>
        </section>

        {{-- MEDIA SOSIAL --}}
        <section class="kontak-card">
            <div class="kontak-card-header">
                <div class="kontak-icon">
                    <i class="fa-solid fa-share-nodes"></i>
                </div>
                <div class="kontak-card-title">
                    <h3>Media Sosial</h3>
                    <p>Tautan akun media sosial resmi Masjid Al-Mujahidin.</p>
                </div>
            </div>

            <div class="kontak-form-grid">
                <div class="kontak-field">
                    <label for="instagram">Instagram</label>
                    <input
                        type="text"
                        id="instagram"
                        name="instagram"
                        value="{{ old('instagram', $kontak->instagram) }}"
                        placeholder="https://instagram.com/..."
                    >
                    @error('instagram')
                        <small>{{ $message }}</small>
                    @enderror
                </div>

                <div class="kontak-field">
                    <label for="facebook">Facebook</label>
                    <input
                        type="text"
                        id="facebook"
                        name="facebook"
                        value="{{ old('facebook', $kontak->facebook) }}"
                        placeholder="https://facebook.com/..."
                    >
                    @error('facebook')
                        <small>{{ $message }}</small>
                    @enderror
                </div>

                <div class="kontak-field full">
                    <label for="youtube">YouTube</label>
                    <input
                        type="text"
                        id="youtube"
                        name="youtube"
                        value="{{ old('youtube', $kontak->youtube) }}"
                        placeholder="https://youtube.com/..."
                    >
                    @error('youtube')
                        <small>{{ $message }}</small>
                    @enderror
                </div>
            </div>
        </section>

        {{-- TOMBOL SIMPAN --}}
        <div class="kontak-actions">
            <button type="submit" class="kontak-save">
                <i class="fa-solid fa-floppy-disk"></i>
                Simpan Perubahan
            </button>
        </div>

    </form>
</div>
@endsection
