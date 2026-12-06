
@extends('layouts.bendahara')

@section('title', 'Edit Pengajuan Peminjaman')

@section('content')
<div class="dashboard-container peminjaman-page">

    {{-- HEADER --}}
    <div class="page-header">
        <div>
            <h1>Edit Pengajuan Peminjaman</h1>
            <p>Perbarui informasi pengajuan peminjaman sebelum diproses Ketua DKM.</p>
        </div>

        <a href="{{ route('bendahara.peminjaman.index') }}"
           class="btn-reset">
            <i class="fas fa-arrow-left"></i>
            Kembali
        </a>
    </div>

    <div class="content-card">

        {{-- JUDUL FORM --}}
        <div class="content-card-header">
            <div>
                <h2>Formulir Edit Pengajuan</h2>
                <p>Periksa kembali data peminjam sebelum menyimpan perubahan.</p>
            </div>
        </div>

        {{-- INFORMASI STATUS --}}
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i>
            Pengajuan akan berstatus <strong>Menunggu</strong> setelah perubahan disimpan
            jika sebelumnya ditolak. Ketua DKM perlu memberikan keputusan kembali.
        </div>

        {{-- NOTIFIKASI VALIDASI --}}
        @if($errors->any())
            <div class="alert alert-danger">
                <strong>Periksa kembali data berikut:</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- FORM EDIT --}}
        <form action="{{ route('bendahara.peminjaman.update', $peminjaman->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="form-grid">

                {{-- NAMA --}}
                <div class="form-group">
                    <label for="nama_peminjam">
                        Nama Peminjam <span>*</span>
                    </label>

                    <input
                        type="text"
                        id="nama_peminjam"
                        name="nama_peminjam"
                        value="{{ old('nama_peminjam', $peminjaman->nama_peminjam) }}"
                        placeholder="Masukkan nama lengkap"
                        required
                    >

                    @error('nama_peminjam')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                {{-- TELEPON --}}
                <div class="form-group">
                    <label for="nomor_telepon">Nomor Telepon</label>

                    <input
                        type="text"
                        id="nomor_telepon"
                        name="nomor_telepon"
                        value="{{ old('nomor_telepon', $peminjaman->nomor_telepon) }}"
                        placeholder="Contoh: 081234567890"
                    >

                    @error('nomor_telepon')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                {{-- ALAMAT --}}
                <div class="form-group full">
                    <label for="alamat">Alamat Peminjam</label>

                    <textarea
                        id="alamat"
                        name="alamat"
                        rows="3"
                        placeholder="Masukkan alamat lengkap peminjam"
                    >{{ old('alamat', $peminjaman->alamat) }}</textarea>

                    @error('alamat')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                {{-- JUMLAH PINJAMAN --}}
                <div class="form-group">
                    <label for="jumlah_pinjaman">
                        Jumlah Pinjaman (Rp) <span>*</span>
                    </label>

                    <input
                        type="number"
                        id="jumlah_pinjaman"
                        name="jumlah_pinjaman"
                        value="{{ old('jumlah_pinjaman', $peminjaman->jumlah_pinjaman) }}"
                        min="1"
                        step="1000"
                        placeholder="Contoh: 1000000"
                        required
                    >

                    @error('jumlah_pinjaman')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                {{-- TANGGAL PENGAJUAN --}}
                <div class="form-group">
                    <label for="tanggal_pengajuan">
                        Tanggal Pengajuan <span>*</span>
                    </label>

                    <input
                        type="date"
                        id="tanggal_pengajuan"
                        name="tanggal_pengajuan"
                        value="{{ old('tanggal_pengajuan', $peminjaman->tanggal_pengajuan ? \Carbon\Carbon::parse($peminjaman->tanggal_pengajuan)->format('Y-m-d') : '') }}"
                        required
                    >

                    @error('tanggal_pengajuan')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                {{-- JATUH TEMPO --}}
                <div class="form-group">
                    <label for="tanggal_jatuh_tempo">Tanggal Jatuh Tempo</label>

                    <input
                        type="date"
                        id="tanggal_jatuh_tempo"
                        name="tanggal_jatuh_tempo"
                        value="{{ old('tanggal_jatuh_tempo', $peminjaman->tanggal_jatuh_tempo ? \Carbon\Carbon::parse($peminjaman->tanggal_jatuh_tempo)->format('Y-m-d') : '') }}"
                    >

                    @error('tanggal_jatuh_tempo')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                {{-- KEPERLUAN --}}
                <div class="form-group full">
                    <label for="keperluan">
                        Keperluan Peminjaman <span>*</span>
                    </label>

                    <textarea
                        id="keperluan"
                        name="keperluan"
                        rows="4"
                        placeholder="Jelaskan tujuan atau keperluan peminjaman"
                        required
                    >{{ old('keperluan', $peminjaman->keperluan) }}</textarea>

                    @error('keperluan')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

            </div>

            {{-- TOMBOL --}}
            <div class="form-actions">

                <a href="{{ route('bendahara.peminjaman.index') }}"
                   class="btn-reset">
                    Batal
                </a>

                <button type="submit" class="btn-filter">
                    <i class="fas fa-save"></i>
                    Simpan Perubahan
                </button>

            </div>

        </form>

    </div>
</div>
@endsection

@push('styles')
<style>
    .peminjaman-page .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
        padding: 22px 0;
    }

    .peminjaman-page .form-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
        min-width: 0;
    }

    .peminjaman-page .form-group.full {
        grid-column: 1 / -1;
    }

    .peminjaman-page .form-group label {
        color: #35483e;
        font-size: 13px;
        font-weight: 600;
    }

    .peminjaman-page .form-group label span {
        color: #d34d47;
    }

    .peminjaman-page .form-group input,
    .peminjaman-page .form-group textarea {
        width: 100%;
        border: 1px solid #dfe7e1;
        border-radius: 9px;
        padding: 12px 14px;
        font: inherit;
        font-size: 13px;
        color: #263c31;
        background: #fff;
        outline: none;
        transition: .2s;
    }

    .peminjaman-page .form-group input:focus,
    .peminjaman-page .form-group textarea:focus {
        border-color: #08785c;
        box-shadow: 0 0 0 3px rgba(8,120,92,.09);
    }

    .peminjaman-page .form-group textarea {
        resize: vertical;
    }

    .peminjaman-page .field-error {
        color: #d33b3b;
        font-size: 11px;
    }

    .peminjaman-page .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        padding-top: 18px;
        border-top: 1px solid #edf1ee;
    }

    .peminjaman-page .alert {
        padding: 13px 16px;
        margin: 15px 0;
        border-radius: 9px;
        font-size: 12px;
    }

    .peminjaman-page .alert-info {
        color: #08785c;
        background: #eaf6ef;
        border: 1px solid #d5ecdd;
    }

    .peminjaman-page .alert-danger {
        color: #bd3f3f;
        background: #fff1f0;
        border: 1px solid #f5d9d7;
    }

    .peminjaman-page .alert ul {
        margin: 7px 0 0;
        padding-left: 20px;
    }

    @media(max-width: 650px) {
        .peminjaman-page .form-grid {
            grid-template-columns: 1fr;
        }

        .peminjaman-page .form-group.full {
            grid-column: auto;
        }

        .peminjaman-page .form-actions {
            flex-direction: column-reverse;
        }

        .peminjaman-page .form-actions > * {
            width: 100%;
            justify-content: center;
            text-align: center;
        }
    }
</style>
@endpush
