
@extends('layouts.admin')

@section('title', 'Profil Masjid')
@section('page-title', 'Profil Masjid')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/profil-masjid.css') }}?v=3">
@endpush

@section('content')

<div class="dashboard-container profile-page">

    {{-- HEADER PROFIL --}}
    <section class="profile-heading">
        <div>
            <span class="profile-eyebrow">
                <i class="fa-solid fa-mosque"></i>
                PENGELOLAAN WEBSITE MASJID
            </span>

            <h1>Profil Masjid</h1>

            <p>
                Kelola identitas, informasi, sejarah, visi, misi,
                dan lokasi Masjid Al-Mujahidin.
            </p>
        </div>

        <div class="profile-heading-icon">
            <i class="fa-solid fa-building-columns"></i>
        </div>
    </section>


    {{-- NOTIFIKASI BERHASIL --}}
    @if(session('success'))
        <div class="profile-alert success-alert">
            <i class="fa-solid fa-circle-check"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif


    {{-- NOTIFIKASI ERROR --}}
    @if($errors->any())
        <div class="profile-alert error-alert">
            <i class="fa-solid fa-circle-exclamation"></i>

            <div>
                <strong>Periksa kembali data yang dimasukkan.</strong>

                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif


    {{-- FORM PROFIL MASJID --}}
    <form
        action="{{ route('admin.profil.update') }}"
        method="POST"
        enctype="multipart/form-data"
        id="profilForm"
    >
        @csrf
        @method('PUT')


        {{-- IDENTITAS MASJID --}}
        <section class="profile-card">

            <div class="profile-card-heading">
                <div class="profile-card-icon green">
                    <i class="fa-solid fa-mosque"></i>
                </div>

                <div>
                    <h2>Identitas Masjid</h2>
                    <p>Informasi dasar dan identitas resmi masjid.</p>
                </div>
            </div>

            <div class="profile-form-grid">

                <div class="profile-field">
                    <label>Nama Masjid <span>*</span></label>

                    <input
                        type="text"
                        name="nama_masjid"
                        value="{{ old('nama_masjid', $profil?->nama_masjid) }}"
                        placeholder="Masukkan nama masjid"
                        required
                    >
                </div>

                <div class="profile-field">
                    <label>Nama Resmi Masjid</label>

                    <input
                        type="text"
                        name="nama_resmi"
                        value="{{ old('nama_resmi', $profil?->nama_resmi) }}"
                        placeholder="Masukkan nama resmi masjid"
                    >
                </div>

                <div class="profile-field full">
                    <label>Deskripsi Masjid</label>

                    <textarea
                        name="deskripsi"
                        rows="4"
                        placeholder="Tuliskan deskripsi singkat masjid..."
                    >{{ old('deskripsi', $profil?->deskripsi) }}</textarea>
                </div>

            </div>
        </section>


        {{-- ALAMAT DAN KONTAK --}}
        <section class="profile-card">

            <div class="profile-card-heading">
                <div class="profile-card-icon gold">
                    <i class="fa-solid fa-location-dot"></i>
                </div>

                <div>
                    <h2>Alamat dan Kontak</h2>
                    <p>Informasi alamat serta kontak resmi masjid.</p>
                </div>
            </div>

            <div class="profile-form-grid">

                <div class="profile-field full">
                    <label>Alamat Lengkap</label>

                    <input
                        type="text"
                        name="alamat"
                        value="{{ old('alamat', $profil?->alamat) }}"
                        placeholder="Nama jalan, nomor, atau patokan"
                    >
                </div>

                <div class="profile-field">
                    <label>Kelurahan / Desa</label>

                    <input
                        type="text"
                        name="kelurahan"
                        value="{{ old('kelurahan', $profil?->kelurahan) }}"
                    >
                </div>

                <div class="profile-field">
                    <label>Kecamatan</label>

                    <input
                        type="text"
                        name="kecamatan"
                        value="{{ old('kecamatan', $profil?->kecamatan) }}"
                    >
                </div>

                <div class="profile-field">
                    <label>Kabupaten / Kota</label>

                    <input
                        type="text"
                        name="kabupaten"
                        value="{{ old('kabupaten', $profil?->kabupaten) }}"
                    >
                </div>

                <div class="profile-field">
                    <label>Provinsi</label>

                    <input
                        type="text"
                        name="provinsi"
                        value="{{ old('provinsi', $profil?->provinsi) }}"
                    >
                </div>

                <div class="profile-field">
                    <label>Kode Pos</label>

                    <input
                        type="text"
                        name="kode_pos"
                        value="{{ old('kode_pos', $profil?->kode_pos) }}"
                    >
                </div>

                <div class="profile-field">
                    <label>Nomor Telepon</label>

                    <input
                        type="text"
                        name="telepon"
                        value="{{ old('telepon', $profil?->telepon) }}"
                        placeholder="08xxxxxxxxxx"
                    >
                </div>

                <div class="profile-field">
                    <label>Email</label>

                    <input
                        type="email"
                        name="email"
                        value="{{ old('email', $profil?->email) }}"
                        placeholder="email@contoh.com"
                    >
                </div>

                <div class="profile-field">
                    <label>Website</label>

                    <input
                        type="url"
                        name="website"
                        value="{{ old('website', $profil?->website) }}"
                        placeholder="https://contoh.com"
                    >
                </div>

            </div>
        </section>


        {{-- SEJARAH MASJID --}}
        <section class="profile-card">

            <div class="profile-card-heading">
                <div class="profile-card-icon blue">
                    <i class="fa-solid fa-book-open"></i>
                </div>

                <div>
                    <h2>Sejarah Masjid</h2>
                    <p>Ceritakan sejarah berdirinya Masjid Al-Mujahidin.</p>
                </div>
            </div>

            <div class="profile-field">
                <label>Sejarah Masjid</label>

                <textarea
                    name="sejarah"
                    rows="6"
                    placeholder="Tuliskan sejarah berdirinya masjid..."
                >{{ old('sejarah', $profil?->sejarah) }}</textarea>
            </div>

        </section>


        {{-- VISI DAN MISI --}}
        <section class="profile-card">

            <div class="profile-card-heading">
                <div class="profile-card-icon purple">
                    <i class="fa-solid fa-bullseye"></i>
                </div>

                <div>
                    <h2>Visi dan Misi</h2>
                    <p>Tujuan dan arah pengembangan masjid.</p>
                </div>
            </div>

            <div class="profile-form-grid">

                <div class="profile-field">
                    <label>Visi Masjid</label>

                    <textarea
                        name="visi"
                        rows="6"
                        placeholder="Tuliskan visi masjid..."
                    >{{ old('visi', $profil?->visi) }}</textarea>
                </div>

                <div class="profile-field">
                    <label>Misi Masjid</label>

                    <textarea
                        name="misi"
                        rows="6"
                        placeholder="Tuliskan misi masjid..."
                    >{{ old('misi', $profil?->misi) }}</textarea>
                </div>

            </div>
        </section>


        {{-- LOGO DAN FOTO MASJID --}}
        <section class="profile-card">

            <div class="profile-card-heading">
                <div class="profile-card-icon green">
                    <i class="fa-solid fa-images"></i>
                </div>

                <div>
                    <h2>Logo dan Foto Masjid</h2>
                    <p>Unggah identitas visual Masjid Al-Mujahidin.</p>
                </div>
            </div>

            <div class="profile-media-grid">

                {{-- LOGO --}}
                <div class="media-upload-box">
                    <label>Logo Masjid</label>

                    <div class="media-preview">

                        <img
                            id="logoPreview"
                            src="{{ $profil?->logo ? asset('storage/'.$profil->logo) : '' }}"
                            alt="Preview logo"
                            style="{{ $profil?->logo ? '' : 'display:none;' }}"
                        >

                        <div
                            class="media-placeholder"
                            id="logoPlaceholder"
                            style="{{ $profil?->logo ? 'display:none;' : '' }}"
                        >
                            <i class="fa-solid fa-image"></i>
                            <span>Belum ada logo</span>
                        </div>

                    </div>

                    <input
                        type="file"
                        name="logo"
                        id="logoInput"
                        accept=".jpg,.jpeg,.png,.webp"
                    >

                    <small>Format JPG, PNG, WEBP. Maksimal 2 MB.</small>
                </div>


                {{-- FOTO MASJID --}}
                <div class="media-upload-box">
                    <label>Foto Masjid</label>

                    <div class="media-preview photo-preview">

                        <img
                            id="fotoPreview"
                            src="{{ $profil?->foto_masjid ? asset('storage/'.$profil->foto_masjid) : '' }}"
                            alt="Preview foto masjid"
                            style="{{ $profil?->foto_masjid ? '' : 'display:none;' }}"
                        >

                        <div
                            class="media-placeholder"
                            id="fotoPlaceholder"
                            style="{{ $profil?->foto_masjid ? 'display:none;' : '' }}"
                        >
                            <i class="fa-solid fa-camera"></i>
                            <span>Belum ada foto masjid</span>
                        </div>

                    </div>

                    <input
                        type="file"
                        name="foto_masjid"
                        id="fotoInput"
                        accept=".jpg,.jpeg,.png,.webp"
                    >

                    <small>Format JPG, PNG, WEBP. Maksimal 5 MB.</small>
                </div>

            </div>
        </section>


        {{-- KOORDINAT DAN PETA --}}
        <section class="profile-card">

            <div class="profile-card-heading">
                <div class="profile-card-icon gold">
                    <i class="fa-solid fa-map-location-dot"></i>
                </div>

                <div>
                    <h2>Koordinat dan Peta</h2>
                    <p>Atur lokasi geografis masjid untuk kebutuhan peta.</p>
                </div>
            </div>

            <div class="profile-form-grid">

                <div class="profile-field">
                    <label>Latitude</label>

                    <input
                        type="number"
                        step="any"
                        name="latitude"
                        value="{{ old('latitude', $profil?->latitude) }}"
                        placeholder="-7.xxxxxx"
                    >
                </div>

                <div class="profile-field">
                    <label>Longitude</label>

                    <input
                        type="number"
                        step="any"
                        name="longitude"
                        value="{{ old('longitude', $profil?->longitude) }}"
                        placeholder="108.xxxxxx"
                    >
                </div>

                <div class="profile-field full">
                    <label>Google Maps Embed</label>

                    <textarea
                        name="maps_embed"
                        rows="3"
                        placeholder="Masukkan kode atau URL embed Google Maps"
                    >{{ old('maps_embed', $profil?->maps_embed) }}</textarea>

                    <small>
                        Isi dengan URL atau kode embed Google Maps sesuai kebutuhan integrasi website.
                    </small>
                </div>

            </div>
        </section>


        {{-- TOMBOL SIMPAN --}}
        <div class="profile-save-bar">

            <div class="save-information">
                <i class="fa-solid fa-circle-info"></i>
                <span>Pastikan informasi yang dimasukkan sudah benar.</span>
            </div>

            <button
                type="submit"
                class="save-profile-button"
                id="saveButton"
            >
                <i class="fa-solid fa-floppy-disk"></i>
                <span>Simpan Perubahan</span>
            </button>

        </div>

    </form>

</div>

@endsection

@push('scripts')
<script src="{{ asset('assets/js/profil-masjid.js') }}?v=2"></script>
@endpush
