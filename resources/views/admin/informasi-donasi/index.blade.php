
@extends('layouts.admin')

@section('title', 'Informasi Donasi')
@section('page-title', 'Informasi Donasi')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/informasi-donasi.css') }}?v=1">
@endpush

@section('content')

<div class="dashboard-container">

    {{-- HEADER --}}
    <section class="welcome-section">
        <div class="welcome-content">

            <span class="welcome-label">
                <i class="fa-solid fa-hand-holding-heart"></i>
                PENGELOLAAN INFORMASI
            </span>

            <h1>Informasi Donasi</h1>

            <p>
                Kelola informasi, tujuan, program, serta detail rekening
                donasi Masjid Al-Mujahidin yang akan ditampilkan kepada pengunjung.
            </p>

        </div>

        <div class="welcome-decoration">
            <i class="fa-solid fa-heart"></i>
            <span>Berbagi Kebaikan</span>
        </div>
    </section>


    {{-- NOTIFIKASI BERHASIL --}}
    @if(session('success'))
        <div class="info-alert success">
            <i class="fa-solid fa-circle-check"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif


    {{-- NOTIFIKASI ERROR --}}
    @if($errors->any())
        <div class="info-alert error">
            <i class="fa-solid fa-circle-exclamation"></i>

            <div>
                <strong>Periksa kembali data berikut:</strong>

                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif


    {{-- JUDUL PENGATURAN --}}
    <section class="section-heading">
        <div>
            <h2>Pengaturan Informasi Donasi</h2>
            <p>Informasi ini digunakan pada halaman donasi pengunjung.</p>
        </div>

        <span class="info-status">
            <i class="fa-solid fa-gear"></i>
            Pengaturan Konten
        </span>
    </section>


    {{-- FORM INFORMASI DONASI --}}
    <form
        action="{{ route('admin.informasi-donasi.update') }}"
        method="POST"
        enctype="multipart/form-data"
        id="informasiDonasiForm"
    >
        @csrf
        @method('PUT')

        <div class="donation-admin-grid">

            {{-- INFORMASI UTAMA --}}
            <div class="panel donation-main-panel">

                <div class="panel-heading">
                    <div>
                        <h2>Informasi Utama</h2>
                        <p>Atur judul dan penjelasan donasi.</p>
                    </div>

                    <span class="panel-icon">
                        <i class="fa-solid fa-file-lines"></i>
                    </span>
                </div>


                <div class="info-form-group">
                    <label for="judul">Judul Informasi</label>

                    <input
                        type="text"
                        id="judul"
                        name="judul"
                        value="{{ old('judul', $informasi?->judul ?? 'Informasi Donasi') }}"
                        maxlength="255"
                        required
                    >
                </div>


                <div class="info-form-group">
                    <label for="deskripsi">Deskripsi Donasi</label>

                    <textarea
                        id="deskripsi"
                        name="deskripsi"
                        rows="5"
                        placeholder="Tuliskan penjelasan mengenai donasi masjid..."
                    >{{ old('deskripsi', $informasi?->deskripsi) }}</textarea>

                    <small>
                        Penjelasan singkat yang akan dibaca pengunjung.
                    </small>
                </div>


                <div class="info-form-group">
                    <label for="tujuan_donasi">Tujuan Penggunaan Donasi</label>

                    <textarea
                        id="tujuan_donasi"
                        name="tujuan_donasi"
                        rows="5"
                        placeholder="Jelaskan tujuan penggunaan dana donasi..."
                    >{{ old('tujuan_donasi', $informasi?->tujuan_donasi) }}</textarea>
                </div>


                <div class="info-form-group">
                    <label for="program_donasi">Program Donasi</label>

                    <textarea
                        id="program_donasi"
                        name="program_donasi"
                        rows="5"
                        placeholder="Tuliskan program-program donasi masjid..."
                    >{{ old('program_donasi', $informasi?->program_donasi) }}</textarea>

                    <small>
                        Tuliskan program donasi yang ingin diinformasikan kepada pengunjung.
                    </small>
                </div>

            </div>


            {{-- KOLOM SAMPING --}}
            <div class="donation-side-column">

                {{-- INFORMASI REKENING --}}
                <div class="panel">

                    <div class="panel-heading">
                        <div>
                            <h2>Informasi Rekening</h2>
                            <p>Rekening resmi donasi masjid.</p>
                        </div>

                        <span class="panel-icon">
                            <i class="fa-solid fa-building-columns"></i>
                        </span>
                    </div>


                    <div class="info-form-group">
                        <label for="nama_bank">Nama Bank</label>

                        <input
                            type="text"
                            id="nama_bank"
                            name="nama_bank"
                            value="{{ old('nama_bank', $informasi?->nama_bank) }}"
                            placeholder="Contoh: BRI, BSI, BNI"
                        >
                    </div>


                    <div class="info-form-group">
                        <label for="nomor_rekening">Nomor Rekening</label>

                        <input
                            type="text"
                            id="nomor_rekening"
                            name="nomor_rekening"
                            value="{{ old('nomor_rekening', $informasi?->nomor_rekening) }}"
                            placeholder="Masukkan nomor rekening"
                        >
                    </div>


                    <div class="info-form-group">
                        <label for="atas_nama">Atas Nama</label>

                        <input
                            type="text"
                            id="atas_nama"
                            name="atas_nama"
                            value="{{ old('atas_nama', $informasi?->atas_nama) }}"
                            placeholder="Nama pemilik rekening"
                        >
                    </div>

                </div>


                {{-- QRIS DONASI --}}
                <div class="panel qris-panel">

                    <div class="panel-heading">
                        <div>
                            <h2>QRIS Donasi</h2>
                            <p>Unggah gambar QRIS resmi masjid.</p>
                        </div>

                        <span class="panel-icon">
                            <i class="fa-solid fa-qrcode"></i>
                        </span>
                    </div>


                    <div class="qris-preview" id="qrisPreview">

                        @if($informasi?->gambar_qris)
                            <img
                                src="{{ asset('storage/' . $informasi->gambar_qris) }}"
                                alt="QRIS Donasi Masjid"
                                id="qrisImage"
                            >
                        @else
                            <div class="qris-empty" id="qrisEmpty">
                                <i class="fa-solid fa-qrcode"></i>
                                <strong>Belum Ada QRIS</strong>
                                <span>Gambar QRIS akan tampil di sini.</span>
                            </div>
                        @endif

                    </div>


                    <div class="info-form-group qris-upload">
                        <label for="gambar_qris">Upload Gambar QRIS</label>

                        <input
                            type="file"
                            name="gambar_qris"
                            id="gambar_qris"
                            accept=".jpg,.jpeg,.png,.webp"
                        >

                        <small>
                            Format JPG, PNG, WEBP. Maksimal 2 MB.
                        </small>
                    </div>

                </div>


                {{-- STATUS INFORMASI --}}
                <div class="panel publication-panel">

                    <div class="panel-heading">
                        <div>
                            <h2>Status Informasi</h2>
                            <p>Atur publikasi informasi donasi.</p>
                        </div>

                        <span class="panel-icon">
                            <i class="fa-solid fa-eye"></i>
                        </span>
                    </div>


                    <label class="publication-switch">

                        <input
                            type="checkbox"
                            name="status_aktif"
                            value="1"
                            {{ old('status_aktif', $informasi?->status_aktif ?? true) ? 'checked' : '' }}
                        >

                        <span class="switch-slider"></span>

                        <span class="switch-description">
                            <strong>Informasi Aktif</strong>
                            <small>
                                Informasi dapat ditampilkan kepada pengunjung.
                            </small>
                        </span>

                    </label>

                </div>

            </div>

        </div>


        {{-- SIMPAN PERUBAHAN --}}
        <div class="donation-save-area">

            <div class="save-note">
                <i class="fa-solid fa-circle-info"></i>

                <span>
                    Pastikan informasi rekening dan QRIS sudah sesuai
                    dengan data resmi dari Bendahara.
                </span>
            </div>

            <button type="submit" class="save-donation-button">
                <i class="fa-solid fa-floppy-disk"></i>
                Simpan Perubahan
            </button>

        </div>

    </form>

</div>

@endsection


{{-- JAVASCRIPT KHUSUS QRIS --}}
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const input = document.getElementById('gambar_qris');

    if (!input) return;

    input.addEventListener('change', function () {

        const file = this.files[0];

        if (!file) return;

        if (!file.type.startsWith('image/')) {
            alert('File harus berupa gambar.');
            this.value = '';
            return;
        }

        const reader = new FileReader();

        reader.onload = function (event) {

            let image = document.getElementById('qrisImage');

            if (!image) {

                const empty = document.getElementById('qrisEmpty');

                image = document.createElement('img');
                image.id = 'qrisImage';
                image.alt = 'Preview QRIS Donasi';

                if (empty) {
                    empty.replaceWith(image);
                } else {
                    document.getElementById('qrisPreview').appendChild(image);
                }
            }

            image.src = event.target.result;
        };

        reader.readAsDataURL(file);

    });

});
</script>
@endpush
