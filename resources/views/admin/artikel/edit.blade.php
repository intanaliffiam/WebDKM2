
@extends('layouts.admin')

@section('content')

<style>
    .artikel-create {
        padding: 28px 30px;
        background: #f6f8f5;
        min-height: calc(100vh - 80px);
    }

    .artikel-heading {
        margin-bottom: 25px;
    }

    .artikel-heading .eyebrow {
        color: #c28b2c;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 2px;
        text-transform: uppercase;
    }

    .artikel-heading h1 {
        color: #073f34;
        font-family: Georgia, serif;
        font-size: 32px;
        margin: 8px 0;
    }

    .artikel-heading p {
        color: #84938d;
        font-size: 13px;
    }

    .artikel-card {
        background: #fff;
        border: 1px solid #e4ece6;
        border-radius: 17px;
        padding: 28px;
        margin-bottom: 20px;
        box-shadow: 0 5px 20px rgba(12, 58, 45, .035);
    }

    .artikel-card-title {
        display: flex;
        align-items: center;
        gap: 13px;
        padding-bottom: 18px;
        margin-bottom: 23px;
        border-bottom: 1px solid #edf1ed;
    }

    .artikel-icon {
        width: 43px;
        height: 43px;
        border-radius: 12px;
        background: #e8f5ee;
        color: #078267;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .artikel-card-title h3 {
        margin: 0 0 5px;
        color: #103e34;
        font-size: 16px;
    }

    .artikel-card-title p {
        margin: 0;
        color: #87968f;
        font-size: 12px;
    }

    .artikel-form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 21px;
    }

    .artikel-field {
        display: flex;
        flex-direction: column;
        gap: 9px;
    }

    .artikel-field.full {
        grid-column: 1 / -1;
    }

    .artikel-field label {
        color: #17483d;
        font-size: 13px;
        font-weight: 700;
    }

    .artikel-field input,
    .artikel-field select,
    .artikel-field textarea {
        width: 100%;
        border: 1px solid #dce7df;
        border-radius: 10px;
        padding: 13px 14px;
        font-size: 13px;
        color: #24483e;
        background: #fcfdfc;
        outline: none;
        box-sizing: border-box;
        font-family: inherit;
    }

    .artikel-field input:focus,
    .artikel-field select:focus,
    .artikel-field textarea:focus {
        border-color: #078267;
        box-shadow: 0 0 0 3px rgba(7, 130, 103, .08);
    }

    .artikel-field textarea {
        min-height: 230px;
        resize: vertical;
        line-height: 1.7;
    }

    .artikel-field small {
        color: #91a099;
        font-size: 11px;
    }

    .artikel-error {
        color: #dc3545;
        font-size: 12px;
    }

    .artikel-preview {
        width: 220px;
        max-width: 100%;
        height: 140px;
        object-fit: cover;
        border-radius: 10px;
        border: 1px solid #e4ece6;
        margin-bottom: 10px;
    }

    .artikel-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        background: #fff;
        border: 1px solid #e4ece6;
        border-radius: 14px;
        padding: 18px 22px;
    }

    .artikel-footer p {
        color: #87968f;
        font-size: 12px;
        margin: 0;
    }

    .artikel-actions {
        display: flex;
        gap: 10px;
    }

    .artikel-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 12px 19px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        border: none;
        cursor: pointer;
    }

    .artikel-btn-cancel {
        background: #f0f3f0;
        color: #60736a;
    }

    .artikel-btn-save {
        background: #078267;
        color: #fff;
    }

    @media(max-width: 700px) {
        .artikel-create {
            padding: 20px 14px;
        }

        .artikel-form-grid {
            grid-template-columns: 1fr;
        }

        .artikel-field.full {
            grid-column: auto;
        }

        .artikel-footer {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>

<div class="artikel-create">

    <div class="artikel-heading">
        <div class="eyebrow">Manajemen Konten</div>
        <h1>Edit Artikel</h1>
        <p>Perbarui informasi artikel Masjid Al-Mujahidin.</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data yang kamu masukkan.</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.artikel.update', $artikel->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="artikel-card">

            <div class="artikel-card-title">
                <div class="artikel-icon">
                    <i class="fa-solid fa-newspaper"></i>
                </div>
                <div>
                    <h3>Informasi Artikel</h3>
                    <p>Perbarui informasi utama artikel.</p>
                </div>
            </div>

            <div class="artikel-form-grid">

                <div class="artikel-field full">
                    <label for="judul">Judul Artikel *</label>
                    <input type="text"
                           id="judul"
                           name="judul"
                           value="{{ old('judul', $artikel->judul) }}"
                           maxlength="200"
                           required>
                    @error('judul')
                        <span class="artikel-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="artikel-field">
                    <label for="kategori">Kategori Artikel</label>
                    <input type="text"
                           id="kategori"
                           name="kategori"
                           value="{{ old('kategori', $artikel->kategori) }}"
                           placeholder="Contoh: Keagamaan">
                    @error('kategori')
                        <span class="artikel-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="artikel-field">
                    <label for="penulis">Penulis</label>
                    <input type="text"
                           id="penulis"
                           name="penulis"
                           value="{{ old('penulis', $artikel->penulis) }}"
                           placeholder="Nama penulis">
                    @error('penulis')
                        <span class="artikel-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="artikel-field full">
                    <label for="isi">Isi Artikel *</label>
                    <textarea id="isi"
                              name="isi"
                              required>{{ old('isi', $artikel->isi) }}</textarea>
                    @error('isi')
                        <span class="artikel-error">{{ $message }}</span>
                    @enderror
                </div>

            </div>
        </div>

        <div class="artikel-card">

            <div class="artikel-card-title">
                <div class="artikel-icon">
                    <i class="fa-solid fa-image"></i>
                </div>
                <div>
                    <h3>Gambar Artikel</h3>
                    <p>Ganti gambar jika diperlukan.</p>
                </div>
            </div>

            <div class="artikel-field">

                <label>Gambar Saat Ini</label>

                @if ($artikel->gambar)
                    <img
                        src="{{ asset('storage/' . $artikel->gambar) }}"
                        alt="Gambar artikel"
                        class="artikel-preview">
                @else
                    <small>Belum ada gambar artikel.</small>
                @endif

                <label for="gambar">Upload Gambar Baru</label>
                <input type="file"
                       id="gambar"
                       name="gambar"
                       accept=".jpg,.jpeg,.png,.webp">

                <small>
                    Kosongkan jika tidak ingin mengganti gambar.
                    Format JPG, JPEG, PNG, WEBP. Maksimal 2 MB.
                </small>

                @error('gambar')
                    <span class="artikel-error">{{ $message }}</span>
                @enderror

            </div>
        </div>

        <div class="artikel-card">

            <div class="artikel-card-title">
                <div class="artikel-icon">
                    <i class="fa-solid fa-eye"></i>
                </div>
                <div>
                    <h3>Publikasi Artikel</h3>
                    <p>Atur status penayangan artikel.</p>
                </div>
            </div>

            <div class="artikel-field">
                <label for="status">Status Artikel *</label>

                <select name="status" id="status" required>
                    <option value="draft"
                        {{ old('status', $artikel->status) == 'draft' ? 'selected' : '' }}>
                        Draft
                    </option>

                    <option value="terbit"
                        {{ old('status', $artikel->status) == 'terbit' ? 'selected' : '' }}>
                        Terbit
                    </option>
                </select>

                @error('status')
                    <span class="artikel-error">{{ $message }}</span>
                @enderror
            </div>

        </div>

        <div class="artikel-footer">

            <p>
                <i class="fa-solid fa-circle-info"></i>
                Pastikan perubahan artikel sudah benar.
            </p>

            <div class="artikel-actions">

                <a href="{{ route('admin.artikel.index') }}"
                   class="artikel-btn artikel-btn-cancel">
                    Batal
                </a>

                <button type="submit" class="artikel-btn artikel-btn-save">
                    <i class="fa-solid fa-floppy-disk"></i>
                    Simpan Perubahan
                </button>

            </div>
        </div>

    </form>
</div>

@endsection
