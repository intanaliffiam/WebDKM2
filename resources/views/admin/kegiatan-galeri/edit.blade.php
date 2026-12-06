
@extends('layouts.admin')

@section('title', 'Edit Kegiatan')
@section('page-title', 'Edit Kegiatan')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/admin-kegiatan-galeri-form.css') }}">

<style>
    .kg-existing-photos {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 13px;
        margin-top: 17px;
    }

    .kg-existing-item {
        border: 1px solid #e8eee9;
        border-radius: 10px;
        overflow: hidden;
        background: #fff;
    }

    .kg-existing-item img {
        width: 100%;
        height: 125px;
        object-fit: cover;
        display: block;
    }

    .kg-existing-info {
        padding: 9px;
    }

    .kg-existing-info p {
        color: #849189;
        font-size: 10px;
        margin: 0 0 8px;
        overflow-wrap: anywhere;
    }

    .kg-delete-photo {
        width: 100%;
        border: none;
        border-radius: 6px;
        padding: 7px;
        background: #fff0ef;
        color: #d34d47;
        font-size: 10px;
        font-weight: 650;
        cursor: pointer;
    }

    .kg-no-photos {
        padding: 20px;
        text-align: center;
        color: #89958e;
        background: #f8fbf8;
        border-radius: 9px;
        font-size: 12px;
    }

    @media(max-width: 700px) {
        .kg-existing-photos {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
</style>
@endpush

@section('content')
<div class="kg-form-wrapper">

    {{-- HEADER --}}
    <div class="kg-form-heading">
        <div>
            <span class="kg-form-eyebrow">MANAJEMEN DOKUMENTASI</span>
            <h2>Edit Kegiatan</h2>
            <p>Perbarui informasi dan dokumentasi kegiatan masjid.</p>
        </div>

        <a href="{{ route('admin.kegiatan-galeri.index') }}" class="kg-back-btn">
            <i class="fa-solid fa-arrow-left"></i>
            Kembali
        </a>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="kg-form-alert" style="background:#e8f4ed;color:#08785c;">
            <i class="fa-solid fa-circle-check"></i>
            {{ session('success') }}
        </div>
    @endif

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

    {{-- FORM UPDATE KEGIATAN --}}
    <form action="{{ route('admin.kegiatan-galeri.update', $kegiatan->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        {{-- INFORMASI KEGIATAN --}}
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
                        value="{{ old('judul', $kegiatan->judul) }}"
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
                                {{ old('kategori', $kegiatan->kategori) == $kategori ? 'selected' : '' }}>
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
                        value="{{ old('tanggal', $kegiatan->tanggal?->format('Y-m-d')) }}"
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
                        placeholder="Tuliskan informasi kegiatan..."
                    >{{ old('deskripsi', $kegiatan->deskripsi) }}</textarea>

                    @error('deskripsi')
                        <small class="kg-form-error">{{ $message }}</small>
                    @enderror
                </div>

            </div>
        </div>

        {{-- FOTO LAMA --}}
        <div class="kg-form-card">

            <div class="kg-form-card-title">
                <i class="fa-solid fa-images"></i>
                Dokumentasi Tersimpan
            </div>

            <p class="kg-upload-description">
                Foto yang sudah menjadi dokumentasi kegiatan ini.
            </p>

            @if($kegiatan->galleries->count() > 0)

                <div class="kg-existing-photos">

                    @foreach($kegiatan->galleries as $foto)

                        <div class="kg-existing-item">

                            <img
                                src="{{ asset('storage/' . $foto->gambar) }}"
                                alt="{{ $foto->judul }}"
                            >

                            <div class="kg-existing-info">
                                <p>{{ $foto->judul }}</p>

                                <form
                                    action="{{ route('admin.kegiatan-galeri.foto.destroy', $foto->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus foto ini?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="kg-delete-photo">
                                        <i class="fa-solid fa-trash"></i>
                                        Hapus Foto
                                    </button>
                                </form>
                            </div>

                        </div>

                    @endforeach

                </div>

            @else

                <div class="kg-no-photos">
                    <i class="fa-regular fa-image"></i>
                    Belum ada foto dokumentasi.
                </div>

            @endif

        </div>

        {{-- TAMBAH FOTO BARU --}}
        <div class="kg-form-card">

            <div class="kg-form-card-title">
                <i class="fa-solid fa-cloud-arrow-up"></i>
                Tambahkan Dokumentasi Baru
            </div>

            <p class="kg-upload-description">
                Pilih foto tambahan. Foto lama tidak akan terhapus ketika kamu menambahkan foto baru.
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

        {{-- TOMBOL --}}
        <div class="kg-form-footer">

            <a href="{{ route('admin.kegiatan-galeri.index') }}"
               class="kg-cancel-btn">
                Batal
            </a>

            <button type="submit" class="kg-save-btn">
                <i class="fa-solid fa-floppy-disk"></i>
                Simpan Perubahan
            </button>

        </div>

    </form>

</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/js/admin-kegiatan-galeri-form.js') }}"></script>
@endpush
