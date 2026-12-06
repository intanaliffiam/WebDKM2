
@extends('layouts.admin')

@section('title', 'Tambah Pengurus')
@section('page-title', 'Tambah Pengurus')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/pengurus.css') }}">
@endpush

@section('content')

<div class="dashboard-container">

    {{-- HERO --}}
    <section class="pengurus-hero">

        <div>
            <span class="pengurus-hero-label">
                <i class="fa-solid fa-user-plus"></i>
                MANAJEMEN ORGANISASI MASJID
            </span>

            <h1>Tambah Pengurus</h1>

            <p>
                Tambahkan informasi anggota kepengurusan
                Masjid Al-Mujahidin.
            </p>
        </div>

        <div class="pengurus-hero-icon">
            <i class="fa-solid fa-users"></i>
            <span>Data Kepengurusan</span>
        </div>

    </section>


    {{-- JUDUL DAN TOMBOL KEMBALI --}}
    <section class="pengurus-heading">

        <div>
            <h2>Formulir Data Pengurus</h2>
            <p>Lengkapi informasi pengurus pada formulir berikut.</p>
        </div>

        <a href="{{ route('admin.pengurus.index') }}" class="pengurus-back-button">
            <i class="fa-solid fa-arrow-left"></i>
            Kembali
        </a>

    </section>


    {{-- NOTIFIKASI ERROR --}}
    @if($errors->any())
        <div class="pengurus-alert error">

            <i class="fa-solid fa-circle-exclamation"></i>

            <div>
                <strong>Data belum berhasil disimpan.</strong>

                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>

        </div>
    @endif


    {{-- FORM TAMBAH PENGURUS --}}
    <form
        action="{{ route('admin.pengurus.store') }}"
        method="POST"
        enctype="multipart/form-data"
    >
        @csrf

        <section class="pengurus-form-panel">

            {{-- FORM HEADING --}}
            <div class="pengurus-form-heading">

                <div>
                    <h3>Informasi Pengurus</h3>
                    <p>Masukkan identitas dan jabatan pengurus masjid.</p>
                </div>

                <span class="pengurus-form-icon">
                    <i class="fa-solid fa-user-pen"></i>
                </span>

            </div>


            {{-- FORM GRID --}}
            <div class="pengurus-form-grid">

                {{-- NAMA --}}
                <div class="pengurus-field full">

                    <label for="nama">
                        Nama Lengkap <span>*</span>
                    </label>

                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        value="{{ old('nama') }}"
                        placeholder="Masukkan nama lengkap pengurus"
                        maxlength="150"
                        required
                    >

                </div>


                {{-- JABATAN --}}
                <div class="pengurus-field">

                    <label for="jabatan">
                        Jabatan <span>*</span>
                    </label>

                    <input
                        type="text"
                        id="jabatan"
                        name="jabatan"
                        value="{{ old('jabatan') }}"
                        placeholder="Contoh: Ketua DKM"
                        maxlength="100"
                        required
                    >

                </div>


                {{-- PERIODE --}}
                <div class="pengurus-field">

                    <label for="periode">Periode Kepengurusan</label>

                    <input
                        type="text"
                        id="periode"
                        name="periode"
                        value="{{ old('periode') }}"
                        placeholder="Contoh: 2025 - 2030"
                        maxlength="50"
                    >

                </div>


                {{-- URUTAN --}}
                <div class="pengurus-field">

                    <label for="urutan">
                        Urutan Tampilan <span>*</span>
                    </label>

                    <input
                        type="number"
                        id="urutan"
                        name="urutan"
                        value="{{ old('urutan', 0) }}"
                        min="0"
                        required
                    >

                    <small>
                        Angka lebih kecil akan ditampilkan lebih dahulu.
                    </small>

                </div>


                {{-- FOTO --}}
                <div class="pengurus-field full">

                    <label for="foto">Foto Pengurus</label>

                    <div class="pengurus-upload-area">

                        <div class="pengurus-preview" id="fotoPreview">
                            <i class="fa-solid fa-user"></i>
                        </div>

                        <div class="pengurus-upload-content">

                            <input
                                type="file"
                                id="foto"
                                name="foto"
                                accept=".jpg,.jpeg,.png,.webp"
                            >

                            <small>
                                Format JPG, JPEG, PNG, atau WEBP.
                                Maksimal ukuran 2 MB.
                            </small>

                        </div>

                    </div>

                </div>

            </div>


            {{-- TOMBOL FORM --}}
            <div class="pengurus-form-footer">

                <a
                    href="{{ route('admin.pengurus.index') }}"
                    class="pengurus-cancel-button"
                >
                    Batal
                </a>

                <button type="submit" class="pengurus-save-button">
                    <i class="fa-solid fa-floppy-disk"></i>
                    Simpan Pengurus
                </button>

            </div>

        </section>

    </form>

</div>

@endsection


{{-- PREVIEW FOTO --}}
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const inputFoto = document.getElementById('foto');
    const preview = document.getElementById('fotoPreview');

    if (inputFoto && preview) {

        inputFoto.addEventListener('change', function () {

            const file = this.files[0];

            if (!file) {
                preview.innerHTML = '<i class="fa-solid fa-user"></i>';
                return;
            }

            if (!file.type.startsWith('image/')) {
                alert('File harus berupa gambar.');
                this.value = '';
                preview.innerHTML = '<i class="fa-solid fa-user"></i>';
                return;
            }

            const reader = new FileReader();

            reader.onload = function (event) {

                preview.innerHTML = '';

                const image = document.createElement('img');
                image.src = event.target.result;

                preview.appendChild(image);

            };

            reader.readAsDataURL(file);

        });

    }

});
</script>
@endpush
