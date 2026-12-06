
@extends('layouts.admin')

@section('title', 'Tambah Kegiatan')
@section('page-title', 'Tambah Kegiatan')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/admin-kegiatan-galeri-form.css') }}">
@endpush

@section('content')
<div class="kg-form-wrapper">

    <div class="kg-form-heading">
        <div>
            <span class="kg-form-eyebrow">MANAJEMEN DOKUMENTASI</span>
            <h2>Tambah Kegiatan</h2>
            <p>Tambahkan informasi kegiatan sekaligus foto dokumentasinya.</p>
        </div>

        <a href="{{ route('admin.kegiatan-galeri.index') }}" class="kg-back-btn">
            <i class="fa-solid fa-arrow-left"></i>
            Kembali
        </a>
    </div>

    @if($errors->any())
        <div class="kg-form-alert">
            <strong>Periksa kembali data yang kamu masukkan:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.kegiatan-galeri.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <div class="kg-form-card">

            <div class="kg-form-card-title">
                <i class="fa-solid fa-calendar-days"></i>
                Informasi Kegiatan
            </div>

            <div class="kg-form-grid">

                <div class="kg-form-group kg-full">
                    <label for="judul">Nama Kegiatan <span>*</span></label>
                    <input
                        type="text"
                        id="judul"
                        name="judul"
                        value="{{ old('judul') }}"
                        placeholder="Contoh: Pengajian Rutin Mingguan"
                        required
                    >
                    @error('judul')
                        <small class="kg-form-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="kg-form-group">
                    <label for="kategori">Kategori Kegiatan <span>*</span></label>
                    <select name="kategori" id="kategori" required>
                        <option value="">Pilih kategori</option>
                        @foreach([
                            'Kegiatan Masjid',
                            'Kajian & Pengajian',
                            'Ibadah',
                            'Sosial & Kemasyarakatan',
                            'Pembangunan Masjid',
                            'Hari Besar Islam',
                            'Lainnya'
                        ] as $kategori)
                            <option value="{{ $kategori }}"
                                {{ old('kategori') == $kategori ? 'selected' : '' }}>
                                {{ $kategori }}
                            </option>
                        @endforeach
                    </select>
                    @error('kategori')
                        <small class="kg-form-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="kg-form-group">
                    <label for="tanggal">Tanggal Kegiatan <span>*</span></label>
                    <input
                        type="date"
                        name="tanggal"
                        id="tanggal"
                        value="{{ old('tanggal') }}"
                        required
                    >
                    @error('tanggal')
                        <small class="kg-form-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="kg-form-group kg-full">
                    <label for="deskripsi">Deskripsi Kegiatan</label>
                    <textarea
                        name="deskripsi"
                        id="deskripsi"
                        rows="5"
                        placeholder="Tuliskan informasi atau deskripsi singkat kegiatan..."
                    >{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')
                        <small class="kg-form-error">{{ $message }}</small>
                    @enderror
                </div>

            </div>
        </div>

        <div class="kg-form-card">

            <div class="kg-form-card-title">
                <i class="fa-solid fa-images"></i>
                Dokumentasi Kegiatan
            </div>

            <p class="kg-upload-description">
                Pilih beberapa foto sekaligus untuk menjadi dokumentasi kegiatan ini.
            </p>

            <div class="kg-upload-area">
                <input
                    type="file"
                    name="foto[]"
                    id="foto"
                    accept=".jpg,.jpeg,.png,.webp"
                    multiple
                >

                <label for="foto" class="kg-upload-label">
                    <div class="kg-upload-icon">
                        <i class="fa-solid fa-cloud-arrow-up"></i>
                    </div>
                    <strong>Pilih Foto Dokumentasi</strong>
                    <span>Klik untuk memilih satu atau beberapa foto</span>
                    <small>JPG, JPEG, PNG, WEBP · Maksimal 5 MB per foto</small>
                </label>
            </div>

            @error('foto.*')
                <small class="kg-form-error">{{ $message }}</small>
            @enderror

            <div id="kg-preview-container" class="kg-preview-container"></div>

        </div>

        <div class="kg-form-footer">
            <a href="{{ route('admin.kegiatan-galeri.index') }}" class="kg-cancel-btn">
                Batal
            </a>

            <button type="submit" class="kg-save-btn">
                <i class="fa-solid fa-floppy-disk"></i>
                Simpan Kegiatan
            </button>
        </div>

    </form>
</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/js/admin-kegiatan-galeri-form.js') }}"></script>
@endpush
